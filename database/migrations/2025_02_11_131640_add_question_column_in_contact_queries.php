<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuestionColumnInContactQueries extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contact_queries', function (Blueprint $table) {
            $table->string('phone')->nullable()->change();
            $table->string('phone_number')->nullable()->change();
            $table->text('question')->nullable()->after('message');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contact_queries', function (Blueprint $table) {
            $table->dropColumn('question');
        });
    }
}
