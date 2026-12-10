@extends('layouts.app')

@section('title', 'Services & Fleet | Colorado Mountain & Resorts Trips')

@section('content')
<!-- Hero Section -->
<section class="relative h-[380px] min-h-[340px] w-full flex items-center justify-center border-b border-outline/10">
    <div class="absolute inset-0 z-0">
        <img alt="Colorado Mountain & Resorts Trips Services & Fleet" class="w-full h-full object-cover opacity-35" src="{{ asset('images/hero.png') }}"/>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0d0d0f] via-[#0d0d0f]/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-3">Colorado Mountain &amp; Resorts Trips</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4 tracking-tight">Services &amp; Fleet</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">Winter-equipped luxury SUVs for private trips from Denver to Vail, Aspen, Winter Park, Breckenridge, Beaver Creek and Avon.</p>
    </div>
</section>

<!-- The Fleet — One Photo Per SUV -->
<section class="py-16 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-10">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">The Fleet &mdash; One Photo Per SUV</p>
        <h2 class="font-headline-lg text-headline-lg text-white">Winter-Ready Luxury Vehicles</h2>
    </div>

    @php
        $fleetVehicles = \App\Models\Vehicle::where('status', 'Active')->get();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
        @foreach($fleetVehicles as $v)
        <div class="rounded-lg overflow-hidden bg-surface-container border border-outline/20 flex flex-col">
            <div class="h-44 overflow-hidden">
                <img src="{{ $v->image }}" alt="{{ $v->name }}" class="w-full h-full object-cover">
            </div>
            <div class="p-4 flex-grow flex flex-col justify-between">
                <div>
                    <h3 class="font-headline-md text-lg text-white font-bold">{{ $v->name }}</h3>
                    <p class="text-xs text-primary uppercase tracking-wider mt-1">{{ $v->class }}</p>
                    <p class="text-xs text-on-surface-variant mt-2">{{ $v->description }}</p>
                    <p class="text-[11px] text-on-surface-variant/75 mt-2">{{ $v->passengers }} passengers &bull; {{ $v->luggage }} bags</p>
                </div>
                <a href="{{ url('/book') }}?vehicle={{ urlencode($v->name) }}" class="mt-4 inline-block text-xs font-bold uppercase tracking-wider text-primary hover:text-primary-fixed">Reserve Vehicle &rarr;</a>
            </div>
        </div>
        @endforeach
    </div>
    <div class="-mt-12 mb-16">@include('partials.fleet-photo-credits')</div>

    <!-- Resort Trip Prices -->
    @php $destinations = \App\Models\PricingRate::getResortDestinationsWithRates(); @endphp
    <div class="mb-16">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Resort Trip Prices</p>
        <h2 class="font-headline-lg text-headline-lg text-white mb-6">One Flat Price per Resort, Each Way</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($destinations as $city => $meta)
            <div class="p-4 rounded-lg bg-surface-container border border-outline/20 text-center">
                <p class="text-xs text-primary uppercase tracking-widest mb-1">{{ $city }}</p>
                <p class="text-white font-bold text-xl">${{ number_format($meta['rate'], 0) }}</p>
                <p class="text-[10px] uppercase tracking-wider text-on-surface-variant">each way</p>
            </div>
            @endforeach
        </div>
        <p class="text-xs text-on-surface-variant mt-3">The price is the same whichever vehicle you choose. Return trips cost the same as the trip out. <a href="{{ url('/mountain-transfers') }}" class="text-primary underline">Full rate table &rarr;</a></p>
    </div>

    <!-- What's Included -->
    <div>
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">What&rsquo;s Included</p>
        <h2 class="font-headline-lg text-headline-lg text-white mb-8">Door-to-Door Mountain &amp; Resort Travel</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Denver Airport Pickups</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Commercial and private jet arrivals at Denver International (DEN) &mdash; flight-tracked, name-sign welcome, skis and luggage handled.
                </p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Return at the Same Price</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Book your ride back from the resort when you book the trip out. Each direction is charged at the same flat rate.
                </p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Built for Ski Trips</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Room for skis, boots and luggage in all winter conditions, with chauffeurs who drive I-70 and the mountain passes every day.
                </p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Door to Door</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Pickup anywhere in Denver, dropped at your resort, hotel or home in Vail, Aspen, Winter Park, Breckenridge, Beaver Creek or Avon.
                </p>
            </div>
        </div>

        <div class="mt-10 flex flex-wrap gap-4">
            <a href="{{ url('/book') }}" class="bg-primary text-on-primary font-label-lg px-6 py-3 rounded font-bold uppercase tracking-wider text-xs">Book a Resort Trip</a>
            <a href="{{ url('/mountain-transfers') }}" class="border border-primary text-primary font-label-lg px-6 py-3 rounded font-bold uppercase tracking-wider text-xs hover:bg-surface-variant">View Resort Trip Rates</a>
        </div>
    </div>
</section>
@endsection
