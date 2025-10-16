<?php
$currentControllerFunction = Route::currentRouteAction();
$currentCont = preg_match('/([a-z]*)@/i', request()->route()->getActionName(), $currentControllerFunction);
$routeName = Request::path();
$fullRouteName = Route::getFacadeRoot()->current()->uri();
$action = Route::currentRouteAction();
?>
<div class="page-sidebar-wrapper">
    <!-- BEGIN SIDEBAR -->

    <div class="page-sidebar navbar-collapse collapse">

        <ul id="addsidebarFullMenu" class="page-sidebar-menu  page-header-fixed"
            data-keep-expanded="false" data-auto-scroll="true" data-slide-speed="200"
            style="padding-top: 0px">
            <!-- BEGIN SIDEBAR TOGGLER BUTTON -->
            <li class="sidebar-toggler-wrapper hide">
                <div class="sidebar-toggler">
                    <span></span>
                </div>
            </li>
            <!-- END SIDEBAR TOGGLER BUTTON -->

            <li class="nav-item <?php echo in_array($routeName, ['ctrlpanel-dashboard']) ? 'start active open' : ''; ?>">
                <a href="<?php echo e(URL::to('/')); ?>" class="nav-link nav-toggle">
                    <i class="fas fa-chart-pie"></i>
                    <span class="title"><?php echo e(trans('english.DASHBOARD')); ?></span>

                </a>
            </li>

            
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('super-admin')): ?>
                <li class="nav-item <?php echo in_array($routeName, ['userGroupType','training-year','training-phase','training-session','center-category','allowance-category', 'grade', 'training-category', 'training','academic-level','grade-type','drop-category']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fas fa-list"></i>
                        <span class="title"><?php echo e(trans('english.TRAINING_PARAMETERS')); ?></span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">
                                    <?php if(Helper::isPermissionExists('center.index')): ?>
                                        <li class="nav-item <?php echo $routeName == 'training-year' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('training-year')); ?>" class="nav-link ">
                                                <i class="fas fa-laptop-house"></i>
                                                <span class="title"><?php echo app('translator')->get('english.TRAINING_YEAR'); ?></span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if(Helper::isPermissionExists('training-category.index')): ?>
                                        <li class="nav-item <?php echo $routeName == 'training-category' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('training-category')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title"><?php echo app('translator')->get('english.TRAINING_CATEGORY'); ?></span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if(Helper::isPermissionExists('training-category.index')): ?>
                                        <li class="nav-item <?php echo $routeName == 'training-phase' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('training-phase')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title"><?php echo app('translator')->get('english.TRAINING_PHASE'); ?></span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if(Helper::isPermissionExists('training-category.index')): ?>
                                        <li class="nav-item <?php echo $routeName == 'training-session' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('training-session')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title"><?php echo app('translator')->get('english.TRAINING_SESSION'); ?></span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    <?php if(Helper::isPermissionExists('training.index')): ?>
                                        <li class="nav-item <?php echo $routeName == 'training' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('training')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.TRAINING'); ?></span>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <?php if(Helper::isPermissionExists('training.index')): ?>
                                        <li class="nav-item <?php echo $routeName == 'center-category' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('center-category')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.CENTER_CATEGORY'); ?></span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    
                                    
                                    <li class="nav-item <?php echo $routeName == 'academic-level' ? 'start active open' : ''; ?>">
                                        <a href="<?php echo e(URL::to('academic-level')); ?>"
                                        class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.ACAEMIC_LEVEL'); ?></span>
                                        </a>
                                    </li>
                                    
                                    
                                    
                                    <li class="nav-item <?php echo $routeName == 'grade-type' ? 'start active open' : ''; ?>">
                                        <a href="<?php echo e(URL::to('grade-type')); ?>"
                                        class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.GRADE_TYPE'); ?></span>
                                        </a>
                                    </li>
                                    

                                    
                                    <li class="nav-item <?php echo $routeName == 'grade' ? 'start active open' : ''; ?>">
                                        <a href="<?php echo e(URL::to('grade')); ?>"
                                        class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.GRADE'); ?></span>
                                        </a>
                                    </li>
                                    

                                    
                                    <li class="nav-item <?php echo $routeName == 'drop_category' ? 'start active open' : ''; ?>">
                                        <a href="<?php echo e(URL::to('drop-category')); ?>"
                                        class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.DROP_CATEGORY'); ?></span>
                                        </a>
                                    </li>
                                    


                                    <?php if(Helper::isPermissionExists('training.index')): ?>
                                        <li class="nav-item <?php echo $routeName == 'allowance-category' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('allowance-category')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.ALLOWANCE_CATEGORY'); ?></span>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                    </ul>
                </li>        
            <?php endif; ?>
            
  
            
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('super-admin')): ?>     
                    <li class="nav-item <?php echo in_array($routeName, ['userGroupType', 'userGroup', 'user-permission','religion ','users','user-category','designation-management','rank-management','rank', 'center']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fas fa-list"></i>
                        <span class="title"><?php echo e(trans('english.USER_MANAGEMENT')); ?></span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">
                        

                                <?php if(Helper::isPermissionExists('academic-level.index')): ?>
                                    <li class="nav-item <?php echo $routeName == 'rank-management' ? 'start active open' : ''; ?>">
                                        <a href="<?php echo e(URL::to('rank-management')); ?>"
                                            class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.RANK_MANAGEMENT_SYSTEM'); ?></span>
                                        </a>
                                    </li>
                                 <?php endif; ?>

                                        
                                    <li class="nav-item <?php echo $routeName == 'designation-management' ? 'start active open' : ''; ?>">
                                        <a href="<?php echo e(URL::to('designation-management')); ?>"
                                            class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title"><?php echo app('translator')->get('english.DESIGNATION_MANAGEMENT'); ?></span>
                                        </a>
                                    </li>
                                    

                                    
                                    
                                        <li class="nav-item <?php echo $routeName == 'user-category' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('user-category')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title"><?php echo app('translator')->get('english.USER_CATEGORY'); ?></span>
                                            </a>
                                        </li>
                                    

                                        
                                        <li class="nav-item <?php echo $routeName == 'users' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('users')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title"><?php echo app('translator')->get('english.USERS'); ?></span>
                                            </a>
                                        </li>
                                    

                                    
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('super-admin')): ?>
                                            
                                        <li class="nav-item <?php echo $routeName == 'user-permission' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('user-permission')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title"><?php echo app('translator')->get('english.MULTI_USER_ROLE_PERMISSION'); ?></span>
                                            </a>
                                        </li>
                                        <?php endif; ?>
                            


                                    
                                        
                                        <li class="nav-item <?php echo $routeName == 'religion' ? 'start active open' : ''; ?>">
                                            <a href="<?php echo e(URL::to('religion')); ?>"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title"><?php echo app('translator')->get('english.RELIGION'); ?></span>
                                            </a>
                                        </li>
                                    
                            
                    </ul>
                    </li>
                <?php endif; ?>
            

            
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['super-admin','dca'])): ?>
                    <li class="nav-item <?php echo in_array($routeName, ['quota-setup/district-level-quota','quota-setup/upazila-level-quota','allocate-training','training-setup']) ? 'start active open' : ''; ?>">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-cog"></i>
                            <span class="title"><?php echo e(trans('english.TRAINING_CONFIGURATION')); ?></span>
                            <span class="arrow open"></span>
                        </a>

                        <ul class="sub-menu">
                                        <?php if(Helper::isPermissionExists('center.index')): ?>
                                            <li class="nav-item <?php echo $routeName == 'allocate-training' ? 'start active open' : ''; ?>">
                                                <a href="<?php echo e(URL::to('allocate-training')); ?>" class="nav-link ">
                                                    <i class="fas fa-laptop-house"></i>
                                                    <span class="title"><?php echo app('translator')->get('english.ANNUAL_TRAINING_ALLOCATION'); ?></span>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <li class="nav-item <?php echo $routeName == 'training-setup' ? 'start active open' : ''; ?>">
                                                <a href="<?php echo e(route('trainingSetup')); ?>" class="nav-link ">
                                                    <i class="fas fa-laptop-house"></i>
                                                    <span class="title"><?php echo app('translator')->get('english.TRAINING_SETUP'); ?></span>
                                                </a>
                                            </li>

                                        
                                            <li class="nav-item <?php echo in_array($routeName,['quota-setup/district-level-quota','quota-setup/upazila-level-quota']) ?'start active open' : ''; ?>">
                                                <a href="javascript:;" class="nav-link nav-toggle">
                                                    <i class="fas fa-laptop-house"></i>
                                                    <span class="title"><?php echo app('translator')->get('english.QUOTA_SETUP'); ?></span>
                                                    <span class="arrow <?php echo $routeName == 'quata-setup' ? 'open' : ''; ?>"></span>
                                                </a>


                                                <ul class="sub-menu">
                                                <li class="nav-item <?php echo e($routeName == 'quota-setup/district-level-quota' ? 'active open' : ''); ?>">
                                                        <a href="<?php echo e(URL::to('quota-setup/district-level-quota')); ?>" class="nav-link">
                                                            <i class="fas fa-list"></i>
                                                            <span class="title"><?php echo app('translator')->get('english.DISTRICT_LEVEL_QUOTA'); ?></span>
                                                        </a>
                                                    </li>


                                                    <li class="nav-item <?php echo $routeName == 'quota-setup/upazila-level-quota' ? 'active open' : ''; ?>">
                                                        <a href="<?php echo e(route('upazilaLevelQuota.index')); ?>" class="nav-link">
                                                            <i class="fas fa-list"></i>
                                                            <span class="title"><?php echo app('translator')->get('english.UPAZILA_LEVEL_QUOTA'); ?></span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>

                                        
                                
                        </ul>
                    </li>
                <?php endif; ?>
            

            
                <li class="nav-item <?php echo in_array($routeName, ['member-info']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fas fa-list"></i>
                        <span class="title"><?php echo e(trans('english.MEMBERS_INFORMATION')); ?></span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">
                        
                        <li class="nav-item <?php echo $routeName == 'member-info' ? 'start active open' : ''; ?>">
                            <a href="<?php echo e(URL::to('member-info')); ?>"
                                class="nav-link ">
                                    <i class="fas fa-chalkboard"></i>
                                        <span class="title"><?php echo app('translator')->get('english.MEMBER'); ?></span>
                            </a>
                        </li>
                        
                    </ul>
                </li>
            
    
            
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['super-admin','uavdo'])): ?>
                    <li class="nav-item  <?php echo e(in_array($routeName, ['trainee-management/trainee-enrollment','trainee-management/enrolled-result','trainee-management/course-certification']) || in_array($currentControllerFunction[1],['CourseCertificationController']) ? 'start active open' : ''); ?>">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fas fa-list"></i>
                            <span class="title"><?php echo e(trans('english.TRAINEE_MANAGEMENT')); ?></span>
                            <span class="arrow open"></span>
                        </a>

                        <ul class="sub-menu">
                            <li class="nav-item <?php echo $routeName =='trainee-management/trainee-enrollment' ? 'start active open' : ''; ?>">
                                <a href="<?php echo e(route('enrollment')); ?>"
                                    class="nav-link ">
                                        <i class="fas fa-chalkboard"></i>
                                            <span class="title"><?php echo app('translator')->get('english.TRAINEE_ENROLLMENT'); ?></span>
                                </a>
                            </li>
  
                            <li class="nav-item <?php echo $routeName == 'trainee-management/enrolled-result' ? 'start active open' : ''; ?>">
                                <a href="<?php echo e(route('enrolledResult')); ?>" class="nav-link ">
                                    <i class="fas fa-chalkboard"></i>
                                    <span class="title"><?php echo app('translator')->get('english.RESULT_SUBMISSION'); ?></span>
                                </a>
                            </li>

                            <li class="nav-item <?php echo e($currentControllerFunction[1]=="CourseCertificationController" ?  'start active open' : ''); ?>">
                                <a href="<?php echo e(route('courseCertification.index')); ?>" class="nav-link ">
                                    <i class="fas fa-chalkboard"></i>
                                    <span class="title"><?php echo app('translator')->get('english.COURSE_CERTIFICATION'); ?></span>
                                </a>
                            </li>
                        </ul>
                        
                    </li>
                <?php endif; ?>



          
                    <li class="nav-item <?php echo in_array($routeName, ['trainee-management/get-enrollment-request','trainee-management/get-result-request']) ? 'start active open' : ''; ?>">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fas fa-list"></i>
                            <span class="title"><?php echo e(trans('english.VERIFY_REQUEST')); ?></span>
                            <span class="arrow open"></span>
                        </a>

                        <ul class="sub-menu">
                            <li class="nav-item <?php echo $routeName =='trainee-management/get-enrollment-request' ? 'start active open' : ''; ?>">
                                <a href="<?php echo e(route('getEnrollmentRequest')); ?>"
                                    class="nav-link ">
                                        <i class="fas fa-chalkboard"></i>
                                            <span class="title"><?php echo app('translator')->get('english.ENROLLMENT_REQUEST'); ?></span>
                                </a>
                            </li>

                              <li class="nav-item <?php echo $routeName =='trainee-management/get-result-request' ? 'start active open' : ''; ?>">
                                <a href="<?php echo e(route('getResultRequest')); ?>"
                                    class="nav-link ">
                                        <i class="fas fa-chalkboard"></i>
                                            <span class="title"><?php echo app('translator')->get('english.RESULT'); ?> <?php echo app('translator')->get('english.REQUEST'); ?></span>
                                </a>
                            </li>

                        </ul>
                    </li>
             
            

        </ul>


        <!-- END SIDEBAR MENU -->
    </div>

    <!-- END SIDEBAR -->
</div>
<?php /**PATH /var/www/html/trgms/resources/views/includes/sidebar.blade.php ENDPATH**/ ?>