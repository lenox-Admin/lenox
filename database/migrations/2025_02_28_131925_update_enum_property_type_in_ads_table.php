<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateEnumPropertyTypeInAdsTable extends Migration
{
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
            'all'
        ) NULL");
    }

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
            'townhouse'
        ) NULL");
    }
}
