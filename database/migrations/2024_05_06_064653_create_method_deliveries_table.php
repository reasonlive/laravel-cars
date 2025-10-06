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
        Schema::create('method_deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('name_ru');
            $table->string('name_kz');
            $table->enum('isMoney', ['true', 'false'])->nullable();
            $table->decimal('otPrice', 10, 2)->default(0);
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('isAddressUser', ['true', 'false'])->nullable();
            $table->enum('country', ['Беларусь', 'Россия', 'Казахстан'])->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('method_deliveries');
    }
};
