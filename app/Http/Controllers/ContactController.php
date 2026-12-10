<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactInquiryAdminNotification;
use App\Mail\ContactInquiryCustomerConfirmation;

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

    /**
     * Show the Book Now / Contact page.
     */
    public function book()
    {
        $destinations = \App\Models\PricingRate::getResortDestinationsWithRates();
        return view('book', compact('destinations'));
    }

    /**
     * Handle Book Now request submission.
     */
    public function submitBook(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'service_type' => 'required|string|max:100',
            'pickup_datetime' => 'required|string|max:100',
            'pickup_address' => 'required|string|max:255',
            'dropoff_address' => 'required|string|max:255',
            'return_trip' => 'required|in:Yes,No',
            'return_datetime' => 'nullable|string|max:100',
            'vehicle' => 'required|string|max:100',
            'passengers' => 'required|integer|min:1|max:20',
            'luggage' => 'required|integer|min:0|max:30',
            'skis' => 'nullable|integer|min:0|max:20',
            'flight_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:2000',
        ]);

        $summary = implode("\n", [
            "Service Type: " . $data['service_type'],
            "Pickup Date/Time: " . $data['pickup_datetime'],
            "Pickup Address: " . $data['pickup_address'],
            "Drop-off Address: " . $data['dropoff_address'],
            "Return Trip: " . $data['return_trip'] . ($data['return_trip'] === 'Yes' && !empty($data['return_datetime']) ? " (" . $data['return_datetime'] . ")" : ''),
            "Vehicle: " . $data['vehicle'],
            "Passengers: " . $data['passengers'] . " | Luggage: " . $data['luggage'] . " | Skis (sets): " . ($data['skis'] ?? 0),
            "Flight Number: " . ($data['flight_number'] ?: 'N/A'),
            "Notes: " . ($data['notes'] ?: 'None'),
        ]);

        $mailPayload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $summary,
        ];

        try {
            $adminEmails = \App\Models\User::role('admin')->pluck('email')->unique();
            if ($adminEmails->isEmpty()) {
                $adminEmails = collect(['admin@denverlimocars.com']);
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

