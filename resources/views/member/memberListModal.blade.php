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
        <div class="col-md-11">
            <h4 class="modal-title">
                <input type="hidden" name="member_status_id" id="memberStatusId"
                    value="{{ $status ?? '' }}">
                <input type="hidden" name="type" id="type" value="{{ $type ?? '' }}">

                @if ($type == 'vdp_member_counting')
                    {{ $memberStatusList[$status] ?? '' }}
                @endif
                @lang('english.MEMBER') @lang('english.LIST')&nbsp;
                @if ($type == 'bar_range_wise')
                    @lang('english.RANGE') ({{ $rangeName ?? '' }}) @lang('english.WISE')
                    <input type="hidden" name="range_id" id="rangeId"
                        value="{{ $rangeId ?? '' }}">
                    <input type="hidden" name="range_name" id="rangeName"
                        value="{{ $rangeName ?? '' }}">
                @endif
            </h4>
        </div>
        <div class="col-md-1">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>
    <div class="modal-body">

        <div class="row">
            <div class="table-responsive">
                <div id="modifyTable">

                    <table id="dataTable" class="table table-striped">
                        <thead>
                            <tr>
                                <th>SL No</th>
                                <th>Name</th>
                                <th>Photo</th>
                                <th>NID No</th>
                                <th>Date of Birth</th>
                                <th class="td-actions text-center vcenter" width="100">
                                    @lang('english.ACTION')
                                </th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="top"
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

<script type="text/javascript">
    $(document).ready(function() {
        $(".tooltips").tooltip();

        $memberStatusId = $('#memberStatusId').val();
        $type = $('#type').val();
        $rangeId = $('#rangeId').val();
        $rangeName = $('#rangeName').val();

        // Initialize DataTable with custom settings
        var table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ url('member/getMemberList') }}", // Ensure this URL is correct
                type: "POST",
                data: function(d) {
                    d.type = $type;
                    d.member_status_id = $memberStatusId;
                    d.range_id = $rangeId;
                    d.range_name = $rangeName;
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
                    data: 'name',
                    name: 'memberNidInfo.name',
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
                    data: 'nid_no',
                    name: 'memberNidInfo.nid_no',
                    searchable: true,
                    orderable: false,
                },
                {
                    data: 'date_of_birth',
                    name: 'memberNidInfo.date_of_birth',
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

        // Customizing the search input placeholder and adding a search icon
        $("#dataTable_filter input[type='search']").attr("placeholder", "Search here...");
        $('#dataTable_filter')
            .append(
                '<img src="{{ asset('public/img/search_icon.png') }}" id="searchIcon" alt="Search Icon" />'
            );

    });
</script>
