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
                            <i class="icon-badge"></i>{{ trans('english.CREATE_NEW') }} @lang('english.TRAINING_YEAR')
                        </div>
                    </div>

                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => 'training-year', 'files' => true, 'class' => 'form-horizontal', 'id' => 'create']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.TITLE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('title', old('title'), ['id' => 'title', 'class' => 'form-control']) }}
                                            <span class="help-block text-danger">{{ $errors->first('title') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.START_DATE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('start_date', old('start_date'), ['id' => 'start_date', 'class' => 'form-control']) }}
                                            <span class="help-block text-danger">{{ $errors->first('start_date') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.END_DATE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('end_date', old('end_date'), ['id' => 'end_date', 'class' => 'form-control']) }}
                                            <span class="help-block text-danger">{{ $errors->first('end_date') }}</span>
                                        </div>
                                    </div>

                                    
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.ORDER') }} :<span class="required"> *</span> </label>
                                        <div class="col-md-8">
                                            {!! Form::select('order', $orderList, $lastOrderNumber, [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'order',
                                            ]) !!}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('order') }}</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                         <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-4 col-md-8 col-xs-offset-3 col-xs-9">
                                    <button class="btn btn-circle green" type="submit">
                                        <i class="fa fa-check"></i> @lang('english.SUBMIT')
                                    </button>
                                    <a href="{{ URL::to('/training-year') }}" class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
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

       $("#start_date").flatpickr({
            dateFormat: 'Y-m-d',  // MySQL friendly format
            defaultDate: "today",
        });

        $("#end_date").flatpickr({
            dateFormat: 'Y-m-d',
            defaultDate: new Date().fp_incr(365),
        });

    </script>
@stop
