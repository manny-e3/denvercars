@extends('layouts.app')

@section('title', 'Available Vehicles | Colorado Mountain & Resorts Trips')

@section('content')
@php
    // Trip fields carried to checkout / back to the search form (never the price: the server recomputes it)
    $isAspen = $search['service_type'] === 'hourly';
    $tripParams = array_filter([
        'service_type' => $search['service_type'],
        'pickup'       => $search['pickup'],
        'pickup_lat'   => $search['pickup_lat'] ?? null,
        'pickup_lon'   => $search['pickup_lon'] ?? null,
        'dropoff'      => $search['service_type'] === 'airport' ? $search['dropoff'] : null,
        'dropoff_address' => $search['dropoff_address'] ?? null,
        'dropoff_lat'  => $search['dropoff_lat'] ?? null,
        'dropoff_lon'  => $search['dropoff_lon'] ?? null,
        'trip_type'    => $search['trip_type'] ?? null,
        'return_date'  => $search['return_date'] ?? null,
        'return_time'  => $search['return_time'] ?? null,
        'package'      => $search['package'] ?? null,
        'hours'        => ($search['package'] ?? null) === 'hourly' ? $search['hours'] : null,
        'date'         => $search['date'],
        'time'         => $search['time'],
        'passengers'   => $search['passengers'],
        'luggage'      => $search['luggage'],
    ], fn ($v) => $v !== null && $v !== '');
@endphp
<div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-12">
    
    <!-- Progress Indicator -->
    <div class="max-w-3xl mx-auto mb-12">
        <div class="flex items-center justify-between text-xs md:text-sm uppercase tracking-widest font-semibold font-body-sm">
            <span class="text-primary flex items-center gap-2"><span class="w-6 h-6 flex items-center justify-center rounded-full bg-primary/20 border border-primary text-primary">1</span> Select Vehicle</span>
            <span class="w-12 md:w-24 h-[1px] bg-outline/25"></span>
            <span class="text-on-surface-variant/50 flex items-center gap-2"><span class="w-6 h-6 flex items-center justify-center rounded-full bg-surface-container border border-outline/10 text-on-surface-variant/50">2</span> Checkout</span>
            <span class="w-12 md:w-24 h-[1px] bg-outline/25"></span>
            <span class="text-on-surface-variant/50 flex items-center gap-2"><span class="w-6 h-6 flex items-center justify-center rounded-full bg-surface-container border border-outline/10 text-on-surface-variant/50">3</span> Confirmation</span>
        </div>
    </div>

    <!-- Search Criteria Summary Header -->
    <div class="bg-surface-container p-6 rounded-xl border border-outline/15 shadow-md flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
        <div class="space-y-2">
            <h1 class="font-headline-md text-headline-md text-white font-bold flex items-center gap-2">
                <span class="material-symbols-outlined text-primary">directions_car</span>
                Available Vehicles
            </h1>
            <div class="flex flex-wrap gap-x-6 gap-y-1 text-on-surface-variant text-body-md font-body-md">
                <p class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">my_location</span> <span class="font-medium text-on-surface">Pickup:</span> {{ $search['pickup'] }}</p>
                @if($isAspen)
                    <p class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">schedule</span> <span class="font-medium text-on-surface">Chauffeur:</span> {{ $search['quote']['label'] }}</p>
                @endif
                @if(!$isAspen)
                    <p class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">location_on</span> <span class="font-medium text-on-surface">Dropoff:</span> {{ $search['dropoff_label'] }}</p>
                    @if(!empty($search['distance_miles']) && $search['distance_miles'] > 0)
                        <p class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">route</span> <span class="font-medium text-on-surface">Distance:</span> ~{{ number_format($search['distance_miles'], 1) }} miles</p>
                    @endif
                @endif
                <p class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">calendar_month</span> {{ \Carbon\Carbon::parse($search['date'])->format('M d, Y') }} at {{ $search['time'] }}</p>
                @if(($search['trip_type'] ?? '') === 'round_trip')
                    <p class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">event_repeat</span> <span class="font-medium text-on-surface">Return:</span> {{ \Carbon\Carbon::parse($search['return_date'])->format('M d, Y') }} at {{ $search['return_time'] }}</p>
                @endif
                <p class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">group</span> {{ $search['passengers'] }} passenger(s)</p>
                <p class="flex items-center gap-1"><span class="material-symbols-outlined text-sm text-primary">luggage</span> {{ $search['luggage'] }} bag(s)</p>
            </div>
        </div>
        <a href="{{ url('/') }}?{{ http_build_query($tripParams) }}#book" class="border border-primary text-primary px-5 py-3 rounded-md hover:bg-surface-variant text-label-lg font-label-lg transition-colors whitespace-nowrap">
            Modify Search
        </a>
    </div>

    <!-- Vehicles List -->
    <div class="space-y-8">
        @php $shownCount = 0; @endphp
        @foreach($vehicles as $vehicle)
            
            <!-- Vehicle Card -->
            <div class="bg-surface p-6 rounded-xl border {{ $vehicle['eligible'] ? 'border-outline/20 hover:border-primary/50' : 'border-outline/5 opacity-50' }} flex flex-col lg:flex-row justify-between items-stretch gap-6 transition-all duration-300">
                <!-- Vehicle Image -->
                <div class="lg:w-1/3 relative rounded-lg overflow-hidden h-48 lg:h-auto min-h-[180px]">
                    <img class="w-full h-full object-cover mix-blend-luminosity hover:mix-blend-normal transition-all duration-500" src="{{ $vehicle['image'] }}" alt="{{ $vehicle['name'] }}"/>
                    <div class="absolute inset-0 bg-black/10"></div>
                </div>

                <!-- Vehicle Details -->
                <div class="lg:w-5/12 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="font-headline-md text-headline-md text-white font-semibold">{{ $vehicle['name'] }}</h2>
                            <span class="font-label-sm text-label-sm text-primary bg-primary/10 px-2 py-0.5 rounded">{{ $vehicle['class'] }}</span>
                        </div>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-2">{{ $vehicle['description'] }}</p>
                    </div>

                    <div class="flex gap-x-6 text-on-surface-variant text-label-sm font-label-sm flex-wrap gap-y-2">
                        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]">group</span> {{ $vehicle['passengers'] }} Max Passengers</span>
                        <span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[18px]">work</span> {{ $vehicle['luggage'] }} Max Bags</span>
                    </div>

                    <div class="flex items-center gap-4 text-on-surface-variant text-body-sm font-body-sm">
                        <span class="flex items-center gap-1 text-primary"><span class="material-symbols-outlined text-sm">check_circle</span> Wi-Fi</span>
                        <span class="flex items-center gap-1 text-primary"><span class="material-symbols-outlined text-sm">check_circle</span> Bottled Water</span>
                        <span class="flex items-center gap-1 text-primary"><span class="material-symbols-outlined text-sm">check_circle</span> Real-time flight tracking</span>
                    </div>
                </div>

                <!-- Price & CTA -->
                <div class="lg:w-3/12 border-t lg:border-t-0 lg:border-l border-outline/10 pt-6 lg:pt-0 lg:pl-6 flex flex-col justify-between items-stretch lg:items-end text-left lg:text-right">
                    <div class="space-y-1">
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">Estimated Total Fare</p>
                        <p class="font-headline-lg text-headline-lg text-primary font-bold">${{ number_format($vehicle['total_fare'], 2) }}</p>
                        <div class="font-body-sm text-body-sm text-on-surface-variant opacity-60 space-y-0.5 mt-1">
                            @if($isAspen)
                                @include('partials.aspen-price-lines', ['quote' => $search['quote']])
                            @else
                                @php $round = ($search['legs'] ?? 1) === 2; @endphp
                                @if($search['service_type'] === 'transfer')
                                    <p class="text-primary/90 font-medium">{{ $round ? 'Round trip' : 'One way' }} &middot; ${{ number_format($search['base_fare'], 2) }} each way (~{{ $search['transfer']['road_miles'] }} road miles)</p>
                                @else
                                    <p class="text-primary/90 font-medium">{{ $round ? 'Round trip' : 'One way' }} &middot; ${{ number_format($search['base_fare'], 2) }} flat each way ({{ $search['dropoff'] === \App\Models\PricingRate::ANY_RESORT ? 'resort within 120 miles' : $search['dropoff'] }})</p>
                                @endif
                                @include('partials.pickup-surcharge-note', ['surcharge' => $search['pickup_surcharge'] ?? null])
                                <p>{{ $round ? 'Both legs included in the total' : 'Add a return at the same rate' }}</p>
                            @endif
                        </div>
                    </div>

                    @if($vehicle['eligible'])
                        @php $shownCount++; @endphp
                        <a href="{{ url('/checkout') }}?{{ http_build_query(['vehicle' => $vehicle['key']] + $tripParams) }}" class="w-full bg-primary text-on-primary font-label-lg text-label-lg py-4 px-6 rounded-md hover:bg-primary-fixed transition-all duration-300 text-center shadow-[0_4px_14px_rgba(197,160,89,0.3)]">
                            Select &amp; Continue
                        </a>
                    @else
                        <button disabled class="w-full bg-surface-container border border-outline/10 text-on-surface-variant/30 font-label-lg text-label-lg py-3 px-6 rounded-md cursor-not-allowed text-center">
                            {{ $vehicle['ineligible_reason'] }}
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
        
        @if($shownCount === 0)
            <div class="bg-surface p-12 rounded-xl border border-outline/20 text-center space-y-4">
                <span class="material-symbols-outlined text-primary text-6xl">warning</span>
                <h2 class="font-headline-lg text-headline-lg text-white">No Vehicles Match Your Requirements</h2>
                <p class="font-body-lg text-body-lg text-on-surface-variant max-w-lg mx-auto">No vehicle in our fleet can accommodate {{ $search['passengers'] }} passenger(s) with {{ $search['luggage'] }} bag(s). Please reduce your counts or contact us to arrange custom transportation.</p>
                <a href="{{ url('/') }}" class="inline-block bg-primary text-on-primary px-8 py-3 rounded text-label-lg font-label-lg">Modify Booking Details</a>
            </div>
        @endif
    </div>
</div>
@endsection
