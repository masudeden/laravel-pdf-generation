<?php $__env->startSection('content'); ?>
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content">

        <!-- BEGIN PORTLET-->
        <?php echo $__env->make('includes.flash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <!-- END PORTLET-->
        <div class="row">
            <div class="col-md-12">
                <div class="portlet box green">
                    <div class="portlet-title">
                        <div class="caption">
                            <i class="icon-badge"></i><?php echo e(__('english.COURSE_CERTIFICATION')); ?>

                        </div>
                    </div>
                    <div class="portlet-body">
                        <?php echo Form::open(['group' => 'form', 'url' => '#', 'class' => 'form-horizontal', 'id' => 'submitForm']); ?>

                        <div class="row container">
                            <div class="form-group col-md-4">
                                <label class="control-label col-md-6" for="trainingYearId"><?php echo app('translator')->get('english.TRAINING_YEAR'); ?> :</label>
                                <div class="col-md-6 ">
                                    <div class="control-label pull-left"> <strong> <?php echo e($activeTrainingYear->title); ?>

                                        </strong>
                                        <?php echo Form::hidden('training_year_id', $activeTrainingYear->id, ['id' => 'trainingYearId']); ?>

                                    </div>
                                </div>
                            </div>
                            <div class="form-group col-md-4">
                                <label class="col-md-4 control-label"><?php echo e(__('english.TRAINING')); ?> :<span class="required">
                                        *</span></label>
                                <div class="col-md-8">
                                    
                                    <?php echo e(Form::select('training_id', $annualTrainingList->prepend(trans('english.SELECT_TRAINING_OPT'), '0'), Request::get('training_id'), ['class' => 'form-control dopdownselect', 'id' => 'trainingId'])); ?>

                                    <div id="training_id-error"></div> 
                                </div>
                            </div>


                            <div class="form-group col-md-4">

                                <div id="showPhases" class="display-none">

                                    <label class="col-md-4 control-label"><?php echo e(__('english.PHASE')); ?> :<span class="required"> *</span></label>

                                    <div class="col-md-8" id="showDropDownList">
                                        <div id="training_id-error"></div>
                                    </div>


                                </div>

                            </div>
                        
                        </div>
                        
                        <div id="traineeTable">

                        </div>
                        
                        <?php echo Form::close(); ?>

                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

    <script type="text/javascript">
        $(document).ready(function() {

              $(".tooltips").tooltip();

            $(document).on('change',"#trainingId", function() {
                $("#traineeTable").html('');
                let trainingId = $(this).val();
                let trainingYearId = $("#trainingYearId").val();

                if (trainingId == 0) {
                    $('#showPhases').addClass('display-none'); // optional: phases dropdown hide  
                }
                if (trainingId != 0) {
                    $.ajax({
                        url: "<?php echo e(route('getPhase')); ?>",
                        type: "POST",
                        datatype: 'json',
                        data: {
                            _token: "<?php echo e(csrf_token()); ?>",
                            training_id: trainingId,
                            training_year_id: trainingYearId,
                        },
                        beforeSend: function() {
                            App.blockUI({
                                boxed: true,
                                zIndex: 20000,
                            });
                        },
                        success: function(res) {
                            $('#showDropDownList').html(res.html);
                            if (res.html.length !== 0) {
                                $('#showPhases').removeClass('display-none');
                            } else {
                                $('#showPhases').addClass('display-none');
                                getTraineeListView(trainingYearId, trainingId);
                            }
                            App.unblockUI();
                        },
                        error: function(jqXhr, ajaxOptions, thrownError) {
                            console.log(thrownError);
                        }
                    });
                }
            });

            $(document).on('change', "#phaseId", function() {
                $("#traineeTable").html('');
                let trainingYearId = $("#trainingYearId").val();
                let trainingId = $("#trainingId").val();
                let phaseId = $(this).val();

                if (trainingId != 0 && phaseId != 0) {
                    getTraineeListView(trainingYearId, trainingId, phaseId);
                } else {
                    $('#showPhases').addClass('display-none'); // optional: phases dropdown hide
                }
            });
            //render table
            function getTraineeListView(trainingYearId, trainingId, phaseId = null) {
                $.ajax({
                    url: "<?php echo e(route('courseCertification.getTrainees')); ?>",
                    type: "POST",
                    data: {
                         _token: "<?php echo e(csrf_token()); ?>",
                        training_year_id: trainingYearId,
                        training_id: trainingId,
                        phase_id: phaseId
                    },
                    beforeSend: function() {
                        App.blockUI({
                            boxed: true,
                            zIndex: 20000,
                        });
                    },
                    success: function(res) {
                        $('#traineeTable').html(res.html);
                        App.unblockUI();

                        $("#TrainingResultList").DataTable({
                            paging: false,
                        });
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                        App.unblockUI();
                    }
                });
            }
            //check box all check
            $(document).on('change', '#checkAll', function() {
                $('.trainee-check').prop('checked', $(this).prop('checked'));
            });

            //individual check
            $(document).on('change', '.trainee-check', function() {
                if ($('.trainee-check:checked').length === $('.trainee-check').length) {
                    $('#checkAll').prop('checked', true);
                } else {
                    $('#checkAll').prop('checked', false);
                }
            });

            $(document).on('click', '.button-submit', function(e) {
                e.preventDefault();
                let trainingYearId = $("#trainingYearId").val();
                let trainingId = $("#trainingId").val();
                let phaseId = $("#phaseId").val();

                let saveMethod = $(this).attr('id');

                var form_data = new FormData($('#submitForm')[0]);
                form_data.append('saveMethod', saveMethod);

                var options = {
                    closeButton: true,
                    debug: false,
                    positionClass: "toast-bottom-right",
                    onclick: null
                };
                swal({
                    title: 'Are you sure?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, Save',
                    cancelButtonText: 'No, Cancel',
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        $.ajax({
                            url: "<?php echo e(route('enrolledResult.saveTrainingResult')); ?>",
                            type: "POST",
                            datatype: 'json',
                            cache: false,
                            contentType: false,
                            processData: false,
                            data: form_data,
                            beforeSend: function() {
                                App.blockUI({
                                    boxed: true,
                                    zIndex: 20000,
                                });
                            },
                            success: function(res) {
                                toastr.success(res.message, '', options);
                             
                                    getTraineeListView(trainingYearId, trainingId, phaseId);
                                
                                App.unblockUI();
                            },
                            error: function(jqXhr, ajaxOptions, thrownError) {
                                if (jqXhr.status == 400) {
                                    toastr.error(jqXhr.responseJSON.message, '',
                                        options);

                                } else if (jqXhr.status == 401) {
                                    toastr.error(jqXhr.responseJSON.message, '',
                                        options);

                                } else if (jqXhr.status == 422) {

                                    var errors = jqXhr.responseJSON.errors;
                                    $('.error-message').remove();

                                    $.each(errors, function(field, messages) {
                                        var errorHtml =
                                            '<div class="error-message text-danger help-block">' +
                                            messages.join('<br>') + '</div>';
                                        document.getElementById(
                                                `${field}-error`).innerHTML =
                                            errorHtml;
                                    });

                                } else {
                                    toastr.error('Error', 'Something went wrong',
                                        options);
                                }
                                App.unblockUI();
                            }
                        });
                    }

                });

            });

        });
    </script>

    <script src="<?php echo e(asset('public/js/custom.js')); ?>" type="text/javascript"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/trgms/resources/views/traineeManagement/course-certification/index.blade.php ENDPATH**/ ?>