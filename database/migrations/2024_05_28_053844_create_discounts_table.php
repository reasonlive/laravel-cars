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
        Schema::create('discounts', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable(false);
            $table->string('slug')->nullable(false);
            $table->string('image')->nullable()->default(null);
            $table->string('country')->nullable()->default(null);
            $table->integer('order')->nullable()->default(null);

            $table->text('description')->nullable();
            $table->string('short_description')->nullable();
            $table->boolean('use_constructor')->nullable(false)->default(false);
            $table->string('constructor_page_link')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('discounts');
    }
};
