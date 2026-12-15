@extends('layouts.app')

@section('title', 'Secure Checkout | Colorado Mountain & Resorts Trips')

@section('content')
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    
    <!-- Progress Indicator -->
    <div class="max-w-3xl mx-auto mb-12">
        <div class="flex items-center justify-between text-xs md:text-sm uppercase tracking-widest font-semibold font-body-sm">
            <span class="text-primary flex items-center gap-2"><span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/20 border border-primary text-primary">1</span> Select Vehicle</span>
            <span class="w-12 md:w-24 h-[1px] bg-primary"></span>
            <span class="text-primary flex items-center gap-2"><span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/20 border border-primary text-primary">2</span> Checkout</span>
            <span class="w-12 md:w-24 h-[1px] bg-outline/25"></span>
            <span class="text-on-surface-variant/50 flex items-center gap-2"><span class="w-6 h-6 flex items-center justify-center rounded-full bg-surface-container border border-outline/10 text-on-surface-variant/50">3</span> Confirmation</span>
        </div>
    </div>

    <!-- 2-Column Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-start">
        
        <!-- Left: Forms -->
        <div class="lg:col-span-8 space-y-8">
            <form action="{{ url('/checkout/passenger') }}" method="POST" class="space-y-8" data-lock-submit data-loading-text="Please wait…">
                @csrf
                
                <!-- Hidden fields to pass booking criteria -->
                <input type="hidden" name="vehicle" value="{{ $vehicle['key'] }}">
                <input type="hidden" name="pickup" value="{{ $search['pickup'] }}">
                @if(isset($search['pickup_lat'], $search['pickup_lon']))
                    <input type="hidden" name="pickup_lat" value="{{ $search['pickup_lat'] }}">
                    <input type="hidden" name="pickup_lon" value="{{ $search['pickup_lon'] }}">
                @endif
                @if($search['service_type'] === 'hourly')
                    <input type="hidden" name="package" value="{{ $search['package'] }}">
                    @if($search['package'] === 'hourly')<input type="hidden" name="hours" value="{{ $search['hours'] }}">@endif
                @else
                    @if($search['service_type'] === 'airport')<input type="hidden" name="dropoff" value="{{ $search['dropoff'] }}">@endif
                    <input type="hidden" name="dropoff_address" value="{{ $search['dropoff_address'] }}">
                    @if(isset($search['dropoff_lat'], $search['dropoff_lon']))
                        <input type="hidden" name="dropoff_lat" value="{{ $search['dropoff_lat'] }}">
                        <input type="hidden" name="dropoff_lon" value="{{ $search['dropoff_lon'] }}">
                    @endif
                    <input type="hidden" name="trip_type" value="{{ $search['trip_type'] ?? 'one_way' }}">
                    @if(($search['trip_type'] ?? '') === 'round_trip')
                        <input type="hidden" name="return_date" value="{{ $search['return_date'] }}">
                        <input type="hidden" name="return_time" value="{{ $search['return_time'] }}">
                    @endif
                @endif
                <input type="hidden" name="date" value="{{ $search['date'] }}">
                <input type="hidden" name="time" value="{{ $search['time'] }}">
                <input type="hidden" name="passengers" value="{{ $search['passengers'] }}">
                <input type="hidden" name="luggage" value="{{ $search['luggage'] }}">
                <input type="hidden" name="service_type" value="{{ $search['service_type'] }}">

                <!-- 1. Passenger Details -->
                <div class="bg-surface-container p-6 rounded-xl border border-outline/15 shadow-md space-y-6">
                    <h2 class="font-headline-md text-headline-md text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-[24px]">person</span>
                        Passenger Information
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2" for="first_name">First Name</label>
                            <input class="w-full luxury-input px-4 py-3 text-on-surface" type="text" id="first_name" name="first_name" required />
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2" for="last_name">Last Name</label>
                            <input class="w-full luxury-input px-4 py-3 text-on-surface" type="text" id="last_name" name="last_name" required />
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2" for="email">Email Address</label>
                            <input class="w-full luxury-input px-4 py-3 text-on-surface" type="email" id="email" name="email" required />
                        </div>
                        <div>
                            <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2" for="phone">Phone Number</label>
                            <input class="w-full luxury-input px-4 py-3 text-on-surface" type="tel" id="phone" name="phone" required />
                        </div>
                    </div>
                </div>

                <!-- 2. Flight Tracking / Additional Notes -->
                <div class="bg-surface-container p-6 rounded-xl border border-outline/15 shadow-md space-y-6">
                    <h2 class="font-headline-md text-headline-md text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-[24px]">flight</span>
                        Flight Tracking &amp; Notes
                    </h2>
                    
                    {{-- Flight number: DEN arrivals for resort trips, ASE arrivals for Aspen chauffeur --}}
                    <div>
                        <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2" for="flight_number">Airline &amp; Flight Number (Optional)</label>
                        <input class="w-full luxury-input px-4 py-3 text-on-surface placeholder:text-on-surface-variant/30" type="text" id="flight_number" name="flight_number" placeholder="e.g. United Airlines UA1234"/>
                        <p class="font-body-sm text-body-sm text-on-surface-variant opacity-60 mt-1">
                            {{ $search['service_type'] === 'hourly' ? 'Flying into Aspen (ASE), commercial or private jet? We track your flight and meet you with a name sign.' : 'We track flights dynamically to align chauffeur arrival with landing.' }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="block font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-2" for="notes">Special Instructions (Optional)</label>
                        <textarea class="w-full luxury-input px-4 py-3 text-on-surface placeholder:text-on-surface-variant/30 resize-none" id="notes" name="notes" placeholder="Child seat specifications, gate codes, or luggage requests" rows="3"></textarea>
                    </div>
                </div>

                <!-- Proceed to Confirmation -->
                <div class="pt-4 flex flex-col items-center gap-3">
                    <button type="submit" class="w-full bg-primary text-on-primary font-label-lg text-label-lg py-4 rounded-md hover:bg-primary-fixed transition-all duration-300 shadow-[0_4px_20px_rgba(197,160,89,0.4)] flex items-center justify-center gap-2">
                        <span>Proceed to Confirmation</span>
                        <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                    </button>
                    <p class="font-body-sm text-body-sm text-on-surface-variant opacity-60 text-center flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-sm">shield</span>
                        Your information is securely processed.
                    </p>
                </div>
            </form>
        </div>

        <!-- Right: Order Summary Sidebar -->
        <aside class="lg:col-span-4 bg-surface p-6 rounded-xl border border-outline/20 shadow-lg space-y-6">
            <h2 class="font-headline-md text-headline-md text-white border-b border-outline/10 pb-4 flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">assignment</span>
                Booking Summary
            </h2>
            
            <!-- Vehicle Highlight -->
            <div class="flex items-center gap-4 border-b border-outline/10 pb-4">
                <div class="w-20 h-16 rounded overflow-hidden flex-shrink-0 bg-surface-container border border-outline/10">
                    <img class="w-full h-full object-cover" src="{{ $vehicle['image'] }}" alt="{{ $vehicle['name'] }}"/>
                </div>
                <div>
                    <h3 class="font-body-md text-body-md text-white font-semibold">{{ $vehicle['name'] }}</h3>
                    <p class="font-label-sm text-label-sm text-primary uppercase tracking-wider">{{ $vehicle['class'] }}</p>
                </div>
            </div>

            <!-- Route Details -->
            <div class="space-y-4 border-b border-outline/10 pb-4 text-body-md">
                <div class="flex gap-3">
                    <span class="material-symbols-outlined text-primary text-xl">event</span>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Date &amp; Time</p>
                        <p class="font-body-md text-body-md text-white">{{ \Carbon\Carbon::parse($search['date'])->format('M d, Y') }} at {{ $search['time'] }}</p>
                    </div>
                </div>
                @if(($search['trip_type'] ?? '') === 'round_trip')
                <div class="flex gap-3">
                    <span class="material-symbols-outlined text-primary text-xl">event_repeat</span>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Return Trip</p>
                        <p class="font-body-md text-body-md text-white">{{ \Carbon\Carbon::parse($search['return_date'])->format('M d, Y') }} at {{ $search['return_time'] }} &mdash; back to {{ $search['pickup'] }}</p>
                    </div>
                </div>
                @endif
                
                <div class="flex gap-3">
                    <span class="material-symbols-outlined text-primary text-xl">my_location</span>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Pickup</p>
                        <p class="font-body-md text-body-md text-white">{{ $search['pickup'] }}</p>
                    </div>
                </div>

                @if($search['service_type'] === 'hourly' && !empty($search['quote']))
                    <div class="flex gap-3">
                        <span class="material-symbols-outlined text-primary text-xl">schedule</span>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Chauffeur Service</p>
                            <p class="font-body-md text-body-md text-white">{{ $search['quote']['label'] }}</p>
                        </div>
                    </div>
                @endif

                @if($search['service_type'] !== 'hourly')
                    <div class="flex gap-3">
                        <span class="material-symbols-outlined text-primary text-xl">location_on</span>
                        <div>
                            <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Dropoff</p>
                            <p class="font-body-md text-body-md text-white">{{ $search['dropoff_label'] ?? $search['dropoff'] }}</p>
                        </div>
                    </div>
                @endif
                
                <div class="flex gap-3">
                    <span class="material-symbols-outlined text-primary text-xl">group</span>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Travelers</p>
                        <p class="font-body-md text-body-md text-white">{{ $search['passengers'] }} passengers, {{ $search['luggage'] }} bags</p>
                    </div>
                </div>
            </div>

            <!-- Cost Breakdown -->
            @include('partials.trip-cost-breakdown', ['trip' => $search + ['total' => $total]])
        </aside>
    </div>
</div>

@endsection
