@extends('layouts.default')
@section('content')
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">
        @include('layouts.flash')
        <div class="portlet box green">
            <div class="portlet-title">
                <div class="caption">
                    <i class="icon-badge"></i>@lang('english.MEMBER_STATUS')
                </div>
                <div class="actions">
                </div>
            </div>
            <div class="portlet-body">
                <div class="row">
                    <!-- Begin Filter-->
                    {!! Form::open([
                        'role' => 'form',
                        'method' => 'GET',
                        'url' => 'memberStatus',
                        'filter',
                        'id' => 'memberStatusFilter',
                        'class' => 'form-horizontal',
                    ]) !!}

                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="search">@lang('english.SEARCH')</label>
                            <div class="col-md-8">
                                {!! Form::text('fil_search', Request::get('fil_search'), [
                                    'class' => 'form-control tooltips',
                                    'title' => 'Title',
                                    'placeholder' => 'Name',
                                    'list' => 'info',
                                    'autocomplete' => 'off',
                                ]) !!}
                                <datalist id="info">
                                    @if (!$nameArr->isEmpty())
                                        @foreach ($nameArr as $item)
                                            <option value="{{ $item->name }}" />
                                        @endforeach
                                    @endif
                                </datalist>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="control-label col-md-4" for="status">@lang('english.STATUS')</label>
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
                            <button type="submit" class="btn btn-md green btn-outline filter-submit margin-bottom-20">
                                <i class="fa fa-search"></i> @lang('english.FILTER')
                            </button>
                        </div>
                    </div>
                    {!! Form::close() !!}
                    <!-- End Filter -->
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th class="vcenter text-center" width="80">@lang('english.SL_NO')</th>
                                <th class="vcenter text-center">@lang('english.NAME')</th>
                                <th class="vcenter text-center">@lang('english.ORDER')</th>
                                <th class="vcenter text-center">@lang('english.STATUS')</th>
                                @if (Helper::isPermissionExists('memberStatus.edit'))
                                    <th class="td-actions text-center vcenter" width="100">@lang('english.ACTION')</th>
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
                                @foreach ($targetArr as $target)
                                    <tr>
                                        <td class="vcenter text-center">{{ ++$sl }}</td>
                                        <td class="vcenter text-center" width='50%'>{{ $target->name }}</td>
                                        <td class="text-center vcenter" width='10%'>{{ $target->order }}</td>
                                        <td class="text-center vcenter" width='10%'>
                                            @if ($target->status == '1')
                                                <span class="label label-sm label-success">@lang('english.ACTIVE')</span>
                                            @else
                                                <span class="label label-sm label-warning">@lang('english.INACTIVE')</span>
                                            @endif
                                        </td>
                                        @if (Helper::isPermissionExists('memberStatus.edit'))
                                            <td class="text-center vcenter">
                                                <div>
                                                    {{ Form::open(['url' => 'memberStatus/' . $target->id, 'id' => 'delete']) }}
                                                    {{ Form::hidden('_method', 'DELETE') }}
                                                    {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                                                    <a class="btn btn-xs btn-primary tooltips" title="Edit"
                                                        href="{{ URL::to('memberStatus/' . $target->id . '/edit' . Helper::queryPageStr($qpArr)) }}">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                    {{ Form::close() }}
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="vcenter">@lang('english.EMPTY_DATA')</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @include('layouts.paginator')
            </div>
        </div>
    </div>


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
