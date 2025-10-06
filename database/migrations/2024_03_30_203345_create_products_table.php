<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name_ru');
            $table->string('name_kz');
            $table->string('slug')->unique(); // Добавляем поле slug и уникальный индекс
            $table->text('description_ru')->nullable();
            $table->text('description_kz')->nullable();
            $table->string('article')->nullable();//+
            $table->string('main_image')->nullable();
            $table->json('gallery')->nullable();
            $table->text('sostav_ru')->nullable();
            $table->text('sostav_kz')->nullable();
            $table->text('dop_info_ru')->nullable();
            $table->text('dop_info_kz')->nullable();
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
