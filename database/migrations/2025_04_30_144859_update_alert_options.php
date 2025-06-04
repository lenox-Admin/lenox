<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('save_search')->delete();

        // Modify the ENUM column
        DB::statement("ALTER TABLE save_search MODIFY COLUMN alert ENUM('rightAway', 'daily', 'no')");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE save_search MODIFY COLUMN alert ENUM('rightAway', 'daily')");
    }
};
