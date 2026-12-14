@extends('layouts.app')

@section('title', 'FAQ — Aspen Chauffeur & Denver Mountain Transfer Prices | Colorado Mountain & Resorts Trips')

@section('content')
@php
    $d    = \App\Models\PricingRate::getResortDestinationsWithRates();
    $r    = \App\Models\PricingRate::aspenRates();
    $any  = $d[\App\Models\PricingRate::ANY_RESORT]['rate'];
    $m    = fn ($n) => '$' . number_format($n, 0);
    $late = rtrim(rtrim(number_format($r['aspen_late_night_multiplier'], 2), '0'), '.');
    $faqs = [
        ['How much is a private chauffeur in Aspen?',
         'Luxury SUV ' . $m($r['aspen_suv_hourly']) . ' per hour, ' . (int) $r['aspen_minimum_hours'] . '-hour minimum, ' . $m($r['aspen_suv_full_day_8']) . ' for 8 hours. Sedan ' . $m($r['aspen_sedan_hourly']) . '/hr, Mercedes S-Class ' . $m($r['aspen_sclass_hourly']) . '/hr, Sprinter ' . $m($r['aspen_sprinter_hourly']) . '/hr. Aspen rates are all-in — gratuity and tax included.'],
        ['How much is Denver to Aspen?',
         $m($d['Aspen']['rate']) . ' one way. The return is the same price, so a round trip is ' . $m($d['Aspen']['rate'] * 2) . '.'],
        ['How much is Denver to Vail, Breckenridge, Winter Park or Beaver Creek?',
         $m($d['Vail']['rate']) . ' one way, ' . $m($d['Vail']['rate']) . ' back — ' . $m($d['Vail']['rate'] * 2) . ' round trip. Avon is ' . $m($d['Avon']['rate']) . ' each way. Any resort within 120 miles of Denver is ' . $m($any) . ' each way.'],
        ['Can I book the same chauffeur for a whole ski trip?',
         'Yes — the Ski Week package is ' . $m($r['aspen_ski_week_7']) . ' for 7 days with the same chauffeur and car for your whole stay. A 6-hour Ski Day is ' . $m($r['aspen_ski_day_6']) . ' and a 10-hour Full Day is ' . $m($r['aspen_full_day_10']) . '.'],
        ['Do you meet flights?',
         'Yes — ASE transfers for commercial and private jet arrivals, flight-tracked, with a name-sign welcome. ASE is about 10 minutes from downtown Aspen. We also meet Denver International (DEN) arrivals for mountain transfers.'],
        ['What about late-night rides?',
         'Service after 11pm is billed at ' . $late . 'x the hourly rate.'],
        ['Is the return trip the same price?',
         'Yes, on mountain transfers. The return costs the same as the trip out, so a round trip is the one-way price charged twice — one charge for each direction.'],
        ['When should I book?',
         'As early as you can — Christmas – New Year and Presidents’ Week sell out first.'],
    ];
@endphp
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-12 max-w-3xl">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Questions &amp; Good to Know</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4">Frequently Asked Questions</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Aspen chauffeur rates, mountain transfer prices, flights and Winter 2026-27 booking.</p>
    </div>

    <div class="space-y-6 max-w-4xl">
        @foreach($faqs as [$q, $a])
        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">{{ $q }}</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">{{ $a }}</p>
        </div>
        @endforeach
    </div>

    <div class="mt-10 flex flex-wrap gap-3">
        <a href="{{ url('/book') }}" class="bg-primary text-on-primary font-label-lg px-8 py-3.5 rounded font-bold uppercase tracking-wider text-xs inline-block">Book Now</a>
        <a href="{{ url('/aspen-chauffeur') }}" class="border border-primary text-primary px-8 py-3.5 rounded font-bold uppercase tracking-wider text-xs inline-block">Aspen Rates</a>
        <a href="{{ url('/mountain-transfers') }}" class="border border-primary text-primary px-8 py-3.5 rounded font-bold uppercase tracking-wider text-xs inline-block">Mountain Transfers</a>
    </div>
</section>
@endsection
