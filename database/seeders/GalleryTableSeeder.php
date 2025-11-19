<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GalleryTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gallery')->insert([
            [
                'title' => 'Свадебный торт "Нежность"',
                'description' => 'Трехъярусный свадебный торт с цветочным декором',
                'image_path' => 'cake.jpg',
                'image_thumbnail' => 'cake.jpg',
                'category' => 'cakes',
                'tags' => json_encode(['wedding', 'flowers', 'elegant']),
                'product_id' => 1,
                'custom_product_id' => null,
                'is_featured' => true,
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Детский торт "Единорог"',
                'description' => 'Яркий торт для детского дня рождения',
                'image_path' => 'cupcakes.jpg',
                'image_thumbnail' => 'cupcakes.jpg',
                'category' => 'cakes',
                'tags' => json_encode(['kids', 'birthday', 'colorful']),
                'product_id' => 2,
                'custom_product_id' => null,
                'is_featured' => true,
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Корпоративный торт',
                'description' => 'Торт для корпоративного мероприятия',
                'image_path' => 'choco-cake.jpg',
                'image_thumbnail' => 'choco-cake.jpg',
                'category' => 'cakes',
                'tags' => json_encode(['corporate', 'elegant', 'minimalist']),
                'product_id' => 3,
                'custom_product_id' => null,
                'is_featured' => false,
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Десертная композиция',
                'description' => 'Набор десертов для особого случая',
                'image_path' => 'cheesecake.jpg',
                'image_thumbnail' => 'cheesecake.jpg',
                'category' => 'desserts',
                'tags' => json_encode(['desserts', 'assorted', 'elegant']),
                'product_id' => 7,
                'custom_product_id' => null,
                'is_featured' => true,
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
