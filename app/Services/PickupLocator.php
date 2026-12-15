<?php

namespace App\Services;

use App\Models\PricingRate;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Finds the map position of a pickup address, for the pickup-distance surcharge.
 *
 * 1. The place the customer picked in the address autocomplete (browser coordinates)
 *    is used when present, because it is exactly what they chose.
 * 2. The server also geocodes the address text (Photon, limited to Colorado). If that
 *    puts the pickup clearly farther from Denver than the browser coordinates do, the
 *    server position wins, so editing the hidden coordinates can't lower the price.
 * 3. With no browser coordinates, the server position is used on its own.
 */
class PickupLocator
{
    /** Server position must be this many miles farther from Denver to override the browser's. */
    private const OVERRIDE_MARGIN_MILES = 10;

    /**
     * Both positions for an address: what the browser picked (client) and the server's own lookup (server).
     * @return array{client: ?array, server: ?array}
     */
    public static function candidates(string $address, $clientLat = null, $clientLon = null): array
    {
        $lat = is_numeric($clientLat) ? (float) $clientLat : null;
        $lon = is_numeric($clientLon) ? (float) $clientLon : null;

        return [
            'client' => PricingRate::inColorado($lat, $lon) ? ['lat' => $lat, 'lon' => $lon] : null,
            'server' => static::geocodeCached(trim($address)),
        ];
    }

    /** @return array{lat: float, lon: float, source: string}|null */
    public static function locate(string $pickup, $clientLat = null, $clientLon = null): ?array
    {
        ['client' => $client, 'server' => $server] = static::candidates($pickup, $clientLat, $clientLon);

        if ($client && $server
            && static::milesFromDenver($server) > static::milesFromDenver($client) + self::OVERRIDE_MARGIN_MILES) {
            return $server + ['source' => 'server-check'];
        }
        if ($client) {
            return $client + ['source' => 'autocomplete'];
        }
        if ($server) {
            return $server + ['source' => 'server'];
        }

        return null;
    }

    private static function milesFromDenver(array $p): float
    {
        return PricingRate::milesBetween(PricingRate::DENVER_LAT, PricingRate::DENVER_LON, $p['lat'], $p['lon']);
    }

    private static function geocodeCached(string $pickup): ?array
    {
        if ($pickup === '') {
            return null;
        }

        $key = 'pickup_geo:' . md5(mb_strtolower($pickup));
        try {
            if ($hit = Cache::get($key)) {
                return $hit;
            }
        } catch (\Throwable $e) {
            // Cache unavailable: just look it up
        }

        $point = static::geocode($pickup);
        if ($point) {
            try {
                Cache::put($key, $point, now()->addDays(30));
            } catch (\Throwable $e) {
            }
        }

        return $point;
    }

    private static function geocode(string $pickup): ?array
    {
        try {
            // No location bias: a bias toward Denver turns "Pueblo" into Pueblo Street, Denver
            $response = Http::timeout(5)->acceptJson()->get('https://photon.komoot.io/api/', [
                'q'     => $pickup,
                'limit' => 1,
                'lang'  => 'en',
                'bbox'  => implode(',', PricingRate::COLORADO_BBOX),
            ]);

            $coords = $response->successful() ? $response->json('features.0.geometry.coordinates') : null;
            if (is_array($coords) && count($coords) === 2) {
                [$lon, $lat] = array_map('floatval', $coords);
                if (PricingRate::inColorado($lat, $lon)) {
                    return ['lat' => $lat, 'lon' => $lon];
                }
            }
        } catch (\Throwable $e) {
            Log::warning('Pickup geocoding failed: ' . $e->getMessage());
        }

        return null;
    }
}
