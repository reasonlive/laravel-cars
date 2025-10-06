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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->string('name_ru');//название магазина
            $table->string('name_kz');//название магазина
            $table->string('city_ru');
            $table->string('city_kz');
            $table->text('short_description_ru')->nullable();
            $table->text('short_description_kz')->nullable();
            $table->string('address_ru')->nullable();
            $table->string('address_kz')->nullable();
            $table->string('oclock')->nullable();
            $table->string('phone')->nullable();
            $table->enum('country', ['Беларусь', 'Россия', 'Казахстан'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
