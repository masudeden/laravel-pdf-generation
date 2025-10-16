@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.UPDATE') @lang('english.MEMBER') @lang('english.INFORMATION')
                </div>
            </div>
            <div class="portlet-body form">

                {{ Form::model($member, ['role' => 'form', 'url' => '#', 'files' => true, 'class' => 'form-horizontal', 'id' => 'updateMemberForm']) }}
                {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                <input type="hidden" name="member_id" value="{{ $member->id }}" id="memberInfo">
                <input type="hidden" name="member_from" value="{{ $member->member_from ?? '1' }}"
                    id="memberFrom">
                <div class="form-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">@lang('english.NAME') :<span
                                        class="required"> *
                                    </span></label>
                                <div class="col-md-8">
                                    @if ($member->nid_verified == '1')
                                        {{ Form::text('name', old('name') ?? $member->memberNidInfo->name, ['id' => 'name', 'disabled' => true, 'class' => 'form-control readonly-block', 'placeholder' => 'Enter name (English)']) }}
                                    @else
                                        {{ Form::text('name', old('name') ?? $member->memberNidInfo->name, ['id' => 'name', 'class' => 'form-control', 'placeholder' => 'Enter name (English)']) }}
                                    @endif
                                    <span class="help-block text-danger">
                                        {{ $errors->first('name') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 control-label">@lang('english.NAME_BN') :<span
                                        class="required"> *
                                    </span></label>
                                <div class="col-md-8">
                                    @if ($member->nid_verified == '1')
                                        {{ Form::text('name_bn', old('name_bn') ?? $member->memberNidInfo->name_bn, ['id' => 'name_bn', 'disabled' => true, 'class' => 'form-control readonly-block']) }}
                                    @else
                                        {{ Form::text('name_bn', old('name_bn') ?? $member->memberNidInfo->name_bn, ['id' => 'name_bn', 'class' => 'form-control', 'placeholder' => 'Enter your name (Bangla)']) }}
                                    @endif
                                    <span class="help-block text-danger">
                                        {{ $errors->first('name_bn') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 control-label">@lang('english.FATHERS_NAME') :<span
                                        class="required"> *
                                    </span></label>
                                <div class="col-md-8">
                                    @if ($member->nid_verified == '1')
                                        {{ Form::text('fathers_name', old('fathers_name') ?? $member->memberNidInfo->fathers_name, ['id' => 'name', 'disabled' => true, 'class' => 'form-control readonly-block']) }}
                                    @else
                                        {{ Form::text('fathers_name', old('fathers_name') ?? $member->memberNidInfo->fathers_name, ['id' => 'fatherName', 'class' => 'form-control', 'placeholder' => 'Enter your father\'s name']) }}
                                    @endif
                                    <span class="help-block text-danger">
                                        {{ $errors->first('fathers_name') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 control-label">@lang('english.MOTHERS_NAME') :<span
                                        class="required"> *
                                    </span></label>
                                <div class="col-md-8">
                                    @if ($member->nid_verified == '1')
                                        {{ Form::text('mothers_name', old('mothers_name') ?? $member->memberNidInfo->mothers_name, ['id' => 'name', 'disabled' => true, 'class' => 'form-control readonly-block']) }}
                                    @else
                                        {{ Form::text('mothers_name', old('mothers_name') ?? $member->memberNidInfo->mothers_name, ['id' => 'motherName', 'class' => 'form-control', 'placeholder' => 'Enter your mother\'s name']) }}
                                    @endif
                                    <span class="help-block text-danger">
                                        {{ $errors->first('mothers_name') }}</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-4 control-label">{{ trans('english.MOBILE') }} :
                                    <span class="required"> *</span>
                                </label>
                                <div class="col-md-8">
                                    <div class="input-icon">
                                        <i class="fas fa-mobile"></i>
                                        {{-- @if ($member->member_from == '2' && $member->nid_verified == '2') --}}
                                        {{ Form::text('mobile_no', old('mobile_no'), ['id' => 'mobileNo', 'class' => 'form-control integer-only', 'placeholder' => 'Enter Mobile Number']) }}
                                        {{-- @else
                                            {{ Form::text('mobile_no', old('mobile_no'), ['id' => 'mobileNo', 'class' => 'form-control integer-only readonly-block', 'readonly' => true, 'placeholder' => 'Enter Mobile Number']) }}
                                        @endif --}}
                                    </div>
                                    <span class="help-block text-danger">
                                        {{ $errors->first('mobile_no') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="col-md-4 control-label">@lang('english.BLOOD_GROUP') :<span
                                        class="required">
                                    </span></label>
                                <div class="col-md-8">
                                    {!! Form::select(
                                        'blood_group',
                                        $bloodGroupList,
                                        $member->memberPersonalInfo->blood_group ?? '',
                                        [
                                            'class' => 'form-control js-source-states',
                                            'id' => 'bloodGroup',
                                        ],
                                    ) !!}
                                    <span class="help-block text-danger">
                                        {{ $errors->first('blood_group') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 control-label">{{ trans('english.EMAIL') }}
                                    :<span class="required">
                                    </span></label>
                                <div class="col-md-8">
                                    <div class="input-icon">
                                        <i class="fa fa-envelope"></i>
                                        {{ Form::text('email', old('email'), ['id' => 'email', 'class' => 'form-control', 'placeholder' => 'Enter Email Address', 'autocomplete' => 'new-email']) }}
                                    </div>
                                    <span class="help-block text-danger">
                                        {{ $errors->first('email') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 control-label">{{ trans('english.NID_NO') }} :
                                    <span class="required"> *</span>
                                </label>
                                <div class="col-md-8">
                                    @if ($member->nid_verified == '2')
                                        {{ Form::text('nid_no', old('nid_no') ?? $member->memberNidInfo->nid_no, ['id' => 'nidNo', 'class' => 'form-control integer-only', 'placeholder' => 'Enter NID Number']) }}
                                    @else
                                        {{ Form::text('nid_no', old('nid_no') ?? $member->memberNidInfo->nid_no, ['id' => 'nidNo', 'readonly' => true, 'class' => 'form-control integer-only readonly-block', 'placeholder' => 'Enter NID Number']) }}
                                    @endif
                                    <span class="help-block text-danger">
                                        {{ $errors->first('nid_no') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 control-label"
                                    for="fromDate">@lang('english.DATE_OF_BIRTH'):<span class="required">
                                        *</span></label>
                                <div class="col-md-8">
                                    @if ($member->nid_verified == '2')
                                        <div class="input-group date datepicker">
                                            {{ Form::text('date_of_birth', isset($member->memberNidInfo->date_of_birth) ? $member->memberNidInfo->date_of_birth : null, ['id' => 'startDate', 'class' => 'form-control', 'placeholder' => 'DD/MM/YYYY', 'readonly' => '']) }}
                                            <span class="input-group-btn">
                                                <button class="btn default reset-date" type="button"
                                                    remove="fromDate">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                                <button
                                                    class="btn default date-set border-right-radius-3"
                                                    type="button">
                                                    <i class="fa fa-calendar"></i>
                                                </button>
                                            </span>
                                        </div>
                                        <span
                                            class="text-danger">{{ $errors->first('date_of_birth') }}</span>
                                    @else
                                        {{ Form::text('date_of_birth', old('date_of_birth') ?? $member->memberNidInfo->date_of_birth, ['id' => 'dateOfBirth', 'readonly' => true, 'class' => 'form-control readonly-block', 'placeholder' => 'Enter Date of Birth', 'readonly' => '']) }}
                                    @endif
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-md-4 control-label">{{ trans('english.GENDER') }} :
                                    <span class="required"> *</span>
                                </label>
                                <div class="col-md-8" style="margin-top: 6px;">
                                    @foreach ($genderList as $key => $value)
                                        <label
                                            style="display: inline-flex; margin-right: 15px !important; align-items: center;">
                                            <input type="radio" name="gender" class="gender"
                                                style="margin-left: 0px; margin-right: 5px"
                                                value="{{ $key }}"
                                                id="gender_{{ $key }}"
                                                {{ old('gender', $member->gender ?? '') == $key ? 'checked' : '' }}>
                                            {{ $value }}
                                        </label>
                                    @endforeach
                                    <span class="help-block text-danger">
                                        {{ $errors->first('gender') }}</span>
                                </div>
                            </div>
                            {{-- <div class="form-group">
                                <label class="col-md-4 control-label">{{ trans('english.CERTIFICATE_NO') }}
                                    :<span class="required">
                                    </span></label>
                                <div class="col-md-8">
                                    {{ Form::text('certificate_no', old('certificate_no') ?? $member->certificate_no, ['id' => 'certificate_no', 'class' => 'form-control', 'placeholder' => 'Enter Certificate Number']) }}
                                    <span class="help-block text-danger">
                                        {{ $errors->first('certificate_no') }}</span>
                                </div>
                            </div> --}}
                        </div>
                    </div>


                    <div class="row">
                        <div class="col-md-6">
                            <fieldset class="permanent-address-fieldset">

                                <p class="address-info-title">@lang('english.PERMANENT') @lang('english.ADDRESS')
                                    @lang('english.INFORMATION') @lang('english.FROM') @lang('english.MEMBER') </p>

                                <div class="row permanent-address-row">
                                    <div class="form-group address-type-prev">
                                        <label class="col-md-4 control-label"
                                            for="addressType">@lang('english.PERMANENT')
                                            @lang('english.ADDRESS')
                                            @lang('english.TYPE')<span class="text-danger">
                                                *</span></label>

                                        <div class="col-md-7">
                                            {!! Form::select(
                                                'permanent_address_type',
                                                $addressTypeList,
                                                $member->memberPermanentAddressInfo->address_type ?? 1,
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'addressType',
                                                ],
                                            ) !!}
                                            <span
                                                class="text-danger">{{ $errors->first('permanent_address_type') }}</span>
                                        </div>
                                    </div>


                                    <div class="form-group division-block {{ $member->memberPermanentAddressInfo->division_matched != 1 ? 'unmatched-class tooltips' : '' }}"
                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                        <label class="col-md-4 control-label"
                                            for="divisionId">@lang('english.DIVISION')<span
                                                class="text-danger">
                                                *</span></label>

                                        <div class="col-md-7">
                                            {!! Form::select(
                                                'division_id',
                                                $divisionList,
                                                $member->memberPermanentAddressInfo->division_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'divisionId',
                                                ],
                                            ) !!}
                                        </div>
                                    </div>
                                    <div class="form-group district-block {{ $member->memberPermanentAddressInfo->district_matched != 1 ? 'unmatched-class tooltips' : '' }}"
                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                        <label class="col-md-4 control-label"
                                            for="districtId">@lang('english.DISTRICT')<span
                                                class="text-danger">
                                                *</span></label>

                                        <div class="col-md-7">
                                            {!! Form::select(
                                                'district_id',
                                                $districtListPermanent,
                                                $member->memberPermanentAddressInfo->district_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'districtId',
                                                ],
                                            ) !!}
                                        </div>
                                    </div>

                                    <div class="form-group city-corporation-block {{ $member->memberPermanentAddressInfo->city_corporation_matched != 1 ? 'unmatched-class tooltips' : '' }}"
                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                        <label class="col-md-4 control-label"
                                            for="cityCorporationId">@lang('english.CITY_CORPORATION')<span
                                                class="text-danger">
                                                *</span></label>

                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'city_corporation_id',
                                                $cityCorporationListPermanent,
                                                $member->memberPermanentAddressInfo->city_corporation_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'cityCorporationId',
                                                ],
                                            ) !!}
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

                                    <div class="form-group upazila-block {{ $member->memberPermanentAddressInfo->upazila_matched != 1 ? 'unmatched-class tooltips' : '' }}"
                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                        <label class="col-md-4 control-label"
                                            for="upazilaId">@lang('english.UPAZILA')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'upazila_id',
                                                $upazilaListPermanent,
                                                $member->memberPermanentAddressInfo->upazila_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states customize-border-radius',
                                                    'id' => 'upazilaId',
                                                ],
                                            ) !!}
                                            <a class="tooltips create-upazila create-dynamic-data"
                                                data-toggle="modal" data-target="#createUpazilaModal"
                                                href="#createUpazilaModal" data-type-id="permanent"
                                                title="@lang('english.CREATE_NEW') @lang('english.UPAZILA')"
                                                data-container="body" data-trigger="hover"
                                                data-placement="top">

                                                <span class="btn btn-success btn-xs">
                                                    <i class='fa fa-plus'></i>&nbsp;
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="form-group thana-block {{ $member->memberPermanentAddressInfo->upazila_matched != 1 ? 'unmatched-class tooltips' : '' }}"
                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                        <label class="col-md-4 control-label"
                                            for="thanaId">@lang('english.THANA')<span
                                                class="text-danger">
                                                *</span></label>

                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'thana_id',
                                                $thanaListPermanent,
                                                $member->memberPermanentAddressInfo->upazila_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states customize-border-radius',
                                                    'id' => 'thanaId',
                                                ],
                                            ) !!}
                                            <a class="tooltips create-thana create-dynamic-data"
                                                data-toggle="modal" data-target="#createThanaModal"
                                                href="#createThanaModal" data-type-id="permanent"
                                                title="@lang('english.CREATE_NEW') @lang('english.THANA')"
                                                data-container="body" data-trigger="hover"
                                                data-placement="top">

                                                <span class="btn btn-success btn-xs">
                                                    <i class='fa fa-plus'></i>&nbsp;
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="form-group pourashava-block {{ $member->memberPermanentAddressInfo->pourashava_matched != 1 ? 'unmatched-class tooltips' : '' }}"
                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                        <label class="col-md-4 control-label"
                                            for="pourashavaId">@lang('english.POURASHAVA')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'pourashava_id',
                                                $pourashavaListPermanent,
                                                $member->memberPermanentAddressInfo->pourashava_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'pourashavaId',
                                                ],
                                            ) !!}
                                            <a class="tooltips create-pourashava create-dynamic-data"
                                                data-toggle="modal"
                                                data-target="#createPourashavaModal"
                                                href="#createPourashavaModal" data-type-id="permanent"
                                                title="@lang('english.CREATE_NEW') @lang('english.POURASHAVA')"
                                                data-container="body" data-trigger="hover"
                                                data-placement="top">

                                                <span class="btn btn-success btn-xs">
                                                    <i class='fa fa-plus'></i>&nbsp;
                                                </span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="form-group union-block {{ $member->memberPermanentAddressInfo->union_matched != 1 ? 'unmatched-class tooltips' : '' }}"
                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                        <label class="col-md-4 control-label"
                                            for="unionId">@lang('english.UNION')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'union_id',
                                                $unionListPermanent,
                                                $member->memberPermanentAddressInfo->union_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'unionId',
                                                ],
                                            ) !!}
                                            <a class="tooltips create-union create-dynamic-data"
                                                data-toggle="modal" data-target="#createUnionModal"
                                                href="#createUnionModal" data-type-id="permanent"
                                                title="@lang('english.CREATE_NEW') @lang('english.UNION')"
                                                data-container="body" data-trigger="hover"
                                                data-placement="top">
                                                <span class="btn btn-success btn-xs">
                                                    <i class='fa fa-plus'></i>&nbsp;
                                                </span>
                                            </a>
                                        </div>
                                        <div class="col-md-4"></div>
                                        @if ($member->memberPermanentAddressInfo->union_matched != 1)
                                            <div class="col-md-7 union-text text-danger">From User:
                                                {{ $member->memberPermanentAddressInfo->address_type == 1 ? $member->memberPermanentAddressInfo->union_or_ward_nid : null }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="form-group post-office-block">
                                        <label class="col-md-4 control-label"
                                            for="post_office">@lang('english.POST_OFFICE')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7">
                                            <input type="text" name="post_office"
                                                value="{{ $member->memberPermanentAddressInfo->post_office ?? '' }}"
                                                class="form-control" id="postOffice"
                                                placeholder="Enter post office, postal code">
                                        </div>
                                    </div>

                                    <div class="form-group ward-block {{ $member->memberPermanentAddressInfo->ward_matched != 1 ? 'unmatched-class tooltips' : '' }}"
                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                        <label class="col-md-4 control-label"
                                            for="wardId">@lang('english.WARD')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'ward_id',
                                                $wardListPermanent,
                                                $member->memberPermanentAddressInfo->ward_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'wardId',
                                                ],
                                            ) !!}
                                            <a class="tooltips create-ward create-dynamic-data"
                                                data-toggle="modal" data-target="#createWardModal"
                                                href="#createWardModal" data-type-id="permanent"
                                                title="@lang('english.CREATE_NEW') @lang('english.WARD')"
                                                data-container="body" data-trigger="hover"
                                                data-placement="top">
                                                <span class="btn btn-success btn-xs">
                                                    <i class='fa fa-plus'></i>&nbsp;
                                                </span>
                                            </a>
                                        </div>
                                        <div class="col-md-4"></div>
                                        @if ($member->memberPermanentAddressInfo->ward_matched != 1)
                                            <div class="col-md-7 ward-text text-danger">From User:
                                                {{ $member->memberPermanentAddressInfo->address_type != 1 ? $member->memberPermanentAddressInfo->union_or_ward_nid : ($member->memberPermanentAddressInfo->address_type == 1 ? $member->memberPermanentAddressInfo->ward_for_union_porishod_nid : null) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="form-group village-block">
                                        <label class="col-md-4 control-label"
                                            for="village">@lang('english.VILLAGE_OR_AREA')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7">
                                            <textarea name="village" class="form-control" id="village"
                                                placeholder="Enter village or area">{{ $member->memberPermanentAddressInfo->village ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                            </fieldset>
                        </div>
                        <div class="col-md-6 permanent-address-readonly-block">
                            <fieldset class="">

                                <p class="address-info-title">@lang('english.PERMANENT') @lang('english.ADDRESS')
                                    @lang('english.INFORMATION') @lang('english.FROM')
                                    @if ($member->member_from == 2 && $member->nid_verified == 2)
                                        @lang('english.EXCEL')
                                    @elseif($member->member_from == 1 || $member->member_from == 3 || $member->member_from == 4)
                                        @lang('english.USER')
                                    @elseif($member->nid_verified == 1)
                                        @lang('english.NID')
                                    @else
                                        @lang('english.USER')
                                    @endif
                                </p>

                                <div class="row permanent-address-label">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"
                                            for="">@lang('english.DIVISION') :</label>
                                        <div class="col-md-7">
                                            <span
                                                class="form-control">{{ $member->memberPermanentAddressInfo->division_nid ?? '' }}</span>
                                        </div>
                                    </div>
                                    {{-- <div class="form-group">
                                        <label class="col-md-4 control-label"
                                            for="">@lang('english.REGION') :</label>

                                        <div class="col-md-7">
                                            <span
                                                class="form-control">{{ $member->memberPermanentAddressInfo->region_nid ?? '' }}</span>
                                        </div>
                                    </div> --}}
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"
                                            for="">@lang('english.DISTRICT') :</label>

                                        <div class="col-md-7">
                                            <span
                                                class="form-control">{{ $member->memberPermanentAddressInfo->district_nid ?? '' }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label"
                                            for="">@lang('english.UPAZILA') :</label>
                                        <div class="col-md-7">
                                            <span
                                                class="form-control">{{ $member->memberPermanentAddressInfo->upazila_nid ?? '' }}</span>
                                        </div>
                                    </div>
                                    @if ($member->memberPermanentAddressInfo->city_corporation_or_pourashava_nid)
                                        <div class="form-group">
                                            <label class="col-md-4 control-label"
                                                for="">@lang('english.CITY_CORPORATION_POURASHAVA')
                                                :</label>
                                            <div class="col-md-7">
                                                <span
                                                    class="form-control">{{ $member->memberPermanentAddressInfo->city_corporation_or_pourashava_nid ?? '' }}</span>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"
                                            for="">@lang('english.POST_OFFICE') :</label>
                                        <div class="col-md-7">
                                            <span
                                                class="form-control">{{ $member->memberPermanentAddressInfo->post_office_nid ?? '' }}</span>
                                        </div>
                                    </div>

                                    @if (isset($member->memberPermanentAddressInfo->union_or_ward_nid))
                                        <div class="form-group">
                                            <label class="col-md-4 control-label"
                                                for="">@lang('english.UNION')
                                                @lang('english.OR')
                                                @lang('english.WARD') :</label>
                                            <div class="col-md-7">
                                                <span
                                                    class="form-control">{{ $member->memberPermanentAddressInfo->union_or_ward_nid ?? '' }}</span>
                                            </div>
                                        </div>
                                    @endif

                                    @if (isset($member->memberPermanentAddressInfo->ward_for_union_porishod_nid))
                                        <div class="form-group">
                                            <label class="col-md-4 control-label"
                                                for="">@lang('english.WARD')
                                                @lang('english.FOR')
                                                @lang('english.UNION') :</label>
                                            <div class="col-md-7">
                                                <span
                                                    class="form-control">{{ $member->memberPermanentAddressInfo->ward_for_union_porishod_nid ?? '' }}</span>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="form-group">
                                        <label class="col-md-4 control-label"
                                            for="">@lang('english.VILLAGE_OR_AREA') :</label>
                                        <div class="col-md-7">
                                            <textarea disabled class="form-control">{{ $member->memberPermanentAddressInfo->village_nid ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                            </fieldset>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">

                            <fieldset class="present-address-block">
                                <p class="address-info-title">@lang('english.PRESENT') @lang('english.ADDRESS')
                                    @lang('english.INFORMATION')</p>
                                <div class="form-group input-group">
                                    <label class="col-md-10"
                                        for="toggleCheckbox">@lang('english.SAME_AS_PERMANENT_ADDRESS')?</label>
                                    <div class="col-md-2 md-checkbox has-success">
                                        {!! Form::checkbox(
                                            'same_as_permanent_address',
                                            1,
                                            $member->memberPresentAddressInfo->same_as_permanent == '1' ? true : '',
                                            [
                                                'id' => 'toggleCheckbox',
                                                'class' => 'md-check permanent-checkbox',
                                            ],
                                        ) !!}
                                        <label for="toggleCheckbox">
                                            <span class="inc"></span>
                                            <span
                                                class="check mark-caheck same-as-permanent-address-check"></span>
                                            <span
                                                class="box mark-caheck same-as-permanent-address"></span>
                                        </label>
                                    </div>
                                </div>

                                <div class="present-address-div">
                                    <div class="form-group present-address-type-block">
                                        <label class="col-md-4 control-label"
                                            for="presentAddressType">@lang('english.ADDRESS')
                                            @lang('english.TYPE')<span class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7">
                                            {!! Form::select(
                                                'address_type_p',
                                                $addressTypeList,
                                                $member->memberPresentAddressInfo->address_type ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'presentAddressType',
                                                ],
                                            ) !!}
                                            <span
                                                class="text-danger">{{ $errors->first('address_type_p') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group division-block-p">
                                        <label class="col-md-4 control-label"
                                            for="divisionIdp">@lang('english.DIVISION')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7">
                                            {!! Form::select(
                                                'division_id_p',
                                                $divisionList,
                                                $member->memberPresentAddressInfo->division_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'divisionIdp',
                                                ],
                                            ) !!}
                                        </div>
                                    </div>

                                    <div class="form-group district-block-p">
                                        <label class="col-md-4 control-label"
                                            for="districtIdp">@lang('english.DISTRICT')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7">
                                            {!! Form::select(
                                                'district_id_p',
                                                $districtList,
                                                $member->memberPresentAddressInfo->district_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'districtIdp',
                                                ],
                                            ) !!}
                                        </div>
                                    </div>

                                    <div class="form-group city-corporation-block-p">
                                        <label class="col-md-4 control-label"
                                            for="cityCorporationIdp">@lang('english.CITY_CORPORATION')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'city_corporation_id_p',
                                                $cityCorporationList,
                                                $member->memberPresentAddressInfo->city_corporation_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'cityCorporationIdp',
                                                ],
                                            ) !!}
                                            @if (Helper::isPermissionExists('city-corporation.createModal'))
                                                <a class="tooltips create-present-city-corporation create-dynamic-data add-new-city-corporation"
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
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group upazila-block-p">
                                        <label class="col-md-4 control-label"
                                            for="upazilaIdp">@lang('english.UPAZILA')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'upazila_id_p',
                                                $upazilaList,
                                                $member->memberPresentAddressInfo->upazila_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'upazilaIdp',
                                                ],
                                            ) !!}
                                            <a class="tooltips create-present-upazila create-dynamic-data add-new-upazila"
                                                data-toggle="modal" data-target="#createUpazilaModal"
                                                href="#createUpazilaModal" data-type-id="present"
                                                title="@lang('english.CREATE_NEW') @lang('english.UPAZILA')"
                                                data-container="body" data-trigger="hover"
                                                data-placement="top">

                                                <span class="btn btn-success btn-xs">
                                                    <i class='fa fa-plus'></i>&nbsp;
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="form-group thana-block-p">
                                        <label class="col-md-4 control-label"
                                            for="thanaIdp">@lang('english.THANA')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'thana_id_p',
                                                $thanaList,
                                                $member->memberPresentAddressInfo->upazila_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'thanaIdp',
                                                ],
                                            ) !!}
                                            <a class="tooltips create-present-thana create-dynamic-data add-new-thana"
                                                data-toggle="modal" data-target="#createThanaModal"
                                                href="#createThanaModal" data-type-id="present"
                                                title="@lang('english.CREATE_NEW') @lang('english.THANA')"
                                                data-container="body" data-trigger="hover"
                                                data-placement="top">

                                                <span class="btn btn-success btn-xs">
                                                    <i class='fa fa-plus'></i>&nbsp;
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="form-group pourashava-block-p">
                                        <label class="col-md-4 control-label"
                                            for="pourashavaIdp">@lang('english.POURASHAVA')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'pourashava_id_p',
                                                $pourashavaList,
                                                $member->memberPresentAddressInfo->pourashava_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'pourashavaIdp',
                                                ],
                                            ) !!}
                                            <a class="tooltips create-present-pourashava create-dynamic-data add-new-pourashava"
                                                data-toggle="modal"
                                                data-target="#createPourashavaModal"
                                                href="#createPourashavaModal" data-type-id="present"
                                                title="@lang('english.CREATE_NEW') @lang('english.POURASHAVA')"
                                                data-container="body" data-trigger="hover"
                                                data-placement="top">

                                                <span class="btn btn-success btn-xs">
                                                    <i class='fa fa-plus'></i>&nbsp;
                                                </span>
                                            </a>
                                        </div>
                                    </div>

                                    <div class="form-group union-block-p">
                                        <label class="col-md-4 control-label"
                                            for="unionIdp">@lang('english.UNION')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select(
                                                'union_id_p',
                                                $unionList,
                                                $member->memberPresentAddressInfo->union_id ?? '',
                                                [
                                                    'class' => 'form-control js-source-states',
                                                    'id' => 'unionIdp',
                                                ],
                                            ) !!}

                                            <a class="tooltips create-present-union create-dynamic-data add-new-union"
                                                data-toggle="modal" data-target="#createUnionModal"
                                                href="#createUnionModal" data-type-id="present"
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
                                            @if (empty($member->memberPresentAddressInfo->union_id))
                                                <span class="ward-text text-danger">From User:
                                                    {{ $member->memberPresentAddressInfo->address_type == 1 ? $member->memberPresentAddressInfo->union_or_ward_nid : null }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group post-office-p">
                                        <label class="col-md-4 control-label"
                                            for="postOfficep">@lang('english.POST_OFFICE')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7">
                                            <input type="text" name="post_office_p"
                                                value="{{ $member->memberPresentAddressInfo->post_office ?? '' }}"
                                                class="form-control" id="postOfficep"
                                                placeholder="Enter post office, postal code">
                                        </div>
                                    </div>
                                    <div class="form-group ward-block-p">
                                        <label class="col-md-4 control-label"
                                            for="wardIdp">@lang('english.WARD')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7 col-xs-11 with-create">
                                            {!! Form::select('ward_id_p', $wardList, $member->memberPresentAddressInfo->ward_id ?? '', [
                                                'class' => 'form-control js-source-states',
                                                'id' => 'wardIdp',
                                            ]) !!}
                                            <a class="tooltips create-present-ward create-dynamic-data add-new-ward"
                                                data-toggle="modal" data-target="#createWardModal"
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
                                            @if (empty($member->memberPresentAddressInfo->ward_id))
                                                <span class="ward-text text-danger">From User:
                                                    {{ $member->memberPresentAddressInfo->ward_nid ?? null }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="form-group village-block-p">
                                        <label class="col-md-4 control-label"
                                            for="villagep">@lang('english.VILLAGE_OR_AREA')<span
                                                class="text-danger">
                                                *</span></label>
                                        <div class="col-md-7">
                                            <textarea name="village_p" class="form-control" id="villagep"
                                                placeholder="Enter village or area">{{ $member->memberPresentAddressInfo->village ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div id="permanentAddressClone" style="display: none;">
                                    <!-- Division -->
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">@lang('english.DIVISION')</label>
                                        <div class="col-md-7">
                                            <span class="form-control" id="cloneDivision"></span>
                                        </div>
                                    </div>

                                    <!-- District -->
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">@lang('english.DISTRICT')</label>
                                        <div class="col-md-7">
                                            <span class="form-control" id="cloneDistrict"></span>
                                        </div>
                                    </div>

                                    <!-- City Corporation -->
                                    <div class="form-group" id="cloneCityCorporationBlock">
                                        <label
                                            class="col-md-4 control-label">@lang('english.CITY_CORPORATION')</label>
                                        <div class="col-md-7">
                                            <span class="form-control"
                                                id="cloneCityCorporation"></span>
                                        </div>
                                    </div>

                                    <!-- Upazila -->
                                    <div class="form-group" id="cloneUpazilaBlock">
                                        <label
                                            class="col-md-4 control-label">@lang('english.UPAZILA')</label>
                                        <div class="col-md-7">
                                            <span class="form-control" id="cloneUpazila"></span>
                                        </div>
                                    </div>

                                    <!-- Thana -->
                                    <div class="form-group" id="cloneThanaBlock">
                                        <label
                                            class="col-md-4 control-label">@lang('english.THANA')</label>
                                        <div class="col-md-7">
                                            <span class="form-control" id="cloneThana"></span>
                                        </div>
                                    </div>

                                    <!-- Pourashava -->
                                    <div class="form-group" id="clonePourashavaBlock">
                                        <label
                                            class="col-md-4 control-label">@lang('english.POURASHAVA')</label>
                                        <div class="col-md-7">
                                            <span class="form-control" id="clonePourashava"></span>
                                        </div>
                                    </div>

                                    <!-- Union -->
                                    <div class="form-group" id="cloneUnionBlock">
                                        <label
                                            class="col-md-4 control-label">@lang('english.UNION')</label>
                                        <div class="col-md-7">
                                            <span class="form-control" id="cloneUnion"></span>
                                        </div>
                                    </div>

                                    <!-- Post Office -->
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">@lang('english.POST_OFFICE')</label>
                                        <div class="col-md-7">
                                            <span class="form-control" id="clonePostOffice"></span>
                                        </div>
                                    </div>

                                    <!-- Ward -->
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">@lang('english.WARD')</label>
                                        <div class="col-md-7">
                                            <span class="form-control" id="cloneWard"></span>
                                        </div>
                                    </div>

                                    <!-- Village or Area -->
                                    <div class="form-group">
                                        <label
                                            class="col-md-4 control-label">@lang('english.VILLAGE_OR_AREA')</label>
                                        <div class="col-md-7">
                                            <textarea class="form-control" id="cloneVillage" readonly>

                                            </textarea>
                                        </div>
                                    </div>
                                </div>

                            </fieldset>
                        </div>
                        <div class="col-md-6 margin-top-15">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-7">
                                        <label class="control-label col-md-7"> Photo: </label>
                                        <div class="col-md-5">
                                            <div class="fileinput fileinput-new"
                                                data-provides="fileinput">
                                                <div class="fileinput-preview thumbnail"
                                                    style="width: 100px; height: 100px;">
                                                    @if (!empty($member->photo) && file_exists(public_path('storage/' . $member->photo)))
                                                        <img src="{{ asset('public/storage/' . $member->photo) }}"
                                                            class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                                            alt="{{ $member->name ?? '' }}" />
                                                    @else
                                                        <img src="{{ asset('public/img/unknown.png') }}"
                                                            alt="">
                                                    @endif
                                                </div>

                                                <div>
                                                    <span class="btn default btn-file">
                                                        <span class="fileinput-new"> Select image
                                                        </span>
                                                        <span class="fileinput-exists"> Change </span>
                                                        {{ Form::file('photo', ['id' => 'photo', 'class' => 'photo']) }}
                                                        {!! Form::hidden('photo', !empty($member->photo) ? $member->photo : null, [
                                                            'class' => 'prevPhoto',
                                                        ]) !!}
                                                    </span>
                                                    <span
                                                        class="help-block text-danger">{{ $errors->first('photo') }}</span>

                                                    @if (!empty($member->photo))
                                                        <a href="javascript:;"
                                                            class="btn red remove-btn"
                                                            data-dismiss="fileinput">{{ trans('english.REMOVE') }}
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
                                        </div>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="control-label col-md-5"> Signature:
                                        </label>
                                        <div class="col-md-7">
                                            <div class="fileinput fileinput-new"
                                                data-provides="fileinput">
                                                <div class="fileinput-preview thumbnail"
                                                    data-trigger="fileinput"
                                                    style="width: 100px; height: 100px;">
                                                    @if (!empty($member->signature) && file_exists(public_path('storage/' . $member->signature)))
                                                        <img src="{{ asset('public/storage/' . $member->signature) }}"
                                                            class="text-center img-responsive"
                                                            alt="{{ $member->name ?? '' }}" />
                                                    @else
                                                        <img src="{{ asset('public/img/no-image.png') }}"
                                                            alt="">
                                                    @endif
                                                </div>
                                                <div>
                                                    <span class="btn default btn-file">
                                                        <span class="fileinput-new"> Select image
                                                        </span>
                                                        <span class="fileinput-exists"> Change </span>
                                                        {{ Form::file('signature', ['id' => 'signature', 'class' => 'signature']) }}
                                                        {!! Form::hidden('signature', !empty($member->signature) ? $member->signature : null, [
                                                            'class' => 'prevSignature',
                                                        ]) !!}
                                                    </span>
                                                    <span
                                                        class="help-block text-danger">{{ $errors->first('signature') }}
                                                    </span>

                                                    @if (!empty($member->signature))
                                                        <a href="javascript:;"
                                                            class="btn red remove-btn"
                                                            data-dismiss="fileinput">{{ trans('english.REMOVE') }}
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
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4"></div>
                                <div class="col-md-8">
                                    <div class="clearfix margin-top-10">
                                        <span
                                            class="label label-danger">{{ trans('english.NOTE') }}</span>
                                        {{ trans('english.IMAGE_DESCRIPTION') }}
                                    </div>
                                </div>

                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-4"
                                    for="attachFile">@lang('english.THUMB_IMAGE') :</label>
                                <div class="col-md-8">
                                    <div class="fileinput fileinput-new member-thumb-image"
                                        data-provides="fileinput">
                                        <div class="input-group">
                                            <div class="form-control uneditable-input input-fixed input-medium"
                                                data-trigger="fileinput"
                                                style="width: 100%!important;">
                                                <i class="fa fa-file fileinput-exists"></i>&nbsp;
                                                <span
                                                    class="fileinput-filename">{{ !empty($member->thumb_image) ? basename($member->thumb_image) : null }}</span>
                                            </div>
                                            <span class="input-group-addon btn default btn-file">
                                                <span class="fileinput-new"> @lang('english.SELECT_FILE')
                                                </span>
                                                <span class="fileinput-exists"> @lang('english.CHANGE')
                                                </span>
                                                {{ Form::file('thumb_image', ['id' => 'thumbImage', 'class' => 'thumb-image']) }}
                                                {!! Form::hidden('thumb_image', !empty($member->thumb_image) ? $member->thumb_image : null, [
                                                    'class' => 'prevThumbImage',
                                                ]) !!}
                                            </span>
                                            <span
                                                class="help-block text-danger">{{ $errors->first('thumb_image') }}</span>
                                            @if (!empty($member->thumb_image))
                                                <a href="javascript:;"
                                                    class="input-group-addon btn red"
                                                    data-dismiss="fileinput"> @lang('english.REMOVE')</a>
                                            @else
                                                <a href="javascript:;"
                                                    class="input-group-addon btn red fileinput-exists"
                                                    data-dismiss="fileinput"> @lang('english.REMOVE')</a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="clearfix margin-top-10">
                                        <span class="label label-danger">@lang('english.NOTE')</span>
                                        @lang('english.IMAGE_DESCRIPTION')
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 control-label"> @lang('english.ALTERNATIVE')
                                    {{ trans('english.MOBILE') }}:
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
                                <label class="col-md-4 control-label"> @lang('english.LAND_PHONE'):
                                    <span class="required"> </span>
                                </label>
                                <div class="col-md-8">
                                    <div class="input-icon">
                                        <i class="fas fa-phone-alt" aria-hidden="true"></i>
                                        {{ Form::text('land_phone', old('land_phone'), ['id' => 'landPhone', 'class' => 'form-control integer-only', 'placeholder' => 'Enter Land Phone Number']) }}
                                    </div>
                                    <span class="help-block text-danger">
                                        {{ $errors->first('land_phone') }}</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-md-4 control-label"> @lang('english.ANSAR_ID'):
                                    <span class="required"> </span>
                                </label>
                                <div class="col-md-8">
                                    {{ Form::text('ansar_id', old('ansar_id'), ['id' => 'ansarId', 'class' => 'form-control integer-only', 'placeholder' => 'Enter Ansar Id']) }}
                                    <span class="help-block text-danger">
                                        {{ $errors->first('ansar_id') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <div class="row">
                        <div class="col-md-offset-5 col-md-7 col-xs-offset-3 col-xs-9">
                            <button class="btn btn-circle green" type="button" id="updateMember">
                                <i class="fa fa-check"></i> @lang('english.UPDATE')
                            </button>
                            <a href="{{ URL::to('/member?type=') . request('type') }}"
                                class="btn btn-circle btn-outline grey-salsa">@lang('english.CANCEL')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
        $(document).ready(function() {
            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-top-right",
                onclick: null
            };

            $(document).on("click", "#updateMember", function() {
                let urlParams = new URLSearchParams(window.location.search);
                let typeValue = urlParams.get('type');
                // Gather form data
                var formData = new FormData($('#updateMemberForm')[0]);
                $.ajax({
                    url: "{{ URL::to('member/update-member') }}",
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
                        $('#updateMember').prop("disabled", true);
                    },
                    success: function(res) {
                        toastr.success(res.message, res.heading, options);
                        setTimeout(function() {
                            // Dynamically create the URL with the status parameter
                            window.location.href =
                                "{{ URL::to('member') }}?type=" +
                                typeValue;
                        }, 1000);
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
                        $('#updateMember').prop("disabled", false);
                    }
                });
            });


            function toggleAddressBlocks() {
                // Hide all blocks initially
                $('.division-block, .district-block, .city-corporation-block, .upazila-block, .union-block, .thana-block, .pourashava-block')
                    .hide();

                // Get the selected address type
                var addressType = $('#addressType').val();

                // Show relevant blocks based on the selected address type
                if (addressType == 1) {
                    $('.division-block, .district-block, .upazila-block, .union-block')
                        .show();

                } else if (addressType == 2) {
                    $('.division-block, .district-block, .city-corporation-block, .thana-block')
                        .show();
                } else if (addressType == 3) {
                    $('.division-block, .district-block, .upazila-block, .pourashava-block')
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


            function toggleAddressVisibility() {
                if ($('#sameAsPermanentAddress').is(':checked')) {

                    $('#presentAddressType').val(null).trigger(
                        'change'); // Clear and update the UI
                    // Hide all address-related blocks
                    $('.division-block-p, .district-block-p, .city-corporation-block-p, .upazila-block-p, .union-block-p, .thana-block-p, .pourashava-block-p, .ward-block-p, .village-block-p, .post-office-block-p, .present-address-type-block')
                        .hide();
                } else {
                    // Show the address type dropdown (and other blocks based on its value)
                    $('.present-address-type-block').show();
                    toggleAddressBlocksp();
                }
            }

            function toggleAddressBlocksp() {
                // Hide all address blocks initially
                $('.division-block-p, .district-block-p, .city-corporation-block-p, .upazila-block-p, .union-block-p, .thana-block-p, .pourashava-block-p, .ward-block-p, .village-block-p, .post-office-block-p')
                    .hide();

                // Show specific blocks based on the selected address type
                var presentAddressType = $('#presentAddressType').val();
                if (presentAddressType == 1) {
                    $('.division-block-p, .district-block-p, .upazila-block-p, .union-block-p, .ward-block-p, .village-block-p, .post-office-block-p')
                        .show();
                } else if (presentAddressType == 2) {
                    $('.division-block-p, .district-block-p, .city-corporation-block-p, .thana-block-p, .ward-block-p, .village-block-p, .post-office-block-p')
                        .show();
                } else if (presentAddressType == 3) {
                    $('.division-block-p, .district-block-p, .upazila-block-p, .pourashava-block-p, .ward-block-p, .village-block-p, .post-office-block-p')
                        .show();
                }
            }

            // Initial toggle on page load
            toggleAddressVisibility();

            // On checkbox toggle
            $('#sameAsPermanentAddress').change(function() {
                toggleAddressVisibility();
            });

            // On address type change
            $('#presentAddressType').change(function() {
                if (!$('#sameAsPermanentAddress').is(':checked')) {
                    toggleAddressBlocksp();
                }
                // Trigger change event on #divisionIdp
                $('#divisionIdp').trigger('change');
            });

            // Function to toggle fields in permanentAddressClone based on address type
            function toggleCloneFields() {
                var addressType = $('#addressType').val();

                // Hide all conditional fields initially
                $('#cloneCityCorporationBlock, #clonePourashavaBlock, #cloneThanaBlock, #cloneUnionBlock, #cloneUpazilaBlock')
                    .hide();

                // Show/hide fields based on address type
                if (addressType == 1) {
                    // Address Type 1: Hide City Corporation, Pourashava, Thana
                    $('#cloneUnionBlock, #cloneUpazilaBlock').show();
                } else if (addressType == 2) {
                    // Address Type 2: Hide Union, Pourashava, Upazila
                    $('#cloneCityCorporationBlock, #cloneThanaBlock').show();
                } else if (addressType == 3) {
                    // Address Type 3: Hide City Corporation, Union, Thana
                    $('#clonePourashavaBlock, #cloneUpazilaBlock').show();
                }
            }

            $('#toggleCheckbox').change(function() {
                if ($(this).is(':checked')) {


                    // Capture text values from the form
                    $('#cloneDivision').text($('#divisionId option:selected').text());
                    $('#cloneDistrict').text($('#districtId option:selected').text());
                    $('#cloneCityCorporation').text($(
                        '#cityCorporationId option:selected').text());
                    $('#cloneUpazila').text($('#upazilaId option:selected').text());
                    $('#cloneThana').text($('#thanaId option:selected').text());
                    $('#clonePourashava').text($('#pourashavaId option:selected')
                        .text());
                    $('#cloneUnion').text($('#unionId option:selected').text());
                    $('#clonePostOffice').text($('#postOffice').val());
                    $('#cloneWard').text($('#wardId option:selected').text());
                    $('#cloneVillage').text($('#village').val());


                    // Apply conditional logic to permanentAddressClone
                    toggleCloneFields();

                    // Show the clone div and hide the form
                    $('#permanentAddressClone').show();
                    $('.present-address-div').hide();



                    $('#presentAddressType, #unionIdp, #divisionIdp, #cityCorporationIdp, #districtIdp, #upazilaIdp, #thanaIdp, #pourashavaIdp, #unionidp, #postOfficep, #wardIdp, #villagep')
                        .attr('disabled', 'disabled').addClass('readonly-block');

                    $('.add-new-city-corporation, .add-new-upazila, .add-new-thana, .add-new-pourashava, .add-new-union, .add-new-ward')
                        .addClass('disabled')
                        .removeAttr('href')
                        .css({
                            'pointer-events': 'none',
                            'opacity': '0.5'
                        });

                } else {



                    // Show the form and hide the clone div
                    $('#permanentAddressClone').hide();
                    $('.present-address-div').show();




                    $('#presentAddressType, #unionIdp, #divisionIdp, #cityCorporationIdp, #districtIdp, #upazilaIdp, #thanaIdp, #pourashavaIdp, #unionidp, #postOfficep, #wardIdp, #villagep')
                        .removeAttr('disabled').removeClass(
                            'readonly-block');

                    $('.add-new-city-corporation, .add-new-upazila, .add-new-thana, .add-new-pourashava, .add-new-union, .add-new-ward')
                        .removeClass('disabled')
                        .attr('href', '#')
                        .css({
                            'pointer-events': 'auto',
                            'opacity': '1'
                        });
                }
            }).trigger('change');

            // Call the function on page load (if needed)
            toggleCloneFields();

            $(document).on("change", "#divisionIdp", function() {
                var divisionIdp = $("#divisionIdp").val();
                $('#districtIdp').html('<option value="">@lang('english.SELECT_DISTRICT_OPT')</option>');
                $('#cityCorporationIdp').html(
                    '<option value="">@lang('english.SELECT_CITY_CORPORATION_OPT')</option>');
                $('#upazilaIdp').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
                $('#thanaIdp').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
                $('#pourashavaIdp').html(
                    '<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');
                $('#unionIdp').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                $('#wardIdp').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');

                $.ajax({
                    url: "{{ URL::to('member/get-district') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        division_id: divisionIdp,
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#districtIdp').html(res.html);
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

            $(document).on("change", "#districtIdp", function() {

                var districtIdp = $("#districtIdp").val();
                var presentAddressType = $('#presentAddressType').val();

                $('#upazilaIdp').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
                $('#thanaIdp').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
                $('#unionIdp').html('<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                $('#wardIdp').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');
                $('#pourashavaIdp').html(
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
                        district_id: districtIdp,
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (presentAddressType == 2) {
                            $('#cityCorporationIdp').html(res.html);
                        } else {
                            $('#upazilaIdp').html(res.html);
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

            $(document).on("change", "#upazilaIdp", function() {

                var upazilaIdp = $("#upazilaIdp").val();
                var districtIdp = $("#districtIdp").val();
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
                        upazila_id: upazilaIdp,
                        district_id: districtIdp,
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        if (presentAddressType == 3) {
                            $('#pourashavaIdp').html(res.html);
                        } else {
                            $('#unionIdp').html(res.html);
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

            $(document).on("change", "#unionIdp, #thanaIdp, #pourashavaIdp", function() {

                var unionIdp = $("#unionIdp").val();
                var cityCorporationIdp = $("#cityCorporationIdp").val();
                var thanaIdp = $("#thanaIdp").val();
                var pourashavaIdp = $("#pourashavaIdp").val();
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
                        union_id: unionIdp,
                        city_corporation_id: cityCorporationIdp,
                        thana_id: thanaIdp,
                        pourashava_id: pourashavaIdp,
                        address_type: presentAddressType,
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#wardIdp').html(res.html);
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

            $(document).on("change", "#cityCorporationIdp", function() {

                var cityCorporationId = $("#cityCorporationIdp").val();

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
                        address: "present",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#thanaIdp').html(res.html);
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

        });
    </script>
@stop
