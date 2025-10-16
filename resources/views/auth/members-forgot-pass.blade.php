@include('website.layouts.header')
{{-- start banner --}}
<div class="text-center bg-image banner">
    <div class="mask" style="height: 17vh;">
        <div class="d-flex justify-content-center align-items-center h-100">
            <div class="text-white">
                <h1 class="mb-3 text-white">@lang('bangla.RESET_YOUR_PASSWORD')</h1>

                <div class="breadcrumbs">
                    <a class="text-primary" href="{{ URL::to('/') . '/' }}"><i class="fa fa-home"></i>
                        @lang('bangla.HOME')</a> >>
                    <a class="text-primary" href="{{ URL::to('/sign-in') . '/' }}">
                        @lang('bangla.SIGN_IN')</a> >> @lang('bangla.RESET_YOUR_PASSWORD')
                </div>

            </div>
        </div>
    </div>
</div>
{{-- end banner --}}

<div class="main-content become-a-member-body">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/other_page/top_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/other_page/top_right_shape.png') }}" alt="featured Image" />
    </span>

    <div class="container">

        <div class="row justify-content-center member-request-div">
            <div class="step-1-otp-send">
                <div class="apply-card login-content reset-pass-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="left-side-content text-center">
                                <div class="logo-sign-up-page">
                                    {!! Helper::load_svg('img/svg/logo.svg') !!}
                                </div>
                                <p>@lang('bangla.ANSAR_AND_VDP_MGT')</p>
                                <p>@lang('bangla.INFO_SYSTEM')</p>
                            </div>
                        </div>

                        <div class="col-md-6 login-from">
                            <img class="right-side-one" src="public/img/dashboard/Right-Side_01.png">
                            <div class="login-right-side">
                                <form class="sign-form " method="POST" action="#" id="stepOneForm">
                                    @csrf
                                    <div class="form-group">
                                        <label for="mobile_no">@lang('bangla.MOBILE_NO')<span class="text-danger">
                                                *</span></label>
                                        <div class="input-group">
                                            <button type="button"
                                                class="btn btn-light input-group-text before-mobile-num">
                                                +88
                                            </button>
                                            <input type="text" name="mobile_no" value="{{ old('mobile_no') }}"
                                                class="form-control integer-only" id="mobileNo"
                                                placeholder="@lang('bangla.ENTER_YOUR_VALID_MOBILE_NO')" />
                                        </div>
                                        <span class="text-danger"
                                            id="mobileNoError">{{ $errors->first('mobile_no') }}</span>
                                    </div>
                                    <div class="form-group">
                                        <div class="clearfix margin-top-10">
                                            <span class="label label-danger">@lang('bangla.NOTE')</span>
                                            @lang('bangla.RESET_YOUR_PASSWORD_NOTE')
                                        </div>
                                    </div>

                            </div>
                            <div class="form-action">
                                <button type="button" id="submitBtn"
                                    class="btn bg-success button-animated otp-send">@lang('bangla.SEND_OTP') <i
                                        class="fa fa-play"></i></button>
                            </div>
                            </form>
                            {{-- wave loader --}}
                            @include('website.frontend.template.members.loaderWave')
                            <img class="right-side-two" src="public/img/dashboard/Right-Side_02.png">
                        </div>
                    </div>
                </div>
            </div>

            <div class="step-2-verification" id="otpVerification">

            </div>

            <div class="step-3-nid-info" id="nidInfo">

            </div>
        </div>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/other_page/bottom_left_shape.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/other_page/bottom_right_shape.png') }}" alt="featured Image" />
    </span>
</div>


@section('page-script')
    <script>
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };

        $(document).ready(function() {

            $(document).on("click", ".otp-send", function() {

                // Gather form data
                var formData = new FormData($('#stepOneForm')[0]);

                $.ajax({
                    url: "{{ URL::to('member-otp-send-fp') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('.loading-wave').removeClass('display-none');
                        $('.otp-send').prop("disabled", true);
                    },
                    success: function(res) {
                        $('.loading-wave').addClass('display-none');
                        $('.step-1-otp-send').addClass('display-none');

                        toastr.success(res.data, res.message, options);

                        $('#otpVerification').html(res.html);
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value +
                                    '</li>';
                            });

                            // Clear previous errors
                            $('#mobileNoError').text('');

                            // Display errors
                            if (errors.mobile_no) {
                                $('#mobileNoError').text(errors.mobile_no[0]);
                            }

                            // toastr.error(errorsHtml, jqXhr.responseJSON
                            //     .heading,
                            //     options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }

                        $('.otp-send').prop("disabled", false);
                        $('.loading-wave').addClass('display-none');
                    }
                });


            });

            $(document).on("click", ".resend-btn", function() {

                var mobile_no = $("#mobileNo").val();
                var minutes = 01;
                var seconds = 30;

                $.ajax({
                    url: "{{ URL::to('otp-resend') }}",
                    type: 'POST',
                    dataType: 'json',

                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        mobile_no: mobile_no,
                    },
                    beforeSend: function() {
                        $('.loading-wave').removeClass('display-none');
                        $('.resend-btn').prop("disabled", true);
                        $('.otp-verify-and-get-nid-info').prop("disabled",
                            true);

                        $('.resend-title').addClass('display-none');
                        $('.resend-btn').addClass('display-none');
                    },
                    success: function(res) {
                        $('.loading-wave').addClass('display-none');
                        $('#otpVerification').html(res.html);

                        $('.resend-title').addClass('display-none');
                        $('.resend-btn').addClass('display-none');
                        $('.resend-timer-count').removeClass(
                            'display-none');

                        toastr.success(res.data, res.message, options);

                        var myTimer = setInterval(() => {
                            if (seconds == 0) {
                                minutes--;
                                seconds = 60;
                            }
                            $('.resend-timer-count').text(
                                'আবার ওটিপি পাঠাতে পারবেন ' +
                                minutes +
                                ':' + seconds + ' মিনিট পরে');
                            seconds--;
                            if (minutes == 0 && seconds == 0) {
                                $('.resend-timer-count').addClass(
                                    'display-none');
                                $('.resend-title').removeClass(
                                    'display-none');
                                $('.resend-btn').removeClass(
                                    'display-none');
                                clearInterval(myTimer);
                            }
                        }, 1000);

                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        $('.resend-title').removeClass(
                            'display-none');
                        $('.resend-btn').removeClass(
                            'display-none');
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('.resend-btn').prop("disabled", false);
                        $('.otp-verify-and-get-nid-info').prop("disabled",
                            false);
                        $('.loading-wave').addClass('display-none');
                    }
                });


            });

            $(document).on("click", ".otp-verify-and-get-nid-info", function() {

                var otp = $('#otp').val();

                $.ajax({
                    url: "{{ URL::to('member-otp-verification-and-reset-pass') }}",
                    type: 'POST',
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        otp: otp,
                    },
                    beforeSend: function() {
                        $('.loading-wave').removeClass('display-none');
                        $('.otp-verify-and-get-nid-info').prop("disabled",
                            true);
                    },
                    success: function(res) {

                        $('.loading-wave').addClass('display-none');
                        $('.otp-verify-and-get-nid-info').removeClass(
                            'disabled');

                        toastr.success(res.data, res.message, options);

                        $('.js-source-states').select2();
                        $('.step-2-verification').addClass('display-none');
                        $('#nidInfo').html(res.html);
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value +
                                    '</li>';
                            });

                            // Clear previous errors
                            $('#otpError').text('');

                            // Display errors
                            if (errors.otp) {
                                $('#otpError').text(errors.otp[0]);
                            }


                            // toastr.error(errorsHtml, jqXhr.responseJSON
                            //     .heading,
                            //     options);

                        } else if (jqXhr.status == 401) {
                            // Clear previous errors
                            $('#otpError').text('');

                            // Display errors
                            if (jqXhr.responseJSON.message) {
                                $('#otpError').text(jqXhr.responseJSON.message);
                            }

                            // toastr.error(jqXhr.responseJSON.message, '',
                            //     options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('.otp-verify-and-get-nid-info').prop("disabled",
                            false);
                        $('.loading-wave').addClass('display-none');
                    }
                });


            });

            $(document).on("click", ".change-pass", function() {

                // Gather form data
                var formData = new FormData($('#changePassForm')[0]);

                $.ajax({
                    url: "{{ URL::to('member-reset-password') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('.loading-wave').removeClass('display-none');
                        $('.change-pass').prop("disabled", true);
                    },
                    success: function(res) {
                        toastr.success(res.data, res.message, options);
                        window.location.href = "{{ URL::to('sign-in') }}";
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value +
                                    '</li> ';
                            });

                            // Clear previous errors
                            $('#passwordError').text('');
                            $('#confirmPasswordError').text('');

                            // Display errors
                            if (errors.password) {
                                $('#passwordError').text(errors.password[0]);
                            }
                            if (errors.password_confirmation) {
                                $('#confirmPasswordError').text(errors.password_confirmation[
                                    0]);
                            }

                            // toastr.error(errorsHtml, jqXhr.responseJSON
                            //     .heading,
                            //     options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }

                        $('.change-pass').prop("disabled", false);
                        $('.loading-wave').addClass('display-none');
                    }
                });


            });

        });
    </script>
@endsection


@include('website.layouts.footer')
