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
                {{ empty($request->internal_verification_id) ? __('english.ADD_PERSONAL_INFO') : __('english.UPDATE_PERSONAL_INFO') }}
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
        'id' => 'internalVerificationData',
        'files' => true,
    ]) !!}
    <div class="modal-body">
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-4 control-label">{{ trans('english.HEIGHT') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-4">
                        {{ Form::text('height_ft', isset($existingData->height_ft) ? $existingData->height_ft : null, ['id' => 'heightFt', 'class' => 'form-control integer-only', 'placeholder' => 'feet']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('height_ft') }}</span>
                    </div>
                    <div class="col-md-4">
                        {{ Form::text('height_inch', isset($existingData->height_inch) ? $existingData->height_inch : null, ['id' => 'heightInch', 'class' => 'form-control integer-only', 'placeholder' => 'inch']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('height_inch') }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-4 control-label">{{ trans('english.WEIGHT_KG') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-8">
                        {{ Form::text('weight', isset($existingData->weight) ? $existingData->weight : null, ['id' => 'weight', 'class' => 'form-control integer-only', 'placeholder' => 'Enter weight in kg']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('weight') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">{{ trans('english.CHEST') }} {{ trans('english.CM') }}
                        :</label>
                    <div class="col-md-8">
                        {{ Form::text('chest', isset($existingData->chest) ? $existingData->chest : null, ['id' => 'chest', 'class' => 'form-control integer-only', 'placeholder' => 'e.g.,35-36 (normal size-extended size)']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('chest') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4  control-label">{{ trans('english.DOB_CERTIFICATE_NO') }}
                        :</label>
                    <div class="col-md-8">
                        {{ Form::text('dob_certificate_no', isset($existingData->dob_certificate_no) ? $existingData->dob_certificate_no : null, ['id' => 'dobCertificateNo', 'class' => 'form-control integer-only', 'placeholder' => 'Date of birth certificate no.']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('dob_certificate_no') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label" for="maritalStatus">@lang('english.MARITAL_STATUS'):<span
                            class="text-danger">*</span></label>
                    <div class="col-md-8">
                        {{ Form::select('marital_status', $maritalStatusArr, isset($existingData->marital_status) ? $existingData->marital_status : null, ['class' => 'form-control js-source-states', 'id' => 'maritalStatus']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('marital_status') }}
                        </span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4  control-label">{{ trans('english.SPOUSE_NAME') }}
                        :</label>
                    <div class="col-md-8">
                        {{ Form::text('spouse_name', isset($existingData->spouse_name) ? $existingData->spouse_name : null, ['id' => 'spouseName', 'class' => 'form-control', 'placeholder' => 'Enter Spouse name']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('spouse_name') }}</span>
                    </div>
                </div>

                @if (request()->type != "ansar")
                    <div class="form-group">
                        <label class="col-md-4  control-label">{{ trans('english.BLOOD_GROUP_NID') }}
                            :</label>
                        <div class="col-md-8">
                            <div class="control-label"> <span class="form-control text-left">
                                    {{ isset($existingData->blood_group_nid) ? $existingData->blood_group_nid : null }}
                                </span></div>
                        </div>
                    </div>
                @endif

                <div class="form-group">
                    <label class="col-md-4 control-label" for="maritalStatus">@lang('english.BLOOD_GROUP'):<span
                            class="text-danger">*</span></label>
                    <div class="col-md-8">
                        {{ Form::select('blood_group', $bloodGroupArr, isset($existingData->blood_group) ? $existingData->blood_group : null, ['class' => 'form-control js-source-states', 'id' => 'bloodGroup']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('blood_group') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">{{ trans('english.EYE_COLOUR') }}
                        :</label>
                    <div class="col-md-8">
                        {{ Form::text('eye_colour', isset($existingData->eye_colour) ? $existingData->eye_colour : null, ['id' => 'eyeColour', 'class' => 'form-control', 'placeholder' => 'Enter Eye Colour']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('eye_colour') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4 control-label">{{ trans('english.SKIN_COLOUR') }}
                        :</label>
                    <div class="col-md-8">
                        {{ Form::text('skin_colour', isset($existingData->skin_colour) ? $existingData->skin_colour : null, ['id' => 'skinColour', 'class' => 'form-control', 'placeholder' => 'Enter Skin Colour']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('skin_colour') }}</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.PROVIDED_INFORMATION') }}
                        :<span class="required"> </span></label>
                    <div class="col-md-7">
                        {{ Form::textarea('provided_information', isset($existingData->provided_information) ? $existingData->provided_information : null, ['id' => 'providedInformation', 'class' => 'form-control', 'placeholder' => 'Enter Provided Information', 'rows' => 2]) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('provided_information') }}</span>
                    </div>
                </div>
                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.RESIDENCE_INFORMATION') }}
                        :</label>
                    <div class="col-md-7">
                        {{ Form::textarea('residence_information', isset($existingData->residence_information) ? $existingData->residence_information : null, ['id' => 'residenceInformation', 'class' => 'form-control', 'placeholder' => 'Enter Residence Information', 'rows' => 2]) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('residence_information') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.LONG_TERM_SICKNESS') }}
                        :<span class="required"> </span></label>
                    <div class="col-md-7">
                        {{ Form::textarea('health_status', isset($existingData->health_status) ? $existingData->health_status : null, ['id' => 'healthStatus', 'class' => 'form-control', 'placeholder' => 'Enter Health Status', 'rows' => 2]) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('health_status') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.IDENTIFICATION_MARK') }}
                        :<span class="required"> </span></label>
                    <div class="col-md-7">
                        {{ Form::textarea('identification_mark', isset($existingData->identification_mark) ? $existingData->identification_mark : null, ['id' => 'identificationMark', 'class' => 'form-control', 'placeholder' => 'Enter Identification Mark', 'rows' => 2]) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('identification_mark') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.SPECIFIC_SKILLS') }}
                        :</label>
                    <div class="col-md-7">
                        {{ Form::textarea('specific_skill', isset($existingData->specific_skill) ? $existingData->specific_skill : null, ['id' => 'specificSkill', 'class' => 'form-control', 'placeholder' => 'Enter Specific Skill', 'rows' => 2]) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('specific_skill') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-5 control-label">{{ trans('english.OTHER_INFORMATION') }}
                        :</label>
                    <div class="col-md-7">
                        {{ Form::textarea('other_information', isset($existingData->other_information) ? $existingData->other_information : null, ['id' => 'otherInformation', 'class' => 'form-control', 'placeholder' => 'Enter Other Information', 'rows' => 2]) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('other_information') }}</span>
                    </div>
                </div>
            </div>
        </div>


        <input type="hidden" name="member_id"
            value="{{ !empty($existingData->member_id) ? $existingData->member_id : $request->member_id }}"
            id="memberId" />
        <input type="hidden" name="internal_verification_id"
            value="{{ !empty($existingData->id) ? $existingData->id : '' }}" id="eduLevelId" />
    </div>
    {!! Form::close() !!}
    <div class="text-center modal-footer mt-2">
        <div class="col-md-offset-4 col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left" class="btn red tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green submit-button" id="internalVerificationButtonSubmit"
                name="{!! $request->type == 'Create' ? __('english.SAVE') : __('english.UPDATE') !!}">
                <i class="fa fa-check"></i>
                {{ empty($request->edu_level_id) ? __('english.SAVE') : __('english.UPDATE') }}
            </button>
        </div>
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
