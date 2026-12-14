{{-- Aspen chauffeur price breakdown. Expects $quote from PricingRate::aspenQuote(). --}}
<p class="text-primary/90 font-medium">{{ $quote['label'] }}: ${{ number_format($quote['base'], 2) }}</p>
@if($quote['late_surcharge'] > 0)
    <p>+${{ number_format($quote['late_surcharge'], 2) }} late night ({{ $quote['late_hours'] }} hr{{ $quote['late_hours'] > 1 ? 's' : '' }} after 11 PM &times; ${{ number_format($quote['late_rate'], 2) }})</p>
@endif
<p>Luxury SUV &middot; gratuity &amp; tax included</p>
