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
        Schema::table('ground_partners', function (Blueprint $table) {
            $table->boolean('free_flag')->default(false)->after('status');
            $table->unsignedInteger('no_of_free_days')->default(0)->after('free_flag');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ground_partners', function (Blueprint $table) {
            $table->dropColumn(['free_flag', 'no_of_free_days']);
        });
    }
};
