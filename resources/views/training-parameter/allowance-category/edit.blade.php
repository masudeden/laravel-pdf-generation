@extends('layouts.default')
@section('content')
<div class="page-content">
    @include('includes.flash')

    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">

                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-edit"></i> @lang('english.EDIT') @lang('english.ALLOWANCE_CATEGORY')
                    </div>
                </div>

                <div class="portlet-body form">
                    {!! Form::model($allowanceCategory, ['url' => 'allowance-category/'.$allowanceCategory->id, 'method' => 'PATCH', 'class' => 'form-horizontal']) !!}
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="row">
                            <div class="col-md-offset-1 col-md-7">

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="title">@lang('english.TITLE') :<span class="text-danger"> *</span></label>
                                    <div class="col-md-8">
                                        {!! Form::text('title', old('title', $allowanceCategory->title), ['id' => 'title', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                        <span class="text-danger">{{ $errors->first('title') }}</span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="title_bn">@lang('english.TITLE_BN') :<span class="text-danger"> *</span></label>
                                    <div class="col-md-8">
                                        {!! Form::text('title_bn', old('title_bn', $allowanceCategory->title_bn), ['id' => 'title_bn', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                        <span class="text-danger">{{ $errors->first('title_bn') }}</span>
                                    </div>
                                </div>

                                <div id="order">
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="order">@lang('english.ORDER') :<span class="text-danger"> *</span></label>
                                        <div class="col-md-8">
                                            {!! Form::select('order', $orderList, old('order', $allowanceCategory->order), [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'order',
                                            ]) !!}
                                            <span class="text-danger">{{ $errors->first('order') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-4" for="status">@lang('english.STATUS') :</label>
                                    <div class="col-md-8">
                                        {!! Form::select('status', ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')], old('status', $allowanceCategory->status), [
                                            'class' => 'form-control',
                                            'id' => 'status',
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
                                <a href="{{ URL::to('/allowance-category') }}" class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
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
