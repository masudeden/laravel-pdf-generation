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
                            <i class="fa fa-gift"></i>{{ trans('english.OTP_LIMIT_CONFIG') }}
                        </div>

                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($otpLimitArr, ['route' => ['otpLimit.update'], 'method' => 'POST', 'class' => 'form-horizontal', 'id' => 'whoWeAreUpdate']) }}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.OTP_LIMIT') }} :<span
                                                class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('otp_limit', !empty($otpLimitArr->otp_limit) ? $otpLimitArr->otp_limit : '', ['id' => 'otp_limit', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="text-danger">{{ $errors->first('otp_limit') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.TIME_LIMIT') . ' (minutes)' }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('time_limit', !empty($otpLimitArr->time_limit) ? $otpLimitArr->time_limit : '', ['id' => 'time_limit', 'class' => 'form-control', 'placeholder' => '']) }}
                                            <span class="text-danger">{{ $errors->first('time_limit') }}</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9 col-xs-offset-4 col-xs-8">
                                    @if (Helper::isPermissionExists('otpLimit.update'))
                                        <button type="submit" class="btn btn-circle green">Submit</button>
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

@stop
