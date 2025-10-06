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
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('name');
            $table->string('phone');
            $table->enum('country', ['Беларусь', 'Россия', 'Казахстан'])->nullable();
            $table->string('region');
            $table->string('city');
            $table->string('postCode');
            $table->string('street');
            $table->string('home');
            $table->string('corpus')->nullable();
            $table->string('flat');
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
