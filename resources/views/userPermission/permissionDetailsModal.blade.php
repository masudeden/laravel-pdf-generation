<div class="modal-content user-details-modal-content" id="modal-content">
    <span class="top-left">
        <img class="" src="{{ asset('public/img/modal_layers/top_left.png') }}" alt="featured Image" />
    </span>
    <span class="top-right">
        <img class="" src="{{ asset('public/img/modal_layers/top_right.png') }}" alt="featured Image" />
    </span>

    <div class="modal-header clone-modal-header">
        <div class="col-md-10 col-xs-10">
            <h4 class="modal-title">@lang('english.ASSIGNED') @lang('english.PERMISSION_DETAILS')
            </h4>
        </div>
        <div class="col-md-2 col-xs-2">
            <button type="button" data-dismiss="modal" data-placement="left"
                class="btn red pull-right tooltips border-radius-10"
                title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
        </div>
    </div>

    <div class="modal-body user-info">
        <div class="user-photo">
            @if (!empty($userInfo->photo))
                <img class="col-md-4 col-xs-12 modal-user-details-img" src="{{ asset($userInfo->photo) }}"
                    alt="{{ $userInfo->full_name }}">
            @else
                <img src="{{ URL::to('/') }}/public/img/unknown.png" alt="{{ $userInfo->full_name }}">
            @endif
            &nbsp;&nbsp;
            <p class="col-md-8 col-xs-12 text-bold">
                {{ !empty($userInfo->full_name) ? $userInfo->full_name : 'N/A' }}
                {{ !empty($userInfo->userGroup->name) ? ' (' . $userInfo->userGroup->name . ')' : 'N/A' }}
            </p>
        </div>

        <div class="permission-container mt-4">
            @if (count($assignedWithNames) > 0)
                <div class="permission-tree">
                    @foreach ($assignedWithNames as $permissionGroup)
                        @if (isset($permissionGroup['root']))
                            <div class="permission-group mb-4">
                                <h5 class="font-weight-bold text-bold text-primary">
                                    <i class="fas fa-folder-open mr-2"></i>
                                    {{ $permissionGroup['root'] }}
                                </h5>

                                @if (isset($permissionGroup['children']))
                                    <div class="ml-4">
                                        @foreach ($permissionGroup['children'] as $child)
                                            @if (isset($child['text']) && isset($child['actions']))
                                                <div class="sub-group mb-3">
                                                    <h6 class="font-weight-bold text-bold text-secondary">
                                                        <i class="fas fa-folder mr-2"></i>
                                                        {{ $child['text'] }}
                                                    </h6>
                                                    <ul class="list-unstyled ml-4">
                                                        @foreach ($child['actions'] as $action)
                                                            <li class="mb-1">
                                                                <i class="fas fa-check-circle text-success mr-2"></i>
                                                                {{ $action['name'] }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @else
                                                <div class="permission-item mb-2">
                                                    <i class="fas fa-check-circle text-success mr-2"></i>
                                                    {{ $child['name'] }}
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @elseif(isset($permissionGroup['text']) && isset($permissionGroup['actions']))
                            <div class="permission-group mb-3">
                                <h6 class="font-weight-bold text-bold text-secondary">
                                    <i class="fas fa-folder mr-2"></i>
                                    {{ $permissionGroup['text'] }}
                                </h6>
                                <ul class="list-unstyled ml-4">
                                    @foreach ($permissionGroup['actions'] as $action)
                                        <li class="mb-1">
                                            <i class="fas fa-check-circle text-success mr-2"></i>
                                            {{ $action['name'] }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @else
                            <div class="permission-item mb-2">
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                {{ $permissionGroup['name'] }}
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">@lang('english.NO_PERMISSIONS_ASSIGNED')</div>
            @endif
        </div>
    </div>

    <div class="modal-footer">
        <button type="button" data-dismiss="modal" data-placement="left"
            class="btn red pull-right tooltips border-radius-10" title="@lang('english.CLOSE_THIS_POPUP')">@lang('english.CLOSE')</button>
    </div>

    <span class="bottom-left">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_left.png') }}" alt="featured Image" />
    </span>
    <span class="bottom-right">
        <img class="" src="{{ asset('public/img/modal_layers/bottom_right.png') }}" alt="featured Image" />
    </span>
</div>

<script src="{{ asset('public/js/custom.js') }}" type="text/javascript"></script>
<script type="text/javascript">
    $(function() {
        $(".tooltips").tooltip();

        // Make permission tree scrollable if content is too long
        const modalContent = document.querySelector('.modal-body');
        const permissionTree = document.querySelector('.permission-tree');

        if (permissionTree && modalContent) {
            const treeHeight = permissionTree.offsetHeight;
            const maxHeight = window.innerHeight * 0.5; // 60% of viewport height

            if (treeHeight > maxHeight) {
                permissionTree.style.maxHeight = maxHeight + 'px';
                permissionTree.style.overflowY = 'auto';
                permissionTree.style.paddingRight = '10px';
            }
        }
    });
</script>

<style>
    .permission-container {
        background-color: #fff;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-top: 10px;
    }

    .permission-tree {
        padding: 5px;
    }

    .permission-group {
        background-color: #f8f9fa;
        border-radius: 5px;
        padding: 10px;
        margin-bottom: 15px;
        border-left: 4px solid #dee2e6;
    }

    .sub-group {
        background-color: #f1f1f1;
        border-radius: 3px;
        padding: 8px;
        margin-bottom: 10px;
    }

    .permission-item {
        padding: 8px;
        background-color: #f1f8ff;
        border-radius: 3px;
        margin-bottom: 5px;
    }

    .text-primary {
        color: #3490dc !important;
    }

    .text-secondary {
        color: #6c757d !important;
    }

    .text-success {
        color: #38c172 !important;
    }

    /* Scrollbar styling */
    .permission-tree::-webkit-scrollbar {
        width: 6px;
    }

    .permission-tree::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .permission-tree::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    .permission-tree::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    i.fas.fa-check-circle.text-success.mr-2 {
        margin-top: 3px;
        margin-right: 3px;
    }

    li.mb-1 {
        display: inline-flex;
        margin-right: 5px
    }

    .list-inline,
    .list-unstyled {
        display: flex;
    }
</style>
