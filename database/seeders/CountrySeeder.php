<?php

namespace Database\Seeders;

use App\Models\Country\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = include database_path('init_data/country.php');
        foreach ($countries as $country) {
           $newCountry= Country::create([
                "phone_code" => $country["phone"],

                "emoji"=> $country["emoji"]

            ]);
            $newCountry->translateOrNew('en')->name = $country['name_en'];
            $newCountry->translateOrNew('ar')->name = $country['name_ar'];
            $newCountry->save();
        }
    }
}
