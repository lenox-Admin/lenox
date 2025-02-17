<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Contact_query;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;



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
            'question'  => 'required',
            'message'  => 'required',
            'captcha' => 'required|captcha'
        ];
        $messages = [
            'captcha.captcha' => 'The CAPTCHA code is incorrect. Please try again.',
        ];
        $this->validate($request, $rules, $messages);
        Contact_query::create(array_only($request->input(), ['name', 'email', 'question', 'message']));
        try{
            Mail::send('emails.reply_by_email', ['data' => $request->all()], function ($m) {
                $m->from(get_option('email_address'), get_option('site_name'));
                $m->to('karan.jadav@growexx.com')->subject('Testing');
            });
        }catch (\Exception $e)  {
            Log::error($e);
        }
        return response()->json(['message' => trans('app.your_message_has_been_sent')]);
    }

    public function reloadCaptcha()
    {
        // the generated type will be stored in the captchaImage
        $captchaImage = captcha_img('flat');

        // Return JSON response with the generated captcha image
        return response()->json(['captcha' => $captchaImage]);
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

    public function alarms(){
        $data = trans('inner-pages.home-improvements.alarm-companies');
        
        return view('inner-pages.home-improvements-inner', $data);
    }
}
