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
    
    public function contactUs(){
        return view('inner-pages.contact-us');
    }

    public function realestateagent(){
        return view('inner-pages.realestateagent');
    }

    public function brokers(){
        return view('inner-pages.brokers');
    }

    public function realEstateAttorneys(){
        return view('inner-pages.real-estate-attorneys');
    }

    public function inspectors(){
        return view('inner-pages.home-inspection-companies');
    }

    public function photographers(){
        return view('inner-pages.photographers');
    }

    public function videographers(){
        return view('inner-pages.videographers');
    }

    public function insuranceAgent(){
        return view('inner-pages.insurance-agent');
    }

    public function appraisers(){
        return view('inner-pages.appraisers');
    }
}
