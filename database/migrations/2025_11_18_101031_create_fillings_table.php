<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fillings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->text('description');
            $table->text('composition');
            $table->text('ingredients_info')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('image')->nullable();
            $table->json('features')->nullable();
            $table->json('allergens')->nullable();
            $table->integer('calories_per_100g')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fillings');
    }
};
