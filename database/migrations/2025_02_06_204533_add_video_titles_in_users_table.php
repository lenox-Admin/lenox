<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVideoTitlesInUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('video2_title', 100)->nullable()->after('video2');
            $table->string('video3_title', 100)->nullable()->after('video3');
            $table->string('video4_title', 100)->nullable()->after('video4');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['video2_title', 'video3_title', 'video4_title']);
        });
    }
}
