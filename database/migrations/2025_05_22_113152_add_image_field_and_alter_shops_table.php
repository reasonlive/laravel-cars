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
        Schema::table('shops', function (Blueprint $table) {
            $table->renameColumn('name_ru', 'name');
            $table->renameColumn('city_ru', 'city');
            $table->renameColumn('short_description_ru', 'description');
            $table->renameColumn('address_ru', 'address');
            $table->string('image')->nullable();
            $table->string('email')->nullable();

            $table->dropColumn([
                'name_kz',
                'city_kz',
                'short_description_kz',
                'address_kz',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shops', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ru');
            $table->renameColumn('city', 'city_ru');
            $table->renameColumn('description', 'short_description_ru');
            $table->renameColumn('address', 'address_ru');
            $table->dropColumn('image');
            $table->dropColumn('email');

            $table->string('name_kz')->nullable();
            $table->string('city_kz')->nullable();
            $table->string('short_description_kz')->nullable();
            $table->string('address_kz')->nullable();
        });
    }
};
