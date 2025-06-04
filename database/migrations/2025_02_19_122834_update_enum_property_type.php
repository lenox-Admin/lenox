<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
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

    public function down(): void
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
            'commercial'
        ) NULL");
    }
};
