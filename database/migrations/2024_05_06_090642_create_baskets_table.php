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
        Schema::create('baskets', function (Blueprint $table) {
            $table->id();
            
            $table->string('first_name');
            $table->string('name');
            $table->string('email');
            $table->string('phone');

            $table->decimal('fullPrice', 10, 2);
            $table->decimal('discount', 10, 2);
            $table->decimal('deliveryPrice', 10, 2);
            $table->decimal('discountUser', 10, 2);//
            
            
            $table->string('nameDeliveryRu');
            $table->string('nameDeliveryKz');
            $table->json('addressDelivery')->nullable();

            $table->string('is_paid'); //оплачено или нет
            $table->string('is_complete'); //отдано или нет
            $table->string('obrabotka'); //отдано или нет
            $table->enum('country', ['Беларусь', 'Россия', 'Казахстан'])->nullable();

            $table->string('messageDostavka_ru')->nullable();//---
            $table->string('messageDostavka_kz')->nullable();//---
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('baskets');
    }
};
