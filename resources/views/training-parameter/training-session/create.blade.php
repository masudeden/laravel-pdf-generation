@extends('layouts.default')
@section('content')
<div class="page-content">
    @include('includes.flash')

    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">

                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-plus"></i>@lang('english.CREATE') @lang('english.TRAINING_SESSION')
                    </div>
                </div>

                <div class="portlet-body form">
                    {!! Form::open(['url' => 'training-session', 'method' => 'POST','class'=>'form-horizontal']) !!}
                        {{ csrf_field() }}
                        <div class="form-body">

                            <div class="form-group">
                                <label class="control-label col-md-3" for="name">@lang('english.NAME')<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text('name', old('name'), ['class'=>'form-control', 'id'=>'name', 'autocomplete'=>'off']) !!}
                                    @if($errors->has('name'))
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="order">@lang('english.ORDER')<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::select('order', $orderList, $lastOrderNumber, ['class'=>'form-control', 'id'=>'order']) !!}
                                    @if($errors->has('order'))
                                        <span class="text-danger">{{ $errors->first('order') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="status">@lang('english.STATUS') :</label>
                                <div class="col-md-6">
                                    {!! Form::select('status', ['1' => __('english.ACTIVE'), '0' => __('english.INACTIVE')], '1', ['class'=>'form-control', 'id'=>'status']) !!}
                                    @if($errors->has('status'))
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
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
                                    <a href="{{ url('training-session') }}"
                                        class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')
                                    </a>
                                </div>
                            </div>
                        </div>

                    {!! Form::close() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
