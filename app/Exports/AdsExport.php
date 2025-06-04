<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use App\Ad;
use Maatwebsite\Excel\Concerns\FromCollection;

class AdsExport implements FromCollection
{
    public function collection(): Collection
    {
        return Ad::all();
    }
}
