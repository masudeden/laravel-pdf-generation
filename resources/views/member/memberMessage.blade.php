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
            @if (!$batchConfirmation)
                @if ($data->member_status_id == 2)
                    <h4 class="modal-title">@lang('english.PROCEED_TO_INTERNAL_VERIFICATION')</h4>
                @elseif($data->member_status_id == 3)
                    <h4 class="modal-title">@lang('english.CONFIRM_PENDING_MEMBER')
                    </h4>
                @endif
            @else
                <h4 class="modal-title">@lang('english.PROCEED_TO_THE_NEXT_STAGE')</h4>
            @endif
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">
        <div class="row user-details-container">
            <div class="col-md-8">

                <input type="hidden" name="member_id" id="internalMemberId"
                    value="{{ !$batchConfirmation ? $data->id : json_encode($memberIds) }}">
                <input type="hidden" name="member_status_id" id="internalStatusId"
                    value="{{ !$batchConfirmation ? $data->member_status_id : $memberStatusId }}">
                <input type="hidden" name="batch_confirmation" id="batchConfirmation"
                    value="{{ !$batchConfirmation ? null : $batchConfirmation }}">

                <div class="mb-5">
                    <label for="message" class="form-label">{{ trans('english.MESSAGE') }}:</label>
                    {{ Form::textarea('message', Request::get('message'), ['id' => 'message', 'class' => 'form-control', 'placeholder' => '', 'rows' => 4]) }}
                </div>

                <div class="mt-5">
                    <div class="col-md-2 col-xs-2">
                        <div class="md-checkbox has-success" style="margin: 0 15px">
                            {!! Form::checkbox('internal-message', 1, null, [
                                'id' => 'sendInternalMessage',
                                'class' => 'md-check',
                            ]) !!}
                            <label for="sendInternalMessage">
                                <span class="inc"></span>
                                <span class="check mark-caheck"></span>
                                <span class="box mark-caheck"></span>
                            </label>
                        </div>
                    </div>
                    <label class="control-label col-md-10 col-xs-10"
                        for="sendInternalMessage">@lang('english.CHECK_HERE_FOR_SEND_MESSAGE')
                </div>
            </div>
        </div>
        <div class="form-actions">
            <div class="row">
                @if (!$batchConfirmation)
                    <div class="col-md-offset-4 col-md-8 col-xs-offset-3 col-xs-9 margin-top-10">
                        <button type="button"
                            class="btn btn-circle green send-internal-message submit-button"><i
                                class="fa fa-check"></i> @lang('english.YES_AND_PROCEED')</button>
                    </div>
                @else
                    <div class="col-md-offset-4 col-md-8 col-xs-offset-3 col-xs-9 margin-top-10">
                        <button type="button"
                            class="btn btn-circle green send-internal-message submit-button"><i
                                class="fa fa-check"></i> @lang('english.YES_AND_PROCEED')</button>
                    </div>
                @endif
            </div>
        </div>
        {{-- wave loader --}}
        @include('website.frontend.template.members.loaderWave')
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')
        </button>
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

<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
</script>
