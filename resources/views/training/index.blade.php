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
                            <i class="icon-badge"></i>{{ trans('english.TRAINING') }}
                        </div>
                        <div class="actions">
                            @if (Helper::isPermissionExists('training.create'))
                                <a href="{{ URL::to('training/create' . Helper::queryPageStr($qpArr)) }}"
                                    class="btn btn-default btn-sm">
                                    <i class="fa fa-plus"></i> {{ trans('english.CREATE_NEW') }} </a>
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body">
                        <!-- Begin Filter-->
                        {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'training', 'filter']) }}
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="search">@lang('english.SEARCH'): </label>
                                    <div class="col-md-9">
                                        {!! Form::text('fil_search', Request::get('fil_search'), [
                                            'class' => 'form-control tooltips',
                                            'title' => 'Search with Title/Code',
                                            'placeholder' => 'Title/Code',
                                            'list' => 'info',
                                            'autocomplete' => 'off',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-5 control-label">{{ trans('english.TRAINING_TYPE') }}
                                        :</label>
                                    <div class="col-md-7">
                                        {{ Form::select('training_type_id', $triningTypeList, Request::get('training_type_id'), ['class' => 'form-control dopdownselect', 'id' => 'trainingTypeId']) }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-md-6 control-label">{{ trans('english.TRAINING_CATEGORY') }}
                                        :</label>
                                    <div class="col-md-6">
                                        {{ Form::select('training_category_id', $triningCategoryList, Request::get('training_category_id'), ['class' => 'form-control dopdownselect', 'id' => 'trainingCategoryId']) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row margin-top-10">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="control-label col-md-3" for="status">@lang('english.STATUS'): </label>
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

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th class="text-center">{{ trans('english.SL_NO') }}</th>
                                        <th class="text-center">{{ trans('english.TYPE') }}</th>
                                        <th class="text-center">{{ trans('english.CATEGORY') }}
                                        </th>
                                        <th class="text-center">{{ trans('english.TITLE') }}
                                        </th>
                                        <th class="text-center">{{ trans('english.CODE') }}</th>
                                        <th class="text-center">@lang('english.TITLE') @lang('english.AND')
                                            @lang('english.CODE')</th>
                                        <th class="text-center">{{ trans('english.DURATION') }}</th>
                                        <th class="text-center">{{ trans('english.SPECIALIZATION') }}
                                        </th>
                                        <th class="text-center">
                                            {{ trans('english.DETAIL_INFORMATION') }}
                                        </th>
                                        <th class="text-center">{{ trans('english.PREREQUISITES') }}
                                        </th>
                                        <th class="text-center">{{ trans('english.ORDER') }}</th>
                                        <th class="text-center">{{ trans('english.STATUS') }}</th>
                                        @if (Helper::isPermissionExists('training.edit') || Helper::isPermissionExists('training.destroy'))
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
                                                <td>{{ Helper::trainingTypeArr($value->training_type_id) }}
                                                </td>
                                                <td>{{ optional($value->trainingCategory)->name }}</td>
                                                <td>{{ $value->training_title }}</td>
                                                <td>{{ $value->code }}</td>
                                                
                                                @php
                                                    $trainingCatCode = $value->trainingCategory
                                                        ? $value->trainingCategory->code
                                                        : '';
                                                    $code = '';
                                                    if (!empty($trainingCatCode) && !empty($value->code)) {
                                                        $code = ' (' . $trainingCatCode . '.' . $value->code . ')';
                                                    }
                                                @endphp

                                                <td>{{ $value->training_title . $code }}
                                                </td>
                                                <td>{{ $value->duration }}</td>
                                                <td>{{ $value->specialization }}</td>
                                                <td>{{ $value->detail_information }}</td>
                                                <td>{{ $value->prerequisites }}</td>
                                                <td class="text-center">{{ $value->order }}</td>
                                                <td class="text-center">
                                                    @if ($value->status == '1')
                                                        <span class="label label-success">@lang('english.ACTIVE')</span>
                                                    @else
                                                        <span class="label label-warning">@lang('english.INACTIVE')</span>
                                                    @endif
                                                </td>
                                                @if (Helper::isPermissionExists('training.edit') || Helper::isPermissionExists('training.destroy'))
                                                    <td class="action-center">
                                                        <div class='text-center'>
                                                            {{ Form::open(['route' => ['training.destroy', $value->id], 'method' => 'DELETE', 'id' => 'delete']) }}
                                                            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}
                                                            @if (Helper::isPermissionExists('training.edit'))
                                                                <a class='btn btn-primary btn-xs'
                                                                    href="{{ URL::to('training/' . $value->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                                    <i class='fa fa-edit'></i>
                                                                </a>
                                                            @endif
                                                            @if (Helper::isPermissionExists('training.destroy'))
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
                                            <td colspan="12">{{ trans('english.EMPTY_DATA') }}</td>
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
