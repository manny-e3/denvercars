@extends('layouts.app')

@section('title')
Aspen Private Chauffeur Rates | SUV ${{ number_format(\App\Models\PricingRate::aspenRates()['aspen_suv_hourly']) }}/hr — Colorado Mountain &amp; Resorts Trips
@endsection

@section('content')
@php
    $r = $rates;
    $min = (int) $r['aspen_minimum_hours'];
    $late = rtrim(rtrim(number_format($r['aspen_late_night_multiplier'], 2), '0'), '.');
    $bookUrl = fn ($package) => url('/') . '?' . http_build_query(['service_type' => 'hourly', 'package' => $package]) . '#book';
    $vehicles = [
        ['name' => 'Luxury SUV — Escalade / Suburban', 'hourly' => $r['aspen_suv_hourly'],      'full_day' => $r['aspen_suv_full_day_8'],   'bookable' => true],
        ['name' => 'Executive Sedan',                  'hourly' => $r['aspen_sedan_hourly'],    'full_day' => $r['aspen_sedan_full_day_8'], 'bookable' => false],
        ['name' => 'Mercedes S-Class',                 'hourly' => $r['aspen_sclass_hourly'],   'full_day' => null,                         'bookable' => false],
        ['name' => 'Sprinter Van — groups',            'hourly' => $r['aspen_sprinter_hourly'], 'full_day' => null,                         'bookable' => false],
    ];
    $cards = [
        ['key' => 'ski_day',  'eyebrow' => 'Ski Day · 6 Hours',   'price' => $r['aspen_ski_day_6'],   'text' => 'Slopes, lunch and après-ski, with your chauffeur waiting — no parking, no cold car.'],
        ['key' => 'full_day', 'eyebrow' => 'Full Day · 10 Hours', 'price' => $r['aspen_full_day_10'], 'text' => 'A full Aspen day, start to finish: skiing, shopping, dinner and nightlife.'],
        ['key' => 'ski_week', 'eyebrow' => 'Ski Week · 7 Days',   'price' => $r['aspen_ski_week_7'],  'text' => 'The same chauffeur and car for the whole stay. Our best value in peak season.'],
    ];
@endphp

<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-10">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Aspen &bull; Snowmass &bull; Denver &bull; Winter 2026-27</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4">Aspen Private Chauffeur</h1>
        <p class="font-body-lg text-body-lg text-primary italic" style="font-family:'Playfair Display',serif;">
            &ldquo;Wheels down at Aspen &mdash; fireside in ten minutes. One car, one chauffeur, all day.&rdquo;
        </p>
    </div>

    <!-- Hourly rates -->
    <h2 class="text-sm font-bold uppercase tracking-[0.2em] text-white mb-3">Aspen Private Chauffeur Rates</h2>
    <div class="overflow-x-auto rounded-lg border border-outline/20 bg-surface-container mb-3">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-black text-primary text-xs uppercase tracking-wider">
                    <th class="p-4 border-b border-outline/20">Vehicle</th>
                    <th class="p-4 border-b border-outline/20 text-right">Hourly</th>
                    <th class="p-4 border-b border-outline/20 text-right">Minimum</th>
                    <th class="p-4 border-b border-outline/20 text-right">Full Day &mdash; 8 Hours</th>
                    <th class="p-4 border-b border-outline/20"></th>
                </tr>
            </thead>
            <tbody class="text-sm text-on-surface divide-y divide-outline/10">
                @foreach($vehicles as $v)
                <tr class="{{ $v['bookable'] ? 'bg-primary/10' : '' }}">
                    <td class="p-4 {{ $v['bookable'] ? 'font-bold text-white' : 'text-on-surface' }}">{{ $v['name'] }}</td>
                    <td class="p-4 text-right {{ $v['bookable'] ? 'font-bold text-primary' : '' }}">${{ number_format($v['hourly']) }}</td>
                    <td class="p-4 text-right {{ $v['bookable'] ? 'font-bold' : '' }}">{{ $min }} hours</td>
                    <td class="p-4 text-right {{ $v['bookable'] ? 'font-bold text-primary' : '' }}">{{ $v['full_day'] ? '$' . number_format($v['full_day']) : 'On request' }}</td>
                    <td class="p-4 text-right whitespace-nowrap">
                        @if($v['bookable'])
                            <a href="{{ $bookUrl('hourly') }}" class="text-xs font-bold uppercase tracking-wider text-primary hover:underline">Book &rarr;</a>
                        @else
                            <a href="{{ url('/contact') }}" class="text-xs font-bold uppercase tracking-wider text-on-surface-variant hover:text-primary">Request &rarr;</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-xs text-on-surface-variant mb-12">
        Rates quoted all-in &mdash; gratuity and tax included. The SUV is the Aspen standard: room for skis, boots and luggage, in all winter conditions.
        Luxury SUVs book online; the sedan, S-Class and Sprinter are arranged on request.
    </p>

    <!-- Packages -->
    <h2 class="text-sm font-bold uppercase tracking-[0.2em] text-white mb-3">Day &amp; Week Packages &mdash; Luxury SUV</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        @foreach($cards as $c)
        <div class="p-6 rounded-lg bg-surface-container border border-outline/20 flex flex-col" style="border-top:3px solid #c5a059;">
            <p class="text-xs uppercase tracking-[0.18em] text-on-surface-variant mb-2">{{ $c['eyebrow'] }}</p>
            <p class="text-4xl text-white mb-3" style="font-family:'Playfair Display',serif;">${{ number_format($c['price']) }}</p>
            <p class="text-sm text-on-surface-variant flex-1">{{ $c['text'] }}</p>
            <a href="{{ $bookUrl($c['key']) }}" class="mt-5 inline-block text-center bg-primary text-on-primary px-5 py-3 rounded font-bold uppercase tracking-widest text-xs hover:bg-primary-fixed transition-colors">Book {{ explode(' · ', $c['eyebrow'])[0] }}</a>
        </div>
        @endforeach
    </div>

    <!-- Signature services / Good to know -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="p-6 rounded-lg bg-surface-container border border-primary/25 space-y-3">
            <h2 class="text-sm font-bold uppercase tracking-[0.2em] text-primary">Signature Services</h2>
            <ul class="space-y-2 text-sm text-on-surface-variant list-disc pl-5">
                <li><strong class="text-white">ASE airport transfers</strong> &mdash; commercial and private jet arrivals, flight-tracked, name-sign welcome, car warmed, skis handled.</li>
                <li><strong class="text-white">Ski-week chauffeur</strong> &mdash; one car stays with your family for the entire trip.</li>
                <li><strong class="text-white">Weddings &amp; events</strong> &mdash; guest shuttles and late-night returns.</li>
                <li><strong class="text-white">Denver &ndash; Aspen runs</strong> and nightlife &amp; dining safe rides.</li>
            </ul>
        </div>
        <div class="p-6 rounded-lg bg-surface-container border border-outline/20 space-y-3">
            <h2 class="text-sm font-bold uppercase tracking-[0.2em] text-primary">Good to Know</h2>
            <ul class="space-y-2 text-sm text-on-surface-variant list-disc pl-5">
                <li>Late-night service after 11 PM is billed at {{ $late }}&times; the hourly rate &mdash; added automatically when you book.</li>
                <li>Christmas &ndash; New Year and Presidents&rsquo; Week sell out first &mdash; please book early.</li>
                <li>Five weekday bookings (10 hours a day) are quoted as a week package on request.</li>
            </ul>
        </div>
    </div>

    <div class="p-6 md:p-8 rounded-lg bg-black border border-outline/20 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <p class="text-white text-lg" style="font-family:'Playfair Display',serif;">Ready for Aspen?</p>
            <p class="text-sm text-on-surface-variant">Book online, ask your concierge, or call us directly.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ $bookUrl('hourly') }}" class="bg-primary text-on-primary px-6 py-3 rounded font-bold uppercase tracking-widest text-xs hover:bg-primary-fixed transition-colors">Book Aspen Chauffeur</a>
            <a href="tel:+17206714118" class="border border-primary/60 text-primary px-6 py-3 rounded font-bold uppercase tracking-widest text-xs hover:bg-primary/10 transition-colors">Call +1-720-671-4118</a>
        </div>
    </div>
    <p class="text-xs text-on-surface-variant mt-4">Aspen / Pitkin County Airport (ASE) is about 10 minutes from downtown Aspen. Rates effective Winter 2026-27 and subject to availability.</p>
</section>
@endsection
