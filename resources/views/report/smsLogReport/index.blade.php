@extends('layouts.default')
@section('content')
    <div class="page-content">

        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fas fa-envelope"></i>
                            @lang('english.SMS_LOG') @lang('english.REPORT')
                        </div>
                        @if (!empty($request->generate) && $request->generate == 'true')
                            <div class="pull-right" style="margin-top: 3px;" id="groupIcon">
                                <a href="{{ URL::to('sms-log-report?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&status=' . Request::get('status') . '&view=print') }}"
                                    title="View Print" target="_blank"
                                    class="btn btn-xs btn-info tooltips rounded-0 print"><i
                                        class="fa fa-print"></i></a>
                                {{-- <a href="{{ URL::to('sms-log-report?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&status=' . Request::get('status') . '&view=pdf') }}"
                                    title="Download PDF File" class="btn btn-xs btn-warning tooltips rounded-0 pdf"><i
                                        class="fa fa-file-pdf"></i></a> --}}
                                <a href="{{ URL::to('sms-log-report?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&status=' . Request::get('status') . '&view=excel') }}"
                                    title="Download Excel" target="_blank"
                                    class="btn btn-xs btn-danger tooltips rounded-0"><i
                                        class="fa fa-file-excel"></i></a>
                            </div>
                        @endif
                    </div>

                    <div class="portlet-body">
                        {!! Form::open([
                            'group' => 'form',
                            'url' => 'sms-log-report/generate',
                            'class' => 'form-horizontal',
                        ]) !!}

                        <div class="row">
                            <div class="col-md-4">
                                <label class="control-label col-md-4"
                                    for="fromDate">@lang('english.FROM_DATE'):<span
                                        class="text-danger">*</span></label>
                                <div class="col-md-8">
                                    <div class="input-group date datepicker2">
                                        {!! Form::text('from_date', Request::get('from_date'), [
                                            'id' => 'fromDate',
                                            'class' => 'form-control',
                                            'placeholder' => 'yyyy-mm-dd',
                                            'readonly' => '',
                                        ]) !!}
                                        <span class="input-group-btn">
                                            <button class="btn default reset-date" type="button"
                                                remove="fromDate">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <button class="btn default date-set border-right-radius-3"
                                                type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <div>
                                        <span
                                            class="text-danger">{{ $errors->first('from_date') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="control-label col-md-4"
                                    for="toDate">@lang('english.TO_DATE'):<span
                                        class="text-danger">*</span></label>
                                <div class="col-md-8">
                                    <div class="input-group date datepicker2">
                                        {!! Form::text('to_date', Request::get('to_date'), [
                                            'id' => 'toDate',
                                            'class' => 'form-control',
                                            'placeholder' => 'yyyy-mm-dd',
                                            'readonly' => '',
                                        ]) !!}
                                        <span class="input-group-btn">
                                            <button class="btn default reset-date" type="button"
                                                remove="toDate">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <button class="btn default date-set border-right-radius-3"
                                                type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-danger">{{ $errors->first('to_date') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="col-md-12 sms-log-user-status">
                                    {{ Form::select('status', $statusArr, Request::get('status', null), ['class' => 'form-control js-source-states', 'id' => 'status']) }}
                                    <div>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-1 col-xs-12">
                                <button type="submit"
                                    class="btn btn-md green btn-outline filter-submit margin-bottom-20 sms-log-user-generate">
                                    <i class="fa fa-search"></i> @lang('english.GENERATE')
                                </button>
                            </div>
                        </div>
                        {!! Form::close() !!}

                        @if ($request->generate == 'true')
                            <div class="table-responsive log-table" id="tableData">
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
                                                        @if (isset($value->member))
                                                            @php
                                                                $url = '#';

                                                                if (
                                                                    in_array(
                                                                        $value->member
                                                                            ->member_status_id,
                                                                        [
                                                                            1,
                                                                            2,
                                                                            3,
                                                                            4,
                                                                            5,
                                                                            6,
                                                                            7,
                                                                            8,
                                                                            9,
                                                                            10,
                                                                            11,
                                                                            12,
                                                                        ],
                                                                    )
                                                                ) {
                                                                    $url = URL::to(
                                                                        'member/' .
                                                                            $value->member->id .
                                                                            '/member-details?type=' .
                                                                            $value->member
                                                                                ->member_status_id,
                                                                    );
                                                                } elseif (
                                                                    in_array(
                                                                        $value->member
                                                                            ->member_status_id,
                                                                        [13, 14, 15, 16, 17, 18],
                                                                    )
                                                                ) {
                                                                    $ansarType = isset(
                                                                        $value->member
                                                                            ->memberToPlatoon,
                                                                    )
                                                                        ? $value->member
                                                                            ->memberToPlatoon
                                                                            ->ansar_type
                                                                        : '';
                                                                    $url = URL::to(
                                                                        'ansar-member/' .
                                                                            $value->member->id .
                                                                            '/member-details?type=' .
                                                                            $value->member
                                                                                ->member_status_id .
                                                                            '&ansar_type=' .
                                                                            $ansarType,
                                                                    );
                                                                }
                                                            @endphp

                                                            <a href="{{ $url }}">
                                                                {{ $value->member->memberNidInfo->name ?? 'N/A' }}
                                                            </a>
                                                        @else
                                                            N/A
                                                        @endif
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
                                                                    if (
                                                                        $value->status == 'Success'
                                                                    ) {
                                                                        $statusClass =
                                                                            'label-success log-status';
                                                                    } elseif (
                                                                        $value->status == 'Failed'
                                                                    ) {
                                                                        $statusClass =
                                                                            'label-danger log-status';
                                                                    } else {
                                                                        $statusClass =
                                                                            'label-warning log-status';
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
                                                                $formattedResponse =
                                                                    'Invalid Response';

                                                                $response = !empty($value->response)
                                                                    ? (is_array($value->response)
                                                                        ? $value->response
                                                                        : json_decode(
                                                                            $value->response,
                                                                            true,
                                                                        ))
                                                                    : null;

                                                                // Handle response if it exists and has smsinfo
                                                                if (
                                                                    $response &&
                                                                    isset($response['smsinfo'][0])
                                                                ) {
                                                                    $sms = $response['smsinfo'][0];

                                                                    $formattedResponse = implode(
                                                                        ', ',
                                                                        [
                                                                            'Status: ' .
                                                                            ($response['status'] ??
                                                                                'N/A'),
                                                                            'Status Code: ' .
                                                                            ($response[
                                                                                'status_code'
                                                                            ] ??
                                                                                'N/A'),
                                                                            'Error Message: ' .
                                                                            ($response[
                                                                                'error_message'
                                                                            ] ??
                                                                                'N/A'),
                                                                            'SMS Status: ' .
                                                                            ($sms['sms_status'] ??
                                                                                'N/A'),
                                                                            'MSISDN: ' .
                                                                            ($sms['msisdn'] ??
                                                                                'N/A'),
                                                                            'Message: ' .
                                                                            ($sms['sms_body'] ??
                                                                                'N/A'),
                                                                            'CSMS ID: ' .
                                                                            ($sms['csms_id'] ??
                                                                                'N/A'),
                                                                            'Reference ID: ' .
                                                                            ($sms['reference_id'] ??
                                                                                'N/A'),
                                                                        ],
                                                                    );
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
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('.datepicker2').datepicker({
                format: 'yyyy-mm-dd',
                autoclose: true,
                todayHighlight: true,
            });
        });

        $(document).ready(function() {
            const getTodayDate = () => {
                const today = new Date();
                const day = String(today.getDate()).padStart(2, '0');
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const year = today.getFullYear();
                return `${year}-${month}-${day}`;
            };

            const getTwoDaysBeforeDate = () => {
                const today = new Date();
                today.setDate(today.getDate() - 5); // Subtract 5 days
                const day = String(today.getDate()).padStart(2, '0');
                const month = String(today.getMonth() + 1).padStart(2, '0');
                const year = today.getFullYear();
                return `${year}-${month}-${day}`;
            };

            // Only set default values if fields are empty
            if (!$('#toDate').val()) {
                $('#toDate').val(getTodayDate());
            }

            if (!$('#fromDate').val()) {
                $('#fromDate').val(getTwoDaysBeforeDate());
            }
        });
    </script>
@stop
