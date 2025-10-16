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
                            <i class="fa fa-user"></i>{{ trans('english.UPDATE_A_USER') }}
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <!-- BEGIN FORM-->
                        {{ Form::model($user, ['role' => 'form', 'url' => 'users/updateUser', 'files' => true, 'class' => 'form-horizontal', 'id' => 'userUpdateForm']) }}
                        {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                        <input type="hidden" id="userId" name="user_id" value="{{ $user->id }}">
                        <div class="form-body">
                            <div class="row">
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.FULL_NAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::text('full_name', old('full_name'), ['id' => 'fullName', 'class' => 'form-control', 'placeholder' => 'Enter Full Name']) }}
                                            <span class="help-block text-danger">
                                                {{ $errors->first('full_name') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.USERNAME') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-user"></i>
                                                </span>
                                                {{ Form::text('username', old('username'), ['id' => 'username', 'placeholder' => 'Enter Username', 'class' => 'form-control']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('username') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.EMAIL') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <span class="input-group-addon">
                                                    <i class="fa fa-envelope"></i>
                                                </span>
                                                {{ Form::email('email', old('email'), ['id' => 'UserEmail', 'placeholder' => 'Email Address', 'class' => 'form-control']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('email') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.PHONE_NUMBER') }}
                                            :</label>
                                        <div class="col-md-8">
                                            <div class="input-icon">
                                                <i class="fas fa-mobile"></i>
                                                {{ Form::text('phone_no', old('service_no'), ['id' => 'userPhoneNumber', 'class' => 'form-control', 'placeholder' => 'Enter Phone Number']) }}
                                            </div>
                                            <span class="help-block text-danger">
                                                {{ $errors->first('phone_no') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.RANK') }}
                                            :<span class="required"> </span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('rank_id', $rankList, old('rank_id'), ['class' => 'form-control dopdownselect', 'id' => 'userRankId']) }}
                                            <span class="help-block text-danger">{{ $errors->first('rank_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.APPOINTMENT') }}
                                            :<span class="required"></span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('appointment_id', $appointmentList, old('appointment_id'), ['class' => 'form-control dopdownselect', 'id' => 'userAppointmentId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('appointment_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.DESIGNATION') }}
                                            :<span class="required"></span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('designation_id', $designationList, old('designation_id'), ['class' => 'form-control dopdownselect', 'id' => 'designationId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('designation_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.GRADE') }}
                                            :<span class="required"> </span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('grade_id', $gradeList, old('grade_id'), ['class' => 'form-control dopdownselect', 'id' => 'gradeId']) }}
                                            <span class="help-block text-danger">{{ $errors->first('grade_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.STATUS') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('status', $status, old('status'), ['class' => 'form-control dopdownselect-hidden-search', 'id' => 'userStatus']) }}
                                            <span class="help-block text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>


                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-md-7">
                                                <label class="col-md-7 control-label">{{ trans('english.PHOTO') }}
                                                    :</label>
                                                <div class="col-md-5">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="fileinput-preview thumbnail" data-trigger="fileinput"
                                                            style="width: 100px; height: 80px;">
                                                            @if (!empty($user->photo))
                                                                <img width="100px" height="80px"
                                                                    src="{{ asset($user->photo) }}"
                                                                    alt="{{ $user->full_name }}">
                                                            @else
                                                                <img src="{{ URL::to('/') }}/public/img/no-image.png"
                                                                    alt="">
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <span class="btn default btn-file">
                                                                <span class="fileinput-new"> Select
                                                                    image
                                                                </span>
                                                                <span class="fileinput-exists"> Change
                                                                </span>
                                                                {!! Form::file('photo', null, ['id' => 'photo']) !!}
                                                                {!! Form::hidden('photo', !empty(Auth::user()->photo) ? Auth::user()->photo : null, [
                                                                    'class' => 'prevPhoto',
                                                                ]) !!}
                                                            </span>
                                                            <span
                                                                class="help-block text-danger">{{ $errors->first('photo') }}</span>
                                                            @if (!empty($user->photo))
                                                                <!-- Remove Button -->
                                                                <a href="javascript:;" class="btn red"
                                                                    data-dismiss="fileinput">
                                                                    {{ trans('english.REMOVE') }}
                                                                </a>
                                                            @else
                                                                <a href="javascript:;" class="btn red fileinput-exists"
                                                                    data-dismiss="fileinput">
                                                                    {{ trans('english.REMOVE') }} </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="control-label col-md-5"> Signature:
                                                </label>
                                                <div class="col-md-7">
                                                    <div class="fileinput fileinput-new" data-provides="fileinput">
                                                        <div class="fileinput-preview thumbnail" data-trigger="fileinput"
                                                            style="width: 100px; height: 80px;">
                                                            @if (!empty($user->signature))
                                                                <img width="100px" height="80px"
                                                                    src="{{ asset($user->signature) }}"
                                                                    alt="{{ $user->full_name }}">
                                                            @else
                                                                <img src="{{ URL::to('/') }}/public/img/no-image.png"
                                                                    alt="">
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <span class="btn default btn-file">
                                                                <span class="fileinput-new"> Select
                                                                    image
                                                                </span>
                                                                <span class="fileinput-exists"> Change
                                                                </span>
                                                                {!! Form::file('signature', null, ['id' => 'signature']) !!}
                                                                {!! Form::hidden('signature', !empty(Auth::user()->signature) ? Auth::user()->signature : null, [
                                                                    'class' => 'prevSignature',
                                                                ]) !!}
                                                            </span>
                                                            <span
                                                                class="help-block text-danger">{{ $errors->first('signature') }}</span>
                                                            @if (!empty($user->signature))
                                                                <!-- Remove Button -->
                                                                <a href="javascript:;" class="btn red"
                                                                    data-dismiss="fileinput">
                                                                    {{ trans('english.REMOVE') }}
                                                                </a>
                                                            @else
                                                                <a href="javascript:;" class="btn red fileinput-exists"
                                                                    data-dismiss="fileinput">
                                                                    {{ trans('english.REMOVE') }} </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4"></div>
                                            <div class="col-md-8">
                                                <div class="clearfix margin-top-10">
                                                    <span class="label label-danger">{{ trans('english.NOTE') }}</span>
                                                    {{ trans('english.IMAGE_DESCRIPTION') }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </div>
                                <div class="col-md-6">

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.USER_GROUP_TYPE') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8">
                                            {{ Form::select('user_group_type_id', $groupTypeList, old('user_group_type_id'), ['class' => 'form-control dopdownselect', 'id' => 'userGroupTypeId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('user_group_type_id') }}</span>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.USER_GROUP') }}
                                            :<span class="required"> *</span></label>
                                        <div class="col-md-8" id="userGroupRender">
                                            {{ Form::select('user_group_id', $userGroupList, old('user_group_id'), ['class' => 'form-control dopdownselect', 'id' => 'userGroupId']) }}
                                            <span
                                                class="help-block text-danger">{{ $errors->first('user_group_id') }}</span>
                                        </div>

                                    </div>

                                    <div id="directorateRender">
                                        @if ($user->user_group_type_id == 1)
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">{{ trans('english.DIRECTORATE') }}
                                                    :</label>
                                                <div class="col-md-8">
                                                    {{ Form::select('directorate_id', $directorateList, Request::old('directorate_id'), ['class' => 'form-control dopdownselect js-source-states', 'id' => 'directorateId']) }}
                                                    <span
                                                        class="help-block text-danger">{{ $errors->first('directorate_id') }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div id="branchRender">
                                        @if ($user->user_group_type_id == 1)
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">{{ trans('english.BRANCH') }}
                                                    :</label>
                                                <div class="col-md-8">
                                                    {{ Form::select('branch_id', $branchList, Request::old('branch_id'), ['class' => 'form-control dopdownselect js-source-states', 'id' => 'branchId']) }}
                                                    <span
                                                        class="help-block text-danger">{{ $errors->first('branch_id') }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div id="centerRender">
                                        @if ($user->user_group_type_id == 3)
                                            <div class="form-group">
                                                <label class="col-md-4 control-label">{{ trans('english.CENTER') }}
                                                    :<span class="required"> *</span></label>
                                                <div class="col-md-8">
                                                    {{ Form::select('center_id', $centerList, Request::old('center_id'), ['class' => 'form-control dopdownselect js-source-states', 'id' => 'centerId']) }}
                                                    <span
                                                        class="help-block text-danger">{{ $errors->first('center_id') }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div id="unitInfoRender">
                                        @if ($user->user_group_type_id == 2)
                                            <fieldset class="">
                                                <p class="address-info-title">@lang('english.UNIT')
                                                    @lang('english.ADDRESS')
                                                    @lang('english.INFORMATION')</p>

                                                @if (!in_array($user->user_group_id, [3, 13, 4, 12]))
                                                    <div class="form-group">
                                                        <label class="col-md-4 control-label"
                                                            for="addressType">@lang('english.ADDRESS')
                                                            @lang('english.TYPE')<span class="text-danger">
                                                                *</span></label>
                                                        <div class="col-md-8">
                                                            {!! Form::select(
                                                                'address_type',
                                                                $addressTypeList,
                                                                !empty($user->unit_address_type) ? $user->unit_address_type : Request::get('address_type'),
                                                                [
                                                                    'class' => 'form-control js-source-states',
                                                                    'id' => 'addressType',
                                                                ],
                                                            ) !!}
                                                            <span
                                                                class="text-danger">{{ $errors->first('permanent_address_type') }}</span>
                                                        </div>
                                                    </div>

                                                    <div class="division-block">
                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="divisionId">@lang('english.DIVISION')<span
                                                                    class="text-danger">
                                                                    *</span></label>
                                                            <div class="col-md-8">
                                                                @php
                                                                    $division = Request::get('division_id');
                                                                    if ($user->unit_address_type == 1) {
                                                                        $division = !empty(
                                                                            $user->upazila->district->range->division
                                                                        )
                                                                            ? $user->upazila->district->range->division
                                                                                ->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 2) {
                                                                        $division = !empty(
                                                                            $user->cityCorporation->district->range
                                                                                ->division
                                                                        )
                                                                            ? $user->cityCorporation->district->range
                                                                                ->division->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 3) {
                                                                        $division = !empty(
                                                                            $user->pourashava->upazila->district->range
                                                                                ->division
                                                                        )
                                                                            ? $user->pourashava->upazila->district
                                                                                ->range->division->id
                                                                            : null;
                                                                    }

                                                                @endphp
                                                                {!! Form::select('division_id', $divisionList, $division, [
                                                                    'class' => 'form-control js-source-states',
                                                                    'id' => 'divisionId',
                                                                ]) !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="range-block">
                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="rangeId">@lang('english.RANGE')<span class="text-danger">
                                                                    *</span></label>
                                                            <div class="col-md-8">
                                                                @php
                                                                    $range = Request::get('range_id');
                                                                    if ($user->unit_address_type == 1) {
                                                                        $range = !empty($user->upazila->district->range)
                                                                            ? $user->upazila->district->range->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 2) {
                                                                        $range = !empty(
                                                                            $user->cityCorporation->district->range
                                                                        )
                                                                            ? $user->cityCorporation->district->range
                                                                                ->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 3) {
                                                                        $range = !empty(
                                                                            $user->pourashava->upazila->district->range
                                                                        )
                                                                            ? $user->pourashava->upazila->district
                                                                                ->range->id
                                                                            : null;
                                                                    }

                                                                @endphp

                                                                {!! Form::select('range_id', $rangeList, $range, [
                                                                    'class' => 'form-control js-source-states',
                                                                    'id' => 'rangeId',
                                                                ]) !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="district-block">
                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="districtId">@lang('english.DISTRICT')<span
                                                                    class="text-danger">
                                                                    *</span></label>
                                                            <div class="col-md-8">
                                                                @php
                                                                    $district = Request::get('district_id');
                                                                    if ($user->unit_address_type == 1) {
                                                                        $district = !empty($user->upazila->district)
                                                                            ? $user->upazila->district->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 2) {
                                                                        $district = !empty(
                                                                            $user->cityCorporation->district
                                                                        )
                                                                            ? $user->cityCorporation->district->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 3) {
                                                                        $district = !empty(
                                                                            $user->pourashava->upazila->district
                                                                        )
                                                                            ? $user->pourashava->upazila->district->id
                                                                            : null;
                                                                    }
                                                                @endphp

                                                                {!! Form::select('district_id', $districtList, $district, [
                                                                    'class' => 'form-control js-source-states',
                                                                    'id' => 'districtId',
                                                                ]) !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="city-corporation-block">

                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="cityCorporationId">@lang('english.CITY_CORPORATION')<span
                                                                    class="text-danger">
                                                                    *</span></label>
                                                            <div class="col-md-8">
                                                                {!! Form::select('city_corporation_id', $cityCorporationList, Request::get('city_corporation_id'), [
                                                                    'class' => 'form-control js-source-states',
                                                                    'id' => 'cityCorporationId',
                                                                ]) !!}
                                                            </div>
                                                        </div>

                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="thanaId">@lang('english.THANA')<span
                                                                    class="text-danger">
                                                                    *</span></label>
                                                            <div class="col-md-8">
                                                                {!! Form::select('thana_id', $thanaList, $user->upazila_id ?? Request::get('thana_id'), [
                                                                    'class' => 'form-control js-source-states',
                                                                    'id' => 'thanaId',
                                                                ]) !!}
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="upazila-block">

                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="upazilaId">@lang('english.UPAZILA')<span
                                                                    class="text-danger">
                                                                    *</span></label>
                                                            <div class="col-md-8">
                                                                {!! Form::select('upazila_id', $upazilaList, Request::get('upazila_id'), [
                                                                    'class' => 'form-control js-source-states',
                                                                    'id' => 'upazilaId',
                                                                ]) !!}
                                                            </div>
                                                        </div>

                                                    </div>
                                                    <div class="pourashava-block">

                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="pourashavaId">@lang('english.POURASHAVA')<span
                                                                    class="text-danger">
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
                                                @if (in_array($user->user_group_id, [3, 13]))
                                                    <div class="range-block">
                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="rangeId">@lang('english.RANGE')<span
                                                                    class="text-danger">
                                                                    *</span></label>
                                                            <div class="col-md-8">
                                                                @php
                                                                    $range = Request::get('range_id');
                                                                    if ($user->unit_address_type == 1) {
                                                                        $range = !empty($user->upazila->district->range)
                                                                            ? $user->upazila->district->range->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 2) {
                                                                        $range = !empty(
                                                                            $user->cityCorporation->district->range
                                                                        )
                                                                            ? $user->cityCorporation->district->range
                                                                                ->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 3) {
                                                                        $range = !empty(
                                                                            $user->pourashava->upazila->district->range
                                                                        )
                                                                            ? $user->pourashava->upazila->district
                                                                                ->range->id
                                                                            : null;
                                                                    }

                                                                @endphp

                                                                {!! Form::select('range_id', $rangeList, $range, [
                                                                    'class' => 'form-control js-source-states',
                                                                    'id' => 'rangeId',
                                                                ]) !!}
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if (in_array($user->user_group_id, [4, 12]))
                                                    <div class="district-block">
                                                        <div class="form-group">
                                                            <label class="col-md-4 control-label"
                                                                for="districtId">@lang('english.DISTRICT')<span
                                                                    class="text-danger">
                                                                    *</span></label>
                                                            <div class="col-md-8">
                                                                @php
                                                                    $district = Request::get('district_id');
                                                                    if ($user->unit_address_type == 1) {
                                                                        $district = !empty($user->upazila->district)
                                                                            ? $user->upazila->district->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 2) {
                                                                        $district = !empty(
                                                                            $user->cityCorporation->district
                                                                        )
                                                                            ? $user->cityCorporation->district->id
                                                                            : null;
                                                                    } elseif ($user->unit_address_type == 3) {
                                                                        $district = !empty(
                                                                            $user->pourashava->upazila->district
                                                                        )
                                                                            ? $user->pourashava->upazila->district->id
                                                                            : null;
                                                                    }
                                                                @endphp

                                                                {!! Form::select('district_id', $districtList, $district, [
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
                                                            {!! Form::textarea('detail_address', $user->detail_address ?? null, [
                                                                'id' => 'detailAddress',
                                                                'class' => 'form-control',
                                                                'rows' => '2',
                                                            ]) !!}
                                                        </div>
                                                    </div>
                                                </div>
                                            </fieldset>
                                        @endif
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="form-actions">
                            <div class="row">
                                <div class="col-md-offset-5 col-md-6 col-xs-offset-3 col-xs-9">
                                    <button type="button" class="btn btn-circle green"
                                        id="updateUser"><i class='fa fa-check'></i> {{ trans('english.UPDATE') }}</button>
                                    <a href="{{ URL::to('users' . Helper::queryPageStr($qpArr)) }}">
                                        <button type="button"
                                            class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
                                    </a>
                                </div>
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

    <script type="text/javascript">
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };

        //get directorate, branch, center depend on user group type
        $(document).on('change', '#userGroupTypeId, #userGroupId', function() {

            var userGroupTypeId = $('#userGroupTypeId').val();
            var userGroupId = $('#userGroupId').val();

            $.ajax({
                url: "{{ URL::to('users/getUserGroupDependentData') }}",
                type: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    user_group_type_id: userGroupTypeId,
                    user_group_id: userGroupId
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#directorateRender').html(res.directorate);
                    $('#branchRender').html(res.branch);
                    $('#centerRender').html(res.center);
                    $('#unitInfoRender').html(res.unitInfo);
                    $(".js-source-states").select2();
                    App.unblockUI();
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value +
                                '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                }
            });
        });

        $(document).on("click", "#updateUser", function() {

            // Gather form data
            var formData = new FormData($('#userUpdateForm')[0]);

            $.ajax({
                url: "{{ URL::to('users/updateUser') }}",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content')
                },
                type: "POST",
                dataType: 'json',
                cache: false,
                contentType: false,
                processData: false,
                data: formData,
                beforeSend: function() {
                    $('#updateUser').prop("disabled", true);
                },
                success: function(res) {
                    toastr.success(res.data, res.message, options);
                    window.location.href = "{{ URL::to('users') }}"+res.filter;
                },
                error: function(jqXhr, ajaxOptions, thrownError) {

                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value +
                                '</li> ';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    $('#updateUser').prop("disabled", false);
                }
            });


        });

        $(document).on("change", "#divisionId, #rangeId", function() {
            var divisionId = $("#divisionId").val();
            var rangeId = $("#rangeId").val();
            $('#districtId').html('<option value="">@lang('english.SELECT_DISTRICT_OPT')</option>');
            $('#cityCorporationId').html('<option value="">@lang('english.SELECT_CITY_CORPORATION_OPT')</option>');
            $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
            $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
            $('#pourashavaId').html('<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');
            if (divisionId && rangeId) {
                $.ajax({
                    url: "{{ URL::to('users/get-district') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        division_id: divisionId,
                        range_id: rangeId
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
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '', options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            }
        });

        $(document).on("change", "#districtId", function() {

            var districtId = $("#districtId").val();
            var addressType = $('#addressType').val();

            $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
            $('#thanaId').html('<option value="">@lang('english.SELECT_THANA_OPT')</option>');
            $('#pourashavaId').html('<option value="">@lang('english.SELECT_POURASHAVA_OPT')</option>');

            var url = "{{ URL::to('users/get-upazila') }}";
            if (addressType == 2) {
                var url = "{{ URL::to('users/get-city-corporation') }}";
            }

            $.ajax({
                url: url,
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });
        });

        $(document).on("change", "#upazilaId", function() {

            var upazilaId = $("#upazilaId").val();
            var districtId = $("#districtId").val();
            var addressType = $('#addressType').val();

            if (addressType == 3) {
                var url = "{{ URL::to('users/get-pourashava') }}";
                $.ajax({
                    url: url,
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                        $('#pourashavaId').html(res.html);
                        $('.tooltips').tooltip();
                        $(".js-source-states").select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '', options);
                        } else {
                            toastr.error('Error', 'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            }


        });

        $(document).on("change", "#cityCorporationId", function() {

            var cityCorporationId = $("#cityCorporationId").val();

            $.ajax({
                url: "{{ URL::to('users/get-thana') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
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
                            errorsHtml += '<li>' + value[0] + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                    App.unblockUI();
                }
            });

        });

        function toggleAddressBlocks() {

            // Get the selected address type
            var addressType = $('#addressType').val();

            // Show relevant blocks based on the selected address type
            if (addressType == 1) {
                $('.city-corporation-block, .thana-block, .pourashava-block')
                    .hide();

                $('.division-block, .range-block, .district-block, .upazila-block')
                    .show();
            } else if (addressType == 2) {
                $('.union-block, .pourashava-block, .upazila-block')
                    .hide();
                $('.division-block, .range-block, .district-block, .city-corporation-block, .thana-block')
                    .show();
            } else if (addressType == 3) {
                $('.city-corporation-block, .thana-block, .union-block')
                    .hide();
                $('.division-block, .range-block, .district-block, .upazila-block, .pourashava-block')
                    .show();
            } else {

                $userGroupId = @json($user->user_group_id);

                if ($userGroupId == 3 || $userGroupId == 4 || $userGroupId == 12 || $userGroupId == 13) {
                    $('.range-block, .district-block')
                        .show();
                } else {
                    // Hide all blocks initially
                    $('.division-block, .range-block, .district-block, .city-corporation-block, .upazila-block, .thana-block, .union-block, .pourashava-block')
                        .hide();
                }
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
@stop
