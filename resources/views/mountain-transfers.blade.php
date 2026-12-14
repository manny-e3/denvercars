@extends('layouts.app')

@section('title', 'Denver to Aspen, Vail & Breckenridge Transfers — Flat Rates | Colorado Mountain & Resorts Trips')

@section('content')
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-10">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Colorado Mountain &amp; Resorts Trips &bull; Winter 2026-27</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4">Mountain Transfers from Denver</h1>
        <p class="font-body-lg text-body-lg text-primary italic" style="font-family:'Playfair Display',serif;">
            &ldquo;Denver to the mountains, door to door &mdash; one flat price, each way.&rdquo;
        </p>
    </div>

    <!-- Flat-Rate Table -->
    <div class="overflow-x-auto rounded-lg border border-outline/20 bg-surface-container mb-4">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-black text-primary text-xs uppercase tracking-wider">
                    <th class="p-4 border-b border-outline/20">Destination</th>
                    <th class="p-4 border-b border-outline/20">Distance</th>
                    <th class="p-4 border-b border-outline/20">One Way</th>
                    <th class="p-4 border-b border-outline/20">Return Trip</th>
                    <th class="p-4 border-b border-outline/20">Round Trip</th>
                    <th class="p-4 border-b border-outline/20"></th>
                </tr>
            </thead>
            <tbody class="text-sm text-on-surface divide-y divide-outline/10">
                @foreach($destinations as $city => $meta)
                <tr>
                    <td class="p-4">
                        <span class="font-semibold text-white">Denver to {{ !empty($meta['other']) ? 'any resort within 120 miles' : $city }}</span>
                        <span class="block text-xs text-on-surface-variant">{{ $meta['tagline'] }}</span>
                    </td>
                    <td class="p-4 text-on-surface-variant whitespace-nowrap">@if(!empty($meta['other'])) Up to {{ $meta['miles'] }} mi from Denver @else ~{{ $meta['miles'] }} mi &bull; {{ $meta['drive_time'] }} @endif</td>
                    <td class="p-4 font-bold text-primary">${{ number_format($meta['rate'], 0) }}</td>
                    <td class="p-4 font-bold text-primary">${{ number_format($meta['rate'], 0) }}</td>
                    <td class="p-4 font-bold">${{ number_format($meta['rate'] * 2, 0) }}</td>
                    <td class="p-4 text-right">
                        <a href="{{ url('/book') }}?destination={{ urlencode($city) }}" class="text-xs font-bold uppercase tracking-wider text-primary hover:underline whitespace-nowrap">Book &rarr;</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <p class="text-xs text-on-surface-variant mb-12">
        Return trips are the same price as the trip out. Round-trip totals above are the one-way price charged twice &mdash; one charge for each direction.
    </p>

    <!-- How it works / Good to know -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        <div class="p-6 rounded-lg bg-surface-container border border-primary/25 space-y-3">
            <h2 class="font-headline-md text-xl text-primary font-bold">How It Works</h2>
            <ul class="space-y-2 text-sm text-on-surface-variant list-disc pl-5">
                <li><strong>Flat price per trip</strong> &mdash; the price for your destination is the price, each way.</li>
                <li><strong>Return at the same price</strong> &mdash; book your ride back for exactly the same rate.</li>
                <li><strong>Door to door</strong> &mdash; pickup in Denver, dropped at your resort, hotel or home.</li>
            </ul>
        </div>
        <div class="p-6 rounded-lg bg-surface-container border border-primary/25 space-y-3">
            <h2 class="font-headline-md text-xl text-primary font-bold">Good to Know</h2>
            <ul class="space-y-2 text-sm text-on-surface-variant list-disc pl-5">
                <li><strong>120-mile flat rate</strong> &mdash; any resort not more than 120 miles from Denver is ${{ number_format($destinations[\App\Models\PricingRate::ANY_RESORT]['rate'], 0) }} each way.</li>
                <li><strong>Aspen is the long run</strong> &mdash; priced separately at ${{ number_format($destinations['Aspen']['rate'], 0) }} each way. Need a chauffeur once you are there? See <a href="{{ url('/aspen-chauffeur') }}" class="text-primary underline">Aspen rates</a>.</li>
                <li><strong>Christmas &ndash; New Year and Presidents&rsquo; Week</strong> sell out first &mdash; please book early.</li>
            </ul>
        </div>
    </div>

    <div class="p-5 rounded-lg bg-black border border-primary/30 mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <span class="font-bold text-white text-base tracking-widest uppercase" style="font-family:'Playfair Display',serif;">Colorado Mountain <span style="color:#c9a86a;">&amp; Resorts Trips</span></span>
        <span class="text-xs uppercase tracking-widest text-primary">For bookings, ask your concierge or contact us directly</span>
    </div>

    <p class="text-xs text-on-surface-variant mb-8">
        Rates effective Winter 2026-27 and subject to availability. All prices are per trip, one way, unless shown as a round trip.
    </p>

    <div class="flex flex-wrap gap-4 items-center">
        <a href="{{ url('/book') }}" class="bg-primary text-on-primary font-label-lg px-8 py-3.5 rounded font-bold uppercase tracking-wider text-xs">
            Book a Mountain Transfer
        </a>
    </div>
</section>
@endsection
