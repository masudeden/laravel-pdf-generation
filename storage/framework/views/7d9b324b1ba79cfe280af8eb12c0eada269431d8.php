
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
                            <i class="icon-badge"></i><?php echo e(__('english.GENERATE_COURSE_CERTIFICATE')); ?>

                        </div>
                         <div class="pull-right margin-top-5">
                <div class="d-flex gap-2 mt-3">
                
                <a
                        href="<?php echo e(route('courseCertification.generate', [
                        'member_id'        => $traineeId,
                        'training_year_id' => request('training_year_id'),
                        'training_id'      => request('training_id'),
                        'view'             => 'print',
                        ])); ?>"
                        class="btn btn-lg text-white fw-semibold shadow-sm border-0"
                        style="background: linear-gradient(135deg, #17a2b8, #0dcaf0); transition: all 0.3s;"
                        title="Print Certificate"
                        target="_blank"
                        rel="noopener"
                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(13, 202, 240, 0.4)'"
                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                >
                        <i class="fas fa-print me-2"></i> Print Certificate
                </a>

                
                <a
                        href="<?php echo e(route('pdfCertification.generate', [
                        'traineeId'        => $traineeId,
                        'training_year_id' => request('training_year_id'),
                        'training_id'      => request('training_id'),
                        'view'             => 'pdf',
                        ])); ?>"
                        class="btn btn-lg text-white fw-semibold shadow-sm border-0"
                        style="background: linear-gradient(135deg, #dc3545, #ff4b5c); transition: all 0.3s;"
                        title="Download Certificate PDF"
                        target="_blank"
                        rel="noopener"
                        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 15px rgba(220, 53, 69, 0.4)'"
                        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none'"
                >
                        <i class="fas fa-file-pdf me-2"></i> Download PDF
                </a>
                </div>


                                
                             
                         </div>
                    </div>
                    <div class="portlet-body">
  
                    <div class=" container-fluid certificate-background-div">

                         
                       <div class=" container-fluid  margin-custom mar" style="--custom-size:50px">

                            
                            <div class="margin-top-20 display-flex justify-content-between">
                                <div class="text-left">
                                    
                                        <img src="<?php echo e("http://".env('AVMIS_HOST')."/avmis/public/storage/{$traineeInfo->member->photo}"); ?>" height="100px" width="100px" alt="no_image" >          
                                </div>
                                <div class="display-flex justify-content-center">

                                    <img src="<?php echo e(asset('public/img/svg/bd_govt_logo.svg')); ?>" height="100px" width="100px" alt="no_image">
                                        
                                </div>
                               
                                <div>
                                         <?php
                                                $certificateNo = "{$trainingInfo->code}-". str_pad($traineeRank+1, 6, '0', STR_PAD_LEFT) ;
                                        ?>
                                    <fieldset >
                                             
                                            <legend class="certificate-font"><?php echo app('translator')->get('english.CERTIFICATE_NO'); ?></legend>
                                            <span><?php echo e($certificateNo); ?></span> 
                                          
                                      
                                    </fieldset>
                                    

                                </div>

                            </div>

                            
                            <div class="certificate-font">
                                
                                   <div>
                                        <div class="text-center certificate-title"> <span><?php echo app('translator')->get('english.GOVT_NAME_BD'); ?></span> </div>
                                        <div class="text-center certificate-title"><span><?php echo app('translator')->get('english.BD_ANSAR_AND_VDP_TITLE'); ?></span></div>
                                        <div class="text-center margin-top-20 margin-bottom-10">
                                            <span class=" border border-radius-20 font-hg text-white " style="background-color: #086D38">VDP-TDP <?php echo app('translator')->get('english.TRAINING_CERTIFICATE'); ?></span>
                                        </div>

                                   </div>

                                   

                                    <div class="margin-top-20 certificate-content">
                                        
                                        <div class="dot-border5 border-radius-3 padding-10">
                                            <span class="text-bold "><?php echo app('translator')->get('english.COURSE_NAME'); ?>:</span>
                                            <span><?php echo e($traineeInfo->training->title); ?></span>
                                        </div>
                                        <div class="margin-top-20">

                                                <span ><?php echo app('translator')->get('english.DESIGNATION'); ?></span>
                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span>VDP Member</span>
                                                </p>
                                            
                                                <span><?php echo app('translator')->get('english.NAME'); ?></span>

                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($traineeInfo->member->memberNidInfo->name); ?></span>
                                                </p>

                                        </div>
                                        <div>

                                                <span ><?php echo app('translator')->get('english.FATHERS'); ?>/<?php echo app('translator')->get('english.HUSBANDS'); ?> <?php echo app('translator')->get('english.NAME'); ?> : </span>
                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($traineeInfo->member->memberNidInfo->fathers_name); ?></span>
                                                </p>
                                            
                                                <span><?php echo app('translator')->get('english.MOTHERS_NAME'); ?></span>

                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($traineeInfo->member->memberNidInfo->mothers_name); ?></span>
                                                </p>

                                        </div>
                                        <div>

                                                <span ><?php echo app('translator')->get('english.WARD'); ?>/<?php echo app('translator')->get('english.UNION'); ?></span>
                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($traineeInfo->member->permanentAddress->union?->name ?? $traineeInfo->member->permanentAddress->ward->name); ?></span>
                                                </p>
                                            
                                                <span><?php echo app('translator')->get('english.POST_OFFICE'); ?></span>

                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($traineeInfo->member->permanentAddress->post_office); ?></span>
                                                </p>

                                                <span><?php echo app('translator')->get('english.UPAZILA'); ?></span>

                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($traineeInfo->member->permanentAddress->upazila->name); ?></span>
                                                </p>

                                        </div>
                                        <div>

                                                <span ><?php echo app('translator')->get('english.CITY_CORPORATION'); ?>/<?php echo app('translator')->get('english.MUNICIPALITY'); ?></span>
                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($traineeInfo->member->permanentAddress->cityCorporation?->name ?? $traineeInfo->member->permanentAddress->pourashava?->name ?? 'N/A'); ?></span>
                                                </p>
                                            
                                                <span><?php echo app('translator')->get('english.DISTRICT'); ?></span>

                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($traineeInfo->member->permanentAddress->district->name); ?></span>
                                                </p>

                                        </div>
                                        <div >

                                                <span >has successfully completed the course held from</span>
                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($trainingConfigurationInfo->start_date); ?></span>
                                                </p>
                                            
                                                <span>to</span>

                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($trainingConfigurationInfo->end_date); ?></span>
                                                </p>
                                                <span>of</span>

                                                <p class="certificate-dotted-line inline-block text-center">
                                                        <span><?php echo e($trainingConfigurationInfo->duration ??''); ?></span>
                                                </p>

                                                <span>days</span>

                                        </div>
                                        <div >

                                                <span >at</span>
                                                <p class="certificate-dotted-line inline-block text-center padding-5">
                                                        <span><?php echo e('-'); ?></span>
                                                </p>
                                            

                                        </div>
                                    </div>
                                    

                                    
                                    <div class=" display-flex justify-content-between margin-top-40">

                                        <div class="">
                                            <div style="border-top:2px solid black" class="inline-block">
                                                <span>Course Adjutant</span>
                                            </div>
                                        </div>
                                        <div class="display-flex justify-content-center">
                                            <span> <?php echo QrCode::size(90)->eye('circle')->generate("Certificate Number: {$certificateNo} \nName:{$traineeInfo->member->memberNidInfo->name}\nNID:{$traineeInfo->member->memberNidInfo->nid_no}\nPhone:{$traineeInfo->member->mobile_no}\nCourse Name: {$traineeInfo->training->title}"); ?></span>

                                        </div>
                                        <div class="text-right">
                                            <div style="border-top:2px solid black" class="inline-block padding-10 margin-right-10">
                                                <span>Course OIC</span>
                                            </div>
                                        </div>

                                    </div>
                                    

                            </div>
                      </div>
                    
                    </div>
                       
                    </div>
                    
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY -->

  
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.default', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/html/trgms/resources/views/traineeManagement/course-certification/generate-certificate.blade.php ENDPATH**/ ?>