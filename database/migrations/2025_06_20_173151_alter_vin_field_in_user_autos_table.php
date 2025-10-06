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
            $table->string('vin')->nullable(false)->unique()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_autos', function (Blueprint $table) {
            $table->dropUnique(['vin']);
            $table->string('vin')->nullable()->change();
        });
    }
};
