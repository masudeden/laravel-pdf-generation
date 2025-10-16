<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-7 text-right">
            <h4 class="modal-title">@lang('english.USER')&nbsp;@lang('english.OTP') @lang('english.SETUP')
            </h4>
        </div>
        <div class="col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">

        <div class="row user-details-container">
            <div class="col-md-5 modal-label-title">
                <p><span>@lang('english.FULL_NAME')</span>:
                    {{ !empty($data->full_name) ? $data->full_name : 'N/A' }}</p>
                <p><span>@lang('english.USERNAME')</span>:
                    {{ !empty($data->username) ? $data->username : 'N/A' }}</p>
            </div>

            <div class="col-md-5 modal-label-title">
                <p><span>@lang('english.USER_GROUP')</span>:
                    {{ !empty($data->userGroup->name) ? $data->userGroup->name : 'N/A' }}</p>
            </div>
        </div>
        <input type="hidden" name="user_id" id="userId" value="{{ $data->id }}">
        <div class="row">
            <div class="col-md-5">
                <div class="otp-mobile-setup-div ">
                    <div class="step-1-otp-send">
                        <form class="padding-10" method="POST" action="#" id="stepOneForm">
                            @csrf
                            <div class="form-group">
                                <label for="mobile_no text-bold" class="otp_mobile_no_label">
                                    @lang('english.MOBILE_NO') @lang('english.FOR') @lang('english.OTP')<span class="text-danger">
                                        *</span></label>
                                <div class="input-group">
                                    <button type="button" class="btn btn-light input-group-text before-mobile-num">
                                        +88
                                    </button>
                                    <input type="text" name="mobile_no" value="{{ old('mobile_no') }}"
                                        class="form-control integer-only" id="otpMobileNo"
                                        placeholder="Enter valid mobile number" />
                                </div>
                                <span class="text-danger" id="mobileNoError">{{ $errors->first('mobile_no') }}</span>
                            </div>
                            <div class="form-group">
                                <div class="clearfix margin-top-10">
                                    <span class="label label-danger">@lang('english.NOTE')</span>
                                    @lang('english.OTP_MOBILE_NO_NOTE')
                                </div>
                            </div>

                            <div class="form-action text-center">
                                <button type="button" id="submitBtn"
                                    class="btn btn-circle green otp-send">@lang('english.SEND_OTP')
                                    <i class="fa fa-play"></i></button>
                            </div>

                        </form>
                    </div>
                    <div class="step-2-verification" id="otpVerification">

                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="otp-mobile-update-log padding-10">
                    <p class="text-center title-log"><strong>OTP Mobile No Update Log</strong></p>

                    @if (!empty($otpSetupLog) && $otpSetupLog->count() > 0)
                        <div class="table-responsive log-table">
                            <table class="table table-bordered table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Mobile Number</th>
                                        <th>Updated By</th>
                                        <th>Update Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($otpSetupLog as $index => $data)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $data->mobile_no }}</td>
                                            <td>{{ $data->admin->full_name ?? '' }}</td>
                                            <td>{{ \Carbon\Carbon::parse($data->update_time)->format('d M Y, h:i A') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">No OTP update logs found.</p>
                    @endif

                </div>
            </div>

        </div>
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10" title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}" alt="featured Image" />
    </span>

</div>

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };
    });


    $(document).on("click", ".otp-send", function() {

        // Gather form data
        var formData = new FormData($('#stepOneForm')[0]);

        $.ajax({
            url: "{{ URL::to('users/otp-send') }}",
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
                $('.otp-send').prop("disabled", true);
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('.step-1-otp-send').addClass('display-none');

                toastr.success(res.data, res.message, options);

                $('#otpVerification').html(res.html);
                App.unblockUI();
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
                App.unblockUI();
            }
        });


    });

    $(document).on("click", ".resend-btn", function() {

        var mobile_no = $("#mobileNo").val();
        var minutes = 01;
        var seconds = 30;

        $.ajax({
            url: "{{ URL::to('users/otp-resend') }}",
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
                $('.resend-btn').prop("disabled", true);
                $('.otp-verify-and-update-mobile-no').prop("disabled",
                    true);

                $('.resend-title').addClass('display-none');
                $('.resend-btn').addClass('display-none');
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {
                $('#otpVerification').html(res.html);

                $('.resend-title').addClass('display-none');
                $('.resend-btn').addClass('display-none');
                $('.resend-timer-count').removeClass(
                    'display-none');
                App.unblockUI();
                toastr.success(res.data, res.message, options);

                var myTimer = setInterval(() => {
                    if (seconds == 0) {
                        minutes--;
                        seconds = 60;
                    }
                    $('.resend-timer-count').text(
                        'Resend OTP after ' +
                        minutes +
                        ':' + seconds + ' minutes');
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
                $('.otp-verify-and-update-mobile-no').prop("disabled",
                    false);
                App.unblockUI();
            }
        });


    });

    $(document).on("click", ".otp-verify-and-update-mobile-no", function() {

        var otp = $('#otp').val();
        var otpMobileNumber = $('.otp_mobile_number').val();
        var userId = $('#userId').val();

        $.ajax({
            url: "{{ URL::to('users/otp-verify-and-setup-mobile') }}",
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                    'content')
            },
            data: {
                otp: otp,
                otp_mobile_number: otpMobileNumber,
                user_id: userId,
            },
            beforeSend: function() {
                $('.otp-verify-and-update-mobile-no').prop("disabled",
                    true);
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {

                $('.otp-verify-and-update-mobile-no').removeClass(
                    'disabled');

                toastr.success(res.data, res.message, options);

                location.reload();
                // $('.step-2-verification').addClass('display-none');
                App.unblockUI();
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

                } else if (jqXhr.status == 401) {
                    // Clear previous errors
                    $('#otpError').text('');

                    // Display errors
                    if (jqXhr.responseJSON.message) {
                        $('#otpError').text(jqXhr.responseJSON.message);
                    }
                } else {
                    toastr.error('Error', 'Something went wrong',
                        options);
                }
                $('.otp-verify-and-update-mobile-no').prop("disabled",
                    false);
                App.unblockUI();
            }
        });
    });
</script>
