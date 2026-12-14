<?php

use App\Models\PricingRate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds the Aspen private chauffeur rate card (Winter 2026-27) to pricing_rates so the
 * prices can be edited in Admin → Settings → Pricing. Existing rows are never overwritten.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        foreach (PricingRate::aspenRateDefaults() as $key => $rate) {
            DB::table('pricing_rates')->insertOrIgnore([
                'key'        => $key,
                'label'      => $rate['label'],
                'value'      => $rate['value'],
                'category'   => 'aspen_chauffeur',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('pricing_rates')->where('category', 'aspen_chauffeur')->delete();
    }
};
