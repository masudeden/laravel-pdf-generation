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
                            <i class="fa fa-user"></i>{{ trans('english.CREATE_NEW') }} {{ trans('english.MEMBER') }}
                            (@lang('english.NID') @lang('english.VERIFICATION'))
                            {{ isset($ansarType[request('ansar_type')]) ? ' (' . $ansarType[request('ansar_type')] . ')' : '' }}
                        </div>
                        <div class="tools">
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => '#', 'files' => true, 'class' => 'form-horizontal', 'id' => 'vdpMemberCreateForm']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.NID_NO') }} :
                                            <span class="required"> *</span>
                                        </label>
                                        <div class="col-md-8">
                                            {{ Form::text('nid_no', old('nid_no'), ['id' => 'nidNo', 'class' => 'form-control integer-only', 'placeholder' => 'Enter Valid NID Number']) }}
                                            <span class="help-block text-danger"> {{ $errors->first('nid_no') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label" for="dob">@lang('english.DATE_OF_BIRTH') :<span
                                                class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group date datepicker">
                                                {{ Form::text('date_of_birth', old('date_of_birth'), ['id' => 'dob', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                                                <span class="input-group-btn">
                                                    <button class="btn default reset-date" type="button" remove="dob">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                    <button class="btn default date-set border-right-radius-3" type="button">
                                                        <i class="fa fa-calendar"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('date_of_birth') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-3 col-md-6 col-xs-offset-2 col-xs-9">
                                    <button type="button" id="vdpMemberNidVerify"
                                        class="btn btn-circle green">@lang('english.VERIFY_AND_PROCEED') <i class='fa fa-arrow-right'></i> </button>
                                    <a
                                        href="{{ URL::to('member/create/nid-verify-page' . Helper::queryPageStr($qpArr)) }}">
                                        <button type="button" class="btn btn-circle grey-salsa btn-outline">Cancel</button>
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

    <script type="text/javascript">
        $(document).on("click", "#vdpMemberNidVerify", function() {

            // Gather form data
            var formData = new FormData($('#vdpMemberCreateForm')[0]);

            $.ajax({
                url: "{{ URL::to('member/create/nid-verification') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content')
                },
                type: "POST",
                datatype: 'json',
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                    $('#vdpMemberNidVerify').prop("disabled", true);
                },
                success: function(res) {
                    App.unblockUI();

                    toastr.success(res.data, res.message, options);

                    window.location.href =
                        "{{ URL::to('member/create?vdp=create') }}";
                },
                error: function(jqXhr, ajaxOptions, thrownError) {

                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value +
                                '</li> ';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }

                    App.unblockUI();
                    $('#vdpMemberNidVerify').prop("disabled", false);
                }
            });


        });
    </script>
@stop
