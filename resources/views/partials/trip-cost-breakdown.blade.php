{{-- Cost breakdown for checkout + confirmation. Expects $trip: service_type, dropoff, total, quote (Aspen) --}}
<div class="space-y-3 font-body-md">
    @if($trip['service_type'] === 'hourly' && !empty($trip['quote']))
        @php $q = $trip['quote']; @endphp
        <div class="flex justify-between text-on-surface-variant gap-4">
            <span>{{ ($trip['package'] ?? '') === 'hourly' ? 'Chauffeur' : 'Aspen Chauffeur' }} &mdash; {{ $q['label'] }}</span>
            <span class="text-white">${{ number_format($q['base'], 2) }}</span>
        </div>
        @if($q['late_surcharge'] > 0)
            <div class="flex justify-between text-on-surface-variant gap-4">
                <span>Late night after 11 PM &mdash; {{ $q['late_hours'] }} hr{{ $q['late_hours'] > 1 ? 's' : '' }} &times; ${{ number_format($q['late_rate'], 2) }}</span>
                <span class="text-white">${{ number_format($q['late_surcharge'], 2) }}</span>
            </div>
        @endif
        <p class="text-xs text-on-surface-variant">Luxury SUV with your own chauffeur. Gratuity and tax included.</p>
    @else
        @php $legs = $trip['legs'] ?? 1; $ps = $trip['pickup_surcharge'] ?? null; @endphp
        <div class="flex justify-between text-on-surface-variant gap-4">
            @if($trip['service_type'] === 'transfer')
                <span>Point-to-point ride &mdash; ~{{ $trip['transfer']['road_miles'] }} road mi{{ $trip['transfer']['fare'] <= $trip['transfer']['minimum'] ? ' (minimum fare)' : '' }} ({{ $legs === 2 ? 'outbound' : 'one way' }})</span>
            @else
                <span>Flat Resort Rate &mdash; Denver to {{ $trip['dropoff'] === \App\Models\PricingRate::ANY_RESORT ? 'a resort within 120 miles' : $trip['dropoff'] }} ({{ $legs === 2 ? 'outbound' : 'one way' }})</span>
            @endif
            <span class="text-white">${{ number_format($trip['base_fare'] ?? $trip['total'], 2) }}</span>
        </div>
        @if($ps && $ps['amount'] > 0)
            <div class="flex justify-between text-on-surface-variant gap-4">
                <span>Pickup distance &mdash; {{ $ps['extra_miles'] }} mi beyond {{ rtrim(rtrim(number_format($ps['free_radius'], 2), '0'), '.') }} mi of Denver &times; ${{ number_format($ps['per_mile'], 2) }}{{ $legs === 2 ? ' (outbound)' : '' }}</span>
                <span class="text-white">${{ number_format($ps['amount'], 2) }}</span>
            </div>
        @endif
        @if($legs === 2)
            <div class="flex justify-between text-on-surface-variant gap-4">
                <span>Return trip &mdash; {{ $trip['dropoff_address'] ?? $trip['dropoff'] }} back to your pickup{{ $ps && $ps['amount'] > 0 ? ', incl. pickup distance' : '' }}</span>
                <span class="text-white">${{ number_format(($trip['base_fare'] ?? 0) + ($ps['amount'] ?? 0), 2) }}</span>
            </div>
        @endif
        @if($trip['service_type'] === 'transfer')
        <p class="text-xs text-on-surface-variant">Priced by estimated road miles: ${{ number_format($trip['transfer']['base'], 0) }} base + ${{ number_format($trip['transfer']['per_mile'], 2) }}/mile, ${{ number_format($trip['transfer']['minimum'], 0) }} minimum.{{ $legs === 2 ? ' The return is the same price.' : '' }}</p>
        @else
        <p class="text-xs text-on-surface-variant">One flat price per trip from the Denver area{{ $ps && $ps['amount'] > 0 ? ', plus the pickup distance charge' : '' }}. {{ $legs === 2 ? 'Round trip: the return is the same price as the outbound.' : 'Return trips are booked at the same price.' }}</p>
        @endif
    @endif

    <div class="flex justify-between border-t border-outline/20 pt-4 font-headline-md text-headline-md">
        <span class="text-white font-semibold">Total Cost</span>
        <span class="text-primary font-bold">${{ number_format($trip['total'], 2) }}</span>
    </div>
</div>
