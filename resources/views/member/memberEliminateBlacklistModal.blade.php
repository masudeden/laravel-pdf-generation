<div class="modal-content user-details-modal-content member-customize-modal" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header margin-bottom-25">
        <div class="col-md-11">
            @if ($type == 1)
                <h4 class="modal-title">@lang('english.MEMBER') @lang('english.ELIMINATION') @lang('english.INFO')</h4>
            @elseif($type == 2)
                <h4 class="modal-title">@lang('english.MEMBER') @lang('english.BLACKLIST') @lang('english.INFO')</h4>
            @elseif($type == 3)
                <h4 class="modal-title">@lang('english.APPLICANT') @lang('english.BLACKLIST') @lang('english.INFO')</h4>
            @endif
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left" class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body">
        {!! Form::open([
            'url' => '#',
            'method' => 'POST',
            'class' => 'form-horizontal',
            'id' => 'eliminationBlacklistInfoForm',
            'files' => true,
        ]) !!}
        <div class="row">

            @if ($type == 1)
                <div class="form-group">
                    <label class="col-md-4  control-label">{{ trans('english.ELIMINATION_CRITERIA') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-6">
                        {{ Form::select('criteria_id', $memberEliminationCriteriaList, null, ['class' => 'form-control js-source-states', 'id' => 'criteria_id']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('criteria_id') }}</span>
                    </div>
                </div>
            @endif

            <div class="form-group">
                <label class="col-md-4 control-label" for="date">
                    @lang('english.DATE') @lang('english.OF')
                    @if ($type == 1)
                        @lang('english.ELIMINATION')
                    @else
                        @lang('english.BLACKLIST')
                    @endif
                    :<span class="text-danger">*</span>
                </label>
                <div class="col-md-6">
                    <div class="input-group date datepicker">
                        {{ Form::text('date', null, ['id' => 'fromDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                        <span class="input-group-btn">
                            <button class="btn default reset-date" type="button" remove="date">
                                <i class="fa fa-times"></i>
                            </button>
                            <button class="btn default date-set border-right-radius-3" type="button">
                                <i class="fa fa-calendar"></i>
                            </button>
                        </span>
                    </div>
                    <span class="text-danger">{{ $errors->first('date') }}</span>
                </div>
            </div>

            <div class="form-group">
                <label class="col-md-4 control-label">
                    @if ($type == 1)
                        @lang('english.REMARKS')
                    @else
                        @lang('english.CAUSE_OF') @lang('english.BLACKLIST')
                    @endif
                    :
                </label>
                <div class="col-md-6">
                    {{ Form::textarea('remarks', null, ['id' => 'remarks', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                    <span class="help-block text-danger">
                        {{ $errors->first('remarks') }}</span>
                </div>
            </div>

            <div class="form-group">
                <label class="control-label col-md-4" for="attachment">
                    @if ($type == 1)
                        @lang('english.APPROVED_DOCUMENT_OF_PROOF')
                    @else
                        @lang('english.EVIDENCE_OF_CAUSE_ATTACHMENT')
                    @endif
                    :
                </label>
                <div class="col-md-6">
                    <div class="fileinput fileinput-new" data-provides="fileinput">
                        <div class="input-group">
                            <div class="form-control uneditable-input input-fixed input-medium" data-trigger="fileinput"
                                style="width: 100%!important;">
                                <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                <span class="fileinput-filename"></span>
                            </div>
                            <span class="input-group-addon btn default btn-file">
                                <span class="fileinput-new"> @lang('english.SELECT_FILE') </span>
                                <span class="fileinput-exists"> @lang('english.CHANGE') </span>
                                {!! Form::file('attachment', null, ['id' => 'attachment', 'class' => 'form-control']) !!}

                            </span>
                            <a href="javascript:;" class="input-group-addon btn red fileinput-exists"
                                data-dismiss="fileinput"> @lang('english.REMOVE')</a>
                        </div>
                    </div>
                    <span class="help-block text-danger">
                        {{ $errors->first('attachment') }}</span>
                    <div class="clearfix margin-top-10">
                        <span class="label label-danger">@lang('english.NOTE')</span> @lang('english.ATTACHMENT_NOTE')
                    </div>
                </div>
            </div>

            <input type="hidden" name="member_id" value="{{ $memberId }}" id="memberId" />
            <input type="hidden" name="type" value="{{ $type }}" id="type" />

        </div>
        {!! Form::close() !!}
        <div class="form-actions mt-5">
            <div class="row">
                <div class="col-md-offset-5 col-md-7 col-xs-offset-4 col-xs-8 margin-top-10">
                    <button type="button"
                        class="btn btn-circle green eliminate-blacklist-info-save border-radius-10"><i class="fa fa-check"></i> @lang('english.PROCEED')</button>
                </div>
            </div>
        </div>
    </div>
    {{-- wave loader --}}
    @include('website.frontend.template.members.loaderWave')
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left" class="btn red pull-right tooltips border-radius-10"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')
        </button>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}" alt="featured Image" />
    </span>

</div>
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>

<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
</script>
