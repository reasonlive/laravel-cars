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
        Schema::create('basket_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('basket_id')->constrained('baskets')->onDelete('cascade');
            $table->string('product_name_ru');
            $table->string('product_name_kz');
            $table->string('nameBrandRu');
            $table->string('nameBrandKz');
            $table->string('imgUrl')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2);
            $table->integer('quantity');
            $table->boolean('isVariation')->default(false);
            $table->string('nameAttributeRu')->nullable();
            $table->string('nameAttributeKz')->nullable();
            $table->string('nameVariationRu')->nullable();
            $table->string('nameVariationKz')->nullable();
            $table->boolean('no_payment')->default(false);
            $table->decimal('discount_user', 10, 2);
            
            $table->json('shopMagazine');
            $table->string('article');//---
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('basket_items');
    }
};
