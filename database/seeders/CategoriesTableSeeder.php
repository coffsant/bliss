<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Торты',
                'slug' => 'cakes',
                'description' => 'Широкий выбор тортов для любого праздника',
                'image' => 'classic.jpg',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Десерты',
                'slug' => 'desserts',
                'description' => 'Нежные десерты для настоящих сладкоежек',
                'image' => 'cheesecake.jpg',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Выпечка',
                'slug' => 'pastries',
                'description' => 'Свежая выпечка к кофе и чаю',
                'image' => 'croissant.jpg',
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Напитки',
                'slug' => 'drinks',
                'description' => 'Кофе, чай и другие напитки',
                'image' => 'latte.jpg',
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
