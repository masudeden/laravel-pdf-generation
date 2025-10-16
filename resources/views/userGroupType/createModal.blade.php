<div class="modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}"
            alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-7 text-right">
            <h4 class="modal-title">@lang('english.CREATE') @lang('english.USER_GROUP_TYPE')&nbsp;
            </h4>
        </div>
        <div class="col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body create-modal">
        <!-- BEGIN FORM-->
        {{ Form::open(['role' => 'form', 'files' => true, 'class' => 'form-horizontal', 'id' => 'createForm']) }}
        @csrf
        <div class="form-body">
            <div class="row">
                <div class="col-md-offset-2 col-md-6">
                    <div class="form-group">
                        <label class="col-md-4 control-label">{{ trans('english.NAME') }} :<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::text('name', Request::get('name'), ['id' => 'name', 'class' => 'form-control', 'placeholder' => '']) }}
                            <span class="help-block text-danger">
                                {{ $errors->first('name') }}</span>
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="col-md-4 control-label">{{ trans('english.ORDER') }} :<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {!! Form::select('order', $orderList, $lastOrderNumber, [
                                'class' => 'form-control js-source-states',
                                'id' => 'order',
                            ]) !!}
                            <span class="help-block text-danger">
                                {{ $errors->first('order') }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-4 control-label">{{ trans('english.STATUS') }}
                            :</label>
                        <div class="col-md-8">
                            {!! Form::select(
                                'status',
                                ['1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')],
                                '1',
                                [
                                    'class' => 'form-control',
                                    'id' => 'statusId',
                                ],
                            ) !!}
                            <span
                                class="help-block text-danger">{{ $errors->first('status') }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="form-actions">
            <div class="row">
                <div class="col-md-offset-5 col-md-7 margin-top-20">
                    <button type="button" class="btn btn-circle green"
                        id="saveDataUserGroupType">Submit</button>

                </div>
            </div>
        </div>
        {{ Form::close() }}
        <!-- END FORM-->
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="top"
            class="btn dark btn-outline tooltips"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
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
    });
</script>
