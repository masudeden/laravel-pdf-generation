<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}"
            alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-11 col-xs-10">
            <h4 class="modal-title">@lang('english.USER_DETAILS')&nbsp;
                {{-- <a href="{{ URL::to('users/getUserInfo/' . $data->id . '?view=print') }}" title="Print"
                    target="_blank" class="btn btn-info label-success tooltips rounded-0 print"><i
                        class="fa fa-print"></i></a> --}}
            </h4>
        </div>
        <div class="col-md-1 col-xs-2">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">
        <div class="user-photo">
            @if (!empty($data->photo))
                <img class="modal-user-details-img" src="{{ asset($data->photo) }}"
                    alt="{{ $data->full_name }}">
            @else
                <img src="{{ URL::to('/') }}/public/img/unknown.png" alt="{{ $data->full_name }}">
            @endif
        </div>

        <div class="row user-details-container">
            <div class="col-md-5 modal-label-title">
                <p><span>@lang('english.FULL_NAME')</span>:
                    {{ !empty($data->full_name) ? $data->full_name : 'N/A' }}</p>
                <p><span>@lang('english.RANK')</span>:
                    {{ !empty($data->rank->name) ? $data->rank->name : 'N/A' }}</p>
                <p><span>@lang('english.APPOINTMENT')</span>:
                    {{ !empty($data->appointment->name) ? $data->appointment->name : 'N/A' }}</p>
                <p><span>@lang('english.USER_GROUP_TYPE')</span>:
                    {{ !empty($data->userGroupType->name) ? $data->userGroupType->name : 'N/A' }}
                </p>
                @if ($data->user_group_type_id == 1)
                    <p><span>@lang('english.DIRECTORATE')</span>:
                        {{ !empty($data->directorate->name) ? $data->directorate->name : 'N/A' }}
                    </p>
                @endif

                @if ($data->user_group_type_id == 3)
                    <p><span>@lang('english.CENTER')</span>:
                        {{ !empty($data->center) ? $data->center->name . ' (' . $data->center->code . ')' : 'N/A' }}
                    </p>
                @endif

                @if ($data->user_group_type_id == 2)
                    @if ($data->unit_address_type == 1)
                        <p><span>@lang('english.DIVISION')</span>:
                            {{ !empty($data->upazila->district->range->division) ? $data->upazila->district->range->division->name . ' (' . $data->upazila->district->range->division->geo_code . ')' : 'N/A' }}
                        </p>
                        <p><span>@lang('english.RANGE')</span>:
                            {{ !empty($data->range) ? $data->range->name : 'N/A' }}
                        </p>
                    @elseif($data->unit_address_type == 2)
                        <p><span>@lang('english.DIVISION')</span>:
                            {{ !empty($data->cityCorporation->district->division) ? $data->cityCorporation->district->division->name . ' (' . $data->cityCorporation->district->division->geo_code . ')' : 'N/A' }}
                        </p>
                        <p><span>@lang('english.RANGE')</span>:
                            {{ !empty($data->range) ? $data->range->name : 'N/A' }}
                        </p>
                    @elseif($data->unit_address_type == 3)
                        <p><span>@lang('english.DIVISION')</span>:
                            {{ !empty($data->pourashava->upazila->district->division) ? $data->pourashava->upazila->district->division->name . ' (' . $data->pourashava->upazila->district->division->geo_code . ')' : 'N/A' }}
                        </p>
                        <p><span>@lang('english.RANGE')</span>:
                            {{ !empty($data->range) ? $data->range->name : 'N/A' }}
                        </p>
                        <p><span>@lang('english.DISTRICT')</span>:
                            {{ !empty($data->district) ? $data->district->name . ' (' . $data->district->geo_code . ')' : 'N/A' }}
                        </p>
                    @endif
                @endif

                <p><span>@lang('english.MOBILE_NO')</span>:
                    {{ !empty($data->phone_no) ? $data->phone_no : 'N/A' }}</p>
                <p><span>@lang('english.OTP') @lang('english.MOBILE_NO')</span>:
                    {{ !empty($data->otp_mobile_number) ? $data->otp_mobile_number : 'N/A' }}</p>
                <p><span>@lang('english.EMAIL')</span>:
                    {{ !empty($data->email) ? $data->email : 'N/A' }}</p>

            </div>

            <div class="col-md-5 modal-label-title">
                <p><span>@lang('english.USERNAME')</span>:
                    {{ !empty($data->username) ? $data->username : 'N/A' }}</p>
                <p><span>@lang('english.DESIGNATION')</span>:
                    {{ !empty($data->designation->name) ? $data->designation->name : 'N/A' }}</p>
                <p><span>@lang('english.GRADE')</span>:
                    {{ !empty($data->grade->name) ? $data->grade->name : 'N/A' }}</p>

                <p><span>@lang('english.USER_GROUP')</span>:
                    {{ !empty($data->userGroup->name) ? $data->userGroup->name : 'N/A' }}</p>
                @if ($data->user_group_type_id == 1)
                    <p><span>@lang('english.BRANCH')</span>:
                        {{ !empty($data->branch) ? $data->branch->name . ' (' . $data->branch->code . ')' : 'N/A' }}
                    </p>
                @endif

                @if ($data->user_group_type_id == 2)
                    @if ($data->unit_address_type == 1)
                        <p><span>@lang('english.DISTRICT')</span>:
                            {{ !empty($data->district) ? $data->district->name . ' (' . $data->district->geo_code . ')' : 'N/A' }}
                        </p>
                        <p><span>@lang('english.UPAZILA')</span>:
                            {{ !empty($data->upazila) ? $data->upazila->name . ' (' . $data->upazila->geo_code . ')' : 'N/A' }}
                        </p>
                    @elseif($data->unit_address_type == 2)
                        <p><span>@lang('english.DISTRICT')</span>:
                            {{ !empty($data->district) ? $data->district->name . ' (' . $data->district->geo_code . ')' : 'N/A' }}
                        </p>
                        <p><span>@lang('english.CITY_CORPORATION')</span>:
                            {{ !empty($data->cityCorporation) ? $data->cityCorporation->name . ' (' . $data->cityCorporation->code . ')' : 'N/A' }}
                        </p>
                        <p><span>@lang('english.THANA')</span>:
                            {{ !empty($data->upazila) ? $data->upazila->name . ' (' . $data->upazila->geo_code . ')' : 'N/A' }}
                        </p>
                    @elseif($data->unit_address_type == 3)
                        <p><span>@lang('english.UPAZILA')</span>:
                            {{ !empty($data->pourashava->upazila) ? $data->pourashava->upazila->name . ' (' . $data->pourashava->upazila->geo_code . ')' : 'N/A' }}
                        </p>
                        <p><span>@lang('english.POURASHAVA')</span>:
                            {{ !empty($data->pourashava) ? $data->pourashava->name . ' (' . $data->pourashava->code . ')' : 'N/A' }}
                        </p>
                    @endif
                @endif

                <p><span>@lang('english.STATUS')</span>:
                    @if ($data->status == '1')
                        <span class="label label-success">@lang('english.ACTIVE')</span>
                    @else
                        <span class="label label-warning">@lang('english.INACTIVE')</span>
                    @endif
                </p>

            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}"
            alt="featured Image" />
    </span>

</div>

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();
    });
</script>
