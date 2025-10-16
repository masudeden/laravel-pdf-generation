<div class="apply-card">

    <p class="text-danger text-center" id="othersError"></p>

    <p class="otp-verification-title">@lang('english.OTP_VERIFICATION')</p>
    <p class="provide-otp-label">@lang('english.PLEASE_ENTER_THE_OTP_SENT_TO'):</p>

    @if (!empty($mobileNumber))
        <div class="your-mobile-no">{{ '+88XXXXXXXXX' . substr($mobileNumber, -2) }}</div>
    @endif

    <div class="form-group">
        <input type="text" name="otp" class="form-control" id="otp" placeholder=" * * * * * * "
            value="{{ old('otp') }}">
        <p class="text-danger text-center" id="otpError">{{ $errors->first('otp') }}</p>
        <input type="hidden" name="otp_mobile_number" class="otp_mobile_number" value="{{ $mobileNumber }}">
    </div>
    <div class="form-row">
        <div class="col-md-12 otp-div margin-bottom-10">
            {{-- <button type="button" class="btn btn-circle grey-salsa btn-outline cancel-btn text-center"
                onclick="history.back()">
                @lang('english.CANCEL') <i class="fas fa-ban"></i>
            </button> --}}
            <button type="button" class="btn btn-circle green otp-verify-and-update-mobile-no otp-verify-and-next-process">@lang('english.VERIFY_AND_PROCEED')
                &nbsp;<i class="fa fa-play"></i></button>
        </div>
    </div>

    <div class="resend-btn-div">
        <span class="resend-title">@lang('english.NOT_RECEIVED_YOUR_OTP')?</span>
        <a class="resend-btn"> @lang('english.RESEND_OTP')</a>
        <span class="resend-timer-count display-none" id="resend-timer-count"></span>
    </div>


</div>

