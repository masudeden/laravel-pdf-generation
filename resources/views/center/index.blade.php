@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        @include('includes.flash')
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-badge"></i>{{ trans('english.CENTER') }}
                        </div>
                        <div class="actions">
                            @if (Helper::isPermissionExists('center.create'))
                                <a href="{{ URL::to('center/create' . Helper::queryPageStr($qpArr)) }}"
                                    class="btn btn-default btn-sm">
                                    <i class="fa fa-plus"></i> {{ trans('english.CREATE_NEW') }} </a>
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="row">
                            <!-- Begin Filter-->

                            {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'center', 'filter']) }}
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="search">@lang('english.SEARCH'): </label>
                                        <div class="col-md-8">
                                            {!! Form::text('fil_search', Request::get('fil_search'), [
                                                'class' => 'form-control tooltips',
                                                'title' => 'Search with Name / Code',
                                                'placeholder' => 'Name/Code',
                                                'list' => 'info',
                                                'autocomplete' => 'off',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.DIVISION') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::select('division_id', $divisionList, Request::get('division_id'), ['class' => 'form-control dopdownselect', 'id' => 'divisionId']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.DISTRICT') }}
                                            :</label>
                                        <div class="col-md-8">
                                            {{ Form::select('district_id', $districtList, Request::get('district_id'), ['class' => 'form-control dopdownselect', 'id' => 'districtId']) }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row margin-top-10">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="col-md-4 control-label">{{ trans('english.UPAZILA') }}
                                        </label>
                                        <div class="col-md-8">
                                            {{ Form::select('upazila_id', $upazilaList, Request::get('upazila_id'), ['class' => 'form-control dopdownselect', 'id' => 'upazilaId']) }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-4" for="status">@lang('english.STATUS'): </label>
                                        <div class="col-md-8">
                                            {!! Form::select(
                                                'status',
                                                ['' => __('english.SELECT_STATUS'), '1' => __('english.ACTIVE'), '2' => __('english.INACTIVE')],
                                                Request::get('status'),
                                                [
                                                    'class' => 'form-control dopdownselect',
                                                    'id' => 'status',
                                                ],
                                            ) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form">
                                        <button type="submit"
                                            class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                                            <i class="fa fa-search"></i> @lang('english.FILTER')
                                        </button>
                                    </div>
                                </div>
                            </div>
                            {{ Form::close() }}
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ trans('english.SL_NO') }}</th>
                                        <th class="text-center">{{ trans('english.NAME') }}</th>
                                        <th class="text-center">{{ trans('english.CODE') }}</th>
                                        <th class="text-center">{{ trans('english.UPAZILA') }}</th>
                                        <th class="text-center">{{ trans('english.DISTRICT') }}</th>
                                        <th class="text-center">{{ trans('english.DIVISION') }}</th>
                                        <th class="text-center">{{ trans('english.ORDER') }}</th>
                                        <th class="text-center">{{ trans('english.STATUS') }}</th>
                                        @if (Helper::isPermissionExists('center.getCenterInfo') ||
                                                Helper::isPermissionExists('center.edit') ||
                                                Helper::isPermissionExists('center.destroy'))
                                            <th class='text-center'>{{ trans('english.ACTION') }}</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (!$targetArr->isEmpty())
                                        <?php
                                        $page = Request::get('page');
                                        $page = empty($page) ? 1 : $page;
                                        $sl = ($page - 1) * Session::get('paginatorCount');
                                        ?>
                                        @foreach ($targetArr as $value)
                                            <tr class="contain-center">
                                                <td>{{ ++$sl }}</td>
                                                <td class='text-center'>{{ $value->name }}</td>
                                                <td class='text-center'>{{ $value->code }}</td>
                                                <td class='text-center'>{{ $value->upazila->name ?? '' }}</td>
                                                <td class='text-center'>{{ $value->upazila->district->name ?? '' }}</td>
                                                <td class='text-center'>
                                                    {{ $value->upazila->district->range->division->name ?? '' }}</td>
                                                <td class="text-center">{{ $value->order }}</td>
                                                <td class="text-center">
                                                    @if ($value->status == '1')
                                                        <span class="label label-success">@lang('english.ACTIVE')</span>
                                                    @else
                                                        <span class="label label-warning">@lang('english.INACTIVE')</span>
                                                    @endif
                                                </td>
                                                @if (Helper::isPermissionExists('center.getCenterInfo') ||
                                                        Helper::isPermissionExists('center.edit') ||
                                                        Helper::isPermissionExists('center.destroy'))
                                                    <td class="action-center">
                                                        <div class='text-center'>
                                                            {{ Form::open(['route' => ['center.destroy', $value->id], 'method' => 'DELETE', 'id' => 'delete']) }}
                                                            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                                                            @if (Helper::isPermissionExists('center.getCenterInfo'))
                                                                <a class="tooltips get-center-info mb-1" data-toggle="modal"
                                                                    data-target="#centerModal"
                                                                    data-id="{{ $value->id }}" href="#centerModal"
                                                                    title="{{ trans('english.DETAILS') }}"
                                                                    data-container="body" data-trigger="hover"
                                                                    data-placement="top">
                                                                    <span class="btn btn-success btn-xs">
                                                                        <i class="fas fa-info"></i>&nbsp;
                                                                    </span>
                                                                </a>
                                                            @endif
                                                            @if (Helper::isPermissionExists('center.edit'))
                                                                <a class='btn btn-primary btn-xs'
                                                                    href="{{ URL::to('center/' . $value->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                                    <i class='fa fa-edit'></i>
                                                                </a>
                                                            @endif
                                                            @if (Helper::isPermissionExists('center.destroy'))
                                                                <button class="btn btn-danger btn-xs" type="submit"
                                                                    data-placement="top" data-rel="tooltip"
                                                                    data-original-title="Delete">
                                                                    <i class='fa fa-trash'></i>
                                                                </button>
                                                            @endif
                                                            {{ Form::close() }}
                                                        </div>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="10">{{ trans('english.EMPTY_DATA') }}</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>

                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                @include('layouts.paginator')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Center Details Modal --}}
    <div id="centerModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="centerModalShow">

            </div>
        </div>

    </div>
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
        $(document).on('click', '.get-center-info', function(e) {
            e.preventDefault();
            var centerId = $(this).data('id');
            $.ajax({
                url: "{{ URL::to('center/getCenterInfo') }}",
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    center_id: centerId,
                },

                success: function(response) {
                    $('#centerModalShow').html(''); // blank before load.
                    $('#centerModalShow').html(response.html); // load here
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value + '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON.heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                }
            });

        });
        $(document).on("submit", '#delete', function(e) {
            //This function use for sweetalert confirm message
            e.preventDefault();
            var form = this;
            swal({
                    title: 'Are you sure you want to Delete?',
                    text: '',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes, delete",
                    closeOnConfirm: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        toastr.info("Loading...", "Please Wait.", {
                            "closeButton": true
                        });
                        form.submit();
                    } else {
                        //swal(sa_popupTitleCancel, sa_popupMessageCancel, "error");

                    }
                });
        });
    </script>
@stop
