<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FillingsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Фруктовые начинки
        DB::table('fillings')->insert([
            [
                'name' => 'Клубника со сливками',
                'category' => 'fruit',
                'description' => 'Нежный бисквит со свежей клубникой и взбитыми сливками. Идеально для летних тортов.',
                'composition' => 'клубника свежая, сливки 33%, сахарная пудра, желатин',
                'ingredients_info' => 'Свежая клубника сорта Альба, натуральные сливки 33% жирности, тростниковый сахар, пищевой желатин',
                'price' => 300.00,
                'image' => 'cake.jpg',
                'features' => json_encode(['Сезонная', 'Нежная', 'Фруктовая']),
                'allergens' => json_encode(['lactose']),
                'calories_per_100g' => 180,
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Манго-маракуйя',
                'category' => 'fruit',
                'description' => 'Тропический мусс с ярким сочетанием спелого манго и кисловатой маракуйи.',
                'composition' => 'пюре манго, пюре маракуйи, белый шоколад, сливки, желатин',
                'ingredients_info' => 'Пюре манго сорта Альфонсо, пюре маракуйи бразильской, бельгийский белый шоколад, сливки 33%, пищевой желатин',
                'price' => 400.00,
                'image' => 'cupcakes.jpg',
                'features' => json_encode(['Экзотическая', 'Яркая', 'Фруктовая']),
                'allergens' => json_encode(['lactose']),
                'calories_per_100g' => 210,
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ягодный микс',
                'category' => 'fruit',
                'description' => 'Смесь сезонных ягод: черника, малина, ежевика и смородина в легком муссе.',
                'composition' => 'смесь ягод, сливки, сахар, лимонный сок, желатин',
                'ingredients_info' => 'Свежие ягоды: черника, малина, ежевика, красная смородина; сливки 33%, тростниковый сахар, лимонный сок',
                'price' => 350.00,
                'image' => 'kit.jpg',
                'features' => json_encode(['Сезонная', 'Ягодная', 'Ароматная']),
                'allergens' => json_encode(['lactose']),
                'calories_per_100g' => 190,
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Шоколадные начинки
        DB::table('fillings')->insert([
            [
                'name' => 'Шоколадная ганаша',
                'category' => 'chocolate',
                'description' => 'Классическая ганаша из темного бельгийского шоколада с идеальной текстурой.',
                'composition' => 'темный шоколад 70%, сливки 33%, масло сливочное, мед',
                'ingredients_info' => 'Бельгийский темный шоколад 70% какао, сливки 33%, сливочное масло 82%, цветочный мед',
                'price' => 200.00,
                'image' => 'choco-cake.jpg',
                'features' => json_encode(['Классика', 'Насыщенная', 'Шоколадная']),
                'allergens' => json_encode(['lactose', 'gluten']),
                'calories_per_100g' => 320,
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Шоколадный мусс',
                'category' => 'chocolate',
                'description' => 'Воздушный шоколадный мусс с какао и взбитыми сливками для нежной текстуры.',
                'composition' => 'молочный шоколад, сливки, яйца, сахар, какао-порошок',
                'ingredients_info' => 'Бельгийский молочный шоколад, сливки 33%, яйца деревенские, тростниковый сахар, какао-порошок',
                'price' => 250.00,
                'image' => 'medovik.jpg',
                'features' => json_encode(['Воздушная', 'Нежная', 'Шоколадная']),
                'allergens' => json_encode(['lactose', 'eggs']),
                'calories_per_100g' => 280,
                'is_active' => true,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Другие начинки из конструктора
        DB::table('fillings')->insert([
            [
                'name' => 'Карамельно-ореховый',
                'category' => 'caramel',
                'description' => 'Карамель с грецким орехом для любителей хрустящей текстуры',
                'composition' => 'карамель, грецкие орехи, сливки, сахар',
                'ingredients_info' => 'Домашняя карамель, грецкие орехи очищенные, сливки 33%, тростниковый сахар',
                'price' => 500.00,
                'image' => 'rv.jpg',
                'features' => json_encode(['Хрустящая', 'Насыщенная', 'Ореховая']),
                'allergens' => json_encode(['lactose', 'nuts']),
                'calories_per_100g' => 350,
                'is_active' => true,
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Без начинки',
                'category' => 'none',
                'description' => 'Только бисквит и крем для любителей классического вкуса',
                'composition' => '-',
                'ingredients_info' => 'Без дополнительной начинки',
                'price' => 0.00,
                'image' => null,
                'features' => json_encode(['Классическая', 'Простая']),
                'allergens' => null,
                'calories_per_100g' => null,
                'is_active' => true,
                'sort_order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
