@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-user"></i>{{ trans('english.CREATE_NEW_USER') }}
                        </div>
                        <div class="tools">
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => 'users', 'files' => true, 'class' => 'form-horizontal', 'id' => 'userCreateForm']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.FULL_NAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('full_name', old('full_name'), ['id' => 'fullName', 'class' => 'form-control', 'placeholder' => 'Enter Full Name']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('full_name') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.USERNAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-user"></i>
                                                </span>
                                                {{ Form::text('username', old('username'), ['id' => 'username', 'placeholder' => 'Enter Username', 'class' => 'form-control']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('username') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.PASSWORD') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                {{ Form::password('password', ['id' => 'UserPassword', 'class' => 'form-control', 'placeholder' => 'Password', 'required' => true, 'autocomplete' => 'new-password']) }}
                                                <span class="input-group-btn">
                                                    <button type="button" class="btn btn-default user-show-password"
                                                        onclick="togglePassword('UserPassword', this)">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                </span>
                                                <span class="input-group-addon">
                                                    <i class="fa fa-key"></i>
                                                </span>
                                            </div>
                                            <span
                                                class="help-block">{{ trans('english.COMPLEX_PASSWORD_INSTRUCTION') }}</span>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('password') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.CONFIRM_PASSWORD') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                {{ Form::password('password_confirmation', ['id' => 'UserConfirmPassword', 'class' => 'form-control', 'placeholder' => 'Confirm Password', 'required' => 'true']) }}
                                                <span class="input-group-btn">
                                                    <button type="button" class="btn btn-default user-show-password"
                                                        onclick="togglePassword('UserConfirmPassword', this)">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                </span>
                                                <span class="input-group-addon">
                                                    <i class="fa fa-key"></i>
                                                </span>
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('password_confirmation') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.EMAIL') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-envelope"></i>
                                                </span>
                                                {{ Form::email('email', old('email'), ['id' => 'UserEmail', 'placeholder' => 'Email Address', 'class' => 'form-control']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('email') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.PHONE_NUMBER') }}
                                            :</label>
                                        <div class="col-md-8">
                                            <div class="input-icon">
                                                <i class="fas fa-mobile"></i>
                                                {{ Form::text('phone_no', old('service_no'), ['id' => 'userPhoneNumber', 'class' => 'form-control', 'placeholder' => 'Enter Phone Number']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('phone_no') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <label class="control-label col-md-7"> Photo: </label>
                                                <div class="col-md-5">
                                                    <div class="fileinput fileinput-new"
                                                        data-provides="fileinput">
                                                        <div class="fileinput-new thumbnail"
                                                            style="width: 100px; height: 80px;">
                                                            <img src="{{ URL::to('/') }}/public/img/no-image.png"
                                                                alt="">
                                                        </div>
                                                        <div class="fileinput-preview fileinput-exists thumbnail"
                                                            style="max-width: 100px; max-height: 80px;">
                                                        </div>
                                                        <div>
                                                            <span class="btn default btn-file">
                                                                <span class="fileinput-new"> Select
                                                                    image
                                                                </span>
                                                                <span class="fileinput-exists"> Change
                                                                </span>
                                                                {{ Form::file('photo', ['id' => 'sortpicture']) }}
                                                            </span>
                                                            <span
                                                                class="help-block text-danger">{{ $errors->first('photo') }}</span>
                                                            <a href="javascript:;"
                                                                class="btn red fileinput-exists"
                                                                data-dismiss="fileinput">
                                                                {{ trans('english.REMOVE') }} </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="control-label col-md-5"> Signature:
                                                </label>
                                                <div class="col-md-7">
                                                    <div class="fileinput fileinput-new"
                                                        data-provides="fileinput">
                                                        <div class="fileinput-new thumbnail"
                                                            style="width: 100px; height: 80px;">
                                                            <img src="{{ URL::to('/') }}/public/img/no-image.png"
                                                                alt="">
                                                        </div>
                                                        <div class="fileinput-preview fileinput-exists thumbnail"
                                                            style="max-width: 100px; max-height: 80px;">
                                                        </div>
                                                        <div>
                                                            <span class="btn default btn-file">
                                                                <span class="fileinput-new"> Select
                                                                    image
                                                                </span>
                                                                <span class="fileinput-exists"> Change
                                                                </span>
                                                                {{ Form::file('signature', ['id' => 'sortpicture']) }}
                                                            </span>
                                                            <span
                                                                class="help-block text-danger">{{ $errors->first('signature') }}</span>
                                                            <a href="javascript:;"
                                                                class="btn red fileinput-exists"
                                                                data-dismiss="fileinput">
                                                                {{ trans('english.REMOVE') }} </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                            <div class="col-md-4"></div>
                                            <div class="col-md-8">
                                                <div class="clearfix margin-top-10">
                                                    <span
                                                        class="label label-danger">{{ trans('english.NOTE') }}</span>
                                                    {{ trans('english.IMAGE_DESCRIPTION') }}
                                                </div>
                                            </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.STATUS') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('status', $status, old('status'), ['class' => 'form-control dopdownselect-hidden-search', 'id' => 'userStatus']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.USER_GROUP_TYPE') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('user_group_type_id', $groupTypeList, old('user_group_type_id'), ['class' => 'form-control dopdownselect', 'id' => 'userGroupTypeId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('user_group_type_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.USER_GROUP') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8" id="userGroupRender">
                                            {{ Form::select('user_group_id', $userGroupList, old('user_group_id'), ['class' => 'form-control dopdownselect', 'id' => 'userGroupId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('user_group_id') }}</span>
                                        </div>

                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.RANK') }}
                                            :<span class="required"> </span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('rank_id', $rankList, old('rank_id'), ['class' => 'form-control dopdownselect', 'id' => 'userRankId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('rank_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.APPOINTMENT') }}
                                            :<span class="required"></span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('appointment_id', $appointmentList, old('appointment_id'), ['class' => 'form-control dopdownselect', 'id' => 'userAppointmentId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('appointment_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.DESIGNATION') }}
                                            :<span class="required"></span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('designation_id', $designationList, old('designation_id'), ['class' => 'form-control dopdownselect', 'id' => 'designationId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('designation_id') }}</span>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.GRADE') }}
                                            :<span class="required"> </span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('grade_id', $gradeList, old('grade_id'), ['class' => 'form-control dopdownselect', 'id' => 'gradeId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('grade_id') }}</span>
                                        </div>
                                    </div>

                                    <div id="directorateRender">

                                    </div>
                                    <div id="branchRender">

                                    </div>
                                    <div id="centerRender">

                                    </div>

                                    <div id="unitInfoRender">

                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-5 col-md-6 col-xs-offset-3 col-xs-9">
                                    <button type="button" id="userSubmit"
                                        class="btn btn-circle green"><i class='fa fa-check'></i> Submit</button>
                                    {{-- <button type="submit" class="btn btn-circle green">Submit</button> --}}
                                    <a href="{{ URL::to('users' . Helper::queryPageStr($qpArr)) }}">
                                        <button type="button"
                                            class="btn btn-circle grey-salsa btn-outline">Cancel</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                        <!-- END FORM-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };

        //get directorate, branch, center depend on user group type
        $(document).on('change', '#userGroupTypeId, #userGroupId', function() {

            var userGroupTypeId = $('#userGroupTypeId').val();
            var userGroupId = $('#userGroupId').val();

            $.ajax({
                url: "{{ URL::to('users/getUserGroupDependentData') }}",
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    user_group_type_id: userGroupTypeId,
                    user_group_id: userGroupId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#directorateRender').html(res.directorate);
                    $('#branchRender').html(res.branch);
                    $('#centerRender').html(res.center);
                    $('#unitInfoRender').html(res.unitInfo);
                    $(".js-source-states").select2();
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
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                }
            });
        });

        $(document).on("click", "#userSubmit", function() {

            // Gather form data
            var formData = new FormData($('#userCreateForm')[0]);

            $.ajax({
                url: "{{ URL::to('users') }}",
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
                    $('#userSubmit').prop("disabled", true);
                },
                success: function(res) {
                    toastr.success(res.data, res.message, options);
                    window.location.href = "{{ URL::to('users') }}";
                },
                error: function(jqXhr, ajaxOptions, thrownError) {

                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value +
                                '</li> ';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    $('#userSubmit').prop("disabled", false);
                }
            });


        });

        $(document).on("change", "#divisionId", function() {
            var divisionId = $("#divisionId").val();
            $('#districtId').html('<option value="">@lang('english.SELECT_DISTRICT_OPT')</option>');
            $('#cityCorporationId').html('<option value="">@lang('english.SELECT_CITY_CORPORATION_OPT')</option>');
            $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
            $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
            $('#pourashavaId').html('<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');
            // $('#pourashavaTypeId').html('<option value="">@lang('english.SELECT_POURASHAVA_TYPE_OPT')</option>');
            $.ajax({
                url: "{{ URL::to('users/get-range') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    division_id: divisionId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#rangeId').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });

        $(document).on("change", "#rangeId", function() {
            var divisionId = $("#divisionId").val();
            var rangeId = $("#rangeId").val();
            $('#districtId').html('<option value="">@lang('english.SELECT_DISTRICT_OPT')</option>');
            $('#cityCorporationId').html('<option value="">@lang('english.SELECT_CITY_CORPORATION_OPT')</option>');
            $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
            $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
            $('#pourashavaId').html('<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');
            // $('#pourashavaTypeId').html('<option value="">@lang('english.SELECT_POURASHAVA_TYPE_OPT')</option>');

            $.ajax({
                url: "{{ URL::to('users/get-district') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    division_id: divisionId,
                    range_id: rangeId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#districtId').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });

        $(document).on("change", "#districtId, #pourashavaTypeId", function() {

            var districtId = $("#districtId").val();
            var addressType = $('#addressType').val();
            var pourashavaTypeId = $('#pourashavaTypeId').val();

            $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
            $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
            $('#pourashavaId').html('<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');
            $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
            // $('#pourashavaTypeId').html('<option value="">@lang('english.SELECT_POURASHAVA_TYPE_OPT')</option>');

            var url = "{{ URL::to('users/get-upazila') }}";
            if (addressType == 2) {
                var url = "{{ URL::to('users/get-city-corporation') }}";
            }

            $.ajax({
                url: url,
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    address_type: addressType,
                    pourashava_type_id: pourashavaTypeId,
                    district_id: districtId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    if (addressType == 2) {
                        $('#cityCorporationId').html(res.html);
                    } else {
                        $('#upazilaId').html(res.html);
                    }
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });

        $(document).on("change", "#upazilaId", function() {

            var upazilaId = $("#upazilaId").val();
            var districtId = $("#districtId").val();
            var addressType = $('#addressType').val();

            if (addressType == 3) {
                var url = "{{ URL::to('users/get-pourashava') }}";
                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        upazila_id: upazilaId,
                        district_id: districtId
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#pourashavaId').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '', options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            }


        });

        $(document).on("change", "#cityCorporationId", function() {

            var cityCorporationId = $("#cityCorporationId").val();

            $.ajax({
                url: "{{ URL::to('users/get-thana') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    city_corporation_id: cityCorporationId,
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#thanaId').html(res.html);
                    $('.tooltips').tooltip();
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });

        });
    </script>
@stop
