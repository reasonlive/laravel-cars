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
        Schema::create('auto_histories', function (Blueprint $table) {
            $table->id();
            $table->integer('auto_id')->index();
            $table->timestamp('date_order');
            $table->string('type_order')->comment('Подразделение');
            $table->string('request_order')->nullable();
            $table->text('completed_works')->nullable();
            $table->text('recommended_works')->nullable();
            $table->decimal('cost')->default(0);
            $table->string('file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('auto_histories');
    }
};
