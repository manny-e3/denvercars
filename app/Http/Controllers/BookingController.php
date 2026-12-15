<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\PaymentGateway;
use App\Models\Customer;
use App\Models\PricingRate;
use App\Models\RideBooking;
use App\Services\PickupLocator;
use App\Mail\AdminBookingNotification;
use App\Mail\CustomerBookingConfirmation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /**
     * Trip fields shared by search, checkout and passenger steps, for all three services:
     *  - airport : Denver → resort city at the city's flat rate (+ pickup-distance charge)
     *  - transfer: point-to-point ride, any pickup → any drop-off address, priced by road miles
     *  - hourly  : chauffeur by the hour or an Aspen package, priced by PricingRate::aspenQuote()
     */
    private function tripRules(Request $request): array
    {
        $rules = [
            'service_type' => 'required|in:airport,transfer,hourly',
            'pickup'       => 'required|string|max:255',
            'date'         => 'required|date|after_or_equal:today',
            'time'         => ['required', 'string', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
            'passengers'   => 'required|integer|min:1|max:7',
            'luggage'      => 'required|integer|min:0|max:7',
            // Positions picked in the address autocomplete (the server re-checks them)
            'pickup_lat'   => 'nullable|numeric|between:-90,90',
            'pickup_lon'   => 'nullable|numeric|between:-180,180',
        ];

        if ($request->input('service_type') === 'hourly') {
            $min = (int) PricingRate::aspenRates()['aspen_minimum_hours'];
            $rules['package'] = ['required', Rule::in(array_keys(PricingRate::aspenPackages()))];
            $rules['hours']   = ['nullable', 'required_if:package,hourly', 'integer', 'min:' . $min, 'max:' . PricingRate::ASPEN_MAX_HOURS];

            return $rules;
        }

        if ($request->input('service_type') === 'airport') {
            $rules['dropoff'] = ['required', 'string', Rule::in(PricingRate::allowedDestinationNames())];
        }
        // Hotel or street address at the destination
        $rules['dropoff_address'] = ['required', 'string', 'max:255'];
        $rules['dropoff_lat']     = 'nullable|numeric|between:-90,90';
        $rules['dropoff_lon']     = 'nullable|numeric|between:-180,180';

        // One way, or round trip back to the original pickup
        $rules['trip_type']   = ['nullable', 'in:one_way,round_trip'];
        $rules['return_date'] = ['nullable', 'required_if:trip_type,round_trip', 'date', 'after_or_equal:date'];
        $rules['return_time'] = ['nullable', 'required_if:trip_type,round_trip', 'string', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/',
            function ($attribute, $value, $fail) use ($request) {
                if ($request->input('trip_type') === 'round_trip'
                    && $request->input('return_date') === $request->input('date')
                    && $value <= (string) $request->input('time')) {
                    $fail('For a same-day return, the return time must be after the pickup time.');
                }
            },
        ];

        return $rules;
    }

    /**
     * Server-side price for a validated trip. Never trust a client-supplied total.
     * Adds: total, dropoff_label, and per service: quote (hourly), base_fare + pickup_surcharge (airport),
     * base_fare + transfer (point-to-point), legs (airport/transfer).
     */
    private function priceTrip(array $trip): array
    {
        if ($trip['service_type'] === 'hourly') {
            $quote = PricingRate::aspenQuote($trip['package'], isset($trip['hours']) ? (int) $trip['hours'] : null, $trip['time']);
            $trip['hours']    = $quote['hours'];
            $trip['duration'] = $quote['hours'];
            $trip['dropoff']  = $trip['package'] === 'hourly' ? $quote['label'] : 'Aspen / Snowmass — ' . $quote['label'];
            $trip['dropoff_label'] = $trip['dropoff'];
            unset($trip['trip_type'], $trip['return_date'], $trip['return_time'], $trip['dropoff_address'], $trip['dropoff_lat'], $trip['dropoff_lon']);
            $trip['total']    = $quote['total'];
            $trip['quote']    = $quote;

            return $trip;
        }

        if ($trip['service_type'] === 'transfer') {
            // Point-to-point: priced by estimated road miles between the two addresses
            $trip['transfer']      = PricingRate::transferQuote($this->rideMiles($trip));
            $trip['base_fare']     = $trip['transfer']['fare'];
            $trip['distance_miles'] = $trip['transfer']['road_miles'];
            $trip['dropoff']       = $trip['dropoff_address'];
            $trip['dropoff_label'] = $trip['dropoff_address'];
            unset($trip['pickup_surcharge']);
        } else {
            // Flat resort rate + pickup-distance charge for pickups far from Denver
            $trip['base_fare']        = PricingRate::rateFor($trip['dropoff']);
            $trip['pickup_surcharge'] = PricingRate::pickupSurcharge(
                PickupLocator::locate($trip['pickup'], $trip['pickup_lat'] ?? null, $trip['pickup_lon'] ?? null)
            );
            $trip['dropoff_label'] = ($trip['dropoff'] === PricingRate::ANY_RESORT ? 'Resort within 120 miles' : $trip['dropoff'])
                . ' — ' . $trip['dropoff_address'];
        }

        $perLeg = $trip['base_fare'] + ($trip['pickup_surcharge']['amount'] ?? 0);
        $trip['quote'] = null;
        unset($trip['package'], $trip['hours'], $trip['duration']);

        // Round trip: the return leg costs the same as the outbound
        $trip['trip_type'] = ($trip['trip_type'] ?? 'one_way') === 'round_trip' ? 'round_trip' : 'one_way';
        $trip['legs']      = $trip['trip_type'] === 'round_trip' ? 2 : 1;
        if ($trip['legs'] === 1) {
            unset($trip['return_date'], $trip['return_time']);
        }
        $trip['total'] = round($perLeg * $trip['legs'], 2);

        return $trip;
    }

    /**
     * Straight-line miles between pickup and drop-off for a point-to-point ride.
     * Uses the places picked in the autocomplete; if the server's own lookup of both
     * addresses is clearly farther apart, that wins (so edited coordinates can't lower the price).
     */
    private function rideMiles(array $trip): float
    {
        $from = PickupLocator::candidates($trip['pickup'], $trip['pickup_lat'] ?? null, $trip['pickup_lon'] ?? null);
        $to   = PickupLocator::candidates($trip['dropoff_address'], $trip['dropoff_lat'] ?? null, $trip['dropoff_lon'] ?? null);

        $a = $from['client'] ?? $from['server'];
        $b = $to['client'] ?? $to['server'];
        $errors = [];
        if (!$a) {
            $errors['pickup'] = "We couldn't find the pickup address on the map. Please choose it from the suggestions.";
        }
        if (!$b) {
            $errors['dropoff_address'] = "We couldn't find the drop-off address on the map. Please choose it from the suggestions.";
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }

        $miles = PricingRate::milesBetween($a['lat'], $a['lon'], $b['lat'], $b['lon']);
        if ($from['server'] && $to['server']) {
            $check = PricingRate::milesBetween($from['server']['lat'], $from['server']['lon'], $to['server']['lat'], $to['server']['lon']);
            if ($check > $miles + 10) {
                $miles = $check;
            }
        }

        return $miles;
    }

    /** Booking-note line explaining the pickup-distance charge (empty for Aspen trips). */
    private function pickupSurchargeNote(array $trip): string
    {
        $s = $trip['pickup_surcharge'] ?? null;
        if (!$s) {
            return '';
        }
        if (!$s['located']) {
            return "[Pickup distance] Pickup could not be located on the map, so no distance charge was added. Please check the pickup address.\n";
        }
        if ($s['amount'] <= 0) {
            return '';
        }

        return sprintf(
            "[Pickup distance] Pickup ~%s mi from downtown Denver: %d mi beyond the %s-mi free radius x $%s = $%s%s\n",
            $s['miles'], $s['extra_miles'], rtrim(rtrim(number_format($s['free_radius'], 2), '0'), '.'),
            number_format($s['per_mile'], 2), number_format($s['amount'], 2),
            ($trip['legs'] ?? 1) === 2 ? ' each way (charged on both legs)' : ''
        );
    }

    /**
     * Search results showing matching vehicles and computed fares.
     */
    public function search(Request $request)
    {
        $search = $request->validate($this->tripRules($request) + [
            'distance_miles' => 'nullable|numeric|min:0',
        ]);
        $search = $this->priceTrip($search);

        if ($search['service_type'] === 'airport' && empty($search['distance_miles'])) {
            $search['distance_miles'] = PricingRate::getResortDestinationsWithRates()[$search['dropoff']]['miles'];
        }

        $vehicles = Vehicle::where('status', 'Active')->get()->map(function ($vehicle) use ($search) {
            $reqPassengers = (int) $search['passengers'];
            $reqLuggage    = (int) ($search['luggage'] ?? 0);

            $eligible = ($reqPassengers <= $vehicle->passengers) && ($reqLuggage <= $vehicle->luggage);

            $ineligibleReason = '';
            if (!$eligible) {
                if ($reqPassengers > $vehicle->passengers && $reqLuggage > $vehicle->luggage) {
                    $ineligibleReason = 'Exceeds passenger & luggage capacity';
                } elseif ($reqPassengers > $vehicle->passengers) {
                    $ineligibleReason = 'Exceeds passenger capacity';
                } else {
                    $ineligibleReason = 'Exceeds luggage capacity';
                }
            }

            // Same price for every vehicle: resort flat rate, or the Aspen Luxury SUV rate
            $vehicle->setAttribute('eligible', $eligible);
            $vehicle->setAttribute('ineligible_reason', $ineligibleReason);
            $vehicle->setAttribute('total_fare', $search['total']);

            return $vehicle;
        });

        return view('search-results', [
            'search'   => $search,
            'vehicles' => $vehicles,
        ]);
    }

    /**
     * Checkout form with receipt summaries.
     */
    public function checkout(Request $request)
    {
        $search = $request->validate($this->tripRules($request) + [
            'vehicle' => 'required|string',
        ]);

        $vehicle = Vehicle::where('key', $search['vehicle'])->where('status', 'Active')->firstOrFail();
        $search  = $this->priceTrip($search);

        return view('checkout', [
            'search'  => $search,
            'vehicle' => $vehicle,
            'total'   => $search['total'],
        ]);
    }

    /**
     * Handle passenger validation and redirect to confirmation.
     */
    public function passenger(Request $request)
    {
        $validated = $request->validate($this->tripRules($request) + [
            'vehicle'       => 'required|string',
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone'         => 'required|string|max:50',
            'flight_number' => 'nullable|string|max:255',
            'notes'         => 'nullable|string|max:1000',
        ]);

        $vehicle   = Vehicle::where('key', $validated['vehicle'])->where('status', 'Active')->firstOrFail();
        $validated = $this->priceTrip($validated);
        $validated['vehicle_name'] = $vehicle->class . ' (' . $vehicle->name . ')';

        session()->put('pending_booking', $validated);

        return redirect()->route('booking.confirmation');
    }

    /**
     * Show booking confirmation with review of details and payment option selection.
     */
    public function confirmation()
    {
        $pendingBooking = session()->get('pending_booking');
        if (!$pendingBooking) {
            return redirect('/')->with('error', 'Booking session expired. Please start over.');
        }

        $vehicle = Vehicle::where('key', $pendingBooking['vehicle'])->where('status', 'Active')->firstOrFail();
        $gateways = PaymentGateway::where('is_active', true)->get();

        return view('confirmation', [
            'booking' => $pendingBooking,
            'vehicle' => $vehicle,
            'gateways' => $gateways
        ]);
    }

    /**
     * Store new booking in the traveler session and redirect to dashboard.
     */
    public function store(Request $request)
    {
        $pendingBooking = session()->get('pending_booking');
        if (!$pendingBooking) {
            return redirect('/')->with('error', 'Booking session expired. Please start over.');
        }

        $validGateways = \App\Models\PaymentGateway::where('is_active', true)->pluck('slug')->push('none')->push('bank_transfer')->unique()->values()->toArray();

        $request->validate([
            'payment_method' => ['required', 'string', \Illuminate\Validation\Rule::in($validGateways)],
        ]);

        // Get existing trips or instantiate with default trip
        $trips = session()->get('trips', [
            [
                'id' => '#CMR-8821',
                'pickup' => 'DEN Airport (Terminal West)',
                'dropoff' => 'Vail',
                'date' => '2026-10-24',
                'time' => '14:30',
                'vehicle' => 'Executive SUV (Cadillac Escalade)'
            ]
        ]);

        // Generate unique ride ID
        $newId = '#CMR-' . rand(1000, 9999);

        // Add new trip to array
        $trips[] = [
            'id' => $newId,
            'pickup' => $pendingBooking['pickup'],
            'dropoff' => $pendingBooking['dropoff'],
            'date' => $pendingBooking['date'],
            'time' => $pendingBooking['time'],
            'vehicle' => $pendingBooking['vehicle_name'] ?? $pendingBooking['vehicle']
        ];

        // Save back to session
        session()->put('trips', $trips);

        // ── Persist booking to database ──────────────────────────────────────
        try {
            // Upsert customer by email (update phone if changed)
            $customer = Customer::updateOrCreate(
                ['email' => $pendingBooking['email']],
                [
                    'first_name' => $pendingBooking['first_name'],
                    'last_name'  => $pendingBooking['last_name'],
                    'phone'      => $pendingBooking['phone'] ?? null,
                ]
            );

            // Resolve vehicle DB id from key
            $vehicleModel = Vehicle::where('key', $pendingBooking['vehicle'])->first();

            RideBooking::create([
                'reference'      => $newId,
                'customer_id'    => $customer->id,
                'vehicle_id'     => $vehicleModel?->id,
                'vehicle_name'   => $pendingBooking['vehicle_name'] ?? $pendingBooking['vehicle'],
                'service_type'   => $pendingBooking['service_type'],
                'trip_type'      => $pendingBooking['trip_type'] ?? null,
                'return_date'    => $pendingBooking['return_date'] ?? null,
                'return_time'    => $pendingBooking['return_time'] ?? null,
                'pickup'         => $pendingBooking['pickup'],
                'dropoff'        => mb_substr($pendingBooking['dropoff_label'] ?? $pendingBooking['dropoff'] ?? '', 0, 255) ?: null,
                'date'           => $pendingBooking['date'],
                'time'           => $pendingBooking['time'],
                'passengers'     => $pendingBooking['passengers'],
                'luggage'        => $pendingBooking['luggage'],
                'duration'       => $pendingBooking['duration'] ?? null,
                'distance_miles' => $pendingBooking['distance_miles'] ?? null,
                'total_fare'     => $pendingBooking['total'],
                'flight_number'  => $pendingBooking['flight_number'] ?? null,
                'notes'          => trim(
                    (!empty($pendingBooking['quote']) ? '[Aspen Chauffeur] ' . $pendingBooking['quote']['summary'] . "\n" : '')
                    . (($pendingBooking['trip_type'] ?? '') === 'round_trip'
                        ? '[Round trip] Return ' . $pendingBooking['return_date'] . ' at ' . $pendingBooking['return_time'] . ' from ' . ($pendingBooking['dropoff_address'] ?? $pendingBooking['dropoff']) . ' back to ' . $pendingBooking['pickup'] . "\n"
                        : '')
                    . $this->pickupSurchargeNote($pendingBooking)
                    . (!empty($pendingBooking['transfer'])
                        ? sprintf("[Point-to-point] ~%d road mi (est.) x $%s + $%s base = $%s per leg\n",
                            $pendingBooking['transfer']['road_miles'], number_format($pendingBooking['transfer']['per_mile'], 2),
                            number_format($pendingBooking['transfer']['base'], 2), number_format($pendingBooking['transfer']['fare'], 2))
                        : '')
                    . ($pendingBooking['notes'] ?? '')
                ) ?: null,
                'payment_method' => $request->payment_method,
                'status'         => 'pending',
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Booking DB Persist Failed: ' . $e->getMessage());
        }
        // ────────────────────────────────────────────────────────────────────

        // ── Send admin notification & customer confirmation emails ───────────
        try {
            // Load the persisted booking with its customer relationship
            $savedBooking = RideBooking::with('customer')->where('reference', $newId)->first();

            if ($savedBooking) {
                // 1. Admin notification → all admin-role users
                $adminEmails = \App\Models\User::role('admin')->pluck('email')->unique();
                if ($adminEmails->isEmpty()) {
                    $adminEmails = collect(['admin@coloradomountainresorts.com']);
                }
                foreach ($adminEmails as $adminEmail) {
                    Mail::to($adminEmail)->send(new AdminBookingNotification($savedBooking));
                }

                // 2. Customer confirmation
                Mail::to($savedBooking->customer->email)
                    ->send(new CustomerBookingConfirmation($savedBooking));
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Booking Email Notification Failed: ' . $e->getMessage());
        }
        // ────────────────────────────────────────────────────────────────────

        // Clear pending booking
        session()->forget('pending_booking');

        if ($request->payment_method !== 'bank_transfer') {
            if ($request->payment_method === 'none') {
                // AJAX path → return JSON so the modal can display in-page
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success'        => true,
                        'reservation_id' => $newId,
                        'email'          => $pendingBooking['email'],
                        'message'        => 'Your booking request has been received. Our concierge team will contact you shortly.',
                    ]);
                }

                // Non-JS fallback
                return redirect('/trips')->with('success', 'Your reservation ' . $newId . ' has been booked successfully! Our concierge team will contact you shortly to coordinate payment details.');
            }

            $prospect = \App\Models\Prospect::create([
                'name' => $pendingBooking['first_name'] . ' ' . $pendingBooking['last_name'],
                'email' => $pendingBooking['email'],
                'phone_number' => $pendingBooking['phone'] ?? '',
                'book_title' => ($pendingBooking['service_type'] === 'hourly' ? 'Aspen chauffeur: ' . $pendingBooking['dropoff'] : 'Resort trip from ' . $pendingBooking['pickup'] . ' to ' . $pendingBooking['dropoff']),
                'genre' => 'Transportation',
                'stage_of_manuscript' => 'Completed',
                'number_of_words' => 0,
                'agreement_name' => $pendingBooking['first_name'] . ' ' . $pendingBooking['last_name'],
                'agreement_terms' => true,
            ]);

            $invoice = \App\Models\Invoice::create([
                'prospect_id' => $prospect->id,
                'invoice_number' => 'INV-' . strtoupper(\Illuminate\Support\Str::random(8)),
                'amount' => $pendingBooking['total'],
                'allowed_gateways' => [$request->payment_method],
                'min_deposit_percentage' => 100,
                'status' => 'unpaid'
            ]);

            return redirect()->route('payments.initiate', [
                'invoice' => $invoice->id,
                'gateway' => $request->payment_method,
                'amount' => $invoice->amount,
            ]);
        }

        return redirect('/trips')->with('success', 'Your reservation ' . $newId . ' has been booked successfully! A confirmation receipt has been sent to your email.');
    }

    /**
     * List user trips from session.
     */
    public function trips()
    {
        $trips = session()->get('trips');

        // Populate default trip if empty
        if (is_null($trips)) {
            $trips = [
                [
                    'id' => '#CMR-8821',
                    'pickup' => 'DEN Airport (Terminal West)',
                    'dropoff' => 'Vail',
                    'date' => '2026-10-24',
                    'time' => '14:30',
                    'vehicle' => 'Executive SUV (Cadillac Escalade)'
                ]
            ];
            session()->put('trips', $trips);
        }

        return view('trips', ['trips' => $trips]);
    }

    /**
     * Cancel trip by removing from session.
     */
    public function cancel($index)
    {
        $trips = session()->get('trips', []);

        if (isset($trips[$index])) {
            $cancelledId = $trips[$index]['id'];
            unset($trips[$index]);
            // Re-index array
            $trips = array_values($trips);
            session()->put('trips', $trips);
            return redirect('/trips')->with('success', 'Trip ' . $cancelledId . ' has been cancelled successfully.');
        }

        return redirect('/trips')->with('error', 'Unable to find booking reference.');
    }
}
