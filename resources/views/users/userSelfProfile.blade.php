@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.MY_PROFILE')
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
                                        @if (!empty($data->photo))
                                            <img class="modal-user-details-img" src="{{ asset($data->photo) }}"
                                                alt="{{ $data->full_name }}">
                                        @else
                                            <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                                alt="{{ $data->full_name }}">
                                        @endif
                                    </li>
                                </ul>
                                <!-- SIDEBAR USER TITLE -->
                                <div class="profile-usertitle">
                                    <div class="text-center profile-usertitle-name">
                                        {{ !empty($data->full_name) ? $data->full_name : 'N/A' }}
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
                                                <div class="col-md-12 table-responsive">
                                                    <table class="table table-bordered">
                                                        <tr>
                                                            <td class="text-bold">@lang('english.FULL_NAME')</td>
                                                            <td>
                                                                {{ !empty($data->full_name) ? $data->full_name : 'N/A' }}
                                                            </td>
                                                            <td class="text-bold">@lang('english.RANK')</td>
                                                            <td>
                                                                {{ !empty($data->rank->name) ? $data->rank->name : 'N/A' }}
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="text-bold">@lang('english.APPOINTMENT')</td>
                                                            <td>
                                                                {{ !empty($data->appointment->name) ? $data->appointment->name : 'N/A' }}
                                                            </td>
                                                            <td class="text-bold">@lang('english.USER_GROUP_TYPE')</td>
                                                            <td>
                                                                {{ !empty($data->userGroupType->name) ? $data->userGroupType->name : 'N/A' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold">@lang('english.USER_GROUP')</td>
                                                            <td>
                                                                {{ !empty($data->userGroup->name) ? $data->userGroup->name : 'N/A' }}
                                                            </td>
                                                            <td class="text-bold">@lang('english.MOBILE_NO')</td>
                                                            <td> {{ !empty($data->phone_no) ? $data->phone_no : 'N/A' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-bold">@lang('english.EMAIL')</td>
                                                            <td> {{ !empty($data->email) ? $data->email : 'N/A' }}
                                                            </td>
                                                            <td class="text-bold">@lang('english.DESIGNATION')</td>
                                                            <td>
                                                                {{ $data->designation?->name ?? 'N/A' }}
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            @if ($data->user_group_type_id == 1)
                                                                <td class="text-bold">@lang('english.DIRECTORATE')
                                                                </td>
                                                                <td>
                                                                    {{ !empty($data->directorate->name) ? $data->directorate->name : 'N/A' }}
                                                                </td>
                                                            @endif
                                                        </tr>
                                                        @if ($data->user_group_type_id == 3)
                                                            <tr>
                                                                <td class="text-bold">@lang('english.CENTER')
                                                                </td>
                                                                <td>
                                                                    {{ !empty($data->center) ? $data->center->name . ' (' . $data->center->code . ')' : 'N/A' }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                        @if ($data->user_group_type_id == 2)
                                                            @if ($data->unit_address_type == 1)
                                                                <tr>
                                                                    <td class="text-bold">@lang('english.DIVISION')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->upazila->district->range->division) ? $data->upazila->district->range->division->name . ' (' . $data->upazila->district->range->division->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                    <td class="text-bold">@lang('english.RANGE')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->upazila->district->range) ? $data->upazila->district->range->name : 'N/A' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-bold">@lang('english.DISTRICT')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->upazila->district) ? $data->upazila->district->name . ' (' . $data->upazila->district->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                    <td class="text-bold">@lang('english.UPAZILA')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->upazila) ? $data->upazila->name . ' (' . $data->upazila->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                </tr>
                                                            @elseif($data->unit_address_type == 2)
                                                                <tr>
                                                                    <td class="text-bold">@lang('english.DIVISION')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->cityCorporation->district->division) ? $data->cityCorporation->district->division->name . ' (' . $data->cityCorporation->district->division->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                    <td class="text-bold">@lang('english.RANGE')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->cityCorporation->district->range) ? $data->cityCorporation->district->range->name : 'N/A' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-bold">@lang('english.DISTRICT')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->cityCorporation->district) ? $data->cityCorporation->district->name . ' (' . $data->cityCorporation->district->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                    <td class="text-bold">@lang('english.CITY_CORPORATION')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->cityCorporation) ? $data->cityCorporation->name . ' (' . $data->cityCorporation->code . ')' : 'N/A' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-bold">@lang('english.THANA')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->upazila) ? $data->upazila->name . ' (' . $data->upazila->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                </tr>
                                                            @elseif($data->unit_address_type == 3)
                                                                <tr>
                                                                    <td class="text-bold">@lang('english.DIVISION')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->pourashava->upazila->district->division) ? $data->pourashava->upazila->district->division->name . ' (' . $data->pourashava->upazila->district->division->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                    <td class="text-bold">@lang('english.RANGE')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->pourashava->upazila->district->range) ? $data->pourashava->upazila->district->range->name : 'N/A' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-bold">@lang('english.DISTRICT')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->pourashava->upazila->district) ? $data->pourashava->upazila->district->name . ' (' . $data->pourashava->upazila->district->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                    <td class="text-bold">@lang('english.UPAZILA')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->pourashava->upazila) ? $data->pourashava->upazila->name . ' (' . $data->pourashava->upazila->geo_code . ')' : 'N/A' }}
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="text-bold">@lang('english.POURASHAVA')
                                                                    </td>
                                                                    <td>
                                                                        {{ !empty($data->pourashava) ? $data->pourashava->name . ' (' . $data->pourashava->code . ')' : 'N/A' }}
                                                                    </td>
                                                                </tr>
                                                            @endif
                                                        @endif
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- END:: User Basic Info -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @stop
