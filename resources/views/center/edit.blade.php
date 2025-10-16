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
                            <i class="icon-badge"></i>{{ trans('english.UPDATE') }} @lang('english.CENTER')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($center, ['route' => ['center.update', $center->id], 'method' => 'PUT', 'class' => 'form-horizontal', 'files' => true, 'id' => 'update']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.CENTER_NAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('name', old('name'), ['id' => 'name', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.NAME_BN') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::text('name_bn', Request::get('name_bn'), ['id' => 'nameBn', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name_bn') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.CENTER_CODE') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('code', old('code'), ['id' => 'code', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('code') }}</span>
                                        </div>
                                    </div>

                                    <fieldset>
                                        <legend>@lang('english.CENTER_LOCATION')</legend>

                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.DIVISION') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::select('division_id', $divisionList, $center->upazila->district->range->division->id ?? null, ['class' => 'form-control dopdownselect', 'id' => 'divisionId']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('division_id') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.DISTRICT') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::select('district_id', $districtList, $center->upazila->district->id ?? null, ['class' => 'form-control dopdownselect', 'id' => 'districtId']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('district_id') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.UPAZILA') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::select('upazila_id', $upazilaList, $center->upazila->id ?? null, ['class' => 'form-control dopdownselect', 'id' => 'upazilaId']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('upazila_id') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.VILLAGE') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::text('village', old('village'), ['id' => 'village', 'class' => 'form-control', 'placeholder' => '']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('village') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.DETAIL_INFORMATION') }}
                                                :</label>
                                            <div class="col-md-8">
                                                {{ Form::textarea('detail_information', old('detail_information'), ['id' => 'detail_information', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('detail_information') }}</span>
                                            </div>
                                        </div>
                                    </fieldset>

                                </div>

                                <div class="col-md-6">
                                    <fieldset>
                                        <legend>@lang('english.CONTACT_PERSON_INFORMATION')</legend>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.NAME') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::text('contact_person_name', old('contact_person_name'), ['id' => 'contactPersonName', 'class' => 'form-control', 'placeholder' => '']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('contact_person_name') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.APPOINTMENT') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::select('appointment_id', $appointmentList, old('appointment_id'), ['class' => 'form-control dopdownselect', 'id' => 'appointmentId']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('appointment_id') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.MOBILE_NO') }}
                                                :<span class="required"> *</span></label>
                                            <div class="col-md-8">
                                                {{ Form::text('contact_person_mobile_no', old('contact_person_mobile_no'), ['id' => 'contactPersonMobileNo', 'class' => 'form-control', 'placeholder' => '']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('contact_person_mobile_no') }}</span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label
                                                class="col-md-4 control-label">{{ trans('english.EMAIL_ADDRESS') }}
                                                :</label>
                                            <div class="col-md-8">
                                                {{ Form::text('contact_person_email', old('contact_person_email'), ['id' => 'contactPersonEmail', 'class' => 'form-control', 'placeholder' => '']) }}
                                                <span class="help-block text-danger">
                                                    {{ $errors->first('contact_person_email') }}</span>
                                            </div>
                                        </div>
                                    </fieldset>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.ORDER') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {!! Form::select('order', $orderList, null, [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'order',
                                            ]) !!}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('order') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.STATUS') }}
                                            : </label>
                                        <div class="col-md-8">
                                            {!! Form::select(
                                                'status',
                                                ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')],
                                                null,
                                                [
                                                    'class' => 'form-control',
                                                    'id' => 'status',
                                                ],
                                            ) !!}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-4 col-md-8 col-xs-offset-3 col-xs-9">
                                    <button type="submit"
                                        class="btn btn-circle green">{{ trans('english.SUBMIT') }}</button>
                                    <a href="{{ URL::to('center' . Helper::queryPageStr($qpArr)) }}">
                                        <button type="button"
                                            class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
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
        $(document).on("change", "#divisionId", function() {
            var divisionId = $("#divisionId").val();
            $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            // Check if both divisionId and rangeId are selected

            $.ajax({
                url: "{{ URL::to('center/get-district') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    division_id: divisionId,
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

        $(document).on("change", "#districtId", function() {
            var districtId = $("#districtId").val();

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            // Check if both divisionId and rangeId are selected

            $.ajax({
                url: "{{ URL::to('center/get-upazila') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    district_id: districtId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#upazilaId').html(res.html);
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
        $(document).on("submit", '#update', function(e) {
            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Submit?',
                    text: '<strong></strong>',
                    type: 'warning',
                    html: true,
                    allowOutsideClick: true,
                    showConfirmButton: true,
                    showCancelButton: true,
                    confirmButtonClass: 'btn-info',
                    cancelButtonClass: 'btn-danger',
                    confirmButtonText: 'Yes, I agree',
                    cancelButtonText: 'No, I do not agree',
                },
                function(isConfirm) {
                    if (isConfirm) {
                        toastr.info("Loading...", "Please Wait.", {
                            "closeButton": true
                        });
                        form.submit();
                    } else {
                        //swal(sa_popupTitleCancel, sa_popupMessageCancel, "error");

                    }
                });
        });
    </script>
@stop
