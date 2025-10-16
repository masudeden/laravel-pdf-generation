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
                {{ empty($existingData) ? __('english.ADD_FAMILY_MEMBER') : __('english.UPDATE_FAMILY_MEMBER') }}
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
        'id' => 'memberInformation',
        'files' => true,
    ]) !!}

    <div class="modal-body">
        <div class="form-group">
            <label class="col-md-4 control-label" for="relation_family_id">@lang('english.RELATION'):<span
                    class="text-danger">*</span></label>
            <div class="col-md-6">
                {{ Form::select('relation_family_id', $familyRelationArr, isset($existingData->relation_family_id) ? $existingData->relation_family_id : null, ['class' => 'form-control js-source-states', 'id' => 'relationFamilyId']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('relation_family_id') }}</span>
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
            <label class="col-md-4 control-label" for="age">@lang('english.AGE'):</label>
            <div class="col-md-6">
                {{ Form::text('age', isset($existingData->age) ? $existingData->age : null, ['id' => 'age', 'class' => 'form-control', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('age') }}</span>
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
            <label class="col-md-4 control-label" for="mobile">@lang('english.MOBILE'):</label>
            <div class="col-md-6">
                {{ Form::text('mobile', isset($existingData->mobile) ? $existingData->mobile : null, ['id' => 'mobile', 'class' => 'form-control integer-only', 'placeholder' => '']) }}
                <span class="help-block text-danger">
                    {{ $errors->first('mobile') }}</span>
            </div>
        </div>
        <div class="form-group">
            <label class="control-label col-md-4" for="nomineeId">@lang('english.NOMINEE')
                :</label>
            <div class="col-md-8 nominee">
                <div class="md-checkbox" style="margin: 0 15px">
                    {!! Form::checkbox('nominee', 1, isset($existingData) && $existingData->nominee == 1 ?? null, [
                        'id' => 'nomineeId',
                        'class' => 'md-check',
                    ]) !!}
                    <label for="nomineeId">
                        <span class="inc"></span>
                        <span class="check mark-caheck"></span>
                        <span class="box mark-caheck"></span>
                    </label>
                </div>
            </div>
        </div>


        @if ( isset($existingData) && $existingData->nominee == 1)
            <div class="form-group percentage-section exists">
                <label class="col-md-4 control-label" for="percentage">@lang('english.PERCENTAGE') @lang('english.PERCENTAGE_ICON'):</label>
                <div class="col-md-6">
                    {{ Form::text('percentage', isset($existingData->percentage) ? $existingData->percentage : null, ['id' => 'percentage', 'class' => 'form-control integer-only', 'placeholder' => '']) }}
                    <span class="help-block text-danger">
                        {{ $errors->first('percentage') }}</span>
                </div>
            </div>
        @else
            <div class="form-group percentage-section">
                <label class="col-md-4 control-label" for="percentage">@lang('english.PERCENTAGE') @lang('english.PERCENTAGE_ICON'):</label>
                <div class="col-md-6">
                    {{ Form::text('percentage', null, ['id' => 'percentage', 'class' => 'form-control integer-only', 'placeholder' => '']) }}
                    <span class="help-block text-danger">
                        {{ $errors->first('percentage') }}</span>
                </div>
            </div>
        @endif
        <input type="hidden" name="member_id"
            value="{{ !empty($existingData->member_id) ? $existingData->member_id : $request->member_id }}"
            id="memberId" />
        <input type="hidden" name="info_id" value="{{ !empty($existingData->id) ? $existingData->id : '' }}"
            id="infoId" />

        <div class=" text-center modal-footer">
            <div class="col-md-offset-3 col-md-6">
                <button type="button" data-dismiss="modal" data-placement="left" class="btn red tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
                <button type="button" class="btn green submit-button" id="familyMemberButtonSubmit"><i class="fa fa-check"></i>
                    {!! empty($existingData->id) ? __('english.SAVE') : __('english.UPDATE') !!}
                </button>
            </div>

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

        $("#nomineeId").on("click", function() {
            $(".percentage-section").toggle(this.checked);
        });

    });
</script>
