<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('custom_product_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('item_type')->default('product');
            $table->integer('quantity')->default(1);
            $table->string('size')->nullable();
            $table->string('biscuit')->nullable();
            $table->string('cream')->nullable();
            $table->string('filling')->nullable();
            $table->string('decor')->nullable();
            $table->text('customization_data')->nullable();
            $table->text('ingredients_info')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'product_id', 'custom_product_id'], 'cart_items_user_product_custom_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
    }
};
