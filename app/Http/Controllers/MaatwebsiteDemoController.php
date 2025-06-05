<?php

namespace App\Http\Controllers;

use App\Exports\AdsExport;
use App\Exports\UsersExport;
use App\Imports\AdsImport;
use App\Imports\UsersImport;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class MaatwebsiteDemoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function importExport(): View
    {
        return view('admin.importExport');
    }

    public function exportAds(): Collection
    {
        return Excel::download(new AdsExport, 'properties.csv');
    }

    public function exportUsers(): Collection
    {
        return Excel::download(new UsersExport, 'users.csv');
    }

    public function importAds(): Collection
    {
        Excel::import(new AdsImport, request()->file('file'));

        return back();
    }

    public function importUsers()
    {
        Excel::import(new UsersImport, request()->file('file'));

        return back();
    }
}
