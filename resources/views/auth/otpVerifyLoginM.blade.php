<div class="apply-card">

    <div class="left-content otp-verify-page-logo-part">
        <!-- BEGIN LOGO -->
        <a class="admin-mob-logo" href="{{ URL::to('/ctrlpanel') }}">
            {!! Helper::load_svg('img/svg/admin_logo.svg') !!}
        </a>
        <!-- END LOGO -->
        <p class="mob-login-title">@lang('english.PROJECT_CODE') @lang('english.ADMIN')</p>
    </div>

    <p class="text-danger text-center" id="othersError"></p>

    <p class="otp-verification-title">@lang('english.OTP_VERIFICATION')</p>
    <p class="provide-otp-label">@lang('english.PLEASE_ENTER_THE_OTP_SENT_TO'):</p>

    @if (!empty($mobileNumber))
        <div class="your-mobile-no">{{ '+88XXXXXXXXX' . substr($mobileNumber, -2) }}</div>
    @endif

    <div class="form-group input-group">
        <label class="control-label visible-ie8 visible-ie9">{{ trans('english.OTP') }}</label>
        <span class="input-group-addon">
            <i class="fa fa-key"></i>
        </span>
        <input type="text" name="otp" class="form-control form-control-solid placeholder-no-fix" id="otpm"
            placeholder="Enter OTP here" value="{{ old('otp') }}">
        <input type="hidden" name="otp_mobile_number" class="otp_mobile_number" value="{{ $mobileNumber }}">
    </div>
    <p class="text-danger text-center" id="otpErrorm">{{ $errors->first('otp') }}</p>


    <div class="form-row form-actions">
        <div class="col-md-12 otp-div margin-bottom-10">

            <button type="button" class="btn green otp-verify-and-login" id="otp-verify-and-login-mob">@lang('english.VERIFY_AND_LOGIN')
                &nbsp;<i class="fa fa-play"></i></button>
        </div>
    </div>

    <div class="resend-btn-div">
        <span class="resend-title">@lang('english.NOT_RECEIVED_YOUR_OTP')?</span>
        <a class="resend-btn" id="resendBtnM"> @lang('english.RESEND_OTP')</a>
        <span class="resend-timer-count display-none" id="resend-timer-count"></span>
    </div>


</div>

