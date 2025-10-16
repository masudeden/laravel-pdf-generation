<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header margin-bottom-25">
        <div class="col-md-11">
            <h4 class="modal-title">@lang('english.ASSIGN_VDP_TO_ANSAR')</h4>
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body user-info">
        {{ Form::open(['role' => 'form', 'url' => '#', 'files' => true, 'class' => 'form-horizontal', 'id' => 'vdpToAnsarAssignForm']) }}

        <div class="modal-body">
            <div class="row">
                <div class="col-md-12">

                    <input type="hidden" name="member_id" id="internalMemberId" value="{{ $data->id }}">
                    <input type="hidden" name="member_status_id" id="internalStatusId"
                        value="{{ $data->member_status_id }}">

                    <div class="form-group">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.ANSAR_ID') }}:<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::text('ansar_id', $data->ansar_id ?? null, ['class' => 'form-control integer-only', 'placeholder' => 'Enter Ansar Id', 'id' => 'ansarId']) }}
                            <span class="help-block text-danger">{{ $errors->first('ansar_id') }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.ANSAR_TYPE') }}:<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::select('ansar_type', $ansarTypeList, null, ['class' => 'form-control js-source-states', 'id' => 'ansarType']) }}
                            <span class="help-block text-danger">{{ $errors->first('ansar_type') }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.DESIGNATION') }}:<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::select('ansar_designation_id', $memberTypeList, null, ['class' => 'form-control js-source-states', 'id' => 'ansar_designation_id']) }}
                            <span class="help-block text-danger">{{ $errors->first('ansar_designation_id') }}</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.PLATOON') }}:<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::select('platoon_type_id', $platoonType, null, ['class' => 'form-control js-source-states', 'id' => 'platoonTypeId']) }}
                            <span class="help-block text-danger">{{ $errors->first('platoon_type_id') }}</span>
                        </div>
                    </div>

                    <!-- Ward Type Selection (Initially hidden) -->
                    <div class="form-group" id="wardTypeBlock" style="display:none;">
                        <label class="col-md-4 text-bold text-right" for="wardPlatoonType">@lang('english.TYPE') :<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            @foreach ($addressTypeList as $key => $value)
                                <label
                                    style="display: inline-flex; margin-right: 15px !important; align-items: center;">
                                    <input type="radio" name="ward_platoon_type" class="ward-platoon-type"
                                        style="margin-left: 0px; margin-right: 5px;" value="{{ $key }}"
                                        id="wardPlatoonType-{{ $key }}">
                                    {{ $value }}
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- City Corporation Block (Initially hidden) -->
                    <div class="form-group" id="cityCorporationBlock" style="display:none;">
                        <label class="col-md-4 control-label text-bold" for="plCityCorporationId">@lang('english.CITY_CORPORATION')<span
                                class="text-danger"> *</span></label>
                        <div class="col-md-8">
                            {{ Form::select('pl_city_corporation_id', $cityCorporationListPl, null, ['class' => 'form-control js-source-states', 'id' => 'plCityCorporationId']) }}
                            <span class="text-danger">{{ $errors->first('pl_city_corporation_id') }}</span>
                        </div>
                    </div>

                    <!-- Upazila Block -->
                    <div class="form-group" id="upazilaBlock" style="display:none;">
                        <label class="col-md-4 control-label text-bold"
                            for="plUpazilaId">{{ trans('english.UPAZILA') }}:<span class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::select('pl_upazila_id', $platoonUpazilaList, old('pl_upazila_id', Auth::user()->upazila_id ?? $data->memberPermanentAddressInfo->upazila_id), ['class' => 'form-control js-source-states', 'id' => 'plUpazilaId']) }}
                            <span class="help-block text-danger">{{ $errors->first('pl_upazila_id') }}</span>
                        </div>
                    </div>

                    <!-- Union Block (Initially hidden) -->
                    <div class="form-group" id="unionBlock" style="display:none;">
                        <label class="col-md-4 control-label text-bold"
                            for="plUnionId">{{ trans('english.UNION') }}:<span class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::select('pl_union_id', $platoonUnionList, null, ['class' => 'form-control js-source-states', 'id' => 'plUnionId']) }}
                            <span class="help-block text-danger">{{ $errors->first('pl_union_id') }}</span>
                        </div>
                    </div>

                    <!-- Pourashava Block (Initially hidden) -->
                    <div class="form-group" id="pourashavaBlock" style="display:none;">
                        <label class="col-md-4 control-label text-bold" for="plPourashavaId">@lang('english.POURASHAVA')<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::select('pl_pourashava_id', $pourashavaListPl, null, ['class' => 'form-control js-source-states', 'id' => 'plPourashavaId']) }}
                            <span class="text-danger">{{ $errors->first('pl_pourashava_id') }}</span>
                        </div>
                    </div>

                    <!-- Ward Block (Initially hidden) -->
                    <div class="form-group" id="wardBlock" style="display:none;">
                        <label class="col-md-4 control-label text-bold">{{ trans('english.WARD') }}:<span
                                class="required">
                                *</span></label>
                        <div class="col-md-8">
                            {{ Form::select('pl_ward_id', $wardListPl, null, ['class' => 'form-control js-source-states', 'id' => 'plWardId']) }}
                            <span class="help-block text-danger">{{ $errors->first('pl_ward_id') }}</span>
                        </div>
                    </div>


                </div>
            </div>

            {{-- wave loader --}}
            @include('website.frontend.template.members.loaderWave')
        </div>

        {!! Form::close() !!}
        <div class="text-center modal-footer mt-2">
            <div class="col-md-offset-4 col-md-5">
                {{-- <button type="button" data-dismiss="modal" data-placement="top"
                    class="btn dark btn-outline tooltips" title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button> --}}
                <button type="button" class="btn btn-circle submit-button green" id="vdpToAnsarAssign">
                    <i class="fa fa-check"></i>
                    @lang('english.ASSIGN')
                </button>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10" title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')
            </button>
        </div>

        <span class="bottom-left">
            <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}" alt="featured Image" />
        </span>
        <span class="bottom-right">
            <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}"
                alt="featured Image" />
        </span>
    </div>

    <script type="text/javascript">
        $(function() {
            $(".tooltips").tooltip();
            $('.js-source-states').select2();

        });

        $(document).ready(function() {

            // Run on page load
            $(document).ready(function() {
                $('.js-source-states').select2();

                toggleAddressBlocksForWardPlatoon();


                // Run on change of address type
                $('input[name="ward_platoon_type"]').change(function() {

                    // Get the selected address type
                    var addressType = $(
                        'input[name="ward_platoon_type"]:checked').val();

                    toggleAddressBlocksForWardPlatoon();
                    // Trigger change event on #unionId, #cityCorporationId, #pourashavaId
                    if (addressType == 2) {
                        $('#plCityCorporationId').trigger('change');
                        $('#cityCorporationBlock').show();
                        $('#upazilaBlock').show();
                        $('#wardBlock').show();
                        $('#plUpazilaId').html(
                            '<option value="">@lang('english.SELECT_UPAZILA_OPT')</option>');
                        $('#plWardId').html(
                            '<option value="">@lang('english.SELECT_WARD_OPT')</option>');

                        $('#unionBlock').hide();
                        $('#pourashavaBlock').hide();
                    } else if (addressType == 3) {
                        $('#upazilaBlock').hide();
                        $('#unionBlock').hide();
                        $('#cityCorporationBlock').hide();

                        $('#pourashavaBlock').show();
                        $('#wardBlock').show();
                        $('#plPourashavaId').trigger('change');
                    } else {
                        $('#upazilaBlock').show();
                        $('#unionBlock').show();
                        $('#wardBlock').show();
                        $('#plUnionId').html(
                            '<option value="">@lang('english.SELECT_UNION_OPT')</option>');
                        $('#plWardId').html(
                            '<option value="">@lang('english.SELECT_WARD_OPT')</option>');
                        $.ajax({
                            url: "{{ URL::to('ansar-member/get-upazila') }}",
                            type: "POST",
                            dataType: "json",
                            headers: {
                                'X-CSRF-TOKEN': $(
                                    'meta[name="csrf-token"]').attr(
                                    'content')
                            },
                            data: {
                                district_id: null,
                                address: "platoon",
                            },
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true
                                });
                            },
                            success: function(res) {
                                $('#plUpazilaId').html(res.html);
                                $('.tooltips').tooltip();
                                $(".js-source-states").select2();
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions,
                                thrownError) {
                                if (jqXhr.status == 400) {
                                    var errorsHtml = '';
                                    var errors = jqXhr.responseJSON
                                        .message;
                                    $.each(errors, function(key,
                                        value) {
                                        errorsHtml +=
                                            '<li>' + value[
                                                0] +
                                            '</li>';
                                    });
                                    toastr.error(errorsHtml, jqXhr
                                        .responseJSON.heading,
                                        options);
                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON
                                        .message, '',
                                        options);
                                } else {
                                    toastr.error('Error',
                                        'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                            }
                        });
                    }

                });
            });

            $(document).on("change", "#plCityCorporationId", function() {

                var cityCorporationId = $("#plCityCorporationId").val();

                $.ajax({
                    url: "{{ URL::to('ansar-member/get-thana') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        city_corporation_id: cityCorporationId,
                        address: "platoon",
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#plUpazilaId').html(res.html);
                        $('.tooltips').tooltip();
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


            $(document).on("change", "#plUpazilaId", function() {
                var plUpazilaId = $("#plUpazilaId").val();

                let urlParams = new URLSearchParams(window.location.search);
                let typeValue = urlParams.get('type');
                var ansarType = $("#ansarType").val();
                let ansarTypeValue = ansarType;

                $('#plWardId').html('<option value="">@lang('english.SELECT_WARD_OPT')</option>');

                $.ajax({
                    url: "{{ URL::to('ansar-member/get-upazilaInfo') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        upazila_id: plUpazilaId,
                        ansar_type: ansarTypeValue,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#upazilaInfo').html(res.html);
                        $('#plUnionId').html(res.union);
                        $('.tooltips').tooltip();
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

            $(document).on("change", "#plUnionId, #plUpazilaId, #plPourashavaId", function() {


                // Get the selected address type
                var addressType = $('input[name="ward_platoon_type"]:checked').val();

                var plUpazilaId = $("#plUpazilaId").val();
                var plUnionId = $("#plUnionId").val();

                var plCityCorporationId = $("#plCityCorporationId").val();
                var plPourashavaId = $("#plPourashavaId").val();

                let urlParams = new URLSearchParams(window.location.search);
                let typeValue = urlParams.get('type');
                let ansarTypeValue = urlParams.get('ansar_type');

                $.ajax({
                    url: "{{ URL::to('ansar-member/get-platoonWard') }}",
                    type: "POST",
                    dataType: "json",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    data: {
                        upazila_id: plUpazilaId,
                        union_id: plUnionId,
                        ansar_type: ansarTypeValue,
                        address_type: addressType,
                        city_corporation_id: plCityCorporationId,
                        pourashava_id: plPourashavaId,
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(res) {
                        $('#plWardId').html(res.ward);
                        $('.tooltips').tooltip();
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

            function toggleAddressBlocksForWardPlatoon() {
                // Hide all blocks initially
                $('#cityCorporationBlock, #pourashavaBlock').hide();

                // Get the selected address type
                var addressType = $('input[name="ward_platoon_type"]:checked').val();

                // Show relevant blocks based on the selected address type
                if (addressType == 1) {
                    $('#unionBlock').show();
                } else if (addressType == 2) {
                    $('#unionBlock').hide();
                    $('#cityCorporationBlock').show();
                } else if (addressType == 3) {
                    $('#unionBlock').hide();
                    $('#pourashavaBlock').show();
                }
            }


            // Store all originalPlatoonTypeOptions options on page load
            let originalPlatoonTypeOptions = $('#platoonTypeId option').clone();
            let designationOptions = {
                1: @json($memberTypeListUpazila),
                2: @json($memberTypeListUnion),
                3: @json($memberTypeListWard)
            };


            $(document).on("change", "#ansarType", function() {

                $('#upazilaBlock, #unionBlock, #wardTypeBlock, #cityCorporationBlock, #pourashavaBlock, #wardBlock')
                    .hide();

                // Reset all platoon type options
                $('#platoonTypeId').empty();


                var ansarType = $("#ansarType").val();

                if (ansarType == 1) {
                    $('#upazilaBlock').show();

                    // Filter and append only desired values
                    originalPlatoonTypeOptions.filter(function() {
                        return ['2', '3'].includes($(this).val());
                    }).clone().appendTo('#platoonTypeId');

                } else if (ansarType == 2) {
                    $('#upazilaBlock').show();
                    $('#unionBlock').show();

                    originalPlatoonTypeOptions.filter(function() {
                        return ['1'].includes($(this).val());
                    }).clone().appendTo('#platoonTypeId');

                } else if (ansarType == 3) {
                    $('#wardTypeBlock').show();
                    $('#cityCorporationBlock').hide();
                    $('#upazilaBlock').hide();
                    $('#unionBlock').hide();
                    $('#pourashavaBlock').hide();
                    $('#wardBlock').hide();

                    originalPlatoonTypeOptions.filter(function() {
                        return ['1', '3'].includes($(this).val());
                    }).clone().appendTo('#platoonTypeId');
                } else {
                    originalPlatoonTypeOptions.filter(function() {
                        return ['1', '2', '3'].includes($(this).val());
                    }).clone().appendTo('#platoonTypeId');
                }

                $('#plUpazilaId').trigger('change');



                let selectedType = $(this).val();
                let designationList = designationOptions[selectedType] || {};

                let $designationSelect = $('#ansar_designation_id');
                $designationSelect.empty();
                $designationSelect.append('<option value="">-- Select Designation --</option>');

                $.each(designationList, function(key, value) {
                    $designationSelect.append(`<option value="${key}">${value}</option>`);
                });

            });

            $(document).on("click", "#vdpToAnsarAssign", function() {

                let urlParams = new URLSearchParams(window.location.search);
                let ansarTypeValue = urlParams.get('ansar_type');

                // Gather form data
                var formData = new FormData($('#vdpToAnsarAssignForm')[0]);

                $.ajax({
                    url: "{{ URL::to('member/vdp-to-ansar') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    type: "POST",
                    datatype: 'json',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: formData,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                        $('#vdpToAnsarAssign').prop("disabled", true);
                    },
                    success: function(res) {
                        toastr.success(res.data, res.message, options);
                        location.reload();
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {

                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value +
                                    '</li> ';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading,
                                options);
                        } else {
                            toastr.error('Error', 'Something went wrong',
                                options);
                        }
                        App.unblockUI();
                        $('#vdpToAnsarAssign').prop("disabled", false);
                    }
                });


            });

        });
    </script>
