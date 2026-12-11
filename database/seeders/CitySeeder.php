<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'DIY')->firstOrFail();

        $cities = [
            ['code' => '34.01', 'name' => 'Kabupaten Kulon Progo'],
            ['code' => '34.02', 'name' => 'Kabupaten Bantul'],
            ['code' => '34.03', 'name' => 'Kabupaten Gunungkidul'],
            ['code' => '34.04', 'name' => 'Kabupaten Sleman'],
        ];

        foreach ($cities as $city) {
            City::updateOrCreate(
                ['code' => $city['code']],
                [
                    'province_id' => $province->id,
                    'name' => $city['name'],
                ]
            );
        }
    }
}