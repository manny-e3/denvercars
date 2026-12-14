@extends('layouts.app')

@section('title', 'Book Now — Aspen Chauffeur & Mountain Transfers | Colorado Mountain & Resorts Trips')

@section('content')
@php
    // Pre-select from links: /book?destination=Vail (Mountain Transfers page) or /book?service=Wedding+or+event
    $selSvc = old('service_type', request('service', request('destination') ? 'Mountain transfer' : 'Mountain transfer'));
    if (!array_key_exists($selSvc, $services)) { $selSvc = 'Mountain transfer'; }
    $selDest = old('destination', request('destination'));
    $selVeh  = old('vehicle', request('vehicle', 'Luxury SUV'));
    $minHrs  = (int) $aspenRates['aspen_minimum_hours'];
@endphp
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-10">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Book Now &bull; Winter 2026-27</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-3">Book Your Chauffeur or Transfer</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
            Call or text <a href="tel:+17206714118" class="text-primary font-semibold">+1-720-671-4118</a> &bull; Email <a href="mailto:booking@denverlimocars.com" class="text-primary font-semibold">booking@denverlimocars.com</a> &bull; Available 24/7 by reservation.
        </p>
    </div>

    @if(session('success'))
        <div class="mb-8 p-5 bg-primary/10 border border-primary text-primary rounded-lg text-center font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-8 p-4 bg-red-900/30 border border-red-500/50 text-red-200 rounded-lg text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Booking Form -->
        <div class="lg:col-span-8 bg-surface-container p-6 md:p-8 rounded-xl border border-outline/20">
            <form action="{{ url('/book/submit') }}" method="POST" class="space-y-6" data-lock-submit data-loading-text="Sending request…">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Full Name *</label>
                        <input type="text" name="name" required value="{{ old('name') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="Full Name">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Phone *</label>
                        <input type="tel" name="phone" required value="{{ old('phone') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="+1 (303) ...">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Email *</label>
                        <input type="email" name="email" required value="{{ old('email') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="you@email.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Service Type *</label>
                        <select name="service_type" id="service_type" required class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            @foreach($services as $svc => $svcLabel)
                                <option value="{{ $svc }}" {{ $selSvc === $svc ? 'selected' : '' }}>{{ $svcLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Vehicle *</label>
                        <select name="vehicle" id="vehicle" required class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            @foreach($vehicles as $veh)
                                <option value="{{ $veh }}" {{ $selVeh === $veh ? 'selected' : '' }}>
                                    {{ $veh }}{{ $veh === 'Luxury SUV' ? ' — Yukon, Escalade, Suburban or Wagoneer' : ($veh === 'Sprinter Van' ? ' — groups' : '') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Service-specific fields --}}
                <div id="destination_wrap" class="svc-field" data-for="Mountain transfer">
                    <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Resort Destination *</label>
                    <select name="destination" id="destination" class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                        <option value="" disabled {{ $selDest ? '' : 'selected' }}>Select resort</option>
                        @foreach($destinations as $city => $meta)
                            <option value="{{ $city }}" data-rate="{{ $meta['rate'] }}" data-other="{{ !empty($meta['other']) ? 1 : 0 }}" {{ $selDest === $city ? 'selected' : '' }}>
                                {{ !empty($meta['other']) ? 'Any resort within 120 miles of Denver' : 'Denver to ' . $city }} &mdash; ${{ number_format($meta['rate'], 0) }} each way
                            </option>
                        @endforeach
                    </select>
                </div>
                <div id="hours_wrap" class="svc-field" data-for="Aspen hourly">
                    <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Hours * <span class="normal-case tracking-normal">({{ $minHrs }}-hour minimum)</span></label>
                    <select name="hours" id="hours" class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                        @for($h = $minHrs; $h <= \App\Models\PricingRate::ASPEN_MAX_HOURS; $h++)
                            <option value="{{ $h }}" {{ (int) old('hours', $minHrs) === $h ? 'selected' : '' }}>{{ $h }} hours</option>
                        @endfor
                    </select>
                </div>
                <div id="package_wrap" class="svc-field" data-for="Day package">
                    <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Day Package *</label>
                    <select name="package" id="package" class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                        @foreach(\App\Http\Controllers\ContactController::BOOK_DAY_PACKAGES as $pk)
                            <option value="{{ $pk }}" {{ old('package', request('package')) === $pk ? 'selected' : '' }}>{{ $aspenPackages[$pk]['label'] }} &mdash; ${{ number_format($aspenPackages[$pk]['price']) }} (Luxury SUV)</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Pickup Date &amp; Time *</label>
                        <input type="datetime-local" name="pickup_datetime" id="pickup_datetime" required value="{{ old('pickup_datetime') }}" class="w-full luxury-input text-on-surface px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Pickup Address / Airport *</label>
                        <div class="relative">
                            <input type="text" id="pickup_address" name="pickup_address" required autocomplete="off" value="{{ old('pickup_address') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="DEN or ASE airport, hotel or address">
                            <div id="pickup_address-suggestions" class="loc-suggestions" role="listbox"></div>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2" id="dropoff_label">Drop-Off Address</label>
                    <div class="relative">
                        <input type="text" id="dropoff_address" name="dropoff_address" autocomplete="off" value="{{ old('dropoff_address') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="Hotel, address or airport">
                        <div id="dropoff_address-suggestions" class="loc-suggestions" role="listbox"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Return Trip? *</label>
                        <select name="return_trip" id="return_trip" required onchange="document.getElementById('return_dt_wrap').style.display = (this.value === 'Yes' ? 'block' : 'none'); updateTripPrice();" class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            <option value="No" {{ old('return_trip') === 'No' ? 'selected' : '' }}>No &mdash; One Way</option>
                            <option value="Yes" {{ old('return_trip') === 'Yes' ? 'selected' : '' }}>Yes &mdash; Return Trip</option>
                        </select>
                    </div>
                    <div id="return_dt_wrap" style="display:{{ old('return_trip') === 'Yes' ? 'block' : 'none' }};">
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Return Date &amp; Time</label>
                        <input type="datetime-local" name="return_datetime" value="{{ old('return_datetime') }}" class="w-full luxury-input text-on-surface px-4 py-3">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Passengers *</label>
                        <input type="number" name="passengers" min="1" max="14" required value="{{ old('passengers', 2) }}" class="w-full luxury-input text-on-surface px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Luggage (bags) *</label>
                        <input type="number" name="luggage" min="0" max="30" required value="{{ old('luggage', 2) }}" class="w-full luxury-input text-on-surface px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Skis (sets)</label>
                        <input type="number" name="skis" min="0" max="20" value="{{ old('skis', 0) }}" class="w-full luxury-input text-on-surface px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Flight Number</label>
                        <input type="text" name="flight_number" value="{{ old('flight_number') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="For airport pickups">
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Notes / Special Requests</label>
                    <textarea name="notes" rows="3" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="Child seats, grocery stop, ski gear, event details...">{{ old('notes') }}</textarea>
                </div>

                <div id="trip-price" class="p-4 rounded border border-primary/40 bg-black/40 text-sm text-on-surface-variant" style="display:none;"></div>

                <button type="submit" class="w-full md:w-auto bg-primary text-on-primary px-8 py-4 rounded font-bold uppercase tracking-widest text-xs hover:bg-primary-fixed transition-colors">
                    Submit Booking Request
                </button>
                <p class="text-xs text-on-surface-variant">No payment is taken on this form &mdash; we confirm your vehicle, chauffeur and price first.</p>
            </form>
        </div>

        <!-- Sidebar Info -->
        <div class="lg:col-span-4 space-y-6">
            <div class="p-6 rounded-xl bg-surface-container border border-primary/25 space-y-4">
                <h2 class="font-headline-md text-xl text-primary font-bold">Direct Concierge</h2>
                <p class="text-sm text-on-surface-variant">Call or text us directly for immediate confirmation.</p>
                <a href="tel:+17206714118" class="block w-full text-center bg-primary text-on-primary py-3 rounded font-bold text-xs uppercase tracking-wider">Call +1-720-671-4118</a>
                <a href="mailto:booking@denverlimocars.com" class="block w-full text-center border border-primary text-primary py-3 rounded font-bold text-xs uppercase tracking-wider">booking@denverlimocars.com</a>
            </div>
            <div class="p-6 rounded-xl bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-label-sm text-xs text-primary uppercase tracking-widest font-bold">Mountain Transfers &mdash; Each Way</h3>
                <ul class="text-sm text-on-surface-variant space-y-1">
                    @foreach($destinations as $city => $meta)
                        <li class="flex justify-between gap-3"><span>{{ !empty($meta['other']) ? 'Any resort within 120 mi' : 'Denver to ' . $city }}</span><strong class="text-primary">${{ number_format($meta['rate'], 0) }}</strong></li>
                    @endforeach
                </ul>
                <p class="text-xs text-on-surface-variant">Return trips cost the same as the trip out.</p>
            </div>
            <div class="p-6 rounded-xl bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-label-sm text-xs text-primary uppercase tracking-widest font-bold">Aspen Chauffeur &mdash; All-In</h3>
                <ul class="text-sm text-on-surface-variant space-y-1">
                    <li class="flex justify-between"><span>Luxury SUV</span><strong class="text-primary">${{ number_format($aspenRates['aspen_suv_hourly']) }}/hr</strong></li>
                    <li class="flex justify-between"><span>Executive Sedan</span><strong class="text-primary">${{ number_format($aspenRates['aspen_sedan_hourly']) }}/hr</strong></li>
                    <li class="flex justify-between"><span>Mercedes S-Class</span><strong class="text-primary">${{ number_format($aspenRates['aspen_sclass_hourly']) }}/hr</strong></li>
                    <li class="flex justify-between"><span>Sprinter Van</span><strong class="text-primary">${{ number_format($aspenRates['aspen_sprinter_hourly']) }}/hr</strong></li>
                    <li class="flex justify-between pt-2"><span>Ski Day (6 hrs)</span><strong class="text-primary">${{ number_format($aspenRates['aspen_ski_day_6']) }}</strong></li>
                    <li class="flex justify-between"><span>Full Day (10 hrs)</span><strong class="text-primary">${{ number_format($aspenRates['aspen_full_day_10']) }}</strong></li>
                    <li class="flex justify-between"><span>Ski Week (7 days)</span><strong class="text-primary">${{ number_format($aspenRates['aspen_ski_week_7']) }}</strong></li>
                </ul>
                <p class="text-xs text-on-surface-variant">{{ $minHrs }}-hour minimum. Gratuity and tax included. <a href="{{ url('/aspen-chauffeur') }}" class="text-primary hover:underline">Full Aspen rates</a></p>
            </div>
        </div>
    </div>
</section>

<script>
    /* Show only the fields for the chosen service, and estimate the price from the rate cards.
       The team confirms the final price; this is a guide only. */
    var BOOK = {
        hourly:   @json(collect(\App\Http\Controllers\ContactController::BOOK_VEHICLES)->map(fn ($k) => (float) $aspenRates[$k])),
        packages: @json(collect($aspenPackages)->map(fn ($p) => ['label' => $p['label'], 'price' => $p['price'], 'hours' => $p['hours']])),
        sedanFullDay8: {{ (float) $aspenRates['aspen_sedan_full_day_8'] }},
        lateMult: {{ (float) $aspenRates['aspen_late_night_multiplier'] }},
        lateStart: {{ \App\Models\PricingRate::LATE_NIGHT_START }},
        lateEnd: {{ \App\Models\PricingRate::LATE_NIGHT_END }}
    };

    function fmt(n) { return '$' + Number(n).toLocaleString('en-US', { maximumFractionDigits: 0 }); }

    function lateHours(dt, hours) {
        var m = /T(\d{2}):(\d{2})/.exec(dt || '');
        if (!m) return 0;
        var start = (+m[1]) * 60 + (+m[2]), late = 0;
        for (var i = 0; i < hours; i++) {
            var h = Math.floor(((start + i * 60) % 1440) / 60);
            if (h >= BOOK.lateStart || h < BOOK.lateEnd) late++;
        }
        return late;
    }

    function updateServiceFields() {
        var svc = document.getElementById('service_type').value;
        document.querySelectorAll('.svc-field').forEach(function (el) {
            var on = el.getAttribute('data-for') === svc;
            el.style.display = on ? 'block' : 'none';
            el.querySelectorAll('select, input').forEach(function (f) { f.disabled = !on; f.required = on; });
        });
        var dest = document.getElementById('destination');
        var other = svc === 'Mountain transfer' && dest.selectedIndex > 0 && dest.options[dest.selectedIndex].getAttribute('data-other') === '1';
        document.getElementById('dropoff_label').textContent = other ? 'Which Resort & Hotel? *' : (svc === 'Mountain transfer' ? 'Hotel / Drop-Off Address at the Resort' : 'Drop-Off Address');
        document.getElementById('dropoff_address').required = other;
        document.getElementById('dropoff_address').placeholder = other ? 'e.g. Keystone Lodge, Keystone' : 'Hotel, address or airport';
        updateTripPrice();
    }

    function updateTripPrice() {
        var box = document.getElementById('trip-price');
        var svc = document.getElementById('service_type').value;
        var veh = document.getElementById('vehicle').value;
        var dt  = document.getElementById('pickup_datetime').value;
        var isReturn = document.getElementById('return_trip').value === 'Yes';
        var html = '';

        if (svc === 'Mountain transfer') {
            var sel = document.getElementById('destination'), opt = sel.options[sel.selectedIndex];
            var rate = opt ? parseFloat(opt.getAttribute('data-rate')) : NaN;
            if (!isNaN(rate)) {
                html = '<strong class="text-white">' + opt.text.split('—')[0].trim() + '</strong>: ' + fmt(rate) + ' one way' +
                    (isReturn ? ' + ' + fmt(rate) + ' return = <strong class="text-primary">' + fmt(rate * 2) + ' round trip</strong>' : '');
            }
        } else if (svc === 'Aspen hourly') {
            var hrs = parseInt(document.getElementById('hours').value, 10), r = BOOK.hourly[veh];
            var late = lateHours(dt, hrs), total = hrs * r + late * r * (BOOK.lateMult - 1);
            html = 'Estimate: ' + hrs + ' hrs × ' + fmt(r) + '/hr' + (late ? ' + late night (' + late + ' hr after 11 PM)' : '') +
                ' = <strong class="text-primary">' + fmt(total) + '</strong> all-in';
        } else if (svc === 'Day package') {
            var p = BOOK.packages[document.getElementById('package').value];
            if (veh === 'Luxury SUV') {
                var lh = lateHours(dt, p.hours), t = p.price + lh * BOOK.hourly['Luxury SUV'] * (BOOK.lateMult - 1);
                html = 'Estimate: ' + p.label + ' = <strong class="text-primary">' + fmt(t) + '</strong> all-in' + (lh ? ' (incl. late night)' : '');
            } else if (veh === 'Executive Sedan' && document.getElementById('package').value === 'full_day_8') {
                html = 'Estimate: Executive Sedan full day (8 hrs) = <strong class="text-primary">' + fmt(BOOK.sedanFullDay8) + '</strong> all-in';
            } else {
                html = veh + ' day packages are quoted on request.';
            }
        } else if (svc === 'Ski week') {
            html = veh === 'Luxury SUV'
                ? 'Estimate: Ski Week (7 days) = <strong class="text-primary">' + fmt(BOOK.packages.ski_week.price) + '</strong> all-in'
                : veh + ' ski weeks are quoted on request.';
        } else {
            html = 'We will quote this trip and confirm your vehicle, chauffeur and price.';
        }

        box.innerHTML = html;
        box.style.display = html ? 'block' : 'none';
    }

    ['service_type', 'destination'].forEach(function (id) { document.getElementById(id).addEventListener('change', updateServiceFields); });
    ['vehicle', 'hours', 'package', 'pickup_datetime'].forEach(function (id) { document.getElementById(id).addEventListener('change', updateTripPrice); });
    updateServiceFields();
</script>

<style>
    /* Tailwind's forms plugin paints text inputs white; keep the booking form dark and readable */
    form .luxury-input { background-color: #1a1a1a; color: #e5e2e1; color-scheme: dark; }
    form .luxury-input::placeholder { color: #8a8580; }
    form .luxury-input:focus { background-color: #222; }

    .loc-suggestions { display: none; position: absolute; top: calc(100% + 3px); left: 0; right: 0; z-index: 50;
        background: #1a1a1a; border: 1px solid rgba(197,160,89,.35); border-radius: 6px; max-height: 260px; overflow-y: auto;
        box-shadow: 0 10px 28px rgba(0,0,0,.5); }
    .loc-suggestions.show { display: block; }
    .loc-item { display: flex; align-items: center; gap: 10px; padding: 10px 14px; cursor: pointer; border-top: 1px solid #2a2a2a; color: #e5e2e1; font-size: .85rem; }
    .loc-item:first-child { border-top: none; }
    .loc-item:hover, .loc-item.active { background: #262626; }
    .loc-item .material-symbols-outlined { color: #c5a059; font-size: 18px; flex-shrink: 0; }
    .loc-item .loc-body { display: flex; flex-direction: column; min-width: 0; }
    .loc-item .loc-name { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .loc-item .loc-type { font-size: .66rem; color: #c5a059; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; }
    .loc-item.muted { color: #8a8580; cursor: default; }
</style>

<script>
/* Location suggestions (Photon / OpenStreetMap), same service as the homepage widget.
   Pickup is biased toward Denver; the resort drop-off is biased toward the chosen resort. */
(function () {
    var DENVER = { lat: 39.7392, lon: -104.9903 };
    var RESORTS = {
        'Aspen':        { lat: 39.1911, lon: -106.8175 },
        'Vail':         { lat: 39.6403, lon: -106.3742 },
        'Breckenridge': { lat: 39.4817, lon: -106.0384 },
        'Winter Park':  { lat: 39.8917, lon: -105.7631 },
        'Beaver Creek': { lat: 39.6042, lon: -106.5165 },
        'Avon':         { lat: 39.6314, lon: -106.5222 }
    };

    function placeInfo(p) {
        var t = (p.type || '').toLowerCase(), v = (p.osm_value || '').toLowerCase();
        if (v === 'aerodrome' || t === 'aerodrome') return ['flight', 'Airport'];
        if (['hotel', 'motel', 'hostel', 'guest_house', 'chalet', 'apartment'].indexOf(v) !== -1) return ['hotel', 'Hotel / Lodging'];
        if (t === 'house' || t === 'street') return ['home', 'Address'];
        if (['city', 'town', 'village', 'district'].indexOf(t) !== -1) return ['location_city', 'Area'];
        return ['location_on', 'Place'];
    }

    function label(p) {
        var street = p.street ? ((p.housenumber ? p.housenumber + ' ' : '') + p.street) : '';
        var parts = [p.name, street, p.city || p.town || p.village, p.state];
        return parts.filter(function (x, i) { return x && parts.indexOf(x) === i; }).join(', ');
    }

    function setup(inputId, biasFn) {
        var input = document.getElementById(inputId);
        var box = document.getElementById(inputId + '-suggestions');
        var timer, controller;

        function close() { box.classList.remove('show'); box.innerHTML = ''; }
        function message(icon, text) {
            box.innerHTML = '';
            var row = document.createElement('div');
            row.className = 'loc-item muted';
            row.innerHTML = '<span class="material-symbols-outlined"></span><span></span>';
            row.children[0].textContent = icon;
            row.children[1].textContent = text;
            box.appendChild(row);
            box.classList.add('show');
        }

        input.addEventListener('input', function () {
            var q = input.value.trim();
            clearTimeout(timer);
            if (q.length < 2) { close(); return; }
            message('search', 'Searching places…');
            timer = setTimeout(function () {
                if (controller) controller.abort();
                controller = new AbortController();
                var b = biasFn();
                // All trips are inside Colorado: restrict to a Colorado box, ranked by distance to the bias point
                var url = 'https://photon.komoot.io/api/?q=' + encodeURIComponent(q) + '&limit=8&lang=en&zoom=10'
                        + '&lat=' + b.lat + '&lon=' + b.lon + '&bbox=-109.06,36.99,-102.04,41.01';
                var thisController = controller;
                var timeout = setTimeout(function () { thisController.abort('timeout'); }, 8000);
                fetch(url, { signal: controller.signal })
                    .finally(function () { clearTimeout(timeout); })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        var feats = (data.features || []).filter(function (f) {
                            var c = f.properties.countrycode || '';
                            return !c || c === 'US';
                        });
                        if (!feats.length) { message('search_off', 'No places found. You can still type the address.'); return; }
                        box.innerHTML = '';
                        feats.forEach(function (f) {
                            var text = label(f.properties), info = placeInfo(f.properties);
                            if (!text) return;
                            var row = document.createElement('div');
                            row.className = 'loc-item';
                            row.setAttribute('role', 'option');
                            row.innerHTML = '<span class="material-symbols-outlined"></span><span class="loc-body"><span class="loc-name"></span><span class="loc-type"></span></span>';
                            row.querySelector('.material-symbols-outlined').textContent = info[0];
                            row.querySelector('.loc-name').textContent = text;
                            row.querySelector('.loc-type').textContent = info[1];
                            row.addEventListener('mousedown', function (e) { e.preventDefault(); input.value = text; close(); });
                            box.appendChild(row);
                        });
                        box.classList.add('show');
                    })
                    .catch(function () {
                        // Aborted because the user typed again: a newer request owns the box
                        if (thisController !== controller) return;
                        message('wifi_off', 'Suggestions unavailable. You can still type the address.');
                    });
            }, 280);
        });

        input.addEventListener('keydown', function (e) {
            if (!box.classList.contains('show')) return;
            var items = [].slice.call(box.querySelectorAll('.loc-item:not(.muted)'));
            var idx = items.findIndex(function (el) { return el.classList.contains('active'); });
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (!items.length) return;
                if (idx >= 0) items[idx].classList.remove('active');
                idx = e.key === 'ArrowDown' ? (idx + 1) % items.length : (idx - 1 + items.length) % items.length;
                items[idx].classList.add('active');
                items[idx].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter') {
                e.preventDefault();  // don't submit the form while choosing
                if (idx >= 0) { input.value = items[idx].querySelector('.loc-name').textContent; close(); }
            } else if (e.key === 'Escape') {
                close();
            }
        });

        input.addEventListener('blur', function () { setTimeout(close, 150); });
    }

    function isAspenService() { return ['Aspen hourly', 'Day package', 'Ski week'].indexOf(document.getElementById('service_type').value) !== -1; }
    setup('pickup_address', function () { return isAspenService() ? RESORTS.Aspen : DENVER; });
    setup('dropoff_address', function () {
        if (isAspenService()) return RESORTS.Aspen;
        return RESORTS[document.getElementById('destination').value] || DENVER;
    });
})();
</script>
@endsection
