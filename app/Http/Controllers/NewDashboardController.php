<?php

namespace App\Http\Controllers;

use App\Ad;
use App\Contact_query;
use App\Payment;
use App\Report_ad;
use App\User;
use Illuminate\Http\Request;
use Session;
use App\Http\Requests;
use Illuminate\Support\Facades\Auth;

class NewDashboardController extends Controller
{
    public function index(Request $request) {
        return view('dashboard.index');
    }
}
