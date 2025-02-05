<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function howitworks(){
        return view('inner-pages.how-it-works');
    }

    public function needAgentToSellProperty(){
        return view('inner-pages.agent-to-sell-property');
    }

    public function needAgentToBuyProperty(){
        return view('inner-pages.agent-to-buy-property');
    }

    public function aboutUs(){
        return view('inner-pages.about-us');
    }

    public function realestateagent(){
        return view('inner-pages.realestateagent');
    }
}
