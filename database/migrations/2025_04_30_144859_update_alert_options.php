<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateAlertOptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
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
    public function down()
    {
        DB::statement("ALTER TABLE save_search MODIFY COLUMN alert ENUM('rightAway', 'daily')");
    }
}
