<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHealthInEnumInAdsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE ads MODIFY COLUMN type ENUM(
            '',
            'apartment',
            'office',
            'medical',
            'restaurant',
            'retail',
            'storefront',
            'industrial',
            'warehouse',
            'land',
            'other',
            'flex',
            'pmc',
            'condo',
            'loft',
            'multi-family',
            'single-family',
            'commercial',
            'townhouse',
            'all',
            'health'
        ) NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("ALTER TABLE ads MODIFY COLUMN type ENUM(
            '',
            'apartment',
            'office',
            'medical',
            'restaurant',
            'retail',
            'storefront',
            'industrial',
            'warehouse',
            'land',
            'other',
            'flex',
            'pmc',
            'condo',
            'loft',
            'multi-family',
            'single-family',
            'commercial',
            'townhouse',
            'all'
        ) NULL");
    }
}
