<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo e(trans('english.PROJECT_NAME')); ?></title>

    <meta content="<?php echo e(trans('english.PROJECT_CODE')); ?>" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <!-- BEGIN GLOBAL MANDATORY STYLES -->

    <link href="<?php echo e(asset('public/assets/global/plugins/fontawesome/css/all.min.css')); ?>" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo e(asset('public/assets/global/plugins/simple-line-icons/simple-line-icons.min.css')); ?>"
        rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('public/assets/global/plugins/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo e(asset('public/assets/global/plugins/bootstrap-switch/css/bootstrap-switch.min.css')); ?>"
        rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <!-- BEGIN THEME GLOBAL STYLES -->
    <link href="<?php echo e(asset('public/assets/global/css/components.min.css')); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(asset('public/assets/global/css/plugins.min.css')); ?>" rel="stylesheet" type="text/css" />
    <!-- END THEME GLOBAL STYLES -->
    <!-- BEGIN PAGE LEVEL STYLES -->
    <link href="<?php echo e(asset('public/assets/pages/css/login.min.css')); ?>" rel="stylesheet" type="text/css" />
    <!-- END PAGE LEVEL STYLES -->
    <!-- BEGIN THEME LAYOUT STYLES -->
    <!-- END THEME LAYOUT STYLES -->
    <link rel="shortcut icon" type="image/icon" href="<?php echo e(URL::to('/')); ?>/public/img/favicon.ico" />
    <!-- END HEAD -->
    <script src="<?php echo e(asset('public/assets/global/plugins/bootstrap-toastr/toastr.min.js')); ?>" type="text/javascript">
    </script>
</head>

<body class="login">

    <div class="admin-login content">

        <div class="left-part">
            <div class="left-content">
                <!-- BEGIN LOGO -->
                <div class="logo_login_page">
                    <a href="<?php echo e(URL::to('/ctrlpanel')); ?>">
                        <?php echo Helper::load_svg('img/svg/logo.svg'); ?>

                    </a>
                </div>
                <!-- END LOGO -->
                <p class="project-short-title"><?php echo app('translator')->get('english.PROJECT_SHORT_TITLE'); ?></p>
                <p class="project-middle-title"><?php echo app('translator')->get('english.PROJECT_MIDDLE_TITLE'); ?></p>
                <p class="project-last-title"><?php echo app('translator')->get('english.PROJECT_LAST_TITLE'); ?></p>
            </div>

            <div class="copyright">
                <span>Copyright © <?php echo date('Y'); ?> <b><a class="copyright-owner text-bold"
                            href="<?php echo e(!empty($contactInfo->website) ? $contactInfo->website : '#'); ?>"
                            target="_blank"><?php echo app('translator')->get('english.PROJECT_SHORT_TITLE'); ?></a></b></span>
            </div>
        </div>


        <div class="right-part">

            <div class="right-content">
                <div class="step-1-otp-send">
                    <p class="login-in text-center"><?php echo app('translator')->get('english.LOG_IN'); ?></p>
                    <form class="login-form" method="POST" id="loginForm">
                        <?php echo csrf_field(); ?>
                        <div class="alert alert-danger display-hide">
                            <button class="close" data-close="alert"></button>
                            <span> <?php echo e(trans('english.ENTER_ANY_USERNAME_AND_PASSWORD')); ?></span>
                        </div>
                        <?php $sesMessag = Session::has('error'); ?>
                        <?php if(!empty($sesMessag)): ?>
                            <div class="alert alert-danger alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                                <p><i class="fas fa-bell"></i> <?php echo Session::get('error'); ?></p>
                            </div>
                        <?php endif; ?>
                        <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="alert alert-danger alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                                <p><i class="fas fa-bell"></i><?php echo e($message); ?></p>
                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <div class="form-group input-group">
                            <label
                                class="control-label visible-ie8 visible-ie9"><?php echo e(trans('english.USERNAME')); ?></label>
                            <span class="input-group-addon">
                                <i class="fa fa-user"></i>
                            </span>
                            <input class="form-control form-control-solid placeholder-no-fix" type="text"
                                autocomplete="off" placeholder="Username" name="username" />
                        </div>
                        <div class="form-group input-group">
                            <label
                                class="control-label visible-ie8 visible-ie9"><?php echo e(trans('english.PASSWORD')); ?></label>
                            <span class="input-group-addon">
                                <i class="fa fa-key"></i>
                            </span>
                            <input class="form-control form-control-solid placeholder-no-fix" type="password"
                                autocomplete="off" placeholder="Password" name="password" />
                        </div>

                        <p class="text-danger text-center" id="validationError"></p>

                        <div class="form-actions text-center">
                            <button type="button" id="loginBtn"
                                class="btn green uppercase"><?php echo trans('english.LOGIN'); ?></button>
                            <!--<label class="rememberme check mt-checkbox mt-checkbox-outline">
                            <input type="checkbox" name="remember" value="1" /><?php echo e(trans('english.REMEMBER')); ?>

                            <span></span>
                        </label>
                        <a href="javascript:;" id="forget-password" class="forget-password">Forgot Password?</a>-->
                        </div>

                    </form>
                </div>
                <div id="otpVerification">

                </div>

                <form class="forget-form">
                    <h3 class="font-green">Forget Password ?</h3>
                    <p> Enter your e-mail address below to reset your password. </p>

                    <div class="form-group font-red" id="recover-response">

                    </div>

                    <div class="form-group">
                        <input class="form-control placeholder-no-fix" id="email" type="text"
                            autocomplete="off" placeholder="Email" name="email" />
                    </div>
                    <div class="form-actions">
                        <button type="button" id="back-btn"
                            class="btn green btn-outline"><?php echo e(trans('english.BACK')); ?></button>
                        <button type="button" id="recover-password"
                            class="btn btn-success uppercase pull-right"><?php echo e(trans('english.SUBMIT')); ?></button>
                    </div>
                </form>
            </div>
            <div class="copyright">
                <span>Powered By </span><a class="copyright-owner text-bold" href="http://www.swapnoloke.com/"
                    target="_blank"><b><?php echo app('translator')->get('english.SWAPNOLOKE'); ?></b></a>
                </span>
            </div>

        </div>

    </div>

    <div class="mobile-view content">
        <!-- BEGIN LOGO -->
        <div class="logo_login_page">
            <div class="step-1-otp-send">
                <div class="left-content">
                    <!-- BEGIN LOGO -->
                    <a class="admin-mob-logo" href="<?php echo e(URL::to('/ctrlpanel')); ?>">
                        <?php echo Helper::load_svg('img/svg/admin_logo.svg'); ?>

                    </a>
                    <!-- END LOGO -->
                    <p class="mob-login-title"><?php echo app('translator')->get('english.PROJECT_CODE'); ?> <?php echo app('translator')->get('english.ADMIN'); ?></p>
                </div>
                <form class="login-form" method="POST" id="loginFormM">
                    <?php echo csrf_field(); ?>
                    <div class="alert alert-danger display-hide">
                        <button class="close" data-close="alert"></button>
                        <span> <?php echo e(trans('english.ENTER_ANY_USERNAME_AND_PASSWORD')); ?></span>
                    </div>
                    <?php $sesMessag = Session::has('error'); ?>
                    <?php if(!empty($sesMessag)): ?>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <p><i class="fas fa-bell"></i> <?php echo Session::get('error'); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                            <p><i class="fas fa-bell"></i><?php echo e($message); ?></p>
                        </div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    <div class="form-group input-group">
                        <label class="control-label visible-ie8 visible-ie9"><?php echo e(trans('english.USERNAME')); ?></label>
                        <span class="input-group-addon">
                            <i class="fa fa-user"></i>
                        </span>
                        <input class="form-control form-control-solid placeholder-no-fix" type="text"
                            id="usernameM" autocomplete="off" placeholder="Username" name="username" />
                    </div>
                    <div class="form-group input-group">
                        <label class="control-label visible-ie8 visible-ie9"><?php echo e(trans('english.PASSWORD')); ?></label>
                        <span class="input-group-addon">
                            <i class="fa fa-key"></i>
                        </span>
                        <input class="form-control form-control-solid placeholder-no-fix" type="password"
                            id="passwordM" autocomplete="off" placeholder="Password" name="password" />
                    </div>

                    <p class="text-danger text-center" id="validationErrorM"></p>

                    <div class="form-actions text-center">
                        <button type="button" id="loginBtnM"
                            class="btn green uppercase"><?php echo trans('english.LOGIN'); ?></button>
                        <!--<label class="rememberme check mt-checkbox mt-checkbox-outline">
                    <input type="checkbox" name="remember" value="1" /><?php echo e(trans('english.REMEMBER')); ?>

                    <span></span>
                </label>
                <a href="javascript:;" id="forget-password" class="forget-password">Forgot Password?</a>-->
                    </div>

                </form>
            </div>
            <div id="otpVerificationM">

            </div>

        </div>
        <div class="copyright">
            <span>Copyright © <?php echo date('Y'); ?> <b><a class="copyright-owner text-bold"
                        href="<?php echo e(!empty($contactInfo->website) ? $contactInfo->website : '#'); ?>"
                        target="_blank"><?php echo app('translator')->get('english.PROJECT_SHORT_TITLE'); ?></a></b></span><br>
            <span>Powered By </span><a class="copyright-owner text-bold" href="http://www.swapnoloke.com/"
                target="_blank"><b><?php echo app('translator')->get('english.SWAPNOLOKE'); ?></b></a>
            </span>
        </div>
    </div>


    <!-- BEGIN CORE PLUGINS -->
    <script src="<?php echo e(asset('public/assets/global/plugins/jquery.min.js')); ?>" type="text/javascript"></script>
    <script src="<?php echo e(asset('public/assets/global/plugins/bootstrap/js/bootstrap.min.js')); ?>" type="text/javascript">
    </script>
    <script src="<?php echo e(asset('public/assets/global/plugins/js.cookie.min.js')); ?>" type="text/javascript"></script>
    <script src="<?php echo e(asset('public/assets/global/plugins/jquery-slimscroll/jquery.slimscroll.min.js')); ?>"
        type="text/javascript"></script>
    <script src="<?php echo e(asset('public/assets/global/plugins/jquery.blockui.min.js')); ?>" type="text/javascript"></script>
    <!-- END CORE PLUGINS -->
    <!-- BEGIN PAGE LEVEL PLUGINS -->
    <script src="<?php echo e(asset('public/assets/global/plugins/jquery-validation/js/jquery.validate.min.js')); ?>"
        type="text/javascript"></script>
    <script src="<?php echo e(asset('public/assets/global/plugins/jquery-validation/js/additional-methods.min.js')); ?>"
        type="text/javascript"></script>
    <!-- END PAGE LEVEL PLUGINS -->
    <!-- BEGIN THEME GLOBAL SCRIPTS -->
    <script src="<?php echo e(asset('public/assets/global/scripts/app.min.js')); ?>" type="text/javascript"></script>
    <!-- END THEME GLOBAL SCRIPTS -->
    <!-- BEGIN PAGE LEVEL SCRIPTS -->
    <script src="<?php echo e(asset('public/assets/pages/scripts/login.min.js')); ?>" type="text/javascript"></script>
    <!-- END PAGE LEVEL SCRIPTS -->
    <!-- BEGIN THEME LAYOUT SCRIPTS -->
    <!-- END THEME LAYOUT SCRIPTS -->

    <script src="<?php echo e(asset('public/assets/global/plugins/bootstrap-toastr/toastr.min.js')); ?>" type="text/javascript">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');

            form.addEventListener('keydown', function(event) {
                // Check if the key pressed is Enter (keyCode 13)
                if (event.key === 'Enter') {
                    event.preventDefault(); // Stop the form from submitting
                }
            });

            const form2 = document.getElementById('loginFormM');

            form2.addEventListener('keydown', function(event) {
                // Check if the key pressed is Enter (keyCode 13)
                if (event.key === 'Enter') {
                    event.preventDefault(); // Stop the form from submitting
                }
            });

        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {

            //for check mobile app
            var device = <?php echo json_encode($device); ?>;

            if (device == 'Web browser') {
                $(document).on("click", "#loginBtn", function() {

                    // Gather form data
                    var formData = new FormData($('#loginForm')[0]);

                    $.ajax({
                        url: "<?php echo e(route('login')); ?>",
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
                            $('#loginBtn').prop("disabled", true);

                        },
                        success: function(res) {
                            $('.step-1-otp-send').addClass('display-none');

                            // toastr.success(res.data, res.message, options);

                            $('#otpVerification').html(res.html);
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            // Clear previous errors
                            $('#validationError').text('');
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value +
                                        '</li>';
                                });

                            } else if (jqXhr.status == 401) {

                                // Display errors
                                $('#validationError').text(jqXhr.responseJSON
                                    .message);

                            } else {
                                // Display errors
                                $('#validationError').text(
                                    'Something went wrong');

                            }

                            $('#loginBtn').prop("disabled", false);
                        }
                    });


                });

                $(document).on("click", ".resend-btn", function() {

                    var mobile_no = $("#mobileNo").val();
                    var minutes = 01;
                    var seconds = 30;

                    $.ajax({
                        url: "<?php echo e(URL::to('login/otp-resend')); ?>",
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
                            $('.otp-verify-and-login').prop("disabled",
                                true);

                            $('.resend-title').addClass('display-none');
                            $('.resend-btn').addClass('display-none');

                        },
                        success: function(res) {
                            $('#otpVerification').html(res.html);

                            $('.resend-title').addClass('display-none');
                            $('.resend-btn').addClass('display-none');
                            $('.resend-timer-count').removeClass(
                                'display-none');
                            // toastr.success(res.data, res.message, options);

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
                            // Clear previous errors
                            $('#otpError').text('');

                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value +
                                        '</li>';
                                });

                            } else if (jqXhr.status == 401) {
                                $('#otpError').text(jqXhr.responseJSON.message);

                            } else {
                                $('#otpError').text('Something went wrong');
                            }
                            $('.resend-btn').prop("disabled", false);
                            $('.otp-verify-and-login').prop("disabled",
                                false);
                        }
                    });


                });

                $(document).on("click", ".otp-verify-and-login", function() {

                    var otp = $('#otp').val();
                    var otpMobileNumber = $('.otp_mobile_number').val();
                    var userId = $('#userId').val();

                    $.ajax({
                        url: "<?php echo e(URL::to('login/otp-verify-and-login')); ?>",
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
                            $('.otp-verify-and-login').prop("disabled",
                                true);

                        },
                        success: function(res) {

                            $('.otp-verify-and-login').removeClass(
                                'disabled');

                            window.location.href = '<?php echo e(route('dashboard')); ?>';
                            // $('.step-2-verification').addClass('display-none');
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            // Clear previous errors
                            $('#otpError').text('');

                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value +
                                        '</li>';
                                });



                                // Display errors
                                if (errors.otp) {
                                    $('#otpError').text(errors.otp[0]);
                                }


                            } else if (jqXhr.status == 401) {

                                // Display errors
                                if (jqXhr.responseJSON.message) {
                                    $('#otpError').text(jqXhr.responseJSON
                                        .message);
                                }

                                // toastr.error(jqXhr.responseJSON.message, '',
                                //     options);
                            } else {
                                $('#otpError').text('Something went wrong');

                            }
                            $('.otp-verify-and-login').prop("disabled",
                                false);
                        }
                    });


                });
            } else {


                $(document).on("click", "#loginBtnM", function() {

                    // Gather form data
                    var formData = new FormData($('#loginFormM')[0]);
                    formData.append('login_panel_otp_mob', 'yes');

                    $.ajax({
                        url: "<?php echo e(route('login')); ?>",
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
                            $('#loginBtnM').prop("disabled", true);

                        },
                        success: function(res) {
                            $('.step-1-otp-send').addClass('display-none');

                            // toastr.success(res.data, res.message, options);

                            $('#otpVerificationM').html(res.html);
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            // Clear previous errors
                            $('#validationErrorM').text('');
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value +
                                        '</li>';
                                });

                            } else if (jqXhr.status == 401) {

                                // Display errors
                                $('#validationErrorM').text(jqXhr.responseJSON
                                    .message);

                            } else {
                                // Display errors
                                $('#validationErrorM').text(
                                    'Something went wrong');

                            }

                            $('#loginBtnM').prop("disabled", false);
                        }
                    });


                });

                $(document).on("click", "#resendBtnM", function() {

                    var mobile_no = $("#mobileNo").val();
                    var minutes = 01;
                    var seconds = 30;
                    $.ajax({
                        url: "<?php echo e(URL::to('login/otp-resend')); ?>",
                        type: 'POST',
                        dataType: 'json',

                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content')
                        },
                        data: {
                            mobile_no: mobile_no,
                            login_panel_otp_mob: 'yes',
                        },
                        beforeSend: function() {
                            $('.resend-btn').prop("disabled", true);
                            $('.otp-verify-and-login').prop("disabled",
                                true);

                            $('.resend-title').addClass('display-none');
                            $('.resend-btn').addClass('display-none');

                        },
                        success: function(res) {
                            $('#otpVerificationM').html(res.html);

                            $('.resend-title').addClass('display-none');
                            $('.resend-btn').addClass('display-none');
                            $('.resend-timer-count').removeClass(
                                'display-none');
                            // toastr.success(res.data, res.message, options);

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
                            // Clear previous errors
                            $('#otpError').text('');

                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value +
                                        '</li>';
                                });

                            } else if (jqXhr.status == 401) {
                                $('#otpError').text(jqXhr.responseJSON.message);

                            } else {
                                $('#otpError').text('Something went wrong');
                            }
                            $('.resend-btn').prop("disabled", false);
                            $('.otp-verify-and-login').prop("disabled",
                                false);
                        }
                    });


                });

                $(document).on("click", "#otp-verify-and-login-mob", function() {

                    var otp = $('#otpm').val();
                    var otpMobileNumber = $('.otp_mobile_number').val();
                    var userId = $('#userId').val();

                    $.ajax({
                        url: "<?php echo e(URL::to('login/otp-verify-and-login')); ?>",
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
                            $('.otp-verify-and-login').prop("disabled",
                                true);

                        },
                        success: function(res) {

                            $('.otp-verify-and-login').removeClass(
                                'disabled');

                            window.location.href = "<?php echo e(route('dashboard')); ?>";
                            // $('.step-2-verification').addClass('display-none');
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            // Clear previous errors
                            $('#otpErrorm').text('');

                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value +
                                        '</li>';
                                });



                                // Display errors
                                if (errors.otp) {
                                    $('#otpErrorm').text(errors.otp[0]);
                                }


                            } else if (jqXhr.status == 401) {

                                // Display errors
                                if (jqXhr.responseJSON.message) {
                                    $('#otpErrorm').text(jqXhr.responseJSON
                                        .message);
                                }

                                // toastr.error(jqXhr.responseJSON.message, '',
                                //     options);
                            } else {
                                $('#otpErrorm').text('Something went wrong');

                            }
                            $('.otp-verify-and-login').prop("disabled",
                                false);
                        }
                    });


                });
            }

        });
    </script>

</body>

</html>
<?php /**PATH /var/www/html/trgms/resources/views/auth/login.blade.php ENDPATH**/ ?>