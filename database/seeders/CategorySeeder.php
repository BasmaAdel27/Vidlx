<?php

namespace Database\Seeders;

use App\Models\Category\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'ar' => [
                'name' => 'كوميدي',
            ],
            'en' => [
                'name' => 'comedy',
            ],
            'status' => true,
        ]);

        Category::create([
            'ar' => [
                'name' => 'دراما',
            ],
            'en' => [
                'name' => 'drama',
            ],
            'status' => true,
        ]);

        Category::create([
            'ar' => [
                'name' => 'طبخ',
            ],
            'en' => [
                'name' => 'cooking',
            ],
            'status' => true,
        ]);

        Category::create([
            'ar' => [
                'name' => 'الصحه والجمال',
            ],
            'en' => [
                'name' => 'beauty',
            ],
            'status' => true,
        ]);
    }
}
