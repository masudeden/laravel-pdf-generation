@extends('layouts.default')

@section('content')
<div class="page-content">
    @include('includes.flash')

    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">
                <div class="portlet-title">
                    <div class="caption">
                         <i class="fa fa-line-chart"></i>@lang('english.CREATE') @lang('english.ACADEMIC_LEVEL')
                    </div>
                </div>

                <div class="portlet-body form">
                    <!-- BEGIN FORM-->
                    {{ Form::open(['url' => 'academic-level', 'method' => 'POST', 'class'=>'form-horizontal']) }}
                    <div class="form-body">

                        <!-- Bengali Name -->
                        <div class="form-group">
                            <label class="col-md-3 control-label" for="education_deg_bng">{{ __('english.BENGALI_NAME') }} <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                {!! Form::text('education_deg_bng', old('education_deg_bng'), ['class'=>'form-control']) !!}
                                @if ($errors->has('education_deg_bng'))
                                    <span class="text-danger">{{ $errors->first('education_deg_bng') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- English Name -->
                        <div class="form-group">
                            <label class="col-md-3 control-label" for="education_deg_eng">{{ __('english.ENGLISH_NAME') }} <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                {!! Form::text('education_deg_eng', old('education_deg_eng'), ['class'=>'form-control']) !!}
                                @if ($errors->has('education_deg_eng'))
                                    <span class="text-danger">{{ $errors->first('education_deg_eng') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Order -->
                        <div class="form-group">
                            <label class="col-md-3 control-label" for="order">{{ __('Order') }} <span class="text-danger">*</span></label>
                            <div class="col-md-6">
                                {!! Form::select('order', $orderList, old('order', $lastOrderNumber), ['class'=>'form-control']) !!}
                                @if ($errors->has('order'))
                                    <span class="text-danger">{{ $errors->first('order') }}</span>
                                @endif
                            </div>
                        </div>

                    </div>
                    <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-4 col-md-8 col-xs-offset-3 col-xs-9">
                                    <button class="btn btn-circle green" type="submit">
                                        <i class="fa fa-check"></i> @lang('english.SUBMIT')
                                    </button>
                                    <a href="{{ url('academic-level') }}"
                                        class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')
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
@stop
