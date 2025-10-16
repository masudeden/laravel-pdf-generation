@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.MEMBER') @lang('english.INTERNAL_VERIFICATION') @lang('english.INFO')
                    @lang('english.UPDATE')
                </div>
                <div class="actions">
                    <button type="button" class="btn btn-md purple-studio go-back-btn border-radius-3"
                        onclick="history.back()">
                        <i class="fa fa-arrow-left"></i> @lang('english.CLICK_HERE_TO_GO_BACK')
                    </button>
                </div>
            </div>
            <div class="portlet-body">
                <div class="row">
                    <div class="col-md-12">
                        <!-- BEGIN PROFILE SIDEBAR -->
                        <div class="profile-content">
                            <div class="col-md-2">
                                <br>
                                <!-- PORTLET MAIN -->
                                <ul class="list-unstyled profile-nav">
                                    <li>
                                        @if (!empty($member->photo))
                                            <img src="{{ asset('public/storage/' . $member->photo) }}"
                                                class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                                alt="{{ $member->name ?? '' }}" style="width: 250px;height: auto;" />
                                        @else
                                            <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                                class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                                alt="{{ $member->name ?? '' }}" style="width: 250px;height: auto;" />
                                        @endif
                                    </li>
                                </ul>
                                <!-- SIDEBAR USER TITLE -->
                                <div class="profile-usertitle">
                                    <div class="text-center profile-usertitle-name">
                                        {{ $member->name ?? '' }}
                                    </div>
                                    <p></p>
                                </div>
                                <!-- END SIDEBAR USER TITLE -->
                            </div>
                            <!-- START:: User Basic Info -->
                            <div class="col-md-10">
                                <br>
                                <!--<div class="column sortable ">-->
                                <div class="portlet portlet-sortable box green green-color-style">
                                    <div class="portlet-title ui-sortable-handle">
                                        <div class="caption">
                                            <i class="fa fa-info-circle"></i>@lang('english.BASIC_INFORMATION')
                                        </div>
                                    </div>
                                    <div class="portlet-body" style="padding: 8px !important">
                                        <div class="container-fluid">
                                            <div class="row">
                                                <div class="col-md-6 table-responsive">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td>@lang('english.NAME') (@lang('english.ENGLISH'))</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberNidInfo?->name }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.NAME') (@lang('english.BANGLA'))</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberNidInfo?->name_bn }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.FATHER_NAME')</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberNidInfo?->fathers_name }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.MOTHERS_NAME')</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberNidInfo?->mothers_name }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.EMAIL')</td>
                                                            <td class="text-bold"> {{ $member->email }}</td>
                                                        </tr>
                                                        @if (!empty($member->mobile_alternative))
                                                            <tr>
                                                                <td>@lang('english.ALTERNATIVE') @lang('english.PHONE_NO')
                                                                </td>
                                                                <td class="text-bold">
                                                                    {{ $member->mobile_alternative }}</td>
                                                            </tr>
                                                        @endif
                                                        @if (!empty($member->land_phone))
                                                            <tr>
                                                                <td>@lang('english.LAND_PHONE')</td>
                                                                <td class="text-bold">
                                                                    {{ $member->land_phone }}</td>
                                                            </tr>
                                                        @endif
                                                        <tr>
                                                            <td>@lang('english.TRAINING_TYPE')</td>
                                                            <td>
                                                                @if ($member->training_status == '1')
                                                                    <span
                                                                        class="label label-sm label-trained">@lang('english.TRAINED')</span>
                                                                @else
                                                                    <span
                                                                        class="label label-sm label-untrained">@lang('english.UNTRAINED')</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        @if (!empty($member->signature) && file_exists(public_path('storage/' . $member->signature)))
                                                            <tr>
                                                                <td>@lang('english.SIGNATURE')</td>
                                                                <td>
                                                                    <img src="{{ asset('public/storage/' . $member->signature) }}"
                                                                        class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                                                        alt="{{ $member->full_name ?? '' }}"
                                                                        style="width: 50px;height: 50px;" />
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </table>
                                                </div>

                                                <div class="col-md-6 table-responsive">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td>@lang('english.PHONE_NO')</td>
                                                            <td class="text-bold">
                                                                {{ $member->mobile_no ?? null }}</td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.DATE_OF_BIRTH')</td>
                                                            <td class="text-bold">
                                                                {{ !empty($member->memberNidInfo->date_of_birth) ? Helper::formatDateFull($member->memberNidInfo->date_of_birth) : '' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.GENDER')</td>
                                                            <td class="text-bold">{!! !empty($getGenderList[$member->gender]) ? $getGenderList[$member->gender] : null !!}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.NID_NO')</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberNidInfo?->nid_no }}
                                                            </td>
                                                        </tr>
                                                        {{-- @if ($member->certificate_no)
                                                            <tr>
                                                                <td>@lang('english.CERTIFICATE_NO')</td>
                                                                <td class="text-bold">
                                                                    {{ $member->certificate_no ?? null }}
                                                                </td>
                                                            </tr>
                                                        @endif --}}
                                                        @if ($member->ansar_id)
                                                            <tr>
                                                                <td>@lang('english.ANSAR_ID')</td>
                                                                <td class="text-bold">
                                                                    {{ $member->ansar_id }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        @if ($member->vdp_id)
                                                            <tr>
                                                                <td>@lang('english.VDP_ID')</td>
                                                                <td class="text-bold">
                                                                    {{ $member->vdp_id }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        <tr>
                                                            <td>@lang('english.STATUS')</td>
                                                            <td class="text-bold">
                                                                <span class="label label-success verification-status">
                                                                    {{ $member->memberStatus?->name }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        @if (!empty($member->thumb_image) && file_exists(public_path('storage/' . $member->thumb_image)))
                                                            <tr>
                                                                <td>@lang('english.THUMB_IMAGE')</td>
                                                                <td>
                                                                    <img src="{{ asset('public/storage/' . $member->thumb_image) }}"
                                                                        class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                                                        alt="{{ $member->full_name ?? '' }}"
                                                                        style="width: 50px;height: 50px;" />
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- END:: User Basic Info -->
                        </div>
                    </div>
                </div>

                <h3 class="internal-verification-section">
                    <b>@lang('english.INTERNAL_VERIFICATION') @lang('english.INFO')</b>
                </h3>

                <!-- BEGIN PROFILE CONTENT -->

                <!-- START:: Member internal Verification -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-users green-color-style-color"></i>@lang('english.PERSONAL_INFO')
                                    </div>
                                    <div class="tools">
                                        <a href="javascript:;" class="collapse"></a>
                                    </div>
                                    <div class="actions">

                                        @if (empty($member->memberPersonalInfo))
                                            <a href="#internalVerificationModal" role="button"
                                                class="btn border border-default btn-sm tooltips"
                                                id="internalVerificationId"
                                                data-member-id="{{ !empty($member->id) ? $member->id : '' }}"
                                                data-toggle="modal" title="@lang('english.ADD_PERSONAL_INFO')">
                                                <i class="fa fa-plus"></i> {{ __('english.ADD') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="text-center vcenter">
                                                        {{ __('english.HEIGHT') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.WEIGHT_KG') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.CHEST') }} {{ __('english.CM') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.EYE_COLOUR') }}</th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.SKIN_COLOUR') }}</th>

                                                    <th class="text-center vcenter">
                                                        {{ __('english.MARITAL_STATUS') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.SPOUSE_NAME') }}</th>

                                                    <th class="text-center vcenter">
                                                        {{ __('english.BLOOD_GROUP') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.LONG_TERM_SICKNESS') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.IDENTIFICATION_MARK') }}</th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.DOB_CERTIFICATE_NO') }}</th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.SPECIFIC_SKILLS') }}</th>

                                                    <th class="text-center vcenter">
                                                        {{ __('english.PROVIDED_INFORMATION') }} </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.RESIDENCE_INFORMATION') }} </th>


                                                    <th class="text-center vcenter">
                                                        {{ __('english.OTHER_INFORMATION') }} </th>
                                                    <th class="text-center vcenter" style="width: 10%;">
                                                        {{ trans('english.ACTION') }} </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (isset($member->memberPersonalInfo))
                                                    <tr>
                                                        <td class="text-center vcenter">
                                                            {{ optional($member->memberPersonalInfo)->height_ft ? optional($member->memberPersonalInfo)->height_ft : '' }}
                                                            {{ optional($member->memberPersonalInfo)->height_inch ?  "." . optional($member->memberPersonalInfo)->height_inch : '' }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $member->memberPersonalInfo?->weight }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $member->memberPersonalInfo?->chest }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $member->memberPersonalInfo?->eye_colour }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $member->memberPersonalInfo?->skin_colour }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $maritalStatusArr[optional($member->memberPersonalInfo)->marital_status] ?? null }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $member->memberPersonalInfo?->spouse_name }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $bloodGroupArr[optional($member->memberPersonalInfo)->blood_group] ?? null }}
                                                        </td>
                                                        <td>{{ $member->memberPersonalInfo?->health_status }}
                                                        </td>
                                                        <td>{{ $member->memberPersonalInfo?->identification_mark }}
                                                        </td>
                                                        <td>{{ $member->memberPersonalInfo?->dob_certificate_no }}
                                                        </td>
                                                        <td>{{ $member->memberPersonalInfo?->specific_skill }}
                                                        </td>
                                                        <td>{{ $member->memberPersonalInfo?->provided_information }}
                                                        </td>
                                                        <td>{{ $member->memberPersonalInfo?->residence_information }}
                                                        </td>
                                                        <td>{{ $member->memberPersonalInfo?->other_information }}
                                                        </td>
                                                        <td>
                                                            <div class='text-center'>
                                                                <a class="btn  btn-primary btn-xs" data-toggle="modal"
                                                                    data-type="Create"
                                                                    data-internal-verification-id="{{ !empty($member->memberPersonalInfo->id) ? $member->memberPersonalInfo->id : '' }}"
                                                                    data-member-id="{{ !empty($member->memberPersonalInfo->member_id) ? $member->memberPersonalInfo->member_id : '' }}"
                                                                    href="#internalVerificationModal" title="Edit"
                                                                    id="internalVerificationId">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                                <button
                                                                    class="btn btn-danger btn-xs delete-internal-verification tooltips vcenter"
                                                                    title="Delete"
                                                                    data-internal-verification-id="{{ !empty($member->memberPersonalInfo->id) ? $member->memberPersonalInfo->id : '' }}"
                                                                    type="button" data-placement="top"
                                                                    data-rel="tooltip" data-original-title="Delete">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td colspan="20">
                                                            {{ __('english.NO_DATA_FOUND') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END:: Member internal Verification -->


                <!-- START:: Academic Information -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable ">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-briefcase green-color-style-color"></i>@lang('english.ACADEMIC_INFO')
                                    </div>
                                    <div class="tools">
                                        <a href="javascript:;" class="collapse"></a>
                                    </div>
                                    <div class="actions">

                                        <a href="#eduLevelModal" role="button"
                                            class="btn border border-default btn-sm tooltips" id="academicInfoId"
                                            data-member-id="{{ !empty($member->id) ? $member->id : '' }}"
                                            data-toggle="modal" title="@lang('english.Add_ACADEMIC_INFORMATION')">
                                            <i class="fa fa-plus"></i> {{ __('english.ADD') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="vcenter"> {{ __('english.SERIAL') }} </th>
                                                    <th class="vcenter">
                                                        {{ __('english.ACADEMIC_LEVEL') }}
                                                    </th>
                                                    <th class="vcenter">
                                                        {{ __('english.INSTITUTE_NAME') }}
                                                    </th>
                                                    <th class="vcenter"> {{ __('english.DEPARTMENT') }}
                                                    </th>

                                                    <th class="vcenter"> {{ __('english.YEAR') }}
                                                    </th>
                                                    <th class="vcenter"> {{ __('english.RESULT') }} </th>
                                                    <th class="vcenter"> {{ __('english.REMARKS') }}
                                                    </th>
                                                    <th class="text-center vcenter" style="width: 10%;">
                                                        {{ trans('english.ACTION') }} </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberAcademicInformation->isNotEmpty())
                                                    @foreach ($member->memberAcademicInformation as $academicInfo)
                                                        <tr>
                                                            <td class="fit">{{ $loop->iteration }}</td>
                                                            <td>{{ $academicInfo->academiclevel
                                                                ? $academicInfo->academiclevel->education_deg_eng
                                                                : (!empty($academicInfo->academic_level_text)
                                                                    ? $academicInfo->academic_level_text
                                                                    : '') }}
                                                            </td>
                                                            <td>{{ $academicInfo->institute_name ?? null }}
                                                            </td>
                                                            <td>{{ $academicInfo->department ?? null }}
                                                            </td>
                                                            <td>{{ $academicInfo->result ?? null }}</td>
                                                            <td>{{ $academicInfo->year ?? null }}</td>
                                                            <td>{{ $academicInfo->remarks ?? null }}</td>
                                                            <td>
                                                                <div class='text-center'>
                                                                    <a class="btn  btn-primary btn-xs" data-toggle="modal"
                                                                        data-type="Create"
                                                                        data-academic-id="{{ !empty($academicInfo->id) ? $academicInfo->id : '' }}"
                                                                        data-member-id="{{ !empty($academicInfo->member_id) ? $academicInfo->member_id : '' }}"
                                                                        href="#eduLevelModal" title="Edit"
                                                                        id="academicInfoId">
                                                                        <i class="fa fa-edit"></i>
                                                                    </a>
                                                                    <button
                                                                        class="btn btn-danger btn-xs delete-edu-level tooltips vcenter"
                                                                        title="Delete"
                                                                        data-edu-level-id="{{ !empty($academicInfo->id) ? $academicInfo->id : '' }}"
                                                                        type="button" data-placement="top"
                                                                        data-rel="tooltip" data-original-title="Delete">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="8">
                                                            {{ __('english.NO_DATA_FOUND') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END:: Academic Information -->


                <!-- START:: Training Information -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable ">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-briefcase green-color-style-color"></i>@lang('english.TRAINING_INFO')
                                    </div>
                                    <div class="tools">
                                        <a href="javascript:;" class="collapse" data-original-title=""
                                            title=""></a>
                                    </div>
                                    <div class="actions">
                                        <a href="#trainingInfoModal" role="button"
                                            class="btn border border-default btn-sm tooltips" id="trainingInfoId"
                                            data-member-id="{{ !empty($member->id) ? $member->id : '' }}"
                                            data-toggle="modal" title="@lang('english.ADD_TRAINING_INFO')">
                                            <i class="fa fa-plus"></i> {{ __('english.ADD') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr>
                                                    <th> {{ __('english.SERIAL') }} </th>
                                                    <th> {{ __('english.TITLE') }} </th>
                                                    <th> {{ __('english.CENTER') }} </th>
                                                    <th> {{ __('english.DESIGNATION') }} </th>
                                                    <th> {{ __('english.START_DATE') }} </th>
                                                    <th> {{ __('english.END_DATE') }} </th>
                                                    <th class="text-center">
                                                        {{ __('english.CERTIFICATE_NO') }}
                                                    </th>
                                                    <th> {{ __('english.DESCRIPTION') }} </th>
                                                    <th> {{ __('english.ATTACHMENT') }} </th>
                                                    <th style="width: 10%;"> {{ trans('english.ACTION') }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberTrainingInfo->isNotEmpty())
                                                    @foreach ($member->memberTrainingInfo as $trainingInfo)
                                                        <tr>
                                                            <td class="fit"> {{ $loop->iteration }}
                                                            </td>
                                                            <td>{{ $trainingInfo->training?->training_title }}
                                                            </td>
                                                            <td>{{ $trainingInfo->center ?? '' }}</td>
                                                            <td>{{ $trainingInfo->designation?->name }}
                                                            </td>
                                                            <td>
                                                                {!! !empty($trainingInfo->training_start_date)
                                                                    ? Helper::formatDateFull($trainingInfo->training_start_date)
                                                                    : null !!}
                                                            </td>
                                                            <td>
                                                                {!! !empty($trainingInfo->training_end_date) ? Helper::formatDateFull($trainingInfo->training_end_date) : null !!}
                                                            </td>
                                                            <td>{{ $trainingInfo->certificate_no ?? null }}
                                                            </td>
                                                            <td>{{ $trainingInfo->description ?? null }}
                                                            </td>
                                                            <td class="text-center">
                                                                @if (!empty($trainingInfo->attachment))
                                                                    <a href="{{ asset('public/storage/' . $trainingInfo->attachment) }}"
                                                                        class="btn btn-xs red tooltips"
                                                                        title="@lang('english.VIEW_ATTACHEMENT')" target="_blank">
                                                                        <i class="fas fa-file-pdf"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <div class='text-center'>
                                                                    <a class="btn  btn-primary btn-xs" data-toggle="modal"
                                                                        data-training-id="{{ !empty($trainingInfo->id) ? $trainingInfo->id : '' }}"
                                                                        data-member-id="{{ !empty($trainingInfo->member_id) ? $trainingInfo->member_id : '' }}"
                                                                        href="#trainingInfoModal" title="Edit"
                                                                        id="trainingInfoId">
                                                                        <i class="fa fa-edit"></i>
                                                                    </a>
                                                                    <button
                                                                        class="btn btn-danger btn-xs delete_training_info tooltips vcenter"
                                                                        title="Delete"
                                                                        data-training-id="{{ !empty($trainingInfo->id) ? $trainingInfo->id : '' }}"
                                                                        data-member-id="{{ !empty($trainingInfo->member_id) ? $trainingInfo->member_id : '' }}"
                                                                        data-token="{{ csrf_token() }}" type="submit"
                                                                        data-placement="top" data-rel="tooltip"
                                                                        data-original-title="Delete">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="10">
                                                            {{ __('english.NO_DATA_FOUND') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END:: Training Information-->

                <!-- START:: Member MSF information -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-file green-color-style-color"></i>@lang('english.MFS_INFO')
                                    </div>
                                    <div class="tools">
                                        <a href="javascript:;" class="collapse"></a>
                                    </div>
                                    <div class="actions">

                                        @if (empty($member->memberMfsInfo))
                                            <a href="#mfsModal" role="button"
                                                class="btn border border-default btn-sm tooltips" id="mfsId"
                                                data-member-id="{{ !empty($member->id) ? $member->id : '' }}"
                                                data-toggle="modal" title="@lang('english.ADD_MFS_INFO')">
                                                <i class="fa fa-plus"></i> {{ __('english.ADD') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr class="">
                                                    <th class="text-center vcenter">
                                                        {{ __('english.MFS_ACCOUNT_NO') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.MFS_TYPE') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.MFS_OWNER') }}</th>

                                                    <th class="text-center vcenter" style="width: 10%;">
                                                        {{ trans('english.ACTION') }} </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (isset($member->memberMfsInfo))
                                                    <tr>
                                                        <td class="text-center vcenter">
                                                            {{ $member->memberMfsInfo->account_no ?? null }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $member->memberMfsInfo->type ?? null }}
                                                        </td>
                                                        <td class="text-center vcenter">
                                                            {{ $member->memberMfsInfo->owner ?? null }}
                                                        </td>
                                                        <td>
                                                            <div class='text-center'>
                                                                <a class="btn  btn-primary btn-xs" data-toggle="modal"
                                                                    data-type="Create"
                                                                    data-mfs-id="{{ !empty($member->memberMfsInfo->id) ? $member->memberMfsInfo->id : '' }}"
                                                                    data-member-id="{{ !empty($member->memberMfsInfo->member_id) ? $member->memberMfsInfo->member_id : '' }}"
                                                                    href="#mfsModal" title="Edit" id="mfsId">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                                <button
                                                                    class="btn btn-danger btn-xs delete-mfs tooltips vcenter"
                                                                    title="Delete"
                                                                    data-mfs-id="{{ !empty($member->memberMfsInfo->id) ? $member->memberMfsInfo->id : '' }}"
                                                                    type="button" data-placement="top"
                                                                    data-rel="tooltip" data-original-title="Delete">
                                                                    <i class="fa fa-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td colspan="20">
                                                            {{ __('english.NO_DATA_FOUND') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END:: Member MSF information -->


                <!-- START:: Family Information (General) -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">

                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-users green-color-style-color"></i>@lang('english.FAMILY_INFORMATION_GENERAL')
                                    </div>
                                    <div class="tools">
                                        <a href="javascript:;" class="collapse"></a>
                                    </div>
                                    <div class="actions">

                                        @if (empty($member->memberFamilyGeneralInfo))
                                            <a href="#familyGeneralInfoModal" role="button"
                                                class="btn border border-default btn-sm tooltips family-general-info"
                                                id="familyGeneralInfoId"
                                                data-member-id="{{ !empty($member->id) ? $member->id : '' }}"
                                                data-toggle="modal" title="@lang('english.ADD_GENERAL_INFORMATION')">
                                                <i class="fa fa-plus"></i> {{ __('english.ADD') }}
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="vcenter"> @lang('english.FAMILY_TYPE') </th>
                                                    <th class="vcenter"> @lang('english.ACTIVITIES') </th>
                                                    <th class="vcenter"> @lang('english.OTHERS') </th>
                                                    <th class="vcenter"> @lang('english.CIVIL_CASE_CATEGORY') </th>
                                                    <th class="vcenter"> @lang('english.SECTION') </th>
                                                    <th class="vcenter">@lang('english.DESCRIPTION') </th>
                                                    <th class="text-center vcenter"> @lang('english.ACTION')
                                                    </th>
                                                </tr>
                                            </thead>

                                            @if (!empty($member->memberFamilyGeneralInfo))
                                                <tr>
                                                    <td> {{ $residenceArr[optional($member->memberFamilyGeneralInfo)->family_type] ?? null }}
                                                    </td>
                                                    <td>{{ $member->memberFamilyGeneralInfo?->activities }}
                                                    </td>
                                                    <td>{{ $member->memberFamilyGeneralInfo?->other }}
                                                    </td>
                                                    <td>
                                                        {{ $member->memberFamilyGeneralInfo?->civilCaseCategory?->name }}
                                                    </td>
                                                    <td>{{ $member->memberFamilyGeneralInfo?->section }}
                                                    </td>
                                                    <td>{{ $member->memberFamilyGeneralInfo?->description }}
                                                    </td>
                                                    <td>
                                                        <div class='text-center'>
                                                            <a class="btn  btn-primary btn-xs general-info tooltips"
                                                                data-toggle="modal" id="familyGeneralInfoId"
                                                                data-info-id="{{ !empty($member->memberFamilyGeneralInfo->id) ? $member->memberFamilyGeneralInfo->id : '' }}"
                                                                data-member-id="{{ !empty($member->memberFamilyGeneralInfo->member_id) ? $member->memberFamilyGeneralInfo->member_id : '' }}"
                                                                href="#familyGeneralInfoModal" title="@lang('english.EDIT')">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            <button
                                                                class="btn btn-danger btn-xs delete-family-general-info tooltips vcenter"
                                                                title="@lang('english.DELETE')"
                                                                data-info-id="{{ !empty($member->memberFamilyGeneralInfo->id) ? $member->memberFamilyGeneralInfo->id : '' }}"
                                                                data-token="{{ csrf_token() }}" type="button"
                                                                data-placement="top" data-rel="tooltip"
                                                                data-original-title="@lang('english.DELETE')">
                                                                <i class="fa fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="10">@lang('english.NO_DATA_FOUND')</td>
                                                </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END:: Family Information (General) -->


                <!-- Start:: Family Information (Member)  -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-info-circle green-color-style-color"></i>@lang('english.FAMILY_MEMBERS_INFO')
                                    </div>
                                    <div class="tools">
                                        <a href="javascript:;" class="collapse"></a>
                                    </div>
                                    <div class="actions">
                                        <a href="#memberModal" role="button"
                                            class="btn border border-default btn-sm tooltips family-member-info"
                                            data-info-id="{{ !empty($member->id) ? $member->id : '' }}"
                                            data-member-id="{{ !empty($member->id) ? $member->id : '' }}"
                                            data-toggle="modal" title="@lang('english.ADD') @lang('english.FAMILY_MEMBER')">
                                            <i class="fa fa-plus"></i>&nbsp;{{ __('english.ADD') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="text-center vcenter"> @lang('english.SERIAL')
                                                    </th>
                                                    <th class="text-center vcenter"> @lang('english.RELATION')
                                                    </th>
                                                    <th class="text-center vcenter"> @lang('english.NAME')
                                                    </th>
                                                    <th class="text-center vcenter">@lang('english.AGE')
                                                    </th>
                                                    <th class="text-center vcenter">@lang('english.PROFESSION')
                                                    </th>
                                                    <th class="text-center vcenter">@lang('english.MOBILE')
                                                    </th>
                                                    <th class="text-center vcenter">@lang('english.NOMINEE')
                                                    </th>
                                                    <th class="text-center vcenter">@lang('english.PERCENTAGE')
                                                        @lang('english.PERCENTAGE_ICON')</th>
                                                    <th class="text-center text-center vcenter">
                                                        @lang('english.ACTION')
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberFamilyInformation->isNotEmpty())
                                                    @foreach ($member->memberFamilyInformation as $information)
                                                        <tr>
                                                            <td class="fit">{{ $loop->iteration }}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {{ $information->memberFamilyRelation?->name }}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {{ $information->name ?? null }}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {{ $information->age ?? null }}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {{ $information->memberFamilyProfession?->name }}
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {{ $information->mobile ?? null }}
                                                            </td>
                                                            <td class="text-center vcenter">
                                                                @if ($information->nominee == '1')
                                                                    <span
                                                                        class="label label-sm label-success">@lang('english.YES')</span>
                                                                @else
                                                                    <span
                                                                        class="label label-sm label-warning">@lang('english.NO')</span>
                                                                @endif
                                                            </td>
                                                            <td class="vcenter text-center">
                                                                {{ $information->percentage ?? null }}
                                                            </td>

                                                            <td class="vcenter">
                                                                <div class='text-center'>
                                                                    <a class="btn btn-primary btn-xs family-member-info tooltips"
                                                                        data-toggle="modal"
                                                                        data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                                                        data-member-id="{{ !empty($information->member_id) ? $information->member_id : '' }}"
                                                                        href="#memberModal" title="@lang('english.EDIT')">
                                                                        <i class="fa fa-edit"></i>
                                                                    </a>
                                                                    <button
                                                                        class="btn btn-danger btn-xs delete-family-member-info tooltips vcenter"
                                                                        title="@lang('english.DELETE')"
                                                                        data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                                                        data-member-id="{{ !empty($information->member_id) ? $information->member_id : '' }}"
                                                                        data-token="{{ csrf_token() }}" type="button"
                                                                        data-placement="top" data-rel="tooltip"
                                                                        data-original-title="@lang('english.DELETE')">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="9">@lang('english.NO_DATA_FOUND')</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End:: Family Information (Member) -->


                <!-- START:: professional Information -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable ">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-briefcase green-color-style-color"></i>@lang('english.PROFESSIONAL_PROFILE')
                                    </div>
                                    <div class="tools">
                                        <a href="javascript:;" class="collapse"></a>
                                    </div>
                                    <div class="actions">
                                        <a href="#professionalInfoModal" role="button"
                                            class="btn border border-default btn-sm tooltips" id="professionalInfoId"
                                            data-member-id="{{ !empty($member->id) ? $member->id : '' }}"
                                            data-toggle="modal" title="@lang('english.ADD_PROFESSIONAL_INFO')">
                                            <i class="fa fa-plus"></i> {{ __('english.ADD') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr>
                                                    <th> {{ __('english.SERIAL') }} </th>
                                                    <th> {{ __('english.COMPANY_NAME') }} </th>
                                                    <th> {{ __('english.POSITION') }} </th>

                                                    <th class="text-center">
                                                        {{ __('english.START_DATE') }}
                                                    </th>
                                                    <th> {{ __('english.END_DATE') }} </th>
                                                    <th> {{ __('english.JD_POSITION') }} </th>
                                                    <th> {{ __('english.ACHIEVEMENTS') }} </th>
                                                    <th> {{ __('english.AWARDS') }} </th>
                                                    <th> {{ __('english.SUCCESS_STORIES') }} </th>
                                                    <th style="width: 10%;">
                                                        {{ trans('english.ACTION') }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberProfessionalInformation->isNotEmpty())
                                                    @foreach ($member->memberProfessionalInformation as $professionalInfo)
                                                        <tr>
                                                            <td class="fit">{{ $loop->iteration }}
                                                            </td>
                                                            <td class="vcenter">
                                                                {{ $professionalInfo->company_name ?? null }}
                                                            </td>
                                                            <td class="vcenter">
                                                                {{ $professionalInfo->position ?? null }}
                                                            </td>
                                                            <td class="vcenter">
                                                                {{ !empty($professionalInfo->start_date) ? Helper::formatDateFull($professionalInfo->start_date) : null }}
                                                            </td>
                                                            <td class="vcenter">
                                                                {{ !empty($professionalInfo->end_date) ? Helper::formatDateFull($professionalInfo->end_date) : null }}
                                                            </td>
                                                            <td class="vcenter">
                                                                {{ $professionalInfo->jd_position ?? null }}
                                                            </td>
                                                            <td class="vcenter">
                                                                {{ $professionalInfo->achievement ?? null }}
                                                            </td>
                                                            <td class="vcenter">
                                                                {{ $professionalInfo->awards ?? null }}
                                                            </td>
                                                            <td class="vcenter">
                                                                {{ $professionalInfo->success_stories ?? null }}
                                                            </td>
                                                            <td>
                                                                <div class='text-center'>
                                                                    <a class="btn  btn-primary btn-xs" data-toggle="modal"
                                                                        data-professional-id="{{ !empty($professionalInfo->id) ? $professionalInfo->id : '' }}"
                                                                        data-member-id="{{ !empty($professionalInfo->member_id) ? $professionalInfo->member_id : '' }}"
                                                                        href="#professionalInfoModal" title="Edit"
                                                                        id="professionalInfoId">
                                                                        <i class="fa fa-edit"></i>
                                                                    </a>
                                                                    <button
                                                                        class="btn btn-danger btn-xs delete_professional_info tooltips vcenter"
                                                                        title="Delete"
                                                                        data-professional-id="{{ !empty($professionalInfo->id) ? $professionalInfo->id : '' }}"
                                                                        data-token="{{ csrf_token() }}" type="submit"
                                                                        data-placement="top" data-rel="tooltip"
                                                                        data-original-title="Delete">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="12">
                                                            {{ __('english.NO_DATA_FOUND') }}
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END:: professional Information-->

            </div>
        </div>
    </div>

    <!-- START:: Academic Information Modal -->
    <div id="eduLevelModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="col-md-12" id="viewEduLevel">

            </div>
        </div>
    </div>
    <!-- End::  Academic Information Modal -->

    <!-- START:: Professional Information Modal -->
    <div id="professionalInfoModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="viewProfessionalInfo">

            </div>
        </div>
    </div>
    <!-- End::  Professional Information Modal -->

    <!-- START:: Training Information modal-->
    <div id="trainingInfoModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="col-md-12" id="viewTrainingInfo">

            </div>
        </div>
    </div>
    <!-- END:: Training Information modal-->

    <!-- START:: Family Information Modal -->
    <div id="familyGeneralInfoModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="col-md-12" id="viewFamilyGeneralInfo">

            </div>
        </div>
    </div>
    <!-- End::  Family Information Modal -->


    <!-- START:: Internal Verification Information Modal -->
    <div id="internalVerificationModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="viewInternalVerification">

            </div>
        </div>
    </div>
    <!-- End::  Internal Verification Modal -->

    <!-- START:: MFS Information Modal -->
    <div id="mfsModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="viewMfs">

            </div>
        </div>
    </div>
    <!-- End::  MFS Modal -->


    <!--Family Info modal-->
    <div id="memberModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div id="viewMemberInfo">
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function() {

            var options = {
                closeButton: true,
                debug: false,
                positionClass: "toast-bottom-right",
                onclick: null
            };

            /* START:: Professional Information */
            $(document).on("click", "#professionalInfoId", function() {
                var memberId = $(this).attr("data-member-id");
                var professionId = $(this).attr("data-professional-id");
                $.ajax({
                    url: "{{ URL::to('member/get-professional-info') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        member_id: memberId,
                        professional_id: professionId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewProfessionalInfo').html(res.html);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();

                    }
                });
            });

            /* START:: Save and Update Professional Information */
            $(document).on("click", ".saveProfessionalInfo", function() {
                var formData = new FormData($('#professionalInfoData')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-professional-info') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('.saveProfessionalInfo').prop("disabled", true);
                    },
                    success: function(res) {
                        $('#viewProfessionalInfo').html(res.html);
                        $(".js-source-states").select2();

                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('.saveProfessionalInfo').prop("disabled", false);
                    }
                });
            });
            /* END:: Save and Update Professional Information */

            //Delete Professional Information
            $(document).on('click', '.delete_professional_info', function(e) {
                e.preventDefault();
                var professionId = $(this).attr("data-professional-id");
                var token = $(this).data("token");
                swal({
                        title: 'Are you sure?',
                        text: "You will not be able to recover this data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('member/delete-professional-info') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                professional_id: professionId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message,
                                    options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {

                                var errorsHtml = '';
                                if (jqXhr.status == 400) {
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml += '<li>' +
                                            value[0] + '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr
                                        .responseJSON.heading, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                } else if (jqXhr.status == 500) {
                                    toastr.error(jqXhr.responseJSON
                                        .error.message, jqXhr
                                        .statusText, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .message, jqXhr
                                        .responseJSON.heading, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                }

                            }
                        });
                    });
            });
            /* END:: Professional Information*/

            /* START:: Academic Information */
            $(document).on("click", "#academicInfoId", function() {
                var memberId = $(this).attr("data-member-id");
                var academicId = $(this).attr("data-academic-id");
                $.ajax({
                    url: "{{ URL::to('member/get-edu-level') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        member_id: memberId,
                        edu_level_id: academicId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewEduLevel').html(res.html);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();

                    }
                });
            });

            /* START:: Save and Update Academic Information  */
            $(document).on("click", "#eduButtonSubmit", function() {
                var formData = new FormData($('#educationalLevel')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-edu-level') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#eduButtonSubmit').prop("disabled", true);
                    },
                    success: function(res) {
                        $('#viewEduLevel').html(res.html);
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('#eduButtonSubmit').prop("disabled", false);
                    }
                });
            });
            /* END:: Save and Update Information */


            /* START: Delete Academic Information */
            $(document).on('click', '.delete-edu-level', function(e) {
                e.preventDefault();
                var eduLevelId = $(this).attr("data-edu-level-id");
                var token = $(this).data("token");
                swal({
                        title: 'Are you sure?',
                        text: "You will not be able to recover this data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('member/delete-edu-level') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                edu_level_id: eduLevelId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message,
                                    options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml += '<li>' +
                                            value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON
                                        .heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .heading, jqXhr
                                        .responseJSON.message,
                                        options);
                                } else {
                                    toastr.error('Error',
                                        'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });

            /* END: Delete Academic Information */

            /* START:: Training Information */
            $(document).on("click", "#trainingInfoId", function() {
                var memberId = $(this).attr("data-member-id");
                var trainingId = $(this).attr("data-training-id");
                $.ajax({
                    url: "{{ URL::to('member/get-training-info') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        member_id: memberId,
                        training_info_id: trainingId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewTrainingInfo').html(res.html);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();

                    }
                });
            });
            /* END:: Training Information*/

            /* START:: Save and Update Training Information */
            $(document).on("click", ".getTrainingInfo", function() {
                var formData = new FormData($('#trainingInfoData')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-training-info') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('.getTrainingInfo').prop("disabled", true);
                    },
                    success: function(res) {
                        $('#viewTrainingInfo').html(res.html);
                        $(".js-source-states").select2();

                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('.getTrainingInfo').prop("disabled", false);
                    }
                });
            });
            /* END:: Save and Update Training Information */

            //Delete Training Information
            $(document).on('click', '.delete_training_info', function(e) {
                e.preventDefault();
                var trainingId = $(this).attr("data-training-id");
                var memberId = $(this).attr("data-member-id");
                var token = $(this).data("token");
                swal({
                        title: 'Are you sure?',
                        text: "You will not be able to recover this data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('member/delete-training-info') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                training_info_id: trainingId,
                                member_id: memberId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message,
                                    options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {

                                var errorsHtml = '';
                                if (jqXhr.status == 400) {
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml += '<li>' +
                                            value[0] + '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr
                                        .responseJSON.heading, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                } else if (jqXhr.status == 500) {
                                    toastr.error(jqXhr.responseJSON
                                        .error.message, jqXhr
                                        .statusText, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .message, jqXhr
                                        .responseJSON.heading, {
                                            "closeButton": true,
                                            "positionClass": "toast-top-right"
                                        });
                                }

                            }
                        });
                    });
            });
            /* START:: Family Information */

            $(document).on("click", "#familyGeneralInfoId", function() {
                var infoId = $(this).attr("data-info-id");
                var memberId = $(this).attr("data-member-id");
                $.ajax({
                    url: "{{ URL::to('member/get-family-general-info') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        info_id: infoId,
                        member_id: memberId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewFamilyGeneralInfo').html(res.html);
                        $('.js-source-states').select2();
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();

                    }
                });
            });

            /* START:: Save and Update Family Information  */
            $(document).on("click", "#generalButtonSubmit", function() {
                var formData = new FormData($('#familyGeneralInfoData')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-family-general-info') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#generalButtonSubmit').prop("disabled", true);
                    },
                    success: function(res) {
                        $('#viewFamilyInfo').html(res.html);
                        $('.js-source-states').select2();
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('#generalButtonSubmit').prop("disabled", false);
                    }
                });
            });
            /* END:: Save and Update Family Information */


            /* START: Delete Family Information */
            $(document).on('click', '.delete-family-general-info', function(e) {
                e.preventDefault();
                var infoId = $(this).attr("data-info-id");
                var token = $(this).data("token");
                swal({
                        title: 'Are you sure?',
                        text: "You will not be able to recover this data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('member/delete-family-general-info') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                info_id: infoId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message,
                                    options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml += '<li>' +
                                            value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON
                                        .heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .heading, jqXhr
                                        .responseJSON.message,
                                        options);
                                } else {
                                    toastr.error('Error',
                                        'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });

            /* START:: Member Internal Verification Information */
            $(document).on("click", "#internalVerificationId", function() {
                var memberId = $(this).attr("data-member-id");
                var internalVerificationId = $(this).attr(
                    "data-internal-verification-id");
                $.ajax({
                    url: "{{ URL::to('member/get-internal-verification') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        member_id: memberId,
                        internal_verification_id: internalVerificationId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewInternalVerification').html(res.html);
                        $('.js-source-states').select2();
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();

                    }
                });
            });

            /* START:: Save and Update Internal Verification  */
            $(document).on("click", "#internalVerificationButtonSubmit", function() {
                var formData = new FormData($('#internalVerificationData')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-internal-verification') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#internalVerificationButtonSubmit').prop(
                            "disabled", true);
                    },
                    success: function(res) {
                        $('#viewInternalVerification').html(res.html);
                        $('.js-source-states').select2();
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('#internalVerificationButtonSubmit').prop(
                            "disabled", false);
                    }
                });
            });
            /* END:: Save and Update Internal Verification */

            /* START: Delete Internal Verification */
            $(document).on('click', '.delete-internal-verification', function(e) {
                e.preventDefault();
                var internalVerificationId = $(this).attr(
                    "data-internal-verification-id");
                var token = $(this).data("token");
                swal({
                        title: 'Are you sure?',
                        text: "You will not be able to recover this data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('member/delete-internal-verification') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                internal_verification_id: internalVerificationId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message,
                                    options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml += '<li>' +
                                            value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON
                                        .heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .heading, jqXhr
                                        .responseJSON.message,
                                        options);
                                } else {
                                    toastr.error('Error',
                                        'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                            }
                        });
                    });

            });


            /* START:: To Get Family Info(Member Model) Modal */
            $(document).on("click", ".family-member-info", function() {
                var memberId = $(this).attr("data-member-id");
                var infoId = $(this).attr("data-info-id");
                $.ajax({
                    url: "{{ URL::to('member/get-family-member') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        member_id: memberId,
                        info_id: infoId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewMemberInfo').html(res.html);
                        $('.js-source-states').select2();
                        App.unblockUI();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        var errorsHtml = '';
                        if (jqXhr.status == 400) {
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[0] +
                                    '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading, {
                                    "closeButton": true,
                                    "positionClass": "toast-top-right"
                                });
                        } else if (jqXhr.status == 500) {
                            toastr.error(jqXhr.responseJSON.error.message,
                                jqXhr.statusText, {
                                    "closeButton": true,
                                    "positionClass": "toast-top-right"
                                });
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON
                                .heading, {
                                    "closeButton": true,
                                    "positionClass": "toast-top-right"
                                });
                        }

                    }
                });
            });
            /* END:: To Get Family Info(Member) Modal */

            /* START:: Save and Update Family Info(Member)  */
            $(document).on("click", "#familyMemberButtonSubmit", function() {
                var formData = new FormData($('#memberInformation')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-family-member') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#familyMemberButtonSubmit').prop("disabled",
                            true);
                    },
                    success: function(res) {
                        $('#viewMemberInfo').html(res.html);
                        $('.js-source-states').select2();
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('#familyMemberButtonSubmit').prop("disabled",
                            false);
                    }
                });
            });
            /* END:: Save and Update Family Info(Member Inofrmation)  */

            /* START: Delete Family Info(Member Inofrmation) */
            $(document).on('click', '.delete-family-member-info', function(e) {
                e.preventDefault();
                var memberId = $(this).attr("data-member-id");
                var infoId = $(this).attr("data-info-id");
                var token = $(this).data("token");
                swal({
                        title: "Are you sure",
                        text: "You will not be able to recover this data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('member/delete-family-member') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                member_id: memberId,
                                info_id: infoId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message,
                                    options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml += '<li>' +
                                            value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON
                                        .heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .heading, jqXhr
                                        .responseJSON.message,
                                        options);
                                } else {
                                    toastr.error('Error',
                                        'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                            }
                        });
                    });
            });
            /* END: Delete Family Info(Member Inofrmation) */



            $(document).on("click", "#mfsId", function() {
                var memberId = $(this).attr("data-member-id");
                var mfsId = $(this).attr(
                    "data-mfs-id");
                $.ajax({
                    url: "{{ URL::to('member/get-mfs') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        member_id: memberId,
                        mfs_id: mfsId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#viewMfs').html(res.html);
                        $('.js-source-states').select2();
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();

                    }
                });
            });
            $(document).on("click", "#mfsButtonSubmit", function() {
                var formData = new FormData($('#mfsData')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-mfs') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#mfsButtonSubmit').prop(
                            "disabled", true);
                    },
                    success: function(res) {
                        $('#viewMfs').html(res.html);
                        $('.js-source-states').select2();
                        setTimeout(function() {
                            location.reload();
                        }, 1000);
                        toastr.success(res.heading, res.message, options);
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
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, jqXhr
                                .responseJSON.heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        $('#mfsButtonSubmit').prop(
                            "disabled", false);
                    }
                });
            });
            $(document).on('click', '.delete-mfs', function(e) {
                e.preventDefault();
                var mfsId = $(this).attr(
                    "data-mfs-id");
                var token = $(this).data("token");
                swal({
                        title: 'Are you sure?',
                        text: "You will not be able to recover this data!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: "#DD6B55",
                        confirmButtonText: "Yes, delete it",
                        closeOnConfirm: true
                    },
                    function() {
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            url: "{{ url('member/delete-mfs') }}",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                                    .attr('content')
                            },
                            data: {
                                mfs_id: mfsId,
                                "_method": 'DELETE',
                                "_token": token,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                setTimeout(function() {
                                    location.reload();
                                }, 1000)
                                toastr.success(res.heading, res.message,
                                    options);
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml += '<li>' +
                                            value[0] + '</li>';
                                    });
                                    toastr.error(jqXhr.responseJSON
                                        .heading, errorsHtml,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .heading, jqXhr
                                        .responseJSON.message,
                                        options);
                                } else {
                                    toastr.error('Error',
                                        'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                            }
                        });
                    });

            });
        });
    </script>
@stop
