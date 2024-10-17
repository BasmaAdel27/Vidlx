<?php

namespace Database\Seeders;

use App\Models\City\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities= include database_path('init_data/city.php');
        foreach ($cities as $city) {
            $newCity= City::create([
                  'country_id'=>$city['country_id'],

                ]);
            $newCity->translateOrNew('en')->name = $city['name_en'];
            $newCity->translateOrNew('ar')->name = $city['name_ar'];
            $newCity->save();
            }
    }
}
