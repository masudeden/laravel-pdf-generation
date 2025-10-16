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
                            <i class="fa fa-user-lock"></i>@lang('english.ROLE_PERMISSION') (@lang('english.USER') @lang('english.LIST'))
                        </div>
                        <div class="actions">
                            @if (Helper::isPermissionExists('user-permission.save'))
                                <a href="{{ URL::to('user-permission?type=multi-user-role') }}" class="btn btn-default btn-sm"
                                    title="Create Multi User Role Permission">
                                    <i class='fa fa-lock'></i> @lang('english.MULTI_USER_ROLE_PERMISSION')</a>
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body">

                        <div class="row">
                            <div class="table-responsive">
                                <div id="modifyTable">

                                    <table class="table table-hover" id="dataTable">
                                        <thead>
                                            <tr>
                                                <th>{{ trans('english.SL_NO') }}</th>
                                                <th>{{ trans('english.USER_GROUP') }}</th>
                                                <th>{{ trans('english.NAME') }}</th>
                                                <th>{{ trans('english.USERNAME') }}</th>
                                                <th>{{ trans('english.PHOTO') }}</th>
                                                <th>{{ trans('english.MOBILE_NO') }}</th>
                                                <th>{{ trans('english.STATUS') }}</th>
                                                @if (Helper::isPermissionExists('users.getUserInfo') || Helper::isPermissionExists('user-permission.show'))
                                                    <th class='text-center th-action'>{{ trans('english.ACTION') }}</th>
                                                @endif
                                            </tr>
                                        </thead>

                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- User Details Modal --}}
    <div id="userModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userModalShow">

            </div>
        </div>

    </div>

    {{-- User Details Modal --}}
    <div id="permissionDetailsModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="permissionDetailsModalShow">

            </div>
        </div>

    </div>
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
        $(document).ready(function() {





            

        // Initialize DataTable with custom settings
        var table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ url('user-permission') }}", // Ensure this URL is correct
                type: "GET",
                data: function(d) {
                    d.type = 'ajax';
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content') // Include CSRF token
                },

                error: function(xhr, error, code) {
                    console.error('Error fetching data:', error);
                }
            },
            columns: [{
                    data: 'serial', // Use 'serial' instead of 'DT_RowIndex'
                    name: 'serial',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'user_group',
                    name: 'user_group',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'name',
                    name: 'name',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'user_name',
                    name: 'user_name',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'photo',
                    name: 'photo',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'phone_no',
                    name: 'phone_no',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'status',
                    name: 'status',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
            ],
            order: [
                [1, 'asc'] // Set default ordering by the second column (name)
            ],
            language: {
                search: "", // Hide default search label
                lengthMenu: "_MENU_ Records" // Customize the length menu
            },
            paging: true,
            info: true,
            order: false,
        });



            $("#dataTable_filter input[type='search']").attr("placeholder", "Search here...");
            $('#dataTable_filter').append(
                '<img src="{{ asset('public/img/search_icon.png') }}" id="searchIcon" alt="Search Icon" />'
            );



            $(document).on('click', '.get-user-info', function(e) {
                e.preventDefault();
                var userId = $(this).data('id');

                $.ajax({
                    url: "{{ URL::to('users/getUserInfo') }}",
                    type: "POST",
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        user_id: userId,
                    },

                    success: function(response) {
                        $('#userModalShow').html(''); // blank before load.
                        $('#userModalShow').html(response.html); // load here
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        $('#userModalShow').html(
                            '<i class="fa fa-info-sign"></i> Something went wrong, Please try again...'
                        );
                    }
                });

            });

            $(document).on('click', '.get-permission-info', function(e) {
                e.preventDefault();
                var userId = $(this).data('id');

                $.ajax({
                    url: "{{ URL::to('user-permission/') }}" + '/' + userId,
                    type: "GET",
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        user_id: userId,
                    },

                    success: function(response) {
                        $('#permissionDetailsModalShow').html(''); // blank before load.
                        $('#permissionDetailsModalShow').html(response.html); // load here
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        $('#permissionDetailsModalShow').html(
                            '<i class="fa fa-info-sign"></i> Something went wrong, Please try again...'
                        );
                    }
                });

            });


        });
    </script>
@stop
