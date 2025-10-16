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
            <div class="row justify-content-center">
                @if (Request::get('view') == 'pdf')
                    <img src="{!! base_path() !!}/public/img/logo_with_black_title.png" />
                    {{-- {!! Helper::load_svg('img/svg/admin-logo-with-title.svg') !!} --}}
                @else
                    {{-- <img src="{!! asset('public/img/logo.png') !!}" /> --}}
                    <p class="print-logo">{!! Helper::load_svg('img/svg/admin-logo-with-title-black.svg') !!}</p>
                @endif
            </div>

            <div class="logoTile">
                <span>@lang('english.LOGIN_LOGOUT_REPORT')</span>
            </div>
        </div>

        <div>
            <p>
                <b>@lang('english.FROM_DATE'):</b>{{ Helper::printDate(Request::get('from_date')) }} &nbsp;&nbsp;
                <b>@lang('english.TO_DATE'):</b>{{ Helper::printDate(Request::get('to_date')) }}
            </p>
        </div>
@endif
<!--Laravel Excel not supported body & other tags, only Table tag accepted-->

<table class="table table-bordered">
    <thead>
        <tr class="center">
            <th>@lang('english.SL_NO')</th>
            <th>@lang('english.USER')</th>
            <th>@lang('english.OPERATING_SYSTEM')</th>
            <th>@lang('english.BROWSER')</th>
            <th>@lang('english.IP_ADDRESS')</th>
            <th>@lang('english.LOGIN_DATETIME')</th>
            <th>@lang('english.LOGOUT_DATETIME')</th>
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
                    <td class="text-center">{{ $userList[$target['affected_user_id']] ?? '' }}</td>
                    <td>{{ $target['operating_system'] }}</td>
                    <td>{{ $target['browser'] }}</td>
                    <td>{{ $target['ip_address'] }}</td>
                    <td>{{ Helper::dateTimeFormat($target['login_datetime']) }}</td>
                    <td>{{ !empty($target['logout_datetime']) ? Helper::dateTimeFormat($target['logout_datetime']) : '' }}
                    </td>
            @endforeach
        @else
            <tr>
                <td colspan="10">@lang('english.NO_DATA_FOUND')</td>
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
            <td style="text-align : right; vertical-align: middle;" colspan="3" rowspan="2">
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
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function(event) {
            window.print();
        });
    </script>

    </html>
@endif
