@extends('layouts.default')
@section('content')
    <div class="page-content">

        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-bookmark"></i> {{ Helper::logTypeList()[$typeId ?? ''] }}
                            @lang('english.LOG_REPORT')
                        </div>
                        @if (!empty($request->generate) && $request->generate == 'true')
                            <div class="pull-right" style="margin-top: 3px;" id="groupIcon">
                                <a href="{{ URL::to('log-report/' . $typeId . '?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&user_id=' . Request::get('user_id') . '&type_id=' . '&view=print') }}"
                                    title="View Print" target="_blank"
                                    class="btn btn-xs btn-info tooltips rounded-0 print"><i class="fa fa-print"></i></a>
                                <a href="{{ URL::to('log-report/' . $typeId . '?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&user_id=' . Request::get('user_id')  . '&type_id=' . '&view=pdf') }}"
                                    title="Download PDF File" class="btn btn-xs btn-warning tooltips rounded-0 pdf"><i
                                        class="fa fa-file-pdf"></i></a>
                                <a href="{{ URL::to('log-report/' . $typeId . '?generate=true&from_date=' . Request::get('from_date') . '&to_date=' . Request::get('to_date') . '&user_id=' . Request::get('user_id')  . '&type_id=' . '&view=excel') }}"
                                    title="Download Excel" target="_blank"
                                    class="btn btn-xs btn-danger tooltips rounded-0"><i class="fa fa-file-excel"></i></a>
                            </div>
                        @endif
                    </div>

                    <div class="portlet-body">
                        {!! Form::open([
                            'group' => 'form',
                            'url' => 'log-report/' . $typeId . '/generate',
                            'class' => 'form-horizontal',
                        ]) !!}
                        {!! Form::hidden('type_id', $typeId ?? '', ['class' => 'type-id']) !!}

                        <div class="row">
                            <div class="col-md-4">
                                <label class="control-label col-md-4" for="fromDate">@lang('english.FROM_DATE'):<span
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
                                            <button class="btn default reset-date" type="button" remove="fromDate">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <button class="btn default date-set border-right-radius-3" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-danger">{{ $errors->first('from_date') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="control-label col-md-4" for="toDate">@lang('english.TO_DATE'):<span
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
                                            <button class="btn default reset-date" type="button" remove="toDate">
                                                <i class="fa fa-times"></i>
                                            </button>
                                            <button class="btn default date-set border-right-radius-3" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-danger">{{ $errors->first('to_date') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="control-label col-md-4" for="userId">@lang('english.USER'):<span
                                        class="text-danger"></span></label>
                                <div class="col-md-8">
                                    {{ Form::select('user_id', $userList, $request->user_id ?? null, ['class' => 'form-control dopdownselect', 'id' => 'userId']) }}
                                    <span class="help-block text-danger">{{ $errors->first('user_id') }}</span>
                                </div>

                            </div>
                        </div>
                        <br>
                        <div class="row text-center">

                            <div class="col-md-4">
                                <button type="submit"
                                    class="btn btn-md green btn-outline filter-submit margin-bottom-20 logrep-btn">
                                    <i class="fa fa-search"></i> @lang('english.GENERATE')
                                </button>
                            </div>
                        </div>
                        {!! Form::close() !!}

                        @if ($request->generate == 'true')
                            <div class="table-responsive log-table" id="tableData">
                                <table class="table table-bordered table-hover">
                                    <thead>
                                        <tr class="center">
                                            <th>@lang('english.SL_NO')</th>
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
                                                    <td class="text-center">
                                                        {{ !empty($target['affected_user_id']) && isset($affectedList[$target['affected_user_id']]) ? $affectedList[$target['affected_user_id']] : '' }}
                                                    </td>
                                                    <td>{{ $userList[$target['reforming_user_id']] ?? '' }}
                                                    </td>

                                                    <td class="text-center">{{ $target['action'] }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ Helper::dateTimeFormat($target['date_time']) }}
                                                    </td>
                                                    <td class="text-center">
                                                        {{ $target['operating_system'] }}</td>
                                                    <td class="text-center">{{ $target['browser'] }}
                                                    </td>
                                                    <td class="text-center">{{ $target['ip_address'] }}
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
