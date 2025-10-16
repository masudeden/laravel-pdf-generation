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
                {{ empty($request->edu_level_id) ? __('english.ADD_EDUCATIONAL_LEVEL') : __('english.UPDATE_EDUCATIONAL_LEVEL') }}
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
        'id' => 'educationalLevel',
        'files' => true,
    ]) !!}
    <div class="modal-body">
        <div class="form-group">
            <label class="col-md-4  control-label">{{ trans('english.ACADEMIC_LEVEL') }}
                :<span class="required"> *</span></label>
            <div class="col-md-7">
                {{ Form::select('academic_level_id', $academicLevelArr, isset($existingData->academic_level_id) ? $existingData->academic_level_id : null, ['class' => 'form-control js-source-states', 'id' => 'academicLevelId']) }}
                <span class="text-bold">
                    {{ !empty($existingData->academic_level_text) ? ' (From Excel: ' . $existingData->academic_level_text . ')' : '' }}</span>

                <span class="help-block text-danger">
                    {{ $errors->first('academic_level_id') }}</span>
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label">{{ trans('english.INSTITUTE_NAME') }}
                :<span class="required"> *</span></label>
            <div class="col-md-7">
                {{ Form::text('institute_name', isset($existingData->institute_name) ? $existingData->institute_name : null, ['id' => 'instName', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('institute_name') }}</span>
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4  control-label">{{ trans('english.DEPARTMENT') }}
                :<span class="required"> </span></label>
            <div class="col-md-7">
                {{ Form::text('department', isset($existingData->department) ? $existingData->department : null, ['id' => 'department', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('department') }}</span>
            </div>
        </div>

        <div class="form-group">
            <label class="col-md-4 control-label">{{ trans('english.YEAR') }}
                :<span class="required"> *</span></label>
            <div class="col-md-7">
                {{ Form::text('year', isset($existingData->year) ? $existingData->year : null, ['id' => 'year', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('center_id') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label">{{ trans('english.RESULT') }}
                :<span class="required"> *</span></label>
            <div class="col-md-7">
                {{ Form::text('result', isset($existingData->result) ? $existingData->result : null, ['id' => 'result', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('result') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="col-md-4 control-label">{{ trans('english.REMARKS') }}
                :</label>
            <div class="col-md-7">
                {{ Form::textarea('remarks', isset($existingData->remarks) ? $existingData->remarks : null, ['id' => 'remarks', 'class' => 'form-control', 'placeholder' => '', 'rows' => 2]) }}
                <span class="help-block text-danger">
                    {{ $errors->first('remarks') }}</span>
            </div>
        </div>
        <input type="hidden" name="member_id"
            value="{{ !empty($existingData->member_id) ? $existingData->member_id : $request->member_id }}"
            id="memberId" />
        <input type="hidden" name="edu_level_id" value="{{ !empty($existingData->id) ? $existingData->id : '' }}"
            id="eduLevelId" />
    </div>
    {!! Form::close() !!}


    <div class="text-center modal-footer mt-2">
        <div class="col-md-offset-4 col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left" class="btn red tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green submit-button" id="eduButtonSubmit" name="{!! $request->type == 'Create' ? __('english.SAVE') : __('english.UPDATE') !!}">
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
