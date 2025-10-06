<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Артикул - это код товара в битриксе (для индификации)
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('autos', function (Blueprint $table) {
            $table->id();
            $table->string('article')->index();
            $table->string('name');
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('brand_id');
            $table->text('ch')->comment('Характеристики')->nullable();
            $table->string('name_warehouse')->nullable();
            $table->decimal('price_by')->nullable();
            $table->decimal('price_usd')->nullable();
            $table->decimal('price_eu')->nullable();
            $table->decimal('price_sale')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autos');
    }
};
