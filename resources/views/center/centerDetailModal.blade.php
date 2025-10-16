<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}"
            alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header margin-bottom-25">
        <div class="col-md-11 col-xs-10">
            <h4 class="modal-title">@lang('english.CENTER_DETAILS')
            </h4>
        </div>
        <div class="col-md-1 col-xs-2">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">
        <div class="row user-details-container">
            <div class="col-md-5 modal-label-title">
                <p><span>@lang('english.CENTER_NAME')</span>:
                    {{ $data->name ?? 'N/A' }}</p>
                <p><span>@lang('english.CENTER_NAME') @lang('english.BANGLA')</span>:
                    {{ $data->name_bn ?? 'N/A' }}
                </p>
                <p><span>@lang('english.CENTER_LOCATION')</span>: <i class="fas fa-arrow-down"></i></p>
                <div class="margin-left-10">
                    <p><span>@lang('english.DIVISION')</span>:
                        {{ optional($data->upazila)->district->range->division->name ?? 'N/A' }}
                    </p>
                    <p><span>@lang('english.DISTRICT')</span>:
                        {{ optional($data->upazila)->district->name ?? 'N/A' }}
                    </p>
                    <p><span>@lang('english.UPAZILA')</span>:
                        {{ optional($data->upazila)->name ?? 'N/A' }}
                    <p><span>@lang('english.VILLAGE')</span>:
                        {{ !empty($data->village) ? $data->village : 'N/A' }}</p>
                    <p><span>@lang('english.DETAIL_INFORMATION')</span>:
                        {{ !empty($data->detail_information) ? $data->detail_information : 'N/A' }}
                    </p>
                </div>

            </div>

            <div class="col-md-5 modal-label-title">
                <p><span>@lang('english.CENTER_CODE')</span>:
                    {{ $data->code ?? 'N/A' }}
                </p>
                <p><span>@lang('english.CONTACT_PERSON_INFORMATION')</span>: <i class="fas fa-arrow-down"></i></p>
                <div class="margin-left-10">
                    <p>
                        <span>@lang('english.NAME')</span>:
                        {{ $data->contact_person_name ?? 'N/A' }}
                    </p>
                    <p>
                        <span>@lang('english.APPOINTMENT')</span>:
                        {{ optional($data->appoinment)->name ?? 'N/A' }}
                    </p>
                    <p>
                        <span>@lang('english.MOBILE_NO')</span>:
                        {{ $data->contact_person_mobile_no ?? 'N/A' }}
                    </p>
                    <p>
                        <span>@lang('english.EMAIL_ADDRESS')</span>:
                        {{ $data->contact_person_email ?? 'N/A' }}
                    </p>
                    <p>
                        <span>@lang('english.STATUS')</span>:
                        @if ($data->status == '1')
                            <span class="label label-success">@lang('english.ACTIVE')</span>
                        @else
                            <span class="label label-warning">@lang('english.INACTIVE')</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="top"
            class="btn dark btn-outline tooltips"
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
