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
        Schema::table('ads', function (Blueprint $table) {
            $table->string('pf7', 100)->after('pf6')->nullable();
            $table->string('pf8', 100)->after('pf7')->nullable();
            $table->string('pf9', 100)->after('pf8')->nullable();
            $table->string('pf10', 100)->after('pf9')->nullable();
            $table->string('pf11', 100)->after('pf10')->nullable();
            $table->string('pf12', 100)->after('pf11')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('ads', function (Blueprint $table) {
            $table->dropColumn(['pf7', 'pf8', 'pf9', 'pf10', 'pf11', 'pf12']);
        });
    }
};
