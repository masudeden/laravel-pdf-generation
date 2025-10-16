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
                            <i class="icon-badge"></i>{{ trans('english.UPDATE') }} @lang('english.POURASHAVA')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($pourashava, ['route' => ['pourashava.update', $pourashava->id], 'method' => 'PUT', 'class' => 'form-horizontal', 'files' => true, 'id' => 'update']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="type">@lang('english.POURASHAVA_TYPE'):<span
                                                class="text-danger"> *</span></label>
                                        <div class="col-md-8">
                                            @foreach ($pourashavaTypeList as $key => $value)
                                                <label
                                                    style="display: inline-flex; margin-right: 15px !important; margin-top: 8px !important; align-items: center;">
                                                    <input type="radio" name="type" class="type" id="type"
                                                        style="margin-left: 0px; margin-top: 0px !important; margin-right: 5px"
                                                        value="{{ $key }}" id="type-{{ $key }}"
                                                        {{ old('type', $pourashava->type ??array_key_first($pourashavaTypeList)) == $key ? 'checked' : '' }}>
                                                    {{ $value }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="form-group district-block">
                                        <label class="col-md-4 control-label">{{ trans('english.DISTRICT') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('district_id', $districtList, $pourashava->district_id ?? old('district_id'), ['class' => 'form-control dopdownselect', 'id' => 'districtId']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('district_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group upazila-block">
                                        <label class="col-md-4 control-label">{{ trans('english.UPAZILA') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('upazila_id', $upazilaList, $pourashava->upazila_id ?? old('upazila_id'), ['class' => 'form-control dopdownselect', 'id' => 'upazilaId']) }}
                                            <div class="clearfix margin-top-10">
                                                <span class="label label-danger">@lang('english.FORMAT')</span>
                                                Upazila/Thana > District > Range > Division
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('upazila_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.NAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('name', old('name'), ['id' => 'name', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.NAME_BN') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::text('name_bn', old('name_bn'), ['id' => 'nameBn', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name_bn') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.ORDER') }}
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
                                        <label class="col-md-4 control-label">{{ trans('english.STATUS') }}
                                            : </label>
                                        <div class="col-md-8">
                                            {!! Form::select('status', ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')], null, [
                                                'class' => 'form-control',
                                                'id' => 'status',
                                            ]) !!}
                                            <span class="help-block text-danger">{{ $errors->first('status') }}</span>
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
                                    <a href="{{ URL::to('pourashava' . Helper::queryPageStr($qpArr)) }}">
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
        // Function to toggle visibility
        function toggleFields() {
            let selectedType = $("input[name='type']:checked").val();

            if (selectedType === "2") { // Change this value based on your pourashavaTypeList
                $(".district-block").hide();
                $(".upazila-block").show();
            } else {
                $(".district-block").show();
                $(".upazila-block").hide();
            }
        }

        // Initial state
        toggleFields();

        // Event listener for radio change
        $("input[name='type']").on("change", function() {
            toggleFields();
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
