<div class="modal-content user-details-modal-content" id="modal-content">
    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}"
            alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header margin-bottom-25">
        <div class="col-md-11">
            <h4 class="modal-title">
                {{ empty($request->training_info_id) ? __('english.ADD_TRAINING_INFO') : __('english.UPDATE_TRAINING_INFO') }}
            </h4>
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    {!! Form::open([
        'url' => '#',
        'method' => 'POST',
        'class' => 'form-horizontal',
        'id' => 'trainingInfoData',
        'files' => true,
    ]) !!}
    <div class="modal-body">
        <div class="form-group">
            <label class="col-md-3  control-label">{{ trans('english.TRAINING') }}
                :<span class="required"> *</span></label>
            <div class="col-md-7">
                {{ Form::select('training_id', $trainingArr, isset($existingData->training_id) ? $existingData->training_id : null, ['class' => 'form-control js-source-states', 'id' => 'trainingId']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('training_id') }}</span>
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-3 control-label" for="startDate">@lang('english.START_DATE'):<span class="required"> *</span></label>
            <div class="col-md-7">
                <div class="input-group date datepicker">
                    {{ Form::text('training_start_date', isset($existingData->training_start_date) ? $existingData->training_start_date : null, ['id' => 'fromDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button" remove="startDate">
                            <i class="fa fa-times"></i>
                        </button>
                        <button class="btn default date-set border-right-radius-3" type="button">
                            <i class="fa fa-calendar"></i>
                        </button>
                    </span>
                </div>
                <span class="text-danger">{{ $errors->first('training_start_date') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-3" for="endDate">@lang('english.TO_DATE'): <span class="required"> *</span></label>
            <div class="col-md-7">
                <div class="input-group date datepicker">
                    {{ Form::text('training_end_date', isset($existingData->training_end_date) ? $existingData->training_end_date : null, ['id' => 'endDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button" remove="endDate">
                            <i class="fa fa-times"></i>
                        </button>
                        <button class="btn default date-set border-right-radius-3" type="button">
                            <i class="fa fa-calendar"></i>
                        </button>
                    </span>
                </div>
                <span class="help-block text-danger">{{ $errors->first('training_end_date') }}</span>

            </div>
        </div>

        <div class="form-group">
            <label class="col-md-3 control-label">{{ trans('english.CENTER') }}
                :<span class="required"> *</span></label>
            <div class="col-md-7">
                {{ Form::text('center', isset($existingData->center) ? $existingData->center : null, ['class' => 'form-control', 'id' => 'centerId']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('center') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label">{{ trans('english.DESIGNATION') }}
                :</label>
            <div class="col-md-7">
                {{ Form::select('designation_id', $designationList, isset($existingData->designation_id) ? $existingData->designation_id : null, ['class' => 'form-control js-source-states', 'id' => 'designationId']) }}
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label">{{ trans('english.CERTIFICATE_NO') }}
                :<span class="required"> *</span></label>
            <div class="col-md-7">
                {{ Form::text('certificate_no', isset($existingData->certificate_no) ? $existingData->certificate_no : null, ['id' => 'certificateNo', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('certificate_no') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-3 control-label">{{ trans('english.DESCRIPTION') }}
                :</label>
            <div class="col-md-7">
                {{ Form::textarea('description', isset($existingData->description) ? $existingData->description : null, ['id' => 'description', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                <span class="help-block text-danger">
                    {{ $errors->first('description') }}</span>
            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-3" for="studentProfile">@lang('english.ATTACHMENT')
                :</label>
            <div class="col-md-5">
                <div class="fileinput fileinput-new" data-provides="fileinput">
                    <div class="input-group">
                        <div class="form-control uneditable-input input-fixed input-medium"
                            data-trigger="fileinput" style="width: 100%!important;">
                            <i class="fa fa-file fileinput-exists"></i>&nbsp;
                            <span
                                class="fileinput-filename">{{ !empty($existingData->attachment) ? basename($existingData->attachment) : '' }}</span>
                        </div>
                        <span class="input-group-addon btn default btn-file">
                            <span class="fileinput-new"> @lang('english.SELECT_FILE') </span>
                            <span class="fileinput-exists"> @lang('english.CHANGE') </span>
                            {!! Form::file('attachment', null, ['id' => 'attachment', 'class' => 'form-control']) !!}
                            @if (!empty($existingData->attachment))
                                {!! Form::hidden(
                                    'attachment',
                                    !empty($existingData->attachment) ? $existingData->attachment : null,
                                ) !!}
                            @endif
                        </span>
                        @if (!empty($existingData->attachment))
                                <a href="javascript:;" class="input-group-addon btn red"
                                    data-dismiss="fileinput"> @lang('english.REMOVE')</a>
                            @else
                                <a href="javascript:;"
                                    class="input-group-addon btn red fileinput-exists"
                                    data-dismiss="fileinput"> @lang('english.REMOVE')</a>
                            @endif
                    </div>
                </div>
                <span class="help-block text-danger">
                    {{ $errors->first('attachment') }}</span>
                <div class="clearfix margin-top-10">
                    <span class="label label-danger">@lang('english.NOTE')</span> @lang('english.ATTACHMENT_NOTE')
                </div>
            </div>
        </div>

        <input type="hidden" name="member_id"
            value="{{ !empty($existingData->member_id) ? $existingData->member_id : $request->member_id }}"
            id="memberId" />
        <input type="hidden" name="training_info_id"
            value="{{ !empty($existingData->id) ? $existingData->id : '' }}" id="trainingInfoId" />
    </div>
    {!! Form::close() !!}

    <div class="text-center modal-footer mt-2">
        <div class="col-md-offset-4 col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green getTrainingInfo submit-button" name="{!! $request->type == 'Create' ? __('english.SAVE') : __('english.UPDATE') !!}">
                <i class="fa fa-check"></i>
                {{ empty($request->training_info_id) ? __('english.SAVE') : __('english.UPDATE') }}
            </button>
        </div>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}"
            alt="featured Image" />
    </span>

</div>

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
        $(".js-source-states").select2();
    });
</script>
