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
        Schema::table('media', function (Blueprint $table) {
            $previous = 6;
            foreach (range(7, 9) as $key) {
                $table->tinyInteger("img$key")->after("img$previous")->nullable();
                $previous++;
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('media', function (Blueprint $table) {
            foreach (range(7, 9) as $key) {
                $table->dropColumn(["img$key"]);
            }
        });
    }
};
