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
                {{ empty($existingData) ? __('english.ADD_FAMILY_INFO') : __('english.UPDATE_FAMILY_INFO') }}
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
        'class' => 'form-horizontal',
        'id' => 'familyGeneralInfoData',
        'files' => true,
    ]) !!}

    <div class="modal-body">
        <div class="form-group">
            <label class="col-md-4 control-label" for="residenceId">@lang('english.FAMILY_TYPE'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::select('family_type', $residenceArr, isset($existingData->family_type) ? $existingData->family_type : null, ['class' => 'form-control js-source-states', 'id' => 'familyTypeId']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('family_type') }}</span>

            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="activitiesId">@lang('english.SOCIAL_CULTURAL_SERVICE_ORIENTED_ACTIVITIES'):</label>
            <div class="col-md-6">
                {{ Form::text('activities', isset($existingData->activities) ? $existingData->activities : null, ['id' => 'activities', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('activities') }}</span>

            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="other">@lang('english.OTHER'):</label>
            <div class="col-md-6">
                {{ Form::text('other', isset($existingData->other) ? $existingData->other : null, ['id' => 'other', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('other') }}</span>
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label" for="civilCaseCatId">@lang('english.CIVIL_CASE_CATEGORY'):</label>
            <div class="col-md-6">
                {{ Form::select('civil_case_cat_id', $civilCaseCatArr, isset($existingData->civil_case_cat_id) ? $existingData->civil_case_cat_id : null, ['class' => 'form-control js-source-states', 'id' => 'civilCaseCatId']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('civil_case_cat_id') }}
                </span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="section">@lang('english.SECTION'):</label>
            <div class="col-md-6">
                {{ Form::text('section', isset($existingData->section) ? $existingData->section : null, ['id' => 'section', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('section') }}</span>

            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label" for="description">@lang('english.DESCRIPTION'):</label>
            <div class="col-md-6">
                {{ Form::textarea('description', isset($existingData->description) ? $existingData->description : null, ['id' => 'description', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                <span class="help-block text-danger">
                    {{ $errors->first('description') }}</span>
            </div>
        </div>

        <input type="hidden" name="member_id"
            value="{{ !empty($existingData->member_id) ? $existingData->member_id : $request->member_id }}"
            id="memberId" />

        <input type="hidden" name="info_id" value="{{ !empty($existingData->id) ? $existingData->id : '' }}"
            id="eduLevelId" />
    </div>


    <div class="text-center modal-footer mt-2">
        <div class="col-md-offset-4 col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left" class="btn red tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green submit-button" id="generalButtonSubmit" name="{!! $request->type == 'Create' ? __('english.SAVE') : __('english.UPDATE') !!}">
                <i class="fa fa-check"></i>
                {{ empty($request->info_id) ? __('english.SAVE') : __('english.UPDATE') }}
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

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
</script>
