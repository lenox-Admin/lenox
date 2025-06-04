<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('contact_queries', function (Blueprint $table) {
            $table->string('phone')->nullable()->change();
            $table->string('phone_number')->nullable()->change();
            $table->text('question')->nullable()->after('message');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_queries', function (Blueprint $table) {
            $table->dropColumn('question');
        });
    }
};
