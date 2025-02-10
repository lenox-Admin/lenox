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

    public function contactUsPost(Request $request){
        $rules = [
            'name'  => 'required',
            'email'  => 'required|email',
            'phone'  => 'required',
            'message'  => 'required',
            'captcha' => 'required|captcha'
        ];
        $this->validate($request, $rules);
        dd($request);
        Contact_query::create(array_only($request->input(), ['name', 'email', 'phone', 'message']));
        // mail("ronmellojr@gmail.com","Contact Query", $request->message);
        return redirect()->back()->with('success', trans('app.your_message_has_been_sent'));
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
