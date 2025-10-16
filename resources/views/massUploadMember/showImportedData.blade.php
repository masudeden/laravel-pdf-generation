@extends('layouts.default')
@section('content')

    <div class="page-content">
        @include('includes.flash')
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-tag"></i>@lang('english.IMPORT_MEMBER')
                            @if ($memberTypeId == 1)
                                (@lang('english.VDP'))
                            @elseif ($memberTypeId == 2)
                                (@lang('english.UPAZILA_SINGLE') @lang('english.ANSAR'))
                            @elseif ($memberTypeId == 3)
                                (@lang('english.UNION') @lang('english.ANSAR'))
                            @elseif ($memberTypeId == 4)
                                (@lang('english.WARD') @lang('english.ANSAR'))
                            @endif
                        </div>
                    </div>

                    <div class="portlet-body form">

                        {{ Form::open(['role' => 'form', 'url' => 'mass-upload-member/save-imported-member', 'files' => true, 'class' => 'form-horizontal', 'id' => 'memberImport']) }}
                        {{ csrf_field() }}
                        {{ Form::hidden('member_type_id', $memberTypeId) }}
                        {{ Form::hidden('member_array', !empty($memberArr) ? json_encode($memberArr) : '') }}
                        <div class="form-body">
                            <div class="row">
                                <div class="member-details">
                                    <span class="label label-info">@lang('english.OPTIONAL') </span>
                                    <span class="label label-danger"
                                        style="margin: 0 5px">@lang('english.REQUIRED') </span>
                                    <span class="label label-default">@lang('english.TOTAL_MEMBER') :
                                        {{ count($memberArr) }} </span>
                                    <a class="tooltips label label-danger duplicate-members"
                                        data-toggle="modal" href="#duplicateMembersModal"
                                        title="Click here to show errors" style="margin: 0 5px">
                                        @lang('english.VIEW_ERRORS'): {{ count($errors) }}
                                    </a>
                                    <input type="hidden" id="duplicateMembersData"
                                        value="{{ json_encode($errors) }}">
                                </div>
                                <div>
                                    <table class="table table-bordered " id="dataTable">
                                        <thead>
                                            <tr class="text-center info">
                                                <th rowspan="2">@lang('english.SL_NO')</th>
                                                <th rowspan="2">@lang('english.MOBILE')</th>
                                                {{-- <th rowspan="2">@lang('english.EMAIL')</th> --}}
                                                <th rowspan="2">@lang('english.NID_NO')</th>
                                                <th rowspan="2">@lang('english.NAME')
                                                    (@lang('english.ENGLISH'))
                                                </th>
                                                <th rowspan="2">@lang('english.NAME_BN')</th>
                                                <th rowspan="2">@lang('english.FATHERS_NAME')</th>
                                                <th rowspan="2">@lang('english.MOTHERS_NAME')</th>
                                                <th rowspan="2">@lang('english.DATE_OF_BIRTH')</th>
                                                <th rowspan="2">@lang('english.GENDER')</th>
                                                <th colspan="10" class="text-center">
                                                    @lang('english.PERMANENT_ADDRESS')
                                                </th>
                                                <th rowspan="2">@lang('english.EDUCATION_QUALIFICATIONS')</th>
                                                <th rowspan="2">@lang('english.INSTITUTE_NAME')</th>
                                                <th rowspan="2">@lang('english.CERTIFICATE_NO')</th>
                                                <th rowspan="2">@lang('english.CENTER_NAME')</th>
                                                <th rowspan="2">@lang('english.DESCRIPTION')</th>
                                                <th rowspan="2">@lang('english.HEIGHT')</th>
                                                <th rowspan="2">@lang('english.MFS_ACCOUNT_NO')</th>
                                                <th rowspan="2">@lang('english.MFS_TYPE')</th>
                                                <th rowspan="2">@lang('english.MFS_OWNER')</th>
                                            </tr>
                                            <tr class="text-center info">
                                                <!-- Permanent Address -->
                                                <th>@lang('english.DIVISION')</th>
                                                <th>@lang('english.RANGE')</th>
                                                <th>@lang('english.DISTRICT')</th>
                                                <th>@lang('english.CITY_CORPORATION')</th>
                                                <th>@lang('english.UPAZILA')</th>
                                                <th>@lang('english.UNION')</th>
                                                <th>@lang('english.POURASHAVA')</th>
                                                <th>@lang('english.WARD')</th>
                                                <th>@lang('english.VILLAGE')</th>
                                                <th>@lang('english.POST_OFFICE')</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if (!empty($memberArr))
                                                @foreach ($memberArr as $key => $member)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <!-- Mobile No -->
                                                        <td
                                                            class="{{ isset($member['mobile_no']['error_msg']) || isset($member['mobile_duplicate_error_msg']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (isset($member['mobile_no']['error_msg']))
                                                                <span>{{ $member['mobile_no']['error_msg'] }}</span>
                                                            @elseif (isset($member['mobile_duplicate_error_msg']))
                                                                <span>{{ $member['mobile_duplicate_error_msg'] }}</span>
                                                            @else
                                                                {{ $member['mobile_no'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Email -->
                                                        {{-- <td>
                                                            @if (isset($member['email']['error_msg']))
                                                                <span>{{ $member['email']['error_msg'] }}</span>
                                                            @else
                                                                {{ $member['email'] }}
                                                            @endif
                                                        </td> --}}

                                                        <!-- NID -->
                                                        <td
                                                            class="{{ isset($member['nid_no']['error_msg']) ||
                                                            isset($member['nid_no']['invalid']) ||
                                                            isset($member['duplicate_nid_error_msg'])
                                                                ? 'bg-red mass-upload-error-style'
                                                                : '' }}">

                                                            @if (isset($member['nid_no']['error_msg']))
                                                                <span>{{ $member['nid_no']['error_msg'] }}</span>
                                                            @elseif (isset($member['nid_no']['invalid']))
                                                                <span>{{ $member['nid_no']['invalid'] }}</span>
                                                            @elseif (isset($member['duplicate_nid_error_msg']))
                                                                <span>
                                                                    {{ $member['duplicate_nid_error_msg'] }}</span>
                                                            @else
                                                                {{ $member['nid_no']['value'] ?? null }}
                                                            @endif
                                                        </td>

                                                        <!-- Name -->
                                                        <td>
                                                            @if (isset($member['name']))
                                                                {{ $member['name'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>

                                                        <!-- Name (Bangla) -->
                                                        <td
                                                            class="{{ empty($member['name_bn']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (isset($member['name_bn']))
                                                                {{ $member['name_bn'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>

                                                        <!-- Father's Name -->
                                                        <td
                                                            class="{{ empty($member['fathers_name']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (isset($member['fathers_name']))
                                                                {{ $member['fathers_name'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>

                                                        <!-- Mother's Name -->
                                                        <td
                                                            class="{{ empty($member['mothers_name']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (isset($member['mothers_name']))
                                                                {{ $member['mothers_name'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>

                                                        <!-- Date of Birth -->
                                                        <td
                                                            class="{{ empty($member['date_of_birth']) || !empty($member['dob_invalid']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (empty($member['date_of_birth']))
                                                                Empty
                                                            @elseif(!empty($member['dob_invalid']))
                                                                <span>{{ $member['date_of_birth'] }}
                                                                    (Invalid Age)
                                                                </span>
                                                            @else
                                                                {{ $member['date_of_birth'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Gender -->
                                                        <td>
                                                            @if (isset($member['gender_id']['error_msg']))
                                                                <span>{{ $member['gender_id']['error_msg'] }}</span>
                                                            @else
                                                                {{ $member['gender_text'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent Division -->
                                                        <td>
                                                            @if (isset($member['permanent_division_id']['error_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_division_id']['error_msg'] }}</span>
                                                            @elseif (isset($member['permanent_division_id']['alert_msg']))
                                                                <!-- Display alert message if range ID not matched -->
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_division_id']['alert_msg'] }}</span>
                                                            @else
                                                                <!-- Display range name if no errors -->
                                                                {{ $member['permanent_division_text'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent Range -->
                                                        <td>
                                                            @if (isset($member['permanent_range_id']['error_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_range_id']['error_msg'] }}</span>
                                                            @elseif (isset($member['permanent_range_id']['alert_msg']))
                                                                <!-- Display alert message if range ID not matched -->
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_range_id']['alert_msg'] }}</span>
                                                            @else
                                                                <!-- Display range name if no errors -->
                                                                {{ $member['permanent_range_text'] ?? 'Empty' }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent District -->
                                                        <td
                                                            class="{{ isset($member['permanent_district_id']['error_msg']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (isset($member['permanent_district_id']['error_msg']))
                                                                <span>{{ $member['permanent_district_id']['error_msg'] }}</span>
                                                            @elseif (isset($member['permanent_district_id']['alert_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_district_id']['alert_msg'] }}</span>
                                                            @else
                                                                {{ $member['permanent_district_text'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent City Corporation -->
                                                        <td>
                                                            @if (isset($member['permanent_city_corporation_id']['error_msg']))
                                                                <span>{{ $member['permanent_city_corporation_id']['error_msg'] }}</span>
                                                            @elseif (isset($member['permanent_city_corporation_id']['alert_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_city_corporation_id']['alert_msg'] }}</span>
                                                            @else
                                                                {{ $member['permanent_city_corporation_text'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent Upazila -->
                                                        <td
                                                            class="{{ isset($member['permanent_upazila_id']['error_msg']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (isset($member['permanent_upazila_id']['error_msg']))
                                                                <span>{{ $member['permanent_upazila_id']['error_msg'] }}</span>
                                                            @elseif (isset($member['permanent_upazila_id']['alert_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_upazila_id']['alert_msg'] }}</span>
                                                            @else
                                                                {{ $member['permanent_upazila_text'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent Union -->
                                                        <td>
                                                            @if (isset($member['permanent_union_id']['error_msg']))
                                                                <span>{{ $member['permanent_union_id']['error_msg'] }}</span>
                                                            @elseif (isset($member['permanent_union_id']['alert_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_union_id']['alert_msg'] }}</span>
                                                            @else
                                                                {{ $member['permanent_union_text'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent Pourashava -->
                                                        <td>
                                                            @if (isset($member['permanent_pourashava_id']['error_msg']))
                                                                <span>{{ $member['permanent_pourashava_id']['error_msg'] }}</span>
                                                            @elseif (isset($member['permanent_pourashava_id']['alert_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_pourashava_id']['alert_msg'] }}</span>
                                                            @else
                                                                {{ $member['permanent_pourashava_text'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent Ward -->
                                                        <td>
                                                            @if (isset($member['permanent_ward_id']['error_msg']))
                                                                <span>{{ $member['permanent_ward_id']['error_msg'] }}</span>
                                                            @elseif (isset($member['permanent_ward_id']['alert_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['permanent_ward_id']['alert_msg'] }}</span>
                                                            @else
                                                                {{ $member['permanent_ward_text'] }}
                                                            @endif
                                                        </td>

                                                        <!-- Permanent Village/Area -->
                                                        <td
                                                            class="{{ empty($member['permanent_village']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (isset($member['permanent_village']))
                                                                {{ $member['permanent_village'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>

                                                        <!-- Permanent Post Office -->
                                                        <td
                                                            class="{{ empty($member['permanent_post_office']) ? 'bg-red mass-upload-error-style' : '' }}">
                                                            @if (isset($member['permanent_post_office']))
                                                                {{ $member['permanent_post_office'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>

                                                        <!-- Academic Level -->
                                                        <td>
                                                            @if (isset($member['academic_error_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['academic_error_msg'] }}</span>
                                                            @elseif (isset($member['academic_alert_msg']))
                                                                <span
                                                                    class="text-danger">{{ $member['academic_alert_msg'] }}</span>
                                                            @else
                                                                {{ $member['academic_text'] ?? null }}
                                                            @endif
                                                        </td>

                                                        <!-- Institution -->
                                                        <td>
                                                            @if (isset($member['institution']))
                                                                {{ $member['institution'] }}
                                                            @else
                                                                <span class="text-danger">Empty</span>
                                                            @endif
                                                        </td>
                                                        <!-- Certificate -->
                                                        <td>
                                                            @if (isset($member['certificate_no']))
                                                                {{ $member['certificate_no'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>
                                                        <!-- center Name -->
                                                        <td>
                                                            @if (isset($member['center_name']))
                                                                {{ $member['center_name'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>
                                                        <!-- training Description -->
                                                        <td>
                                                            @if (isset($member['trg_description']))
                                                                {{ $member['trg_description'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>
                                                        <!-- height -->
                                                        <td>
                                                            @if (isset($member['height']))
                                                                {{ $member['height'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (isset($member['mfs_account']))
                                                                {{ $member['mfs_account'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (isset($member['mfs_type']))
                                                                {{ $member['mfs_type'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if (isset($member['mfs_owner']))
                                                                {{ $member['mfs_owner'] }}
                                                            @else
                                                                <span>Empty</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            @if (!empty($memberArr))
                                <div class="form-actions">
                                    <div class="row">
                                        <div class="col-md-offset-5 col-md-7">
                                            {{-- @if ($errorFlag == false) --}}
                                            <button type="submit"
                                                class="btn btn-circle green">@lang('english.SUBMIT')</button>
                                            {{-- @endif --}}
                                            <a href="{{ URL::to('mass-upload-member') }}">
                                                <button type="button"
                                                    class="btn btn-circle grey-salsa btn-outline">@lang('english.CANCEL')</button>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            {{ Form::close() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- START:: duplicate member Data Modal -->
    <div id="duplicateMembersModal" class="modal fade" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="col-md-12" id="viewMemberData">

            </div>
        </div>
    </div>
    <!-- End:: duplicate member Data Modal -->

    <script type="text/javascript">
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "paging": true, // Enables pagination
                "searching": true, // Enables search
                "ordering": true, // Enables sorting
                "info": true, // Shows info like "Showing 1 to 10 of 50 entries"
                "lengthMenu": [10, 25, 50,
                    100
                ], // Dropdown for number of records per page
            });
        });
        $(document).on("click", ".duplicate-members", function() {
            var duplicateData = $('#duplicateMembersData').val();
            $.ajax({
                url: "{{ URL::to('mass-upload-member/show-error-member') }}",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                        'content')
                },
                data: {
                    duplicate_members: duplicateData // Send the error data
                },
                beforeSend: function() {
                    App.blockUI({
                        boxed: true
                    });
                },
                success: function(res) {
                    $('#viewMemberData').html(res.html);
                    $(".js-source-states").select2();
                    App.unblockUI();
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
                            .heading, options);
                    } else if (jqXhr.status == 401) {
                        toastr.error(jqXhr.responseJSON.message, jqXhr
                            .responseJSON.heading,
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
