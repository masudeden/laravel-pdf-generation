<?php $__env->startSection('content'); ?>

    <div class="page-content dashboard-page-content">

        <?php echo $__env->make('includes.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <div class="row">
            <div class="col-md-12">
                <div class="portlet light dashboard-light ">
                    
                    <div class="row  dashboard-stat-v2 dashboard-stat padding-top-24 ">
                        <!--Ansar Member Counting Start-->
                        <?php if(Helper::isPermissionExists('dashboard.ansar-member-counting.card')): ?>
                            <div class="col-md-12 ">
                                <div class="row my-auto ">
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 dot-circle display-dot-design">
                                        <div class="text-center">
                                            <div class="dot bg-white rounded dashboard-dots display-dot-design">
                                                <span
                                                    class="wt-bold text-center display-block font-green-steel"><?php echo e(!empty($ansarMemberCountingArr['totalAnsar']) ? $ansarMemberCountingArr['totalAnsar'] : 50); ?></span>
                                                <span
                                                    class="bold text-center display-block font-12 font-green-steel"><?php echo app('translator')->get('english.TOTAL'); ?> <?php echo app('translator')->get('english.TRAINING'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 dot-circle display-dot-design">
                                        <div style="text-align:center">
                                            <div class="dot bg-white rounded dashboard-dots display-dot-design">
                                                <span
                                                    class="wt-bold text-center font-purple-steel display-block"><?php echo e(!empty($ansarMemberCountingArr['upazilaAnsar']) ? $ansarMemberCountingArr['upazilaAnsar'] : 20); ?></span>
                                                <span
                                                    class="bold font-12 text-center font-purple-steel display-block"><?php echo app('translator')->get('english.ACTIVE'); ?>  <?php echo app('translator')->get('english.TRAINING'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 dot-circle display-dot-design">
                                        <div style="text-align:center">
                                            <div class="dot bg-white rounded dashboard-dots display-dot-design">
                                                <span
                                                    class="wt-bold text-center font-red-steel display-block"><?php echo e(!empty($ansarMemberCountingArr['unionAnsar']) ? $ansarMemberCountingArr['unionAnsar'] : 10); ?></span>
                                                <span
                                                    class="bold font-12 text-center font-red-steel display-block"><?php echo app('translator')->get('english.UPCOMING'); ?>  <?php echo app('translator')->get('english.TRAINING'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 dot-circle display-dot-design">
                                        <div style="text-align:center">
                                            <div class="dot bg-white rounded dashboard-dots display-dot-design">
                                                <span
                                                    class="wt-bold text-center font-blue-steel display-block"><?php echo e(!empty($ansarMemberCountingArr['wardAnsar']) ? $ansarMemberCountingArr['wardAnsar'] : 2); ?></span>
                                                <span
                                                    class="bold font-12 text-center font-blue-steel display-block"><?php echo app('translator')->get('english.TRAINING'); ?> <?php echo app('translator')->get('english.CLOSING_THIS_WEEK'); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php endif; ?>
                        <!--Ansar Member Counting End-->

                        <!--VDP Member Counting START-->
                        
                        <!--VDP Member Counting END-->
                    </div>
                  
                    <?php if(Helper::isPermissionExists('dashboard.graph')): ?>
                        <div class="row margin-top-20">
                            <div class="col-md-7">
                                <div class="dashboard-stat-v2 dashboard-stat range-wise-confirm-member">
                                    <div class="font-white dashboard-title-back-style">
                                        <h4 class="text-center bold"><?php echo app('translator')->get('english.TRAINING'); ?>
                                            <?php echo app('translator')->get('english.WISE'); ?>
                                            (<?php echo app('translator')->get('english.TRAINEES'); ?>)</h4>
                                    </div>
                                    <div id="rangeWiseVdpMemberChart"
                                        style="min-width: 310px; height: 350px; margin: 0 auto;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-5">
                                <div class="dashboard-stat-v2 dashboard-stat">
                                    <div class="font-white dashboard-title-back-style">
                                        <h4 class="text-center bold "><?php echo app('translator')->get('english.ABSENT'); ?> <?php echo app('translator')->get('english.TODAY'); ?></h4>
                                    </div>
                                    <div id="vdpMemberInfoChart" style="min-width:250px; height: 300px; margin: 0 auto;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                  
                    <!--Dashboard Admin Configure Card START-->
                    <?php if(Helper::isPermissionExists('dashboard.card')): ?>
                        <div class="row top-card-box">
                            <div class="row margin-top-10">
                                <div class="col-md-12 margin-top-10">

                                    <?php if(Helper::isPermissionExists('users.index')): ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="<?php echo e(URL::to('/users')); ?>">
                                                <div class="dashboard-stat-v2  dashboard-stat green-steel tooltips"
                                                    title="<?php echo app('translator')->get('english.USER'); ?>">
                                                    <div class="visual">
                                                        <i class="fa fa-users"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fa fa-users"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="<?php echo e(!empty($totalUser) ? $totalUser : 0); ?>">
                                                                <?php echo e(!empty($totalUser) ? $totalUser : 0); ?>

                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            <?php echo app('translator')->get('english.USER'); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="<?php echo e(URL::to('/center')); ?>">
                                                <div class="dashboard-stat-v2  dashboard-stat purple-new-bg tooltips"
                                                    title="<?php echo app('translator')->get('english.CENTER'); ?>">
                                                    <div class="visual">
                                                        <i class="fas fa-landmark"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-landmark"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="<?php echo e(!empty($center) ? $center : 0); ?>">
                                                                <?php echo e(!empty($center) ? $center : 0); ?>

                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            <?php echo app('translator')->get('english.CENTER'); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>

                                    <?php if(Helper::isPermissionExists('branch.index')): ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="<?php echo e(URL::to('/branch')); ?>">
                                                <div class="dashboard-stat-v2  dashboard-stat red-pink-bg tooltips"
                                                    title="<?php echo app('translator')->get('english.BRANCH'); ?>">
                                                    <div class="visual">
                                                        <i class="fas fa-network-wired"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-network-wired"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="<?php echo e(!empty($branch) ? $branch : 0); ?>">
                                                                <?php echo e(!empty($branch) ? $branch : 0); ?>

                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            <?php echo app('translator')->get('english.BRANCH'); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(Helper::isPermissionExists('platoon.index')): ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="<?php echo e(URL::to('/platoon')); ?>">
                                                <div class="dashboard-stat-v2  dashboard-stat green-soft-bg tooltips"
                                                    title=" <?php echo app('translator')->get('english.PLATOON'); ?>">
                                                    <div class="visual">
                                                        <i class="fas fa-people-arrows"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-people-arrows"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="<?php echo e(!empty($platoon) ? $platoon : 0); ?>">
                                                                <?php echo e(!empty($platoon) ? $platoon : 0); ?>

                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            <?php echo app('translator')->get('english.PLATOON'); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(Helper::isPermissionExists('center.index')): ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="<?php echo e(URL::to('/center')); ?>">
                                                <div class="dashboard-stat-v2  dashboard-stat purple-new-bg tooltips"
                                                    title="<?php echo app('translator')->get('english.CENTER'); ?>">
                                                    <div class="visual">
                                                        <i class="fas fa-landmark"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-landmark"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="<?php echo e(!empty($center) ? $center : 0); ?>">
                                                                <?php echo e(!empty($center) ? $center : 0); ?>

                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            <?php echo app('translator')->get('english.CENTER'); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(Helper::isPermissionExists('training.index')): ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="<?php echo e(URL::to('/training')); ?>">
                                                <div class="dashboard-stat-v2  dashboard-stat yellow-casablanca tooltips"
                                                    title="<?php echo app('translator')->get('english.TRAINING'); ?>">
                                                    <div class="visual">
                                                        <i class="fas fa-chalkboard-teacher"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-chalkboard-teacher"></i>
                                                            <span class="bold" data-counter="counterup"
                                                                data-value="<?php echo e(!empty($training) ? $training : 0); ?>">
                                                                <?php echo e(!empty($training) ? $training : 0); ?>

                                                            </span>
                                                        </div>
                                                        <div class="desc font-size-15">
                                                            <?php echo app('translator')->get('english.TRAINING'); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(Helper::isPermissionExists('member-quota-setup.index')): ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="<?php echo e(URL::to('member-quota-setup')); ?>">
                                                <div class="dashboard-stat-v2  dashboard-stat purple-soft tooltips"
                                                    title="<?php echo app('translator')->get('english.MEMBER_QUOTA_SETUP'); ?>">
                                                    <div class="visual">
                                                        <i class="fas fa-tools"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-tools"></i>

                                                        </div>
                                                        <div class="desc font-size-15">
                                                            <?php echo app('translator')->get('english.MEMBER_QUOTA_SETUP'); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <?php if(Helper::isPermissionExists('slider.index')): ?>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 first-line-card">
                                            <a href="<?php echo e(URL::to('/slider')); ?>">
                                                <div class="dashboard-stat-v2  dashboard-stat blue-chambray-bg tooltips"
                                                    title="<?php echo app('translator')->get('english.BANNER'); ?>">
                                                    <div class="visual">
                                                        <i class="fas fa-image"></i>
                                                    </div>
                                                    <div class="details">
                                                        <div class="number">
                                                            <i class="fas fa-image"></i>

                                                        </div>
                                                        <div class="desc font-size-15">
                                                            <?php echo app('translator')->get('english.BANNER'); ?></div>
                                                    </div>
                                                </div>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>


                        </div>
                    <?php endif; ?>
                    <!--Dashboard Admin Configure Card END-->

                </div>
            </div>
        </div>

    </div>

    <?php if(Helper::isPermissionExists('member.index')): ?>
        <!--Member Count Details modal start-->
        <div id="memberCountDetailsModal" class="modal fade" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="col-md-12" id="ShowModalMemberCountDetails">

                </div>
            </div>

        </div>
        <!--Member Count Details modal end-->
    <?php endif; ?>

    <link href="<?php echo e(asset('public/assets/pages/css/profile.min.css')); ?>" rel="stylesheet" type="text/css" />
    <script src="<?php echo e(asset('public/js/apexchart.js')); ?>"></script>
    <script src="<?php echo e(asset('public/js/snap.svg-min.js')); ?>" type="text/javascript"></script>

    <script type="text/javascript">
        $(document).on('click', '.member-count-details', function(e) {

            e.preventDefault();
            var status = $(this).data('status');
            var type = $(this).data('type');

            $.ajax({
                url: "<?php echo URL::to('member/getMemberListModal'); ?>",
                type: "POST",
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    member_status_id: status,
                    type: type,
                    modal: true, // Sending 'modal' as a parameter
                },
                success: function(res) {
                    $('#ShowModalMemberCountDetails').html(res.html);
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
                        toastr.error(jqXhr.responseJSON.message, '', options);
                    } else {
                        toastr.error('Error', 'Something went wrong', options);
                    }
                }
            });
        });

        //*************** All BAR CHART START***************
        $(function() {

            var colors = ['#008FFB', '#26a69a', '#775DD0', '#009e3b', '#FF4560', '#FEB019',
                '#546E7A', '#D10CE8'
            ];

            // var rangeNames = <?php echo json_encode(array_column($rangeWiseVDPMemberCountArr, 'range_name'), 512) ?>;
            // var countData = <?php echo json_encode(array_column($rangeWiseVDPMemberCountArr, 'count'), 512) ?>;


            var rangeNames =['Basic Training','Advance Training','Youth Leadership Training','Project Training'] ;
            var countData = ['110265','8562','5620','13295'];
            //*************** Range Wise VDP Members BAR CHART START***************
            var options = {
                chart: {
                    height: 300,
                    type: 'bar',
                    toolbar: {
                        show: false
                    },

                    // events: {
                    //     dataPointSelection: function(event, chartContext, config) {
                    //         // config.w.globals.labels contains the categories
                    //         var categoryName = config.w.globals.labels[config
                    //             .dataPointIndex];

                    //         if (categoryName == "Sylhet") {
                    //             var range_id = 1;
                    //         } else if (categoryName == "Rangpur") {
                    //             var range_id = 2;

                    //         } else if (categoryName == "Rajshahi") {
                    //             var range_id = 3;

                    //         } else if (categoryName == "Khulna") {
                    //             var range_id = 4;

                    //         } else if (categoryName == "Chattogram") {
                    //             var range_id = 5;

                    //         } else if (categoryName == "Barishal") {
                    //             var range_id = 6;

                    //         } else if (categoryName == "Dhaka") {
                    //             var range_id = 8;

                    //         } else if (categoryName == "DMA") {
                    //             var range_id = 9;

                    //         } else if (categoryName == "CMA") {
                    //             var range_id = 10;

                    //         } else if (categoryName == "Cumilla") {
                    //             var range_id = 11;

                    //         } else if (categoryName == "Mymensingh") {
                    //             var range_id = 12;

                    //         } else {
                    //             var range_id = null;
                    //         }

                    //         // Make AJAX call
                    //         $.ajax({

                    //             url: "<?php echo URL::to('member/getMemberListModal'); ?>",
                    //             type: "POST",
                    //             dataType: "json",
                    //             headers: {
                    //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]')
                    //                     .attr('content')
                    //             },
                    //             data: {
                    //                 type: 'bar_range_wise',
                    //                 range_name: categoryName,
                    //                 range_id: range_id
                    //             },
                    //             success: function(res) {
                    //                 $('#ShowModalMemberCountDetails').html(
                    //                     res.html);
                    //                 $('#memberCountDetailsModal').modal(
                    //                     'show');
                    //             },
                    //             error: function(jqXhr, ajaxOptions,
                    //                 thrownError) {
                    //                 if (jqXhr.status == 400) {
                    //                     var errorsHtml = '';
                    //                     var errors = jqXhr.responseJSON
                    //                         .message;
                    //                     $.each(errors, function(key,
                    //                         value) {
                    //                         errorsHtml += '<li>' +
                    //                             value + '</li>';
                    //                     });
                    //                     toastr.error(errorsHtml, jqXhr
                    //                         .responseJSON.heading,
                    //                         options);
                    //                 } else if (jqXhr.status == 401) {
                    //                     toastr.error(jqXhr.responseJSON
                    //                         .message, '', options);
                    //                 } else {
                    //                     toastr.error('Error',
                    //                         'Something went wrong',
                    //                         options);
                    //                 }
                    //             }
                    //         });
                    //     }
                    // }
                },
                colors: colors,
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%',
                        distributed: true,
                        //                              endingShape: 'rounded',
                        dataLabels: {
                            position: 'top', // top, center, bottom
                        },
                    },
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val;
                    },
                    offsetY: -20,
                    style: {
                        fontSize: '12px',
                        colors: ["#000"]
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    //                          colors: ['transparent']
                },
                series: [{
                    name: "<?php echo app('translator')->get('english.TRAINEES'); ?>",
                    data: countData
                }, ],
                xaxis: {
                    labels: {
                        rotate: -45,
                        style: {
                            colors: colors,
                            ontSize: '14px'
                        }
                    },
                    categories: rangeNames,
                },
                yaxis: {
                    title: {
                        text: "<?php echo app('translator')->get('english.TRAINEES'); ?>"
                    }
                },
                fill: {
                    //                          opacity: 1
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: "horizontal",
                        shadeIntensity: 0.50,
                        gradientToColors: undefined,
                        inverseColors: true,
                        opacityFrom: 0.95,
                        opacityTo: 0.95,
                        stops: [80, 50, 80]
                    },
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val;
                        }
                    }
                }
            }

            var chart = new ApexCharts(
                document.querySelector("#rangeWiseVdpMemberChart"),
                options
            );
            chart.render();
            //*************** Range Wise VDP Members BAR CHART END***************


            //***************Today, Last 7 Days, Last 30 Days VDP Member Application count BAR CHART START***************

            var options2 = {
                chart: {
                    height: 330,
                    type: 'line',
                    toolbar: {
                        show: false
                    },
                    events: {
                        dataPointSelection: function(event, chartContext, config) {

                            var absentState = config.w.config.series[0].data[config
                                .dataPointIndex];
                            var categoriesName = config.w.globals.labels[config
                                .dataPointIndex];
                        }
                    },
                },
                colors: colors,
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '50%',
                        distributed: true,
                        // endingShape: 'rounded',
                        dataLabels: {
                            position: 'top', // top, center, bottom
                        },
                    },
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return val;
                    },
                    offsetY: -20,
                    style: {
                        fontSize: '12px',
                        colors: ["#000"]
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    // colors: ['transparent']
                },
                series: [{
        
                    data: ['13250','1028','257','596' ]
                }, ],
                xaxis: {
                    labels: {
                        rotate: -45,
                        style: {
                            colors: colors,
                           
                        }
                    },
                    categories: [
                        'Basic Training', 'Advance Training', 'Youth Leadership Training', 'Project Training'
                    ],
                },
                yaxis: {
                    title: {
                        text: "<?php echo app('translator')->get('english.MEMBERS'); ?>"
                    }
                },
                fill: {
                    //                                opacity: 1
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: "horizontal",
                        shadeIntensity: 0.50,
                        gradientToColors: undefined,
                        inverseColors: true,
                        opacityFrom: 0.95,
                        opacityTo: 0.95,
                        stops: [80, 50, 80]
                    },
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val
                        }
                    }
                }
            }

            var chart2 = new ApexCharts(
                document.querySelector("#vdpMemberInfoChart"),
                options2
            );
            chart2.render();
            //***************Today, Last 7 Days, Last 30 Days VDP Member Application count BAR CHART END***************
            //*************** VDP Members Info BAR CHART END***************

        });
        //*************** All BAR CHART END***************


        // $(function() {
        //     var count1 = $(('#count-1'));
        //     var count2 = $(('#count-2'));
        //     var count3 = $(('#count-3'));
        //     var count4 = $(('#count-4'));
        //     $({
        //         Counter: 0
        //     }).animate({
        //         Counter: count1.text()
        //     }, {
        //         duration: 2000,
        //         easing: 'linear',
        //         step: function() {
        //             count1.text(Math.ceil(this.Counter));
        //         }

        //     });

        //     $({
        //         Counter: 0
        //     }).animate({
        //         Counter: count2.text()
        //     }, {
        //         duration: 2000,
        //         easing: 'linear',
        //         step: function() {
        //             count2.text(Math.ceil(this.Counter));
        //         }
        //     });

        //     $({
        //         Counter: 0
        //     }).animate({
        //         Counter: count3.text()
        //     }, {
        //         duration: 2000,
        //         easing: 'linear',
        //         step: function() {
        //             count3.text(Math.ceil(this.Counter));
        //         }
        //     });

        //     $({
        //         Counter: 0
        //     }).animate({
        //         Counter: count4.text()
        //     }, {
        //         duration: 2000,
        //         easing: 'linear',
        //         step: function() {
        //             count4.text(Math.ceil(this.Counter));
        //         }
        //     });
        //     var s1 = Snap('#animated-1');
        //     var s2 = Snap('#animated-2');
        //     var s3 = Snap('#animated-3');
        //     var s4 = Snap('#animated-4');

        //     var progress1 = $('svg#animated-1 path#progress-1');
        //     var progress2 = $('svg#animated-2 path#progress-2');
        //     var progress3 = $('svg#animated-3 path#progress-3');
        //     var progress4 = $('svg#animated-4 path#progress-4');
        //     progress1.attr({
        //         strokeDasharray: '0, 251.2'
        //     });
        //     progress2.attr({
        //         strokeDasharray: '0, 251.2'
        //     });
        //     progress3.attr({
        //         strokeDasharray: '0, 251.2'
        //     });
        //     progress4.attr({
        //         strokeDasharray: '0, 251.2'
        //     });

        // });
    </script>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/trgms/resources/views/dashboard/dashboard-view.blade.php ENDPATH**/ ?>