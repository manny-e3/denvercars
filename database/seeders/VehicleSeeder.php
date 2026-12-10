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
            [
                'key' => 'sedan',
                'name' => 'Executive Sedan',
                'class' => 'Executive Sedan',
                'description' => 'Ideal for airport runs, business travel, and couples seeking quiet comfort.',
                'passengers' => 3,
                'luggage' => 3,
                'hourly_rate' => 120,
                'airport_rate' => 500,
                'status' => 'Active',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCsyejjO2p3XWJPueL65eaD1Dz8MPeDiPZFAxinPzwoXjq-34JFjXV7nI8gSZUvH-4H-_3MuTqr7-y6asXq76Mvy1FOa0ytqnVIEIocux9BP9jzRpsLcOPzC0CPsGRnXjIOAY6okz1GW8sz_pZKdQLxSHscgkssInfC7gqEuj_fP8P29qZCIbVmv5p1pF7JuuCTwNQAtblBzHTdTyeBtvrhNzucbDu9L-b2aJPI9T6rkM8-4e_7bhs3IOnbYqMsg2xqWsmVh5NdlJPC',
            ],
            [
                'key' => 'sclass',
                'name' => 'Mercedes-Benz S-Class',
                'class' => 'Mercedes S-Class',
                'description' => 'Special occasions and VIP arrivals with acoustic isolation and executive rear seating.',
                'passengers' => 3,
                'luggage' => 3,
                'hourly_rate' => 230,
                'airport_rate' => 500,
                'status' => 'Active',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCsyejjO2p3XWJPueL65eaD1Dz8MPeDiPZFAxinPzwoXjq-34JFjXV7nI8gSZUvH-4H-_3MuTqr7-y6asXq76Mvy1FOa0ytqnVIEIocux9BP9jzRpsLcOPzC0CPsGRnXjIOAY6okz1GW8sz_pZKdQLxSHscgkssInfC7gqEuj_fP8P29qZCIbVmv5p1pF7JuuCTwNQAtblBzHTdTyeBtvrhNzucbDu9L-b2aJPI9T6rkM8-4e_7bhs3IOnbYqMsg2xqWsmVh5NdlJPC',
            ],
            [
                'key' => 'sprinter',
                'name' => 'Sprinter Van — Groups',
                'class' => 'Sprinter Van',
                'description' => 'Groups, weddings, and event shuttles with exceptional headroom and large ski/luggage capacity.',
                'passengers' => 14,
                'luggage' => 14,
                'hourly_rate' => 240,
                'airport_rate' => 500,
                'status' => 'Active',
                'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAH0Gru2JVDtgOYteoO8yQTTURBBLcatQbfZFs-fSyJjsuit7XekJGIqa86OLaZDUC_CRdr1csFeAjg-7A7CLBat7IqeXIQ9kkyk8NYKL8yJSz_1HQyeBGZriU55fSCdVPwgmsWYMjgGc-PR6aJ03aEDhuk8j9dRZoRbz6EFAGfr7_0pIhWpUkw1SuwJpakjbkZOwj3Tio4rZmMuEVs0Xq7kEbqr_GXe7MnrXfEVf-lSVi5FPcZ3jTljm2RTsTxhEIM-qvmLXHBs64o',
            ],
        ];

        $keys = array_column($vehicles, 'key');
        Vehicle::whereNotIn('key', $keys)->update(['status' => 'Inactive']);

        foreach ($vehicles as $vehicle) {
            Vehicle::updateOrCreate(['key' => $vehicle['key']], $vehicle);
        }
    }
}
