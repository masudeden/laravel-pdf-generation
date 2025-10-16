@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.UPDATE') @lang('english.MEMBER_STATUS')
                </div>
            </div>
            <div class="portlet-body form">
                {!! Form::model($memberStatus, [
                    'route' => ['memberStatus.update', $memberStatus->id],
                    'method' => 'PATCH',
                    'files' => true,
                    'class' => 'form-horizontal',
                ]) !!}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr))!!}

                {{ csrf_field() }}
                <div class="form-body">
                    <div class="row">
                        <div class="col-md-9">
                            <div class="form-group">
                                <label class="control-label col-md-3" for="name">@lang('english.NAME') :<span
                                        class="text-danger"> *</span></label>
                                <div class="col-md-7">
                                    {!! Form::text('name', null, ['id' => 'name', 'class' => 'form-control', 'autocomplete' => 'off']) !!}
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="order">@lang('english.ORDER') :<span
                                        class="text-danger">* </span>
                                </label>
                                <div class="col-md-7">
                                    {!! Form::select('order', $orderList, null, [
                                        'id' => 'order',
                                        'class' => 'form-control js-source-states',
                                        'autocomplete' => 'off',
                                    ]) !!}
                                    <span class="text-danger">{{ $errors->first('order') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3" for="statusId">@lang('english.STATUS') :</label>
                                <div class="col-md-7">
                                    {!! Form::select('status', ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')], null, [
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
                            <a href="{{ URL::to('/memberStatus'.Helper::queryPageStr($qpArr)) }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                        </div>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
    </div>
@stop
