<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            [
                'title' => 'Tarlac City',
                'type' => 'city',
                'latitude' => 15.4853000,
                'longitude' => 120.5863000,
            ],
            [
                'title' => 'Paniqui',
                'type' => 'municipality',
                'latitude' => 15.5699000,
                'longitude' => 120.5125000,
            ],
            [
                'title' => 'Capas',
                'type' => 'municipality',
                'latitude' => 15.3167000,
                'longitude' => 120.3511000,
            ],
            [
                'title' => 'Concepcion',
                'type' => 'municipality',
                'latitude' => 15.6000000,
                'longitude' => 120.6400000,
            ],
            [
                'title' => 'Gerona',
                'type' => 'municipality',
                'latitude' => 15.7520000,
                'longitude' => 120.5880000,
            ],
            [
                'title' => 'Bamban',
                'type' => 'municipality',
                'latitude' => 15.2902000,
                'longitude' => 120.4098000,
            ],
            [
                'title' => 'Victoria',
                'type' => 'municipality',
                'latitude' => 15.5633000,
                'longitude' => 120.5783000,
            ],
            [
                'title' => 'La Paz',
                'type' => 'municipality',
                'latitude' => 15.6540000,
                'longitude' => 120.5180000,
            ],
        ];

        foreach ($locations as $loc) {
            Location::updateOrCreate([
                'title' => $loc['title'],
            ], $loc);
        }
    }
}
