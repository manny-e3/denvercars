<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Resort trips can be one way or round trip (return from the resort to the original pickup).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ride_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_bookings', 'trip_type')) {
                $table->string('trip_type', 20)->nullable()->after('service_type');
            }
            if (!Schema::hasColumn('ride_bookings', 'return_date')) {
                $table->date('return_date')->nullable()->after('time');
            }
            if (!Schema::hasColumn('ride_bookings', 'return_time')) {
                $table->string('return_time', 10)->nullable()->after('return_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ride_bookings', function (Blueprint $table) {
            $table->dropColumn(['trip_type', 'return_date', 'return_time']);
        });
    }
};
