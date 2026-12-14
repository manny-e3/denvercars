@extends('layouts.app')

@section('title', 'Privacy Policy | Colorado Mountain & Resorts Trips')

@section('content')
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-3xl mx-auto">
    <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Legal</p>
    <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-2">Privacy Policy</h1>
    <p class="text-xs text-on-surface-variant mb-10">Last updated {{ \Carbon\Carbon::create(2026, 12, 15)->format('F j, Y') }}</p>

    <div class="space-y-8 text-sm text-on-surface-variant leading-relaxed">
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Who we are</h2>
            <p>Colorado Mountain &amp; Resorts Trips provides private chauffeur service in Aspen and Snowmass and transfers from Denver to Colorado&rsquo;s mountain resorts. This policy explains what personal information we collect when you use this website or book with us, and how we use it.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">What we collect</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li><strong class="text-white">Contact details</strong> &mdash; your name, email address and phone number.</li>
                <li><strong class="text-white">Trip details</strong> &mdash; pickup and drop-off addresses, dates and times, passengers, luggage, skis, flight numbers and any notes you give us.</li>
                <li><strong class="text-white">Payment information</strong> &mdash; if you pay online, card details are entered with our payment provider and are not stored on our servers.</li>
                <li><strong class="text-white">Technical data</strong> &mdash; a session cookie that keeps your booking in progress, and standard server logs (IP address, browser, pages visited).</li>
            </ul>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">How we use it</h2>
            <ul class="list-disc pl-5 space-y-1">
                <li>To confirm, plan and carry out your trip, including tracking your flight.</li>
                <li>To send booking confirmations and contact you about your trip.</li>
                <li>To take payment and keep the records the law requires.</li>
                <li>To keep the website secure and working.</li>
            </ul>
            <p class="mt-2">We do not sell your personal information, and we do not use it for advertising.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Who we share it with</h2>
            <p>Only the people and services needed to provide your trip: your chauffeur, our payment provider, our email provider and our hosting provider. We may also share information when the law requires it.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Location suggestions</h2>
            <p>When you type an address in our booking forms, the text you type is sent to Photon (komoot / OpenStreetMap) to suggest matching places.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">How long we keep it</h2>
            <p>We keep booking records for as long as we need them to provide our service and meet tax and accounting rules, then delete them.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Your choices</h2>
            <p>You can ask to see, correct or delete the personal information we hold about you. Email <a href="mailto:booking@denverlimocars.com" class="text-primary underline">booking@denverlimocars.com</a> or call <a href="tel:+17206714118" class="text-primary underline">+1-720-671-4118</a>.</p>
        </div>
        <div>
            <h2 class="text-lg text-primary font-bold mb-2">Changes</h2>
            <p>If we change this policy we will update the date at the top of this page.</p>
        </div>
    </div>
</section>
@endsection
