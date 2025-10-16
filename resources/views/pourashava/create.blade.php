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
                            <i class="icon-badge"></i>{{ trans('english.CREATE_NEW') }} @lang('english.POURASHAVA')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        @if (isset($qpArr['preview']) && $qpArr['preview'] == 'yes')
                            {{ Form::open(['role' => 'form', 'url' => '#', 'files' => true, 'class' => 'form-horizontal', 'id' => 'create']) }}
                            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        @else
                            {{ Form::open(['role' => 'form', 'url' => 'pourashava', 'files' => true, 'class' => 'form-horizontal', 'id' => 'create']) }}
                            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        @endif
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="control-label col-md-4"
                                            for="type">@lang('english.POURASHAVA_TYPE'):<span class="text-danger">
                                                *</span></label>
                                        <div class="col-md-8">
                                            @foreach ($pourashavaTypeList as $key => $value)
                                                <label
                                                    style="display: inline-flex; margin-right: 15px !important; margin-top: 8px !important; align-items: center;">
                                                    <input type="radio" name="type" class="type"
                                                        id="type"
                                                        style="margin-left: 0px; margin-top: 0px !important; margin-right: 5px"
                                                        value="{{ $key }}"
                                                        id="type-{{ $key }}"
                                                        {{ old('type', array_key_first($pourashavaTypeList)) == $key ? 'checked' : '' }}>
                                                    {{ $value }}
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="form-group district-block">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.DISTRICT') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('district_id', session('data.districtList', $districtList), old('district_id'), ['class' => 'form-control dopdownselect', 'id' => 'districtId']) }}
                                            <div class="clearfix margin-top-10">
                                                <span
                                                    class="label label-danger">@lang('english.FORMAT')</span>
                                                District > Range > Division
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('district_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group upazila-block">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.UPAZILA') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('upazila_id', $upazilaList, old('upazila_id'), ['class' => 'form-control dopdownselect', 'id' => 'upazilaId']) }}
                                            <div class="clearfix margin-top-10">
                                                <span
                                                    class="label label-danger">@lang('english.FORMAT')</span>
                                                Upazila/Thana > District > Range > Division
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('upazila_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.NAME') }}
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
                                            {{ Form::text('name_bn', old('name_bn'), ['id' => 'nameBn', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name_bn') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.ORDER') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {!! Form::select('order', $orderList, $lastOrderNumber, [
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
                                            :</label>
                                        <div class="col-md-8">
                                            {!! Form::select(
                                                'status',
                                                ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')],
                                                '1',
                                                [
                                                    'class' => 'form-control',
                                                    'id' => 'statusId',
                                                ],
                                            ) !!}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 preview-list-block">
                                    <div class="configure-preview">
                                        <div id="showData">
                                            <!-- The data list will be inserted here -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-4 col-md-8">
                                    @if (isset($qpArr['preview']) && $qpArr['preview'] == 'yes')
                                        <button type="button" id="buttonSubmit"
                                            class="btn btn-circle green">{{ trans('english.SUBMIT') }}</button>
                                        <a href="{{ URL::to('pourashava') }}">
                                            <button type="button"
                                                class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
                                        </a>
                                    @else
                                        <button type="submit"
                                            class="btn btn-circle green">{{ trans('english.SUBMIT') }}</button>
                                        <a
                                            href="{{ URL::to('pourashava' . Helper::queryPageStr($qpArr)) }}">
                                            <button type="button"
                                                class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
                                        </a>
                                    @endif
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
            positionClass: "toast-bottom-right",
            onclick: null
        };
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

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

        $(document).on("submit", '#create', function(e) {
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

        $(document).on("change", "#upazilaId, #districtId", function() {
            var upazilaId = $("#upazilaId").val();
            var districtId = $("#districtId").val();
            var type = $("input[name='type']:checked").val();
            // Check if both divisionId and rangeId are selected

            $.ajax({
                url: "{{ URL::to('pourashava/get-pourashava-list') }}",
                type: "POST",
                dataType: "json",
                data: {
                    type: type,
                    upazila_id: upazilaId,
                    district_id: districtId
                },
                success: function(res) {
                    $('#showData').html("");
                    $('#showData').html(res
                        .prevpourashavaList);
                    $('.configure-preview').css('display', 'block');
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

        $(document).on('click', '#buttonSubmit', function(e) {
            e.preventDefault();
            // Serialize the form data
            var form_data = new FormData($('#create')[0]);
            swal({
                title: 'Are you sure?',
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, Save',
                cancelButtonText: 'No, cancel',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        url: "{{ URL::to('pourashava') }}",
                        type: "POST",
                        datatype: 'json',
                        cache: false,
                        contentType: false,
                        processData: false,
                        data: form_data,
                        success: function(res) {
                            toastr.success(res.message, res.heading,
                                options);
                            $('#name').val('');
                            $('#nameBn').val('');
                            let orderDropdown = $(
                                '#order'); // Select the dropdown by its ID
                            orderDropdown.empty(); // Clear existing options

                            // Populate the dropdown with the new orderList
                            $.each(res.orderList, function(key, value) {
                                orderDropdown.append(
                                    '<option value="' + key +
                                    '">' + value + '</option>');
                            });
                            orderDropdown.val(res.lastOrderNumber);

                            // Optional: Trigger change event if needed
                            orderDropdown.trigger('change');
                            $('#upazilaId').trigger('change');
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' +
                                        value[
                                            0] + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr
                                    .responseJSON
                                    .heading, options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message,
                                    '',
                                    options);
                            } else {
                                toastr.error('Error',
                                    'Something went wrong', options);
                            }
                            App.unblockUI();
                        }
                    });
                }
            });
        });
    </script>
@stop
