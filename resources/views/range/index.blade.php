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
                            <i class="icon-badge"></i>{{ trans('english.RANGE') }}
                        </div>
                        <div class="actions">
                            @if (Helper::isPermissionExists('range.create'))
                                <a href="{{ URL::to('range/create' . Helper::queryPageStr($qpArr)) }}"
                                    class="btn btn-default btn-sm">
                                    <i class="fa fa-plus"></i> {{ trans('english.CREATE_NEW') }} </a>
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="row">
                            <!-- Begin Filter-->

                            {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'range', 'filter']) }}
                            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-3" for="search">@lang('english.SEARCH')</label>
                                        <div class="col-md-9">
                                            {!! Form::text('fil_search', Request::get('fil_search'), [
                                                'class' => 'form-control tooltips',
                                                'title' => 'Search with Name / Name (Bn)',
                                                'placeholder' => 'Name Name / Name (Bn)',
                                                'list' => 'info',
                                                'autocomplete' => 'off',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-3" for="status">@lang('english.STATUS')</label>
                                        <div class="col-md-9">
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
                                        <th>{{ trans('english.NAME') }}</th>
                                        <th>{{ trans('english.NAME_BN') }}</th>
                                        <th>{{ trans('english.DIVISION') }}</th>
                                        <th class="text-center">{{ trans('english.ORDER') }}</th>
                                        <th class="text-center">{{ trans('english.STATUS') }}</th>
                                        @if (Helper::isPermissionExists('range.edit') || Helper::isPermissionExists('range.destroy'))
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
                                                <td>{{ $value->name }}</td>
                                                <td>{{ $value->name_bn ?? '' }}</td>
                                                <td>{{ $value->division->name ?? null }}</td>
                                                <td class="text-center">{{ $value->order }}</td>
                                                <td class="text-center">
                                                    @if ($value->status == '1')
                                                        <span class="label label-success">@lang('english.ACTIVE')</span>
                                                    @else
                                                        <span class="label label-warning">@lang('english.INACTIVE')</span>
                                                    @endif
                                                </td>
                                                @if (Helper::isPermissionExists('range.edit') || Helper::isPermissionExists('range.destroy'))
                                                    <td class="action-center">
                                                        <div class='text-center'>
                                                            {{ Form::open(['route' => ['range.destroy', $value->id], 'method' => 'DELETE', 'id' => 'delete']) }}
                                                            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                                                            @if (Helper::isPermissionExists('range.edit'))
                                                                <a class='btn btn-primary btn-xs'
                                                                    href="{{ URL::to('range/' . $value->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                                    <i class='fa fa-edit'></i>
                                                                </a>
                                                            @endif
                                                            @if (Helper::isPermissionExists('range.destroy'))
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
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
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
