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
                            <i class="fa fa-user"></i>@lang('english.UPDATE') @lang('english.MY_PROFILE')
                        </div>
                        
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => 'users/updateProfile', 'files' => true, 'class' => 'form-horizontal', 'id' => 'edit-profile']) }}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-7">

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.FULL_NAME') }} :<span
                                                class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('full_name', Auth::user()->full_name, ['id' => 'FullName', 'class' => 'form-control', 'placeholder' => 'Enter Full Name']) }}
                                            <span class="help-block text-danger"> {{ $errors->first('full_name') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.EMAIL') }} :<span
                                                class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-envelope"></i>
                                                </span>
                                                {{ Form::email('email', Auth::user()->email, ['id' => 'UserEmail', 'placeholder' => 'Email Address', 'class' => 'form-control']) }}
                                            </div>
                                            <span class="help-block text-danger"> {{ $errors->first('email') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.PHONE_NUMBER') }} :</label>
                                        <div class="col-md-8">
                                            <div class="input-icon">
                                                <i class="fas fa-mobile"></i>
                                                {{ Form::text('phone_no', Auth::user()->phone_no, ['id' => 'userPhoneNumber', 'class' => 'form-control', 'placeholder' => 'Enter Phone Number']) }}
                                            </div>
                                            <span class="help-block text-danger"> {{ $errors->first('phone_no') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.PHOTO') }} :</label>
                                        <div class="col-md-8">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div class="fileinput-preview thumbnail" data-trigger="fileinput"
                                                    style="width: 200px; height: 150px;">
                                                    @if (!empty(Auth::user()->photo))
                                                        <img src="{{ asset(Auth::user()->photo) }}"
                                                            alt="{{ Auth::user()->full_name }}" />
                                                    @else
                                                        <img src="{{ URL::to('/') }}/public/img/no-image.png"
                                                            alt="">
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="btn green-seagreen btn-outline btn-file">
                                                        <span class="fileinput-new"> Select Image </span>
                                                        <span class="fileinput-exists"> Change </span>
                                                        {!! Form::file('photo', null, ['id' => 'photo']) !!}
                                                        {!! Form::hidden('photo', !empty(Auth::user()->photo) ? Auth::user()->photo : null, [
                                                            'class' => 'prevPhoto',
                                                        ]) !!}

                                                    </span>
                                                    @if (!empty(Auth::user()->photo))
                                                        <a href="javascript:;" class="btn red" data-dismiss="fileinput">
                                                            Remove
                                                        </a>
                                                    @else
                                                        <a href="javascript:;" class="btn red fileinput-exists"
                                                            data-dismiss="fileinput"> Remove </a>
                                                    @endif
                                                </div>

                                                <div class="clearfix margin-top-10">
                                                    <span class="label label-danger">@lang('english.NOTE')</span>
                                                    @lang('english.ACCEPTED_IMAGE_FORMATE_jpg_png_jpeg_gif')
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-actions">
                                <div class="row">
                                    <div class="col-md-offset-3 col-md-9 col-xs-offset-3 col-xs-9">
                                        @if (Helper::isPermissionExists('user_self_profile.update'))
                                            <button type="submit"
                                                class="btn btn-circle green">{{ trans('english.SUBMIT') }}</button>
                                        @endif
                                        <a href="{{ URL::to('dashboard') }}">
                                            <button type="button"
                                                class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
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

    @stop
