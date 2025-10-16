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
                {{ empty($existingData) ? __('english.ADD_MEMBER_VERIFICATION_INFO') : __('english.UPDATE_MEMBER_VERIFICATION_INFO') }}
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
        'class' => 'form-horizontal form-row-seperated',
        'id' => 'otherInfoData',
        'files' => true,
    ]) !!}

    <div class="modal-body">
        <div class="form-group">
            <label class="col-md-4 control-label" for="memberReligionId">@lang('english.RELIGION'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::select('religion_id', $religionArr, isset($existingData->religion_id) ? $existingData->religion_id : null, ['class' => 'form-control js-source-states', 'id' => 'memberReligionId']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('religion_id') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="verification_date">@lang('english.VERIFICATION_DATE'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                <div class="input-group date datepicker">
                    {{ Form::text('verification_date', isset($existingData->verification_date) ? $existingData->verification_date : null, ['id' => 'fromDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button"
                            remove="verification_date">
                            <i class="fa fa-times"></i>
                        </button>
                        <button class="btn default date-set border-right-radius-3" type="button">
                            <i class="fa fa-calendar"></i>
                        </button>
                    </span>
                </div>
                <span class="text-danger">{{ $errors->first('verification_date') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="expiry_date">@lang('english.EXPIRY_DATE'):</label>
            <div class="col-md-6">
                <div class="input-group date datepicker">
                    {{ Form::text('expiry_date', isset($existingData->expiry_date) ? $existingData->expiry_date : null, ['id' => 'toDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button" remove="expiry_date">
                            <i class="fa fa-times"></i>
                        </button>
                        <button class="btn default date-set border-right-radius-3" type="button">
                            <i class="fa fa-calendar"></i>
                        </button>
                    </span>
                </div>
                <span class="help-block text-danger">{{ $errors->first('expiry_date') }}</span>

            </div>
        </div>

        <div class="form-group">
            <label class="control-label col-md-4" for="studentProfile">@lang('english.ATTACHMENT')
                :</label>
            <div class="col-md-6">
                <div class="fileinput fileinput-new" data-provides="fileinput">
                    <div class="input-group">
                        <div class="form-control uneditable-input input-fixed input-medium"
                            data-trigger="fileinput" style="width: 100%!important;">
                            <i class="fa fa-file fileinput-exists"></i>&nbsp;
                            <span
                                class="fileinput-filename">{{ !empty($existingData->attachment) ? $existingData->attachment : '' }}</span>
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


        <div class="form-group">
            <label class="col-md-4 control-label" for="remarks">@lang('english.REMARKS'):</label>
            <div class="col-md-6">
                {{ Form::textarea('remarks', isset($existingData->remarks) ? $existingData->remarks : null, ['id' => 'remarks', 'class' => 'form-control', 'placeholder' => '', 'rows' => 4, 'cols' => 54]) }}
                <span class="help-block text-danger">
                    {{ $errors->first('remarks') }}</span>
            </div>
        </div>
        <input type="hidden" name="member_id"
            value="{{ !empty($existingData->member_id) ? $existingData->member_id : $request->member_id }}"
            id="memberId" />
        <input type="hidden" name="info_id"
            value="{{ !empty($existingData->id) ? $existingData->id : '' }}" id="infoId" />
    </div>
    <div class=" text-center modal-footer">
        <div class="col-md-offset-3 col-md-6">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green submit-button" id="otherInfoButtonSubmit"><i
                    class="fa fa-check"></i>
                {!! empty($existingData->id) ? __('english.SAVE') : __('english.UPDATE') !!}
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
    {!! Form::close() !!}

</div>
<script src="{{ asset('public/assets/global/scripts/app.min.js') }}" type="text/javascript">
</script>
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
</script>
