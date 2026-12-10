@extends('layouts.app')

@section('title', 'Book Now | DenverLimo Car Services LLC')

@section('content')
<section class="py-16 md:py-24 px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
    <div class="mb-10">
        <p class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2">DenverLimo Car Services LLC</p>
        <h1 class="font-display-lg-mobile md:font-display-lg text-display-lg-mobile md:text-display-lg text-white mb-3">Book Now / Request Chauffeur</h1>
        <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl">
            Call or text <a href="tel:+17206714118" class="text-primary font-semibold">+1-720-671-4118</a> &bull; Email <a href="mailto:info@denvercars.com" class="text-primary font-semibold">info@denvercars.com</a> &bull; Available 24/7 by reservation.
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
            <form action="{{ url('/book/submit') }}" method="POST" class="space-y-6">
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
                        @php $selSvc = old('service_type', request('service', 'Mountain transfer')); @endphp
                        <select name="service_type" required class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            @foreach(['Aspen hourly', 'Day package', 'Ski week', 'Mountain transfer', 'Airport transfer', 'Wedding or event', 'Other'] as $svc)
                                <option value="{{ $svc }}" {{ $selSvc === $svc ? 'selected' : '' }}>{{ $svc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Vehicle *</label>
                        @php $selVeh = old('vehicle', request('vehicle', 'Luxury SUV')); @endphp
                        <select name="vehicle" required class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
                            @foreach(['Luxury SUV', 'Executive Sedan', 'Mercedes S-Class', 'Sprinter Van'] as $veh)
                                <option value="{{ $veh }}" {{ str_contains($selVeh, $veh) ? 'selected' : '' }}>{{ $veh }}</option>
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
                        <input type="text" name="pickup_address" required value="{{ old('pickup_address') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="DEN Airport, ASE, or address">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Drop-Off Resort / Address *</label>
                        <input type="text" name="dropoff_address" required value="{{ old('dropoff_address') }}" class="w-full luxury-input text-on-surface px-4 py-3" placeholder="Vail, Aspen, Breckenridge...">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs uppercase tracking-wider text-on-surface-variant mb-2">Return Trip? *</label>
                        <select name="return_trip" id="return_trip" required onchange="document.getElementById('return_dt_wrap').style.display = (this.value === 'Yes' ? 'block' : 'none');" class="w-full luxury-input text-on-surface px-4 py-3 bg-[#1a1a1a]">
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
                        <input type="number" name="passengers" min="1" max="20" required value="{{ old('passengers', 2) }}" class="w-full luxury-input text-on-surface px-4 py-3">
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

                <button type="submit" class="w-full md:w-auto bg-primary text-on-primary px-8 py-4 rounded font-bold uppercase tracking-widest text-xs hover:bg-primary-fixed transition-colors">
                    Submit Booking Request
                </button>
            </form>
        </div>

        <!-- Sidebar Info -->
        <div class="lg:col-span-4 space-y-6">
            <div class="p-6 rounded-xl bg-surface-container border border-primary/25 space-y-4">
                <h2 class="font-headline-md text-xl text-primary font-bold">Direct Concierge</h2>
                <p class="text-sm text-on-surface-variant">Call or text us directly for immediate confirmation or custom ski-week itineraries.</p>
                <a href="tel:+17206714118" class="block w-full text-center bg-primary text-on-primary py-3 rounded font-bold text-xs uppercase tracking-wider">Call +1-720-671-4118</a>
                <a href="mailto:info@denvercars.com" class="block w-full text-center border border-primary text-primary py-3 rounded font-bold text-xs uppercase tracking-wider">info@denvercars.com</a>
            </div>
            <div class="p-6 rounded-xl bg-surface-container border border-outline/20 space-y-3">
                <h3 class="font-label-sm text-xs text-primary uppercase tracking-widest font-bold">Service Area</h3>
                <p class="text-sm text-on-surface-variant leading-relaxed">
                    Denver &bull; Aspen &bull; Snowmass &bull; Vail &bull; Beaver Creek &bull; Avon &bull; Breckenridge &bull; Winter Park &bull; Resorts within 120 miles of Denver &bull; ASE &amp; DEN Airports.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
