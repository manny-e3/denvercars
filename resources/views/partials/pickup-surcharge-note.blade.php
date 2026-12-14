{{-- Pickup-distance line under a resort-trip price. Expects $surcharge from PricingRate::pickupSurcharge() or null. --}}
@if($surcharge && $surcharge['amount'] > 0)
    <p>+${{ number_format($surcharge['amount'], 2) }} pickup distance ({{ $surcharge['extra_miles'] }} mi beyond {{ rtrim(rtrim(number_format($surcharge['free_radius'], 2), '0'), '.') }} mi of Denver &times; ${{ number_format($surcharge['per_mile'], 2) }})</p>
@elseif($surcharge && !$surcharge['located'])
    <p>Pickups outside the Denver area may add a distance charge &mdash; we&rsquo;ll confirm.</p>
@endif
