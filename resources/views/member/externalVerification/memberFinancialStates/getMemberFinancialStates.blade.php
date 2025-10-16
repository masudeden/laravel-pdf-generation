<div class="modal-content user-details-modal-content" id="modal-content">
    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>
    <div class="modal-header clone-modal-header margin-bottom-25">
        <div class="col-md-11">
            <h4 class="modal-title">
                {{ empty($existingData) ? __('english.ADD_FINANCIAL_STATES') : __('english.UPDATE_FINANCIAL_STATES') }}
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
        'id' => 'relativesFinancialStatesInfo',
        'files' => true,
    ]) !!}

    <div class="modal-body">
        <div class="form-group">
            <label class="col-md-4 control-label" for="relationRelativesId">@lang('english.RELATION'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::select('family_relation_id', $relativesArr, isset($existingData->family_relation_id) ? $existingData->family_relation_id : null, ['class' => 'form-control js-source-states', 'id' => 'relationRelativesId']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('family_relation_id') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="name">@lang('english.NAME'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::text('name', isset($existingData->name) ? $existingData->name : null, ['id' => 'name', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('name') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="professionId">@lang('english.PROFESSION'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::select('profession_id', $professionArr, isset($existingData->profession_id) ? $existingData->profession_id : null, ['class' => 'form-control js-source-states', 'id' => 'professionId']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('profession_id') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="natureOfBusiness">@lang('english.NATURE_OF_BUSINESS'):</label>
            <div class="col-md-6">
                {{ Form::text('nature_of_business', isset($existingData->nature_of_business) ? $existingData->nature_of_business : null, ['id' => 'natureOfBusiness', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('nature_of_business') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="monthlyIncome">@lang('english.MONTHLY_INCOME'):</label>
            <div class="col-md-6">
                {{ Form::text('monthly_income', isset($existingData->monthly_income) ? $existingData->monthly_income : null, ['id' => 'monthlyIncome', 'class' => 'form-control integer-only', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('monthly_income') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="mobile">@lang('english.MOBILE'):</label>
            <div class="col-md-6">
                {{ Form::text('mobile', isset($existingData->mobile) ? $existingData->mobile : null, ['id' => 'mobile', 'class' => 'form-control integer-only', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('mobile') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="remarks">@lang('english.REMARKS'):</label>
            <div class="col-md-6">
                {{ Form::textarea('remarks', isset($existingData->remarks) ? $existingData->remarks : null, ['id' => 'remarks', 'class' => 'form-control', 'placeholder' => '', 'rows' => 3]) }}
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
    <div class=" text-center modal-footer">
        <div class="col-md-offset-3 col-md-6">
            <button type="button" data-dismiss="modal" data-placement="left" class="btn red tooltips border-radius-10"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green submit-button" id="memberFinancialStatesButtonSubmit"><i class="fa fa-check"></i>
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




<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
</script>
