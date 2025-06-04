<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use App\Ad;
use Maatwebsite\Excel\Concerns\FromCollection;

class AdsExport implements FromCollection
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection(): Collection
    {
        return Ad::all();
    }
}
