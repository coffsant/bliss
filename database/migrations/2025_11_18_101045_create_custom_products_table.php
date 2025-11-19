<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('size');
            $table->string('biscuit_type');
            $table->string('cream_type');
            $table->string('filling_type');
            $table->string('decor_type');
            $table->text('special_instructions')->nullable();
            $table->date('desired_date');
            $table->time('desired_time');
            $table->string('occasion')->nullable();
            $table->decimal('base_price', 10, 2);
            $table->decimal('customization_price', 10, 2)->default(0);
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['draft', 'submitted', 'approved', 'in_progress', 'ready', 'completed', 'cancelled'])->default('draft');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_products');
    }
};
