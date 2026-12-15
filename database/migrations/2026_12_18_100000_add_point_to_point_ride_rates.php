<?php

use App\Models\PricingRate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Point-to-point ride rates ("Book a Ride" tab): base fare, per road mile, minimum fare.
 * Editable in Admin → Settings → Pricing. Never overwrites.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (PricingRate::transferRateDefaults() as $key => $rate) {
            DB::table('pricing_rates')->insertOrIgnore([
                'key'        => $key,
                'label'      => $rate['label'],
                'value'      => $rate['value'],
                'category'   => 'transfer',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pricing_rates')->whereIn('key', array_keys(PricingRate::transferRateDefaults()))->delete();
    }
};
