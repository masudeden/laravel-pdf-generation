<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-11">
            <h4 class="modal-title">@lang('english.MEMBER')&nbsp;@lang('english.PERMANENT') @lang('english.DELETE')
                @lang('english.PROCESS')
            </h4>
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">

        <input type="hidden" name="member_id" id="memberId" value="{{ $data->id }}">
        <input type="hidden" name="type_id" id="typeId" value="{{ $typeId }}">
        <div class="row user-details-container">
            <div class="col-md-6 modal-label-title">
                <p><span>@lang('english.MEMBER') @lang('english.NAME')</span>:
                    {{ isset($data->memberNidInfo) ? $data->memberNidInfo->name : 'N/A' }}</p>
                <p><span>@lang('english.MEMBER') @lang('english.NID_NO')</span>:
                    {{ isset($data->memberNidInfo) ? $data->memberNidInfo->nid_no : 'N/A' }}</p>
            </div>

        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="otp-mobile-setup-div ">
                    <div class="step-1-otp-send">
                        <form class="padding-10" method="POST" action="#" id="stepOneForm">
                            @csrf
                            <div class="form-group">
                                <label for="mobile_no text-bold" class="otp_mobile_no_label">
                                    @lang('english.YOUR') @lang('english.MOBILE_NO') @lang('english.FOR')
                                    @lang('english.OTP')<span class="text-danger">
                                        *</span></label>
                                <div class="input-group">
                                    <button type="button" class="btn btn-light input-group-text before-mobile-num">
                                        +88
                                    </button>
                                    <input type="text" name="mobile_no_temp" disabled
                                        class="form-control integer-only" id="otpMobileNo"
                                        value="{{ Auth::user()->otp_mobile_number }}">
                                    <input type="hidden" name="mobile_no" value="{{ Auth::user()->otp_mobile_number }}"
                                        class="form-control integer-only" placeholder="" />
                                </div>
                                <span class="text-danger" id="mobileNoError">{{ $errors->first('mobile_no') }}</span>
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
            url: "{{ URL::to('member/delete-otp-send') }}",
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
            url: "{{ URL::to('member/delete-otp-resend') }}",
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
                $('.otp-verify-and-next-process').prop("disabled",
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
                $('.otp-verify-and-next-process').prop("disabled",
                    false);
                App.unblockUI();
            }
        });


    });

    $(document).on("click", ".otp-verify-and-next-process", function() {

        var otp = $('#otp').val();
        var memberId = $('#memberId').val();
        var typeId = $('#typeId').val();


        $.ajax({
            url: "{{ URL::to('member/delete-permanently') }}",
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                    'content')
            },
            data: {
                otp: otp,
                member_id: memberId,
                type_id: typeId,
            },
            beforeSend: function() {
                $('.otp-verify-and-next-process').prop("disabled",
                    true);
                App.blockUI({
                    boxed: true
                });
            },
            success: function(res) {

                $('.otp-verify-and-next-process').removeClass(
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
                $('.otp-verify-and-next-process').prop("disabled",
                    false);
                App.unblockUI();
            }
        });
    });
</script>
