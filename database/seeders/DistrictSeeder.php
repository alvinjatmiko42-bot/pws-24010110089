<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            '34.01' => [
                ['code' => '34.01.01', 'name' => 'Temon'],
                ['code' => '34.01.02', 'name' => 'Wates'],
            ],
            '34.02' => [
                ['code' => '34.02.01', 'name' => 'Srandakan'],
                ['code' => '34.02.02', 'name' => 'Sanden'],
            ],
            '34.03' => [
                ['code' => '34.03.01', 'name' => 'Panggang'],
                ['code' => '34.03.02', 'name' => 'Purwosari'],
            ],
            '34.04' => [
                ['code' => '34.04.01', 'name' => 'Moyudan'],
                ['code' => '34.04.02', 'name' => 'Minggir'],
            ],
        ];

        foreach ($data as $cityCode => $districts) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($districts as $district) {
                District::updateOrCreate(
                    ['code' => $district['code']],
                    [
                        'city_id' => $city->id,
                        'name' => $district['name'],
                    ]
                );
            }
        }
    }
}