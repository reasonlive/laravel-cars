<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersWorkTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('orders_work', function (Blueprint $table) {
            $table->id(); 
            $table->unsignedBigInteger('type_work'); 
            $table->string('service_name'); 
            $table->timestamps(); 

            // Устанавливаем внешний ключ
            $table->foreign('type_work')->references('id')->on('types_work')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('orders_work');
    }
}