@extends('layouts.app')

@section('title', 'Book Now | Colorado Mountain & Resorts Trips')

@section('content')
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-10">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">Colorado Mountain &amp; Resorts Trips</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-3">Book a Resort Trip</h1>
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
                        @php $selSvc = old('service_type', request('service', 'Resort trip')); @endphp
                        <select name="service_type" required class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            @foreach(['Resort trip' => 'Resort trip from a Denver address', 'Airport to resort' => 'Denver Airport (DEN) to resort'] as $svc => $svcLabel)
                                <option value="{{ $svc }}" {{ $selSvc === $svc ? 'selected' : '' }}>{{ $svcLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Vehicle *</label>
                        @php
                            $selVeh = old('vehicle', request('vehicle'));
                            $fleet = \App\Models\Vehicle::where('status', 'Active')->get();
                        @endphp
                        <select name="vehicle" required class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            @foreach($fleet as $veh)
                                <option value="{{ $veh->name }}" {{ $selVeh === $veh->name ? 'selected' : '' }}>{{ $veh->name }} &mdash; up to {{ $veh->passengers }} passengers, {{ $veh->luggage }} bags</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Pickup Date &amp; Time *</label>
                        <input type="datetime-local" name="pickup_datetime" required value="{{ old('pickup_datetime') }}" class="w-full luxury-input text-on-surface px-4 py-3">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Pickup Address / Airport *</label>
                        <div class="relative">
                            <input type="text" id="pickup_address" name="pickup_address" required autocomplete="off" value="{{ old('pickup_address') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="DEN Airport or Denver address">
                            <div id="pickup_address-suggestions" class="loc-suggestions" role="listbox"></div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Resort Destination *</label>
                        @php $selDest = old('destination', request('destination')); @endphp
                        <select name="destination" id="destination" required class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            <option value="" disabled {{ $selDest ? '' : 'selected' }}>Select resort</option>
                            @foreach($destinations as $city => $meta)
                                <option value="{{ $city }}" data-rate="{{ $meta['rate'] }}" {{ $selDest === $city ? 'selected' : '' }}>{{ $city }} &mdash; ${{ number_format($meta['rate'], 0) }} each way</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Hotel / Drop-Off Address at the Resort</label>
                    <div class="relative">
                        <input type="text" id="dropoff_address" name="dropoff_address" autocomplete="off" value="{{ old('dropoff_address') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="e.g. The Hythe, Vail">
                        <div id="dropoff_address-suggestions" class="loc-suggestions" role="listbox"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Return Trip? *</label>
                        <select name="return_trip" id="return_trip" required onchange="document.getElementById('return_dt_wrap').style.display = (this.value === 'Yes' ? 'block' : 'none'); updateTripPrice();" class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            <option value="No" {{ old('return_trip') === 'No' ? 'selected' : '' }}>No &mdash; One Way</option>
                            <option value="Yes" {{ old('return_trip') === 'Yes' ? 'selected' : '' }}>Yes &mdash; Return Trip (same rate each way)</option>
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
                        <input type="number" name="passengers" min="1" max="7" required value="{{ old('passengers', 2) }}" class="w-full luxury-input text-on-surface px-4 py-3">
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
                        <input type="text" name="flight_number" value="{{ old('flight_number') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="e.g. UA 1234">
                    </div>
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Notes / Special Requests</label>
                    <textarea name="notes" rows="3" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="Child seats, grocery stop, ski gear details...">{{ old('notes') }}</textarea>
                </div>

                <div id="trip-price" class="p-4 rounded border border-primary/40 bg-black/40 text-sm text-on-surface-variant" style="display:none;"></div>

                <button type="submit" class="w-full md:w-auto bg-primary text-on-primary px-8 py-4 rounded font-bold uppercase tracking-widest text-xs hover:bg-primary-fixed transition-colors">
                    Submit Booking Request
                </button>
            </form>
        </div>

        <!-- Sidebar Info -->
        <div class="lg:col-span-4 space-y-6">
            <div class="p-6 rounded-xl bg-surface-container border border-primary/25 space-y-4">
                <h2 class="font-headline-md text-xl text-primary font-bold">Direct Concierge</h2>
                <p class="text-sm text-on-surface-variant">Call or text us directly for immediate confirmation of your resort trip.</p>
                <a href="tel:+17206714118" class="block w-full text-center bg-primary text-on-primary py-3 rounded font-bold text-xs uppercase tracking-wider">Call +1-720-671-4118</a>
                <a href="mailto:booking@denverlimocars.com" class="block w-full text-center border border-primary text-primary py-3 rounded font-bold text-xs uppercase tracking-wider">booking@denverlimocars.com</a>
            </div>
            <div class="p-6 rounded-xl bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-label-sm text-xs text-primary uppercase tracking-widest font-bold">Resort Prices &mdash; Each Way</h3>
                <ul class="text-sm text-on-surface-variant space-y-1">
                    @foreach($destinations as $city => $meta)
                        <li class="flex justify-between"><span>Denver to {{ $city }}</span><strong class="text-primary">${{ number_format($meta['rate'], 0) }}</strong></li>
                    @endforeach
                </ul>
                <p class="text-xs text-on-surface-variant">Return trips cost the same as the trip out.</p>
            </div>
        </div>
    </div>
</section>

<script>
    function updateTripPrice() {
        var sel = document.getElementById('destination');
        var box = document.getElementById('trip-price');
        var opt = sel.options[sel.selectedIndex];
        var rate = opt ? parseFloat(opt.getAttribute('data-rate')) : NaN;
        if (isNaN(rate)) { box.style.display = 'none'; return; }
        var isReturn = document.getElementById('return_trip').value === 'Yes';
        var fmt = function (n) { return '$' + n.toLocaleString('en-US', { maximumFractionDigits: 0 }); };
        box.innerHTML = 'Denver to <strong class="text-white">' + sel.value + '</strong>: ' + fmt(rate) + ' one way' +
            (isReturn ? ' + ' + fmt(rate) + ' return = <strong class="text-primary">' + fmt(rate * 2) + ' round trip</strong>' : '');
        box.style.display = 'block';
    }
    document.getElementById('destination').addEventListener('change', updateTripPrice);
    updateTripPrice();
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

    setup('pickup_address', function () { return DENVER; });
    setup('dropoff_address', function () {
        return RESORTS[document.getElementById('destination').value] || DENVER;
    });
})();
</script>
@endsection
