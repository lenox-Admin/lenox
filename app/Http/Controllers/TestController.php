<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TestController extends Controller
{
    public function reels(): View
    {
        return view('test.reels');
    }
}
