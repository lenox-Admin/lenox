<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Support\Collection;
use App\Exports\AdsExport;
use App\Exports\UsersExport;
use App\Imports\AdsImport;
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;

class MaatwebsiteDemoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function importExport(): View
    {
        return view('admin.importExport');
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function exportAds(): Collection
    {
        return Excel::download(new AdsExport, 'properties.csv');
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function exportUsers(): Collection
    {
        return Excel::download(new UsersExport, 'users.csv');
    }

    /**
     * @return \Illuminate\Support\Collection
     */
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
