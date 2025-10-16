@extends('layouts.default')
@section('content')
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-tag"></i>@lang('english.IMPORT_MEMBER')
                        </div>
                        <div class="tools">

                        </div>
                    </div>
                    <div class="portlet-body">

                        {{ Form::open(['role' => 'form', 'url' => 'mass-upload-member/all', 'files' => true, 'class' => 'form-horizontal', 'id' => 'massUploadMember']) }}
                        {{ csrf_field() }}
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">@lang('english.MEMBER_TYPE') :<span class="required">
                                                *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('member_type_id', $massUploadMemberTypeList, Request::get('member_type_id') ?? 1, ['class' => 'form-control js-source-states', 'id' => 'memberTypeId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('member_type_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-3 control-label">@lang('english.UPLOAD_FILE') :
                                            <span class="required">
                                                *</span>
                                        </label>
                                        <div class="col-md-8">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div>
                                                    <span class="btn default btn-file">
                                                        <span class="fileinput-new">@lang('english.BROWSE_FILE')</span>
                                                        <span class="fileinput-exists"> Change </span>
                                                        {{ Form::file('file', ['id' => 'excelFile', 'accept' => '.xlsx,.xls,.csv']) }}
                                                    </span>
                                                    <a href="javascript:;" class="btn red fileinput-exists"
                                                        data-dismiss="fileinput"> @lang('english.REMOVE') </a>
                                                    <span id="filename"></span>
                                                    <span class="help-block text-danger">{{ $errors->first('file') }}</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-offset-2 col-md-10">
                                            <span class="label label-danger">@lang('english.NOTE')</span> @lang('english.MASS_UPLOAD_CONTENT_FILE_HINTS')
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h3 style="border-bottom:2px solid #32c5d2; padding-bottom: 5px; margin-top: 0;">
                                        @lang('english.DOWNLOAD_DEMO_FORMAT')</h3>
                                    <ul class="demo-question-format">
                                        <li><a href="{{ asset('public/storage/demoMemberFormat/VDP Member Demo.xlsx') }}"
                                                download><i class="fa fa-download" aria-hidden="true"></i>
                                                @lang('english.VDP_MEMBER_DEMO')</a></li>
                                        {{-- <li><a href="{{ asset('public/storage/demoMemberFormat/Upazilla Ansar Member Demo.xlsx') }}"
                                                download><i class="fa fa-download" aria-hidden="true"></i>
                                                @lang('english.UPAZILA_ANSAR_MEMBER_DEMO')</a></li>
                                        <li><a href="{{ asset('public/storage/demoMemberFormat/Union Ansar Member Demo.xlsx') }}"
                                                download><i class="fa fa-download" aria-hidden="true"></i>
                                                @lang('english.UNION_ANSAR_MEMBER_DEMO')</a></li>
                                        <li><a href="{{ asset('public/storage/demoMemberFormat/Ward Ansar Member Demo.xlsx') }}"
                                                download><i class="fa fa-download" aria-hidden="true"></i>
                                                @lang('english.WARD_ANSAR_MEMBER_DEMO')</a>
                                        </li> --}}
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-9 col-xs-offset-3 col-xs-9">
                                    <button type="submit"
                                        class="btn btn-circle green preview-btn">@lang('english.PREVIEW')  <i class='fa fa-arrow-right'></i></button>
                                    <span class="loading-spinner-mass-upload"> <i class="fa fa-spinner fa-spin"></i> </span>

                                    <a href="{{ URL::to('mass-upload-member') }}">
                                        <button type="button"
                                            class="btn btn-circle grey-salsa btn-outline cancel-btn">@lang('english.RELOAD')</button>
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
    <script type="text/javascript">
        $('#excelFile').on('change', function() {
            // output raw value of file input
            $('#filename').html($(this).val().replace(/.*(\/|\\)/, ''));

            // or, manipulate it further with regex etc.
            var filename = $(this).val().replace(/.*(\/|\\)/, '');
            // .. do your magic

            $('#filename').html(filename);
        });

        $(".loading-spinner-mass-upload").hide();

    </script>

@stop
