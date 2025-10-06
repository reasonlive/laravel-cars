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
        Schema::dropIfExists('autos');

        Schema::table('user_autos', function (Blueprint $table) {

            if (Schema::hasColumns('user_autos', ['auto_id', 'brand_id', 'product_id', 'engine_val'])) {
                $table->dropColumn('auto_id');
                $table->dropColumn('brand_id');
                $table->dropColumn('product_id');
                $table->dropColumn('engine_val');
            }
            
            /*Schema::dropColumns('user_autos', [
            'brand',
            'model',
            'article',
            'description',
            'media',
            'name_warehouse',
            'price_by',
            'price_usd',
            'price_eu',
            'price_sale'
            ]);*/

            if (!Schema::hasColumns('user_autos', ['brand', 'model', 'article', 'description', 'media', 'name_warehouse', 'price_by', 'price_usd', 'price_eu', 'price_sale', 'engine_vol'])) {
                $table->string('brand')->nullable(false);
                $table->string('model')->nullable(false);
                $table->string('article')->nullable()->index();
                $table->text('description')->nullable();
                $table->json('media')->nullable();
                $table->string('name_warehouse')->nullable();
                $table->decimal('price_by')->nullable();
                $table->decimal('price_usd')->nullable();
                $table->decimal('price_eu')->nullable();
                $table->decimal('price_sale')->nullable();
                $table->decimal('engine_vol', 3, 2)->nullable()->after('engine_type');
            }
        });

        Schema::table('auto_histories', function (Blueprint $table) {
            if (Schema::hasColumns('auto_histories', ['auto_id'])) {
                $table->dropColumn('auto_id');
            }

            if (!Schema::hasColumn('auto_histories', 'user_auto_id')) {
                $table->foreignId('user_auto_id')
                    ->constrained('user_autos', indexName: 'auto_histories_user_auto_id_foreign')
                    ->onUpdate('cascade')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autos');

        Schema::create('autos', function (Blueprint $table) {
            $table->id();
            $table->string('article');
            $table->string('name');
            $table->text('description');
            $table->string('image')->nullable();
            $table->string('brand_id');
            $table->text('ch')->comment('Характеристики')->nullable();
            $table->string('name_warehouse')->nullable();
            $table->decimal('price_by')->nullable();
            $table->decimal('price_usd')->nullable();
            $table->decimal('price_eu')->nullable();
            $table->decimal('price_sale')->nullable();
            $table->timestamps();
        });

        Schema::table('user_autos', function (Blueprint $table) {
            if (Schema::hasColumns('user_autos', ['brand', 'model', 'article', 'description', 'media', 'name_warehouse', 'price_by', 'price_usd', 'price_eu', 'price_sale'])) {
                $table->dropColumn('brand');
                $table->dropColumn('model');
                $table->dropColumn('article');
                $table->dropColumn('description');
                $table->dropColumn('media');
                $table->dropColumn('name_warehouse');
                $table->dropColumn('price_by');
                $table->dropColumn('price_usd');
                $table->dropColumn('price_eu');
                $table->dropColumn('price_sale');
                $table->dropColumn('engine_vol');
            }
        });

        Schema::table('auto_histories', function (Blueprint $table) {
            if (Schema::hasIndex('auto_histories', 'auto_histories_user_auto_id_foreign')) {
                $table->dropForeign('auto_histories_user_auto_id_foreign');
                $table->dropColumn('user_auto_id');
            }

            if (!Schema::hasColumn('auto_histories', 'auto_id')) {
                $table->unsignedBigInteger('auto_id')->index();
            }

        });
    }
};
