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
        Schema::table('discounts', function (Blueprint $table) {
            $table->dropColumn('name_ru');
            $table->dropColumn('name_kz');
            $table->dropColumn('description_ru');
            $table->dropColumn('description_kz');
            $table->string('country')->nullable()->change();
            $table->integer('order')->nullable()->default(0)->change();

            $table->string('name')->after('id')->nullable(false);
            $table->text('description')->after('slug')->nullable();
            $table->string('short_description')->after('description')->nullable();
            $table->boolean('use_constructor')->after('short_description')->nullable(false)->default(false);
            $table->string('constructor_page_link')->after('use_constructor')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->string( 'name_ru')->nullable();
            $table->string( 'name_kz')->nullable();
            $table->string( 'description_ru')->nullable();
            $table->string( 'description_kz')->nullable();

            $table->dropColumn('name');
            $table->dropColumn('description');
            $table->dropColumn('short_description');
            $table->dropColumn('use_constructor');
            $table->dropColumn('constructor_page_link');
        });
    }
};
