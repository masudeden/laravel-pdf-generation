@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-badge"></i>@lang('english.MEMBERS'):
                            {{ $memberStatusList[request('type')] ?? '' }}
                        </div>

                        <div class="pull-right" style="margin-top: 8px;" id="groupIcon">
                            <a href="{{ URL::to('member' . Helper::queryPageStr($qpArr) . '&view=print') }}"
                                title="Print" target="_blank" class="btn btn-xs btn-info tooltips rounded-0 print"><i
                                    class="fa fa-print"></i></a>

                            {{-- <a href="{{ URL::to('member' . Helper::queryPageStr($qpArr) . '&view=pdf') }}"
                                title="Download" target="_blank" class="btn btn-xs btn-primary tooltips rounded-0 print"><i
                                    class="fa fa-print"></i></a> --}}

                            <a href="{{ URL::to('member' . Helper::queryPageStr($qpArr) . '&view=excel') }}"
                                title="Excel" target="_blank" class="btn btn-xs btn-danger tooltips rounded-0"><i
                                    class="fa fa-file-excel"></i></a>
                        </div>
                    </div>
                    <div class="portlet-body">
                        <!-- Begin Filter-->

                        <form action="{{ url('member/filter') }}?type={{ request('type') }}" method="POST"
                            class="form-horizontal">
                            @csrf
                            <input type="hidden" name="filter" value="{{ Helper::queryPageStr($qpArr) }}">
                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-5" for="search">@lang('english.SEARCH'):</label>
                                        <div class="col-md-7">
                                            <input type="text" name="fil_search" value="{{ request('fil_search') }}"
                                                class="form-control tooltips"
                                                title="{{ in_array($request->type, [4, 5, 6, 10, 11, 12]) ? 'VDP ID / ' : '' }} Name / Email / Mobile"
                                                placeholder="{{ in_array($request->type, [4, 5, 6, 10, 11, 12]) ? 'VDP ID / ' : '' }} Name / Email / Mobile"
                                                list="info" autocomplete="off">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="control-label col-md-3" for="search">@lang('english.NID'):</label>
                                        <div class="col-md-9">
                                            <input type="text" name="nid" value="{{ request('nid') }}"
                                                class="form-control tooltips" title="Search with NID"
                                                placeholder="Search with NID" autocomplete="off">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <select name="is_trained" id="isTrainedId"
                                                class="form-control js-source-states">
                                                @foreach ($memberTrainTypeList as $key => $value)
                                                    <option value="{{ $key }}"
                                                        {{ request('is_trained') == $key ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <div class="col-md-12">
                                            <select name="nid_verify_or_non" id="nidVerifyOrNon"
                                                class="form-control js-source-states">
                                                @foreach ($nidVerifyTypeList as $key => $value)
                                                    <option value="{{ $key }}"
                                                        {{ request('nid_verify_or_non') == $key ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">

                                @php
                                    $user = Auth::user();
                                    $disableRange = $disableDistrict = $disableUpazila = '';
                                    $rangeIdAdmin = $districtIdAdmin = $upazilaIdAdmin = null;
                                    if (in_array($user->user_group_id, [3, 13])) {
                                        //range
                                        $disableRange = 'disabled';
                                        $rangeIdAdmin = $user->range_id ?? null;
                                    } elseif (in_array($user->user_group_id, [4, 12])) {
                                        //district
                                        $disableRange = 'disabled';
                                        $disableDistrict = 'disabled';
                                        $rangeIdAdmin = $user->district->range_id ?? null;
                                        $districtIdAdmin = $user->district_id ?? null;
                                    } elseif (in_array($user->user_group_id, [5, 14])) {
                                        //upazila
                                        $disableRange = 'disabled';
                                        $disableDistrict = 'disabled';
                                        $disableUpazila = 'disabled';

                                        $rangeIdAdmin = $user->upazila->district->range_id ?? null;
                                        $districtIdAdmin = $user->upazila->district_id ?? null;
                                        $upazilaIdAdmin = $user->upazila_id ?? null;
                                    }
                                @endphp

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-5">@lang('english.RANGE'):</label>
                                        <div class="col-md-7">
                                            <select name="range_id" id="rangeId" {{ $disableRange }}
                                                class="form-control js-source-states">
                                                @foreach ($rangeList as $key => $value)
                                                    <option value="{{ $key }}"
                                                        {{ request('range_id') == $key || $rangeIdAdmin == $key ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label col-md-3">@lang('english.DISTRICT'):</label>
                                        <div class="col-md-9">
                                            <select name="district_id" id="districtId" {{ $disableDistrict }}
                                                class="form-control js-source-states">
                                                @foreach ($districtList as $key => $value)
                                                    <option value="{{ $key }}"
                                                        {{ request('district_id') == $key || $districtIdAdmin == $key ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="control-label col-md-5">@lang('english.UPAZILA'):</label>
                                        <div class="col-md-7">
                                            <select name="upazila_id" id="upazilaId" {{ $disableUpazila }}
                                                class="form-control js-source-states">
                                                @foreach ($upazilaList as $key => $value)
                                                    <option value="{{ $key }}"
                                                        {{ request('upazila_id') == $key || $upazilaIdAdmin == $key ? 'selected' : '' }}>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form">
                                        <button type="submit"
                                            class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                                            <i class="fa fa-search"></i> @lang('english.FILTER')
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!-- End Filter -->

                        <div class="display-flex member-top-section responsive-layout">
                            <!-- Select All Checkbox -->
                            <div class="custom-checkbox select-all-member-div" style="display: none;">
                                <input type="checkbox" id="select-all-member">
                                <label for="select-all-member" id="select-all-member-label">
                                    @lang('english.SELECT_ALL') (@lang('english.THIS_PAGE'))
                                </label>
                            </div>

                            <!-- All Members Checkbox -->
                            @if (in_array($request->type, [1]))
                                <div class="custom-checkbox select-all-member-div-t" style="display: none;">
                                    <input type="checkbox" name="all_member_confirmation" id="select-all-member-t"
                                        value="1">
                                    <label for="select-all-member-t" id="select-all-member-label-t">
                                        @lang('english.ALL') @lang('english.MEMBER')
                                    </label>
                                </div>
                            @endif

                            <!-- Batch Confirmation -->
                            @if (in_array($request->type, [1, 2, 3]))
                                @if (!$targetArr->isEmpty())
                                    <div class="custom-checkbox">
                                        <input type="checkbox" name="batch_confirmation" id="batch-confirmation-switch">
                                        <label for="batch-confirmation-switch" id="batch-confirmation-switch-label">
                                            @lang('english.BATCH_CONFIRMATION')
                                        </label>
                                    </div>

                                    <!-- NID Stats -->
                                    <div class="label-group">
                                        <span class="label label-green">@lang('english.NID_VERIFIED'):
                                            {{ $nidVerifiedMemberCount ?? 0 }}</span>
                                        <span class="label label-danger">@lang('english.NID_NOT_VERIFIED'):
                                            {{ $nidNotVerifiedMemberCount ?? 0 }}</span>
                                    </div>

                                    <!-- Verification Start Button -->
                                    @if (Helper::isPermissionExists('member.nidVerificationProcessStart'))
                                        @if (!empty($nidNotVerifiedMemberCount) && $nidNotVerifiedMemberCount > 0)
                                            <span class="label label-info nid-verification-process"
                                                id="nidVerificationProcess" data-type="{{ $request->type }}">
                                                <label class="svg-icon-nid-verification-process">
                                                    {!! Helper::load_svg('img/svg/icon/nid_verified.svg') !!}
                                                </label>
                                                <span class="nid-verification-process-text-for-all">
                                                    @lang('english.START_NID_VERIFICATION_FOR_ALL')
                                                    {{ $memberStatusList[request('type')] ?? '' }}
                                                    @lang('english.MEMBERS')
                                                </span>
                                                <span class="nid-verification-process-text-for-selected"
                                                    style="display: none;">
                                                    @lang('english.START_NID_VERIFICATION_FOR_SELECTED')
                                                    {{ $memberStatusList[request('type')] ?? '' }}
                                                    @lang('english.MEMBERS')
                                                </span>
                                            </span>
                                        @endif
                                    @endif

                                    <div id="nidCountDiv"></div>
                                @endif
                            @endif
                        </div>


                        <div class="table-responsive table">
                            <table class="table table-striped table-bordered table-hover vdp-member-table">
                                <thead>
                                    <tr>
                                        <th class="vcenter text-center" width="80">
                                            @lang('english.SL_NO')</th>
                                        @if (in_array($request->type, [4, 5, 6, 10, 11, 12]))
                                            <th class="vcenter text-center">@lang('english.VDP_ID')</th>
                                        @endif
                                        <th class="vcenter text-center">@lang('english.NAME')</th>
                                        <th class="vcenter text-center">@lang('english.PHOTO')</th>
                                        <th class="vcenter text-center">@lang('english.MOBILE_NO')</th>
                                        <th class="vcenter text-center">@lang('english.NID_NO')</th>
                                        <th class="vcenter text-center">@lang('english.DATE_OF_BIRTH')</th>
                                        <th class="vcenter text-center">@lang('english.DISTRICT')</th>
                                        <th class="vcenter text-center">@lang('english.UPAZILA')</th>
                                        <th class="vcenter text-center">@lang('english.TRAINING_TYPE')</th>
                                        @if (Helper::isPermissionExists('member.pendingToScrutiny') ||
                                                Helper::isPermissionExists('member.getInternalMessage') ||
                                                Helper::isPermissionExists('member.member-details') ||
                                                Helper::isPermissionExists('member.completeInternalVerification') ||
                                                Helper::isPermissionExists('member.memberToExternal') ||
                                                Helper::isPermissionExists('member.completeExternalVerification') ||
                                                Helper::isPermissionExists('member.edit-member') ||
                                                Helper::isPermissionExists('member.internal-verification') ||
                                                Helper::isPermissionExists('member.external-verification') ||
                                                Helper::isPermissionExists('member.delete-permanently') ||
                                                Helper::isPermissionExists('member.eliminateMember') ||
                                                Helper::isPermissionExists('member.blacklistApplicant') ||
                                                Helper::isPermissionExists('member.blacklistMember') ||
                                                Helper::isPermissionExists('member.makeAlumniMember') ||
                                                Helper::isPermissionExists('member.vdp-to-ansar') ||
                                                Helper::isPermissionExists('member.removeFromBlacklist'))
                                            <th class="td-actions text-center vcenter" width="100">
                                                @lang('english.ACTION')
                                                {{-- @if ($request->type == 4 || $request->type == 5)
                                                    <a href="#" class="tooltips others-btn-show-hide"
                                                        title="Click here to show or hide others buttons">
                                                        <i class='fa fa-eye text-blue'></i>
                                                    </a>
                                                @endif --}}
                                            </th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($targetArr->isNotEmpty())
                                        <?php
                                        $page = Request::get('page');
                                        $page = empty($page) ? 1 : $page;
                                        $sl = ($page - 1) * Session::get('paginatorCount');
                                        ?>
                                        @foreach ($targetArr as $target)
                                            <?php
                                            $title = $disabled = null;
                                            $divisionCheck = !empty($target->memberPermanentAddressInfo->division_id);
                                            $districtCheck = !empty($target->memberPermanentAddressInfo->district_id);
                                            $upazilaCheck = !empty($target->memberPermanentAddressInfo->upazila_id);

                                            $unionCheck = $cityCorpCheck = $pourashavaCheck = true;
                                            if (isset($target->memberPermanentAddressInfo) && !empty($target->memberPermanentAddressInfo)) {
                                                if ($target->memberPermanentAddressInfo->address_type == 1) {
                                                    $unionCheck = !empty($target->memberPermanentAddressInfo->union_id);
                                                } elseif ($target->memberPermanentAddressInfo->address_type == 2) {
                                                    $cityCorpCheck = !empty($target->memberPermanentAddressInfo->city_corporation_id);
                                                } elseif ($target->memberPermanentAddressInfo->address_type == 3) {
                                                    $pourashavaCheck = !empty($target->memberPermanentAddressInfo->pourashava_id);
                                                }
                                            }

                                            $wardCheck = !empty($target->memberPermanentAddressInfo->ward_id);
                                            $villageCheck = !empty($target->memberPermanentAddressInfo->village);
                                            $postOfficeCheck = !empty($target->memberPermanentAddressInfo->post_office);

                                            // Set $addressModify to true only if all conditions are true
                                            $addressModifyNoNeed = $divisionCheck && $districtCheck && $upazilaCheck && $unionCheck && $wardCheck && $villageCheck && $postOfficeCheck;
                                            if ($request->type == 3) {
                                                if ($target->nid_verified != 1) {
                                                    $disabled = 'disabled';
                                                    $title = __('english.NID_NOT_VERIFIED') . ' for Send to DCA';
                                                }
                                                if (!$addressModifyNoNeed) {
                                                    $disabled = 'disabled';
                                                    $title = __('english.ADDRESS_MODIFICATION_NEEDED') . ' for Send to DCA';
                                                }
                                                if ($target->nid_verified != 1 && !$addressModifyNoNeed) {
                                                    $title = __('english.NID_NOT_VERIFIED') . ' & ' . __('english.ADDRESS_MODIFICATION_NEEDED') . ' for Send to DCA';
                                                }
                                            }
                                            ?>
                                            <tr>
                                                <td class="vcenter text-center">
                                                    <div class="custom-checkbox margin-bottom-0 member-checkbox-div"
                                                        style="display: none;">
                                                        <input type="checkbox" {{ $disabled }}
                                                            name="batch_confirmation[]"
                                                            id="member-checkbox-{{ $target->id }}"
                                                            class="member-checkbox" value="{{ $target->id }}">
                                                        <label class="tooltips" title="{{ $title }}"
                                                            for="member-checkbox-{{ $target->id }}">

                                                        </label>
                                                    </div>
                                                    {{ ++$sl }}
                                                </td>
                                                @if (in_array($request->type, [4, 5, 6, 10, 11, 12]))
                                                    <td class="vcenter text-center">
                                                        <span class="tooltips" title="{{ $target->vdp_id }}">
                                                            {{ $target->vdp_id ? '...' . substr($target->vdp_id, -7) : '' }}
                                                        </span>
                                                    </td>
                                                @endif
                                                <td class="vcenter text-center">


                                                    <p class="member-name">
                                                        {{ !empty($target->memberNidInfo) ? $target->memberNidInfo->name : 'N/A' }}
                                                    </p>
                                                    <p class="status-icons">
                                                        @if (!$addressModifyNoNeed)
                                                            <span class="address-modify-block-{{ $target->id }}">
                                                                @if (Helper::isPermissionExists('member.member-details'))
                                                                    <a class="member-d tooltips"
                                                                        title="@lang('english.ADDRESS_MODIFICATION_NEEDED')"
                                                                        href="{!! URL::to('member/' . $target->id . '/member-details' . Helper::queryPageStr($qpArr)) !!}">
                                                                        <label class="svg-icon">
                                                                            {!! Helper::load_svg('img/svg/icon/details_modify.svg') !!}
                                                                        </label>
                                                                    </a> &nbsp;
                                                                @else
                                                                    <span class="tooltips" title="@lang('english.ADDRESS_MODIFICATION_NEEDED')">
                                                                        <label class="svg-icon">
                                                                            {!! Helper::load_svg('img/svg/icon/details_modify.svg') !!}
                                                                        </label>
                                                                    </span>
                                                                @endif
                                                            </span>
                                                        @endif


                                                        @if ($target->nid_verified == 1)
                                                            <span class="tooltips" title="@lang('english.NID_VERIFIED')">
                                                                <label class="svg-icon">
                                                                    {!! Helper::load_svg('img/svg/icon/nid_verified.svg') !!}
                                                                </label>
                                                            </span>
                                                        @else
                                                            <span id="nid-verification-process-{{ $target->id }}">
                                                                <span class="tooltips nid-verification-process"
                                                                    data-type="{{ $request->type }}"
                                                                    data-member-id="{{ $target->id }}"
                                                                    title="@lang('english.NOT_VERIFIED_FROM_NID_SERVER'). {{ $target->nidVerifyLog && ($target->nidVerifyLog->status = 'Failed') ? 'Issue: ' . $target->nidVerifyLog->message : '' }} [@lang('english.CLICK_HERE_TO_VERIFY')]">
                                                                    <label class="svg-icon">
                                                                        {!! Helper::load_svg('img/svg/icon/nid_not_verified.svg') !!}
                                                                    </label>
                                                                </span>
                                                            </span>
                                                        @endif
                                                        @if ($target->send_to_dca == 1)
                                                            <span class="tooltips"
                                                                title={{ in_array(Auth::user()->user_group_id, [4, 12]) ? 'Waiting-for-Confirmation' : 'Already-Sent-to-DCA' }}>
                                                                <label class="svg-icon">
                                                                    {!! Helper::load_svg('img/svg/icon/sent.svg') !!}
                                                                </label>
                                                            </span>
                                                        @endif

                                                        @php
                                                            $remarksStatusLable = '';
                                                            $class = '';
                                                            $icon = 'remarks';
                                                        @endphp

                                                        @if (isset($target->latestRemarks))
                                                            @php
                                                                $remarksStatus = $target->latestRemarks->status;
                                                                if ($remarksStatus == 1) {
                                                                    $remarksStatusLable = 'Pending';
                                                                    $class = 'btn-info';
                                                                    $icon = 'pending';
                                                                } elseif ($remarksStatus == 2) {
                                                                    $remarksStatusLable = 'Checked-but-pending';
                                                                    $class = 'btn-success sky-blue-bg';
                                                                    $icon = 'pending_but_checked';
                                                                } elseif ($remarksStatus == 3) {
                                                                    $remarksStatusLable = 'Checked';
                                                                    $class = 'btn-green';
                                                                    $icon = 'checked';
                                                                    $fontSize = 'font-size-10';
                                                                }
                                                            @endphp
                                                        @endif
                                                        @if (Helper::isPermissionExists('member.viewMemberRemarks'))
                                                            <a class="tooltips member-remarks mb-1" data-toggle="modal"
                                                                data-target="#memberRemarksModal"
                                                                data-id="{{ $target->id }}" href="#memberRemarksModal"
                                                                title={{ !empty($remarksStatusLable) ? $remarksStatusLable : 'Add-Remarks' }}
                                                                data-container="body" data-trigger="hover"
                                                                data-placement="top">
                                                                <span class="">
                                                                    {{-- <i class="{{ $icon }}"></i> --}}
                                                                    <label class="svg-icon">
                                                                        {!! Helper::load_svg('img/svg/icon/' . $icon . '.svg') !!}
                                                                    </label>
                                                                </span>
                                                            </a>
                                                        @endif

                                                        {{-- <div class="progress-container">
                                                            <span class="progress-bar" style="width:  {{ $profileProgress . "%;" }}" data-progress="{{ $profileProgress }}"></span>
                                                        </div> --}}

                                                </td>
                                                <td class="text-center" width='10%'>
                                                    @if (isset($target->photo))
                                                        <img width="45" height="45"
                                                            src="{{ asset('public/storage/' . $target->photo) }}"
                                                            alt="{{ $target->mobile_no }}">
                                                    @else
                                                        <img width="45" height="45"
                                                            src="{{ URL::to('/') }}/public/img/unknown.png"
                                                            alt="{{ $target->mobile_no }}">
                                                    @endif
                                                </td>
                                                <td class="vcenter text-center">
                                                    {{ $target->mobile_no }}</td>
                                                <td class="vcenter text-center">
                                                    {{ !empty($target->memberNidInfo) ? $target->memberNidInfo->nid_no : 'N/A' }}
                                                </td>
                                                <td class="vcenter text-center">
                                                    {{ !empty($target->memberNidInfo->date_of_birth) ? Helper::formatDateFull($target->memberNidInfo->date_of_birth) : '' }}
                                                </td>

                                                <td class="vcenter text-center">
                                                    {{ !empty($target->memberPermanentAddressInfo->district) ? $target->memberPermanentAddressInfo->district->name . ' (' . $target->memberPermanentAddressInfo->district->geo_code . ')' : 'N/A' }}
                                                </td>
                                                <td class="vcenter text-center">
                                                    {{ !empty($target->memberPermanentAddressInfo->upazila) ? $target->memberPermanentAddressInfo->upazila->name . ' (' . $target->memberPermanentAddressInfo->upazila->geo_code . ')' : 'N/A' }}
                                                </td>
                                                <td class="text-center vcenter">
                                                    @if ($target->training_status == '1')
                                                        <span
                                                            class="label label-sm label-trained">@lang('english.TRAINED')</span>
                                                    @else
                                                        <span
                                                            class="label label-sm label-untrained">@lang('english.UNTRAINED')</span>
                                                    @endif
                                                </td>
                                                @if (Helper::isPermissionExists('member.pendingToScrutiny') ||
                                                        Helper::isPermissionExists('member.getInternalMessage') ||
                                                        Helper::isPermissionExists('member.member-details') ||
                                                        Helper::isPermissionExists('member.completeInternalVerification') ||
                                                        Helper::isPermissionExists('member.memberToExternal') ||
                                                        Helper::isPermissionExists('member.completeExternalVerification') ||
                                                        Helper::isPermissionExists('member.edit-member') ||
                                                        Helper::isPermissionExists('member.internal-verification') ||
                                                        Helper::isPermissionExists('member.external-verification') ||
                                                        Helper::isPermissionExists('member.delete-permanently') ||
                                                        Helper::isPermissionExists('member.eliminateMember') ||
                                                        Helper::isPermissionExists('member.blacklistApplicant') ||
                                                        Helper::isPermissionExists('member.blacklistMember') ||
                                                        Helper::isPermissionExists('member.makeAlumniMember') ||
                                                        Helper::isPermissionExists('member.vdp-to-ansar') ||
                                                        Helper::isPermissionExists('member.removeFromBlacklist'))
                                                    <td class="text-center vcenter">
                                                        <div>
                                                            {{-- <form action="{{ route('member.destroy', $target->id) }}" method="POST" id="delete">
                                                                    @csrf
                                                                    @method('DELETE') --}}
                                                            <input type="hidden" name="filter"
                                                                value="{{ Helper::queryPageStr($qpArr) }}">
                                                            @if (Helper::isPermissionExists('member.member-details'))
                                                                <a class="btn btn-xs btn-primary tooltips vcenter "
                                                                    title="View member details"
                                                                    href="{!! URL::to('member/' . $target->id . '/member-details' . Helper::queryPageStr($qpArr)) !!}">
                                                                    <i class="fa fa-info-circle"></i>
                                                                </a>
                                                            @endif

                                                            <?php
                                                            $displayNone = $msgAlert = '';
                                                            switch ($target->member_status_id) {
                                                                case 1:
                                                                    $icon = "<i class='fa fa-arrow-right'></i>";
                                                                    $msg = 'Click here to proceed to the scrutiny stage.';
                                                                    $msgAlert = 'Are you sure you want to proceed for Information Scrutiny?';
                                                                    break;
                                                                case 2:
                                                                    $icon = "<i class='fa fa-arrow-right'></i>";
                                                                    $msg = 'Click here to proceed this member to the Internal Verification';
                                                                    $msgAlert = 'Are you sure you want to proceed for Internal Verification?';
                                                                    break;
                                                                case 3:
                                                                    $icon = "<i class='fas fa-check-circle'></i>";
                                                                    $msg = 'Click here to confirm as a VDP member';
                                                                    break;
                                                                case 4:
                                                                    $icon = "<i class='fa fa-arrow-right'></i>";
                                                                    $msg = 'Click here to proceed this member to the External Verification.';
                                                                    $msgAlert = 'Are you sure you want to proceed for External Verification?';
                                                                    $displayNone = 'style=display:none';
                                                                    break;
                                                                case 5:
                                                                    $icon = "<i class='fas fa-check-circle'></i>";
                                                                    $msg = 'Click here to complete External Verification.';
                                                                    $msgAlert = 'Are you sure, you want to Complete External Verification?';
                                                                    $displayNone = 'style=display:none';
                                                                    break;
                                                                default:
                                                                    $icon = '';
                                                                    $msg = '';
                                                            }
                                                            ?>

                                                            @if (Helper::isPermissionExists('member.pendingToScrutiny'))
                                                                @if ($target->member_status_id == 1)
                                                                    <a class='btn btn-info btn-xs tooltips under-scrutiny change-status'
                                                                        data-id="{{ $target->id }}"
                                                                        data-status-id="{{ $target->member_status_id }}"
                                                                        data-alert-title="{{ $msgAlert }}"
                                                                        title="{{ $msg }}">
                                                                        {!! $icon !!}
                                                                    </a>
                                                                @endif
                                                            @endif
                                                            @if (Helper::isPermissionExists('member.memberToExternal'))
                                                                @if ($target->member_status_id == 4)
                                                                    <a class='btn btn-info btn-xs tooltips under-scrutiny change-status'
                                                                        data-id="{{ $target->id }}"
                                                                        data-status-id="{{ $target->member_status_id }}"
                                                                        data-alert-title="{{ $msgAlert }}"
                                                                        title="{{ $msg }}">
                                                                        {!! $icon !!}
                                                                    </a>
                                                                @endif
                                                            @endif
                                                            @if (Helper::isPermissionExists('member.sendToDca'))
                                                                @if ($target->member_status_id == 3 && $target->send_to_dca != 1)
                                                                    <button
                                                                        class="btn btn-xs tooltips send-to-dca {{ $disabled ? 'red' : 'btn-info' }}"
                                                                        data-id="{{ $target->id }}"
                                                                        data-alert-title='Are you sure you want to send this member to DCA?'
                                                                        data-status-id="{{ $target->member_status_id }}"
                                                                        title="{{ $title ? $title : 'Click here to send member To DCA' }}"
                                                                        {{ $disabled }}>
                                                                        <i class="fa fa-arrow-right"></i>
                                                                    </button>
                                                                @endif
                                                            @endif
                                                            @if (Helper::isPermissionExists('member.completeExternalVerification'))
                                                                @if ($request->type == 5)
                                                                    <a class='btn btn-info btn-xs tooltips under-scrutiny change-status'
                                                                        data-id="{{ $target->id }}"
                                                                        data-status-id="{{ $target->member_status_id }}"
                                                                        data-alert-title="{{ $msgAlert }}"
                                                                        title="{{ $msg }}">
                                                                        {!! $icon !!}
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.edit-member'))
                                                                @if (in_array($target->member_status_id, [2, 3, 4, 5, 6]))
                                                                    <a class="btn btn-xs btn-soft-green tooltips vcenter edit-member {{ !$addressModifyNoNeed ? 'show-alert-danger' : '' }}"
                                                                        title="Click here to edit member information"
                                                                        href="{!! URL::to('member/' . $target->id . '/edit-member' . Helper::queryPageStr($qpArr)) !!}">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.internal-verification'))
                                                                @if (in_array($target->member_status_id, [3, 4, 5, 6]))
                                                                    <a class="btn btn-xs btn-warning tooltips vcenter"
                                                                        title="Click here to Update Internal Verification Info"
                                                                        href="{!! URL::to('member/' . $target->id . '/internal-verification' . Helper::queryPageStr($qpArr)) !!}">
                                                                        <i class="fa fa-plus"></i>
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.getInternalMessage'))
                                                                @if ($target->member_status_id == 2)
                                                                    <a class="tooltips btn btn-xs  btn-info get-internal-message mb-1"
                                                                        id="internalMessage" data-toggle="modal"
                                                                        data-id="{{ $target->id }}"
                                                                        data-status-id="{{ $target->member_status_id }}"
                                                                        href="#memberInternalModal"
                                                                        title="{{ $msg }}">
                                                                        {!! $icon !!}
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.completeInternalVerification') && $target->send_to_dca == 1)
                                                                @if ($target->member_status_id == 3)
                                                                    <a class="tooltips btn btn-xs  btn-info get-internal-message mb-1"
                                                                        id="internalMessage" data-toggle="modal"
                                                                        data-id="{{ $target->id }}"
                                                                        data-status-id="{{ $target->member_status_id }}"
                                                                        href="#memberInternalModal"
                                                                        title="{{ $msg }}">
                                                                        {!! $icon !!}
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.external-verification'))
                                                                @if ($request->type == 5)
                                                                    @if ($target->member_status_id == 5)
                                                                        <a class="btn btn-xs btn-green  tooltips vcenter "
                                                                            title="Click here to Update External Verification Info"
                                                                            href="{!! URL::to('member/' . $target->id . '/external-verification' . Helper::queryPageStr($qpArr)) !!}">
                                                                            <i class="fa fa-cog"></i>
                                                                        </a>
                                                                    @endif
                                                                @endif
                                                            @endif

                                                            @if ($request->type == 4 || $request->type == 5)
                                                                @if (Helper::isPermissionExists('member.eliminateMember'))
                                                                    <a class="tooltips btn btn-xs  btn-red member-eliminate mb-1"
                                                                        data-toggle="modal" data-id="{{ $target->id }}"
                                                                        data-type="1"
                                                                        href="#memberEliminateBlacklistModal"
                                                                        title="Click here to Eliminate Member">
                                                                        <i class="fa fa-times"></i>
                                                                    </a>
                                                                @endif
                                                                @if (Helper::isPermissionExists('member.blacklistMember'))
                                                                    <a class="tooltips btn btn-xs  btn-danger member-blacklist mb-1"
                                                                        data-toggle="modal" data-id="{{ $target->id }}"
                                                                        data-type="2"
                                                                        href="#memberEliminateBlacklistModal"
                                                                        title="Click here to blacklist this member">
                                                                        <i class="fa fa-ban"></i>
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.blacklistApplicant'))
                                                                @if (in_array($target->member_status_id, [1, 2, 3]))
                                                                    <a class="tooltips btn btn-xs  btn-danger member-blacklist mb-1"
                                                                        data-toggle="modal" data-id="{{ $target->id }}"
                                                                        data-type="3"
                                                                        href="#memberEliminateBlacklistModal"
                                                                        title="Click here to blacklist this applicant">
                                                                        <i class="fa fa-ban"></i>
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.makeAlumniMember'))
                                                                @if ($request->type == 4 || $request->type == 5)
                                                                    <a class='btn btn-dark-green btn-xs tooltips make-alumni-member'
                                                                        href="#" data-id="{{ $target->id }}"
                                                                        title="Click here to mark this member as an alumnus">
                                                                        <i class='fas fa-user-graduate'></i>
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.removeFromBlacklist'))
                                                                @if (in_array($target->member_status_id, [9, 11, 12]))
                                                                    <a class='btn btn-green btn-xs tooltips remove-from-blacklist'
                                                                        href="#" data-id="{{ $target->id }}"
                                                                        title="Click here to revert this Member">
                                                                        <i class='fas fa-reply'></i>
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.delete-permanently'))
                                                                <a class="tooltips member-delete-otp-modal mb-1"
                                                                    data-toggle="modal"
                                                                    data-target="#memberDeleteOtpModal"
                                                                    data-id="{{ $target->id }}"
                                                                    data-type-id="{{ $request->type }}"
                                                                    href="#memberDeleteOtpModal"
                                                                    title="Click here to delete this member permanently(OTP required)"
                                                                    data-container="body" data-trigger="hover"
                                                                    data-placement="top">
                                                                    <span class="btn btn-danger btn-xs">
                                                                        <i class="fa fa-trash"></i>
                                                                    </span>
                                                                </a>
                                                            @endif

                                                            @if (Helper::isPermissionExists('member.vdp-to-ansar'))
                                                                @if (in_array($target->member_status_id, [4, 5, 6]))
                                                                    <a class="tooltips btn btn-xs  btn-info vdp-to-ansar mb-1"
                                                                        id="vdpToAnsar" data-toggle="modal"
                                                                        data-id="{{ $target->id }}"
                                                                        data-status-id="{{ $target->member_status_id }}"
                                                                        href="#vdpToAnsarModal"
                                                                        title="Click here to Assign VDP to Ansar">
                                                                        <i class="fas fa-share-square"></i>
                                                                    </a>
                                                                @endif
                                                            @endif

                                                            {{-- </form> --}}
                                                        </div>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="10" class="vcenter">@lang('english.NO_MEMBER_FOUND')</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>

                        </div>
                        @if (Helper::isPermissionExists('member.pendingToScrutiny') && request('type') == 1)
                            <div class="form-actions text-center">
                                <button type="submit" class="btn btn-circle green batch-confirmation-submit"
                                    style="display: none;" data-status-id="{{ request('type') }}">
                                    @lang('english.PROCEED_TO_THE_UNDER_SCRUTINY')
                                    <i class='fa fa-arrow-right'></i>
                                </button>
                            </div>
                        @endif
                        @if (Helper::isPermissionExists('member.getInternalMessage') && request('type') == 2)
                            <div class="form-actions text-center">
                                <button type="submit" class="btn btn-circle green batch-confirmation-submit"
                                    style="display: none;" data-status-id="{{ request('type') }}">
                                    @lang('english.PROCEED_TO_INTERNAL_VERIFICATION_FOR_SELECTED_MEMBERS')
                                    <i class='fa fa-arrow-right'></i>
                                </button>
                            </div>
                        @endif

                        @if (Helper::isPermissionExists('member.sendToDca') && request('type') == 3)
                            <div class="form-actions text-center">
                                <button type="submit" class="btn btn-circle green send-to-dca-batch-confirmation-submit"
                                    style="display: none;" data-status-id="{{ request('type') }}"
                                    data-w-confirmation="yes"
                                    data-alert-title='Are you sure you want to send this member to DCA?'>
                                    @lang('english.PROCEED_TO_THE_SELECTED_MEMBERS_TO_DCA')
                                    <i class='fa fa-arrow-right'></i>
                                </button>
                            </div>
                        @endif
                        @if (Helper::isPermissionExists('member.completeInternalVerification') &&
                                request('type') == 3 &&
                                request('w_confirmation') == 'yes')
                            <div class="form-actions text-center">
                                <button type="submit" class="btn btn-circle green batch-confirmation-submit"
                                    style="display: none;" data-status-id="{{ request('type') }}">
                                    @lang('english.CLICK_HERE_TO_CONFIRM_SELECTED_MEMBERS')
                                    <i class='fa fa-arrow-right'></i>
                                </button>
                            </div>
                        @endif
                        @include('layouts.paginator')
                    </div>
                </div>
            </div>

            <div id="memberInternalModal" class="modal fade" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="col-md-12" id="memberInternalModalShow">

                    </div>
                </div>
            </div>

            <div id="vdpToAnsarModal" class="modal fade" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="col-md-12" id="vdpToAnsarModalShow">

                    </div>
                </div>
            </div>

            <div id="memberEliminateBlacklistModal" class="modal fade" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="col-md-12" id="memberEliminateBlacklistModalShow">

                    </div>
                </div>
            </div>

            {{-- Member Delete OTP Modal --}}
            <div id="memberDeleteOtpModal" class="modal fade" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="col-md-12" id="memberDeleteOtpModalShow">

                    </div>
                </div>
            </div>

            <div id="memberRemarksModal" class="modal fade" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="col-md-12" id="memberRemarksModalShow">

                    </div>
                </div>
            </div>

            <script type="text/javascript">
                $(document).on('click', '.member-remarks', function(e) {
                    e.preventDefault();
                    var memberId = $(this).data('id');

                    $.ajax({
                        url: "{{ URL::to('member/view-member-remarks') }}",
                        type: "POST",
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            member_id: memberId,
                        },

                        success: function(response) {
                            $('#memberRemarksModalShow').html(response.html);
                            $(".js-source-states").select2(); // load here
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

                $(document).ready(function() {
                    var progressBar = $(".progress-bar");
                    var progressValue = progressBar.attr("data-progress"); // Get the percentage

                    $(".progress-container").attr("data-content", "Profile Complete: " + progressValue +
                        "%");

                    $('#batch-confirmation-switch').change(function() {
                        if ($(this).prop('checked')) {

                            $('.batch-confirmation-submit').show();

                            if (@json($request->type) == 3) {
                                $('.send-to-dca-batch-confirmation-submit').show();
                                $('.batch-confirmation-submit').hide();
                            }
                            if (@json($request->w_confirmation) == 'yes' &&
                                @json($request->type) == 3) {
                                $('.send-to-dca-batch-confirmation-submit').hide();
                                $('.batch-confirmation-submit').show();
                            }


                            $('.member-checkbox-div').show();
                            $('.select-all-member-div').show();
                            $('.select-all-member-div-t').show();
                            $('.get-internal-message').addClass('disabled');
                            $('.change-status').addClass('disabled');
                            $('.send-to-dca').addClass('disabled');

                            if (@json($request->type) == 1 || @json($request->type) == 2) {
                                $('#nidVerificationProcess').attr('data-selected-batch-verify', 'yes');
                                $('.nid-verification-process-text-for-selected').show();
                                $('.nid-verification-process-text-for-all').hide();
                            }
                        } else {
                            $('.send-to-dca-batch-confirmation-submit').hide();
                            $('.batch-confirmation-submit').hide();

                            $('.member-checkbox-div').hide();
                            $('.select-all-member-div').hide();
                            $('.select-all-member-div-t').hide();
                            $('.get-internal-message').removeClass('disabled');
                            $('.change-status').removeClass('disabled');
                            $('.send-to-dca').removeClass('disabled');

                            if (@json($request->type) == 1 || @json($request->type) == 2) {
                                $('#nidVerificationProcess').removeAttr('data-selected-batch-verify');
                                $('.nid-verification-process-text-for-selected').hide();
                                $('.nid-verification-process-text-for-all').show();
                            }
                        }
                    });
                    // Select all member checkbox
                    $('#select-all-member').on('change', function() {
                        var isChecked = $(this).is(':checked');
                        $('input[name="batch_confirmation[]"]:not(:disabled)').prop('checked',
                            isChecked);
                    });

                });

                $('.batch-confirmation-submit').on('click', function() {
                    var statusId = $(this).data('status-id');

                    var selectedMembers = [];
                    $('input[name="batch_confirmation[]"]:checked').each(function() {
                        selectedMembers.push($(this).val());
                    });

                    if ($('#grant-all').is(':checked')) {
                        selectedMembers = [];
                        $('input[name="batch_confirmation[]"]:not(:disabled)').each(function() {
                            selectedMembers.push($(this).val());
                        });
                    }
                    let all_member_confirmation = $('input[name="all_member_confirmation"]:checked')
                        .val();

                    // Get the 'type' parameter from the current URL
                    let urlParams = new URLSearchParams(window.location.search);
                    let type = urlParams.get('type');
                    if (type == 2 || type == 3) {
                        $('#internalMessage').trigger('click', {
                            member_id: selectedMembers,
                            member_status_id: type,
                            batch_confirmation: 'yes',
                            all_member_confirmation: all_member_confirmation,
                        });
                        return false;
                    }
                    title = null;
                    if (statusId == 1) {
                        url = "{{ URL::to('member/pending-to-under-scrutiny') }}";
                        title = 'Are you sure you want to proceed for information scrutiny?';
                    } else if (statusId == 2) {
                        url = "{{ URL::to('member/get-internal-message') }}";
                    } else if (statusId == 3) {
                        url = "{{ URL::to('member/complete-internal-verification') }}";
                    }

                    swal({
                        title: title,
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#DD6B55',
                        confirmButtonText: 'Yes, proceed',
                        cancelButtonText: 'No, cancel',
                        closeOnConfirm: true,
                        closeOnCancel: true
                    }, function(isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                url: url,
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                method: "POST",
                                cache: false,
                                data: {
                                    members: selectedMembers,
                                    member_status_id: type,
                                    batch_confirmation: "yes",
                                    all_member_confirmation: all_member_confirmation,
                                },
                                beforeSend: function() {
                                    App.blockUI({
                                        boxed: true
                                    });
                                },
                                success: function(res) {
                                    toastr.success(res.message, res.heading,
                                        options);
                                    location.reload();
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
                                        toastr.error(errorsHtml, jqXhr.responseJSON
                                            .heading,
                                            options);
                                    } else if (jqXhr.status == 401) {
                                        toastr.error(jqXhr.responseJSON.message, '',
                                            options);
                                    } else {
                                        toastr.error('Error',
                                            'Something went wrong',
                                            options);
                                    }
                                    App.unblockUI();
                                }
                            });
                        }
                    });
                });


                // $(".others-btn-show-hide").on("click", function(e) {
                //     e.preventDefault(); // Prevent default action

                //     // Toggle visibility of target buttons
                //     $(".change-status, .member-eliminate, .member-blacklist, .make-alumni-member")
                //         .toggle();

                //     // Change icon
                //     const icon = $(this).find("i"); // Target the <i> element
                //     if (icon.hasClass("fa-eye")) {
                //         icon.removeClass("fa-eye").addClass("fa-eye-slash"); // Change icon
                //     } else {
                //         icon.removeClass("fa-eye-slash").addClass("fa-eye"); // Change icon back
                //     }
                // });

                $(document).on('click', '.send-to-dca, .send-to-dca-batch-confirmation-submit', function(e) {
                    e.preventDefault();
                    var memberId = $(this).data('id');
                    var msgAlert = $(this).data('alert-title');
                    var batchConfirmation = $(this).data('w-confirmation');


                    var selectedMembers = [];
                    $('input[name="batch_confirmation[]"]:checked').each(function() {
                        selectedMembers.push($(this).val());
                    });

                    if ($('#grant-all').is(':checked')) {
                        selectedMembers = [];
                        $('input[name="batch_confirmation[]"]:not(:disabled)').each(function() {
                            selectedMembers.push($(this).val());
                        });
                    }

                    swal({
                        title: msgAlert,
                        type: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#DD6B55',
                        confirmButtonText: 'Yes, proceed',
                        cancelButtonText: 'No, cancel',
                        closeOnConfirm: true,
                        closeOnCancel: true
                    }, function(isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                url: "{{ URL::to('member/send-to-dca') }}",
                                type: "POST",
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                data: {
                                    member_id: memberId,
                                    member_ids: selectedMembers,
                                    batch_confirmation: batchConfirmation,
                                },
                                success: function(response) {
                                    if (response.success) {
                                        toastr.success(response.message);
                                        location
                                            .reload(); // Reload page after success
                                    } else {
                                        toastr.error(response.message);
                                    }
                                },
                                error: function(jqXhr, ajaxOptions, thrownError) {
                                    if (jqXhr.status == 400) {
                                        var errorsHtml = '';
                                        var errors = jqXhr.responseJSON.message;
                                        $.each(errors, function(key, value) {
                                            errorsHtml += '<li>' + value +
                                                '</li>';
                                        });
                                        toastr.error(errorsHtml, jqXhr.responseJSON
                                            .heading,
                                            options);
                                    } else if (jqXhr.status == 401) {
                                        toastr.error(jqXhr.responseJSON.message, '',
                                            options);
                                    } else {
                                        toastr.error('Error',
                                            'Something went wrong', options);
                                    }
                                }
                            });
                        }
                    });

                });

                $(document).on('click', '.member-eliminate, .member-blacklist', function(e) {
                    e.preventDefault();
                    var memberId = $(this).data('id');
                    var type = $(this).data('type');
                    if (type == 1) {
                        url = "{{ URL::to('member/eliminate-member') }}"
                    } else if (type == 2) {
                        url = "{{ URL::to('member/blacklist-member') }}"
                    } else {
                        url = "{{ URL::to('member/blacklist-applicant') }}"
                    }
                    $.ajax({
                        url: url,
                        type: "POST",
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            member_id: memberId,
                            type: type,
                        },

                        success: function(response) {
                            $('#memberEliminateBlacklistModalShow').html(
                                ''); // blank before load.
                            $('#memberEliminateBlacklistModalShow').html(response
                                .html); // load here
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                    options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                        }
                    });
                });

                $(document).on('click', '.eliminate-blacklist-info-save', function(e) {

                    // Gather form data
                    var formData = new FormData($('#eliminationBlacklistInfoForm')[0]);

                    $.ajax({
                        url: "{{ URL::to('member/eliminate-blacklist-info-save') }}",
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
                            $('.loading-wave').removeClass('display-none');
                            $('.eliminate-blacklist-info-save').prop("disabled", true);
                        },
                        success: function(res) {
                            toastr.success(res.data, res.message, options);
                            location.reload();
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
                            $('.eliminate-blacklist-info-save').prop("disabled", false);
                            $('.loading-wave').addClass('display-none');
                        }
                    });

                });

                $(document).on('click', '.remove-from-blacklist', function(e) {
                    e.preventDefault();
                    var memberId = $(this).data('id');

                    swal({
                            title: 'Are you sure, you want to revert this Member?',
                            text: '',
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: "#DD6B55",
                            confirmButtonText: "Yes, Revert",
                            cancelButtonText: 'No, cancel',
                            closeOnConfirm: true,
                            closeOnCancel: true

                        },
                        function(isConfirm) {
                            if (isConfirm) {
                                $.ajax({
                                    url: "{{ URL::to('member/remove-from-blacklist') }}",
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
                                        location.reload();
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


                $(document).on('click', '.make-alumni-member', function(e) {
                    e.preventDefault();
                    var memberId = $(this).data('id');

                    swal({
                            title: 'Are you sure, you want to make this Member Alumni?',
                            text: '',
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: "#DD6B55",
                            confirmButtonText: "Yes, proceed",
                            cancelButtonText: 'No, cancel',
                            closeOnConfirm: true,
                            closeOnCancel: true

                        },
                        function(isConfirm) {
                            if (isConfirm) {
                                $.ajax({
                                    url: "{{ URL::to('member/make-alumni-member') }}",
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
                                        location.reload();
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

                $(document).on('click', '#internalMessage', function(e, data = {}) {
                    e.preventDefault();
                    let memberId = data.member_id || $(this).data('id');
                    let batchConfirmation = data.batch_confirmation || null;
                    let type = data.member_status_id || null;

                    let all_member_confirmation = $('input[name="all_member_confirmation"]:checked')
                        .val();

                    var statusId = $(this).data('status-id');

                    if (statusId == 2) {
                        url = "{{ URL::to('member/get-internal-message') }}";
                    } else if (statusId == 3) {
                        url = "{{ URL::to('member/complete-internal-verification') }}";
                    }

                    $.ajax({
                        url: url,
                        type: "POST",
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            member_id: memberId,
                            batch_confirmation: batchConfirmation,
                            member_status_id: type,
                            all_member_confirmation: all_member_confirmation,
                        },

                        success: function(response) {
                            $('#memberInternalModalShow').html(''); // blank before load.
                            $('#memberInternalModalShow').html(response.html); // load here
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                    options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                                $('#memberInternalModal').modal('hide');

                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                        }
                    });
                });

                $(document).on('click', '.send-internal-message', function(e) {
                    e.preventDefault();
                    var internalMemberId = $('#internalMemberId').val();
                    var internalStatusId = $('#internalStatusId').val();
                    var batchConfirmation = $('#batchConfirmation').val();
                    var message = $('#message').val();
                    var sendInternalMessage = $('#sendInternalMessage').is(':checked') ? 1 : 2;

                    // Perform AJAX request directly
                    $.ajax({
                        url: "{{ URL::to('member/send-internal-message') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                        },
                        data: {
                            member_id: internalMemberId,
                            send_internal_message: sendInternalMessage,
                            message: message,
                            member_status_id: internalStatusId,
                            batch_confirmation: batchConfirmation,
                        },
                        beforeSend: function() {
                            $('.loading-wave').removeClass('display-none');
                            $('.send-internal-message').prop("disabled", true);
                        },
                        success: function(res) {
                            toastr.success(res.message, res.heading, options);
                            // var status = res.member_status_id;
                            // setTimeout(function() {
                            //     window.location.href =
                            //         "{{ URL::to('member') }}?type=" + status;
                            // }, 1000);
                            location.reload();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status === 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value[0] + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                    options);
                            } else if (jqXhr.status === 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                            $('.send-internal-message').prop("disabled", false);
                            $('.loading-wave').addClass('display-none');
                        },
                    });
                });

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
                            confirmButtonText: "Yes, proceed",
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
                                        toastr.success(res.data, res.message, options);

                                        // setTimeout(function() {
                                        //     window.location.href =
                                        //         "{{ URL::to('member') }}?type=" +
                                        //         res.member_status_id;
                                        // }, 1000);
                                        location.reload();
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


                $(document).on('click', '.nid-verification-process', function(e) {
                    e.preventDefault();

                    var memberType = $(this).data('type');
                    var memberId = $(this).data('member-id');

                    var batchConfirmation = $(this).data('selected-batch-verify');
                    var selectedMembers = [];
                    $('input[name="batch_confirmation[]"]:checked').each(function() {
                        selectedMembers.push($(this).val());
                    });

                    if ($('#grant-all').is(':checked')) {
                        selectedMembers = [];
                        $('input[name="batch_confirmation[]"]:not(:disabled)').each(function() {
                            selectedMembers.push($(this).val());
                        });
                    }

                    swal({
                            title: 'Are you sure you want to start the process?',
                            text: 'This may take a while. The process is running in the background.',
                            type: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: "#DD6B55",
                            confirmButtonText: "Yes, proceed",
                            cancelButtonText: 'No, cancel',
                            closeOnConfirm: true,
                            closeOnCancel: true

                        },
                        function(isConfirm) {
                            if (isConfirm) {
                                $.ajax({
                                    url: "{{ URL::to('member/nid-verification-process-start') }}",
                                    type: "POST",
                                    dataType: "json",
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                            'content'),
                                    },
                                    data: {
                                        member_id: memberId,
                                        member_status_id: memberType,
                                        member_ids: selectedMembers,
                                        batch_confirmation: batchConfirmation,
                                    },
                                    beforeSend: function() {
                                        App.blockUI({
                                            boxed: true
                                        });
                                    },
                                    success: function(res) {
                                        toastr.success(res.message, res.heading,
                                            options);
                                        location.reload();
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


                $(document).on('click', '.member-delete-otp-modal', function(e) {
                    e.preventDefault();
                    var memberId = $(this).data('id');
                    var typeId = $(this).data('type-id');

                    $.ajax({
                        url: "{{ URL::to('member/delete-otp-modal') }}",
                        type: "POST",
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            member_id: memberId,
                            type_id: typeId,
                        },

                        success: function(response) {
                            $('#memberDeleteOtpModalShow').html(''); // blank before load.
                            $('#memberDeleteOtpModalShow').html(response.html); // load here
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

                $(document).on("change", "#rangeId", function() {
                    var rangeId = $("#rangeId").val();
                    $('#districtId').html('<option value="">@lang('english.SELECT_DISTRICT_OPT')</option>');
                    $('#upazilaId').html('<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');

                    $.ajax({
                        url: "{{ URL::to('member/get-district') }}",
                        type: "POST",
                        dataType: "json",
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                'content')
                        },
                        data: {
                            range_id: rangeId,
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

                    var url = "{{ URL::to('member/get-upazila') }}";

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
                            $('#upazilaId').html(res.html);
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


                $(document).on('click', '#vdpToAnsar', function(e, data = {}) {
                    e.preventDefault();
                    let memberId = data.member_id || $(this).data('id');
                    let batchConfirmation = data.batch_confirmation || null;
                    let type = data.member_status_id || null;

                    let all_member_confirmation = $('input[name="all_member_confirmation"]:checked')
                        .val();

                    var statusId = $(this).data('status-id');

                    url = "{{ URL::to('member/vdp-to-ansar-modal') }}";

                    $.ajax({
                        url: url,
                        type: "POST",
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: {
                            member_id: memberId,
                            // batch_confirmation: batchConfirmation,
                            member_status_id: type,
                            // all_member_confirmation: all_member_confirmation,
                        },

                        success: function(response) {
                            $('.js-source-states').select2();

                            $('#vdpToAnsarModalShow').html(''); // blank before load.
                            $('#vdpToAnsarModalShow').html(response.html); // load here
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            if (jqXhr.status == 400) {
                                var errorsHtml = '';
                                var errors = jqXhr.responseJSON.message;
                                $.each(errors, function(key, value) {
                                    errorsHtml += '<li>' + value + '</li>';
                                });
                                toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                    options);
                            } else if (jqXhr.status == 401) {
                                toastr.error(jqXhr.responseJSON.message, '', options);
                                $('#vdpToAnsarModal').modal('hide');

                            } else {
                                toastr.error('Error', 'Something went wrong', options);
                            }
                        }
                    });
                });
            </script>


            @if (Helper::isPermissionExists('processing-nid-verification.count'))
                <script>
                    function fetchProcessingNidCount() {
                        $.ajax({
                            url: "{{ route('processing-nid-verification.count') }}",
                            method: "GET",
                            success: function(response) {
                                $('.tooltips').tooltip();
                                if (response.count > 0) {
                                    let html = `
                        <div class="count-box d-flex align-items-center">
                            <i class="fa fa-spinner fa-spin processing-icon me-2"></i>
                            <div class="count-text">
                                Verifying NID: <span class="count-number label-verification-count-number">${response.count}</span>
                            </div>
                        </div>
                    `;
                                    $('#nidCountDiv').html(html);
                                } else {
                                    $('#nidCountDiv').html('');
                                }


                                // Replace content in verification process elements
                                const nidVerifiedMembersArr = response.nidVerifiedMembersArr;


                                // Update both elements if they exist
                                if (nidVerifiedMembersArr && nidVerifiedMembersArr.length > 0) {
                                    nidVerifiedMembersArr.forEach(member => {
                                        const memberId = member.member_id;
                                        const message = member.message ?? '';
                                        const element = document.getElementById(
                                            'nid-verification-process-' +
                                            memberId);
                                        // console.log('nid-verification-process-' + memberId);
                                        // console.log(member);

                                        if (element) {
                                            if (member.status === 'Success') {
                                                const verifiedIconHtml = `
                                                <span class="tooltips" title="@lang('english.NID_VERIFIED')" data-member-id="${memberId}" data-changed="yes">
                                                    <label class="svg-icon">
                                                        {!! Helper::load_svg('img/svg/icon/nid_verified.svg') !!}
                                                    </label>
                                                </span>
                                            `;
                                                const el = document.querySelector(
                                                    '[data-member-id="' + memberId +
                                                    '"]');
                                                const targetChanged = el.getAttribute(
                                                    'data-changed');

                                                if (targetChanged !== 'yes') {
                                                    element.innerHTML = verifiedIconHtml;
                                                    // console.log('Changed to success: nid-verification-process- ' + memberId);
                                                }
                                                $('.address-modify-block-' + memberId).hide();

                                            } else {
                                                const requestType =
                                                    @json($request->type);
                                                const el = document.querySelector(
                                                    '[data-member-id="' + memberId +
                                                    '"]');
                                                const targetChanged = el.getAttribute(
                                                    'data-changed');

                                                if (targetChanged !== 'yes') {
                                                    const errorIconHtml = `
                                                    <span class="tooltips nid-verification-process"
                                                        data-type="${requestType}"
                                                        data-member-id="${memberId}"
                                                        data-changed="yes"
                                                        title="Not verified from NID server. Issue: ${message}">
                                                        <label class="svg-icon">
                                                            {!! Helper::load_svg('img/svg/icon/nid_not_verified.svg') !!}
                                                        </label>
                                                    </span>
                                                `;

                                                    element.innerHTML = errorIconHtml;
                                                    // console.log('Changed to failed: nid-verification-process- ' + memberId);
                                                }
                                            }
                                        }
                                    });
                                }


                            },
                            error: function(xhr) {
                                // console.error("Failed to fetch count:", xhr.responseText);
                            }
                        });
                    }

                    // Initial fetch
                    fetchProcessingNidCount();
                    // Update every 1 seconds
                    setInterval(fetchProcessingNidCount, 1000);
                </script>
            @endif
        @stop
