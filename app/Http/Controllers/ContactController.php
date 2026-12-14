<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactInquiryAdminNotification;
use App\Mail\ContactInquiryCustomerConfirmation;
use App\Models\PricingRate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    /**
     * Show the contact page.
     *
     * @return \Illuminate\View\View
     */
    public function show()
    {
        return view('contact');
    }

    /** Service types on the Book Now form (website template, page 7). */
    public const BOOK_SERVICES = [
        'Aspen hourly'      => 'Aspen hourly chauffeur',
        'Day package'       => 'Aspen day package (Ski Day / Full Day)',
        'Ski week'          => 'Aspen ski week (7 days)',
        'Mountain transfer' => 'Mountain transfer from Denver',
        'Airport transfer'  => 'Airport transfer (DEN or ASE)',
        'Wedding or event'  => 'Wedding or event',
        'Other'             => 'Other',
    ];

    /** Vehicle choices on the Book Now form, with their Aspen hourly rate keys. */
    public const BOOK_VEHICLES = [
        'Luxury SUV'       => 'aspen_suv_hourly',
        'Executive Sedan'  => 'aspen_sedan_hourly',
        'Mercedes S-Class' => 'aspen_sclass_hourly',
        'Sprinter Van'     => 'aspen_sprinter_hourly',
    ];

    /** Day packages offered on the Book Now form. */
    public const BOOK_DAY_PACKAGES = ['ski_day', 'full_day_8', 'full_day'];

    /**
     * Show the Book Now / Contact page.
     */
    public function book()
    {
        return view('book', [
            'destinations'  => PricingRate::getResortDestinationsWithRates(),
            'aspenRates'    => PricingRate::aspenRates(),
            'aspenPackages' => PricingRate::aspenPackages(),
            'services'      => self::BOOK_SERVICES,
            'vehicles'      => array_keys(self::BOOK_VEHICLES),
        ]);
    }

    /**
     * Handle Book Now request submission. Nothing is charged: the team confirms
     * vehicle, chauffeur and price. The email includes a price estimate where the
     * rate cards give one.
     */
    public function submitBook(Request $request)
    {
        $destinations = PricingRate::getResortDestinationsWithRates();
        $minHours     = (int) PricingRate::aspenRates()['aspen_minimum_hours'];

        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'required|string|max:50',
            'email'           => 'required|email|max:255',
            'service_type'    => ['required', Rule::in(array_keys(self::BOOK_SERVICES))],
            'pickup_datetime' => 'required|date|after_or_equal:today',
            'pickup_address'  => 'required|string|max:255',
            'destination'     => ['nullable', 'required_if:service_type,Mountain transfer', Rule::in(array_keys($destinations))],
            'hours'           => ['nullable', 'required_if:service_type,Aspen hourly', 'integer', 'min:' . $minHours, 'max:' . PricingRate::ASPEN_MAX_HOURS],
            'package'         => ['nullable', 'required_if:service_type,Day package', Rule::in(self::BOOK_DAY_PACKAGES)],
            'dropoff_address' => ['nullable', 'string', 'max:255'],
            'return_trip'     => 'required|in:Yes,No',
            'return_datetime' => 'nullable|string|max:100',
            'vehicle'         => ['required', Rule::in(array_keys(self::BOOK_VEHICLES))],
            'passengers'      => 'required|integer|min:1|max:14',
            'luggage'         => 'required|integer|min:0|max:30',
            'skis'            => 'nullable|integer|min:0|max:20',
            'flight_number'   => 'nullable|string|max:100',
            'notes'           => 'nullable|string|max:2000',
        ], [
            'destination.required_if' => 'Please choose the resort for your mountain transfer.',
            'hours.required_if'       => 'Please choose how many hours you need.',
            'package.required_if'     => 'Please choose a day package.',
        ]);

        // Mountain transfer to "any resort within 120 miles": the drop-off must name the resort
        if ($data['service_type'] === 'Mountain transfer' && $data['destination'] === PricingRate::ANY_RESORT && empty($data['dropoff_address'])) {
            throw ValidationException::withMessages(['dropoff_address' => 'Please tell us which resort (and hotel) you are going to.']);
        }
        if ((int) $data['passengers'] > 7 && $data['vehicle'] !== 'Sprinter Van') {
            throw ValidationException::withMessages(['passengers' => 'For more than 7 passengers, please choose the Sprinter Van.']);
        }

        $isReturn = $data['return_trip'] === 'Yes';
        $lines = ["Service Type: " . self::BOOK_SERVICES[$data['service_type']]];
        if ($data['service_type'] === 'Mountain transfer') {
            $lines[] = "Resort Destination: " . $data['destination'];
        } elseif ($data['service_type'] === 'Aspen hourly') {
            $lines[] = "Hours: " . $data['hours'];
        } elseif ($data['service_type'] === 'Day package') {
            $lines[] = "Package: " . PricingRate::aspenPackages()[$data['package']]['label'];
        }

        $lines = array_merge($lines, [
            $this->bookEstimate($data, $destinations, $isReturn),
            "Pickup Date/Time: " . $data['pickup_datetime'],
            "Pickup Address: " . $data['pickup_address'],
            "Drop-off Address: " . (($data['dropoff_address'] ?? null) ?: ($data['destination'] ?? 'N/A')),
            "Return Trip: " . $data['return_trip'] . ($isReturn && !empty($data['return_datetime']) ? " (" . $data['return_datetime'] . ")" : ''),
            "Vehicle: " . $data['vehicle'],
            "Passengers: " . $data['passengers'] . " | Luggage: " . $data['luggage'] . " | Skis (sets): " . ($data['skis'] ?? 0),
            "Flight Number: " . (($data['flight_number'] ?? null) ?: 'N/A'),
            "Notes: " . (($data['notes'] ?? null) ?: 'None'),
        ]);

        $mailPayload = [
            'name'    => $data['name'],
            'email'   => $data['email'],
            'phone'   => $data['phone'],
            'message' => implode("\n", $lines),
        ];

        try {
            $adminEmails = \App\Models\User::role('admin')->pluck('email')->unique();
            if ($adminEmails->isEmpty()) {
                $adminEmails = collect(['booking@denverlimocars.com']);
            }
            foreach ($adminEmails as $adminEmail) {
                Mail::to($adminEmail)->send(new ContactInquiryAdminNotification($mailPayload));
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Book Form Admin Email Failed: ' . $e->getMessage());
        }

        try {
            Mail::to($data['email'])->send(new ContactInquiryCustomerConfirmation($mailPayload));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Book Form Customer Email Failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Thank you — we will confirm your vehicle, chauffeur and price shortly.');
    }

    /**
     * "Price: ..." line for the request email, from the two rate cards.
     * Services without a published rate say they will be quoted.
     */
    private function bookEstimate(array $data, array $destinations, bool $isReturn): string
    {
        $rates   = PricingRate::aspenRates();
        $vehicle = $data['vehicle'];
        $money   = fn ($n) => '$' . number_format($n, 0);
        $time    = \Carbon\Carbon::parse($data['pickup_datetime'])->format('H:i');
        $lateMul = $rates['aspen_late_night_multiplier'];

        switch ($data['service_type']) {
            case 'Mountain transfer':
                $rate = (float) $destinations[$data['destination']]['rate'];
                $line = 'Price: ' . $money($rate) . ' one way'
                    . ($isReturn ? ' + ' . $money($rate) . ' return = ' . $money($rate * 2) . ' round trip' : '');
                return $data['destination'] === PricingRate::ANY_RESORT ? $line . ' (team to confirm the resort is within 120 miles)' : $line;

            case 'Aspen hourly':
                $hourly = $rates[self::BOOK_VEHICLES[$vehicle]];
                $hours  = (int) $data['hours'];
                $late   = PricingRate::lateNightHours($time, $hours);
                $total  = $hours * $hourly + $late * $hourly * ($lateMul - 1);
                return 'Estimate: ' . $hours . ' hrs x ' . $money($hourly) . '/hr'
                    . ($late ? ' + late night ' . $late . ' hr(s) after 11 PM' : '')
                    . ' = ' . $money($total) . ' all-in (gratuity and tax included)';

            case 'Day package':
                if ($vehicle === 'Luxury SUV') {
                    $q = PricingRate::aspenQuote($data['package'], null, $time);
                    return 'Estimate: ' . $q['label'] . ' ' . $money($q['base'])
                        . ($q['late_surcharge'] > 0 ? ' + late night ' . $money($q['late_surcharge']) : '')
                        . ' = ' . $money($q['total']) . ' all-in';
                }
                if ($vehicle === 'Executive Sedan' && $data['package'] === 'full_day_8') {
                    return 'Estimate: Executive Sedan full day (8 hours) ' . $money($rates['aspen_sedan_full_day_8']) . ' all-in';
                }
                return 'Price: ' . $vehicle . ' day packages quoted on request';

            case 'Ski week':
                return $vehicle === 'Luxury SUV'
                    ? 'Estimate: Ski Week (7 days) ' . $money($rates['aspen_ski_week_7']) . ' all-in'
                    : 'Price: ' . $vehicle . ' ski week quoted on request';

            default:
                return 'Price: quoted by our team';
        }
    }

    /**
     * Handle contact form submission.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);

        // 1. Send Admin Notification Email
        try {
            $adminEmails = \App\Models\User::role('admin')->pluck('email')->unique();
            if ($adminEmails->isEmpty()) {
                $adminEmails = collect(['admin@denverlimocars.com']);
            }
            foreach ($adminEmails as $adminEmail) {
                Mail::to($adminEmail)->send(new ContactInquiryAdminNotification($validated));
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Contact Form Admin Email Failed: ' . $e->getMessage());
        }

        // 2. Send Customer/User Confirmation Email
        try {
            Mail::to($validated['email'])->send(new ContactInquiryCustomerConfirmation($validated));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Contact Form Customer Email Failed: ' . $e->getMessage());
        }

        return redirect('/contact')->with('success', 'Thank you, ' . e($request->name) . '! Your inquiry has been received. Our concierge team will contact you within 2 hours.');
    }
}

