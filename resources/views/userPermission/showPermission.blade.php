@extends('layouts.default')
@section('content')

    <div class="page-content">
        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="fa fa-user-lock"></i> @lang('english.USER') @lang('english.ROLE_PERMISSION')
                        </div>
                        <div class="actions">
                            <button type="button" class="btn btn-md purple-studio go-back-btn" onclick="history.back()">
                                <i class="fa fa-arrow-left"></i> @lang('english.CLICK_HERE_TO_GO_BACK')
                            </button> &nbsp;
                            @if (Helper::isPermissionExists('user-permission.save'))
                                <a href="{{ URL::to('user-permission?type=multi-user-role') }}"
                                    class="btn btn-default btn-sm" title="Create Multi User Role Permission">
                                    <i class='fa fa-lock'></i> @lang('english.MULTI_USER_ROLE_PERMISSION')</a>
                            @endif
                        </div>
                    </div>
                    <div class="portlet-body form">
                        <div class="permission-container">
                            <div class="form-group">
                                <label>
                                    @if (Helper::isPermissionExists('user-permission.save'))
                                        @lang('english.EDIT')
                                    @endif
                                    @lang('english.PERMISSION_OF'):
                                </label>
                                <span>
                                    <strong>{{ $userInfo->full_name }} ({{ $userInfo->userGroup->name }})</strong>
                                </span>
                            </div>
                            <form id="permissionForm" method="POST">
                                @csrf
                                <input type="hidden" name="permissions" id="permissions">
                                <input type="hidden" name="user_id" value="{{ $userInfo->id }}" id="userId">
                                {{-- @if (Helper::isPermissionExists('user-permission.save')) --}}
                                    <div class="form-group">
                                        <div class="custom-checkbox">
                                            <input type="checkbox" id="grant-all">
                                            <label for="grant-all" id="grant-all-label">
                                                Grant All Permission
                                            </label>
                                        </div>
                                    </div>
                                {{-- @endif --}}
                                <div class="row">
                                    @foreach ($permissionList as $permission)
                                        @php
                                            $totalModules = 0;
                                            $assignedModules = 0;

                                            foreach ($permission['children'] as $child) {
                                                if (isset($child['actions'])) {
                                                    foreach ($child['actions'] as $action) {
                                                        $totalModules++;
                                                        if (in_array($action['value'], $assignedPermissions)) {
                                                            $assignedModules++;
                                                        }
                                                    }
                                                } else {
                                                    $values = explode(',', $child['value']);
                                                    $totalModules += 1; // Count as 1 for grouped permissions
                                                    $assignedModules += count(
                                                        array_intersect($values, $assignedPermissions),
                                                    );
                                                }
                                            }
                                        @endphp
                                        <div class="col-md-4">
                                            <div class="panel panel-default">
                                                <div class="panel-heading">
                                                    <h4 class="panel-title">
                                                        <a href="javascript:void(0);" class="collapsed"
                                                            data-toggle="collapse"
                                                            data-target="#{{ strtolower(str_replace(' ', '_', $permission['root'])) }}">
                                                            {{ $permission['root'] }}
                                                            <span class="meta-text permission-count"
                                                                data-total="{{ $totalModules }}"
                                                                data-assigned="{{ $assignedModules }}">
                                                                ({{ $assignedModules }} of {{ $totalModules }})
                                                            </span>
                                                        </a>
                                                    </h4>
                                                </div>
                                                <div id="{{ strtolower(str_replace(' ', '_', $permission['root'])) }}"
                                                    class="panel-collapse collapse">
                                                    <ul class="checkbox-list">
                                                        @foreach ($permission['children'] as $child)
                                                            @if (isset($child['actions']))
                                                                <li class="parent-item">
                                                                    <label>
                                                                        <i class="fa fa-plus toggle-icon"></i>
                                                                        {{ $child['text'] }}
                                                                    </label>
                                                                    <ul class="child-actions">
                                                                        @foreach ($child['actions'] as $action)
                                                                            @php
                                                                                $values = explode(
                                                                                    ',',
                                                                                    $action['value'],
                                                                                );
                                                                            @endphp

                                                                            <li>

                                                                                <div class="custom-checkbox">
                                                                                    <input type="checkbox"
                                                                                        name="permissions[]"
                                                                                        id="custom-permission-{{ $action['value'] }}"
                                                                                        value="{{ $action['value'] }}"
                                                                                        {{-- {{ in_array($action['value'], $assignedPermissions) ? 'checked' : '' }} --}}
                                                                                        {{ // Check if any of the values in the array match the values in $values
                                                                                            is_string($action['value']) &&
                                                                                            !empty(array_intersect(['user-permission.index', 'user-permission.show', 'user-permission.save'], $values)) &&
                                                                                            $userInfo->user_group_id == 1
                                                                                                ? 'checked disabled'
                                                                                                : (is_array($assignedPermissions) && in_array($action['value'], $assignedPermissions)
                                                                                                    ? 'checked'
                                                                                                    : '') }}>
                                                                                    <label
                                                                                        for="custom-permission-{{ $action['value'] }}">
                                                                                        {{ $action['name'] }}
                                                                                    </label>
                                                                                </div>

                                                                                <!-- Add a hidden input for the disabled checkbox ('user-permission.index', 'user-permission.show', 'user-permission.save') -->
                                                                                @if (
                                                                                    !empty(array_intersect(['user-permission.index', 'user-permission.show', 'user-permission.save'], $values)) &&
                                                                                        $userInfo->user_group_id == 1)
                                                                                    <input type="hidden"
                                                                                        name="permissions[]"
                                                                                        value="{{ $action['value'] }}">
                                                                                @endif

                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                </li>
                                                            @else
                                                                @php
                                                                    $values = explode(',', $child['value']);
                                                                @endphp

                                                                <li>
                                                                    <div class="custom-checkbox">
                                                                        <input type="checkbox" name="permissions[]"
                                                                            value="{{ $child['value'] }}"
                                                                            id="custom-permission-{{ $child['value'] }}"
                                                                            {{ // Check if 'dashboard' is part of the value (split by comma if needed)
                                                                                is_string($child['value']) && !empty(array_intersect(['dashboard'], $values))
                                                                                    ? 'checked disabled'
                                                                                    : (is_array($assignedPermissions) && in_array($child['value'], $assignedPermissions)
                                                                                        ? 'checked'
                                                                                        : '') }}>
                                                                        <label
                                                                            for="custom-permission-{{ $child['value'] }}">
                                                                            {{ $child['name'] }}
                                                                        </label>
                                                                    </div>

                                                                    <!-- Add a hidden input for the disabled checkbox (dashboard) -->
                                                                    @if (!empty(array_intersect(['dashboard'], $values)))
                                                                        <input type="hidden" name="permissions[]"
                                                                            value="{{ $child['value'] }}">
                                                                    @endif

                                                                </li>
                                                            @endif
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </form>
                            <div class="form-actions">
                                <div class="row">
                                    <div class="col-md-offset-5 col-md-6">
                                        {{-- @if (Helper::isPermissionExists('user-permission.save')) --}}
                                            <button type="button" class="btn btn-circle green"
                                                id="updateUserPermission"><i class='fa fa-check'></i> {{ trans('english.UPDATE') }}</button>
                                            <a href="{{ URL::to('user-permission') }}">
                                                <button type="button"
                                                    class="btn btn-circle grey-salsa btn-outline">{{ trans('english.CANCEL') }}</button>
                                            </a>
                                        {{-- @endif --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
        $(document).ready(function() {
            // Toggle visibility of child actions
            $('.parent-item > label').on('click', function() {
                var $parent = $(this).closest('.parent-item');
                $parent.toggleClass('show');

                var $icon = $parent.find('.toggle-icon');
                if ($parent.hasClass('show')) {
                    $icon.removeClass('fa-plus').addClass('fa-minus');
                    $parent.find('.child-actions').slideDown();
                } else {
                    $icon.removeClass('fa-minus').addClass('fa-plus');
                    $parent.find('.child-actions').slideUp();
                }
            });

            // Update the permission count
            function updatePermissionCount() {
                $('.permission-count').each(function() {
                    var totalModules = $(this).data('total');
                    var assignedModules = $(this).data('assigned');

                    // Calculate the number of checked permissions for each root permission
                    var checkedModules = 0;
                    $(this).closest('.panel').find('input[type="checkbox"]:checked').each(function() {
                        checkedModules++;
                    });

                    // Update the count text
                    $(this).text('(' + checkedModules + ' of ' + totalModules + ')');
                });
            }

            // Toggle permission checkboxes
            $('input[name="permissions[]"]').on('change', function() {
                var parentPanel = $(this).closest('.panel');
                var totalModules = parentPanel.find('input[type="checkbox"]').length;
                var assignedModules = parentPanel.find('input[type="checkbox"]:checked').length;

                // Update the count dynamically
                parentPanel.find('.permission-count').text('(' + assignedModules + ' of ' + totalModules +
                    ')');
            });

            // Grant all permissions checkbox
            $('#grant-all').on('change', function() {
                var isChecked = $(this).is(':checked');
                $('input[name="permissions[]"]:not(:disabled)').prop('checked', isChecked);
                updatePermissionCount(); // Update count after granting all permissions
            });

            // Submit permissions via AJAX
            $('#updateUserPermission').on('click', function() {
                var selectedPermissions = [];
                $('input[name="permissions[]"]:checked').each(function() {
                    selectedPermissions.push($(this).val());
                });

                if ($('#grant-all').is(':checked')) {
                    selectedPermissions = [];
                    $('input[name="permissions[]"]:not(:disabled)').each(function() {
                        selectedPermissions.push($(this).val());
                    });
                }

                var userId = $('#userId').val();
                $('#permissions').val(JSON.stringify(selectedPermissions));


                swal({
                    title: 'Are you sure?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, Update',
                    cancelButtonText: 'No, cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "{{ URL::to('user-permission/save') }}",

                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            method: "POST",
                            cache: false,
                            data: {
                                permissions: JSON.stringify(selectedPermissions),
                                user_id: userId
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                                $('#updateUserPermission').prop("disabled", true);
                            },
                            success: function(res) {
                                toastr.success(res.data, res.message, options);
                                $('#updateUserPermission').prop("disabled", false);
                                App.unblockUI();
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
                                    toastr.error(jqXhr.responseJSON.message, '',
                                        options);
                                } else {
                                    toastr.error('Error', 'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                                $('#updateUserPermission').prop("disabled", false);
                            }
                        });
                    }
                });
            });

            // Initialize the count on page load
            updatePermissionCount();
        });
    </script>

@stop
