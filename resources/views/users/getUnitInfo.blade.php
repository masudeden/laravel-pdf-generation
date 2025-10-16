<fieldset class="">
    <p class="address-info-title">@lang('english.UNIT') @lang('english.ADDRESS')
        @lang('english.INFORMATION')</p>

    @if (!in_array($userGroupId, [3, 13, 4, 12]))
        <div class="form-group">
            <label class="col-md-4 control-label" for="addressType">@lang('english.ADDRESS')
                @lang('english.TYPE')<span class="text-danger"> *</span></label>
            <div class="col-md-8">
                {!! Form::select('address_type', $addressTypeList, 1, [
                    'class' => 'form-control js-source-states',
                    'id' => 'addressType',
                ]) !!}
                <span class="text-danger">{{ $errors->first('permanent_address_type') }}</span>
            </div>
        </div>

        <div class="division-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="divisionId">@lang('english.DIVISION')<span class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('division_id', $divisionList, Request::get('division_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'divisionId',
                    ]) !!}
                </div>
            </div>
        </div>

        <div class="range-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="rangeId">@lang('english.RANGE')<span class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('range_id', $rangeList, Request::get('range_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'rangeId',
                    ]) !!}
                </div>
            </div>
        </div>

        <div class="district-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="districtId">@lang('english.DISTRICT')<span class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('district_id', $districtList, Request::get('district_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'districtId',
                    ]) !!}
                </div>
            </div>
        </div>

        <div class="city-corporation-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="cityCorporationId">@lang('english.CITY_CORPORATION')<span
                        class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('city_corporation_id', $cityCorporationList, Request::get('city_corporation_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'cityCorporationId',
                    ]) !!}
                </div>
            </div>
        </div>
        {{-- <div class="pourashava-type-block">
        <div class="form-group">
            <label class="control-label col-md-4" for="pourashavaTypeId">@lang('english.POURASHAVA_TYPE')
                :<span class="text-danger"> </span></label>
            <div class="col-md-8">
                {!! Form::select('pourashava_type', $pourashavaTypeList, null, [
                    'id' => 'pourashavaTypeId',
                    'class' => 'form-control js-source-states',
                    'autocomplete' => 'off',
                ]) !!}
                <span class="text-danger">{{ $errors->first('pourashava_type') }}</span>
            </div>
        </div>
    </div> --}}
        <div class="upazila-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="upazilaId">@lang('english.UPAZILA')<span class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('upazila_id', $upazilaList, Request::get('upazila_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'upazilaId',
                    ]) !!}
                </div>
            </div>
        </div>
        <div class="thana-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="thanaId">@lang('english.THANA')<span class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('thana_id', $thanaList, Request::get('thana_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'thanaId',
                    ]) !!}
                </div>
            </div>
        </div>
        <div class="pourashava-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="pourashavaId">@lang('english.POURASHAVA')<span class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('pourashava_id', $pourashavaList, Request::get('pourashava_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'pourashavaId',
                    ]) !!}
                </div>
            </div>
        </div>
    @endif

    @if (in_array($userGroupId, [3, 13]))
        <div class="range-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="rangeId">@lang('english.RANGE')<span class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('range_id', $rangeList, Request::get('range_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'rangeId',
                    ]) !!}
                </div>
            </div>
        </div>
    @endif

    @if (in_array($userGroupId, [4, 12]))
        <div class="district-block">
            <div class="form-group">
                <label class="col-md-4 control-label" for="districtId">@lang('english.DISTRICT')<span class="text-danger">
                        *</span></label>
                <div class="col-md-8">
                    {!! Form::select('district_id', $districtList, Request::get('district_id'), [
                        'class' => 'form-control js-source-states',
                        'id' => 'districtId',
                    ]) !!}
                </div>
            </div>
        </div>
    @endif

    <div class="details-address-block">
        <div class="form-group">
            <label class="col-md-4 control-label" for="detailAddress">@lang('english.DETAIL_ADDRESS')</label>
            <div class="col-md-8">
                {!! Form::textarea('detail_address', null, [
                    'id' => 'detailAddress',
                    'class' => 'form-control',
                    'rows' => '2',
                ]) !!}
            </div>
        </div>
    </div>

</fieldset>


<script type="text/javascript">
    function toggleAddressBlocks() {

        $userGroupId = @json($userGroupId);

        if ($userGroupId == 3 || $userGroupId == 4 || $userGroupId == 12 || $userGroupId == 13) {
            $('.range-block, .district-block')
                .show();
        } else {
            $('.division-block, .range-block, .district-block, .city-corporation-block, .pourashava-type-block, .upazila-block, .thana-block, .union-block, .pourashava-block')
                .hide();
        }

        // Get the selected address type
        var addressType = $('#addressType').val();

        // Show relevant blocks based on the selected address type
        if (addressType == 1) {
            $('.division-block, .range-block, .district-block, .upazila-block, .union-block')
                .show();
        } else if (addressType == 2) {
            $('.division-block, .range-block, .district-block, .city-corporation-block, .thana-block')
                .show();
        } else if (addressType == 3) {
            $('.division-block, .range-block, .district-block, .pourashava-type-block, .upazila-block, .pourashava-block')
                .show();
        }
    }

    // Run on page load
    toggleAddressBlocks();

    // Run on change of address type
    $('#addressType').change(function() {
        toggleAddressBlocks();
        // Trigger change event on #divisionId
        $('#divisionId').trigger('change');
    });
</script>
