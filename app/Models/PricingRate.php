<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PricingRate extends Model
{
    protected $fillable = ['key', 'label', 'value', 'category'];

    /**
     * Allowed Colorado Mountain & Resort booking destinations with default rates and metadata.
     */
    public static function resortDestinations(): array
    {
        return [
            'Aspen' => [
                'key'         => 'city_rate_aspen',
                'rate'        => 1500.00,
                'miles'       => 198,
                'drive_time'  => '~3.8 hrs from DEN',
                'tagline'     => 'Aspen, Snowmass & Maroon Bells (Long Run)',
            ],
            'Vail' => [
                'key'         => 'city_rate_vail',
                'rate'        => 500.00,
                'miles'       => 97,
                'drive_time'  => '~2.0 hrs from DEN',
                'tagline'     => 'Vail Village, Lionshead & Back Bowls',
            ],
            'Breckenridge' => [
                'key'         => 'city_rate_breckenridge',
                'rate'        => 500.00,
                'miles'       => 80,
                'drive_time'  => '~1.8 hrs from DEN',
                'tagline'     => 'Historic Mining Town & Tenmile Range',
            ],
            'Winter Park' => [
                'key'         => 'city_rate_winter_park',
                'rate'        => 500.00,
                'miles'       => 67,
                'drive_time'  => '~1.5 hrs from DEN',
                'tagline'     => 'Fraser Valley & Mary Jane Slopes',
            ],
            'Beaver Creek' => [
                'key'         => 'city_rate_beaver_creek',
                'rate'        => 500.00,
                'miles'       => 110,
                'drive_time'  => '~2.2 hrs from DEN',
                'tagline'     => 'Private Alpine Village & Luxury Slopes',
            ],
            'Avon' => [
                'key'         => 'city_rate_avon',
                'rate'        => 600.00,
                'miles'       => 107,
                'drive_time'  => '~2.2 hrs from DEN',
                'tagline'     => 'Gateway to Beaver Creek & Eagle River',
            ],
            // Rate card: "Denver to any resort within 120 miles — $500 each way".
            // The customer names the resort; the team confirms it is within 120 miles.
            self::ANY_RESORT => [
                'key'         => 'city_rate_within_120_miles',
                'rate'        => 500.00,
                'miles'       => 120,
                'drive_time'  => 'Up to 120 mi from DEN',
                'tagline'     => 'Keystone, Copper Mountain, Loveland, Arapahoe Basin & more',
                'other'       => true,
            ],
        ];
    }

    /** Destination name for the "any resort within 120 miles" flat rate. */
    public const ANY_RESORT = 'Any Resort Within 120 Miles';

    /** "~97 mi" for named resorts, "Up to 120 mi" for the any-resort rate. */
    public static function distanceLabel(array $meta): string
    {
        return !empty($meta['other']) ? 'Up to ' . $meta['miles'] . ' mi' : '~' . $meta['miles'] . ' mi';
    }

    /**
     * Return resort destinations enriched with live database rates when available.
     */
    public static function getResortDestinationsWithRates(): array
    {
        $destinations = static::resortDestinations();
        try {
            $dbRates = static::where('category', 'destinations')->pluck('value', 'key');
            foreach ($destinations as $city => &$meta) {
                if (isset($dbRates[$meta['key']])) {
                    $meta['rate'] = (float) $dbRates[$meta['key']];
                }
            }
        } catch (\Throwable $e) {
            // Fall back to default rates if DB is unavailable
        }

        return $destinations;
    }

    /**
     * Current one-way flat rate for an allowed resort city.
     */
    public static function rateFor(string $city): float
    {
        return (float) static::getResortDestinationsWithRates()[$city]['rate'];
    }

    /**
     * Allowed destination city names.
     */
    public static function allowedDestinationNames(): array
    {
        return array_keys(static::resortDestinations());
    }

    /* ======================================================================
     |  Aspen private chauffeur (Winter 2026-27 rate card)
     |  Defaults below; live values come from Admin → Settings → Pricing
     |  (category "aspen_chauffeur").
     * ====================================================================== */

    /** Default Aspen chauffeur rates, keyed by pricing_rates.key. */
    public static function aspenRateDefaults(): array
    {
        return [
            'aspen_suv_hourly'            => ['label' => 'Luxury SUV (Escalade / Suburban) — Hourly Rate ($)', 'value' => 150],
            'aspen_minimum_hours'         => ['label' => 'Hourly Minimum Booking (Hours)',                    'value' => 3],
            'aspen_suv_full_day_8'        => ['label' => 'Luxury SUV — Full Day, 8 Hours ($)',                'value' => 1200],
            'aspen_ski_day_6'             => ['label' => 'Ski Day Package — 6 Hours ($)',                     'value' => 870],
            'aspen_full_day_10'           => ['label' => 'Full Day Package — 10 Hours ($)',                   'value' => 1500],
            'aspen_ski_week_7'            => ['label' => 'Ski Week Package — 7 Days ($)',                     'value' => 7500],
            'aspen_late_night_multiplier' => ['label' => 'Late-Night Multiplier After 11 PM (x)',             'value' => 1.5],
            'aspen_sedan_hourly'          => ['label' => 'Executive Sedan — Hourly Rate ($, rate card only)', 'value' => 120],
            'aspen_sedan_full_day_8'      => ['label' => 'Executive Sedan — Full Day, 8 Hours ($, rate card only)', 'value' => 950],
            'aspen_sclass_hourly'         => ['label' => 'Mercedes S-Class — Hourly Rate ($, rate card only)', 'value' => 230],
            'aspen_sprinter_hourly'       => ['label' => 'Sprinter Van — Hourly Rate ($, rate card only)',    'value' => 240],
        ];
    }

    /** Aspen chauffeur rates with live database values applied: ['aspen_suv_hourly' => 150.0, ...]. */
    public static function aspenRates(): array
    {
        $rates = array_map(fn ($r) => (float) $r['value'], static::aspenRateDefaults());
        try {
            $db = static::where('category', 'aspen_chauffeur')->pluck('value', 'key');
            foreach ($rates as $key => $value) {
                if (isset($db[$key])) {
                    $rates[$key] = (float) $db[$key];
                }
            }
        } catch (\Throwable $e) {
            // Fall back to the rate-card defaults if the DB is unavailable
        }
        return $rates;
    }

    /**
     * Bookable Aspen chauffeur options (Luxury SUV). 'hours' is null for the hourly option
     * (customer picks), 'days' is set for multi-day packages.
     */
    public static function aspenPackages(): array
    {
        $r = static::aspenRates();
        return [
            'hourly'     => ['label' => 'Hourly Chauffeur',     'short' => 'Hourly',              'hours' => null, 'days' => null, 'price' => null,                      'hint' => '$' . number_format($r['aspen_suv_hourly']) . '/hr · ' . (int) $r['aspen_minimum_hours'] . '-hour minimum'],
            'ski_day'    => ['label' => 'Ski Day — 6 Hours',     'short' => 'Ski Day (6 hrs)',     'hours' => 6,    'days' => null, 'price' => $r['aspen_ski_day_6'],      'hint' => 'Slopes, lunch and après-ski'],
            'full_day_8' => ['label' => 'Full Day — 8 Hours',    'short' => 'Full Day (8 hrs)',    'hours' => 8,    'days' => null, 'price' => $r['aspen_suv_full_day_8'], 'hint' => 'Eight hours with your chauffeur'],
            'full_day'   => ['label' => 'Full Day — 10 Hours',   'short' => 'Full Day (10 hrs)',   'hours' => 10,   'days' => null, 'price' => $r['aspen_full_day_10'],    'hint' => 'Skiing, shopping, dinner and nightlife'],
            'ski_week'   => ['label' => 'Ski Week — 7 Days',     'short' => 'Ski Week (7 days)',   'hours' => null, 'days' => 7,    'price' => $r['aspen_ski_week_7'],     'hint' => 'Same chauffeur and car all week'],
        ];
    }

    /** Longest hourly booking offered online (longer days → packages). */
    public const ASPEN_MAX_HOURS = 12;

    /** Late-night window: hours starting at or after 23:00 and before 05:00. */
    public const LATE_NIGHT_START = 23;
    public const LATE_NIGHT_END   = 5;

    /**
     * Price an Aspen chauffeur booking. Single source of truth for search, checkout and store.
     *
     * @param  string   $package  key of aspenPackages()
     * @param  int|null $hours    chosen hours (hourly option only)
     * @param  string   $time     start time "HH:MM"
     * @return array{package:string,label:string,hours:?int,days:?int,base:float,late_hours:int,late_rate:float,late_surcharge:float,total:float,summary:string}
     */
    public static function aspenQuote(string $package, ?int $hours, string $time): array
    {
        $packages = static::aspenPackages();
        if (!isset($packages[$package])) {
            throw new \InvalidArgumentException("Unknown Aspen package [$package].");
        }
        $p      = $packages[$package];
        $rates  = static::aspenRates();
        $hourly = $rates['aspen_suv_hourly'];

        if ($package === 'hourly') {
            $min   = (int) $rates['aspen_minimum_hours'];
            $hours = max($min, min((int) $hours, static::ASPEN_MAX_HOURS));
            $base  = $hours * $hourly;
            $label = "Hourly Chauffeur — {$hours} hrs";
        } else {
            $hours = $p['hours'];
            $base  = (float) $p['price'];
            $label = $p['label'];
        }

        // Late night: each booked hour that starts in 23:00–05:00 is billed at the multiplier.
        // Multi-day packages are quoted flat (their daily schedule isn't known up front).
        $lateHours = $hours ? static::lateNightHours($time, $hours) : 0;
        $lateRate  = round($hourly * ($rates['aspen_late_night_multiplier'] - 1), 2);
        $lateFee   = round($lateHours * $lateRate, 2);
        $total     = round($base + $lateFee, 2);

        $summary = $label . ' — $' . number_format($base, 2);
        if ($lateFee > 0) {
            $summary .= " + late-night {$lateHours} hr × \$" . number_format($lateRate, 2);
        }

        return [
            'package'        => $package,
            'label'          => $label,
            'hours'          => $hours,
            'days'           => $p['days'],
            'base'           => $base,
            'late_hours'     => $lateHours,
            'late_rate'      => $lateRate,
            'late_surcharge' => $lateFee,
            'total'          => $total,
            'summary'        => $summary,
        ];
    }

    /** Number of booked hours (starting at $time, lasting $hours) that start in the late-night window. */
    public static function lateNightHours(string $time, int $hours): int
    {
        if (!preg_match('/^(\d{1,2}):(\d{2})/', $time, $m)) {
            return 0;
        }
        $start = ((int) $m[1]) * 60 + (int) $m[2];
        $late  = 0;
        for ($i = 0; $i < $hours; $i++) {
            $hourOfDay = intdiv(($start + $i * 60) % 1440, 60);
            if ($hourOfDay >= static::LATE_NIGHT_START || $hourOfDay < static::LATE_NIGHT_END) {
                $late++;
            }
        }
        return $late;
    }

    /* ======================================================================
     |  Pickup distance surcharge (resort trips)
     |  Flat resort rates assume a Denver-area pickup. Pickups farther than the
     |  free radius from downtown Denver pay a per-mile charge for the extra
     |  straight-line miles. Live values: Admin → Settings → Pricing
     |  (category "pickup_distance").
     * ====================================================================== */

    public const DENVER_LAT = 39.7392;
    public const DENVER_LON = -104.9903;

    /** Colorado bounding box: minLon, minLat, maxLon, maxLat. */
    public const COLORADO_BBOX = [-109.06, 36.99, -102.04, 41.01];

    /** Default pickup-distance rates, keyed by pricing_rates.key. */
    public static function pickupRateDefaults(): array
    {
        return [
            'pickup_free_radius_miles'  => ['label' => 'Pickup Surcharge — Free Radius From Downtown Denver (Miles)', 'value' => 25],
            'pickup_surcharge_per_mile' => ['label' => 'Pickup Surcharge — Per Extra Mile Beyond Free Radius ($)',    'value' => 4],
        ];
    }

    /** Pickup-distance rates with live database values applied. */
    public static function pickupRates(): array
    {
        $rates = array_map(fn ($r) => (float) $r['value'], static::pickupRateDefaults());
        try {
            $db = static::where('category', 'pickup_distance')->pluck('value', 'key');
            foreach ($rates as $key => $value) {
                if (isset($db[$key])) {
                    $rates[$key] = (float) $db[$key];
                }
            }
        } catch (\Throwable $e) {
            // Fall back to the defaults if the DB is unavailable
        }

        return $rates;
    }

    /** Straight-line distance in miles between two points (haversine). */
    public static function milesBetween(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return 3958.8 * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    public static function inColorado(?float $lat, ?float $lon): bool
    {
        [$minLon, $minLat, $maxLon, $maxLat] = static::COLORADO_BBOX;

        return $lat !== null && $lon !== null
            && $lat >= $minLat && $lat <= $maxLat && $lon >= $minLon && $lon <= $maxLon;
    }

    /**
     * Pickup-distance charge for a located pickup (['lat' => .., 'lon' => ..] or null).
     * Returns located, miles (from downtown Denver), free_radius, extra_miles, per_mile, amount.
     */
    public static function pickupSurcharge(?array $point): array
    {
        $rates = static::pickupRates();
        $result = [
            'located'     => false,
            'miles'       => null,
            'free_radius' => $rates['pickup_free_radius_miles'],
            'extra_miles' => 0,
            'per_mile'    => $rates['pickup_surcharge_per_mile'],
            'amount'      => 0.0,
        ];

        if (!$point || !static::inColorado($point['lat'] ?? null, $point['lon'] ?? null)) {
            return $result;
        }

        $miles = static::milesBetween(static::DENVER_LAT, static::DENVER_LON, (float) $point['lat'], (float) $point['lon']);
        $extra = (int) round(max(0, $miles - $rates['pickup_free_radius_miles']));

        $result['located']     = true;
        $result['miles']       = round($miles, 1);
        $result['extra_miles'] = $extra;
        $result['amount']      = round($extra * $rates['pickup_surcharge_per_mile'], 2);

        return $result;
    }

    /* ======================================================================
     |  Point-to-point rides ("Book a Ride"): any pickup to any drop-off address
     |  in Colorado, priced by estimated road miles. Live values: Admin →
     |  Settings → Pricing (category "transfer").
     * ====================================================================== */

    /** Road miles ≈ straight-line miles × this factor (mountain roads wind). */
    public const ROAD_FACTOR = 1.3;

    public static function transferRateDefaults(): array
    {
        return [
            'transfer_base_fare'    => ['label' => 'Point-to-Point Ride — Base Fare ($)',          'value' => 100],
            'transfer_per_mile'     => ['label' => 'Point-to-Point Ride — Per Road Mile ($)',      'value' => 4],
            'transfer_minimum_fare' => ['label' => 'Point-to-Point Ride — Minimum Fare ($)',       'value' => 150],
        ];
    }

    public static function transferRates(): array
    {
        $rates = array_map(fn ($r) => (float) $r['value'], static::transferRateDefaults());
        try {
            $db = static::where('category', 'transfer')->pluck('value', 'key');
            foreach ($rates as $key => $value) {
                if (isset($db[$key])) {
                    $rates[$key] = (float) $db[$key];
                }
            }
        } catch (\Throwable $e) {
        }

        return $rates;
    }

    /**
     * One-way fare for a point-to-point ride, from the straight-line miles between pickup and drop-off.
     * Returns straight_miles, road_miles, base, per_mile, minimum, fare.
     */
    public static function transferQuote(float $straightMiles): array
    {
        $r = static::transferRates();
        $roadMiles = (int) max(1, round($straightMiles * static::ROAD_FACTOR));
        $fare = max($r['transfer_minimum_fare'], $r['transfer_base_fare'] + $roadMiles * $r['transfer_per_mile']);

        return [
            'straight_miles' => round($straightMiles, 1),
            'road_miles'     => $roadMiles,
            'base'           => $r['transfer_base_fare'],
            'per_mile'       => $r['transfer_per_mile'],
            'minimum'        => $r['transfer_minimum_fare'],
            'fare'           => round($fare),
        ];
    }
}
