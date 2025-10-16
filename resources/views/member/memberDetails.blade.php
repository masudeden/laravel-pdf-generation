@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.MEMBER_DETAILS')
                </div>
                <div class="actions">

                    <button type="button" class="btn btn-md purple-studio go-back-btn border-radius-3"
                        onclick="history.back()">
                        <i class="fa fa-arrow-left"></i> @lang('english.CLICK_HERE_TO_GO_BACK')
                    </button>

                    &nbsp; &nbsp;
                    <?php
                    $displayNone = $msgAlert = '';
                    switch ($member->member_status_id) {
                        case 1:
                            $icon = "<i class='fa fa-arrow-right'></i>";
                            $msg = 'Click here to Procced for the Under Scrutiny ';
                            $msgAlert = 'Are you sure, Procced for the Under Scrutiny?';
                            break;
                        default:
                            $icon = '';
                            $msg = '';
                    }

                    ?>

                    @if (Helper::isPermissionExists('member.pendingToScrutiny'))
                        @if ($member->member_status_id == 1)
                            <a class='btn btn-info btn-xs tooltips under-scrutiny change-status'
                                data-id="{{ $member->id }}" data-status-id="{{ $member->member_status_id }}"
                                data-alert-title="{{ $msgAlert }}" title="">
                                {!! $msg . $icon !!}
                            </a>
                        @endif
                    @endif

                    @if (Helper::isPermissionExists('member.edit-member'))
                        @if (in_array($member->member_status_id, [2, 3, 4, 5, 6]) && $member->send_to_dca != 1)
                            <a class="btn btn-xs btn-info tooltips vcenter edit-member" title="Edit Member Info"
                                href="{!! URL::to('member/' . $member->id . '/edit-member' . Helper::queryPageStr($qpArr)) !!}">
                                @lang('english.EDIT') &nbsp;<i class="fas fa-edit"></i>
                            </a>
                        @endif
                    @endif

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
                                        @if (!empty($member->photo) && file_exists(public_path('storage/' . $member->photo)))
                                            <img src="{{ asset('public/storage/' . $member->photo) }}"
                                                class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                                alt="{{ $member->full_name ?? '' }}" />
                                        @else
                                            <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                                alt="{{ $member->full_name ?? '' }}" />
                                        @endif
                                    </li>
                                </ul>
                                <!-- SIDEBAR USER TITLE -->
                                <div class="profile-usertitle">
                                    <div class="text-center profile-usertitle-name">
                                        {{ $member->full_name ?? '' }}
                                    </div>
                                    <p></p>
                                </div>
                                <!-- END SIDEBAR USER TITLE -->
                                <!-- END PORTLET MAIN -->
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
                                                    <table class="table table-bordered basic-info-table">
                                                        <tr>
                                                            <td>@lang('english.NAME') (@lang('english.ENGLISH'))</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberNidInfo?->name }}

                                                                @if ($member->member_from == '2' && $member->nid_verified == '1' && $member->memberNidInfo->name_matched != 1)
                                                                    &nbsp;
                                                                    <span class="alert-tooltip-container ">

                                                                        <a class="alert-tooltip-text tooltips"
                                                                            title="{{ $member->memberNidInfo->name_from_excel ? __('english.FROM_EXCEL_INSERTION') . ': ' . $member->memberNidInfo->name_from_excel : '' }}"
                                                                            href="#">
                                                                            <i class="fa fa-info-circle"></i>
                                                                        </a>
                                                                    </span>
                                                                @endif

                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.NAME') (@lang('english.BANGLA'))</td>
                                                            <td class="text-bold">
                                                                {{ optional($member->memberNidInfo)->name_bn }}

                                                                @if ($member->member_from == '2' && $member->nid_verified == '1' && $member->memberNidInfo->name_bn_matched != 1)
                                                                    &nbsp;
                                                                    <span class="alert-tooltip-container ">

                                                                        <a class="alert-tooltip-text tooltips"
                                                                            title="{{ $member->memberNidInfo->name_bn_from_excel ? __('english.FROM_EXCEL_INSERTION') . ': ' . $member->memberNidInfo->name_bn_from_excel : '' }}"
                                                                            href="#">
                                                                            <i class="fa fa-info-circle"></i>
                                                                        </a>
                                                                    </span>
                                                                @endif

                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td>@lang('english.FATHER_NAME')</td>
                                                            <td class="text-bold">
                                                                {{ optional($member->memberNidInfo)->fathers_name }}

                                                                @if ($member->member_from == '2' && $member->nid_verified == '1' && $member->memberNidInfo->fathers_name_matched != 1)
                                                                    &nbsp;
                                                                    <span class="alert-tooltip-container ">

                                                                        <a class="alert-tooltip-text tooltips"
                                                                            title="{{ $member->memberNidInfo->fathers_name_from_excel ? __('english.FROM_EXCEL_INSERTION') . ': ' . $member->memberNidInfo->fathers_name_from_excel : '' }}"
                                                                            href="#">
                                                                            <i class="fa fa-info-circle"></i>
                                                                        </a>
                                                                    </span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.MOTHERS_NAME')</td>
                                                            <td class="text-bold">
                                                                {{ optional($member->memberNidInfo)->mothers_name }}

                                                                @if ($member->member_from == '2' && $member->nid_verified == '1' && $member->memberNidInfo->mothers_name_matched != 1)
                                                                    &nbsp;
                                                                    <span class="alert-tooltip-container ">

                                                                        <a class="alert-tooltip-text tooltips"
                                                                            title="{{ $member->memberNidInfo->mothers_name_from_excel ? __('english.FROM_EXCEL_INSERTION') . ': ' . $member->memberNidInfo->mothers_name_from_excel : '' }}"
                                                                            href="#">
                                                                            <i class="fa fa-info-circle"></i>
                                                                        </a>
                                                                    </span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>@lang('english.EMAIL')</td>
                                                            <td class="text-bold"> {{ $member->email }}
                                                            </td>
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
                                                            <td class="text-bold"> {{ $member->mobile_no }}
                                                            </td>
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
                                                                {{ optional($member->memberNidInfo)->nid_no }}
                                                            </td>
                                                        </tr>
                                                        @if ($member->certificate_no)
                                                            <tr>
                                                                <td>@lang('english.CERTIFICATE_NO')</td>
                                                                <td class="text-bold">
                                                                    {{ $member->certificate_no ?? null }}
                                                                </td>
                                                            </tr>
                                                        @endif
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
                                                                    {{ optional($member->memberStatus)->name }}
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


                <!-- START:: Training Information -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable ">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-briefcase green-color-style-color"></i>@lang('english.TRAINING_INFO')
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
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="9">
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


                <!-- START:: MFS Information -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable ">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-file green-color-style-color"></i>@lang('english.MFS_INFO')
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered">
                                            <thead>
                                                <tr>
                                                    <th> {{ __('english.MFS_ACCOUNT_NO') }} </th>
                                                    <th> {{ __('english.MFS_TYPE') }} </th>
                                                    <th> {{ __('english.MFS_OWNER') }} </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!empty($member->memberMfsInfo))
                                                    <tr>
                                                        <td>{{ $member->memberMfsInfo->account_no ?? null }}
                                                        </td>
                                                        <td>{{ $member->memberMfsInfo->type ?? null }}
                                                        </td>
                                                        <td>{{ $member->memberMfsInfo->owner ?? null }}
                                                        </td>

                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td colspan="9">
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
                <!-- END:: MFS Information-->

                <h3 class="internal-verification-section">
                    <b>@lang('english.ADDRESS_INFORMATION')</b>
                </h3>


                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <br>
                            <div class="portlet portlet-sortable box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-info-circle"></i>@lang('english.PERMANENT_ADDRESS')
                                        @lang('english.INFO')
                                    </div>
                                </div>
                                <div class="portlet-body" style="padding: 8px !important">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-6 table-responsive">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <td>@lang('english.DIVISION')</td>
                                                        <td class="{{ $member->memberPermanentAddressInfo->division_matched != 1 ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                            @if ($member->memberPermanentAddressInfo->division_matched != 1) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                            {{ $member->memberPermanentAddressInfo?->division?->name ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>@lang('english.DISTRICT')</td>
                                                        <td class="{{ $member->memberPermanentAddressInfo->district_matched != 1 ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                            @if ($member->memberPermanentAddressInfo->district_matched != 1) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                            {{ $member->memberPermanentAddressInfo?->district?->name ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            @lang('english.UPAZILA')
                                                        </td>
                                                        <td class="{{ $member->memberPermanentAddressInfo->upazila_matched != 1 ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                            @if ($member->memberPermanentAddressInfo->upazila_matched != 1) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                            {{ $member->memberPermanentAddressInfo?->upazila?->name ?? 'N/A' }}
                                                        </td>
                                                    </tr>

                                                    @if ($member->memberPermanentAddressInfo?->address_type == 1)
                                                        <tr>
                                                            <td>@lang('english.UNION')</td>
                                                            <td class="{{ $member->memberPermanentAddressInfo->union_matched != 1 ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                                @if ($member->memberPermanentAddressInfo->union_matched != 1) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                                {{ $member->memberPermanentAddressInfo?->union?->name ??
                                                                    'N/A' .
                                                                        ($member->memberPermanentAddressInfo?->union_or_ward_nid
                                                                            ? ' (From User: ' . $member->memberPermanentAddressInfo->union_or_ward_nid . ')'
                                                                            : '') }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if (optional($member->memberPermanentAddressInfo)->address_type == 2)
                                                        <tr>
                                                            <td>@lang('english.CITY_CORPORATION')</td>
                                                            <td class="{{ $member->memberPermanentAddressInfo->city_corporation_matched != 1 ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                                @if ($member->memberPermanentAddressInfo->city_corporation_matched != 1) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                                {{ $member->memberPermanentAddressInfo?->cityCorporation?->name ?? 'N/A' .
                                                                        ($member->memberPermanentAddressInfo?->city_corporation_or_pourashava_nid
                                                                            ? ' (From User: ' . $member->memberPermanentAddressInfo->city_corporation_or_pourashava_nid . ')'
                                                                            : '')  }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if (optional($member->memberPermanentAddressInfo)->address_type == 3)
                                                        <tr>
                                                            <td>@lang('english.POURASHAVA')</td>
                                                            <td class="{{ $member->memberPermanentAddressInfo->pourashava_matched != 1 ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                                @if ($member->memberPermanentAddressInfo->pourashava_matched != 1) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                                {{ $member->memberPermanentAddressInfo?->pourashava?->name ?? 'N/A' .
                                                                        ($member->memberPermanentAddressInfo?->city_corporation_or_pourashava_nid
                                                                            ? ' (From User: ' . $member->memberPermanentAddressInfo->city_corporation_or_pourashava_nid . ')'
                                                                            : '')  }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </table>
                                            </div>

                                            <div class="col-md-6 table-responsive">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <td>@lang('english.POST_OFFICE')</td>
                                                        <td class="text-bold">
                                                            {{ $member->memberPermanentAddressInfo?->post_office ?? 'N/A' }}
                                                    </tr>
                                                    <tr>
                                                        <td>@lang('english.WARD')</td>
                                                        <td class="{{ $member->memberPermanentAddressInfo->ward_matched != 1 ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                            @if ($member->memberPermanentAddressInfo->ward_matched != 1) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                            {{ $member->memberPermanentAddressInfo?->ward?->name ?? 'N/A' .
                                                                        ($member->memberPermanentAddressInfo?->ward_for_union_porishod_nid
                                                                            ? ' (From User: ' . $member->memberPermanentAddressInfo->ward_for_union_porishod_nid . ')'
                                                                            : '')  }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>@lang('english.VILLAGE')</td>
                                                        <td class="text-bold">
                                                            {{ $member->memberPermanentAddressInfo?->village ?? 'N/A' }}
                                                    </tr>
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
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <br>
                            <div class="portlet portlet-sortable box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-info-circle"></i>@lang('english.PRESENT_ADDRESS')
                                        @lang('english.INFO')
                                    </div>
                                </div>
                                <div class="portlet-body" style="padding: 8px !important">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-md-6 table-responsive">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <td>@lang('english.DIVISION')</td>
                                                        <td class="text-bold">
                                                            {{ $member->memberPresentAddressInfo?->division?->name ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>@lang('english.DISTRICT')</td>
                                                        <td class="text-bold">
                                                            {{ $member->memberPresentAddressInfo?->district?->name ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            @lang('english.UPAZILA')
                                                        </td>
                                                        <td class="text-bold">
                                                            {{ $member->memberPresentAddressInfo?->upazila?->name ?? 'N/A' }}
                                                        </td>
                                                    </tr>

                                                    @if ($member->memberPresentAddressInfo?->address_type == 1)
                                                        <tr>
                                                            <td>@lang('english.UNION')</td>
                                                               <td class="{{ empty($member->memberPresentAddressInfo->union_id) ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                                @if (empty($member->memberPresentAddressInfo->union_id)) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                                {{ $member->memberPresentAddressInfo?->union?->name ??
                                                                    'N/A' .
                                                                        ($member->memberPresentAddressInfo?->union_or_ward_nid
                                                                            ? ' (From User: ' . $member->memberPresentAddressInfo->union_or_ward_nid . ')'
                                                                            : '') }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if ($member->memberPresentAddressInfo?->address_type == 2)
                                                        <tr>
                                                            <td>@lang('english.CITY_CORPORATION')</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberPresentAddressInfo?->cityCorporation?->name ?? 'N/A' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    @if ($member->memberPresentAddressInfo?->address_type == 3)
                                                        <tr>
                                                            <td>@lang('english.POURASHAVA')</td>
                                                            <td class="text-bold">
                                                                {{ $member->memberPresentAddressInfo?->pourashava?->name ?? 'N/A' }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </table>
                                            </div>

                                            <div class="col-md-6 table-responsive">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <td>@lang('english.POST_OFFICE')</td>
                                                        <td class="text-bold">
                                                            {{ $member->memberPresentAddressInfo->post_office ?? 'N/A' }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>@lang('english.WARD')</td>
                                                           <td class="{{ empty($member->memberPresentAddressInfo->ward_id) ? 'unmatched-class-details-info tooltips' : '' }} text-bold"
                                                            @if ($member->memberPresentAddressInfo->ward_id != 1) title="@lang('english.ADDRESS_MODIFICATION_NEEDED')" @endif>
                                                            {{ $member->memberPresentAddressInfo?->ward?->name ?? 'N/A' .
                                                                        ($member->memberPresentAddressInfo?->ward_nid
                                                                            ? ' (From User: ' . $member->memberPresentAddressInfo->ward_nid . ')'
                                                                            : null)  }}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>@lang('english.VILLAGE')</td>
                                                        <td class="text-bold">
                                                            {{ $member->memberPresentAddressInfo->village ?? 'N/A' }}
                                                    </tr>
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

                <h3 class="internal-verification-section">
                    <b>@lang('english.INTERNAL_VERIFICATION') @lang('english.INFO')</b>
                </h3>

                <!-- START:: Member internal Verification -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-users green-color-style-color"></i>@lang('english.PERSONAL_INFO')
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
                                                        {{ __('english.CHEST') }}
                                                        {{ __('english.CM') }}</th>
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
                                                        {{ __('english.IDENTIFICATION_MARK') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.DOB_CERTIFICATE_NO') }}
                                                    </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.SPECIFIC_SKILLS') }}</th>

                                                    <th class="text-center vcenter">
                                                        {{ __('english.PROVIDED_INFORMATION') }} </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.RESIDENCE_INFORMATION') }} </th>
                                                    <th class="text-center vcenter">
                                                        {{ __('english.OTHER_INFORMATION') }}
                                                    </th>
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
                                                    </tr>
                                                @else
                                                    <tr>
                                                        <td colspan="20">
                                                            {{ __('english.NO_DATA_FOUND') }}</td>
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
                                                    <th class="vcenter"> {{ __('english.YEAR') }}
                                                    </th>
                                                    <th class="vcenter"> {{ __('english.RESULT') }} </th>
                                                    <th class="vcenter"> {{ __('english.REMARKS') }}
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberAcademicInformation->isNotEmpty())
                                                    @foreach ($member->memberAcademicInformation as $academicInfo)
                                                        <tr>
                                                            <td class="fit">{{ $loop->iteration }}
                                                            </td>
                                                            <td>{{ $academicInfo->academiclevel ? $academicInfo->academiclevel->education_deg_eng :
                                                                        (!empty($academicInfo->academic_level_text)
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


                <!-- START:: Family Information (General) -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-users green-color-style-color"></i>@lang('english.FAMILY_INFORMATION_GENERAL')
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
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="6">@lang('english.NO_DATA_FOUND')</td>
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
                                                    <th class="text-center text-center vcenter">
                                                        @lang('english.PERCENTAGE')
                                                        @lang('english.PERCENTAGE_ICON')</th>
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

                <!-- External Verification starts Here -->
                <h3 class="internal-verification-section">
                    <b>@lang('english.EXTERNAL_POLICE_VERIFICATION') @lang('english.INFO')</b>
                </h3>


                <!-- Start:: Member Verification  Info  -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-info-circle green-color-style-color"></i>@lang('english.MEMBER_VERIFICATION_INFO')
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="vcenter"> @lang('english.RELIGION') </th>
                                                    <th class="vcenter">@lang('english.VERIFICATION_DATE') </th>
                                                    <th class="vcenter">@lang('english.EXPIRY_DATE') </th>
                                                    <th class="vcenter">@lang('english.ATTACHMENT') </th>
                                                    <th class="vcenter">@lang('english.REMARKS') </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (!empty($member->memberVerificationInfo))
                                                    <tr>
                                                        <td class="vcenter">
                                                            {{ $member->memberVerificationInfo?->religion->name }}
                                                        </td>
                                                        <td class="vcenter">
                                                            {!! !empty($member->memberVerificationInfo->verification_date)
                                                                ? Helper::formatDateFull($member->memberVerificationInfo->verification_date)
                                                                : '' !!}
                                                        </td>
                                                        <td class="vcenter">
                                                            {!! !empty($member->memberVerificationInfo->expiry_date)
                                                                ? Helper::formatDateFull($member->memberVerificationInfo->expiry_date)
                                                                : '' !!}
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($member->memberVerificationInfo->attachment)
                                                                <a href="{{ asset('public/storage/' . $member->memberVerificationInfo->attachment) }}"
                                                                    class="btn btn-xs red tooltips"
                                                                    title="@lang('english.VIEW_ATTACHEMENT')" target="_blank">
                                                                    <i class="fas fa-file-pdf"></i>
                                                                </a>
                                                            @endif
                                                        </td>
                                                        <td class="vcenter">
                                                            {{ $member->memberVerificationInfo?->remarks ?? null }}
                                                        </td>
                                                    </tr>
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
                <!-- End:: Member Verification  Info -->


                <!-- Start:: Member Financial States  -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-info-circle green-color-style-color"></i>@lang('english.MEMBER_FINANCIAL_STATES')
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="vcenter"> @lang('english.SERIAL') </th>
                                                    <th class="vcenter"> @lang('english.RELATION') </th>
                                                    <th class="vcenter"> @lang('english.NAME') </th>
                                                    <th class="vcenter">@lang('english.NATURE_OF_BUSINESS') </th>
                                                    <th class="vcenter">@lang('english.PROFESSION') </th>
                                                    <th class="vcenter">@lang('english.MONTHLY_INCOME') </th>
                                                    <th class="vcenter">@lang('english.REMARKS') </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberFinancialStates->isNotEmpty())
                                                    @foreach ($member->memberFinancialStates as $information)
                                                        <tr>
                                                            <td class="fit vcenter">
                                                                {!! $loop->iteration !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->memberFamilyRelation?->name !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->name ?? null !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->nature_of_business ?? null !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->memberFamilyProfession?->name !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->monthly_income ?? null !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->remarks ?? null !!}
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
                <!-- End:: Member Financial States -->


                <!-- Start:: Political Status  -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable ">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i
                                            class="fa fa-graduation-cap green-color-style-color"></i>@lang('english.MEMBER')&nbsp;(@lang('english.POLITICAL_STATUS'))
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="vcenter" rowspan="2">
                                                        @lang('english.SERIAL')
                                                    </th>
                                                    <th class="vcenter" rowspan="2">
                                                        @lang('english.POLITICAL_PARTY_NAME')
                                                    </th>
                                                    <th class="vcenter" rowspan="2">
                                                        @lang('english.YEAR')
                                                    </th>
                                                    <th class="vcenter" rowspan="2">@lang('english.DESIGNATION')
                                                    </th>
                                                    <th class="text-center vcenter" colspan="2">
                                                        @lang('english.TENURE')
                                                    </th>
                                                    <th class="vcenter" rowspan="2">
                                                        @lang('english.REMARKS')
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <th>@lang('english.FROM_DATE')</th>
                                                    <th>@lang('english.TO_DATE')</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberPoliticalStatus->isNotEmpty())
                                                    @foreach ($member->memberPoliticalStatus as $politicalInfo)
                                                        <tr>
                                                            <td class="fit">
                                                                {!! $loop->iteration !!}
                                                            </td>
                                                            <td>
                                                                {!! $politicalInfo->political_party_name ?? null !!}
                                                            </td>
                                                            <td>
                                                                {!! $politicalInfo->year ?? null !!}
                                                            </td>
                                                            <td>
                                                                {!! $politicalInfo->designation ?? null !!}
                                                            </td>
                                                            <td>
                                                                {!! $politicalInfo->from_date ?? null !!}
                                                            </td>
                                                            <td>
                                                                {!! $politicalInfo->to_date ?? null !!}
                                                            </td>
                                                            <td>
                                                                {!! $politicalInfo->remarks ?? null !!}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="8">@lang('english.NO_DATA_FOUND')</td>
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
                <!-- End:: Political Status -->


                <!-- Start:: Relatives Information (Member)  -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-info-circle green-color-style-color"></i>@lang('english.RELATIVES_INFO')
                                    </div>
                                </div>
                                <div class="portlet-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th class="vcenter"> @lang('english.SERIAL') </th>
                                                    <th class="vcenter"> @lang('english.RELATION') </th>
                                                    <th class="vcenter"> @lang('english.NAME') </th>
                                                    <th class="vcenter">@lang('english.AGE') </th>
                                                    <th class="vcenter">@lang('english.PROFESSION') </th>
                                                    <th class="vcenter">@lang('english.MOBILE') </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberRelatives->isNotEmpty())
                                                    @foreach ($member->memberRelatives as $information)
                                                        <tr>
                                                            <td class="fit">
                                                                {!! $loop->iteration !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->memberRelativesRelation?->name !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->name ?? null !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->age ?? null !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->memberFamilyProfession?->name !!}
                                                            </td>
                                                            <td class="vcenter">
                                                                {!! $information->mobile ?? null !!}
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="9">
                                                            {{ __('english.NO_DATA_FOUND') }}</td>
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
                <!-- End:: Relatives Information (Member) -->


                <h3 class="internal-verification-section">
                    <b>@lang('english.PROFESSIONAL_PROFILE') @lang('english.INFO')</b>
                </h3>

                <!-- START:: professional Information -->
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12 column sortable ">
                            <div class="portlet box green green-color-style">
                                <div class="portlet-title ui-sortable-handle">
                                    <div class="caption">
                                        <i class="fa fa-briefcase green-color-style-color"></i>@lang('english.PROFESSIONAL_PROFILE')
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
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($member->memberProfessionalInformation->isNotEmpty())
                                                    @foreach ($member->memberProfessionalInformation as $professionalInfo)
                                                        <tr>
                                                            <td class="fit">{{ $loop->iteration }}
                                                            </td>
                                                            <!-- Use loop iteration for serial number -->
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
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="9">
                                                            {{ __('english.NO_DATA_FOUND') }}</td>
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


                <!-- START:: elimination Information -->
                @if (!$member->memberEliminationInfo->isEmpty())
                    <h3 class="internal-verification-section">
                        <b>@lang('english.ELIMINATION') @lang('english.INFO')</b>
                    </h3>
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 column sortable ">
                                <div class="portlet box green green-color-style">
                                    <div class="portlet-title ui-sortable-handle">
                                        <div class="caption">
                                            <i class="fa fa-briefcase green-color-style-color"></i>@lang('english.ELIMINATION')
                                            @lang('english.INFO')
                                        </div>

                                    </div>
                                    <div class="portlet-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th> {{ __('english.ELIMINATION_CRITERIA') }}
                                                        </th>
                                                        <th>{{ __('english.ELIMINATION') . ' ' . __('english.DATE') }}
                                                        </th>
                                                        <th> {{ __('english.REMARKS') }} </th>
                                                        <th> {{ __('english.ATTACHMENT') }} </th>
                                                        <th>{{ __('english.REVERT') . ' ' . __('english.DATE') }}
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($member->memberEliminationInfo as $key => $eliminationInfo)
                                                        <tr>
                                                            <td>{{ !empty($eliminationInfo->criteria_id) ? Helper::memberEliminationCriteriaArr($eliminationInfo->criteria_id) : '' }}
                                                            </td>
                                                            <td>{{ !empty($eliminationInfo->date) ? Helper::formatDateFull($eliminationInfo->date) : '' }}
                                                            </td>
                                                            <td>{{ $eliminationInfo->remarks ?? '' }}
                                                            </td>
                                                            <td class="text-center">
                                                                @if (!empty($eliminationInfo->attachment))
                                                                    <a href="{{ asset('public/storage/' . $eliminationInfo->attachment) }}"
                                                                        class="btn btn-xs red tooltips"
                                                                        title="@lang('english.VIEW_ATTACHEMENT')" target="_blank">
                                                                        <i class="fas fa-file-pdf"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>{{ !empty($eliminationInfo->revert_date) ? Helper::formatDateFull($eliminationInfo->revert_date) : '' }}
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <!-- END:: elimination Information-->


                <!-- START:: blacklist Information -->
                @if (!$member->memberBlackListInfo->isEmpty())
                    <h3 class="internal-verification-section">
                        <b>@lang('english.BLACKLIST') @lang('english.INFO')</b>
                    </h3>
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 column sortable ">
                                <div class="portlet box green green-color-style">
                                    <div class="portlet-title ui-sortable-handle">
                                        <div class="caption">
                                            <i class="fa fa-briefcase green-color-style-color"></i>@lang('english.BLACKLIST')
                                            @lang('english.MEMBER')
                                            @lang('english.INFO')
                                        </div>

                                    </div>
                                    <div class="portlet-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th> {{ __('english.DATE') . ' ' . __('english.OF') . ' ' . __('english.BLACKLIST') }}
                                                        </th>
                                                        <th> {{ __('english.REMARKS') }} </th>
                                                        <th> {{ __('english.ATTACHMENT') }} </th>
                                                        <th> {{ __('english.DATE') . ' ' . __('english.OF') . ' ' . __('english.REVERT') }}
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($member->memberBlackListInfo as $key => $blackListInfo)
                                                        <tr>
                                                            <td>{{ !empty($blackListInfo->date) ? Helper::formatDateFull($blackListInfo->date) : '' }}
                                                            </td>
                                                            <td>{{ $blackListInfo->remarks ?? '' }}
                                                            </td>
                                                            <td class="text-center">
                                                                @if (!empty($blackListInfo->attachment))
                                                                    <a href="{{ asset('public/storage/' . $blackListInfo->attachment) }}"
                                                                        class="btn btn-xs red tooltips"
                                                                        title="@lang('english.VIEW_ATTACHEMENT')" target="_blank">
                                                                        <i class="fas fa-file-pdf"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>{{ !empty($blackListInfo->revert_date) ? Helper::formatDateFull($blackListInfo->revert_date) : '' }}
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <!-- END:: blacklist Information-->


                <!-- START:: blacklist applicant Information -->
                @if (!$member->applicantBlackListInfo->isEmpty())
                    <h3 class="internal-verification-section">
                        <b>@lang('english.BLACKLIST') @lang('english.APPLICANT') @lang('english.INFO')</b>
                    </h3>
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-12 column sortable ">
                                <div class="portlet box green green-color-style">
                                    <div class="portlet-title ui-sortable-handle">
                                        <div class="caption">
                                            <i class="fa fa-briefcase green-color-style-color"></i>@lang('english.BLACKLIST')
                                            @lang('english.APPLICANT')
                                            @lang('english.INFO')
                                        </div>

                                    </div>
                                    <div class="portlet-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th> {{ __('english.DATE') . ' ' . __('english.OF') . ' ' . __('english.BLACKLIST') }}
                                                        </th>
                                                        <th> {{ __('english.REMARKS') }} </th>
                                                        <th> {{ __('english.ATTACHMENT') }} </th>
                                                        <th> {{ __('english.DATE') . ' ' . __('english.OF') . ' ' . __('english.REVERT') }}
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($member->applicantBlackListInfo as $key => $blackListInfo)
                                                        <tr>
                                                            <td>{{ !empty($blackListInfo->date) ? Helper::formatDateFull($blackListInfo->date) : '' }}
                                                            </td>
                                                            <td>{{ $blackListInfo->remarks ?? '' }}
                                                            </td>
                                                            <td class="text-center">
                                                                @if (!empty($blackListInfo->attachment))
                                                                    <a href="{{ asset('public/storage/' . $blackListInfo->attachment) }}"
                                                                        class="btn btn-xs red tooltips"
                                                                        title="@lang('english.VIEW_ATTACHEMENT')" target="_blank">
                                                                        <i class="fas fa-file-pdf"></i>
                                                                    </a>
                                                                @endif
                                                            </td>
                                                            <td>{{ !empty($blackListInfo->revert_date) ? Helper::formatDateFull($blackListInfo->revert_date) : '' }}
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <!-- END:: blacklist applicant Information-->
            </div>
        </div>
    </div>


    <script type="text/javascript">
        $(document).on('click', '.change-status', function(e) {
            e.preventDefault();
            var memberId = $(this).data('id');
            var msgAlert = $(this).data('alert-title');
            var statusId = $(this).data('status-id');

            if (statusId == 1) {
                url = "{{ URL::to('member/pending-to-under-scrutiny') }}";
            } else if (statusId == 4) {
                url = "{{ URL::to('member/member-to-external') }}";
            } else if (statusId == 5) {
                url = "{{ URL::to('member/complete-external-verification') }}";
            }

            swal({
                    title: msgAlert,
                    text: '',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes",
                    cancelButtonText: 'No, cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true

                },
                function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: url,
                            type: "POST",
                            dataType: "json",
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content'),
                            },
                            data: {
                                member_id: memberId,
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                toastr.success(res.message, res.heading,
                                    options);

                                setTimeout(function() {
                                    window.location.href =
                                        "{{ URL::to('member') }}?type=" +
                                        res.member_status_id;
                                }, 1000);
                                // setTimeout(location.reload.bind(location),
                                //     1000);
                                // App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status === 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value[
                                            0] + '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr.responseJSON
                                        .heading,
                                        options);
                                } else if (jqXhr.status === 401) {
                                    toastr.error(jqXhr.responseJSON.message, '',
                                        options);
                                } else {
                                    toastr.error('Error',
                                        'Something went wrong', options);
                                }
                                App.unblockUI();
                            },
                        });
                    } else {
                        //swal(sa_popupTitleCancel, sa_popupMessageCancel, "error");
                    }
                });
        });
    </script>
@stop
