@extends('layouts.default')
@section('content')
    <div class="page-content">
        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-bookmark"></i>@lang('english.LOGIN_LOGOUT') @lang('english.REPORT')
                        </div>
                        @if (!empty($request->generate) && $request->generate == 'true')
                            <div class="pull-right" style="margin-top: 3px;" id="groupIcon">
                                <a href="{{ URL::to('login-logout-report?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&view=print') }}"
                                    title="View Print" target="_blank"
                                    class="btn btn-xs btn-info tooltips rounded-0 print"><i
                                        class="fa fa-print"></i></a>
                                <a href="{{ URL::to('login-logout-report?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&view=pdf') }}"
                                    title="Download PDF File"
                                    class="btn btn-xs btn-warning tooltips rounded-0 pdf"><i
                                        class="fa fa-file-pdf"></i></a>
                                <a href="{{ URL::to('login-logout-report?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&view=excel') }}"
                                    title="Download Excel" target="_blank"
                                    class="btn btn-xs btn-danger tooltips rounded-0"><i
                                        class="fa fa-file-excel"></i></a>
                            </div>
                        @endif
                    </div>

                    <div class="portlet-body">
                        {!! Form::open([
                            'group' => 'form',
                            'url' => 'login-logout-report/generate',
                            'class' => 'form-horizontal',
                        ]) !!}
                        <div class="row">
                            <div class="col-md-5">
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
                                            <button class="btn default reset-date " type="button"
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

                            <div class="col-md-5">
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
                                <div class="text-center">
                                    <button type="submit"
                                        class="btn btn-md green btn-outline filter-submit filter-btn margin-bottom-20">
                                        <i class="fa fa-search"></i> @lang('english.GENERATE')
                                    </button>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}

                        @if (!empty($request->generate) && $request->generate == 'true')
                            <div class="table-responsive log-table" id="tableData">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr class="center">
                                            <th>@lang('english.SL_NO')</th>
                                            <th>@lang('english.USER')</th>
                                            <th>@lang('english.OPERATING_SYSTEM')</th>
                                            <th>@lang('english.BROWSER')</th>
                                            <th>@lang('english.IP_ADDRESS')</th>
                                            <th class="text-center">@lang('english.LOGIN_DATETIME')</th>
                                            <th class="text-center">@lang('english.LOGOUT_DATETIME')</th>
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
                                                    <td>{{ $userList[$target['affected_user_id']] }}
                                                    </td>
                                                    <td>{{ $target['operating_system'] }}</td>
                                                    <td>{{ $target['browser'] }}</td>
                                                    <td>{{ $target['ip_address'] }}</td>
                                                    <td>{{ Helper::dateTimeFormat($target['login_datetime']) }}
                                                    </td>
                                                    <td>{{ !empty($target['logout_datetime']) ? Helper::dateTimeFormat($target['logout_datetime']) : '' }}
                                                    </td>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td class="text-center" colspan="10">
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
