<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;

class VehicleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vehicles = [
            [
                'key' => 'yukon',
                'name' => 'GMC Yukon',
                'class' => 'Luxury SUV',
                'description' => 'Denali, in the snow. The Aspen standard: room for skis, boots and luggage in all winter conditions.',
                'passengers' => 6,
                'luggage' => 6,
                'hourly_rate' => 150,
                'airport_rate' => 500,
                'status' => 'Active',
                'image' => asset('images/fleet/gmc-yukon.jpg'),
            ],
            [
                'key' => 'escalade',
                'name' => 'Cadillac Escalade',
                'class' => 'Luxury SUV',
                'description' => 'The luxury flagship. Room for skis, boots and luggage in all winter conditions.',
                'passengers' => 6,
                'luggage' => 6,
                'hourly_rate' => 150,
                'airport_rate' => 500,
                'status' => 'Active',
                'image' => asset('images/fleet/cadillac-escalade.jpg'),
            ],
            [
                'key' => 'suburban',
                'name' => 'Chevrolet Suburban',
                'class' => 'Luxury SUV',
                'description' => 'Long body, most room. Spacious winter-ready SUV for skis, boots and resort luggage.',
                'passengers' => 7,
                'luggage' => 7,
                'hourly_rate' => 150,
                'airport_rate' => 500,
                'status' => 'Active',
                'image' => asset('images/fleet/chevrolet-suburban.jpg'),
            ],
            [
                'key' => 'wagoneer',
                'name' => 'Jeep Wagoneer',
                'class' => 'Luxury SUV',
                'description' => 'Full-size comfort with all-season 4WD capability for Colorado mountain passes.',
                'passengers' => 7,
                'luggage' => 6,
                'hourly_rate' => 150,
                'airport_rate' => 500,
                'status' => 'Active',
                'image' => asset('images/fleet/jeep-wagoneer.jpg'),
            ],
        ];

        $keys = array_column($vehicles, 'key');
        // Fleet is the four SUVs from the website template only; remove anything else.
        // Past ride_bookings keep vehicle_name; their vehicle_id is set to null by the FK.
        Vehicle::whereNotIn('key', $keys)->delete();

        foreach ($vehicles as $vehicle) {
            Vehicle::updateOrCreate(['key' => $vehicle['key']], $vehicle);
        }
    }
}
