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
        ];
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
}
