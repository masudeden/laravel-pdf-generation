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
        <div class="col-md-11 col-xs-10">
            <h4 class="modal-title">@lang('english.CREATE') @lang('english.POURASHAVA')&nbsp;
            </h4>
        </div>
        <div class="col-md-1 col-xs-2">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body create-modal">
        <!-- BEGIN FORM-->
        {{ Form::open(['role' => 'form', 'files' => true, 'class' => 'form-horizontal', 'id' => 'createPourashava']) }}
        {!! Form::hidden('pourashava_type', $pourashavaType) !!}

        <div class="form-body">
            <div class="form-body">
                <div class="row">
                    <div class="col-md-10">

                        <div class="form-group">
                            <label class="control-label col-md-4"
                                for="type">@lang('english.POURASHAVA_TYPE'):<span class="text-danger">
                                    *</span></label>
                            <div class="col-md-8">
                                @foreach ($pourashavaTypeList as $key => $value)
                                    <label
                                        style="display: inline-flex; margin-right: 15px !important; margin-top: 8px !important; align-items: center;">
                                        <input type="radio" name="type" class="type"
                                            id="type"
                                            style="margin-left: 0px; margin-top: 0px !important; margin-right: 5px"
                                            value="{{ $key }}"
                                            id="type-{{ $key }}"
                                            {{ old('type', array_key_first($pourashavaTypeList)) == $key ? 'checked' : '' }}>
                                        {{ $value }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group district-div">
                            <label class="col-md-4 control-label">{{ trans('english.DISTRICT') }}
                                :<span class="required"> *</span></label>
                            <div class="col-md-8">
                                {{ Form::select('district_id', session('data.districtList', $districtList), old('district_id'), ['class' => 'form-control js-source-states', 'id' => 'districtId']) }}
                                <div class="clearfix margin-top-10">
                                    <span class="label label-danger">@lang('english.FORMAT')</span>
                                    District > Range > Division
                                </div>
                                <span class="help-block text-danger">
                                    {{ $errors->first('district_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group upazila-div">
                            <label class="col-md-4 control-label">{{ trans('english.UPAZILA') }}
                                :<span class="required"> *</span></label>
                            <div class="col-md-8">
                                {{ Form::select('upazila_id', $upazilaList, old('upazila_id'), ['class' => 'form-control js-source-states', 'id' => 'upazilaId']) }}
                                <div class="clearfix margin-top-10">
                                    <span class="label label-danger">@lang('english.FORMAT')</span>
                                    Upazila/Thana > District > Range > Division
                                </div>
                                <span class="help-block text-danger">
                                    {{ $errors->first('upazila_id') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label">{{ trans('english.NAME') }}
                                :<span class="required">
                                    *</span></label>
                            <div class="col-md-8">
                                {{ Form::text('name', old('name'), ['id' => 'name', 'class' => 'form-control', 'placeholder' => '']) }}
                                <span class="help-block text-danger">
                                    {{ $errors->first('name') }}</span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-md-4 control-label">{{ trans('english.NAME_BN') }}
                                :</label>
                            <div class="col-md-8">
                                {{ Form::text('name_bn', old('name_bn'), ['id' => 'nameBn', 'class' => 'form-control', 'placeholder' => '']) }}
                                <span class="help-block text-danger">
                                    {{ $errors->first('name_bn') }}</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-4 control-label">{{ trans('english.ORDER') }}
                                :<span class="required">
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
                                        'class' => 'form-control js-source-states',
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
                    <div class="col-md-offset-5 col-md-7 col-xs-offset-4 col-xs-8 margin-top-20">
                        <button type="button" class="btn btn-circle green"
                            id="savePourashava">{{ trans('english.SUBMIT') }}</button>
                    </div>
                </div>
            </div>
        </div>
        {{ Form::close() }}
        <!-- END FORM-->
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10"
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

<script type="text/javascript">
    // Function to toggle visibility
    function toggleFields() {
        var selectedType = $("input[name='type']:checked").val();

        if (selectedType === "2") { // Change this value based on your pourashavaTypeList
            $(".district-div").hide();
            $(".upazila-div").show();
        } else {
            $(".district-div").show();
            $(".upazila-div").hide();
        }
    }

    // Initial state
    toggleFields();

    // Event listener for radio change
    $("input[name='type']").on("change", function() {
        toggleFields();
    });
</script>
