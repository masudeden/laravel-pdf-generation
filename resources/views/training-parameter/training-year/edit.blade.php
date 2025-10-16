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
                            <i class="icon-badge"></i>{{ trans('english.EDIT') }} @lang('english.TRAINING_YEAR')
                        </div>
                    </div>

                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($trainingYear, ['route' => ['training-year.update', $trainingYear->id], 'method' => 'PUT', 'files' => true, 'class' => 'form-horizontal', 'id' => 'edit']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-8">

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.TITLE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('title', old('title', $trainingYear->title), ['id' => 'title', 'class' => 'form-control']) }}
                                            <span class="help-block text-danger">{{ $errors->first('title') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.START_DATE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('start_date', old('start_date', $trainingYear->start_date), ['id' => 'start_date', 'class' => 'form-control']) }}
                                            <span class="help-block text-danger">{{ $errors->first('start_date') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.END_DATE') }} :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('end_date', old('end_date', $trainingYear->end_date), ['id' => 'end_date', 'class' => 'form-control']) }}
                                            <span class="help-block text-danger">{{ $errors->first('end_date') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.ORDER') }} :<span class="required"> *</span> </label>
                                        <div class="col-md-8">
                                            {!! Form::select('order', $orderList, old('order', $trainingYear->order), [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'order',
                                            ]) !!}
                                            <span class="help-block text-danger">{{ $errors->first('order') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-4 col-md-8 col-xs-offset-3 col-xs-9">
                                    <button class="btn btn-circle green" type="submit">
                                        <i class="fa fa-check"></i> @lang('english.UPDATE')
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
        $(document).on("submit", '#edit', function(e) {
            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Update?',
                    text: '<strong></strong>',
                    type: 'warning',
                    html: true,
                    allowOutsideClick: true,
                    showConfirmButton: true,
                    showCancelButton: true,
                    confirmButtonClass: 'btn-info',
                    cancelButtonClass: 'btn-danger',
                    confirmButtonText: 'Yes, Update it',
                    cancelButtonText: 'Cancel',
                },
                function(isConfirm) {
                    if (isConfirm) {
                        toastr.info("Loading...", "Please Wait.", {
                            "closeButton": true
                        });
                        form.submit();
                    }
                });
        });

        $("#start_date").flatpickr({
            dateFormat: 'Y-m-d',
            defaultDate: "{{ $trainingYear->start_date }}"
        });

        $("#end_date").flatpickr({
            dateFormat: 'Y-m-d',
            defaultDate: "{{ $trainingYear->end_date }}"
        });
    </script>
@stop
