<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use Redirect;
use Validator;
use App\Models\OtpLimit;

class OtpLimitController extends Controller {

    public function index(Request $request) {

        $otpLimitArr = OtpLimit::first();

        return view('otpLimit.index', compact('otpLimitArr'));
    }



    public function update(Request $request) {
        $rules = [
            'otp_limit' => 'required',
            'time_limit' => 'required',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect('/otpLimit')
                ->withErrors($validator);
        }
        $totalRow = OtpLimit::all()->count();
        if(empty($totalRow)){
           $target = new OtpLimit;
        }else{
            $target = OtpLimit::find(1);
        }
        $target->otp_limit =  $request->otp_limit;
        $target->time_limit =  $request->time_limit;

        if ($target->save()) {
            Session::flash('success', __('english.OTP_LIMIT_CONFIG_HAS_BEEN_UPDATED_SUCCESSFULLY'));
            return Redirect::to('otpLimit');
        } else {
            Session::flash('error',  __('english.OTP_LIMIT_CONFIG_COULD_NOT_BE_UPDATED'));
            return Redirect::to('otpLimit');
        }

    }

}
