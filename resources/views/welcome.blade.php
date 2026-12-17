@extends('layouts.app')

@section('title', 'Private Chauffeur in Aspen & Denver Mountain Transfers | Colorado Mountain & Resorts Trips')

@section('content')

{{-- ============================================================
     RESPONSIVE STYLES
     ============================================================ --}}
<style>
/* ---- Widget grids ---- */
.widget-row1 { display:grid; grid-template-columns:1.55fr 1.55fr 115px 115px; gap:10px; margin-bottom:10px; align-items:start; }
.widget-row2 { display:grid; grid-template-columns:185px 1fr 1.1fr; gap:10px; align-items:end; }
.widget-row2.is-round { grid-template-columns:150px 1fr 150px 1fr 1.1fr; }
.trip-type { display:inline-flex; gap:4px; margin-bottom:14px; padding:3px; background:#f3f4f6; border-radius:999px; }
.trip-type label { cursor:pointer; margin:0; }
.trip-type input { position:absolute; opacity:0; pointer-events:none; }
.trip-type span { display:block; padding:6px 16px; border-radius:999px; font-family:Montserrat,sans-serif; font-size:.76rem; font-weight:600; color:#6b7280; transition:all .15s; }
.trip-type input:checked + span { background:#fff; color:#111; box-shadow:0 1px 3px rgba(0,0,0,.12); }
.trip-type input:focus-visible + span { outline:2px solid #c5a059; outline-offset:1px; }

/* ---- Reserve Now spinner ---- */
.btn-spinner { width:16px;height:16px;border:2px solid rgba(255,255,255,.45);border-top-color:#fff;border-radius:50%;display:inline-block;animation:btn-spin .7s linear infinite; }
@keyframes btn-spin { to { transform:rotate(360deg); } }
#resort-search-btn:disabled { cursor:not-allowed;opacity:.75 !important; }

/* ---- Service tabs ---- */
.svc-tab { padding:14px 28px;font-family:Montserrat,sans-serif;font-size:.88rem;font-weight:600;color:#6b7280;background:transparent;border:none;border-bottom:2px solid transparent;cursor:pointer;letter-spacing:.01em; }
.svc-tab.is-active { color:#111;background:#fff;border-bottom-color:#c5a059; }
.pkg-grid { display:grid;grid-template-columns:1fr 92px;gap:8px; }
.pkg-grid.no-hours { grid-template-columns:1fr; }
.pkg-grid.hours-only { grid-template-columns:1fr; }
.pkg-grid.hours-only #pkg-col { display:none; }

/* ---- Hero ---- */
.hero-inner  { min-height:560px; padding-top:96px; padding-bottom:180px; }
.hero-text   { max-width:520px; }
.widget-wrap { margin-top:-90px; }
.widget-box  { max-width:860px; margin-left:auto; margin-right:auto; }

/* ---- Tablet (≤900px) ---- */
@media (max-width:900px) {
    .widget-row1 { grid-template-columns:1fr 1fr; }
    .widget-row1 > :nth-child(3),
    .widget-row1 > :nth-child(4) { grid-column: span 1; }  /* Luggage + Passengers share row */
    .widget-row2, .widget-row2.is-round { grid-template-columns:1fr 1fr; }
    .widget-row2 > :last-child  { grid-column: 1 / -1; }  /* Reserve Now full-width */
    .widget-wrap { margin-top:-60px; }
    .hero-inner  { padding-bottom:100px; }
}

/* ---- Mobile (≤600px) ---- */
@media (max-width:600px) {
    .widget-row1 { grid-template-columns:1fr; gap:8px; margin-bottom:8px; }
    .widget-row2, .widget-row2.is-round { grid-template-columns:1fr; gap:8px; }
    .widget-wrap { margin-top:0; padding:0 1rem; }
    .widget-box  { max-width:100%; border-radius:12px; }
    .hero-inner  { min-height:420px; padding-top:80px; padding-bottom:32px; }
    .hero-text   { max-width:100%; }
    .svc-tab { padding:12px 6px !important; font-size:.76rem !important; flex:1; }
    .widget-form { padding:16px !important; }
    /* Ensure button is tall enough to tap */
    .widget-btn  { padding:13px 20px !important; font-size:.85rem !important; }
}
</style>

{{-- ============================================================
     HERO SECTION
     Dark background with Escalade image right-aligned, headline left
     ============================================================ --}}
<section class="relative bg-black" style="min-height:560px;">

    {{-- Background: full-bleed image, dimmed --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero.png') }}"
             alt="Luxury Escalade on Airfield"
             class="w-full h-full object-cover"
             style="opacity:.55;object-position:center right;">
        {{-- Left-side darkening gradient so text stays readable --}}
        <div class="absolute inset-0"
             style="background:linear-gradient(to right,rgba(0,0,0,.85) 0%,rgba(0,0,0,.5) 50%,rgba(0,0,0,.1) 100%);"></div>
    </div>

    {{-- Hero content --}}
    <div class="relative z-10 max-w-6xl mx-auto px-6 md:px-16 flex items-center hero-inner">
        <div class="hero-text" style="max-width:600px;">
            <p class="text-xs font-bold uppercase tracking-widest mb-3" style="color:#c9a86a;font-family:Montserrat,sans-serif;">Denver &bull; Aspen &bull; Colorado Mountains &bull; Winter 2026-27</p>
            <h1 class="font-serif font-bold leading-tight text-white"
                style="font-size:clamp(2.2rem,5vw,3.6rem);font-family:'Playfair Display',serif;">
                DenverLimo <span style="color:#c9a86a;">Car Services LLC</span>
            </h1>
            <p class="mt-2 font-serif font-semibold" style="color:#f5f0e6;font-size:clamp(1.25rem,2.4vw,1.65rem);font-family:'Playfair Display',serif;">
                Colorado Mountain &amp; Resorts Trips
            </p>
            <p class="mt-3 italic" style="color:#f5f0e6;font-size:1.15rem;font-family:'Playfair Display',serif;">
                &ldquo;Wheels down at Aspen &mdash; fireside in ten minutes. One car, one chauffeur, all day.&rdquo;
            </p>
            <p class="mt-4 text-gray-300" style="font-size:.98rem;max-width:520px;font-family:Montserrat,sans-serif;line-height:1.6;">
                Private chauffeur service in Aspen and Snowmass, and flat-rate mountain transfers from Denver to Colorado&rsquo;s ski resorts. Flight-tracked airport pickups, ski-day chauffeurs, ski-week packages, weddings and events.
            </p>
            <p class="mt-2" style="font-size:.88rem;max-width:520px;color:#c9a86a;font-family:Montserrat,sans-serif;font-weight:600;line-height:1.5;">
                Licensed and commercially insured Colorado chauffeur service.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ url('/book') }}" style="padding:12px 26px;background:#c9a86a;color:#0d0d0f;font-family:Montserrat,sans-serif;font-size:.8rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;border-radius:3px;text-decoration:none;">Book Now</a>
                <a href="tel:+17206714118" style="padding:12px 26px;background:#0d0d0f;color:#f5f0e6;border:1px solid rgba(201,168,106,.5);font-family:Montserrat,sans-serif;font-size:.8rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;border-radius:3px;text-decoration:none;">Call +1-720-671-4118</a>
            </div>
        </div>
    </div>

</section>

{{-- ============================================================
     BOOKING WIDGET — sits below hero, overlapping upward via negative margin
     ============================================================ --}}
<div id="book" class="relative z-20 bg-transparent px-6 md:px-16 widget-wrap" style="scroll-margin-top:110px;">
    <div class="widget-box">
        <div class="bg-white rounded-xl shadow-2xl border border-gray-200" style="overflow:visible;">

            {{-- Tabs --}}
            <div style="display:flex;border-bottom:1px solid #e5e7eb;background:#f9fafb;border-radius:12px 12px 0 0;overflow:hidden;">
                <button type="button" id="tab-airport" class="svc-tab is-active" onclick="setServiceMode('airport')">
                    Book a Resort Trip
                </button>
                <button type="button" id="tab-transfer" class="svc-tab" onclick="setServiceMode('transfer')">
                    Book a Ride
                </button>
                <button type="button" id="tab-hourly" class="svc-tab" onclick="setServiceMode('hourly')">
                    Hourly
                </button>
            </div>

            {{-- Form --}}
            <form id="resort-search-form" action="{{ url('/search-results') }}" method="GET" class="widget-form" style="padding:20px 24px 22px;">
                <input type="hidden" id="service_type" name="service_type" value="airport">
                {{-- Distance hidden field — populated by JS before submit --}}
                <input type="hidden" id="distance_miles" name="distance_miles" value="0">
                {{-- Pickup position from the autocomplete (the server re-checks it for the distance charge) --}}
                <input type="hidden" id="pickup_lat" name="pickup_lat" value="{{ request('pickup_lat', '') }}" {{ request('pickup_lat') ? '' : 'disabled' }}>
                <input type="hidden" id="pickup_lon" name="pickup_lon" value="{{ request('pickup_lon', '') }}" {{ request('pickup_lon') ? '' : 'disabled' }}>
                <input type="hidden" id="dropoff_lat" name="dropoff_lat" value="{{ request('dropoff_lat', '') }}" {{ request('dropoff_lat') ? '' : 'disabled' }}>
                <input type="hidden" id="dropoff_lon" name="dropoff_lon" value="{{ request('dropoff_lon', '') }}" {{ request('dropoff_lon') ? '' : 'disabled' }}>

                @if($errors->any())
                    <div role="alert" style="margin-bottom:14px;padding:10px 14px;background:#fef2f2;border:1px solid #fecaca;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.78rem;color:#b91c1c;">
                        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                    </div>
                @endif

                {{-- One way / round trip (resort trips only) --}}
                <div id="trip-type-wrap" class="trip-type" role="radiogroup" aria-label="Trip type">
                    <label><input type="radio" name="trip_type" value="one_way" {{ request('trip_type') === 'round_trip' ? '' : 'checked' }}><span>One way</span></label>
                    <label><input type="radio" name="trip_type" value="round_trip" {{ request('trip_type') === 'round_trip' ? 'checked' : '' }}><span>Round trip</span></label>
                </div>

                {{-- Row 1: Pickup | Drop-Off | Passengers --}}
                <div class="widget-row1">

                    {{-- Pickup Location --}}
                    <div>
                        <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Pickup Location</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">my_location</span>
                            <input type="text" id="pickup" name="pickup" required
                                   placeholder="DEN Airport or Pickup Address"
                                   autocomplete="off"
                                   value="{{ request('pickup', '') }}"
                                   style="width:100%;height:40px;padding:9px 12px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;box-sizing:border-box;">
                            <div id="pickup-suggestions" class="dv-suggestions d-none" role="listbox"></div>
                        </div>
                    </div>

                    {{-- Grid cell 2: resort destination (resort trips) OR package + hours (Aspen chauffeur) --}}
                    <div>
                    <div id="dropoff-wrapper">
                        <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Resort Destination</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">landscape</span>
                            <select id="dropoff" name="dropoff" required
                                    style="width:100%;height:40px;padding:9px 28px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;background:#fff;box-sizing:border-box;appearance:none;">
                                <option value="" disabled {{ request('dropoff') ? '' : 'selected' }}>Select Resort City</option>
                                @foreach($destinations as $city => $meta)
                                    <option value="{{ $city }}"
                                            data-miles="{{ $meta['miles'] }}"
                                            data-rate="{{ $meta['rate'] }}"
                                            data-time="{{ $meta['drive_time'] }}"
                                            data-other="{{ !empty($meta['other']) ? 1 : 0 }}"
                                            {{ request('dropoff') === $city ? 'selected' : '' }}>
                                        {{ $city }} &mdash; ${{ number_format($meta['rate'], 0) }} each way
                                    </option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);font-size:15px;color:#9ca3af;pointer-events:none;">expand_more</span>
                        </div>
                    </div>

                    {{-- Aspen chauffeur: package + hours (hours only for the hourly option) --}}
                    <div id="package-wrapper" style="display:none;">
                        <div class="pkg-grid" id="pkg-grid">
                            <div id="pkg-col">
                                <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Service</label>
                                <div style="position:relative;">
                                    <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">schedule</span>
                                    <select id="package" name="package" disabled style="width:100%;height:40px;padding:9px 28px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;background:#fff;box-sizing:border-box;appearance:none;">
                                        @foreach($aspenPackages as $key => $pkg)
                                            <option value="{{ $key }}" data-price="{{ $pkg['price'] }}" data-hours="{{ $pkg['hours'] }}" data-days="{{ $pkg['days'] }}"
                                                    {{ request('package', 'hourly') === $key ? 'selected' : '' }}>
                                                {{ $key === 'hourly' ? 'By the hour — $' . number_format($aspenRates['aspen_suv_hourly']) . '/hr' : 'Aspen ' . $pkg['short'] . ' — $' . number_format($pkg['price']) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="material-symbols-outlined" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);font-size:15px;color:#9ca3af;pointer-events:none;">expand_more</span>
                                </div>
                            </div>
                            <div id="hours-wrapper">
                                <label id="hours-label" style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Hours</label>
                                <div style="position:relative;">
                                    <select id="hours" name="hours" disabled style="width:100%;height:40px;padding:9px 24px 9px 12px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;background:#fff;box-sizing:border-box;appearance:none;">
                                        @for($h = (int) $aspenRates['aspen_minimum_hours']; $h <= \App\Models\PricingRate::ASPEN_MAX_HOURS; $h++)
                                            <option value="{{ $h }}" {{ (int) request('hours', (int) $aspenRates['aspen_minimum_hours']) === $h ? 'selected' : '' }}>{{ $h }} hrs</option>
                                        @endfor
                                    </select>
                                    <span class="material-symbols-outlined" style="position:absolute;right:6px;top:50%;transform:translateY(-50%);font-size:15px;color:#9ca3af;pointer-events:none;">expand_more</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Book a Ride: the drop-off address block moves here (see setServiceMode) --}}
                    <div id="dropoff-addr-cell" style="display:none;"></div>
                    </div>

                        {{-- Luggage --}}
                    <div>
                        <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Luggage</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">luggage</span>
                            <select id="luggage" name="luggage"
                                    style="width:100%;height:40px;padding:9px 28px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;background:#fff;box-sizing:border-box;appearance:none;">
                                <option value="0">0 Bags</option>
                                <option value="1">1 Bag</option>
                                <option value="2" selected>2 Bags</option>
                                <option value="3">3 Bags</option>
                                <option value="4">4 Bags</option>
                                <option value="5">5 Bags</option>
                                <option value="6">6 Bags</option>
                                <option value="7">7 Bags</option>
                            </select>
                            <span class="material-symbols-outlined" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);font-size:15px;color:#9ca3af;pointer-events:none;">expand_more</span>
                        </div>
                    </div>

                    {{-- Passengers --}}
                    <div>
                        <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Passengers</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">group</span>
                            <select id="passengers" name="passengers"
                                    style="width:100%;height:40px;padding:9px 28px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;background:#fff;box-sizing:border-box;appearance:none;">
                                <option value="1">1</option>
                                <option value="2" selected>2</option>
                                <option value="3">3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                                <option value="6">6</option>
                                <option value="7">7</option>
                            </select>
                            <span class="material-symbols-outlined" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);font-size:16px;color:#9ca3af;pointer-events:none;">expand_more</span>
                        </div>
                    </div>
                </div>

                {{-- Drop-off address: shown under row 1 on the resort trip tab --}}
                <div id="dropoff-addr-row" style="display:none;margin-bottom:10px;">
                    <div id="dropoff-addr-block">
                        <label for="dropoff_address" id="dropoff-addr-label" style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Drop-off Address</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">location_on</span>
                            <input type="text" id="dropoff_address" name="dropoff_address" maxlength="255" autocomplete="off" disabled
                                   value="{{ request('dropoff_address', '') }}" placeholder="Hotel or address"
                                   style="width:100%;height:40px;padding:9px 12px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;box-sizing:border-box;">
                            <div id="dropoff-suggestions" class="dv-suggestions d-none" role="listbox"></div>
                        </div>
                    </div>
                </div>

                {{-- Route & Resort Rate Summary Bar (shown below Row 1 so inputs never shift) --}}
                <div id="distance-badge" style="display:none;margin-bottom:10px;padding:7px 12px;background:#fffbf2;border:1px solid rgba(197,160,89,0.35);border-radius:4px;font-family:Montserrat,sans-serif;font-size:.75rem;color:#9a7632;font-weight:600;align-items:center;gap:6px;">
                    <span class="material-symbols-outlined" style="font-size:15px;color:#c5a059;">route</span>
                    <span id="distance-text"></span>
                </div>

                {{-- Row 2: Date | Time | Reserve Now --}}
                <div class="widget-row2">

                    {{-- Date --}}
                    <div>
                        <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Date</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">calendar_month</span>
                            <input type="date" id="date" name="date" required
                                   value="{{ request('date', '') }}"
                                   placeholder="Centre. Date"
                                   style="width:100%;padding:9px 12px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;box-sizing:border-box;">
                        </div>
                    </div>

                    {{-- Time --}}
                    <div>
                        <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Time</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">schedule</span>
                            <select name="time" id="time"
                                    style="width:100%;padding:9px 32px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#9ca3af;outline:none;background:#fff;box-sizing:border-box;appearance:none;">
                                <option value="" disabled selected>Time</option>
                                @foreach(['06:00','07:00','08:00','09:00','10:00','11:00','12:00','13:00','14:00','14:30','15:00','16:00','17:00','18:00','19:00','20:00','21:00','22:00','23:00'] as $t)
                                    <option value="{{ $t }}" {{ request('time') === $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:16px;color:#9ca3af;pointer-events:none;">expand_more</span>
                        </div>
                    </div>

                    {{-- Return date + time (round trip only) --}}
                    <div class="return-field" style="display:none;">
                        <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Return Date</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">event_repeat</span>
                            <input type="date" id="return_date" name="return_date" disabled
                                   value="{{ request('return_date', '') }}"
                                   style="width:100%;padding:9px 12px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;box-sizing:border-box;">
                        </div>
                    </div>
                    <div class="return-field" style="display:none;">
                        <label style="display:block;font-family:Montserrat,sans-serif;font-size:.67rem;font-weight:600;color:#9ca3af;letter-spacing:.06em;text-transform:uppercase;margin-bottom:5px;">Return Time</label>
                        <div style="position:relative;">
                            <span class="material-symbols-outlined" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:17px;color:#c5a059;">schedule</span>
                            <select name="return_time" id="return_time" disabled
                                    style="width:100%;padding:9px 32px 9px 34px;border:1px solid #e5e7eb;border-radius:4px;font-family:Montserrat,sans-serif;font-size:.83rem;color:#374151;outline:none;background:#fff;box-sizing:border-box;appearance:none;">
                                <option value="" disabled {{ request('return_time') ? '' : 'selected' }}>Time</option>
                                @foreach(['06:00','07:00','08:00','09:00','10:00','11:00','12:00','13:00','14:00','14:30','15:00','16:00','17:00','18:00','19:00','20:00','21:00','22:00','23:00'] as $t)
                                    <option value="{{ $t }}" {{ request('return_time') === $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);font-size:16px;color:#9ca3af;pointer-events:none;">expand_more</span>
                        </div>
                    </div>

                    {{-- Reserve Now --}}
                    <div>
                        <button type="submit" class="widget-btn" id="resort-search-btn"
                                style="width:100%;height:100%;padding:10px 20px;background:linear-gradient(to right,#c8a45e,#d9b870);color:#fff;font-family:Montserrat,sans-serif;font-size:.82rem;font-weight:700;letter-spacing:.08em;border:none;border-radius:3px;cursor:pointer;transition:opacity .2s;white-space:nowrap;"
                                onmouseover="this.style.opacity='.9'" onmouseout="this.style.opacity='1'">
                            <span class="btn-label">Reserve Now</span>
                            <span class="btn-loading" style="display:none;align-items:center;justify-content:center;gap:10px;">
                                <span class="btn-spinner" aria-hidden="true"></span> Searching…
                            </span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ============================================================
     WHY US (4 POINTS) + RESORT PRICE STRIP + HOW IT WORKS
     ============================================================ --}}
<section class="bg-[#0d0d0f] py-20 border-b border-outline/10">
    <div class="max-w-6xl mx-auto px-6 md:px-16">
        <div class="text-center mb-12">
            <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color:#c9a86a;font-family:Montserrat,sans-serif;">Why Colorado Mountain &amp; Resorts Trips</p>
            <h2 class="font-bold text-white" style="font-size:2rem;font-family:'Playfair Display',serif;">Aspen Chauffeurs &amp; Flat-Rate Mountain Transfers</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            <div class="p-6 rounded-lg border" style="background:#151518;border-color:rgba(201,168,106,.25);">
                <h3 class="font-bold text-lg mb-2" style="color:#c9a86a;font-family:'Playfair Display',serif;">All-in Aspen Rates</h3>
                <p class="text-sm text-gray-300" style="font-family:Montserrat,sans-serif;line-height:1.6;">Aspen chauffeur rates are quoted all-in &mdash; gratuity and tax included.</p>
            </div>
            <div class="p-6 rounded-lg border" style="background:#151518;border-color:rgba(201,168,106,.25);">
                <h3 class="font-bold text-lg mb-2" style="color:#c9a86a;font-family:'Playfair Display',serif;">Flat Mountain Prices</h3>
                <p class="text-sm text-gray-300" style="font-family:Montserrat,sans-serif;line-height:1.6;">One flat price per trip from Denver, each way. Return at the same price.</p>
            </div>
            <div class="p-6 rounded-lg border" style="background:#151518;border-color:rgba(201,168,106,.25);">
                <h3 class="font-bold text-lg mb-2" style="color:#c9a86a;font-family:'Playfair Display',serif;">Built for Ski Trips</h3>
                <p class="text-sm text-gray-300" style="font-family:Montserrat,sans-serif;line-height:1.6;">Room for skis, boots and luggage, in all winter conditions. Car warmed, skis handled.</p>
            </div>
            <div class="p-6 rounded-lg border" style="background:#151518;border-color:rgba(201,168,106,.25);">
                <h3 class="font-bold text-lg mb-2" style="color:#c9a86a;font-family:'Playfair Display',serif;">Flight-Tracked Pickups</h3>
                <p class="text-sm text-gray-300" style="font-family:Montserrat,sans-serif;line-height:1.6;">ASE airport transfers for commercial and private jet arrivals, with name-sign welcome.</p>
            </div>
        </div>

        {{-- Services preview (each card links to its page) --}}
        @php
            $previews = [
                ['Aspen Private Chauffeur', 'From $' . number_format($aspenRates['aspen_suv_hourly']) . '/hr', url('/aspen-chauffeur')],
                ['Mountain Transfers from Denver', 'From $' . number_format(min(array_column($destinations, 'rate'))) . ' each way', url('/mountain-transfers')],
                ['Airport Transfers — ASE', 'Flight-tracked, name-sign welcome', url('/services')],
                ['Ski-Week Chauffeur', '$' . number_format($aspenRates['aspen_ski_week_7']) . ' / 7 days', url('/aspen-chauffeur')],
                ['Weddings & Events', 'Guest shuttles and late-night returns', url('/book') . '?service=Wedding+or+event'],
                ['Nightlife & Dining Safe Rides', 'Aspen, Snowmass and Denver', url('/services')],
            ];
        @endphp
        <p class="text-xs font-bold uppercase tracking-widest mb-4 text-center" style="color:#c9a86a;font-family:Montserrat,sans-serif;">Our Services</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-14">
            @foreach($previews as [$title, $sub, $href])
            <a href="{{ $href }}" class="p-5 rounded-lg border transition-colors hover:border-[#c9a86a] flex items-center justify-between gap-4" style="background:#151518;border-color:rgba(201,168,106,.2);text-decoration:none;">
                <span>
                    <span class="block text-white font-bold" style="font-family:'Playfair Display',serif;">{{ $title }}</span>
                    <span class="block text-xs text-gray-400 mt-1" style="font-family:Montserrat,sans-serif;">{{ $sub }}</span>
                </span>
                <span class="material-symbols-outlined" style="color:#c9a86a;">arrow_forward</span>
            </a>
            @endforeach
        </div>

        {{-- Featured Aspen rates --}}
        <p class="text-xs font-bold uppercase tracking-widest mb-4 text-center" style="color:#c9a86a;font-family:Montserrat,sans-serif;">Aspen Chauffeur &mdash; Luxury SUV, All-In</p>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-14">
            @foreach([['Hourly', $aspenRates['aspen_suv_hourly'], (int) $aspenRates['aspen_minimum_hours'] . '-hour minimum', 'hourly'], ['Ski Day · 6 hrs', $aspenRates['aspen_ski_day_6'], 'Slopes, lunch & après-ski', 'ski_day'], ['Full Day · 10 hrs', $aspenRates['aspen_full_day_10'], 'Start to finish', 'full_day'], ['Ski Week · 7 days', $aspenRates['aspen_ski_week_7'], 'Same chauffeur all week', 'ski_week']] as [$label, $price, $note, $pkg])
            <a href="{{ url('/') }}?service_type=hourly&package={{ $pkg }}#book" class="p-4 rounded-lg border transition-colors hover:border-[#c9a86a] text-center" style="background:#151518;border-color:rgba(201,168,106,.2);text-decoration:none;">
                <p class="text-xs uppercase tracking-widest mb-1" style="color:#c9a86a;font-family:Montserrat,sans-serif;">{{ $label }}</p>
                <p class="text-white font-bold text-lg" style="font-family:'Playfair Display',serif;">${{ number_format($price) }}{{ $pkg === 'hourly' ? '/hr' : '' }}</p>
                <p class="text-[10px] uppercase tracking-wider text-gray-400" style="font-family:Montserrat,sans-serif;">{{ $note }}</p>
            </a>
            @endforeach
        </div>

        {{-- Resort Price Strip --}}
        <p class="text-xs font-bold uppercase tracking-widest mb-4 text-center" style="color:#c9a86a;font-family:Montserrat,sans-serif;">Mountain Transfers from Denver &mdash; Each Way</p>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 mb-14">
            @foreach($destinations as $city => $meta)
            <a href="{{ url('/mountain-transfers') }}" class="p-4 rounded-lg border transition-colors hover:border-[#c9a86a] text-center" style="background:#151518;border-color:rgba(201,168,106,.2);text-decoration:none;">
                <p class="text-xs uppercase tracking-widest mb-1" style="color:#c9a86a;font-family:Montserrat,sans-serif;">{{ !empty($meta['other']) ? 'Any resort ≤120 mi' : $city }}</p>
                <p class="text-white font-bold text-lg" style="font-family:'Playfair Display',serif;">${{ number_format($meta['rate'], 0) }}</p>
                <p class="text-[10px] uppercase tracking-wider text-gray-400" style="font-family:Montserrat,sans-serif;">each way</p>
            </a>
            @endforeach
        </div>

        {{-- How It Works --}}
        <div class="p-8 rounded-xl border" style="background:#151518;border-color:rgba(201,168,106,.3);">
            <p class="text-xs font-bold uppercase tracking-widest mb-4 text-center" style="color:#c9a86a;font-family:Montserrat,sans-serif;">How It Works</p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full" style="background:rgba(201,168,106,.15);color:#c9a86a;">1. Book</span>
                    <p class="text-sm text-gray-300 mt-3" style="font-family:Montserrat,sans-serif;">Call, text, or use the booking form.</p>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full" style="background:rgba(201,168,106,.15);color:#c9a86a;">2. We Confirm</span>
                    <p class="text-sm text-gray-300 mt-3" style="font-family:Montserrat,sans-serif;">Vehicle, chauffeur, pickup time, and flat price confirmed before your trip.</p>
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full" style="background:rgba(201,168,106,.15);color:#c9a86a;">3. Ride</span>
                    <p class="text-sm text-gray-300 mt-3" style="font-family:Montserrat,sans-serif;">Your chauffeur tracks your flight, waits with a name sign, and handles skis and luggage.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     MOUNTAIN TRANSFERS FROM DENVER (FLAT RATES)
     ============================================================ --}}
<section class="bg-gray-50 py-20 border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-6 md:px-16">
        <div class="text-center mb-12">
            <p class="text-xs font-bold uppercase tracking-widest mb-2" style="color:#c5a059;font-family:Montserrat,sans-serif;">Door to Door &bull; Winter 2026-27</p>
            <h2 class="font-bold text-gray-900" style="font-size:2rem;font-family:'Playfair Display',serif;">Mountain Transfers from Denver</h2>
            <p class="text-gray-500 text-sm mt-2 max-w-2xl mx-auto" style="font-family:Montserrat,sans-serif;">
                Denver to the mountains, door to door &mdash; one flat price, each way. Return trips are the exact same rate.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($destinations as $city => $meta)
            <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-2">
                        <h3 class="font-bold text-gray-900 text-lg" style="font-family:'Playfair Display',serif;">Denver to {{ !empty($meta['other']) ? 'Any Resort Within 120 Miles' : $city }}</h3>
                        <span class="text-xs font-bold uppercase tracking-wider px-2.5 py-1 rounded" style="background:rgba(197,160,89,0.14);color:#9a7632;font-family:Montserrat,sans-serif;">
                            Flat Rate
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mb-3" style="font-family:Montserrat,sans-serif;">{{ $meta['tagline'] }}</p>
                    <div class="flex items-center gap-4 text-xs text-gray-600 mb-4" style="font-family:Montserrat,sans-serif;">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:15px;color:#c5a059;">route</span> {{ \App\Models\PricingRate::distanceLabel($meta) }}</span>
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined" style="font-size:15px;color:#c5a059;">sync_alt</span> Round trip ${{ number_format($meta['rate'] * 2, 0) }}</span>
                    </div>
                </div>
                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-gray-400" style="font-family:Montserrat,sans-serif;">One Way / Return</span>
                        <span class="text-lg font-bold text-gray-900" style="font-family:Montserrat,sans-serif;">${{ number_format($meta['rate'], 0) }}</span>
                    </div>
                    <button type="button" onclick="selectResortDestination('{{ $city }}')"
                            class="px-4 py-2 rounded text-xs font-bold uppercase tracking-wider text-white transition-opacity hover:opacity-90"
                            style="background:#c5a059;font-family:Montserrat,sans-serif;border:none;cursor:pointer;">
                        {{ !empty($meta['other']) ? 'Book a Resort' : 'Book ' . $city }}
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     OUR FLEET
     ============================================================ --}}
<section class="bg-white py-20">
    <div class="max-w-6xl mx-auto px-6 md:px-16">
        <div class="text-center mb-12">
            <h2 class="font-bold text-gray-900" style="font-size:2rem;font-family:'Playfair Display',serif;">Our Fleet</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($vehicles as $vehicle)
            <div class="group text-center">
                <div class="relative rounded-lg overflow-hidden" style="aspect-ratio:4/3;">
                    <img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         src="{{ $vehicle->image }}"
                         alt="{{ $vehicle->name }}">
                    <div class="absolute bottom-0 left-0 right-0 flex justify-center pb-3">
                        <span class="text-white text-xs font-bold uppercase tracking-widest px-4 py-1.5 rounded-sm"
                              style="background:#c5a059;font-family:Montserrat,sans-serif;">{{ $vehicle->class }}</span>
                    </div>
                </div>
                <p class="mt-4 font-bold text-gray-900" style="font-size:1rem;font-family:Montserrat,sans-serif;">{{ $vehicle->name }}</p>
            </div>
            @endforeach
        </div>
        <div class="mt-6 text-center">@include('partials.fleet-photo-credits', ['class' => 'text-gray-500'])</div>
    </div>
</section>

{{-- ============================================================
     WHY CHOOSE US
     ============================================================ --}}
<section class="bg-white py-20 border-t border-gray-100">
    <div class="max-w-6xl mx-auto px-6 md:px-16">
        <div class="text-center mb-14">
            <h2 class="font-bold text-gray-900" style="font-size:2rem;font-family:'Playfair Display',serif;">Why Choose Us</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 text-center">

            {{-- Chauffeurs --}}
            <div class="flex flex-col items-center space-y-4 px-4">
                <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="28" cy="18" r="8" stroke="#c5a059" stroke-width="2"/>
                    <path d="M14 42c0-7.732 6.268-14 14-14s14 6.268 14 14" stroke="#c5a059" stroke-width="2" stroke-linecap="round"/>
                    <path d="M22 24l-4 6h20l-4-6" stroke="#c5a059" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="28" cy="8" r="3" stroke="#c5a059" stroke-width="1.5"/>
                </svg>
                <h3 class="font-bold text-gray-900 text-base" style="font-family:Montserrat,sans-serif;">Mountain-Certified Chauffeurs</h3>
                <p class="text-gray-500 text-sm leading-relaxed" style="font-family:Montserrat,sans-serif;max-width:260px;">
                    Experienced I-70 and alpine pass specialists trained in winter mountain driving for a safe, serene resort transfer.
                </p>
            </div>

            {{-- Reliable Service --}}
            <div class="flex flex-col items-center space-y-4 px-4">
                <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="28" cy="28" r="18" stroke="#c5a059" stroke-width="2"/>
                    <path d="M20 28l5.5 5.5L37 22" stroke="#c5a059" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h3 class="font-bold text-gray-900 text-base" style="font-family:Montserrat,sans-serif;">All-Season 4WD Luxury Fleet</h3>
                <p class="text-gray-500 text-sm leading-relaxed" style="font-family:Montserrat,sans-serif;max-width:260px;">
                    GMC Yukon, Cadillac Escalade, Chevrolet Suburban and Jeep Wagoneer, with generous cargo space for skis, snowboards, and resort luggage.
                </p>
            </div>

            {{-- Effortless Booking --}}
            <div class="flex flex-col items-center space-y-4 px-4">
                <svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="14" y="10" width="28" height="36" rx="3" stroke="#c5a059" stroke-width="2"/>
                    <path d="M20 20h16M20 27h16M20 34h10" stroke="#c5a059" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="38" cy="38" r="7" fill="white" stroke="#c5a059" stroke-width="1.5"/>
                    <path d="M35 38l2 2 4-4" stroke="#c5a059" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <h3 class="font-bold text-gray-900 text-base" style="font-family:Montserrat,sans-serif;">Transparent Pricing</h3>
                <p class="text-gray-500 text-sm leading-relaxed" style="font-family:Montserrat,sans-serif;max-width:260px;">
                    Flat transfer prices from Denver, and all-in Aspen chauffeur rates &mdash; gratuity and tax included.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     PEAK SEASON BOOKING BANNER
     ============================================================ --}}
<section class="py-14 px-6 md:px-16 text-center" style="background:#0d0d0f;border-top:1px solid rgba(201,168,106,.25);">
    <div class="max-w-4xl mx-auto space-y-4">
        <p class="text-xl md:text-2xl text-white font-bold" style="font-family:'Playfair Display',serif;">
            &ldquo;Christmas &ndash; New Year and Presidents&rsquo; Week sell out first &mdash; please book early.&rdquo;
        </p>
        <div>
            <a href="{{ url('/book') }}" class="inline-block px-8 py-3 rounded text-xs font-bold uppercase tracking-widest" style="background:#c9a86a;color:#0d0d0f;font-family:Montserrat,sans-serif;text-decoration:none;">Book Now</a>
        </div>
    </div>
</section>

{{-- ============================================================
     Location Autocomplete — travaiq API
     ============================================================ --}}
<style>
/* Suggestion dropdown */
.dv-suggestions {
    position: absolute;
    top: calc(100% + 3px);
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 6px;
    box-shadow: 0 8px 24px rgba(0,0,0,.10);
    font-family: Montserrat, sans-serif;
    font-size: .83rem;
    max-height: 240px;
    overflow-y: auto;
    z-index: 9999;
    /* Hidden by default */
}
.dv-suggestions.d-none { display: none !important; }
.dv-suggestions.show   { display: block !important; }
.dv-suggestion-item {
    padding: 9px 14px;
    cursor: pointer;
    border-top: 1px solid #f3f4f6;
    color: #374151;
    line-height: 1.5;
    display: flex;
    align-items: center;
    gap: 8px;
}
.dv-suggestion-item:first-child { border-top: none; }
.dv-suggestion-item:hover {
    background: #fffbf2;
    color: #111827;
}
.dv-suggestion-item .dv-pin {
    color: #c5a059;
    font-size: 16px;
    flex-shrink: 0;
}
.dv-suggestion-item.dv-loading {
    color: #9ca3af;
    cursor: default;
    gap: 10px;
}
/* Keyboard-active item */
.dv-suggestion-item.dv-active {
    background: #fffbf2;
    color: #111827;
}
/* Spin animation for loading icon */
@keyframes dv-spin { to { transform: rotate(360deg); } }
.dv-spin { animation: dv-spin .7s linear infinite; display:inline-block; }
/* Two-line suggestion item layout */
.dv-item-body   { display:flex; flex-direction:column; gap:1px; min-width:0; }
.dv-item-name   { white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:#374151; font-size:.83rem; }
.dv-item-type   { font-size:.68rem; color:#c5a059; font-weight:600; letter-spacing:.04em; text-transform:uppercase; }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Reserve Now: lock the button and show a spinner once the form is submitting,
// so a double click can't fire two searches.
(function () {
    var form = document.getElementById('resort-search-form');
    var btn  = document.getElementById('resort-search-btn');
    if (!form || !btn) return;

    function setLoading(on) {
        btn.disabled = on;
        btn.setAttribute('aria-busy', on ? 'true' : 'false');
        btn.querySelector('.btn-label').style.display   = on ? 'none' : '';
        btn.querySelector('.btn-loading').style.display = on ? 'inline-flex' : 'none';
    }

    // Fires only after the browser's required-field checks pass.
    form.addEventListener('submit', function (e) {
        if (btn.disabled) { e.preventDefault(); return; }
        setLoading(true);
    });

    // Coming back with the browser's Back button restores the page from cache: unlock it.
    window.addEventListener('pageshow', function () { setLoading(false); });
})();
</script>

<script>
$(document).ready(function () {

    /* ---- Service tabs: resort trip (airport) or Aspen chauffeur (hourly) ---- */
    const ASPEN = {
        hourly:    {{ (float) $aspenRates['aspen_suv_hourly'] }},
        lateMult:  {{ (float) $aspenRates['aspen_late_night_multiplier'] }},
        lateStart: {{ \App\Models\PricingRate::LATE_NIGHT_START }},
        lateEnd:   {{ \App\Models\PricingRate::LATE_NIGHT_END }}
    };
    let serviceMode = 'airport';
    const PICKUP = {
        lat: {{ \App\Models\PricingRate::DENVER_LAT }},
        lon: {{ \App\Models\PricingRate::DENVER_LON }},
        freeRadius: {{ (float) \App\Models\PricingRate::pickupRates()['pickup_free_radius_miles'] }},
        perMile: {{ (float) \App\Models\PricingRate::pickupRates()['pickup_surcharge_per_mile'] }}
    };

    /** Estimated pickup-distance charge (mirrors PricingRate::pickupSurcharge); null if the pickup has no position. */
    function pickupSurcharge() {
        const lat = parseFloat($('#pickup_lat').val()), lon = parseFloat($('#pickup_lon').val());
        if ($('#pickup_lat').prop('disabled') || isNaN(lat) || isNaN(lon)) return null;
        const r = d => d * Math.PI / 180;
        const a = Math.sin(r(lat - PICKUP.lat) / 2) ** 2 + Math.cos(r(PICKUP.lat)) * Math.cos(r(lat)) * Math.sin(r(lon - PICKUP.lon) / 2) ** 2;
        const miles = 3958.8 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        const extra = Math.round(Math.max(0, miles - PICKUP.freeRadius));
        return { miles: miles, extra: extra, amount: extra * PICKUP.perMile };
    }
    window.setPickupPoint = function (lat, lon) {
        const ok = !isNaN(lat) && !isNaN(lon);
        $('#pickup_lat').val(ok ? lat : '').prop('disabled', !ok);
        $('#pickup_lon').val(ok ? lon : '').prop('disabled', !ok);
        updateBadge();
    };
    window.setDropoffPoint = function (lat, lon) {
        const ok = !isNaN(lat) && !isNaN(lon);
        $('#dropoff_lat').val(ok ? lat : '').prop('disabled', !ok);
        $('#dropoff_lon').val(ok ? lon : '').prop('disabled', !ok);
        updateBadge();
    };
    const TRANSFER = {
        base:    {{ (float) \App\Models\PricingRate::transferRates()['transfer_base_fare'] }},
        perMile: {{ (float) \App\Models\PricingRate::transferRates()['transfer_per_mile'] }},
        minimum: {{ (float) \App\Models\PricingRate::transferRates()['transfer_minimum_fare'] }},
        roadFactor: {{ \App\Models\PricingRate::ROAD_FACTOR }}
    };
    function pointOf(latSel, lonSel) {
        const lat = parseFloat($(latSel).val()), lon = parseFloat($(lonSel).val());
        return ($(latSel).prop('disabled') || isNaN(lat) || isNaN(lon)) ? null : { lat: lat, lon: lon };
    }
    function haversine(a, b) {
        const r = d => d * Math.PI / 180;
        const h = Math.sin(r(b.lat - a.lat) / 2) ** 2 + Math.cos(r(a.lat)) * Math.cos(r(b.lat)) * Math.sin(r(b.lon - a.lon) / 2) ** 2;
        return 3958.8 * 2 * Math.atan2(Math.sqrt(h), Math.sqrt(1 - h));
    }
    window.getServiceMode = function () { return serviceMode; };

    window.setServiceMode = function (mode) {
        serviceMode = ['transfer', 'hourly'].includes(mode) ? mode : 'airport';
        const hourly = serviceMode === 'hourly', transfer = serviceMode === 'transfer', resort = serviceMode === 'airport';
        document.getElementById('service_type').value = serviceMode;
        $('#tab-airport').toggleClass('is-active', resort);
        $('#tab-transfer').toggleClass('is-active', transfer);
        $('#tab-hourly').toggleClass('is-active', hourly);

        // Only the active service's fields are required and submitted
        $('#dropoff-wrapper').toggle(resort);
        $('#package-wrapper').toggle(hourly);
        $('#dropoff').prop({ disabled: !resort, required: resort });
        $('#package').prop('disabled', !hourly);
        $('#distance_miles').prop('disabled', !resort);
        $('#pickup').attr('placeholder', transfer ? 'Pickup address, hotel or airport' : (hourly ? 'Hotel, address or airport' : 'DEN Airport or Pickup Address'));

        // Drop-off address: in row 1 for a ride, under row 1 for a resort trip
        $('#dropoff-addr-block').appendTo(transfer ? '#dropoff-addr-cell' : '#dropoff-addr-row');
        $('#dropoff-addr-cell').toggle(transfer);

        updateHoursVisibility();
        updateTripType();            // one way / round trip: resort trips and rides
        updateDropoffAddress();
        updateBadge();
    };

    function updateDropoffAddress() {
        const transfer = serviceMode === 'transfer';
        const city = serviceMode === 'airport' ? ($dropoffSelect.val() || '') : '';
        const anyResort = String($dropoffSelect.find('option:selected').data('other')) === '1';
        const resort = serviceMode === 'airport';
        const show = transfer || resort;   // always shown for resort trips and rides
        $('#dropoff-addr-row').toggle(resort);
        $('#dropoff_address').prop({ disabled: !show, required: show });
        $('#dropoff-addr-label').text(transfer || !city ? 'Drop-off Address' : (anyResort ? 'Drop-off Address — resort & hotel (within 120 miles)' : 'Drop-off Address in ' + city));
        $('#dropoff_address').attr('placeholder', transfer ? 'Hotel, address or airport' : (!city ? 'Hotel or address at your resort' : (anyResort ? 'e.g. Keystone Lodge, Keystone' : 'Hotel or address in ' + city)));
    }

    /** Estimated point-to-point fare (mirrors PricingRate::transferQuote). */
    function updateTransferBadge() {
        const a = pointOf('#pickup_lat', '#pickup_lon'), b = pointOf('#dropoff_lat', '#dropoff_lon');
        if (!a || !b) {
            $distanceText.text('Choose the pickup and drop-off from the suggestions to see your price • Luxury SUV');
            $distanceBadge.css('display', 'flex');
            return;
        }
        const road = Math.max(1, Math.round(haversine(a, b) * TRANSFER.roadFactor));
        const fare = Math.round(Math.max(TRANSFER.minimum, TRANSFER.base + road * TRANSFER.perMile));
        const text = isRoundTrip()
            ? money(fare * 2) + ' round trip • ' + money(fare) + ' each way'
            : money(fare) + ' one way';
        $distanceText.text('~' + road + ' road mi • ' + text + ' • Luxury SUV');
        $distanceBadge.css('display', 'flex');
    }

    function isRoundTrip() {
        return serviceMode !== 'hourly' && $('input[name="trip_type"]:checked').val() === 'round_trip';
    }

    function updateTripType() {
        const resort = serviceMode !== 'hourly';
        const round  = isRoundTrip();
        $('#trip-type-wrap').toggle(resort);
        $('input[name="trip_type"]').prop('disabled', !resort);
        $('.return-field').toggle(round);
        $('.widget-row2').toggleClass('is-round', round);
        $('#return_date, #return_time').prop({ disabled: !round, required: round });
        $('#return_date').attr('min', $('#date').val() || null);
    }

    function updateHoursVisibility() {
        const showHours = serviceMode === 'hourly' && $('#package').val() === 'hourly';
        $('#hours-wrapper').toggle(showHours);
        $('#pkg-grid').toggleClass('no-hours', !showHours);
        $('#hours').prop('disabled', !showHours);
    }

    /** Booked hours starting in the late-night window (mirrors PricingRate::lateNightHours). */
    function lateNightHours(time, hours) {
        const m = /^(\d{1,2}):(\d{2})/.exec(time || '');
        if (!m || !hours) return 0;
        const start = (+m[1]) * 60 + (+m[2]);
        let late = 0;
        for (let i = 0; i < hours; i++) {
            const h = Math.floor(((start + i * 60) % 1440) / 60);
            if (h >= ASPEN.lateStart || h < ASPEN.lateEnd) late++;
        }
        return late;
    }

    function money(n) { return '$' + Number(n).toLocaleString('en-US', { maximumFractionDigits: 2 }); }

    /** Estimate shown under the fields; the server recalculates the real price. */
    function updateAspenBadge() {
        const $opt  = $('#package option:selected');
        const pkg   = $opt.val();
        const days  = parseInt($opt.data('days'), 10) || 0;
        let hours, base, label;
        if (pkg === 'hourly') {
            hours = parseInt($('#hours').val(), 10) || 0;
            base  = hours * ASPEN.hourly;
            label = hours + ' hrs × ' + money(ASPEN.hourly);
        } else {
            hours = parseInt($opt.data('hours'), 10) || 0;
            base  = parseFloat($opt.data('price')) || 0;
            label = $opt.text().split('—')[0].trim();
        }
        const late = days ? 0 : lateNightHours($('#time').val(), hours);
        const lateFee = late * ASPEN.hourly * (ASPEN.lateMult - 1);
        let text = (pkg === 'hourly' ? 'Luxury SUV with chauffeur • ' + label + ' (' + $('#hours option:first').val() + '-hr minimum)' : 'Aspen Luxury SUV • ' + label) + ' • ' + money(base + lateFee);
        if (lateFee > 0) text += ' (incl. ' + money(lateFee) + ' late night after 11 PM)';
        text += ' • gratuity & tax included';
        $distanceText.text(text);
        $distanceBadge.css('display', 'flex');
    }

    function updateBadge() {
        if (serviceMode === 'hourly') updateAspenBadge();
        else if (serviceMode === 'transfer') updateTransferBadge();
        else updateResortDestination();
    }

    $('#package').on('change', function () { updateHoursVisibility(); updateBadge(); });
    $('#hours, #time').on('change', updateBadge);
    $('input[name="trip_type"]').on('change', function () { updateTripType(); updateBadge(); });
    $('#date').on('change', function () {
        $('#return_date').attr('min', this.value || null);
        if ($('#return_date').val() && $('#return_date').val() < this.value) $('#return_date').val(this.value);
    });

    /* ---- Resort Destination Select Helper ---- */
    const $distanceInput = $('#distance_miles');
    const $distanceBadge = $('#distance-badge');
    const $distanceText  = $('#distance-text');
    const $dropoffSelect = $('#dropoff');

    function clearDistance() {
        $distanceInput.val(0);
        $distanceBadge.hide();
        $distanceText.text('');
    }

    function updateResortDestination() {
        if (serviceMode !== 'airport') return;
        const isOther = String($dropoffSelect.find('option:selected').data('other')) === '1';
        const $opt = $dropoffSelect.find('option:selected');
        const miles = parseFloat($opt.data('miles'));
        const time  = $opt.data('time');
        const rate  = parseFloat($opt.data('rate'));
        if (!isNaN(miles) && miles > 0) {
            $distanceInput.val(miles);
            const ps = pickupSurcharge();
            const extra = ps && ps.amount > 0 ? ps.amount : 0;
            const perLeg = rate + extra;
            const round = isRoundTrip();
            let priceText = money(perLeg) + (round ? ' each way' : ' one way');
            if (extra) priceText += ' ($' + rate + ' flat + ' + money(extra) + ' pickup distance, ~' + Math.round(ps.miles) + ' mi from Denver)';
            if (round) priceText = money(perLeg * 2) + ' round trip • ' + priceText;
            $distanceText.text((isOther ? time : '~' + miles + ' mi • ' + time) + ' • ' + priceText + (isOther ? ' • we confirm the distance' : ''));
            $distanceBadge.css('display', 'flex');
        } else {
            clearDistance();
        }
    }

    $dropoffSelect.on('change', function () { updateDropoffAddress(); updateResortDestination(); });

    // Open on the tab from the URL (e.g. /?service_type=hourly&package=ski_day#book from the Aspen page)
    setServiceMode(@json(request('tab') === 'hourly' || request('service_type') === 'hourly' ? 'hourly' : (request('service_type') === 'transfer' || request('tab') === 'ride' ? 'transfer' : 'airport')));

    window.selectResortDestination = function(cityName) {
        setServiceMode('airport');
        $dropoffSelect.val(cityName).trigger('change');
        const widget = document.querySelector('.widget-wrap');
        if (widget) {
            widget.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        setTimeout(function() {
            const pickupEl = document.getElementById('pickup');
            if (pickupEl && !pickupEl.value) pickupEl.focus();
        }, 450);
    };

    /* ================================================================
       PHOTON (Komoot/OSM) — Pickup Location Autocomplete
       ================================================================ */

    /** Map Photon OSM type to a Material icon + label for the dropdown row. */
    function placeIcon(feature) {
        const type = (feature.properties.type      || '').toLowerCase();
        const osm  = (feature.properties.osm_value || feature.properties.osm_key || '').toLowerCase();
        if (type === 'aerodrome' || osm === 'aerodrome' || osm === 'airport')
            return { icon: 'flight',         label: 'Airport' };
        if (type === 'hotel' || osm === 'hotel' || type === 'motel' || type === 'hostel')
            return { icon: 'hotel',          label: 'Hotel' };
        if (osm === 'station' || type === 'station' || osm === 'bus_station')
            return { icon: 'train',          label: 'Station' };
        if (type === 'house' || type === 'street' || type === 'road')
            return { icon: 'home',           label: 'Address' };
        if (type === 'city' || type === 'town' || type === 'village')
            return { icon: 'location_city',  label: 'City' };
        return   { icon: 'location_on',     label: 'Place' };
    }

    /** Build "Name, Street, City, State" from a Photon feature. */
    function buildDisplayText(feature) {
        const p = feature.properties;
        return [p.name, p.street, p.city, p.state].filter(Boolean).join(', ') || 'Unknown location';
    }

    /* ---- Photon autocomplete setup ---- */
    function setupLocationSearch(inputId, suggestionsId, onPoint) {
        let searchTimeout;
        const $input = $(inputId);
        const $box   = $(suggestionsId);

        const loadingHtml = `
            <div class="dv-suggestion-item dv-loading">
                <span class="material-symbols-outlined dv-spin dv-pin">refresh</span>
                <span>Searching places…</span>
            </div>`;

        $input.on('input', function () {
            if (onPoint) onPoint(NaN, NaN);   // typed text: no map position yet
            const term = $(this).val().trim();
            clearTimeout(searchTimeout);

            if (term.length < 2) {
                $box.removeClass('show').addClass('d-none').html('');
                return;
            }

            $box.html(loadingHtml).removeClass('d-none').addClass('show');

            searchTimeout = setTimeout(function () {
                // Results limited to Colorado and ranked by distance from Denver (resort trips)
                // or from Aspen (Aspen chauffeur). bbox is minLon,minLat,maxLon,maxLat (Colorado).
                const bias = window.getServiceMode && window.getServiceMode() === 'hourly' && $('#package').val() !== 'hourly'
                           ? '&lat=39.1911&lon=-106.8175'   // Aspen
                           : '&lat=39.7392&lon=-104.9903';  // Denver
                const url = 'https://photon.komoot.io/api/'
                          + '?q='    + encodeURIComponent(term)
                          + '&limit=8&lang=en'
                          + bias + '&zoom=10'
                          + '&bbox=-109.06,36.99,-102.04,41.01'; // all trips are in Colorado

                fetch(url)
                    .then(r => r.json())
                    .then(function (data) {
                        const features = ((data || {}).features || [])
                            // Keep US results and results with no country tag
                            .filter(f => {
                                const c = f.properties.country || '';
                                return !c || c === 'United States of America' || c === 'United States';
                            });

                        if (!features.length) {
                            $box.html('<div class="dv-suggestion-item dv-loading"><span class="material-symbols-outlined dv-pin">search_off</span><span>No results found — try a different search</span></div>').addClass('show');
                            return;
                        }

                        let html = '';
                        features.forEach(function (feature) {
                            const text         = $('<div>').text(buildDisplayText(feature)).html();
                            const { icon, label } = placeIcon(feature);
                            const [lon, lat]   = feature.geometry.coordinates;
                            html += `<div class="dv-suggestion-item" role="option"
                                          data-lat="${lat}" data-lon="${lon}" data-text="${text}">
                                         <span class="material-symbols-outlined dv-pin">${icon}</span>
                                         <span class="dv-item-body">
                                             <span class="dv-item-name">${text}</span>
                                             <span class="dv-item-type">${label}</span>
                                         </span>
                                     </div>`;
                        });
                        $box.html(html).removeClass('d-none').addClass('show');
                    })
                    .catch(function () {
                        $box.html('<div class="dv-suggestion-item dv-loading"><span class="material-symbols-outlined dv-pin">wifi_off</span><span>Could not load suggestions</span></div>').addClass('show');
                    });
            }, 280);
        });

        // ---- Select a suggestion — store coords, compute distance immediately ----
        $box.on('click', '.dv-suggestion-item', function () {
            const $item = $(this);
            if ($item.hasClass('dv-loading')) return;
            const text = $item.data('text');
            const lat  = parseFloat($item.data('lat'));
            const lon  = parseFloat($item.data('lon'));
            if (!text) return;
            $input.val(text);
            if (onPoint) onPoint(lat, lon);
            $box.removeClass('show').addClass('d-none').html('');
        });

        // Block form submit on Enter while dropdown is visible
        $input.on('keydown', function (e) {
            if (e.key === 'Enter' && $box.hasClass('show')) {
                e.preventDefault();
            }
        });

        // Keyboard nav: highlight items with arrow keys + select with Enter
        $input.on('keydown', function (e) {
            if (!$box.hasClass('show')) return;
            const $items = $box.find('.dv-suggestion-item:not(.dv-loading)');
            const $active = $box.find('.dv-suggestion-item.dv-active');
            let idx = $items.index($active);

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                $items.removeClass('dv-active');
                idx = (idx + 1) % $items.length;
                $items.eq(idx).addClass('dv-active');
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                $items.removeClass('dv-active');
                idx = (idx - 1 + $items.length) % $items.length;
                $items.eq(idx).addClass('dv-active');
            } else if (e.key === 'Enter') {
                e.preventDefault();
                if ($active.length) {
                    const text = $active.data('text');
                    const lat  = parseFloat($active.data('lat'));
                    const lon  = parseFloat($active.data('lon'));
                    $input.val(text);
                    if (onPoint) onPoint(lat, lon);
                    $box.removeClass('show').addClass('d-none').html('');
                }
            } else if (e.key === 'Escape') {
                $box.removeClass('show').addClass('d-none').html('');
            }
        });

        // Close on outside click
        $(document).on('click', function (e) {
            if (!$(e.target).closest($input.parent()).length) {
                $box.removeClass('show').addClass('d-none').html('');
            }
        });
    }

    setupLocationSearch('#pickup',  '#pickup-suggestions', window.setPickupPoint);
    setupLocationSearch('#dropoff_address', '#dropoff-suggestions', window.setDropoffPoint);

});
</script>

@endsection
