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
                {{ empty($request->professional_id) ? __('english.ADD_PROFESSIONAL_INFO') : __('english.UPDATE_PROFESSIONAL_INFO') }}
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
        'id' => 'professionalInfoData',
        'files' => true,
    ]) !!}
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-5  control-label">{{ trans('english.COMPANY_NAME') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-7">
                        {{ Form::text('company_name', isset($existingData->company_name) ? $existingData->company_name : null, ['id' => 'companyName', 'class' => 'form-control', 'placeholder' => '']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('company_name') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.POSITION') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-7">
                        {{ Form::text('position', isset($existingData->position) ? $existingData->position : null, ['id' => 'position', 'class' => 'form-control', 'placeholder' => '']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('position') }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-5 control-label" for="fromDate">@lang('english.START_DATE'):<span
                            class="required"> *</span></label>
                    <div class="col-md-7">
                        <div class="input-group date datepicker">
                            {{ Form::text('start_date', isset($existingData->start_date) ? $existingData->start_date : null, ['id' => 'startDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                            <span class="input-group-btn">
                                <button class="btn default reset-date" type="button"
                                    remove="fromDate">
                                    <i class="fa fa-times"></i>
                                </button>
                                <button class="btn default date-set border-right-radius-3" type="button">
                                    <i class="fa fa-calendar"></i>
                                </button>
                            </span>
                        </div>
                        <span class="text-danger">{{ $errors->first('start_date') }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label col-md-5" for="toDate">@lang('english.END_DATE'):</label>
                    <div class="col-md-7">
                        <div class="input-group date datepicker">
                            {{ Form::text('end_date', isset($existingData->end_date) ? $existingData->end_date : null, ['id' => 'endDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                            <span class="input-group-btn">
                                <button class="btn default reset-date" type="button"
                                    remove="toDate">
                                    <i class="fa fa-times"></i>
                                </button>
                                <button class="btn default date-set border-right-radius-3" type="button">
                                    <i class="fa fa-calendar"></i>
                                </button>
                            </span>
                        </div>
                        <span
                            class="help-block text-danger">{{ $errors->first('end_date') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.JD_POSITION') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-7">
                        {{ Form::text('jd_position', isset($existingData->jd_position) ? $existingData->jd_position : null, ['id' => 'jdPosition', 'class' => 'form-control', 'placeholder' => '']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('jd_position') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.ACHIEVEMENTS') }}
                        :</label>
                    <div class="col-md-7">
                        {{ Form::text('achievement', isset($existingData->achievement) ? $existingData->achievement : null, ['id' => 'achievement', 'class' => 'form-control', 'placeholder' => '']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('achievement') }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.AWARDS') }}
                        :</label>
                    <div class="col-md-7">
                        {{ Form::text('awards', isset($existingData->awards) ? $existingData->awards : null, ['id' => 'awards', 'class' => 'form-control', 'placeholder' => '']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('awards') }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.SUCCESS_STORIES') }}
                        :</label>
                    <div class="col-md-7">
                        {{ Form::textarea('success_stories', isset($existingData->success_stories) ? $existingData->success_stories : null, ['id' => 'success_stories', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('success_stories') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <input type="hidden" name="member_id"
            value="{{ !empty($existingData->member_id) ? $existingData->member_id : $request->member_id }}"
            id="memberId" />
        <input type="hidden" name="professional_id"
            value="{{ !empty($existingData->id) ? $existingData->id : '' }}"
            id="professionalInfoId" />
    </div>
    {!! Form::close() !!}

    <div class="text-center modal-footer mt-2">
        <div class="col-md-offset-4 col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green saveProfessionalInfo submit-button"
                name="{!! $request->type == 'Create' ? __('english.SAVE') : __('english.UPDATE') !!}">
                <i class="fa fa-check"></i>
                {{ empty($request->professional_id) ? __('english.SAVE') : __('english.UPDATE') }}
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
