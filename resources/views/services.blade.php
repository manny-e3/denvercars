@extends('layouts.app')

@section('title', 'Services & Fleet | DenverLimo Car Services LLC')

@section('content')
<!-- Hero Section -->
<section class="relative h-[380px] min-h-[340px] w-full flex items-center justify-center border-b border-outline/10">
    <div class="absolute inset-0 z-0">
        <img alt="DenverLimo Services & Fleet" class="w-full h-full object-cover opacity-35" src="{{ asset('images/hero.png') }}"/>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0d0d0f] via-[#0d0d0f]/70 to-black/50"></div>
    </div>
    <div class="relative z-10 text-center px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-3">DenverLimo Car Services LLC</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4 tracking-tight">Services &amp; Fleet</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">Winter-equipped luxury SUVs, executive sedans, and Sprinter vans for Aspen private chauffeur service and flat-rate Denver mountain transfers.</p>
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
                    <p class="text-xs text-primary uppercase tracking-wider mt-1">{{ $v->class }} &bull; ${{ number_format($v->hourly_rate, 0) }}/hr</p>
                    <p class="text-xs text-on-surface-variant mt-2">{{ $v->description }}</p>
                    <p class="text-[11px] text-on-surface-variant/75 mt-2">{{ $v->passengers }} passengers &bull; {{ $v->luggage }} bags</p>
                </div>
                <a href="{{ url('/book') }}?vehicle={{ urlencode($v->name) }}" class="mt-4 inline-block text-xs font-bold uppercase tracking-wider text-primary hover:text-primary-fixed">Reserve Vehicle &rarr;</a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Our Fleet — Aspen Hourly Rates Table -->
    <div class="mb-16">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Our Fleet &mdash; Aspen Hourly Rates</p>
        <h2 class="font-headline-lg text-headline-lg text-white mb-6">Aspen Chauffeur Hourly Schedule</h2>

        <div class="overflow-x-auto rounded-lg border border-outline/20 bg-surface-container">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-black text-primary text-xs uppercase tracking-wider">
                        <th class="p-4 border-b border-outline/20">Vehicle</th>
                        <th class="p-4 border-b border-outline/20">Hourly</th>
                        <th class="p-4 border-b border-outline/20">Minimum</th>
                        <th class="p-4 border-b border-outline/20">Full Day &mdash; 8 Hours</th>
                        <th class="p-4 border-b border-outline/20">Best For</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-on-surface divide-y divide-outline/10">
                    <tr>
                        <td class="p-4 font-semibold text-white">Luxury SUV &mdash; Escalade / Suburban</td>
                        <td class="p-4 font-bold text-primary">$150</td>
                        <td class="p-4">3 hours</td>
                        <td class="p-4 font-bold">$1,200</td>
                        <td class="p-4 text-on-surface-variant">The Aspen standard: skis, boots, luggage, all winter conditions</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-white">Executive Sedan</td>
                        <td class="p-4 font-bold text-primary">$120</td>
                        <td class="p-4">3 hours</td>
                        <td class="p-4 font-bold">$950</td>
                        <td class="p-4 text-on-surface-variant">Airport runs, business, couples</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-white">Mercedes S-Class</td>
                        <td class="p-4 font-bold text-primary">$230</td>
                        <td class="p-4">3 hours</td>
                        <td class="p-4">On request</td>
                        <td class="p-4 text-on-surface-variant">Special occasions, VIP arrivals</td>
                    </tr>
                    <tr>
                        <td class="p-4 font-semibold text-white">Sprinter Van &mdash; groups</td>
                        <td class="p-4 font-bold text-primary">$240</td>
                        <td class="p-4">3 hours</td>
                        <td class="p-4">On request</td>
                        <td class="p-4 text-on-surface-variant">Groups, weddings, event shuttles</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="text-xs text-on-surface-variant mt-3">Rates quoted all-in &mdash; gratuity and tax included.</p>
    </div>

    <!-- Signature Services -->
    <div>
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Signature Services</p>
        <h2 class="font-headline-lg text-headline-lg text-white mb-8">Tailored Mountain &amp; Resort Travel</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">ASE Airport Transfers</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Commercial and private jet arrivals at Aspen / Pitkin County Airport (ASE) &mdash; flight-tracked, name-sign welcome, car warmed, skis handled. ASE is about 10 minutes from downtown Aspen.
                </p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Ski-Week Chauffeur</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    One car and the same chauffeur stay with your family for the entire trip. See our <a href="{{ url('/aspen-rates') }}" class="text-primary underline">$7,500 Ski-Week package</a> on the Aspen Rates page.
                </p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Weddings &amp; Events</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Guest shuttles and late-night returns for weddings and events in Aspen, Snowmass and Denver.
                </p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-headline-md text-xl text-primary font-bold">Denver &mdash; Aspen &amp; Nightlife</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Denver to Aspen runs, plus nightlife and dining safe rides. Late-night service after 11pm is billed at 1.5x the hourly rate.
                </p>
            </div>
        </div>

        <div class="mt-10 flex flex-wrap gap-4">
            <a href="{{ url('/aspen-rates') }}" class="bg-primary text-on-primary font-label-lg px-6 py-3 rounded font-bold uppercase tracking-wider text-xs">View Aspen Rates</a>
            <a href="{{ url('/mountain-transfers') }}" class="border border-primary text-primary font-label-lg px-6 py-3 rounded font-bold uppercase tracking-wider text-xs hover:bg-surface-variant">View Mountain Transfers</a>
        </div>
    </div>
</section>
@endsection
