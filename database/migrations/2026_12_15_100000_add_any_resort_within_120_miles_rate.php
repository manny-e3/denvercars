<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Mountain Transfers rate card: "Denver to any resort within 120 miles — $500 each way".
 * Editable in Admin → Settings → Pricing with the other resort rates. Never overwrites.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('pricing_rates')->insertOrIgnore([
            'key'        => 'city_rate_within_120_miles',
            'label'      => 'Any Resort Within 120 Miles Destination Rate ($)',
            'value'      => 500,
            'category'   => 'destinations',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('pricing_rates')->where('key', 'city_rate_within_120_miles')->delete();
    }
};
