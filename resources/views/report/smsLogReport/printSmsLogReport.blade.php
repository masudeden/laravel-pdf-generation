@if ($request->view == 'print' || $request->view == 'pdf')
    <html>

    <head>
        <title>@lang('english.PROJECT_NAME')</title>
        @if (Request::get('view') == 'print')
            <link rel="shortcut icon" href="{{ URL::to('/') }}/public/img/favicon.ico" />
            <link href="{{ asset('public/assets/layouts/layout/css/downloadPdfPrint/print.css') }}"
                rel="stylesheet" type="text/css" />
        @elseif(Request::get('view') == 'pdf')
            <link rel="shortcut icon" href="{!! base_path() !!}/public/img/favicon.ico" />
            <link
                href="{{ base_path() . '/public/assets/layouts/layout/css/downloadPdfPrint/print.css' }}"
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
                <span>@lang('english.SMS_LOG') @lang('english.REPORT')</span>
            </div>
        </div>

        <div>
            <p>
                <b>@lang('english.FROM_DATE'):</b> {{ Helper::printDate(Request::get('from_date')) }}
                &nbsp;&nbsp;
                <b>@lang('english.TO_DATE'):</b> {{ Helper::printDate(Request::get('to_date')) }}
                &nbsp;&nbsp;
                <b>@lang('english.STATUS'):</b> {{ Request::get('status') }}
            </p>
        </div>
@endif



<table class="table table-bordered table-hover">
    <thead>
        <tr class="text-center">
            <th class="text-center">@lang('english.SL_NO')</th>
            <th class="text-center">@lang('english.SENT_TO')</th>
            <th class="text-center">@lang('english.MOBILE_NO')</th>
            <th class="text-center">@lang('english.DATE_TIME')</th>
            @if (request('status') == 'All')
                <th class="text-center">@lang('english.STATUS')</th>
            @endif
            <th class="text-center">@lang('english.MESSAGE')</th>
            <th class="text-center">@lang('english.MODULE')</th>
            @if (request('status') != 'Success')
                <th class="text-center">@lang('english.RESPONSE')</th>
            @endif
            <th class="text-center">@lang('english.SENT_BY')</th>
        </tr>
    </thead>
    <tbody>
        @if (!$smsLogArr->isEmpty())
            <?php
            $sl = 0;
            ?>
            @foreach ($smsLogArr as $value)
                <tr class="text-center">
                    <td>{{ ++$sl }}</td>
                    <td>
                        {{ isset($value->member) ? $value->member->memberNidInfo->name : 'N/A' }}
                    </td>
                    <td>
                        {{ isset($value->member) ? $value->member->mobile_no : 'N/A' }}
                    </td>
                    <td>
                        {{ !empty($value->created_at) ? Helper::dateTimeFormat($value->created_at) : 'N/A' }}
                    </td>
                    @if (request('status') == 'All')
                        <td>
                            @php
                                $statusClass = '';
                                if (isset($value->status)) {
                                    if ($value->status == 'Success') {
                                        $statusClass = 'label-success';
                                    } elseif ($value->status == 'Failed') {
                                        $statusClass = 'label-danger';
                                    } else {
                                        $statusClass = 'label-warning';
                                    }
                                }
                            @endphp
                            <span
                                class="text-white {{ $statusClass }}">{{ isset($value->status) ? $value->status : 'N/A' }}</span>
                        </td>
                    @endif
                    <td class="text-center">
                        {{ !empty($value->message) ? $value->message : 'N/A' }}
                    </td>
                    <td class="text-center">
                        {{ !empty($value->module) ? $value->module : 'N/A' }}
                    </td>
                    @if (request('status') != 'Success')
                        <td class="text-center">
                            @php
                                $formattedResponse = 'Invalid Response';

                                $response = !empty($value->response)
                                    ? (is_array($value->response)
                                        ? $value->response
                                        : json_decode($value->response, true))
                                    : null;

                                // Handle response if it exists and has smsinfo
                                if ($response && isset($response['smsinfo'][0])) {
                                    $sms = $response['smsinfo'][0];

                                    $formattedResponse = implode(', ', [
                                        'Status: ' . ($response['status'] ?? 'N/A'),
                                        'Status Code: ' . ($response['status_code'] ?? 'N/A'),
                                        'Error Message: ' . ($response['error_message'] ?? 'N/A'),
                                        'SMS Status: ' . ($sms['sms_status'] ?? 'N/A'),
                                        'MSISDN: ' . ($sms['msisdn'] ?? 'N/A'),
                                        'Message: ' . ($sms['sms_body'] ?? 'N/A'),
                                        'CSMS ID: ' . ($sms['csms_id'] ?? 'N/A'),
                                        'Reference ID: ' . ($sms['reference_id'] ?? 'N/A'),
                                    ]);
                                }
                            @endphp

                            <span>{{ $formattedResponse }}</span>
                        </td>
                    @endif
                    <td>
                        {{ isset($value->user) ? $value->user->full_name . ' (' . $value->user->userGroup->name . ')' : 'N/A' }}
                    </td>
                </tr>
            @endforeach
        @else
            <tr>
                <td class="text-center" colspan="13">
                    @lang('english.NO_DATA_FOUND')</td>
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
            <td class="no-border text-right">@lang('english.PRINTED_FROM_PROJECT_NAME') @lang('english.POWERED_BY')
                <b>@lang('english.SWAPNOLOKE')</b></td>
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
