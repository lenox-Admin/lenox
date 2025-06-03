<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAddyPropetySoldInUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $previous = 6;
            foreach (range(7, 9) as $key) {
                $table->string("agent_addy$key", 100)->after("agent_addy$previous")->nullable();
                $table->string("agent_sold$key", 100)->after("agent_sold$previous")->nullable();
                $table->string("agent_rep$key", 100)->after("agent_rep$previous")->nullable();
                $previous++;
            }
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
            foreach (range(7, 9) as $key) {
                $table->dropColumn(["agent_addy$key", "agent_sold$key", "agent_rep$key"]);
            }
        });
    }
}
