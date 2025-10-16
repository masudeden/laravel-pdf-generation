<div class="modal-content user-details-modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-11">
            <h4 class="modal-title">@lang('english.MEMBER')&nbsp;@lang('english.REMAKRS') @lang('english.DETAILS')
            </h4>
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10" title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')
            </button>
        </div>
    </div>
    <div class="modal-body user-info">

        <div class="row user-details-container">
            <div class="col-md-6 col-sm-12 col-xs-12 modal-label-title padding-left-6px-customize-mobile">
                <p><span>@lang('english.NAME')</span>:
                    {{ !empty($member->memberNidInfo->name) ? $member->memberNidInfo->name : 'N/A' }}
                </p>
            </div>

            <div class="col-md-5 col-sm-12 col-xs-12 modal-label-title">
                <p><span> @lang('english.NID_NO')</span>:
                    {{ !empty($member->memberNidInfo->nid_no) ? $member->memberNidInfo->nid_no : 'N/A' }}
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <form class="padding-10" method="POST" action="#" id="remarksForm">
                    <input type="hidden" name="member_id" id="memberId" value="{{ $member->id }}">
                    <div class="form-group">
                        <label class="col-md-4 control-label">{{ trans('english.STATUS') }}
                            :<span class="required"> *</span></label>
                        <div class="col-md-8">
                            @foreach ($remarksTypeList as $key => $value)
                                <div class="md-checkbox has-success">
                                    {!! Form::checkbox('status', $key, $latestRemark == $key ?? null, [
                                        'id' => 'remarksType' . $key,
                                        'class' => 'md-check ward-check remarks-checkbox',
                                    ]) !!}
                                    <label for="remarksType{{ $key }}">
                                        <span class="inc"></span>
                                        <span class="check mark-check"></span>
                                        <span class="box mark-check"></span>
                                        {{ $value }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <br>

                    <div class="form-group">
                        <label class="col-md-4 control-label margin-top-20"> @lang('english.REMARKS')
                            :</label>
                        <div class="col-md-8 margin-top-20">
                            {{ Form::textarea('remarks', Request::get('remarks'), ['id' => 'remarks', 'class' => 'form-control', 'placeholder' => '', 'rows' => 3]) }}
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="button"
                            class="btn btn-circle green remarks-submit margin-top-20"><i class="fa fa-check"></i> {{ trans('english.SUBMIT') }}</button>
                    </div>
                </form>
            </div>
            <div class="col-md-6">
                <p class="text-center remarks-title-log"><strong>@lang('english.REMARKS_LOG')</strong></p>
                <div class="fixed-header-table">

                    @php
                        $prevStatus = null;
                        $prevUser = null;
                        $rowspanData = [];

                        foreach ($remarksArr as $key => $value) {
                            $status = $value->status;
                            $user = $value->created_by;
                            $keyStr = $status . '-' . $user;

                            if (!isset($rowspanData[$keyStr])) {
                                $rowspanData[$keyStr] = [
                                    'count' => 1,
                                    'indexes' => [$key],
                                ];
                            } else {
                                $rowspanData[$keyStr]['count']++;
                                $rowspanData[$keyStr]['indexes'][] = $key;
                            }
                        }
                    @endphp

                    @php
                        $grouped = [];
                        foreach ($remarksArr as $key => $value) {
                            $groupKey = $value->status . '-' . $value->created_by;
                            $grouped[$groupKey]['rows'][] = $value;
                            $grouped[$groupKey]['count'] = isset($grouped[$groupKey]['count'])
                                ? $grouped[$groupKey]['count'] + 1
                                : 1;
                        }

                        $sl = 1;
                    @endphp

                    <table class="table table-striped table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>@lang('english.SL_NO')</th>
                                <th>@lang('english.STATUS')</th>
                                <th>@lang('english.REMARKS')</th>
                                @if (in_array(Auth::user()->user_group_id, [1, 10]))
                                    <th>@lang('english.REMARKS_BY')</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if ($remarksArr->isNotEmpty())
                                @foreach ($grouped as $groupKey => $group)
                                    @foreach ($group['rows'] as $loopIndex => $value)
                                        <tr>
                                            @if ($loopIndex === 0)
                                                <td rowspan="{{ $group['count'] }}">{{ $sl++ }}</td>

                                                <td rowspan="{{ $group['count'] }}">
                                                    {{ $remarksTypeList[$value->status] ?? '' }}
                                                </td>
                                            @endif

                                            <td>{{ $value->remarks ?? '' }}</td>

                                            @if (in_array(Auth::user()->user_group_id, [1, 10]))
                                                @if ($loopIndex === 0)
                                                    <td rowspan="{{ $group['count'] }}">
                                                        {{ $value->admin->full_name . ' (' . $value->admin->userGroup->name . ')' ?? '' }}
                                                    </td>
                                                @endif
                                            @endif
                                        </tr>
                                    @endforeach
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="10">{{ trans('english.EMPTY_DATA') }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>


                </div>
            </div>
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
</div>

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>

<script type="text/javascript">
    $(document).on('change', '.remarks-checkbox', function() {
        $('.remarks-checkbox').not(this).prop('checked', false);
    });
    $(document).on('click', '.remarks-submit', function(e) {
        e.preventDefault();
        var options = {
            closeButton: true,
            debug: false,
            positionClass: "toast-bottom-right",
            onclick: null,
        };
        var form_data = new FormData($('#remarksForm')[0]);
        swal({
            title: 'Are you sure?',
            text: 'Do you want to add remarks?',
            type: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DD6B55',
            confirmButtonText: 'Yes, Submit',
            cancelButtonText: 'No, Cancel',
            closeOnConfirm: true,
            closeOnCancel: true
        }, function(isConfirm) {
            if (isConfirm) {
                $.ajax({
                    url: "{{ URL::to('member/save-member-remarks') }}",
                    type: "POST",
                    datatype: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content')
                    },
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: form_data,
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true
                        });
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            location
                                .reload(); // Reload page after success
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(jqXhr, ajaxOptions, thrownError) {
                        $(".remarks-submit").prop('disabled', false);
                        if (jqXhr.status == 400) {
                            var errorsHtml = '';
                            var errors = jqXhr.responseJSON.message;
                            $.each(errors, function(key, value) {
                                errorsHtml += '<li>' + value[
                                    0] + '</li>';
                            });
                            toastr.error(errorsHtml, jqXhr.responseJSON
                                .heading, options);
                        } else if (jqXhr.status == 401) {
                            toastr.error(jqXhr.responseJSON.message, '',
                                options);
                        } else {
                            toastr.error('Error',
                                'Something went wrong', options);
                        }
                        App.unblockUI();
                    }
                });
            }
        });
    });
</script>
