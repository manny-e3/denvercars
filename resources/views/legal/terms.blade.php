@extends('layouts.app')

@section('title', 'Terms of Service | Colorado Mountain & Resorts Trips')

@section('content')
@php
    $r    = \App\Models\PricingRate::aspenRates();
    $late = rtrim(rtrim(number_format($r['aspen_late_night_multiplier'], 2), '0'), '.');
@endphp
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-3xl mx-auto">
    <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Legal</p>
    <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-2">Terms of Service</h1>
    <p class="text-xs text-on-surface-variant mb-10">Last updated {{ \Carbon\Carbon::create(2026, 12, 15)->format('F j, Y') }}</p>

    <div class="space-y-8 text-sm text-on-surface-variant leading-relaxed">
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Bookings</h2>
            <p>A booking request made on this website, by phone or by email is confirmed once we send you a confirmation with your vehicle, pickup time and price. Rates are effective Winter 2026-27 and subject to availability.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Prices</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li><strong class="text-white">Mountain transfers</strong> are priced per trip, one way. Return trips are the same price as the trip out; a round trip is the one-way price charged twice.</li>
                <li><strong class="text-white">Any resort within 120 miles</strong> of Denver is charged at the 120-mile flat rate. We confirm the distance when we confirm your booking.</li>
                <li><strong class="text-white">Aspen chauffeur</strong> rates are quoted all-in &mdash; gratuity and tax included &mdash; with a {{ (int) $r['aspen_minimum_hours'] }}-hour minimum on hourly bookings.</li>
                <li><strong class="text-white">Late-night service</strong> after 11pm is billed at {{ $late }}x the hourly rate.</li>
                <li>Day and week packages cover the hours or days stated. Extra time is billed at the hourly rate.</li>
            </ul>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Cancellations, deposits and changes</h2>
            <p>Cancellation and deposit terms are confirmed in writing with your booking. Please contact us as early as possible if your plans or flight change.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Passengers, luggage and safety</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li>Please book a vehicle with enough seats for every passenger and room for your luggage and skis.</li>
                <li>Every passenger must wear a seat belt. Child seats, if needed, must be requested when you book.</li>
                <li>Your chauffeur may refuse or end a trip if a passenger&rsquo;s behaviour puts anyone&rsquo;s safety at risk.</li>
                <li>Cleaning or damage caused by passengers may be charged.</li>
            </ul>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Weather and road conditions</h2>
            <p>Mountain roads can close or slow down in winter weather. Your chauffeur will always put safety first, and travel times are estimates.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Contact</h2>
            <p>Questions about these terms: <a href="mailto:booking@denverlimocars.com" class="text-primary underline">booking@denverlimocars.com</a> or <a href="tel:+17206714118" class="text-primary underline">+1-720-671-4118</a>. See also our <a href="{{ url('/privacy') }}" class="text-primary underline">Privacy Policy</a>.</p>
        </div>
    </div>
</section>
@endsection
