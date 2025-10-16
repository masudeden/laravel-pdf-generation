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
                            <i class="icon-badge"></i>{{ trans('english.UPDATE') }} @lang('english.TRAINING')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($training, ['route' => ['training.update', $training->id], 'method' => 'PUT', 'class' => 'form-horizontal', 'files' => true, 'id' => 'update']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">
                            <div class="row">

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.TRAINING_TYPE') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('training_type_id', $triningTypeList, Request::get('training_type_id'), ['class' => 'form-control dopdownselect', 'id' => 'trainingTypeId']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('training_type_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group category-block">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.TRAINING_CATEGORY') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('training_category_id', $triningCategoryList, Request::get('training_category_id'), ['class' => 'form-control js-source-states', 'id' => 'trainingCategoryId']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('training_category_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.TRAINING_TITLE') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('training_title', Request::get('training_title'), ['id' => 'trainingTitle', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('training_title') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"> @lang('english.TRAINING_TITLE')
                                            @lang('english.BANGLA')
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('training_title_bn', Request::get('training_title_bn'), ['id' => 'trainingTitleBn', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('training_title_bn') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group code-block">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.CODE') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <span class="input-group-addon"
                                                    id="showCategoryCode">{{ $categoryCode }}</span>
                                                {{ Form::text('code', Request::get('code'), ['id' => 'code', 'class' => 'form-control', 'placeholder' => '']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('code') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group duration-block">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.DURATION') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('duration', Request::get('duration'), ['id' => 'duration', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('duration') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.SPECIALIZATION') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::textarea('specialization', Request::get('specialization'), ['id' => 'specialization', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('specialization') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.DETAIL_INFORMATION') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::textarea('detail_information', Request::get('detail_information'), ['id' => 'detailInformation', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('detail_information') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.PREREQUISITES') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::textarea('prerequisites', Request::get('prerequisites'), ['id' => 'Prerequisites', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('prerequisites') }}</span>
                                        </div>
                                    </div>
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
                                                    'class' => 'form-control js-source-states',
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
                                <div class="col-md-offset-5 col-md-7 col-xs-offset-3 col-xs-9">
                                    <button type="submit"
                                        class="btn btn-circle green">{{ trans('english.SUBMIT') }}</button>
                                    <a href="{{ URL::to('training' . Helper::queryPageStr($qpArr)) }}">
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
        $(document).on("change", "#trainingCategoryId", function() {
            var trgCategoryId = $(this).val();
            if (trgCategoryId == 0 || trgCategoryId == null) {
                $('#showCategoryCode').html('##');
            }
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };
            $.ajax({
                url: "{{ URL::to('training/get-category-code') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    trg_category_id: trgCategoryId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#showCategoryCode').html(res.categoryCode);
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

        $(document).ready(function() {
            // Function to toggle visibility based on selected training type
            function toggleFields() {
                var trainingTypeId = $('#trainingTypeId').val();

                if (trainingTypeId == 1) {
                    // Hide duration-block, code-block, and category-block
                    $('.duration-block, .code-block, .category-block').hide();
                } else if (trainingTypeId == 2) {
                    // Show duration-block, code-block, and category-block
                    $('.duration-block, .code-block, .category-block').show();
                }
            }

            // Call the function on page load to set the initial state
            toggleFields();

            // Call the function whenever the training type dropdown changes
            $('#trainingTypeId').change(function() {
                toggleFields();
            });
        });
    </script>
@stop
