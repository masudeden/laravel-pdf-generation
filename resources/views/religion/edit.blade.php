@extends('layouts.default')
@section('content')
<div class="page-content">
    @include('includes.flash')

    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">
                <div class="portlet-title">
                    <div class="caption">
                        <i class="fa fa-edit"></i>@lang('english.EDIT') @lang('english.RELIGION')
                    </div>
                </div>

                <div class="portlet-body form">
                    {{ Form::model($religion, ['url' => 'religion/'.$religion->id, 'method'=>'PATCH','class'=>'form-horizontal']) }}
                        <div class="form-body">

                            <div class="form-group">
                                <label class="control-label col-md-3" for="name">@lang('english.NAME')<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text('name', old('name', $religion->name), ['class'=>'form-control','id'=>'name']) !!}
                                    @if($errors->has('name'))
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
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
                                    <a href="{{ url('religion') }}" class="btn btn-circle btn-outline grey-salsa">
                                        @lang('english.CANCEL')
                                    </a>
                                </div>
                            </div>
                        </div>

                    {{ Form::close() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
