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
                            <i class="icon-badge"></i>{{ trans('english.CREATE_NEW') }} @lang('english.USER_GROUP')
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => 'userGroup', 'files' => true, 'class' => 'form-horizontal', 'id' => 'create']) }}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-7">

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.NAME') }} :<span
                                                class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('name', Request::get('name'), ['id' => 'name', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger"> {{ $errors->first('name') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.INFO') }} :<span
                                                class="required"> </span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('info', Request::get('info'), ['id' => 'info', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="help-block text-danger"> {{ $errors->first('info') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.ORDER') }} :<span
                                                class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {!! Form::select('order', $orderList, $lastOrderNumber, [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'order',
                                            ]) !!}
                                            <span class="help-block text-danger"> {{ $errors->first('order') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.STATUS') }} :</label>
                                        <div class="col-md-8">
                                            {!! Form::select('status', ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')], '1', [
                                                'class' => 'form-control',
                                                'id' => 'statusId',
                                            ]) !!}
                                            <span class="help-block text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9">
                                    <button type="submit" class="btn btn-circle green">Submit</button>
                                    <a href="{{ URL::to('userGroup') }}">
                                        <button type="button" class="btn btn-circle grey-salsa btn-outline">Cancel</button>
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
    </script>
@stop
