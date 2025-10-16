@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-user"></i>{{ trans('english.CREATE_NEW') }}
                            {{ trans('english.MEMBER') }}
                        </div>
                        <div class="tools">
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::open(['role' => 'form', 'url' => '#', 'files' => true, 'class' => 'form-horizontal', 'id' => 'vdpMemberCreateForm']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">@lang('english.NAME')
                                            (@lang('english.ENGLISH')) :<span class="required">
                                                *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('name', old('name'), ['id' => 'name', 'class' => 'form-control', 'placeholder' => 'Enter name (English)']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.NAME_BN') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('name_bn', old('name_bn'), ['id' => 'nameBn', 'class' => 'form-control', 'placeholder' => 'Enter name (Bangla)']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('name_bn') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.FATHERS_NAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('fathers_name', old('fathers_name'), ['id' => 'fathersName', 'class' => 'form-control', 'placeholder' => 'Enter Fathers Name']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('fathers_name') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.MOTHERS_NAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('mothers_name', old('mothers_name'), ['id' => 'mothersName', 'class' => 'form-control', 'placeholder' => 'Enter Mothers Name']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('mothers_name') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.NID_NO') }}
                                            :
                                            <span class="required"> *</span>
                                        </label>
                                        <div class="col-md-8">
                                            {{ Form::text('nid_no', old('nid_no'), ['id' => 'nidNo', 'class' => 'form-control integer-only', 'placeholder' => 'Enter NID Number']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('nid_no') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"
                                            for="dob">@lang('english.DATE_OF_BIRTH') :<span class="required">
                                                *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group date datepicker">
                                                {{ Form::text('date_of_birth', old('date_of_birth'), ['id' => 'dob', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                                                <span class="input-group-btn">
                                                    <button class="btn default reset-date"
                                                        type="button" remove="dob">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                    <button class="btn default date-set" type="button">
                                                        <i
                                                            class="fa fa-calendar border-right-radius-3"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span
                                                class="text-danger">{{ $errors->first('date_of_birth') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.BLOOD_GROUP') }}:
                                        </label>
                                        <div class="col-md-8">
                                            {!! Form::select('blood_group', $bloodGroupList, null, [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'bloodGroup',
                                            ]) !!} <span
                                                class="help-block text-danger">
                                                {{ $errors->first('blood_group') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.GENDER') }}:<span
                                                class="required"> *</span></label>
                                        <div class="col-md-8" id="gender">
                                            @foreach ($genderList as $key => $value)
                                                <label
                                                    style="display: inline-block; margin-right: 15px; margin-top: 5px;">
                                                    <input type="radio" name="gender" class="gender"
                                                        value="{{ $key }}"
                                                        id="gender_{{ $key }}"
                                                        {{ old('gender', array_key_first($genderList)) == $key ? 'checked' : '' }}>
                                                    {{ $value }}
                                                </label>
                                            @endforeach
                                            <span
                                                class="help-block text-danger">{{ $errors->first('gender') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.MOBILE') }}
                                            :
                                            <span class="required"> *</span>
                                        </label>
                                        <div class="col-md-8">
                                            <div class="input-icon">
                                                <i class="fas fa-mobile"></i>
                                                {{ Form::text('mobile_no', old('mobile_no'), ['id' => 'mobileNo', 'class' => 'form-control integer-only', 'placeholder' => 'Enter Mobile Number']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('mobile_no') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">@lang('english.ALTERNATIVE')
                                            {{ trans('english.MOBILE') }} :
                                            <span class="required"> </span>
                                        </label>
                                        <div class="col-md-8">
                                            <div class="input-icon">
                                                <i class="fas fa-mobile"></i>
                                                {{ Form::text('mobile_alternative', old('mobile_alternative'), ['id' => 'mobileAlternative', 'class' => 'form-control integer-only', 'placeholder' => 'Enter Alternative Mobile Number']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('mobile_alternative') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.LAND_PHONE') }}
                                            :
                                            <span class="required"> </span>
                                        </label>
                                        <div class="col-md-8">
                                            <div class="input-icon">
                                                <i class="fa fa-phone-alt"></i>
                                                {{ Form::text('land_phone', old('land_phone'), ['id' => 'landPhone', 'class' => 'form-control integer-only', 'placeholder' => 'Enter Land Phone Number']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('land_phone') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.EMAIL') }}
                                            :</label>
                                        <div class="col-md-8">
                                            <div class="input-icon">
                                                <i class="fa fa-envelope"></i>
                                                {{ Form::text('email', old('email'), ['id' => 'email', 'class' => 'form-control', 'placeholder' => 'Enter Email Address']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('email') }}</span>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">{{ trans('english.ANSAR_ID') }}:
                                        </label>
                                        <div class="col-md-8">
                                            {{ Form::text('ansar_id', old('ansar_id'), ['id' => 'ansarId', 'class' => 'form-control integer-only', 'placeholder' => 'Enter Ansar Id']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('ansar_id') }}</span>
                                            <div class="clearfix margin-top-10">
                                                <i class="fas fa-exclamation-triangle"
                                                    style="color: red;"></i>
                                                @lang('english.ONLY_FOR_ANSAR_MEMBER')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <fieldset class="permanent-address-fieldset">
                                        <p class="address-info-title">@lang('english.PERMANENT')
                                            @lang('english.ADDRESS')
                                            @lang('english.INFORMATION')</p>

                                        <div class="row permanent-address-row">
                                            <div class="permanent-address-block">
                                                <div class="form-group address-type-prev">
                                                    <label class="col-md-4 control-label"
                                                        for="addressType">
                                                        @lang('english.ADDRESS')
                                                        @lang('english.TYPE')<span class="text-danger">
                                                            *</span></label>

                                                    <div class="col-md-7">
                                                        {!! Form::select('permanent_address_type', $addressTypeList, 1, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'addressType',
                                                        ]) !!}
                                                        <span
                                                            class="text-danger">{{ $errors->first('permanent_address_type') }}</span>
                                                    </div>
                                                </div>

                                                <div class="form-group division-block">
                                                    <label class="col-md-4 control-label"
                                                        for="divisionId">@lang('english.DIVISION'):<span
                                                            class="text-danger">
                                                            *</span></label>
                                                    <div class="col-md-7">
                                                        {!! Form::select('division_id', $divisionList, null, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'divisionId',
                                                        ]) !!}
                                                    </div>
                                                </div>
                                                <div class="form-group district-block">
                                                    <label class="col-md-4 control-label"
                                                        for="districtId">@lang('english.DISTRICT'):<span
                                                            class="text-danger">
                                                            *</span></label>

                                                    <div class="col-md-7">
                                                        {!! Form::select('district_id', $districtList, null, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'districtId',
                                                        ]) !!}
                                                    </div>
                                                </div>

                                                <div class="form-group city-corporation-block">
                                                    <label class="col-md-4 control-label"
                                                        for="cityCorporationId">@lang('english.CITY_CORPORATION'):<span
                                                            class="text-danger">
                                                            *</span></label>

                                                    <div class="col-md-7 with-create">
                                                        {!! Form::select('city_corporation_id', $cityCorporationList, null, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'cityCorporationId',
                                                        ]) !!}
                                                        <a class="tooltips create-city-corporation create-dynamic-data"
                                                            data-toggle="modal"
                                                            data-target="#createCityCorporationModal"
                                                            href="#createCityCorporationModal"
                                                            data-type-id="permanent"
                                                            title="@lang('english.CREATE_NEW') @lang('english.CITY_CORPORATION')"
                                                            data-container="body" data-trigger="hover"
                                                            data-placement="top">
                                                            <span class="btn btn-success btn-xs">
                                                                <i class='fa fa-plus'></i>&nbsp;
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>

                                                <div class="form-group upazila-block">
                                                    <label class="col-md-4 control-label"
                                                        for="upazilaId">@lang('english.UPAZILA'):<span
                                                            class="text-danger">
                                                            *</span></label>
                                                    <div class="col-md-7 with-create">
                                                        {!! Form::select('upazila_id', $upazilaList, null, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'upazilaId',
                                                        ]) !!}
                                                        <a class="tooltips create-upazila create-dynamic-data"
                                                            data-toggle="modal"
                                                            data-target="#createUpazilaModal"
                                                            href="#createUpazilaModal"
                                                            data-type-id="permanent"
                                                            title="@lang('english.CREATE_NEW') @lang('english.UPAZILA')"
                                                            data-container="body" data-trigger="hover"
                                                            data-placement="top">
                                                            <span class="btn btn-success btn-xs">
                                                                <i class='fa fa-plus'></i>&nbsp;
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="form-group thana-block">
                                                    <label class="col-md-4 control-label"
                                                        for="thanaId">@lang('english.THANA'):<span
                                                            class="text-danger">
                                                            *</span></label>

                                                    <div class="col-md-7 with-create">
                                                        {!! Form::select('thana_id', $thanaList, null, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'thanaId',
                                                        ]) !!}
                                                        <a class="tooltips create-thana create-dynamic-data"
                                                            data-toggle="modal"
                                                            data-target="#createThanaModal"
                                                            href="#createThanaModal"
                                                            data-type-id="permanent"
                                                            title="@lang('english.CREATE_NEW') @lang('english.THANA')"
                                                            data-container="body" data-trigger="hover"
                                                            data-placement="top">

                                                            <span class="btn btn-success btn-xs">
                                                                <i class='fa fa-plus'></i>&nbsp;
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="form-group pourashava-block">
                                                    <label class="col-md-4 control-label"
                                                        for="pourashavaId">@lang('english.POURASHAVA'):<span
                                                            class="text-danger">
                                                            *</span></label>
                                                    <div class="col-md-7 with-create">
                                                        {!! Form::select('pourashava_id', $pourashavaList, null, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'pourashavaId',
                                                        ]) !!}
                                                        <a class="tooltips create-pourashava create-dynamic-data"
                                                            data-toggle="modal"
                                                            data-target="#createPourashavaModal"
                                                            href="#createPourashavaModal"
                                                            data-type-id="permanent"
                                                            title="@lang('english.CREATE_NEW') @lang('english.POURASHAVA')"
                                                            data-container="body" data-trigger="hover"
                                                            data-placement="top">
                                                            <span class="btn btn-success btn-xs">
                                                                <i class='fa fa-plus'></i>&nbsp;
                                                            </span>
                                                        </a>
                                                    </div>
                                                </div>

                                                <div class="form-group union-block">
                                                    <label class="col-md-4 control-label"
                                                        for="unionId">@lang('english.UNION'):<span
                                                            class="text-danger union-required">
                                                            *</span></label>
                                                    <div class="col-md-7 with-create">
                                                        {!! Form::select('union_id', $unionList, null, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'unionId',
                                                        ]) !!}

                                                        <a class="tooltips create-union create-dynamic-data"
                                                            data-toggle="modal"
                                                            data-target="#createUnionModal"
                                                            href="#createUnionModal"
                                                            data-type-id="permanent"
                                                            title="@lang('english.CREATE_NEW') @lang('english.UNION')"
                                                            data-container="body" data-trigger="hover"
                                                            data-placement="top">
                                                            <span class="btn btn-success btn-xs">
                                                                <i class='fa fa-plus'></i>&nbsp;
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="col-md-4"></div>
                                                    <div class="col-md-7">
                                                        <a class="union-not-found">
                                                            @lang('english.LOOKING_FOR_UNION')
                                                            <i
                                                                class="fas fa-angle-down union-toggle-icon"></i>
                                                        </a>
                                                    </div>

                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"></div>
                                                    <div class="not-available-union mt-2 col-md-7 offset-3"
                                                        style="display: none;">
                                                        <input type="text" name="union_text"
                                                            class="form-control" id="unionNotFound"
                                                            placeholder="Enter union name">
                                                    </div>
                                                </div>

                                                <div class="form-group post-office-block">
                                                    <label class="col-md-4 control-label"
                                                        for="permenantPostOffice">@lang('english.POST_OFFICE'):<span
                                                            class="text-danger">
                                                            *</span></label>
                                                    <div class="col-md-7">
                                                        <input type="text" name="post_office"
                                                            value="{{ old('post_office') }}"
                                                            class="form-control"
                                                            id="permenantPostOffice"
                                                            placeholder="Enter post office, postal code">
                                                    </div>
                                                </div>
                                                <div class="form-group ward-block">
                                                    <label class="col-md-4 control-label"
                                                        for="wardId">@lang('english.WARD'):<span
                                                            class="text-danger ward-required">
                                                            *</span></label>
                                                    <div class="col-md-7 with-create">
                                                        {!! Form::select('ward_id', $wardList, null, [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'wardId',
                                                        ]) !!}
                                                        <a class="tooltips create-ward create-dynamic-data"
                                                            data-toggle="modal"
                                                            data-target="#createWardModal"
                                                            href="#createWardModal"
                                                            data-type-id="permanent"
                                                            title="@lang('english.CREATE_NEW') @lang('english.WARD')"
                                                            data-container="body" data-trigger="hover"
                                                            data-placement="top">
                                                            <span class="btn btn-success btn-xs">
                                                                <i class='fa fa-plus'></i>&nbsp;
                                                            </span>
                                                        </a>
                                                    </div>
                                                    <div class="col-md-4"></div>
                                                    <div class="col-md-7">
                                                        <a class="ward-not-found">
                                                            @lang('english.LOOKING_FOR_WARD')
                                                            <i
                                                                class="fas fa-angle-down ward-toggle-icon"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4"></div>
                                                    <div class="not-available-ward mt-2 col-md-7"
                                                        style="display: none;">
                                                        <input type="text" name="ward_text"
                                                            class="form-control" id="wardNotFound"
                                                            placeholder="Enter ward name">
                                                    </div>
                                                </div>
                                                <div class="form-group village-block">
                                                    <label class="col-md-4 control-label"
                                                        for="village">@lang('english.VILLAGE_OR_AREA')<span
                                                            class="text-danger">
                                                            *</span></label>
                                                    <div class="col-md-7">
                                                        <textarea name="village" class="form-control" id="village"
                                                            placeholder="Enter village or area">{{ old('village') }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>

                                <div class="col-md-6 ">
                                    <fieldset class="present-address-fieldset">
                                        <p class="address-info-title">@lang('english.PRESENT')
                                            @lang('english.ADDRESS')
                                            @lang('english.INFORMATION')</p>

                                        <div class="form-group same-as-blk">
                                            <label class="col-md-4 control-label"
                                                for="sameAsPermanentAddress">@lang('english.SAME_AS_PERMANENT_ADDRESS')?</label>
                                            <div class="col-md-7 md-checkbox has-success">
                                                <input type="hidden" name="same_as_permanent_address"
                                                    value=2>
                                                {!! Form::checkbox('same_as_permanent_address', 1, false, [
                                                    'id' => 'sameAsPermanentAddress',
                                                    'class' => 'md-check',
                                                ]) !!}
                                                <label for="sameAsPermanentAddress">
                                                    <span class="inc"></span>
                                                    <span class="check mark-caheck"></span>
                                                    <span class="box mark-caheck"></span>
                                                </label>
                                            </div>
                                        </div>

                                        <div class="present-address-block">
                                            <div class="form-group present-address-type-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentAddressType">@lang('english.ADDRESS')
                                                    @lang('english.TYPE')<span class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7">
                                                    {!! Form::select(
                                                        'present_address_type',
                                                        $addressTypeList,
                                                        Request::get('present_address_type'),
                                                        [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'presentAddressType',
                                                        ],
                                                    ) !!}
                                                    <span
                                                        class="text-danger">{{ $errors->first('present_address_type') }}</span>
                                                </div>
                                            </div>

                                            <div class="form-group present-division-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentDivisionId">@lang('english.DIVISION')<span
                                                        class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7">
                                                    {!! Form::select('present_division_id', $divisionList, Request::get('present_division_id'), [
                                                        'class' => 'form-control js-source-states',
                                                        'id' => 'presentDivisionId',
                                                    ]) !!}
                                                </div>
                                            </div>

                                            <div class="form-group present-district-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentDistrictId">@lang('english.DISTRICT')<span
                                                        class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7">
                                                    {!! Form::select('present_district_id', $districtList, Request::get('present_district_id'), [
                                                        'class' => 'form-control js-source-states',
                                                        'id' => 'presentDistrictId',
                                                    ]) !!}
                                                </div>
                                            </div>

                                            <div class="form-group present-city-corporation-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentCityCorporationId">@lang('english.CITY_CORPORATION')<span
                                                        class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7 with-create">
                                                    {!! Form::select(
                                                        'present_city_corporation_id',
                                                        $cityCorporationList,
                                                        Request::get('present_city_corporation_id'),
                                                        [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'presentCityCorporationId',
                                                        ],
                                                    ) !!}
                                                    <a class="tooltips create-present-city-corporation create-dynamic-data"
                                                        data-toggle="modal"
                                                        data-target="#createCityCorporationModal"
                                                        href="#createCityCorporationModal"
                                                        data-type-id="present"
                                                        title="@lang('english.CREATE_NEW') @lang('english.CITY_CORPORATION')"
                                                        data-container="body" data-trigger="hover"
                                                        data-placement="top">
                                                        <span class="btn btn-success btn-xs">
                                                            <i class='fa fa-plus'></i>&nbsp;
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="form-group present-thana-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentThanaId">@lang('english.THANA')<span
                                                        class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7 with-create">
                                                    {!! Form::select('present_thana_id', $thanaList, Request::get('present_thana_id'), [
                                                        'class' => 'form-control js-source-states',
                                                        'id' => 'presentThanaId',
                                                    ]) !!}
                                                    <a class="tooltips create-present-thana create-dynamic-data"
                                                        data-toggle="modal"
                                                        data-target="#createThanaModal"
                                                        href="#createThanaModal"
                                                        data-type-id="present"
                                                        title="@lang('english.CREATE_NEW') @lang('english.THANA')"
                                                        data-container="body" data-trigger="hover"
                                                        data-placement="top">
                                                        <span class="btn btn-success btn-xs">
                                                            <i class='fa fa-plus'></i>&nbsp;
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="form-group present-pourashava-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentPourashavaId">@lang('english.POURASHAVA')<span
                                                        class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7 with-create">
                                                    {!! Form::select(
                                                        'present_pourashava_id',
                                                        $pourashavaList,
                                                        Request::get('present_pourashava_id'),
                                                        [
                                                            'class' => 'form-control js-source-states',
                                                            'id' => 'presentPourashavaId',
                                                        ],
                                                    ) !!}
                                                    <a class="tooltips create-present-pourashava create-dynamic-data"
                                                        data-toggle="modal"
                                                        data-target="#createPourashavaModal"
                                                        href="#createPourashavaModal"
                                                        data-type-id="present"
                                                        title="@lang('english.CREATE_NEW') @lang('english.POURASHAVA')"
                                                        data-container="body" data-trigger="hover"
                                                        data-placement="top">
                                                        <span class="btn btn-success btn-xs">
                                                            <i class='fa fa-plus'></i>&nbsp;
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="form-group present-upazila-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentUpazilaId">@lang('english.UPAZILA')<span
                                                        class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7 with-create">
                                                    {!! Form::select('present_upazila_id', $upazilaList, Request::get('present_upazila_id'), [
                                                        'class' => 'form-control js-source-states',
                                                        'id' => 'presentUpazilaId',
                                                    ]) !!}
                                                    <a class="tooltips create-present-upazila create-dynamic-data"
                                                        data-toggle="modal"
                                                        data-target="#createUpazilaModal"
                                                        href="#createUpazilaModal"
                                                        data-type-id="present"
                                                        title="@lang('english.CREATE_NEW') @lang('english.UPAZILA')"
                                                        data-container="body" data-trigger="hover"
                                                        data-placement="top">
                                                        <span class="btn btn-success btn-xs">
                                                            <i class='fa fa-plus'></i>&nbsp;
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>

                                            <div class="form-group present-union-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentUnionId">@lang('english.UNION')<span
                                                        class="text-danger present-union-required">
                                                        *</span></label>
                                                <div class="col-md-7 with-create">
                                                    {!! Form::select('present_union_id', $unionList, Request::get('present_union_id'), [
                                                        'class' => 'form-control js-source-states',
                                                        'id' => 'presentUnionId',
                                                    ]) !!}
                                                    <a class="tooltips create-present-union create-dynamic-data"
                                                        data-toggle="modal"
                                                        data-target="#createUnionModal"
                                                        href="#createUnionModal"
                                                        data-type-id="present"
                                                        title="@lang('english.CREATE_NEW') @lang('english.UNION')"
                                                        data-container="body" data-trigger="hover"
                                                        data-placement="top">
                                                        <span class="btn btn-success btn-xs">
                                                            <i class='fa fa-plus'></i>&nbsp;
                                                        </span>
                                                    </a>
                                                </div>
                                                <div class="col-md-4"></div>
                                                <div class="col-md-7">
                                                    <a class="present-union-not-found">
                                                        @lang('english.LOOKING_FOR_UNION')
                                                        <i
                                                            class="fas fa-angle-down present-union-toggle-icon"></i>
                                                    </a>
                                                </div>

                                            </div>
                                            <div class="row">
                                                <div class="col-md-4"></div>
                                                <div class="present-not-available-union mt-2 col-md-7"
                                                    style="display: none;">
                                                    <input type="text"
                                                        name="present_union_text"class="form-control"
                                                        id="presentUnionNotFound"
                                                        placeholder="Enter union name">
                                                </div>
                                            </div>

                                            <div class="form-group present-post-office-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentPostOffice">@lang('english.POST_OFFICE'):<span
                                                        class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7">
                                                    <input type="text" name="present_post_office"
                                                        value="{{ old('present_post_office') }}"
                                                        class="form-control" id="presentPostOffice"
                                                        placeholder="Enter post office, postal code">
                                                </div>
                                            </div>

                                            <div class="form-group present-ward-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentWardId">@lang('english.WARD')<span
                                                        class="text-danger present-ward-required">
                                                        *</span></label>
                                                <div class="col-md-7 with-create">
                                                    {!! Form::select('present_ward_id', $wardList, Request::get('present_ward_id'), [
                                                        'class' => 'form-control js-source-states',
                                                        'id' => 'presentWardId',
                                                    ]) !!}
                                                    <a class="tooltips create-present-ward create-dynamic-data"
                                                        data-toggle="modal"
                                                        data-target="#createWardModal"
                                                        href="#createWardModal" data-type-id="present"
                                                        title="@lang('english.CREATE_NEW') @lang('english.WARD')"
                                                        data-container="body" data-trigger="hover"
                                                        data-placement="top">
                                                        <span class="btn btn-success btn-xs">
                                                            <i class='fa fa-plus'></i>&nbsp;
                                                        </span>
                                                    </a>
                                                </div>
                                                <div class="col-md-4"></div>
                                                <div class="col-md-7">
                                                    <a class="present-ward-not-found">
                                                        @lang('english.LOOKING_FOR_WARD')
                                                        <i
                                                            class="fas fa-angle-down present-ward-toggle-icon"></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4"></div>
                                                <div class="present-not-available-ward mt-2 col-md-7"
                                                    style="display: none;">
                                                    <input type="text" name="present_ward_text"
                                                        class="form-control" id="presentWardNotFound"
                                                        placeholder="Enter ward name">
                                                </div>
                                            </div>

                                            <div class="form-group present-village-block">
                                                <label class="col-md-4 control-label"
                                                    for="presentVillage">@lang('english.VILLAGE_OR_AREA')<span
                                                        class="text-danger">
                                                        *</span></label>
                                                <div class="col-md-7">
                                                    <textarea name="present_village" class="form-control" id="presentVillage"
                                                        placeholder="Enter village or area">{{ old('present_village') ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="show-same-as-permanent-address-info"></div>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <fieldset class="training-fieldset">
                                        <p class="address-info-title">@lang('english.TRAINING')
                                            @lang('english.INFORMATION')</p>

                                        <div class="form-group">
                                            <div class="col-md-12 display-flex">
                                                <label for="isTrained">@lang('english.BASIC_TRAINING_NOTES')</label>
                                                <div class="md-checkbox has-success"
                                                    style="margin: 0 15px">

                                                    <input type="hidden" name="training_status"
                                                        value=2>
                                                    {!! Form::checkbox('training_status', 1, false, [
                                                        'id' => 'isTrained',
                                                        'class' => 'md-check',
                                                    ]) !!}
                                                    <label for="isTrained">
                                                        <span class="inc"></span>
                                                        <span class="check mark-caheck"></span>
                                                        <span class="box mark-caheck"></span>
                                                    </label>
                                                    <span class="text-bold">Yes</span> <span
                                                        class="">
                                                        (@lang('english.KEPT_UNCHECKED_FOR') <b>
                                                            No</b>)</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="trainedInfo">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label
                                                            class="col-md-4 control-label">{{ trans('english.TRAINING') }}
                                                            :<span class="required"> *</span>
                                                        </label>
                                                        <div class="col-md-8">
                                                            {!! Form::select('training_id', $trainingArr, Request::get('training_id'), [
                                                                'class' => 'form-control js-source-states',
                                                                'id' => 'trainingId',
                                                            ]) !!}
                                                            <span class="text-danger"
                                                                id="trainingIdError">{{ $errors->first('training_id') }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label
                                                            class="col-md-3 control-label">{{ trans('english.CENTER') }}
                                                            :<span class="required"> *</span>
                                                        </label>
                                                        <div class="col-md-9">
                                                            {!! Form::text('center', Request::get('center'), [
                                                                'class' => 'form-control',
                                                                'id' => 'centerId',
                                                                'placeholder' => 'Enter center name',
                                                            ]) !!}
                                                            <span class="text-danger"
                                                                id="centerIdError">{{ $errors->first('center') }}</span>
                                                            <div class="clearfix margin-top-10">
                                                                <i class="fas fa-exclamation-triangle"
                                                                    style="color: red;"></i>
                                                                @lang('english.CENTER_NAME_NOTE')
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label
                                                            class="col-md-4 control-label">@lang('english.TRAINING')
                                                            @lang('english.START')
                                                            @lang('english.DATE')
                                                            :<span class="required"> *</span>
                                                        </label>
                                                        <div class="col-md-8">
                                                            <input type="text"
                                                                name="training_start_date"
                                                                class="form-control apply-dob datepicker"
                                                                id="training_start_date"
                                                                placeholder="Select a date (e.g., 2001-12-23)"
                                                                readonly>
                                                            <span class="text-danger"
                                                                id="trainingStartDateError">{{ $errors->first('training_start_date') }}</span><br>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label
                                                            class="col-md-3 control-label">@lang('english.TRAINING')
                                                            @lang('english.END')
                                                            @lang('english.DATE')
                                                            :<span class="required"> *</span>
                                                        </label>
                                                        <div class="col-md-9">
                                                            <input type="text"
                                                                name="training_end_date"
                                                                class="form-control apply-dob datepicker"
                                                                id="training_end_date"
                                                                placeholder="Select a date (e.g., 2001-12-23)"
                                                                readonly>
                                                            <span class="text-danger"
                                                                id="trainingEndDateError">{{ $errors->first('training_end_date') }}</span><br>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label
                                                            class="col-md-4 control-label">@lang('english.ISSUED_CERTIFICATE_NO')
                                                            :<span class="required"> *</span>
                                                        </label>
                                                        <div class="col-md-8">
                                                            <input type="text"
                                                                name="certificate_no"
                                                                value="{{ old('certificate_no') }}"
                                                                class="form-control"
                                                                id="certificate_no"
                                                                placeholder="Enter issued certificate number">
                                                            <span class="text-danger"
                                                                id="certificateNoId">{{ $errors->first('certificate_no') }}</span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="fileinput fileinput-new"
                                                        data-provides="fileinput">
                                                        <label
                                                            class="col-md-3 for="attachment">@lang('english.ATTACHMENT')<span
                                                                class="text-danger">
                                                            </span></label>
                                                        <div class="col-md-9">
                                                            <div class="input-group">
                                                                <div class="form-control uneditable-input input-fixed input-medium"
                                                                    data-trigger="fileinput">
                                                                    <i
                                                                        class="fa fa-file fileinput-exists"></i>&nbsp;
                                                                    <span
                                                                        class="fileinput-filename"></span>
                                                                </div>
                                                                <span
                                                                    class="input-group-addon btn default btn-file">
                                                                    <span class="fileinput-new">
                                                                        @lang('english.SELECT_FILE')
                                                                    </span>
                                                                    <span class="fileinput-exists">
                                                                        @lang('english.CHANGE')
                                                                    </span>
                                                                    {!! Form::file('attachment', null, ['id' => 'attachment', 'class' => 'form-control']) !!}
                                                                </span>

                                                                <a href="javascript:;"
                                                                    class="input-group-addon btn red fileinput-exists"
                                                                    data-dismiss="fileinput">
                                                                    @lang('english.REMOVE')</a>
                                                            </div>
                                                            <span class="help-block text-danger"
                                                                id="attachmentError">
                                                                {{ $errors->first('attachment') }}</span>
                                                            <div class="clearfix margin-top-10">
                                                                <i class="fas fa-exclamation-triangle"
                                                                    style="color: red;"></i>
                                                                @lang('english.ATTACHMENT_NOTE_FOR_PDF_FRONTEND')
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <fieldset class="images-fieldset">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group margin-bottom-30">
                                                    <label class="bold"
                                                        for="photo">@lang('english.PHOTO') :<span
                                                            class="text-danger">
                                                        </span></label>
                                                    <div class="col text-center">
                                                        <div class="fileinput fileinput-new"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: auto; height: 150px;">
                                                                @if (
                                                                    !empty(Auth::guard('members')->user()->photo) &&
                                                                        Storage::disk('public')->exists(Auth::guard('members')->user()->photo))
                                                                    <img src="{{ asset('public/storage/' . Auth::guard('members')->user()->photo) }}"
                                                                        alt="">
                                                                @else
                                                                    <img src="{{ asset('public/img/unknown.png') }}"
                                                                        alt="">
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <span class="btn default btn-file">
                                                                    <span class="fileinput-new">
                                                                        @lang('english.SELECT_IMAGE')
                                                                    </span>
                                                                    <span class="fileinput-exists">
                                                                        @lang('english.CHANGE')
                                                                    </span>
                                                                    {{ Form::file('photo', ['id' => 'photo', 'class' => 'photo']) }}
                                                                    {!! Form::hidden(
                                                                        'photo',
                                                                        !empty(Auth::guard('members')->user()->photo) ? Auth::guard('members')->user()->photo : null,
                                                                        [
                                                                            'class' => 'prevPhoto',
                                                                        ],
                                                                    ) !!}
                                                                </span>

                                                                @if (!empty(Auth::guard('members')->user()->photo))
                                                                    <a href="javascript:;"
                                                                        class="btn red remove-btn"
                                                                        data-dismiss="fileinput">
                                                                        {{ trans('english.REMOVE') }}
                                                                    </a>
                                                                @else
                                                                    <a href="javascript:;"
                                                                        class="btn red fileinput-exists"
                                                                        data-dismiss="fileinput">
                                                                        {{ trans('english.REMOVE') }}
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <span class="help-block text-danger"
                                                            id="photoError">{{ $errors->first('photo') }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group margin-bottom-30 ">
                                                    <label class="bold"
                                                        for="signature">@lang('english.SIGNATURE') :<span
                                                            class="text-danger">
                                                        </span></label>
                                                    <div class="col text-center">
                                                        <div class="fileinput fileinput-new"
                                                            data-provides="fileinput">
                                                            <div class="fileinput-preview thumbnail"
                                                                data-trigger="fileinput"
                                                                style="width: auto; height: 150px;">
                                                                @if (
                                                                    !empty(Auth::guard('members')->user()->signature) &&
                                                                        Storage::disk('public')->exists(Auth::guard('members')->user()->signature))
                                                                    <img src="{{ asset('public/storage/' . Auth::guard('members')->user()->signature) }}"
                                                                        alt="">
                                                                @else
                                                                    <img src="{{ asset('public/img/no-image.png') }}"
                                                                        alt="">
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <span class="btn default btn-file">
                                                                    <span class="fileinput-new">
                                                                        @lang('english.SELECT_IMAGE')
                                                                    </span>
                                                                    <span class="fileinput-exists">
                                                                        @lang('english.CHANGE')
                                                                    </span>
                                                                    {{ Form::file('signature', ['id' => 'signature', 'class' => 'signature']) }}
                                                                    {!! Form::hidden(
                                                                        'signature',
                                                                        !empty(Auth::guard('members')->user()->signature)
                                                                            ? Auth::guard('members')->user()->signature
                                                                            : null,
                                                                        [
                                                                            'class' => 'prevSignature',
                                                                        ],
                                                                    ) !!}
                                                                </span>
                                                                @if (!empty(Auth::guard('members')->user()->signature))
                                                                    <a href="javascript:;"
                                                                        class="btn red remove-btn"
                                                                        data-dismiss="fileinput">
                                                                        {{ trans('english.REMOVE') }}
                                                                    </a>
                                                                @else
                                                                    <a href="javascript:;"
                                                                        class="btn red fileinput-exists"
                                                                        data-dismiss="fileinput">
                                                                        {{ trans('english.REMOVE') }}
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <br>
                                                        <span class="help-block text-danger"
                                                            id="signatureError">{{ $errors->first('signature') }}</span>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="clearfix margin-top-10">
                                                <span class="label text-danger"><i
                                                        class="fas fa-exclamation-triangle"></i></span>
                                                {{ trans('english.PROFILE_IMAGE_DESCRIPTION') }}
                                            </div>
                                        </div>

                                    </fieldset>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions text-center">
                            <div class="row">
                                <button type="button" id="vdpMemberSubmit"
                                    class="btn btn-circle green"><i class="fa fa-check"></i>
                                    Submit</button>
                                <a
                                    href="{{ URL::to('member/create/' . Helper::queryPageStr($qpArr)) }}">
                                    <button type="button"
                                        class="btn btn-circle grey-salsa btn-outline">Cancel</button>
                                </a>
                            </div>
                        </div>
                        {{ Form::close() }}
                        <!-- END FORM-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

    {{-- Upazila/thana Modal --}}
    <div id="createUpazilaModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="col-md-12" id="upazilaModalShow">

            </div>
        </div>
    </div>

    {{-- Union Modal --}}
    <div id="createUnionModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="col-md-12" id="unionModalShow">

            </div>
        </div>
    </div>

    {{-- union to ward Modal --}}
    <div id="createWardModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12 width-110" id="wardModalShow">

            </div>
        </div>
    </div>

    {{-- City corporation Modal --}}
    <div id="createCityCorporationModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="col-md-12 width-110" id="cityCorporationModalShow">

            </div>
        </div>
    </div>

    {{-- City corporation to Thana Modal --}}
    <div id="createThanaModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12 width-110" id="thanaModalShow">

            </div>
        </div>
    </div>

    {{-- Pourashava Modal --}}
    <div id="createPourashavaModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="col-md-12 width-110" id="PourashavaModalShow">

            </div>
        </div>
    </div>

    @include('includes.js.commonAjax')
    <script type="text/javascript">
        $('#sameAsPermanentAddress').change(function() {
            if ($(this).is(':checked')) {
                $('.present-address-block').hide();
                // Clone and append the permanent address block
                let clonedBlock = $('.permanent-address-block')
                    .clone()
                    .removeClass(
                        'permanent-address-block'
                    ) // Remove class to avoid duplication issues
                    .addClass('cloned-permanent-address')
                    .appendTo('.show-same-as-permanent-address-info');

                // Change background color of spans inside the cloned block
                clonedBlock.find('span, input, textarea').css('background', '#D5DEEF').prop(
                    'disabled', true);
                clonedBlock.find('a.union-not-found, a.ward-not-found').hide();
                clonedBlock.find('span.text-danger').hide();
                // Remove name attributes to avoid form submission
                clonedBlock.find('input, select, textarea').removeAttr('name');

            } else {
                $('.present-address-block').show();
                // Remove the cloned block when unchecked
                $('.show-same-as-permanent-address-info .cloned-permanent-address')
                    .remove();
            }
        });

        $(document).ready(function() {
            /* For union Not found */
            $('.union-not-found').on('click', function(e) {
                e.preventDefault();
                $('.not-available-union').toggle();
                $('.union-toggle-icon').toggleClass('fa-rotate-180');
            });

            /* For ward Not found */
            $('.ward-not-found').on('click', function(e) {
                e.preventDefault();
                $('.not-available-ward').toggle();
                $('.ward-toggle-icon').toggleClass('fa-rotate-180');
            });


            $('#unionNotFound').on('input', function(e) {
                if ($(this).val().trim() !== '') {
                    $('.union-required').hide(); // Hide the asterisk span
                } else {
                    $('.union-required')
                        .show(); // Optional: Show it again if field is empty
                }
            });

            $('#wardNotFound').on('input', function(e) {
                if ($(this).val().trim() !== '') {
                    $('.ward-required').hide(); // Hide the asterisk span
                } else {
                    $('.ward-required')
                        .show(); // Optional: Show it again if field is empty
                }
            });

            /* For union Not found */
            $('.present-union-not-found').on('click', function(e) {
                e.preventDefault();
                $('.present-not-available-union').toggle();
                $('.present-union-toggle-icon').toggleClass('fa-rotate-180');
            });

            /* For ward Not found */
            $('.present-ward-not-found').on('click', function(e) {
                e.preventDefault();
                $('.present-not-available-ward').toggle();
                $('.present-ward-toggle-icon').toggleClass('fa-rotate-180');
            });


            $('#presentUnionNotFound').on('input', function(e) {
                if ($(this).val().trim() !== '') {
                    $('.present-union-required').hide(); // Hide the asterisk span
                } else {
                    $('.present-union-required')
                        .show(); // Optional: Show it again if field is empty
                }
            });

            $('#presentWardNotFound').on('input', function(e) {
                if ($(this).val().trim() !== '') {
                    $('.present-ward-required').hide(); // Hide the asterisk span
                } else {
                    $('.present-ward-required')
                        .show(); // Optional: Show it again if field is empty
                }
            });
        });

        // $(".js-source-states").select2();
        $(document).ready(function() {
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-top-right",
                onclick: null
            };


            $(document).on("click", "#vdpMemberSubmit", function() {

                // Gather form data
                var formData = new FormData($('#vdpMemberCreateForm')[0]);


                /* Common for all types */
                formData.append('permanent_address_type_text', $(
                    '#permanentAddressType option:selected').text());
                formData.append('permanent_division_text', $(
                    '#divisionId option:selected').text());
                formData.append('permanent_district_text', $(
                    '#districtId option:selected').text());

                /* Generic */
                formData.append('permanent_upazila_text', $(
                    '#upazilaId option:selected').text());
                formData.append('permanent_union_text', $('#unionId option:selected')
                    .text());

                /* city corporation */
                formData.append('permanent_city_corporation_text', $(
                    '#cityCorporationId option:selected').text());
                formData.append('permanent_thana_text', $('#thanaId option:selected')
                    .text());

                /* pourashava */
                formData.append('permanent_pourashava_type_text', $(
                    '#pourashavaTypeId option:selected').text());
                formData.append('permanent_pourashava_text', $(
                    '#pourashavaId option:selected').text());
                formData.append('permanent_pourashava_upazila_text', $(
                    '#pourashavaUpazilaId option:selected').text());

                /* Common for all types */
                formData.append('permanent_ward_text', $('#wardId option:selected')
                    .text());
                formData.append('permanent_post_office', $('#postOffice').val());
                formData.append('permanent_village', $('#village').val());

                /* union not found */
                formData.append('permanent_union_written_text', $('#unionNotFound')
                    .val());

                /* Ward not found */
                formData.append('permanent_ward_written_text', $('#wardNotFound')
                    .val());


                /* union not found */
                formData.append('persent_union_written_text', $('#presentUnionNotFound')
                    .val());

                /* Ward not found */
                formData.append('present_ward_written_text', $('#presentWardNotFound')
                    .val());

                $.ajax({
                    url: "{{ URL::to('member') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                        $('#vdpMemberSubmit').prop("disabled", true);
                    },
                    success: function(res) {
                        toastr.success(res.data, res.message, options);
                        window.location.href =
                            "{{ URL::to('member') }}?type=1";
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value +
                                    '</li> ';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                        $('#vdpMemberSubmit').prop("disabled", false);
                    }
                });


            });


            function toggleAddressBlocks() {
                // Hide all blocks initially
                $('.division-block, .district-block, .city-corporation-block, .upazila-block, .union-block, .thana-block, .pourashava-block, .ward-block')
                    .hide();

                // Get the selected address type
                var addressType = $('#addressType').val();

                // Show relevant blocks based on the selected address type
                if (addressType == 1) {
                    $('.division-block, .district-block, .upazila-block, .union-block, .ward-block')
                        .show();

                } else if (addressType == 2) {
                    $('.division-block, .district-block, .city-corporation-block, .thana-block, .ward-block')
                        .show();
                } else if (addressType == 3) {
                    $('.division-block, .district-block, .upazila-block, .pourashava-block, .ward-block')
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

            $(document).on("change", "#divisionId", function() {
                var divisionId = $("#divisionId").val();
                $('#districtId').html('<option value="">@lang('english.SELECT_DISTRICT_OPT')</option>');
                $('#cityCorporationId').html(
                    '<option value="">@lang('english.SELECT_CITY_CORPORATION_OPT')</option>');
                $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
                $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
                $('#pourashavaId').html(
                    '<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');
                $('#unionId').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                $('#wardId').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');

                $.ajax({
                    url: "{{ URL::to('member/get-district') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        division_id: divisionId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#districtId').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                    }
                });
            });

            $(document).on("change", "#districtId", function() {

                var districtId = $("#districtId").val();
                var addressType = $('#addressType').val();

                $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
                $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
                $('#unionId').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                $('#wardId').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');
                $('#pourashavaId').html(
                    '<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');

                var url = "{{ URL::to('member/get-upazila') }}";
                if (addressType == 2) {
                    var url = "{{ URL::to('member/get-city-corporation') }}";
                }

                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        district_id: districtId
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (addressType == 2) {
                            $('#cityCorporationId').html(res.html);
                        } else {
                            $('#upazilaId').html(res.html);
                        }
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                    }
                });
            });

            $(document).on("change", "#upazilaId", function() {

                var upazilaId = $("#upazilaId").val();
                var districtId = $("#districtId").val();
                var addressType = $('#addressType').val();

                $('#unionId').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                $('#wardId').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');

                var url = "{{ URL::to('member/get-union') }}";
                if (addressType == 3) {
                    var url = "{{ URL::to('member/get-pourashava') }}";
                }

                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        upazila_id: upazilaId,
                        district_id: districtId
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (addressType == 3) {
                            $('#pourashavaId').html(res.html);
                        } else {
                            $('#unionId').html(res.html);
                        }
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                    }
                });
            });

            $(document).on("change", "#unionId, #thanaId, #pourashavaId", function() {

                var unionId = $("#unionId").val();
                var cityCorporationId = $("#cityCorporationId").val();
                var thanaId = $("#thanaId").val();
                var pourashavaId = $("#pourashavaId").val();
                var addressType = $('#addressType').val();

                $.ajax({
                    url: "{{ URL::to('member/get-ward') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        union_id: unionId,
                        city_corporation_id: cityCorporationId,
                        thana_id: thanaId,
                        pourashava_id: pourashavaId,
                        address_type: addressType,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#wardId').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        //    App.unblockUI();
                    }
                }); //ajax
                App.unblockUI();
            });

            $(document).on("change", "#cityCorporationId", function() {

                var cityCorporationId = $("#cityCorporationId").val();

                $.ajax({
                    url: "{{ URL::to('member/get-thana') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        city_corporation_id: cityCorporationId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#thanaId').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                    }
                });

            });

            function togglePresentAddressBlocks() {
                // Hide all address blocks initially
                $('.present-city-corporation-block, .present-upazila-block, .present-union-block, .present-thana-block, .present-pourashava-block, .present-pourashava-type-block, .present-ward-block')
                    .hide();

                // Show specific blocks based on the selected address type
                var presentAddressType = $('#presentAddressType').val();
                if (presentAddressType == 1) {
                    $('.present-upazila-block, .present-union-block, .present-ward-block')
                        .show();
                } else if (presentAddressType == 2) {
                    $('.present-city-corporation-block, .present-thana-block, .present-ward-block')
                        .show();
                } else if (presentAddressType == 3) {
                    $('.present-upazila-block, .present-pourashava-block, .present-pourashava-type-block, .present-ward-block')
                        .show();
                }
            }

            // Initial toggle on page load
            togglePresentAddressBlocks();

            // On address type change
            $('#presentAddressType').change(function() {
                togglePresentAddressBlocks();

                // Trigger change event on #divisionIdp
                $('#presentDivisionId').trigger('change');
            });



            $(document).on("change", "#presentDivisionId", function() {
                var presentDivisionId = $("#presentDivisionId").val();

                $('#presentDistrictId').html(
                    '<option value="">@lang('english.SELECT_DISTRICT_OPT')</option>');
                $('#presentCityCorporationId').html(
                    '<option value="">@lang('english.SELECT_CITY_CORPORATION_OPT')</option>');
                $('#presentUpazilaId').html(
                    '<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
                $('#presentThanaId').html(
                    '<option value="">@lang('english.SELECT_THANA_OPT')</option>');
                $('#presentPourashavaId').html(
                    '<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');
                $('#presentUnionId').html(
                    '<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                $('#presentWardId').html(
                    '<option value="">@lang('english.SELECT_WARD_OPT')</option>');

                $.ajax({
                    url: "{{ URL::to('member/get-district') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        division_id: presentDivisionId,
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#presentDistrictId').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                    }
                });
            });

            $(document).on("change", "#presentDistrictId", function() {

                var presentDistrictId = $("#presentDistrictId").val();
                var presentAddressType = $('#presentAddressType').val();

                $('#presentUpazilaId').html(
                    '<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
                $('#presentThanaId').html(
                    '<option value="">@lang('english.SELECT_THANA_OPT')</option>');
                $('#presentUnionId').html(
                    '<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                $('#presentWardId').html(
                    '<option value="">@lang('english.SELECT_WARD_OPT')</option>');
                $('#presentPourashavaId').html(
                    '<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');

                var url = "{{ URL::to('member/get-upazila') }}";
                if (presentAddressType == 2) {
                    var url = "{{ URL::to('member/get-city-corporation') }}";
                }

                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        district_id: presentDistrictId,
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (presentAddressType == 2) {
                            $('#presentCityCorporationId').html(res.html);
                        } else {
                            $('#presentUpazilaId').html(res.html);
                        }
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                    }
                });
            });

            $(document).on("change", "#presentUpazilaId", function() {

                var presentUpazilaId = $("#presentUpazilaId").val();
                var presentDistrictId = $("#presentDistrictId").val();
                var presentAddressType = $('#presentAddressType').val();

                $('#unionIdp').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                $('#wardIdp').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');

                var url = "{{ URL::to('member/get-union') }}";
                if (presentAddressType == 3) {
                    var url = "{{ URL::to('member/get-pourashava') }}";
                }

                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        upazila_id: presentUpazilaId,
                        district_id: presentDistrictId,
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (presentAddressType == 3) {
                            $('#presentPourashavaId').html(res.html);
                        } else {
                            $('#presentUnionId').html(res.html);
                        }
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                    }
                });
            });

            $(document).on("change", "#presentUnionId, #presentThanaId, #presentPourashavaId",
                function() {

                    var presentUnionId = $("#presentUnionId").val();
                    var presentCityCorporationId = $("#presentCityCorporationId").val();
                    var presentThanaId = $("#presentThanaId").val();
                    var presentPourashavaId = $("#presentPourashavaId").val();
                    var presentAddressType = $('#presentAddressType').val();

                    $.ajax({
                        url: "{{ URL::to('member/get-ward') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content')
                        },
                        data: {
                            union_id: presentUnionId,
                            city_corporation_id: presentCityCorporationId,
                            thana_id: presentThanaId,
                            pourashava_id: presentPourashavaId,
                            address_type: presentAddressType,
                            address: "present",
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true
                            });
                        },
                        success: function(res) {
                            $('#presentWardId').html(res.html);
                            $('.tooltips').tooltip();
                            $(".js-source-states").select2();
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            //    App.unblockUI();
                        }
                    }); //ajax
                });


            $(document).on("change", "#presentCityCorporationId", function() {
                var presentCityCorporationId = $("#presentCityCorporationId").val();

                $.ajax({
                    url: "{{ URL::to('member/get-thana') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        city_corporation_id: presentCityCorporationId,
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#presentThanaId').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                    }
                });

            });

            // Initially hide the div
            $('#trainedInfo').hide();
            // Show/Hide div based on checkbox state
            $('#isTrained').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#trainedInfo').show(); // Show div if checkbox is checked
                } else {
                    $('#trainedInfo').hide(); // Hide div if checkbox is unchecked
                }
            });

        });
    </script>
@stop
