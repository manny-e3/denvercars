@extends('layouts.app')

@section('title', 'Services & Fleet — Aspen Chauffeur & Mountain Transfers | Colorado Mountain & Resorts Trips')

@section('content')
@php
    $fleetVehicles = \App\Models\Vehicle::where('status', 'Active')->get();
    $destinations  = \App\Models\PricingRate::getResortDestinationsWithRates();
    $r             = \App\Models\PricingRate::aspenRates();
    $minHrs        = (int) $r['aspen_minimum_hours'];
    $late          = rtrim(rtrim(number_format($r['aspen_late_night_multiplier'], 2), '0'), '.');
    $rateRows = [
        ['name' => 'Luxury SUV', 'sub' => 'Escalade / Suburban', 'hourly' => $r['aspen_suv_hourly'],      'day' => $r['aspen_suv_full_day_8'],   'best' => 'The Aspen standard: skis, boots, luggage, all winter conditions', 'book' => url('/') . '?service_type=hourly&package=hourly#book'],
        ['name' => 'Executive Sedan', 'sub' => '',                'hourly' => $r['aspen_sedan_hourly'],    'day' => $r['aspen_sedan_full_day_8'], 'best' => 'Airport runs, business, couples',                             'book' => url('/book') . '?service=Aspen+hourly&vehicle=Executive+Sedan'],
        ['name' => 'Mercedes S-Class', 'sub' => '',               'hourly' => $r['aspen_sclass_hourly'],   'day' => null,                         'best' => 'Special occasions, VIP arrivals',                             'book' => url('/book') . '?service=Aspen+hourly&vehicle=Mercedes+S-Class'],
        ['name' => 'Sprinter Van', 'sub' => 'groups',             'hourly' => $r['aspen_sprinter_hourly'], 'day' => null,                         'best' => 'Groups, weddings, event shuttles',                            'book' => url('/book') . '?service=Aspen+hourly&vehicle=Sprinter+Van'],
    ];
@endphp

<!-- Hero Section -->
<section class="relative h-[380px] min-h-[340px] w-full flex items-center justify-center border-b border-outline/10">
    <div class="absolute inset-0 z-0">
        <img alt="Luxury SUV in the Colorado mountains" class="w-full h-full object-cover opacity-35" src="{{ asset('images/hero.png') }}"/>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0d0d0f] via-[#0d0d0f]/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-3">Denver &bull; Aspen &bull; Colorado Mountains</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4 tracking-tight">Services &amp; Fleet</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">Private chauffeurs in Aspen and Snowmass by the hour, the day or the ski week &mdash; and flat-rate mountain transfers from Denver.</p>
    </div>
</section>

<section class="py-16 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">

    <!-- The Fleet — One Photo Per SUV -->
    <div class="mb-10">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">The Fleet &mdash; One Photo Per SUV</p>
        <h2 class="font-headline-lg text-headline-lg text-white">Winter-Ready Luxury SUVs</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-4">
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
            </div>
        </div>
        @endforeach
    </div>
    <div class="mb-16">@include('partials.fleet-photo-credits')</div>

    <!-- Our Fleet — Aspen Hourly Rates -->
    <div class="mb-16">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Our Fleet &mdash; Aspen Hourly Rates</p>
        <h2 class="font-headline-lg text-headline-lg text-white mb-6">Private Chauffeur, All-In</h2>
        <div class="overflow-x-auto rounded-lg border border-outline/20 bg-surface-container">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black text-primary text-xs uppercase tracking-wider">
                        <th class="p-4 border-b border-outline/20">Vehicle</th>
                        <th class="p-4 border-b border-outline/20">Hourly</th>
                        <th class="p-4 border-b border-outline/20">Minimum</th>
                        <th class="p-4 border-b border-outline/20">Full Day &mdash; 8 Hours</th>
                        <th class="p-4 border-b border-outline/20">Best For</th>
                        <th class="p-4 border-b border-outline/20"></th>
                    </tr>
                </thead>
                <tbody class="text-sm text-on-surface divide-y divide-outline/10">
                    @foreach($rateRows as $row)
                    <tr>
                        <td class="p-4"><span class="font-bold text-white">{{ $row['name'] }}</span>@if($row['sub']) <span class="text-on-surface-variant">&mdash; {{ $row['sub'] }}</span>@endif</td>
                        <td class="p-4 font-bold text-primary">${{ number_format($row['hourly']) }}</td>
                        <td class="p-4">{{ $minHrs }} hours</td>
                        <td class="p-4 {{ $row['day'] ? 'font-bold text-primary' : 'text-on-surface-variant' }}">{{ $row['day'] ? '$' . number_format($row['day']) : 'On request' }}</td>
                        <td class="p-4 text-on-surface-variant">{{ $row['best'] }}</td>
                        <td class="p-4 text-right whitespace-nowrap"><a href="{{ $row['book'] }}" class="text-xs font-bold uppercase tracking-wider text-primary hover:underline">Book &rarr;</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="text-xs text-on-surface-variant mt-3">
            Rates quoted all-in &mdash; gratuity and tax included. The four SUVs pictured above are our fleet; sedan, S-Class and Sprinter are arranged on request.
            <a href="{{ url('/aspen-chauffeur') }}" class="text-primary underline">Aspen day &amp; week packages &rarr;</a>
        </p>
    </div>

    <!-- Signature Services -->
    <div class="mb-16">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Signature Services</p>
        <h2 class="font-headline-lg text-headline-lg text-white mb-8">How We Can Help</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">ASE Airport Transfers</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">Commercial and private jet arrivals at Aspen / Pitkin County Airport (ASE) &mdash; flight-tracked, name-sign welcome, car warmed, skis handled. ASE is about 10 minutes from downtown Aspen.</p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Ski-Week Chauffeur</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">One car and the same chauffeur stay with your family for the entire trip &mdash; the ${{ number_format($r['aspen_ski_week_7']) }} ski-week package. <a href="{{ url('/aspen-chauffeur') }}" class="text-primary underline">See Aspen rates</a></p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Weddings &amp; Events</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">Guest shuttles and late-night returns for weddings and events in Aspen, Snowmass and Denver. <a href="{{ url('/book') }}?service=Wedding+or+event" class="text-primary underline">Request a quote</a></p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Denver &mdash; Aspen &amp; Nightlife</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">Denver to Aspen runs, plus nightlife and dining safe rides. Late-night service after 11pm is billed at {{ $late }}x the hourly rate.</p>
            </div>
        </div>
    </div>

    <!-- Mountain Transfers (link, not a copy of the full table) -->
    <div class="p-6 md:p-8 rounded-lg bg-surface-container border border-primary/25 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Mountain Transfers from Denver</p>
            <p class="text-white text-lg" style="font-family:'Playfair Display',serif;">Denver to the resorts from ${{ number_format(min(array_column($destinations, 'rate'))) }} each way</p>
            <p class="text-sm text-on-surface-variant mt-1">Vail, Breckenridge, Winter Park, Beaver Creek, Avon, Aspen and any resort within 120 miles. Return at the same price.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ url('/mountain-transfers') }}" class="border border-primary text-primary px-6 py-3 rounded font-bold uppercase tracking-wider text-xs hover:bg-surface-variant">Mountain Transfer Rates</a>
            <a href="{{ url('/book') }}" class="bg-primary text-on-primary px-6 py-3 rounded font-bold uppercase tracking-wider text-xs">Book Now</a>
        </div>
    </div>
</section>
@endsection
