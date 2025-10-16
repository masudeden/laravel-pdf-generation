@extends('layouts.default')
@section('content')
<div class="page-content">
    @include('includes.flash')

    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">

                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-plus"></i> @lang('english.CREATE') @lang('english.TRAINING')
                    </div>
                </div>

                <div class="portlet-body form">
                    {!! Form::open(['url' => 'training', 'method' => 'POST', 'class' => 'form-horizontal']) !!}
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-offset-1 col-md-7">
                                  <div class="form-group">
                                    <label class="control-label col-md-4" for="training_category_id">@lang('english.TRAINING_CATEGORY') :<span class="text-danger"> *</span></label>
                                    <div class="col-md-8">
                                        {!! Form::select('training_category_id', $trainingCategoryList, null, [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'training_category_id'
                                        ]) !!}
                                        <span class="text-danger">{{ $errors->first('training_category_id') }}</span>
                                    </div>
                                </div>
                                

                                 <div class="form-group">
                                    <label class="control-label col-md-4" for="title">@lang('english.TITLE') :<span class="text-danger"> *</span></label>
                                    <div class="col-md-8">
                                        {!! Form::text('title', null, ['id' => 'title', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                        <span class="text-danger">{{ $errors->first('title') }}</span>
                                    </div>
                                </div>

                                
                              


                                <div class="form-group">
                                    <label class="control-label col-md-4" for="training_title_bn">@lang('english.TRAINING_TITLE_BN') :</label>
                                    <div class="col-md-8">
                                        {!! Form::text('training_title_bn', null, ['id' => 'training_title_bn', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                        <span class="text-danger">{{ $errors->first('training_title_bn') }}</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="code">@lang('english.CODE') :</label>
                                    <div class="col-md-8">
                                        {!! Form::text('code', null, ['id' => 'code', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                        <span class="text-danger">{{ $errors->first('code') }}</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="description">@lang('english.DESCRIPTION') :</label>
                                    <div class="col-md-8">
                                        {!! Form::textarea('description', null, ['id' => 'description', 'class' => 'form-control', 'rows' => 3]) !!}
                                        <span class="text-danger">{{ $errors->first('description') }}</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="order">@lang('english.ORDER') :<span class="text-danger"> *</span></label>
                                    <div class="col-md-8">
                                        {!! Form::select('order', $orderList, $lastOrderNumber, [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'order'
                                        ]) !!}
                                        <span class="text-danger">{{ $errors->first('order') }}</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="status">@lang('english.STATUS') :</label>
                                    <div class="col-md-8">
                                        {!! Form::select('status', ['1' => __('english.ACTIVE'), '0' => __('english.INACTIVE')], '1', [
                                            'class' => 'form-control',
                                            'id' => 'status'
                                        ]) !!}
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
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
                                <a href="{{ url('training') }}" class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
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
