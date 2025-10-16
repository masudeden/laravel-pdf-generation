@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.MEMBER') @lang('english.EXTERNAL_VERIFICATION') @lang('english.INFO')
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
                                        @if (!empty($member->photo) && file_exists(public_path('storage/' . $member->photo)))
                                            <img src="{{ asset('public/storage/' . $member->photo) }}"
                                                class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                                alt="{{ $member->full_name ?? '' }}" style="width: 250px;height: auto;" />
                                        @else
                                            <img src="{{ URL::to('/') }}/public/img/unknown.png"
                                                class="text-center img-responsive pic-bordered border border-default recruit-profile-photo-full"
                                                alt="{{ $member->full_name ?? '' }}" style="width: 250px;height: auto;" />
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
                                                                <span class="label label-success">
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
                    <b>@lang('english.EXTERNAL_POLICE_VERIFICATION') @lang('english.INFO')</b>
                </h3>


                <!-- Start:: Member Other Info  -->
                <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 column sortable">
                        <div class="portlet box green green-color-style">
                            <div class="portlet-title ui-sortable-handle">
                                <div class="caption">
                                    <i class="fa fa-info-circle green-color-style-color"></i>@lang('english.MEMBER_VERIFICATION_INFO')
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse"></a>
                                </div>

                                <div class="actions">
                                    @if (empty($member->memberVerificationInfo))
                                        <a href="#otherInfoModal" role="button"
                                            class="btn border border-default btn-sm tooltips member-other-info"
                                            data-member-id="{{ !empty($member->id) ? $member->id : '' }}"
                                            data-toggle="modal" title="@lang('english.ADD_MEMBER_VERIFICATION_INFO')">
                                            <i class="fa fa-plus"></i>&nbsp;{{ __('english.ADD') }}
                                        </a>
                                    @endif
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
                                                <th class="text-center vcenter"> @lang('english.ACTION')
                                                </th>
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
                                                                class="btn btn-xs red tooltips" title="@lang('english.VIEW_ATTACHEMENT')"
                                                                target="_blank">
                                                                <i class="fas fa-file-pdf"></i>
                                                            </a>
                                                        @endif
                                                    </td>
                                                    <td class="vcenter">
                                                        {{ $member->memberVerificationInfo?->remarks ?? null }}
                                                    </td>
                                                    <td class="vcenter">
                                                        <div class='text-center'>
                                                            <a class="btn btn-primary btn-xs member-other-info tooltips"
                                                                data-toggle="modal"
                                                                data-info-id="{{ !empty($member->memberVerificationInfo->id) ? $member->memberVerificationInfo->id : '' }}"
                                                                data-member-id="{{ !empty($member->memberVerificationInfo->member_id) ? $member->memberVerificationInfo->member_id : '' }}"
                                                                href="#otherInfoModal" title="@lang('english.EDIT')">
                                                                <i class="fa fa-edit"></i>
                                                            </a>
                                                            <button
                                                                class="btn btn-danger btn-xs delete-member-other-info tooltips vcenter"
                                                                title="@lang('english.DELETE')"
                                                                data-info-id="{{ !empty($member->memberVerificationInfo->id) ? $member->memberVerificationInfo->id : '' }}"
                                                                data-member-id="{{ !empty($member->memberVerificationInfo->member_id) ? $member->memberVerificationInfo->member_id : '' }}"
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
                <!-- End:: Member Other Info -->


                <!-- Start:: Relatives Information (Member)  -->
                <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 column sortable">
                        <div class="portlet box green green-color-style">
                            <div class="portlet-title ui-sortable-handle">
                                <div class="caption">
                                    <i class="fa fa-info-circle green-color-style-color"></i>@lang('english.RELATIVES_INFO')
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                                </div>
                                <div class="actions">
                                    <a href="#relativesModal" role="button"
                                        class="btn border border-default btn-sm tooltips member-relatives-info"
                                        data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                        data-member-id="{{ !empty($member->id) ? $member->id : '' }}" data-toggle="modal"
                                        title="@lang('english.ADD_RELATIVES')">
                                        <i class="fa fa-plus"></i>&nbsp;{{ __('english.ADD') }}
                                    </a>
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
                                                <th class="text-center vcenter"> @lang('english.ACTION')
                                                </th>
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
                                                        <td class="vcenter">
                                                            <div class='text-center'>
                                                                <a class="btn btn-primary btn-xs member-relatives-info tooltips"
                                                                    data-toggle="modal"
                                                                    data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                                                    data-member-id="{{ !empty($information->member_id) ? $information->member_id : '' }}"
                                                                    href="#relativesModal" title="@lang('english.EDIT')">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                                <button
                                                                    class="btn btn-danger btn-xs delete-member-relatives-info tooltips vcenter"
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
                <!-- End:: Relatives Information (Member) -->


                <!-- Start:: Member Financial States  -->
                <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 column sortable">
                        <div class="portlet box green green-color-style">
                            <div class="portlet-title ui-sortable-handle">
                                <div class="caption">
                                    <i class="fa fa-info-circle green-color-style-color"></i>@lang('english.MEMBER_FINANCIAL_STATES')
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                                </div>
                                <div class="actions">
                                    <a href="#financialStatesModal" role="button"
                                        class="btn border border-default btn-sm tooltips relatives-financial-states"
                                        data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                        data-member-id="{{ !empty($member->id) ? $member->id : '' }}" data-toggle="modal"
                                        title="@lang('english.ADD_FINANCIAL_STATES')">
                                        <i class="fa fa-plus"></i>&nbsp;{{ __('english.ADD') }}
                                    </a>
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
                                                <th class="text-center vcenter"> @lang('english.ACTION')
                                                </th>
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
                                                        <td class="vcenter">
                                                            <div class='text-center'>
                                                                <a class="btn btn-primary btn-xs relatives-financial-states tooltips"
                                                                    data-toggle="modal"
                                                                    data-info-id="{{ !empty($information->id) ? $information->id : '' }}"
                                                                    data-member-id="{{ !empty($information->member_id) ? $information->member_id : '' }}"
                                                                    href="#financialStatesModal"
                                                                    title="@lang('english.EDIT')">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                                <button
                                                                    class="btn btn-danger btn-xs delete-relatives-financial-states tooltips vcenter"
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
                                <div class="tools">
                                    <a href="javascript:;" class="collapse" data-original-title="" title=""></a>
                                </div>
                                <div class="actions">
                                    <a href="#politicalModal" role="button"
                                        class="btn border border-default btn-sm tooltips member-political-status"
                                        data-member-id="{{ !empty($member->id) ? $member->id : '' }}" data-toggle="modal"
                                        title="@lang('english.ADD_POLITICAL_ACTIVITIES')">
                                        <i class="fa fa-plus"></i>&nbsp;{{ __('english.ADD') }}
                                    </a>
                                </div>

                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th class="vcenter" rowspan="2"> @lang('english.SERIAL')
                                                </th>
                                                <th class="vcenter" rowspan="2"> @lang('english.POLITICAL_PARTY_NAME')
                                                </th>
                                                <th class="vcenter" rowspan="2"> @lang('english.YEAR')
                                                </th>
                                                <th class="vcenter" rowspan="2">@lang('english.DESIGNATION')
                                                </th>
                                                <th class="text-center vcenter" colspan="2">
                                                    @lang('english.TENURE')
                                                </th>
                                                <th class="vcenter" rowspan="2"> @lang('english.REMARKS')
                                                </th>
                                                <th class="vcenter" rowspan="2"> @lang('english.ACTION')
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
                                                        <td>
                                                            <div class='text-center'>
                                                                <a class="btn  btn-primary btn-xs member-political-status"
                                                                    data-toggle="modal"
                                                                    data-info-id="{{ !empty($politicalInfo->id) ? $politicalInfo->id : '' }}"
                                                                    data-member-id="{{ !empty($politicalInfo->member_id) ? $politicalInfo->member_id : '' }}"
                                                                    href="#politicalModal" title="@lang('english.EDIT')">
                                                                    <i class="fa fa-edit"></i>
                                                                </a>
                                                                <button
                                                                    class="btn btn-danger btn-xs delete-member-political-status tooltips vcenter"
                                                                    title="@lang('english.DELETE')"
                                                                    data-info-id="{{ !empty($politicalInfo->id) ? $politicalInfo->id : '' }}"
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
            </div>
        </div>
    </div>


    <!--Relatives Info modal-->
    <div id="relativesModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div id="viewRelativesInfo">
                </div>
            </div>
        </div>
    </div>

    <!--Member Financial States modal-->
    <div id="financialStatesModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div id="viewFinancialStates">
                </div>
            </div>
        </div>
    </div>


    <!--Member Political Status modal-->
    <div id="politicalModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div id="viewPoliticalStatus">
                </div>
            </div>
        </div>
    </div>


    <!--Member Other Information modal-->
    <div id="otherInfoModal" class="modal fade bs-modal-lg" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div id="viewOtherInfo">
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
            /* START:: To Get Relatives Info Modal */
            $(document).on("click", ".member-relatives-info", function() {
                var memberId = $(this).attr("data-member-id");
                var infoId = $(this).attr("data-info-id");
                $.ajax({
                    url: "{{ URL::to('member/get-member-relatives') }}",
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
                        $('#viewRelativesInfo').html(res.html);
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
            /* END:: To Get Relatives Info(Member) Modal */

            /* START:: Save and Update Relatives Info(Member)  */
            $(document).on("click", "#memberRelativesButtonSubmit", function() {
                var formData = new FormData($('#relativesInformation')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-member-relatives') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#memberRelativesButtonSubmit').prop("disabled",
                            true);
                    },
                    success: function(res) {
                        $('#viewRelativesInfo').html(res.html);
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
                        $('#memberRelativesButtonSubmit').prop("disabled",
                            false);
                    }
                });
            });
            /* END:: Save and Update Relatives Info(Member)  */

            /* START: Delete Relatives Info(Member Information) */
            $(document).on('click', '.delete-member-relatives-info', function(e) {
                e.preventDefault();
                var memberId = $(this).attr("data-member-id");
                var infoId = $(this).attr("data-info-id");
                var token = $(this).data("token");
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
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
                            url: "{{ url('member/delete-member-relatives') }}",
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
            /* END: Delete Relatives Info(Member) */

            ////////////////////////////////////////////////////////////////////////////////////////////

            /* START:: To Get Financial States Modal */
            $(document).on("click", ".relatives-financial-states", function() {
                var memberId = $(this).attr("data-member-id");
                var infoId = $(this).attr("data-info-id");

                $.ajax({
                    url: "{{ URL::to('member/get-relatives-financial-states') }}",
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
                        $('#viewFinancialStates').html(res.html);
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
            /* END:: To Get Financial States Modal */

            /* START:: Save and Update Financial States  */
            $(document).on("click", "#memberFinancialStatesButtonSubmit", function() {
                var formData = new FormData($('#relativesFinancialStatesInfo')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-relatives-financial-states') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#memberFinancialStatesButtonSubmit').prop(
                            "disabled", true);
                    },
                    success: function(res) {
                        $('#viewRelativesInfo').html(res.html);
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
                        $('#memberFinancialStatesButtonSubmit').prop(
                            "disabled", false);
                    }
                });
            });
            /* END:: Save and Update Financial States  */

            /* START: Delete Financial States */
            $(document).on('click', '.delete-relatives-financial-states', function(e) {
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
                            url: "{{ url('member/delete-relatives-financial-states') }}",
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
            /* END: Delete Financial States */

            ////////////////////////////////////////////////////////////////////////////////////////////

            /* START:: To Get Political Status Modal */
            $(document).on("click", ".member-political-status", function() {
                var memberId = $(this).attr("data-member-id");
                var infoId = $(this).attr("data-info-id");
                $.ajax({
                    url: "{{ URL::to('member/get-member-political-status') }}",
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
                        $('#viewPoliticalStatus').html(res.html);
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
            /* END:: To Get Political Status Modal */

            /* START:: Save and Update Political Status  */
            $(document).on("click", "#memberPoliticalStatusButtonSubmit", function() {
                var formData = new FormData($('#memberPoliticalStatus')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-member-political-status') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#memberPoliticalStatusButtonSubmit').prop(
                            "disabled", true);
                    },
                    success: function(res) {
                        $('#viewPoliticalStatus').html(res.html);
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
                        $('#memberPoliticalStatusButtonSubmit').prop(
                            "disabled", false);
                    }
                });
            });
            /* END:: Save and Update Political Status  */

            /* START: Delete Political Status*/
            $(document).on('click', '.delete-member-political-status', function(e) {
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
                            url: "{{ url('member/delete-member-political-status') }}",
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
            /* END: Delete Political Status */
            ////////////////////////////////////////////////////////////////////////////////////////////

            /* START:: To Get Other Information Modal */
            $(document).on("click", ".member-other-info", function() {
                var memberId = $(this).attr("data-member-id");
                var infoId = $(this).attr("data-info-id");

                $.ajax({
                    url: "{{ URL::to('member/get-member-other-info') }}",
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
                        $('#viewOtherInfo').html(res.html);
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
            /* END:: To Get Other Information Modal */

            /* START:: Save and Update Other Information  */
            $(document).on("click", "#otherInfoButtonSubmit", function() {
                var formData = new FormData($('#otherInfoData')[0]);
                $.ajax({
                    url: "{{ URL::to('member/save-member-other-info') }}",
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        $('#otherInfoButtonSubmit').prop("disabled", true);
                    },
                    success: function(res) {
                        $('#viewOtherInfo').html(res.html);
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
                        $('#otherInfoButtonSubmit').prop("disabled", false);
                    }
                });
            });
            /* END:: Save and Update Other Information  */

            /* START: Delete Other Information*/
            $(document).on('click', '.delete-member-other-info', function(e) {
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
                            url: "{{ url('member/delete-member-other-info') }}",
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
            /* END: Delete Other Information */
        });
    </script>
@stop
