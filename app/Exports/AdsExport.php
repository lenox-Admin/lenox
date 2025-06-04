<?php

namespace App\Exports;

use App\Ad;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class AdsExport implements FromCollection
{
    public function collection(): Collection
    {
        return Ad::all();
    }
}
