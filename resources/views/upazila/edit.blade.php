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
                            <i class="icon-badge"></i>{{ trans('english.UPDATE') }} @lang('english.UPAZILA')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($upazila, ['route' => ['upazila.update', $upazila->id], 'method' => 'PUT', 'class' => 'form-horizontal', 'files' => true, 'id' => 'update']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.DISTRICT') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('district_id', $districtList, $upazila->district->id, ['class' => 'form-control dopdownselect', 'id' => 'districtId']) }}
                                            <div class="clearfix margin-top-10">
                                                <span
                                                    class="label label-danger">@lang('english.FORMAT')</span>
                                                District > Range > Division
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('district_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.UPAZILA_NAME') }}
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
                                            :<span class="required"> </span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('name_bn', old('name_bn'), ['id' => 'nameBn', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name_bn') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.GEO_CODE') }}
                                            :<span class="required"> </span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('geo_code', Request::get('geo_code'), ['id' => 'geoCode', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('geo_code') }}</span>
                                        </div>
                                    </div>

                                    {{-- <div class="row">
                                        <div class="col-md-offset-2 col-lg-5">
                                            <div class="form-group">
                                                <label class="control-label col-md-6"
                                                    for="isSadarThana">@lang('english.SADAR_THANA')
                                                    :</label>
                                                <div class="col-md-2">
                                                    <div class="md-checkbox has-success"
                                                        style="margin: 0 15px">
                                                        <input type="hidden" name="is_sadar_thana"
                                                            value="2">
                                                        {!! Form::checkbox('is_sadar_thana', 1, $upazila->is_sadar_thana == '1', [
                                                            'id' => 'isSadarThana',
                                                            'class' => 'md-check',
                                                        ]) !!}
                                                        <label for="isSadarThana">
                                                            <span class="inc"></span>
                                                            <span class="check mark-caheck"></span>
                                                            <span class="box mark-caheck"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-5">
                                            <div class="form-group">
                                                <label class="control-label col-md-4"
                                                    for="isThana">@lang('english.THANA')
                                                    :</label>
                                                <div class="col-md-2">
                                                    <div class="md-checkbox has-success"
                                                        style="margin: 0 15px">
                                                        <input type="hidden" name="is_thana"
                                                            value="2">
                                                        {!! Form::checkbox('is_thana', 1, $upazila->is_thana == '1', [
                                                            'id' => 'isThana',
                                                            'class' => 'md-check',
                                                        ]) !!}
                                                        <label for="isThana">
                                                            <span class="inc"></span>
                                                            <span class="check mark-caheck"></span>
                                                            <span class="box mark-caheck"></span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> --}}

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
                                <div class="col-md-offset-4 col-md-8">
                                    <button type="submit"
                                        class="btn btn-circle green">{{ trans('english.SUBMIT') }}</button>
                                    <a href="{{ URL::to('upazila' . Helper::queryPageStr($qpArr)) }}">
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
