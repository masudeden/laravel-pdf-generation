<div class="modal-content user-details-modal-content" id="modal-content">
    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>
    <div class="modal-header clone-modal-header margin-bottom-25">
        <div class="col-md-11">
            <h4 class="modal-title" style="margin-left: 10%">
                {{ empty($existingData) ? __('english.ADD_POLITICAL_STATUS') : __('english.UPDATE_POLITICAL_STATUS') }}
            </h4>
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left" class="btn red pull-right tooltips border-radius-10"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>

    {!! Form::open([
        'url' => '#',
        'method' => 'POST',
        'class' => 'form-horizontal form-row-seperated',
        'id' => 'memberPoliticalStatus',
        'files' => true,
    ]) !!}

    <div class="modal-body">
        <div class="form-group">
            <label class="col-md-4 control-label" for="partyName">@lang('english.POLITICAL_PARTY_NAME'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::text('political_party_name', isset($existingData->political_party_name) ? $existingData->political_party_name : null, ['id' => 'politicalPartyName', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('political_party_name') }}</span>

            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="year">@lang('english.YEAR'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::select('year', $yearArr, isset($existingData->year) ? $existingData->year : null, ['class' => 'form-control js-source-states', 'id' => 'year']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('year') }}</span>

            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="designation">@lang('english.APPOINTMENT')/@lang('english.DESIGNATION'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::text('designation', isset($existingData->designation) ? $existingData->designation : null, ['id' => 'designation', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('designation') }}</span>

            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="fromDate">@lang('english.FROM_DATE'):</label>
            <div class="col-md-6">
                <div class="input-group date datepicker">
                    {{ Form::text('from_date', isset($existingData->from_date) ? $existingData->from_date : null, ['id' => 'fromDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button" remove="fromDate">
                            <i class="fa fa-times"></i>
                        </button>
                        <button class="btn default date-set border-right-radius-3" type="button">
                            <i class="fa fa-calendar"></i>
                        </button>
                    </span>
                </div>
                <span class="text-danger">{{ $errors->first('from_date') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="toDate">@lang('english.TO_DATE'):</label>
            <div class="col-md-6">
                <div class="input-group date datepicker">
                    {{ Form::text('to_date', isset($existingData->to_date) ? $existingData->to_date : null, ['id' => 'toDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                    <span class="input-group-btn">
                        <button class="btn default reset-date" type="button" remove="toDate">
                            <i class="fa fa-times"></i>
                        </button>
                        <button class="btn default date-set border-right-radius-3" type="button">
                            <i class="fa fa-calendar"></i>
                        </button>
                    </span>
                </div>
                <span class="help-block text-danger">{{ $errors->first('to_date') }}</span>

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
        <input type="hidden" name="info_id" value="{{ !empty($existingData->id) ? $existingData->id : '' }}"
            id="infoId" />
    </div>
    <div class="text-center modal-footer">
        <div class="col-md-offset-3 col-md-6">
            <button type="button" data-dismiss="modal" data-placement="left" class="btn red tooltips border-radius-10"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green submit-button" id="memberPoliticalStatusButtonSubmit"><i class="fa fa-check"></i>
                {!! empty($existingData->id) ? __('english.SAVE') : __('english.UPDATE') !!}
            </button>
        </div>
    </div>

    {!! Form::close() !!}

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}" alt="featured Image" />
    </span>


</div>


<script src="{{ asset('public/assets/global/scripts/app.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>

<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
</script>
