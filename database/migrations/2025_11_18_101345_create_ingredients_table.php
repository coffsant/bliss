<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type');
            $table->text('description')->nullable();
            $table->string('unit');
            $table->decimal('price_per_unit', 10, 2);
            $table->integer('calories_per_100g')->nullable();
            $table->decimal('protein', 5, 2)->nullable();
            $table->decimal('fat', 5, 2)->nullable();
            $table->decimal('carbs', 5, 2)->nullable();
            $table->boolean('is_allergen')->default(false);
            $table->json('allergens')->nullable();
            $table->boolean('is_available')->default(true);
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_stock')->default(0);
            $table->string('supplier')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredients');
    }
};
