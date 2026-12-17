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
        Schema::table('classes', function (Blueprint $table) {
            $table->dropUnique('classes_name_unique');
            $table->dropUnique('classes_slug_unique');

            $table->unique(['board_id', 'name'], 'classes_board_id_name_unique');
            $table->unique(['board_id', 'slug'], 'classes_board_id_slug_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('classes', function (Blueprint $table) {
            $table->dropUnique('classes_board_id_name_unique');
            $table->dropUnique('classes_board_id_slug_unique');

            $table->unique('name', 'classes_name_unique');
            $table->unique('slug', 'classes_slug_unique');
        });
    }
};
