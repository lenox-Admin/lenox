<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('ratings', function (Blueprint $table) {
            $table->float('rating', 3, 2)->change(); // e.g., 4.75
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('ratings', function (Blueprint $table) {
            $table->integer('rating')->change(); // or the original type
        });
    }
};
