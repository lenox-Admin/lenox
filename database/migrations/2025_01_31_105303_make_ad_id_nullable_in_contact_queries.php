<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeAdIdNullableInContactQueries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contact_queries', function (Blueprint $table) {
            $table->integer('user_id')->nullable()->change();
            $table->integer('ad_id')->nullable()->change();
            $table->string('slug', 100)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // No need to rollback
    }
}
