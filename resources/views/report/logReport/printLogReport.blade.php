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
                <span> {{ Helper::logTypeList()[$typeId ?? ''] }} @lang('english.LOG_REPORT')</span>
            </div>
        </div>

        <div>
            <p>
                <b>@lang('english.FROM_DATE'):</b>{{ Helper::printDate(Request::get('from_date')) }} &nbsp;&nbsp;
                <b>@lang('english.TO_DATE'):</b>{{ Helper::printDate(Request::get('to_date')) }}
            </p>
        </div>
@endif



<table class="table table-bordered table-hover">
    <thead>
        <tr class="center">
            <th>@lang('english.SL_NO')</th>
            {{-- @if (in_array($typeId, [2]))
            @else --}}
            @if (!empty(Helper::logTypeList()))
                <th class="text-center">@lang('english.AFFECTED')
                    {{ Helper::logTypeList()[$typeId ?? ''] }}
                </th>
            @else
                <th class="text-center">@lang('english.AFFECTED')</th>
            @endif
            {{-- @endif --}}
            <th>@lang('english.REFORMING_USER')</th>
            <th>@lang('english.ACTION_TOKEN')</th>
            <th class="text-center">@lang('english.DATE_TIME')</th>
            <th>@lang('english.OPERATING_SYSTEM')</th>
            <th>@lang('english.BROWSER')</th>
            <th>@lang('english.IP_ADDRESS')</th>
        </tr>
    </thead>
    <tbody>
        @if (!empty($targetArr))
            <?php
            $sl = 0;
            ?>
            @foreach ($targetArr as $target)
                <tr>
                    <td>{{ ++$sl }}</td>
                    {{-- @if (in_array($typeId, [2]))
                    @else --}}
                    <td class="text-center">
                        {{ !empty($target['affected_user_id']) ? $affectedList[$target['affected_user_id']] : '' }}
                    </td>
                    {{-- @endif  --}}
                    <td class="text-center">{{ $userList[$target['reforming_user_id']] ?? '' }}</td>
                    <td class="text-center">{{ $target['action'] }}</td>
                    <td class="text-center">{{ Helper::dateTimeFormat($target['date_time']) }}</td>
                    <td class="text-center">{{ $target['operating_system'] }}</td>
                    <td class="text-center">{{ $target['browser'] }}</td>
                    <td class="text-center">{{ $target['ip_address'] }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td class="text-center" colspan="13">@lang('english.NO_DATA_FOUND')</td>
            </tr>
        @endif
    </tbody>
</table>

@if ($request->view == 'excel')
    <table class="no-border">
        <tr>
            <td colspan="4" rowspan="2"
                    style="text-align : left; display: inline-block; vertical-align: middle; ">
                {{ __('english.REPORT_GENERATED_ON') . ' ' . Helper::dateTimeFormat(date('Y-m-d H:i:s')) . ' by ' . Auth::user()->full_name ?? '' }}
            </td>
            <td style="text-align : right; vertical-align: middle;" colspan="4" rowspan="2">
                @lang('english.PRINTED_FROM_PROJECT_NAME')
                @lang('english.POWERED_BY') &nbsp;
                <b>@lang('english.SWAPNOLOKE')</b>
            </td>
        </tr>
    </table>
@endif

<!--Laravel Excel not supported  body & other tags, only Table tag accepted-->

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
