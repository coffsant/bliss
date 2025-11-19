<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IngredientsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ingredients')->insert([
            // Бисквиты
            [
                'name' => 'Мука пшеничная высший сорт',
                'type' => 'biscuit',
                'description' => 'Пшеничная мука высшего сорта для бисквитов',
                'unit' => 'кг',
                'price_per_unit' => 80.00,
                'calories_per_100g' => 364,
                'protein' => 10.3,
                'fat' => 1.1,
                'carbs' => 76.1,
                'is_allergen' => true,
                'allergens' => json_encode(['gluten']),
                'is_available' => true,
                'stock_quantity' => 50,
                'min_stock' => 10,
                'supplier' => 'Мелькомбинат',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Какао-порошок',
                'type' => 'biscuit',
                'description' => 'Натуральный какао-порошок для шоколадных бисквитов',
                'unit' => 'кг',
                'price_per_unit' => 600.00,
                'calories_per_100g' => 228,
                'protein' => 19.6,
                'fat' => 13.7,
                'carbs' => 57.9,
                'is_allergen' => false,
                'allergens' => null,
                'is_available' => true,
                'stock_quantity' => 20,
                'min_stock' => 5,
                'supplier' => 'Barry Callebaut',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Кремы
            [
                'name' => 'Сливки 33%',
                'type' => 'cream',
                'description' => 'Натуральные сливки для кремов и муссов',
                'unit' => 'л',
                'price_per_unit' => 450.00,
                'calories_per_100g' => 330,
                'protein' => 2.5,
                'fat' => 33.0,
                'carbs' => 3.3,
                'is_allergen' => true,
                'allergens' => json_encode(['lactose']),
                'is_available' => true,
                'stock_quantity' => 20,
                'min_stock' => 5,
                'supplier' => 'Молочная ферма',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Сыр маскарпоне',
                'type' => 'cream',
                'description' => 'Итальянский сливочный сыр для тирамису и кремов',
                'unit' => 'кг',
                'price_per_unit' => 1200.00,
                'calories_per_100g' => 450,
                'protein' => 7.6,
                'fat' => 47.0,
                'carbs' => 3.2,
                'is_allergen' => true,
                'allergens' => json_encode(['lactose']),
                'is_available' => true,
                'stock_quantity' => 15,
                'min_stock' => 3,
                'supplier' => 'Galbani',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Шоколад
            [
                'name' => 'Темный шоколад 70%',
                'type' => 'chocolate',
                'description' => 'Бельгийский темный шоколад для ганаша и глазури',
                'unit' => 'кг',
                'price_per_unit' => 1200.00,
                'calories_per_100g' => 546,
                'protein' => 7.8,
                'fat' => 35.0,
                'carbs' => 45.0,
                'is_allergen' => false,
                'allergens' => null,
                'is_available' => true,
                'stock_quantity' => 15,
                'min_stock' => 3,
                'supplier' => 'Belcolade',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // Фрукты и ягоды
            [
                'name' => 'Клубника свежая',
                'type' => 'fruit',
                'description' => 'Свежая клубника для начинок и декора',
                'unit' => 'кг',
                'price_per_unit' => 800.00,
                'calories_per_100g' => 32,
                'protein' => 0.7,
                'fat' => 0.3,
                'carbs' => 7.7,
                'is_allergen' => false,
                'allergens' => null,
                'is_available' => true,
                'stock_quantity' => 10,
                'min_stock' => 2,
                'supplier' => 'Местная ферма',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
