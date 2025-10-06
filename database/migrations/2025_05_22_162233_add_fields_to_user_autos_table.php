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
        Schema::table('user_autos', function (Blueprint $table) {
            $table->integer('engine_power')->nullable();
            $table->string('engine_name')->nullable();
            $table->string('oil_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_autos', function (Blueprint $table) {
            $table->dropColumn('engine_power');
            $table->dropColumn('engine_name');
            $table->dropColumn('oil_type');
        });
    }
};
