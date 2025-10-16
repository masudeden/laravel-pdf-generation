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
                            <i class="icon-badge"></i>{{ trans('english.TRAINING_YEAR') }}
                        </div>
                        <div class="actions">
                            {{-- @if (Helper::isPermissionExists('training-year.create')) --}}
                                <a href="{{ URL::to('training-year/create' . Helper::queryPageStr($qpArr)) }}"
                                    class="btn btn-default btn-sm">
                                    <i class="fa fa-plus"></i> {{ trans('english.CREATE_NEW') }} </a>
                            {{-- @endif --}}
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="row">
                            <!-- Begin Filter-->

                            {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'training-year', 'filter']) }}
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-3" for="search">@lang('english.SEARCH'): </label>
                                        <div class="col-md-9">
                                            {!! Form::text('fil_search', Request::get('fil_search'), [
                                                'class' => 'form-control tooltips',
                                                'title' => 'Search with Title',
                                                'placeholder' => 'Name',
                                                'list' => 'info',
                                                'autocomplete' => 'off',
                                            ]) !!}
                                        </div>
                                    </div>
                                </div>
                               <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="control-label col-md-3" for="status">@lang('english.STATUS'): </label>
                                        <div class="col-md-9">
                                            {!! Form::select(
                                                'status',
                                                ['' => __('english.SELECT_STATUS'), '1' => __('english.ACTIVE'), '0' => __('english.INACTIVE')],
                                                Request::get('status'),
                                                [
                                                    'class' => 'form-control dropdownselect',
                                                    'id' => 'status',
                                                ]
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
                                        <th>{{ trans('english.TITLE') }}</th>
                                        <th class='text-center'>{{ trans('english.START_DATE') }}</th>
                                        <th class="text-center">{{ trans('english.END_DATE') }}</th>
                                        <th class="text-center">{{ trans('english.STATUS') }}</th>
                                        @if (Helper::isPermissionExists('training-category.edit') || Helper::isPermissionExists('training-category.destroy'))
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
                                                <td>{{ $loop->index+1 }}</td>
                                                <td>{{ $value->title }}</td>
                                                <td class='text-center'>{{ $value->start_date }}</td>
                                                <td class="text-center">{{ $value->end_date }}</td>
                                                <td class="text-center">
                                                    @if ($value->status == '1')
                                                        <span class="label label-success">@lang('english.ACTIVE')</span>
                                                    @elseif($value->status == '2')
                                                        <span class="label label-warning">@lang('english.CLOSED')</span>

                                                    @else
                                                             <span class="label label-primary">@lang('english.INACTIVE')</span>
                                                    @endif
                                                </td>
                                                {{-- @if (Helper::isPermissionExists('training-year.edit') || Helper::isPermissionExists('training-year.destroy')) --}}
                                                    <td class="action-center ">
                                                        <div class="text-center">

                                                            {{ Form::open(['route' => ['training-year.destroy', $value->id], 'method' => 'DELETE', 'id' => 'delete']) }}
                                                            {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                                                            
                                                                 @php
                                                                    if ($value->status == '0') {
                                                                        $icon = 'play';
                                                                        $title = __('english.ACTIVATE_THIS_TRAINING_YEAR');
                                                                        $actionTitle = __('english.YES_ACTIVATE');
                                                                        $status = 1;
                                                                    } elseif ($value->status == '1') {
                                                                        $icon = 'stop';
                                                                        $title = __('english.CLOSE_THIS_TRAINING_YEAR');
                                                                        $actionTitle = __('english.YES_CLOSE');
                                                                        $status = 2;
                                                                    }
                                                                    //                                    elseif ($target->status == '2') {
                                                                    //                                        $icon = 'fast-forward';
                                                                    //                                        $title = __('label.REACTIVATE_THIS_COURSE');
                                                                    //                                        $actionTitle = __('label.YES_REACTIVATE');
                                                                    //                                        $status = 1;
                                                                    //                                    }
                                                                 @endphp
                                                                @if ($value->status < '2')
                                                                    <button class="btn btn-xs btn-success change-status tooltips"
                                                                        title="{!! $title !!}" type="button" data-placement="top"
                                                                        data-rel="tooltip" data-id="{!! $value->id !!}"
                                                                        data-status="{!! $status !!}"
                                                                        data-original-title="{!! $title !!}"
                                                                        data-action="{!! $actionTitle !!}">
                                                                        <i class="fa fa-{!! $icon !!}"></i>
                                                                    </button>
                                                                @endif
                                                            {{-- @if (Helper::isPermissionExists('training-year.edit')) --}}
                                                                <a class='btn btn-primary btn-xs tooltips'
                                                                    href="{{ URL::to('training-year/' . $value->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                                    <i class='fa fa-edit'></i>
                                                                </a>
                                                            {{-- @endif --}}
                                                            {{-- @if ( Helper::isPermissionExists('training-year.destroy')) --}}
                                                                <button class="btn btn-danger btn-xs tooltips" type="submit"
                                                                    data-placement="top" data-rel="tooltip"
                                                                    data-original-title="Delete">
                                                                    <i class='fa fa-trash'></i>
                                                                </button>
                                                            {{-- @endif --}}
                                                            {{ Form::close() }}
                                                        </div>
                                                    </td>
                                                {{-- @endif --}}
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

         $(document).on('click', '.change-status', function(e) {
                e.preventDefault();
                $(this).blur();
                var id = $(this).data('id');
                var status = $(this).data('status');
                var actionTitle = $(this).data('action');
                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null,
                };

                swal({
                    
                    title: 'Are you sure?',
                    type: 'warning',
                    text:$(this).data('original-title')+' ?',
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: actionTitle,
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ route('training-year.changeStatus') }}",
                            type: "POST",
                            datatype: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            data: {
                                id: id,
                                status: status,
                            },

                            success: function(res) {
                                toastr.success(res.message, 'Success', options);
                                setTimeout(location.reload.bind(location), 1000);
                            },

                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON.message;
                                    $.each(errors, function(key, value) {
                                        errorsHtml += '<li>' + value + '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr.responseJSON.heading,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, '', options);
                                } else {
                                    toastr.error('Error', 'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                            }
                        });
                    }
                });
            });
    </script>
@stop
