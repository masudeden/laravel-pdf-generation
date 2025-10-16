<div class="modal-content" id="modal-content">

    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}"
            alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}"
            alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-7 text-right">
            <h4 class="modal-title">
                @lang('english.ERROR_LIST_IN_MEMBER_UPLOAD')
            </h4>
        </div>
        <div class="col-md-5">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')
            </button>
        </div>
    </div>
    <div class="modal-body create-modal">
        <div class="form-body">

            <table class="table table-bordered" id="memberTable">
                <thead>
                    <tr>
                        <th>Ser</th>
                        <th class="text-center">Error Message</th>
                    </tr>
                </thead>
                @if (!empty($errors))
                    <tbody>
                        @foreach ($errors as $index => $error)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-cneter">{{ $error }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                @else
                    <tr>
                        <td colspan="8" class="text-center">@lang('english.NO_ERROR_FOUND_IN_MEMBER_UPLOAD')</td>
                    </tr>
                @endif
            </table>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10"
            title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')
        </button>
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
<script>
    $(document).ready(function() {
        $('#memberTable').DataTable({
            "paging": true, // Enables pagination
            "searching": true, // Enables search
            "ordering": true, // Enables sorting
            "info": true, // Shows info like "Showing 1 to 10 of 50 entries"
            "lengthMenu": [10, 25, 50, 100], // Dropdown for number of records per page
        });
    });
</script>
