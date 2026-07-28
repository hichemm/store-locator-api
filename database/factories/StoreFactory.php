<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StoreFactory extends Factory
{
    public function definition(): array
    {
        $idfCities = [
            [
                'city' => 'Paris',
                'postal_codes' => ['75001','75002','75003','75004','75005','75006','75007','75008','75009','75010','75011','75012','75013','75014','75015','75016','75017','75018','75019','75020'],
                'lat_range' => [48.80, 48.90],
                'lng_range' => [2.25, 2.45],
            ],
            [
                'city' => 'Boulogne-Billancourt',
                'postal_codes' => ['92100'],
                'lat_range' => [48.82, 48.85],
                'lng_range' => [2.22, 2.27],
            ],
            [
                'city' => 'Saint-Denis',
                'postal_codes' => ['93200'],
                'lat_range' => [48.90, 48.96],
                'lng_range' => [2.33, 2.40],
            ],
            [
                'city' => 'Montreuil',
                'postal_codes' => ['93100'],
                'lat_range' => [48.85, 48.90],
                'lng_range' => [2.41, 2.47],
            ],
            [
                'city' => 'Versailles',
                'postal_codes' => ['78000'],
                'lat_range' => [48.79, 48.82],
                'lng_range' => [2.10, 2.15],
            ],
            [
                'city' => 'Argenteuil',
                'postal_codes' => ['95100'],
                'lat_range' => [48.93, 48.98],
                'lng_range' => [2.20, 2.27],
            ],
            [
                'city' => 'Créteil',
                'postal_codes' => ['94000'],
                'lat_range' => [48.76, 48.79],
                'lng_range' => [2.42, 2.47],
            ],
            [
                'city' => 'Evry',
                'postal_codes' => ['91000'],
                'lat_range' => [48.61, 48.65],
                'lng_range' => [2.42, 2.47],
            ],
        ];

        $city = $this->faker->randomElement($idfCities);

        return [
            'name'        => $this->faker->company(),
            'address'     => $this->faker->streetAddress(),
            'city'        => $city['city'],
            'postal_code' => $this->faker->randomElement($city['postal_codes']),
            'latitude'    => $this->faker->latitude($city['lat_range'][0], $city['lat_range'][1]),
            'longitude'   => $this->faker->longitude($city['lng_range'][0], $city['lng_range'][1]),
            'company_id'  => null, // assigné dans le seeder
        ];
    }
}
