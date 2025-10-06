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
        Schema::table('tickets', function (Blueprint $table) {
            $table
                ->foreignId('user_id')
                ->nullable()
                ->constrained('users', indexName: 'tickets_user_id_index')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            if (Schema::hasColumn('tickets', 'comments')) {
                $table->dropColumn('comments');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign('tickets_user_id_index');
            $table->dropColumn('user_id');

            if (!Schema::hasColumn('tickets', 'comments')) {
                $table->json('comments')->nullable();
            }
        });
    }
};
