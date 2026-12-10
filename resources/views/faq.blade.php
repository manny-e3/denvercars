@extends('layouts.app')

@section('title', 'FAQ | DenverLimo Car Services LLC')

@section('content')
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-12 max-w-3xl">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">DenverLimo Car Services LLC</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-4">Frequently Asked Questions</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant">Answers on Aspen chauffeur rates, Denver mountain transfers, ASE pickups, and Winter 2026-27 policies.</p>
    </div>

    <div class="space-y-6 max-w-4xl">
        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">How much is a private chauffeur in Aspen?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                Luxury SUV $150 per hour, 3-hour minimum, $1,200 for 8 hours. Sedan $120/hr, Mercedes S-Class $230/hr, Sprinter $240/hr. Aspen rates are all-in &mdash; gratuity and tax included.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">How much is Denver to Aspen?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                $1,500 one way. The return is the same price, so a round trip is $3,000.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">How much is Denver to Vail, Breckenridge, Winter Park or Beaver Creek?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                $500 one way, $500 back &mdash; $1,000 round trip. Avon is $600 each way. Any resort within 120 miles of Denver is $500 each way.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">Can I book the same chauffeur for a whole ski trip?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                Yes &mdash; the Ski Week package is $7,500 for 7 days with the same chauffeur and car for your whole stay. A 6-hour Ski Day is $870 and a 10-hour Full Day is $1,500.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">Do you meet flights?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                Yes &mdash; ASE transfers for commercial and private jet arrivals, flight-tracked, with a name-sign welcome. ASE is about 10 minutes from downtown Aspen.
            </p>
        </div>

        <div class="p-6 rounded-lg bg-surface-container border border-outline/20">
            <h2 class="font-headline-md text-lg text-primary font-bold mb-2">What about late-night rides?</h2>
            <p class="text-sm text-on-surface-variant leading-relaxed">
                Service after 11pm is billed at 1.5x the hourly rate.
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
