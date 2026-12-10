@extends('layouts.app')

@section('title', 'FAQ | Colorado Mountain & Resorts Trips')

@section('content')
@php $destinations = \App\Models\PricingRate::getResortDestinationsWithRates(); @endphp
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-12 max-w-3xl">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Colorado Mountain &amp; Resorts Trips</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4">Frequently Asked Questions</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Answers on resort trip prices, airport pickups and Winter 2026-27 booking.</p>
    </div>

    <div class="space-y-6 max-w-4xl">
        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">Which resorts do you go to?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                We run trips from Denver to six Colorado resorts: {{ implode(', ', array_slice(array_keys($destinations), 0, -1)) }} and {{ array_key_last($destinations) }}. We don&rsquo;t take bookings to other destinations.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">How much is a trip to each resort?</h2>
            <ul class="text-sm text-on-surface-variant leading-relaxed list-disc pl-5 space-y-1">
                @foreach($destinations as $city => $meta)
                    <li>Denver to {{ $city }}: <strong class="text-white">${{ number_format($meta['rate'], 0) }}</strong> one way, ${{ number_format($meta['rate'] * 2, 0) }} round trip.</li>
                @endforeach
            </ul>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">Is the return trip the same price?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                Yes. The return costs the same as the trip out, so a round trip is the one-way price charged twice &mdash; one charge for each direction.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">Does the price change with the vehicle or number of passengers?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                No. The price is set by the resort you travel to. Choose the vehicle that fits your group, skis and luggage.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">Do you meet flights?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                Yes. We pick up commercial and private jet arrivals at Denver International (DEN), track your flight and wait with a name sign. Add your flight number when you book.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">When should I book?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                As early as you can &mdash; Christmas &ndash; New Year and Presidents&rsquo; Week sell out first.
            </p>
        </div>
    </div>

    <div class="mt-10">
        <a href="{{ url('/book') }}" class="bg-primary text-on-primary font-label-lg px-8 py-3.5 rounded font-bold uppercase tracking-wider text-xs inline-block">
            Book Now
        </a>
    </div>
</section>
@endsection
