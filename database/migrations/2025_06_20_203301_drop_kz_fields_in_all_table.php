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
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn('name_kz');
            $table->renameColumn('name_ru', 'name');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_kz');
            $table->renameColumn('name_ru', 'name');
        });

        Schema::table('attributes', function (Blueprint $table) {
            $table->dropColumn('name_kz');
            $table->renameColumn('name_ru', 'name');
        });

        Schema::table('attribute_variants', function (Blueprint $table) {
            $table->dropColumn('name_kz');
            $table->renameColumn('name_ru', 'name');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('name_kz');
            $table->renameColumn('name_ru', 'name');

            $table->dropColumn('description_kz');
            $table->renameColumn('description_ru', 'description');

            $table->dropColumn('sostav_kz');
            $table->renameColumn('sostav_ru', 'sostav');

            $table->dropColumn('dop_info_kz');
            $table->renameColumn('dop_info_ru', 'dop_info');
        });

        Schema::table('pageconstructs', function (Blueprint $table) {
            $table->dropColumn('name_kz');
            $table->renameColumn('name_ru', 'name');

            $table->dropColumn('content_kz');
            $table->renameColumn('content_ru', 'content');

            $table->dropColumn('meta_title_kz');
            $table->renameColumn('meta_title_ru', 'meta_title');

            $table->dropColumn('meta_description_kz');
            $table->renameColumn('meta_description_ru', 'meta_description');

            $table->dropColumn('meta_key_kz');
            $table->renameColumn('meta_key_ru', 'meta_key');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ru');
            $table->string('name_kz')->nullable();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ru');
            $table->string('name_kz')->nullable();
        });

        Schema::table('attributes', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ru');
            $table->string('name_kz')->nullable();
        });

        Schema::table('attribute_variants', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ru');
            $table->string('name_kz')->nullable();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ru');
            $table->string('name_kz')->nullable();

            $table->renameColumn('description', 'description_ru');
            $table->string('description_kz')->nullable();

            $table->renameColumn('sostav', 'sostav_ru');
            $table->string('sostav_kz')->nullable();

            $table->renameColumn('dop_info', 'dop_info_ru');
            $table->string('dop_info_kz')->nullable();
        });

        Schema::table('pageconstructs', function (Blueprint $table) {
            $table->renameColumn('name', 'name_ru');
            $table->string('name_kz')->nullable();

            $table->renameColumn('content', 'content_ru');
            $table->string('content_kz')->nullable();

            $table->renameColumn('meta_title', 'meta_title_ru');
            $table->string('meta_title_kz')->nullable();

            $table->renameColumn('meta_description', 'meta_description_ru');
            $table->string('meta_description_kz')->nullable();

            $table->renameColumn('meta_key', 'meta_key_ru');
            $table->string('meta_key_kz')->nullable();
        });
    }
};
