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
                {{ empty($request->mfs_id) ? __('english.ADD_MFS_INFO') : __('english.UPDATE_MFS_INFO') }}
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
        'id' => 'mfsData',
        'files' => true,
    ]) !!}
    <div class="modal-body">
        <div class="row">
            <div class="col-md-12">
                <div class="form-group">
                    <label class="col-md-4 control-label">{{ trans('english.MFS_ACCOUNT_NO') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-6">
                        {{ Form::text('account_no', isset($existingData->account_no) ? $existingData->account_no : null, ['id' => 'account_no', 'class' => 'form-control', 'placeholder' => 'Enter mfs account no']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('account_no') }}</span>
                    </div>
                </div>


                <div class="form-group">
                    <label class="col-md-4  control-label">{{ trans('english.MFS_TYPE') }}
                        :<span class="required"> *</span></label>
                    <div class="col-md-6">
                        {{ Form::text('type', isset($existingData->type) ? $existingData->type : null, ['id' => 'type', 'class' => 'form-control', 'placeholder' => 'Enter mfs account type']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('type') }}</span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="col-md-4  control-label">{{ trans('english.MFS_OWNER') }}
                        :</label>
                    <div class="col-md-6">
                        {{ Form::text('owner', isset($existingData->owner) ? $existingData->owner : null, ['id' => 'owner', 'class' => 'form-control', 'placeholder' => 'Enter mfs account owner']) }}
                        <span class="help-block text-danger">
                            {{ $errors->first('owner') }}</span>
                    </div>
                </div>

            </div>

        </div>


        <input type="hidden" name="member_id"
            value="{{ !empty($existingData->member_id) ? $existingData->member_id : $request->member_id }}"
            id="memberId" />
        <input type="hidden" name="mfs_id"
            value="{{ !empty($existingData->id) ? $existingData->id : '' }}" id="mfsId" />
    </div>
    {!! Form::close() !!}
    <div class="text-center modal-footer mt-2">
        <div class="col-md-offset-4 col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left" class="btn red tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
            <button type="button" class="btn green submit-button" id="mfsButtonSubmit"
                name="{!! $request->type == 'Create' ? __('english.SAVE') : __('english.UPDATE') !!}">
                <i class="fa fa-check"></i>
                {{ empty($request->mfs_id) ? __('english.SAVE') : __('english.UPDATE') }}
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
