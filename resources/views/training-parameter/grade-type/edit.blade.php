@extends('layouts.default')
@section('content')
<div class="page-content">
    @include('includes.flash')

    <div class="row">
        <div class="col-md-12">
            <div class="portlet box green">
                <div class="portlet-title">
                    <div class="caption">
                          <i class="fa fa-line-chart"></i>@lang('english.EDIT') @lang('english.GRADE_TYPE')
                    </div>
                </div>

                <div class="portlet-body form">
                    {{ Form::model($gradeType, ['url' => 'grade-type/'.$gradeType->id, 'method'=>'PATCH','class'=>'form-horizontal']) }}
                      {{ csrf_field() }}
                        <div class="form-body">

                            <div class="form-group">
                                <label class="control-label col-md-3" for="grade_base">@lang('english.GRADE_BASE')<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text('grade_base', old('grade_base', $gradeType->grade_base), ['class'=>'form-control','id'=>'grade_base']) !!}
                                    @if($errors->has('grade_base'))
                                        <span class="text-danger">{{ $errors->first('grade_base') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="mark_base">@lang('english.MARK_BASE')<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text('mark_base', old('mark_base', $gradeType->mark_base), ['class'=>'form-control','id'=>'mark_base']) !!}
                                    @if($errors->has('mark_base'))
                                        <span class="text-danger">{{ $errors->first('mark_base') }}</span>
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3" for="qualify_base">@lang('english.QUALIFY_BASE')<span class="text-danger"> *</span></label>
                                <div class="col-md-6">
                                    {!! Form::text('qualify_base', old('qualify_base', $gradeType->qualify_base), ['class'=>'form-control','id'=>'qualify_base']) !!}
                                    @if($errors->has('qualify_base'))
                                        <span class="text-danger">{{ $errors->first('qualify_base') }}</span>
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
                                    <a href="{{ url('grade-type') }}"
                                        class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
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
