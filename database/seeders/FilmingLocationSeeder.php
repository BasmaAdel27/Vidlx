<?php

namespace Database\Seeders;

use App\Models\FilmingLocation\FilmingLocation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FilmingLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FilmingLocation::create([
            'ar' => [
                'name' => 'الشارع',
            ],
            'en' => [
                'name' => 'comedy',
            ],
            'status' => true,
        ]);

        FilmingLocation::create([
            'ar' => [
                'name' => 'الشاطئ',
            ],
            'en' => [
                'name' => 'drama',
            ],
            'status' => true,
        ]);

        FilmingLocation::create([
            'ar' => [
                'name' => 'السياره',
            ],
            'en' => [
                'name' => 'cooking',
            ],
            'status' => true,
        ]);

        FilmingLocation::create([
            'ar' => [
                'name' => 'المكتب',
            ],
            'en' => [
                'name' => 'beauty',
            ],
            'status' => true,
        ]);

        FilmingLocation::create([
            'ar' => [
                'name' => 'زاوية التجميل',
            ],
            'en' => [
                'name' => 'cosmetic corner',
            ],
            'status' => true,
        ]);
    }
}
