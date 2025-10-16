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
                            <i class="fa fa-user"></i>User List
                        </div>
                        <div class="actions">
                            @if (Helper::isPermissionExists('users.create'))
                                <a href="{{ URL::to('users/create' . Helper::queryPageStr($qpArr)) }}"
                                    class="btn btn-default btn-sm">
                                    <i class="fa fa-plus"></i> {{ trans('english.CREATE_A_USER') }} </a>
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body">

                        {{ Form::open(['role' => 'form', 'method' => 'GET', 'url' => 'users', 'filter', 'id' => 'userFilter']) }}

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group tooltips" title="Search by Username/Name/Email/Mobile No">
                                    <label class="control-label">{{ trans('english.SEARCH_TEXT') }}</label>
                                    {{ Form::text('search_text', Request::get('search_text'), ['id' => 'userSearchText', 'class' => 'form-control', 'placeholder' => 'Search by Username/Name/Email/Mobile No']) }}
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.USER_GROUP_TYPE') }}</label>
                                    {{ Form::select('user_group_type_id', $groupTypeList, Request::get('user_group_type_id'), ['class' => 'form-control dopdownselect', 'id' => 'userGroupTypeId']) }}
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.USER_GROUP') }}</label>
                                    {{ Form::select('user_group_id', $groupList, Request::get('user_group_id'), ['class' => 'form-control dopdownselect', 'id' => 'userGroupId']) }}
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.CENTER') }}</label>
                                    {{ Form::select('center_id', $centerList, Request::get('center_id'), ['class' => 'form-control dopdownselect', 'id' => 'centerId']) }}
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.BRANCH') }}</label>
                                    {{ Form::select('branch_id', $branchList, Request::get('branch_id'), ['class' => 'form-control dopdownselect', 'id' => 'branchId']) }}
                                </div>
                            </div>
                        </div>
                        <div class="row">

                            {{-- <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.CITY_CORPORATION') }}</label>
                                    {{ Form::select('city_corporation_id', $cityCorporationList, Request::get('city_corporation_id'), ['class' => 'form-control dopdownselect', 'id' => 'cityCorporationId']) }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.POURASHAVA') }}</label>
                                    {{ Form::select('pourashava_id', $pourashavaList, Request::get('pourashava_id'), ['class' => 'form-control dopdownselect', 'id' => 'pourashava_id']) }}
                                </div>
                            </div> --}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.RANGE') }}</label>
                                    {{ Form::select('range_id', $rangeList, Request::get('range_id'), ['class' => 'form-control dopdownselect', 'id' => 'rangeId']) }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.DISTRICT') }}</label>
                                    {{ Form::select('district_id', $districtList, Request::get('district_id'), ['class' => 'form-control dopdownselect', 'id' => 'distrcitId']) }}
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label">{{ trans('english.UPAZILA') }}</label>
                                    {{ Form::select('upazila_id', $upazilaList, Request::get('upazila_id'), ['class' => 'form-control dopdownselect', 'id' => 'upazila_id']) }}
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="control-label" for="status">@lang('english.STATUS')</label>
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

                            <div class="col-md-1">
                                <div class="form-group margin-top-25">
                                    <button type="submit" class="btn btn-md green btn-outline filter-submit">
                                        <i class="fa fa-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                        <div class="row">
                            <div class="table-responsive">
                                <div class="col-md-12">
                                    <table class="table table-striped table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>{{ trans('english.SL_NO') }}</th>
                                                <th>{{ trans('english.USER_GROUP_TYPE') }}</th>
                                                <th>{{ trans('english.USER_GROUP') }}</th>
                                                <th>{{ trans('english.NAME') }}</th>
                                                <th>{{ trans('english.USERNAME') }}</th>
                                                <th class='text-center'>{{ trans('english.PHOTO') }}
                                                </th>
                                                <th class="text-center">{{ trans('english.BRANCH') }}
                                                </th>
                                                {{-- <th class="text-center">{{ trans('english.CENTER') }}
                                                </th> --}}
                                                {{-- <th class="text-center">
                                                    {{ trans('english.CITY_CORPORATION') }}</th>
                                                <th class="text-center">
                                                    {{ trans('english.POURASHAVA') }}</th> --}}
                                                <th class="text-center">
                                                    {{ trans('english.RANGE') }}</th>
                                                <th class="text-center">
                                                    {{ trans('english.DISTRICT') }}</th>
                                                <th class="text-center">{{ trans('english.UPAZILA') }}
                                                </th>
                                                <th class="text-center">
                                                    {{ trans('english.MOBILE_NO') }}</th>
                                                <th class="text-center">
                                                    {{ trans('english.OTP') . ' ' . trans('english.MOBILE_NO') }}</th>
                                                <th>{{ trans('english.STATUS') }}</th>
                                                @if (Helper::isPermissionExists('users.edit') ||
                                                        Helper::isPermissionExists('users.destroy') ||
                                                        Helper::isPermissionExists('users.statusChange') ||
                                                        Helper::isPermissionExists('users.change_pass') ||
                                                        Helper::isPermissionExists('users.getUserInfo') ||
                                                        Helper::isPermissionExists('users.otpMobileNumberSetup') ||
                                                        Helper::isPermissionExists('user-permission.show'))
                                                    <th class='text-center th-action'>
                                                        {{ trans('english.ACTION') }}</th>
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
                                                        <td>{{ $value->userGroupType->name ?? '' }}
                                                        </td>
                                                        <td>{{ $value->userGroup->name ?? '' }}</td>
                                                        <td>{{ (!empty($value->rank->code) ? $value->rank->code : '') . ' ' . $value->full_name }}
                                                        </td>
                                                        <td>{{ $value->username }}</td>
                                                        <td class="text-center">
                                                            @if (isset($value->photo))
                                                                <img width="45" height="45"
                                                                    src="{{ asset($value->photo) }}"
                                                                    alt="{{ $value->full_name }}">
                                                            @else
                                                                <img width="45" height="45"
                                                                    src="{{ URL::to('/') }}/public/img/unknown.png"
                                                                    alt="{{ $value->full_name }}">
                                                            @endif
                                                        </td>
                                                        <td>{{ !empty($value->branch) ? $value->branch->name . ' (' . $value->branch->code . ')' : '' }}
                                                        </td>
                                                        {{-- <td>{{ !empty($value->center) ? $value->center->name . ' (' . $value->center->code . ')' : '' }}
                                                        </td> --}}
                                                        {{-- <td>{{ !empty($value->cityCorporation) ? $value->cityCorporation->name . ' (' . $value->cityCorporation->code . ')' : '' }}
                                                        </td>
                                                        <td>{{ !empty($value->pourashava) ? $value->pourashava->name : '' }}
                                                        </td> --}}
                                                        <td>{{ !empty($value->range) ? $value->range->name : '' }}
                                                        </td>
                                                        <td>{{ !empty($value->district) ? $value->district->name . ' (' . $value->district->geo_code . ')' : '' }}
                                                        </td>
                                                        <td>{{ !empty($value->upazila) ? $value->upazila->name . ' (' . $value->upazila->geo_code . ')' : '' }}
                                                        </td>
                                                        <td>{{ $value->phone_no }}</td>
                                                        <td>{{ $value->otp_mobile_number ?? '' }}</td>

                                                        <td class="text-center">
                                                            @if ($value->status == '1')
                                                                <span class="label label-success">@lang('english.ACTIVE')</span>
                                                            @else
                                                                <span class="label label-warning">@lang('english.INACTIVE')</span>
                                                            @endif
                                                        </td>
                                                        @if (Helper::isPermissionExists('users.edit') ||
                                                                Helper::isPermissionExists('users.destroy') ||
                                                                Helper::isPermissionExists('users.statusChange') ||
                                                                Helper::isPermissionExists('users.change_pass') ||
                                                                Helper::isPermissionExists('users.getUserInfo') ||
                                                                Helper::isPermissionExists('users.otpMobileNumberSetup') ||
                                                                Helper::isPermissionExists('user-permission.show'))
                                                            <td class="action-center r td-action">
                                                                <div class="text-center user-action">
                                                                    {{ Form::open(['url' => 'users/' . $value->id, 'id' => 'delete']) }}
                                                                    {{ Form::hidden('_method', 'DELETE') }}
                                                                    {!! Form::hidden('filter', Helper::queryPageStr($qpArr)) !!}

                                                                    <?php
                                                                    $dd = Request::query();
                                                                    if (!empty($dd)) {
                                                                        $param = '';
                                                                        $sn = 1;

                                                                        foreach ($dd as $key => $item) {
                                                                            if ($sn === 1) {
                                                                                $param .= $key . '=' . $item;
                                                                            } else {
                                                                                $param .= '&' . $key . '=' . $item;
                                                                            }
                                                                            $sn++;
                                                                        } //foreach
                                                                    }
                                                                    ?>
                                                                    @if (Helper::isPermissionExists('users.getUserInfo'))
                                                                        <a class="tooltips get-user-info mb-1"
                                                                            data-toggle="modal" data-target="#userModal"
                                                                            data-id="{{ $value->id }}" href="#userModal"
                                                                            title="{{ trans('english.DETAILS') }}"
                                                                            data-container="body" data-trigger="hover"
                                                                            data-placement="top">
                                                                            <span class="btn btn-success btn-xs">
                                                                                <i class='fa fa-user'></i>&nbsp;
                                                                            </span>
                                                                        </a>
                                                                    @endif


                                                                    @if ($value->user_group_id != 1 || Auth::user()->user_group_id == 1)
                                                                        @if ($value->user_group_id != 10 || Auth::user()->user_group_id == 1 || Auth::user()->user_group_id == 10)
                                                                            @if (Helper::isPermissionExists('users.otpMobileNumberSetup'))
                                                                                <a class="tooltips otp-mobile-number-setup mb-1"
                                                                                    data-toggle="modal"
                                                                                    data-target="#userOtpSetupModal"
                                                                                    data-id="{{ $value->id }}"
                                                                                    href="#userOtpSetupModal"
                                                                                    title="Setup OTP Mobile number"
                                                                                    data-container="body"
                                                                                    data-trigger="hover"
                                                                                    data-placement="top">
                                                                                    <span class="btn btn-success btn-xs">
                                                                                        <i class='fa fa-mobile-alt'
                                                                                            style="margin-right: -3px;"></i>&nbsp;
                                                                                    </span>
                                                                                </a>
                                                                            @endif

                                                                            @if (Helper::isPermissionExists('users.edit'))
                                                                                <a class='btn btn-primary btn-xs tooltips'
                                                                                    href="{{ URL::to('users/' . $value->id . '/edit' . Helper::queryPageStr($qpArr)) }}"
                                                                                    title="Edit User"
                                                                                    data-container="body"
                                                                                    data-trigger="hover"
                                                                                    data-placement="top">
                                                                                    <i class='fa fa-edit'></i>
                                                                                </a>
                                                                            @endif

                                                                            @if (Helper::isPermissionExists('users.change_pass'))
                                                                                <a class="tooltips"
                                                                                    href="{{ URL::to('users/cp/' . $value->id) }}@if (isset($param)) {{ '/' . $param }} @endif"
                                                                                    data-original-title="Change Password">
                                                                                    <span class="btn btn-success btn-xs">
                                                                                        <i class="fa fa-key"></i>
                                                                                    </span>
                                                                                </a>
                                                                            @endif

                                                                            @if (Helper::isPermissionExists('users.statusChange'))
                                                                                <a class='btn btn-info btn-xs tooltips'
                                                                                    href="{{ URL::to('users/activate/' . $value->id) }}@if (isset($param)) {{ '/' . $param }} @endif"
                                                                                    data-rel="tooltip"
                                                                                    title="@if ($value->status == '1') Click here for Inactivate @else Click here for Activate @endif"
                                                                                    data-container="body"
                                                                                    data-trigger="hover"
                                                                                    data-placement="top">
                                                                                    @if ($value->status == '1')
                                                                                        <i class='fas fa-times'></i>
                                                                                    @else
                                                                                        <i class='fa fa-check-circle'></i>
                                                                                    @endif
                                                                                </a>
                                                                            @endif
                                                                        @endif



                                                                        {{-- can not delete self id --}}
                                                                        @if (Auth::user()->user_group_id != $value->user_group_id)
                                                                            @if ($value->user_group_id != 10 || Auth::user()->user_group_id == 1 || Auth::user()->user_group_id == 10)
                                                                                @if (Helper::isPermissionExists('users.destroy'))
                                                                                    <button
                                                                                        class="btn btn-danger btn-xs tooltips"
                                                                                        type="submit" title="Delete"
                                                                                        data-placement="top"
                                                                                        data-rel="tooltip"
                                                                                        data-original-title="Delete">
                                                                                        <i class='fa fa-trash'></i>
                                                                                    </button>
                                                                                @endif
                                                                            @endif
                                                                        @endif

                                                                        @if (Helper::isPermissionExists('user-permission.show'))
                                                                            <a class='btn btn-primary btn-xs tooltips'
                                                                                href="{{ URL::to('user-permission/' . $value->id) }}"
                                                                                title="Update User Role Permission"
                                                                                data-container="body" data-trigger="hover"
                                                                                data-placement="top">
                                                                                <i class='fa fa-lock'></i>
                                                                            </a>
                                                                        @endif
                                                                    @endif

                                                                    {{ Form::close() }}
                                                                </div>
                                                            </td>
                                                        @endif
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="20">
                                                        {{ trans('english.EMPTY_DATA') }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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

    {{-- User Details Modal --}}
    <div id="userModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userModalShow">

            </div>
        </div>

    </div>

    {{-- User OTP Setup Modal --}}
    <div id="userOtpSetupModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="userOtpSetupModalShow">

            </div>
        </div>

    </div>


    <script type="text/javascript">
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-top-right",
            onclick: null
        };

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
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] +
                                '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON
                            .heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    App.unblockUI();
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

        $(document).on('click', '.otp-mobile-number-setup', function(e) {
            e.preventDefault();
            var userId = $(this).data('id');

            $.ajax({
                url: "{{ URL::to('users/otp-mobile-number-setup') }}",
                type: "POST",
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    user_id: userId,
                },

                success: function(response) {
                    $('#userOtpSetupModalShow').html(''); // blank before load.
                    $('#userOtpSetupModalShow').html(response.html); // load here
                },
                error: function(jqXhr, ajaxOptions, thrownError) {
                    if (jqXhr.status == 400) {
                        var errorsHtml = '';
                        var errors = jqXhr.responseJSON.message;
                        $.each(errors, function(key, value) {
                            errorsHtml += '<li>' + value[0] +
                                '</li>';
                        });
                        toastr.error(errorsHtml, jqXhr.responseJSON
                            .heading,
                            options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, '',
                            options);
                    } else {
                        toastr.error('Error', 'Something went wrong',
                            options);
                    }
                    App.unblockUI();
                }
            });

        });
    </script>
@stop
