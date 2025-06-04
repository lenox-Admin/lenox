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
        Schema::create('shared_property', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('ad_id');
            $table->unsignedInteger('user_id');
            $table->string('to_email', 100);
            $table->tinyInteger('sent_copy')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('shared_property');
    }
};
