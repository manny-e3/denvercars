@extends('layouts.app')

@section('title', 'Aspen Private Chauffeur Rates | SUV $150/hr — DenverLimo')

@section('content')
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-10">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Aspen &bull; Snowmass &bull; Denver &bull; Winter 2026-27</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4">Aspen Private Chauffeur Rates</h1>
        <p class="font-body-lg text-body-lg text-primary italic" style="font-family:'Playfair Display',serif;">
            &ldquo;Wheels down at Aspen &mdash; fireside in ten minutes. One car, one chauffeur, all day.&rdquo;
        </p>
    </div>

    <!-- Aspen Hourly Rates Table -->
    <div class="overflow-x-auto rounded-lg border border-outline/20 bg-surface-container mb-4">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-black text-primary text-xs uppercase tracking-wider">
                    <th class="p-4 border-b border-outline/20">Vehicle</th>
                    <th class="p-4 border-b border-outline/20">Hourly</th>
                    <th class="p-4 border-b border-outline/20">Minimum</th>
                    <th class="p-4 border-b border-outline/20">Full Day &mdash; 8 Hours</th>
                </tr>
            </thead>
            <tbody class="text-sm text-on-surface divide-y divide-outline/10">
                <tr>
                    <td class="p-4 font-semibold text-white">Luxury SUV &mdash; Escalade / Suburban</td>
                    <td class="p-4 font-bold text-primary">$150</td>
                    <td class="p-4">3 hours</td>
                    <td class="p-4 font-bold">$1,200</td>
                </tr>
                <tr>
                    <td class="p-4 font-semibold text-white">Executive Sedan</td>
                    <td class="p-4 font-bold text-primary">$120</td>
                    <td class="p-4">3 hours</td>
                    <td class="p-4 font-bold">$950</td>
                </tr>
                <tr>
                    <td class="p-4 font-semibold text-white">Mercedes S-Class</td>
                    <td class="p-4 font-bold text-primary">$230</td>
                    <td class="p-4">3 hours</td>
                    <td class="p-4">On request</td>
                </tr>
                <tr>
                    <td class="p-4 font-semibold text-white">Sprinter Van &mdash; groups</td>
                    <td class="p-4 font-bold text-primary">$240</td>
                    <td class="p-4">3 hours</td>
                    <td class="p-4">On request</td>
                </tr>
            </tbody>
        </table>
    </div>
    <p class="text-xs text-on-surface-variant mb-14">
        Rates quoted all-in &mdash; gratuity and tax included. The SUV is the Aspen standard: room for skis, boots and luggage, in all winter conditions.
    </p>

    <!-- Day & Week Packages — Luxury SUV -->
    <div class="mb-14">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-4">Day &amp; Week Packages &mdash; Luxury SUV</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 rounded-lg bg-surface-container border border-primary/30 space-y-2">
                <p class="text-sm font-bold text-white">Ski Day &mdash; 6 hours</p>
                <p class="text-3xl font-bold text-primary" style="font-family:'Playfair Display',serif;">$870</p>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Slopes, lunch and apres-ski, with your chauffeur waiting &mdash; no parking, no cold car.
                </p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-primary/30 space-y-2">
                <p class="text-sm font-bold text-white">Full Day &mdash; 10 hours</p>
                <p class="text-3xl font-bold text-primary" style="font-family:'Playfair Display',serif;">$1,500</p>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    A full Aspen day, start to finish: skiing, shopping, dinner and nightlife.
                </p>
            </div>
            <div class="p-6 rounded-lg bg-surface-container border border-primary/30 space-y-2">
                <p class="text-sm font-bold text-white">Ski Week &mdash; 7 days</p>
                <p class="text-3xl font-bold text-primary" style="font-family:'Playfair Display',serif;">$7,500</p>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    The same chauffeur and car for the whole stay. Our best value in peak season.
                </p>
            </div>
        </div>
    </div>

    <!-- Signature Services & Good To Know — Aspen -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-4">Signature Services</p>
            <ul class="space-y-2.5 text-sm text-on-surface-variant list-disc pl-5">
                <li><strong>ASE airport transfers</strong> &mdash; commercial and private jet arrivals, flight-tracked, name-sign welcome, car warmed, skis handled.</li>
                <li><strong>Ski-week chauffeur</strong> &mdash; one car stays with your family for the entire trip.</li>
                <li><strong>Weddings &amp; events</strong> &mdash; guest shuttles and late-night returns.</li>
                <li><strong>Denver &ndash; Aspen runs</strong> and nightlife &amp; dining safe rides.</li>
            </ul>
        </div>
        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-4">Good To Know</p>
            <ul class="space-y-2.5 text-sm text-on-surface-variant list-disc pl-5">
                <li>Late-night service after 11pm is billed at 1.5x the hourly rate.</li>
                <li>Christmas &ndash; New Year and Presidents&rsquo; Week sell out first &mdash; please book early.</li>
                <li>Five weekday bookings (10 hours a day) are quoted as a week package on request.</li>
                <li>Aspen / Pitkin County Airport (ASE) is about 10 minutes from downtown Aspen.</li>
                <li>Rates effective Winter 2026-27 and subject to availability.</li>
            </ul>
        </div>
    </div>

    <div class="p-5 rounded-lg bg-black border border-primary/30 mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <span class="font-bold text-white text-base" style="font-family:'Playfair Display',serif;">DenverLimo Car Services LLC</span>
        <span class="text-xs uppercase tracking-widest text-primary">For bookings, ask your concierge or contact DenverLimo Car Services LLC directly</span>
    </div>

    <div class="flex flex-wrap gap-4 items-center">
        <a href="{{ url('/book') }}?service=Aspen+hourly" class="bg-primary text-on-primary font-label-lg px-8 py-3.5 rounded font-bold uppercase tracking-wider text-xs">
            Book Aspen Chauffeur
        </a>
        <a href="{{ url('/mountain-transfers') }}" class="text-sm text-primary hover:underline">
            Need Denver to Aspen flat-rate transfer? View Mountain Transfers &rarr;
        </a>
    </div>
</section>
@endsection
