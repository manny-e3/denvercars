<?php

use App\Models\PricingRate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Pickup-distance surcharge for resort trips: free radius around downtown Denver,
 * then a per-mile charge. Editable in Admin → Settings → Pricing. Never overwrites.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (PricingRate::pickupRateDefaults() as $key => $rate) {
            DB::table('pricing_rates')->insertOrIgnore([
                'key'        => $key,
                'label'      => $rate['label'],
                'value'      => $rate['value'],
                'category'   => 'pickup_distance',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pricing_rates')->whereIn('key', array_keys(PricingRate::pickupRateDefaults()))->delete();
    }
};
