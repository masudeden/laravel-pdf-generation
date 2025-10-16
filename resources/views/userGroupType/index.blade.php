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
                            <i class="icon-badge"></i>{{ trans('english.USER_GROUP_TYPE') }}
                        </div>
                        <div class="actions">
                            {{-- <a href="{{ URL::to('userGroupType/create') }}" class="btn btn-default btn-sm">
                                <i class="fa fa-plus"></i> {{ trans('english.CREATE_NEW') }} </a> --}}
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="row">
                            <!-- Begin Filter-->

                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ trans('english.SL_NO') }}</th>
                                        <th>{{ trans('english.NAME') }}</th>
                                        <th class="text-center">{{ trans('english.ORDER') }}</th>
                                        @if (Helper::isPermissionExists('userGroupType.edit'))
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

                                                <td class="text-center">{{ $value->order }}</td>
                                                @if (Helper::isPermissionExists('userGroupType.edit'))
                                                    <td class="action-center">
                                                        <div class='text-center'>

                                                            <a class='btn btn-primary btn-xs'
                                                                href="{{ URL::to('userGroupType/' . $value->id . '/edit') }}">
                                                                <i class='fa fa-edit'></i>
                                                            </a>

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
