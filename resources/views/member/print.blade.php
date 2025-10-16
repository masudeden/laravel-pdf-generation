@if ($request->view == 'print' || $request->view == 'pdf')
    <html>

    <head>
        <title>@lang('english.PROJECT_NAME')</title>
        @if (Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}" rel="stylesheet"
                type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
                rel="stylesheet" type="text/css" />
        @endif
    </head>

    <body>
        <div class="header">
            <div class="logoBlock">
                @if (Request::get('view') == 'pdf')
                    <img src="{!! base_path() !!}/public/img/logo_with_black_title.png" />
                    {{-- <img src="{!! base_path() !!}/public/img/logo.png" /> --}}
                @else
                    {{-- <img src="{!! asset('public/img/logo.png') !!}" /> --}}
                    <p class="print-logo">{!! Helper::load_svg('img/svg/admin-logo-with-title-black.svg') !!}</p>
                @endif
            </div>
            <div class="logoTile">
                <span>@lang('english.MEMBER') @lang('english.LIST')
                    {{ isset($memberStatusList[request('type')]) ? ' (' . $memberStatusList[request('type')] . ')' : '' }}</span>
            </div>
        </div>

        <div>
            <p> <b>@lang('english.FILTER_WITH')->></b> &nbsp;
                @if (!empty(Request::get('fil_search')))
                    <b>@lang('english.SEARCH'):</b> {{ Request::get('fil_search') }} &nbsp;&nbsp;
                @endif

                @if (!empty(Request::get('nid')))
                    <b>@lang('english.NID'):</b> {{ Request::get('nid') }} &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('is_trained')))
                    <b>@lang('english.TRAINING_TYPE'):</b>
                    {{ isset($memberTrainTypeList[Request::get('is_trained')]) ? $memberTrainTypeList[Request::get('is_trained')] : '' }}
                    &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('nid_verify_or_non')))
                    <b>@lang('english.NID_VERIFY_TYPE'):</b>
                    {{ isset($nidVerifyTypeList[Request::get('nid_verify_or_non')]) ? $nidVerifyTypeList[Request::get('nid_verify_or_non')] : '' }}
                    &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('range_id')))
                    <b>@lang('english.RANGE'):</b>
                    {{ isset($rangeList[Request::get('range_id')]) ? $rangeList[Request::get('range_id')] : '' }}
                    &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('district_id')))
                    <b>@lang('english.DISTRICT'):</b>
                    {{ isset($districtList[Request::get('district_id')]) ? $districtList[Request::get('district_id')] : '' }}
                    &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('upazila_id')))
                    <b>@lang('english.UPAZILA'):</b>
                    {{ isset($upazilaList[Request::get('upazila_id')]) ? $upazilaList[Request::get('upazila_id')] : '' }}
                    &nbsp;&nbsp;
                @endif

            </p>
        </div>
@endif


@if (Request::get('view') == 'excel')
    <table class="no-border">
        <tr>
            <td colspan="5" rowspan="2"
                style="text-align : left; display: inline-block; vertical-align: middle; ">
                <b>@lang('english.MEMBER') @lang('english.LIST')
                    {{ isset($memberStatusList[request('type')]) ? ' (' . $memberStatusList[request('type')] . ')' : '' }}
                </b>
            </td>
        </tr>
    </table>
    <table class="no-border">
        <tr>
            <td colspan="5" rowspan="2"
                style="text-align : left; display: inline-block; vertical-align: middle; ">
                @lang('english.FILTER_WITH')->> &nbsp;&nbsp;
                @if (!empty(Request::get('fil_search')))
                    <b>@lang('english.SEARCH'):</b> {{ Request::get('fil_search') }} &nbsp;&nbsp;
                @endif

                @if (!empty(Request::get('nid')))
                    <b>@lang('english.NID'):</b> {{ Request::get('nid') }} &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('is_trained')))
                    <b>@lang('english.TRAINING_TYPE'):</b>
                    {{ isset($memberTrainTypeList[Request::get('is_trained')]) ? $memberTrainTypeList[Request::get('is_trained')] : '' }}
                    &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('nid_verify_or_non')))
                    <b>@lang('english.NID_VERIFY_TYPE'):</b>
                    {{ isset($nidVerifyTypeList[Request::get('nid_verify_or_non')]) ? $nidVerifyTypeList[Request::get('nid_verify_or_non')] : '' }}
                    &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('range_id')))
                    <b>@lang('english.RANGE'):</b>
                    {{ isset($rangeList[Request::get('range_id')]) ? $rangeList[Request::get('range_id')] : '' }}
                    &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('district_id')))
                    <b>@lang('english.DISTRICT'):</b>
                    {{ isset($districtList[Request::get('district_id')]) ? $districtList[Request::get('district_id')] : '' }}
                    &nbsp;&nbsp;
                @endif
                @if (!empty(Request::get('upazila_id')))
                    <b>@lang('english.UPAZILA'):</b>
                    {{ isset($upazilaList[Request::get('upazila_id')]) ? $upazilaList[Request::get('upazila_id')] : '' }}
                    &nbsp;&nbsp;
                @endif

            </td>

        </tr>
        <tr></tr>
    </table>
@endif


<table class="table table-bordered table-hover">
    <thead>
        <tr class="text-center">
            <th class="vcenter text-center" width="80">
                @lang('english.SL_NO')</th>
            @if (in_array($request->type, [4, 5, 6, 10, 11, 12]))
                <th class="vcenter text-center">@lang('english.VDP_ID')</th>
            @endif
            <th class="vcenter text-center">@lang('english.PHOTO')</th>
            <th class="vcenter text-center">@lang('english.NAME')</th>
            <th class="vcenter text-center">@lang('english.FATHERS_NAME')</th>
            <th class="vcenter text-center">@lang('english.MOTHERS_NAME')</th>
            <th class="vcenter text-center">@lang('english.MOBILE_NO')</th>
            <th class="vcenter text-center">@lang('english.NID_NO')</th>
            <th class="vcenter text-center">@lang('english.DATE_OF_BIRTH')</th>
            <th class="vcenter text-center">@lang('english.DISTRICT')</th>
            <th class="vcenter text-center">@lang('english.UPAZILA')</th>
            <th class="vcenter text-center">@lang('english.CITY_CORPORATION')</th>
            <th class="vcenter text-center">@lang('english.UNION')</th>
            <th class="vcenter text-center">@lang('english.POURASHAVA')</th>
            <th class="vcenter text-center">@lang('english.POST_OFFICE')</th>
            <th class="vcenter text-center">@lang('english.VILLAGE')</th>
            <th class="vcenter text-center">@lang('english.MFS_ACCOUNT_NO')</th>
            <th class="vcenter text-center">@lang('english.MFS_TYPE')</th>
            <th class="vcenter text-center">@lang('english.MFS_OWNER')</th>
        </tr>
    </thead>
    <tbody>
        @if ($targetArr->isNotEmpty())
            <?php
            $sl = 0;
            ?>
            @foreach ($targetArr as $target)
                <tr class="text-center">
                    <td>{{ ++$sl }}</td>
                    <td class="text-center" width='10%'>
                        @if (isset($target->photo))
                            @if (Request::get('view') == 'pdf')
                                <img width="45" height="45" src="{!! base_path() !!}/public/storage/" .
                                    {{ $target->photo }} />
                            @else
                                <img width="45" height="45"
                                    src="{{ asset('public/storage/' . $target->photo) }}"
                                    alt="{{ $target->mobile_no }}">
                            @endif
                        @else
                            @if (Request::get('view') == 'pdf')
                                <img width="45" height="45"
                                    src="{!! base_path() !!}/public/img/unknown.png" />
                            @else
                                <img width="45" height="45" src="{{ URL::to('/') }}/public/img/unknown.png"
                                    alt="{{ $target->mobile_no }}">
                            @endif
                        @endif
                    </td>
                    <td>
                        {{ !empty($target->memberNidInfo) ? $target->memberNidInfo->name : 'N/A' }}
                    </td>
                    <td>
                        {{ !empty($target->memberNidInfo) ? $target->memberNidInfo->fathers_name : 'N/A' }}
                    </td>
                    <td>
                        {{ !empty($target->memberNidInfo) ? $target->memberNidInfo->mothers_name : 'N/A' }}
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

                    <td class="vcenter text-center">
                        @if (optional($target->memberPermanentAddressInfo)->address_type == 2)
                            {{ $member->memberPermanentAddressInfo?->cityCorporation?->name ??
                                'N/A' .
                                    ($target->memberPermanentAddressInfo?->city_corporation_or_pourashava_nid
                                        ? ' (From Excel: ' . $target->memberPermanentAddressInfo->city_corporation_or_pourashava_nid . ')'
                                        : '') }}
                        @endif
                    </td>

                    <td class="vcenter text-center">
                        @if ($target->memberPermanentAddressInfo?->address_type == 1)
                            {{ $target->memberPermanentAddressInfo?->union?->name ??
                                'N/A' .
                                    ($target->memberPermanentAddressInfo?->union_or_ward_nid
                                        ? ' (From Excel: ' . $target->memberPermanentAddressInfo->union_or_ward_nid . ')'
                                        : '') }}
                        @endif
                    </td>

                    <td class="vcenter text-center">
                        @if (optional($target->memberPermanentAddressInfo)->address_type == 3)
                            {{ $target->memberPermanentAddressInfo?->pourashava?->name ??
                                'N/A' .
                                    ($target->memberPermanentAddressInfo?->city_corporation_or_pourashava_nid
                                        ? ' (From Excel: ' . $target->memberPermanentAddressInfo->city_corporation_or_pourashava_nid . ')'
                                        : '') }}
                        @endif
                    </td>

                    <td class="vcenter text-center">
                        {{ $target->memberPermanentAddressInfo?->post_office ?? 'N/A' }}
                    </td>
                    <td class="vcenter text-center">
                        {{ $target->memberPermanentAddressInfo?->village ?? 'N/A' }}
                    </td>
                    <td class="text-center vcenter">
                        {{ $target->memberMfsInfo?->account_no ?? 'N/A' }}
                    </td>
                    <td class="text-center vcenter">
                        {{ $target->memberMfsInfo?->type ?? 'N/A' }}
                    </td>
                    <td class="text-center vcenter">
                        {{ $target->memberMfsInfo?->owner ?? 'N/A' }}
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td class="text-center" colspan="20">
                    @lang('english.NO_MEMBER_FOUND')</td>
            </tr>
        @endif
    </tbody>
</table>

@if ($request->view == 'excel')
    <table class="no-border">
        <tr>
            <td colspan="5" rowspan="2"
                style="text-align : left; display: inline-block; vertical-align: middle; ">
                {{ __('english.REPORT_GENERATED_ON') . ' ' . Helper::dateTimeFormat(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->full_name ?? '' }}
            </td>
            <td style="text-align : right; vertical-align: middle;" colspan="5" rowspan="2">
                @lang('english.PRINTED_FROM_PROJECT_NAME')
                @lang('english.POWERED_BY') &nbsp;
                <b>@lang('english.SWAPNOLOKE')</b>
            </td>
        </tr>
    </table>
@endif

@if ($request->view == 'print' || $request->view == 'pdf')
    <table class="no-border">
        <tr>
            <td class="no-border text-left">@lang('english.REPORT_GENERATED_ON')
                {{ Helper::dateTimeFormat(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->full_name }}
            </td>
            <td class="no-border text-right">@lang('english.PRINTED_FROM_PROJECT_NAME') @lang('english.POWERED_BY') <b>@lang('english.SWAPNOLOKE')</b></td>
        </tr>
    </table>

    </body>
    @if ($request->view == 'print')
        <script src="{{ asset('public/js/jquery.min.js') }}"></script>
        <script type="text/javascript">
            document.addEventListener("DOMContentLoaded", function(event) {
                window.print();
            });
        </script>
    @endif

    </html>
@endif
