<div class="page-header navbar navbar-fixed-top">

    <?php
        $browsingHistorySave = App\Http\Controllers\BackendAutoLoaderController::browsingHistorySave();
        $othersInfo = App\Http\Controllers\BackendAutoLoaderController::getOthersInfo();
        $failedSmsCount = $othersInfo['failedSmsCount'];
        $nidVerificationQueueCount = $othersInfo['nidVerificationQueueCount'];
        $sendSmsQueueCount = $othersInfo['sendSmsQueueCount'];
        $pendingVdpForConfirmation = $othersInfo['pendingVdpForConfirmation'];
        $device = $othersInfo['device'];
        $userAgent = $othersInfo['userAgent'];
    ?>

    <!-- BEGIN HEADER INNER -->
    <div class="page-header-inner ">
        <!-- BEGIN LOGO -->
        <div class="page-logo">
            <a class="mt-3" href="<?php echo e(URL::to('/')); ?>">

                <?php echo Helper::load_svg('img/svg/trgms_logo.svg'); ?>


                <div class="menu-toggler sidebar-toggler">
                    <span></span>
                </div>
        </div>
        <!-- END LOGO -->
        <!-- BEGIN RESPONSIVE MENU TOGGLER -->
        <a href="javascript:;" class="menu-toggler responsive-toggler" data-toggle="collapse"
            data-target=".navbar-collapse">
            <span></span>
        </a>
        <!-- END RESPONSIVE MENU TOGGLER -->
        <!-- BEGIN PROGRAM SWITCH -->



        <!-- END PROGRAM SWITCH -->
        <!-- BEGIN TOP NAVIGATION MENU -->
        <div class="top-menu">
            <ul class="nav navbar-nav pull-right">

                <?php
                $totalNotification = 0;
                $totalNotification = $failedSmsCount;

                if (in_array(Auth::user()->user_group_id, [4, 12])) {
                    $totalNotification = $totalNotification + $pendingVdpForConfirmation;
                }

                if (Auth::user()->user_group_id == 1 || Auth::user()->user_group_id == 2) {
                    $totalNotification = $totalNotification + $nidVerificationQueueCount + $sendSmsQueueCount;
                }
                ?>

                <li id="backBtnBlock">

                </li>
                <li id="reloadBlock">

                </li>


                <li class="dropdown dropdown-extended dropdown-inbox msg-nav" id="header_inbox_bar">
                    <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown"
                        data-close-others="true">
                        <i class="fas fa-bell"></i>
                        <?php if($totalNotification != 0): ?>
                            <span class="badge badge-default"><?php echo $totalNotification; ?></span>
                        <?php endif; ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li class="external">
                            <h3><?php echo app('translator')->get('english.YOU_HAVE'); ?>
                                <?php if($totalNotification != 0): ?>
                                    <span class="bold"><?php echo $totalNotification; ?></span> <?php echo app('translator')->get('english.NOTIFICATION'); ?>
                                <?php else: ?>
                                    <span class="bold"></span> <?php echo app('translator')->get('english.NO_NOTIFICATION'); ?>
                                <?php endif; ?>
                            </h3>
                        </li>
                        <li>
                            <ul class="dropdown-menu-list" data-handle-color="#637283">
                                <?php if(Helper::isPermissionExists('member.completeInternalVerification')): ?>
                                    <?php if(in_array(Auth::user()->user_group_id, [4, 12])): ?>
                                        <li>
                                            <?php if($pendingVdpForConfirmation != 0): ?>
                                                <a href="<?php echo e(url('member?type=3')); ?>">
                                                    <span class="details">
                                                        <span class="label label-sm label-icon label-success">
                                                            <i class="fas fa-comment-slash text-success"></i>
                                                        </span>&nbsp;&nbsp; <?php echo app('translator')->get('english.PENDING'); ?> <?php echo app('translator')->get('english.VDP'); ?>
                                                        <?php echo app('translator')->get('english.FOR'); ?>
                                                        <?php echo app('translator')->get('english.CONFIRMATION'); ?>
                                                    </span>
                                                    <span class="badge badge-success req-number">
                                                        <?php if($pendingVdpForConfirmation != 0): ?>
                                                            <?php echo $pendingVdpForConfirmation; ?>

                                                        <?php else: ?>
                                                            <?php echo 0; ?>

                                                        <?php endif; ?>
                                                    </span>
                                                </a>
                                            <?php endif; ?>
                                        </li>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <li>
                                    <?php if($failedSmsCount != 0): ?>
                                        <a href="<?php echo e(url('sms-log-report')); ?>">
                                            <span class="details">
                                                <span class="label label-sm label-icon label-success">
                                                    <i class="fas fa-comment-slash"></i>
                                                </span>&nbsp;&nbsp; <?php echo app('translator')->get('english.FAILED'); ?> <?php echo app('translator')->get('english.SMS'); ?>
                                            </span>
                                            <span class="badge badge-success req-number">
                                                <?php if($failedSmsCount != 0): ?>
                                                    <?php echo $failedSmsCount; ?>

                                                <?php else: ?>
                                                    <?php echo 0; ?>

                                                <?php endif; ?>
                                            </span>
                                        </a>
                                    <?php endif; ?>
                                </li>
                                <?php if(Auth::user()->user_group_id == 1 || Auth::user()->user_group_id == 2): ?>
                                    <li>
                                        <?php if($nidVerificationQueueCount != 0): ?>
                                            <a href="#">
                                                <span class="details">
                                                    <span class="label label-sm label-icon label-success">
                                                        <i class="fa fa-ban"></i>
                                                    </span>&nbsp;&nbsp; <?php echo app('translator')->get('english.PENDING'); ?> <?php echo app('translator')->get('english.NID_VERIFY'); ?>
                                                </span>
                                                <span class="badge badge-success req-number">
                                                    <?php if($nidVerificationQueueCount != 0): ?>
                                                        <?php echo $nidVerificationQueueCount; ?>

                                                    <?php else: ?>
                                                        <?php echo 0; ?>

                                                    <?php endif; ?>
                                                </span>

                                            </a>
                                        <?php endif; ?>
                                    </li>
                                    <li>
                                        <?php if($sendSmsQueueCount != 0): ?>
                                            <a href="#">
                                                <span class="details">
                                                    <span class="label label-sm label-icon label-success">
                                                        <i class="fa fa-ban"></i>
                                                    </span>&nbsp;&nbsp; <?php echo app('translator')->get('english.PENDING'); ?> <?php echo app('translator')->get('english.SMS_SEND'); ?>
                                                </span>
                                                <span class="badge badge-success req-number">
                                                    <?php if($sendSmsQueueCount != 0): ?>
                                                        <?php echo $sendSmsQueueCount; ?>

                                                    <?php else: ?>
                                                        <?php echo 0; ?>

                                                    <?php endif; ?>
                                                </span>

                                            </a>
                                        <?php endif; ?>
                                    </li>
                                <?php endif; ?>

                            </ul>
                        </li>
                    </ul>
                </li>

                <li class="show-hide-side-menu">
                    <a data-container="body" class="btn-show-hide-link show-tooltip" data-toggle="tooltip"
                        data-original-title="Collapse / Expand Main Menu" data-toggle="tooltip" data-placement="bottom">
                        <i class="btn">
                            <span id="fullMenu" data-fullMenu="1"><i class="fa fa-bars"
                                    style="font-size: 20px;"></i></span>
                        </i>
                    </a>
                </li>

                <li class="dropdown dropdown-user">
                    <a href="javascript:;" class="dropdown-toggle" data-toggle="dropdown" data-hover="dropdown"
                        data-close-others="true">
                        <?php if(isset(Auth::user()->photo)): ?>
                            <img class="img-circle" width="40" height="40"
                                src="<?php echo e(asset(Auth::user()->photo)); ?>">
                        <?php else: ?>
                            <img class="img-circle" width="40" height="40"
                                src="<?php echo e(URL::to('/')); ?>/public/img/unknown.png">
                        <?php endif; ?>
                        <span class="username username-hide-on-mobile">
                            <?php echo e((!empty(Auth::user()->rank->code) ? Auth::user()->rank->code : '') . ' ' . Auth::user()->full_name); ?>

                            (<?php echo e(Auth::user()->userGroup->name); ?>) </span>
                        <i class="fa fa-angle-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-default">
                        <?php if(Helper::isPermissionExists('user_self_profile.view')): ?>
                            <li>
                                <a href="<?php echo e(URL::to('users/userSelfProfile')); ?>">
                                    <i class="fas fa-user"></i> <?php echo app('translator')->get('english.MY'); ?>
                                    <?php echo app('translator')->get('english.PROFILE'); ?></a>
                            </li>
                        <?php endif; ?>

                        <?php if(Helper::isPermissionExists('user_self_profile.edit')): ?>
                            <li>
                                <a href="<?php echo e(URL::to('users/profile/')); ?>">
                                    <i class="fas fa-user-cog"></i> <?php echo app('translator')->get('english.UPDATE'); ?>
                                    <?php echo app('translator')->get('english.PROFILE'); ?></a>
                            </li>
                        <?php endif; ?>

                        
                        <?php if(Helper::isPermissionExists('change_password_self.view')): ?>
                            <li>
                                <a href="<?php echo e(URL::to('users/cpself/')); ?>">
                                    <i class="fa fa-lock"></i>
                                    <?php echo e(trans('english.CHANGE_PASSWORD')); ?> </a>
                            </li>
                        <?php endif; ?>
                        
                        <li>
                            <a href="<?php echo e(route('logout')); ?>"
                                onclick="event.preventDefault();
                                    document.getElementById('logout-form').submit();">
                                <i class="fa fa-power-off"></i><?php echo app('translator')->get('english.LOGOUT'); ?>
                            </a>

                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST"
                                style="display: none;">
                                <?php echo csrf_field(); ?>
                            </form>
                        </li>
                    </ul>
                </li>
                <!-- END USER LOGIN DROPDOWN -->
                <!-- BEGIN QUICK SIDEBAR TOGGLER -->
                <!-- DOC: Apply "dropdown-dark" class after below "dropdown-extended" to change the dropdown styte -->
                <li>
                    <a href="<?php echo e(route('logout')); ?>" title="<?php echo app('translator')->get('english.LOGOUT'); ?>" data-original-title="<?php echo app('translator')->get('english.LOGOUT'); ?>"
                        onclick="event.preventDefault();
                            document.getElementById('logout-form2').submit();"
                        title="" data-original-title="<?php echo app('translator')->get('english.LOGOUT_'); ?>" data-toggle="tooltip"
                        data-placement="bottom" class="show-tooltip admin-logout-btn tooltips">
                        <i class="fa fa-power-off"></i>
                    </a>
                    <form id="logout-form2" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
                        <?php echo csrf_field(); ?>
                    </form>
                </li>
                <!-- END QUICK SIDEBAR TOGGLER -->
            </ul>
        </div>
        <!-- END TOP NAVIGATION MENU -->
    </div>
    <!-- END HEADER INNER -->
</div>
<!-- END HEADER -->
<!-- BEGIN HEADER & CONTENT DIVIDER -->
<div class="clearfix second-header-top"> </div>
<!-- END HEADER & CONTENT DIVIDER -->

<script type="text/javascript">
    var options = {
        closeButton: true,
        debug: false,
        positionClass: "toast-top-right",
        onclick: null
    };
    $(function() {

        //for check mobile app
        var device = <?php echo json_encode($device); ?>;
        var userAgent = <?php echo json_encode($userAgent); ?>;

        if (device == 'Mobile App' || device == 'Mobile device') {

            $('<style>')
                .prop('type', 'text/css')
                .html(`
        .page-header-inner {
            margin-top: 29px;
        }
        .page-header.navbar {
            min-height: 84px !important;
        }
    `)
                .appendTo('head');


            $('#reloadBlock').html(
                '<button id="reloadBtn" class="" title="Reload"><i class="fa fa-sync"></i></button>');

            $('#reloadBtn').on('click', function() {
                location.reload(); // Reloads the page
            });

            $('#backBtnBlock').html(
                '<button id="backBtn" class="" title="Back"><i class="fa fa-arrow-circle-left"></i></button>');

            $('#backBtn').on('click', function() {
                window.history.back(); // Go back to the previous page
            });

        }

        $(document).on("click", "#fullMenu", function() {
            var fullMenu = $("#fullMenu").attr("data-fullMenu");

            if (fullMenu == '1') {
                localStorage.setItem('fullMenu', fullMenu);
                $("#fullMenu").attr("data-fullMenu", "2");
                $("#addFullMenuClass").addClass("page-sidebar-closed");
                $("#addsidebarFullMenu").addClass("page-sidebar-menu-closed");
                // $("#fullMenu").text("<?php echo e(__('english.SCREEN_WITH_FULL_MENU')); ?>");
                $('.btn-show-hide-link').attr('data-original-title',
                        "<?php echo e(__('english.SCREEN_WITH_FULL_MENU')); ?>")
                    // .tooltip('dispose') // Remove old tooltip instance
                    .tooltip(); // Re-initialize tooltip with the new title

            } else {
                localStorage.removeItem('fullMenu');
                $("#fullMenu").attr("data-fullMenu", "1");
                $("#addFullMenuClass").removeClass("page-sidebar-closed");
                $("#addsidebarFullMenu").removeClass("page-sidebar-menu-closed");
                $('.btn-show-hide-link').attr('data-original-title',
                        "<?php echo e(__('english.FULL_SCREEN')); ?>")
                    // .tooltip('dispose') // Remove old tooltip instance
                    .tooltip(); // Re-initialize tooltip with the new title
                // $("#fullMenu").text("<?php echo e(__('english.FULL_SCREEN')); ?>");
            }
        });
        if (localStorage.getItem('fullMenu') == '1') {
            $("#fullMenu").attr("data-fullMenu", "2");
            $("#addFullMenuClass").addClass("page-sidebar-closed");
            $("#addsidebarFullMenu").addClass("page-sidebar-menu-closed");
            $('.btn-show-hide-link').attr('data-original-title',
                    "<?php echo e(__('english.SCREEN_WITH_FULL_MENU')); ?>")
                // .tooltip('dispose') // Remove old tooltip instance
                .tooltip(); // Re-initialize tooltip with the new title
            // $("#fullMenu").text("<?php echo e(__('english.SCREEN_WITH_FULL_MENU')); ?>");
        } else {
            $("#fullMenu").attr("data-fullMenu", "1");
            $("#addFullMenuClass").removeClass("page-sidebar-closed");
            $("#addsidebarFullMenu").removeClass("page-sidebar-menu-closed");
            $('.btn-show-hide-link').attr('data-original-title',
                    "<?php echo e(__('english.FULL_SCREEN')); ?>")
                // .tooltip('dispose') // Remove old tooltip instance
                .tooltip(); // Re-initialize tooltip with the new title
            // $("#fullMenu").text("<?php echo e(__('english.FULL_SCREEN')); ?>");
        }
        $('.tooltips').tooltip({
            container: 'body' // Forces tooltip to be inside <body>, avoiding clipping
        });
    });
</script>
<?php /**PATH /var/www/html/trgms/resources/views/includes/header.blade.php ENDPATH**/ ?>