<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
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
            'commercial',
            'townhouse',
            'all'
        ) NULL");
    }
};
