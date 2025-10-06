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
        Schema::create('user_autos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('auto_id')->nullable()->index();
            $table->unsignedBigInteger('brand_id')->index();
            $table->unsignedBigInteger('product_id')->index();
            $table->tinyInteger('type_kuzov')->nullable();
            $table->string('color')->nullable();
            $table->string('reg_number')->nullable();
            $table->string('vin')->nullable();
            $table->integer('year')->nullable();
            $table->integer('car_mile')->nullable();
            $table->date('date_view')->nullable();
            $table->date('date_update_oil')->nullable();
            $table->string('privod')->nullable();
            $table->string('engine_type')->nullable();
            $table->string('engine_val')->nullable();
            $table->string('kpp')->nullable();
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_autos');
    }
};
