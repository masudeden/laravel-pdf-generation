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
                <a href="{{ URL::to('/') }}" class="nav-link nav-toggle">
                    <i class="fas fa-chart-pie"></i>
                    <span class="title">{{ trans('english.DASHBOARD') }}</span>

                </a>
            </li>

            {{-- Start Training Parameters --}}
            @can('super-admin')
                <li class="nav-item <?php echo in_array($routeName, ['userGroupType','training-year','training-phase','training-session','center-category','allowance-category', 'grade', 'training-category', 'training','academic-level','grade-type','drop-category']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fas fa-list"></i>
                        <span class="title">{{ trans('english.TRAINING_PARAMETERS') }}</span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">
                                    @if (Helper::isPermissionExists('center.index'))
                                        <li class="nav-item <?php echo $routeName == 'training-year' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('training-year') }}" class="nav-link ">
                                                <i class="fas fa-laptop-house"></i>
                                                <span class="title">@lang('english.TRAINING_YEAR')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('training-category.index'))
                                        <li class="nav-item <?php echo $routeName == 'training-category' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('training-category') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title">@lang('english.TRAINING_CATEGORY')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('training-category.index'))
                                        <li class="nav-item <?php echo $routeName == 'training-phase' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('training-phase') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title">@lang('english.TRAINING_PHASE')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('training-category.index'))
                                        <li class="nav-item <?php echo $routeName == 'training-session' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('training-session') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title">@lang('english.TRAINING_SESSION')</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Helper::isPermissionExists('training.index'))
                                        <li class="nav-item <?php echo $routeName == 'training' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('training') }}"
                                                class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.TRAINING')</span>
                                            </a>
                                        </li>
                                    @endif

                                    @if (Helper::isPermissionExists('training.index'))
                                        <li class="nav-item <?php echo $routeName == 'center-category' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('center-category') }}"
                                                class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.CENTER_CATEGORY')</span>
                                            </a>
                                        </li>
                                    @endif
                                    
                                    
                                    {{-- @if (Helper::isPermissionExists('academic-level.index')) --}}
                                    <li class="nav-item <?php echo $routeName == 'academic-level' ? 'start active open' : ''; ?>">
                                        <a href="{{ URL::to('academic-level') }}"
                                        class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.ACAEMIC_LEVEL')</span>
                                        </a>
                                    </li>
                                    {{-- @endif --}}
                                    
                                    {{-- @if (Helper::isPermissionExists('academic-level.index')) --}}
                                    <li class="nav-item <?php echo $routeName == 'grade-type' ? 'start active open' : ''; ?>">
                                        <a href="{{ URL::to('grade-type') }}"
                                        class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.GRADE_TYPE')</span>
                                        </a>
                                    </li>
                                    {{-- @endif --}}

                                    {{-- @if (Helper::isPermissionExists('academic-level.index')) --}}
                                    <li class="nav-item <?php echo $routeName == 'grade' ? 'start active open' : ''; ?>">
                                        <a href="{{ URL::to('grade') }}"
                                        class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.GRADE')</span>
                                        </a>
                                    </li>
                                    {{-- @endif --}}

                                    {{-- @if (Helper::isPermissionExists('academic-level.index')) --}}
                                    <li class="nav-item <?php echo $routeName == 'drop_category' ? 'start active open' : ''; ?>">
                                        <a href="{{ URL::to('drop-category') }}"
                                        class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.DROP_CATEGORY')</span>
                                        </a>
                                    </li>
                                    {{-- @endif --}}


                                    @if (Helper::isPermissionExists('training.index'))
                                        <li class="nav-item <?php echo $routeName == 'allowance-category' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('allowance-category') }}"
                                                class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.ALLOWANCE_CATEGORY')</span>
                                            </a>
                                        </li>
                                    @endif
                    </ul>
                </li>        
            @endcan
            {{-- End Training Parameters --}}
  
            {{-- Start User Management  --}}
                @can('super-admin')     
                    <li class="nav-item <?php echo in_array($routeName, ['userGroupType', 'userGroup', 'user-permission','religion ','users','user-category','designation-management','rank-management','rank', 'center']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fas fa-list"></i>
                        <span class="title">{{ trans('english.USER_MANAGEMENT') }}</span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">
                        

                                @if (Helper::isPermissionExists('academic-level.index'))
                                    <li class="nav-item <?php echo $routeName == 'rank-management' ? 'start active open' : ''; ?>">
                                        <a href="{{ URL::to('rank-management') }}"
                                            class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.RANK_MANAGEMENT_SYSTEM')</span>
                                        </a>
                                    </li>
                                 @endif

                                        {{-- @if (Helper::isPermissionExists('academic-level.index')) --}}
                                    <li class="nav-item <?php echo $routeName == 'designation-management' ? 'start active open' : ''; ?>">
                                        <a href="{{ URL::to('designation-management') }}"
                                            class="nav-link ">
                                                <i class="fas fa-chalkboard"></i>
                                                <span class="title">@lang('english.DESIGNATION_MANAGEMENT')</span>
                                        </a>
                                    </li>
                                    {{-- @endif --}}

                                    
                                    {{-- @if (Helper::isPermissionExists('user_category.index')) --}}
                                        <li class="nav-item <?php echo $routeName == 'user-category' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('user-category') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title">@lang('english.USER_CATEGORY')</span>
                                            </a>
                                        </li>
                                    {{-- @endif --}}

                                        {{-- @if (Helper::isPermissionExists('user-management.index')) --}}
                                        <li class="nav-item <?php echo $routeName == 'users' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('users') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title">@lang('english.USERS')</span>
                                            </a>
                                        </li>
                                    {{-- @endif --}}

                                    
                                        @can('super-admin')
                                            
                                        <li class="nav-item <?php echo $routeName == 'user-permission' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('user-permission') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title">@lang('english.MULTI_USER_ROLE_PERMISSION')</span>
                                            </a>
                                        </li>
                                        @endcan
                            


                                    
                                        {{-- @if (Helper::isPermissionExists('religion.index')) --}}
                                        <li class="nav-item <?php echo $routeName == 'religion' ? 'start active open' : ''; ?>">
                                            <a href="{{ URL::to('religion') }}"
                                                class="nav-link ">
                                                <i class="fas fa-sitemap"></i>
                                                <span class="title">@lang('english.RELIGION')</span>
                                            </a>
                                        </li>
                                    {{-- @endif --}}
                            
                    </ul>
                    </li>
                @endcan
            {{-- End User Management --}}

            {{-- Start Training Configuration --}}
                @canany(['super-admin','dca'])
                    <li class="nav-item <?php echo in_array($routeName, ['quota-setup/district-level-quota','quota-setup/upazila-level-quota','allocate-training','training-setup']) ? 'start active open' : ''; ?>">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fa fa-cog"></i>
                            <span class="title">{{ trans('english.TRAINING_CONFIGURATION') }}</span>
                            <span class="arrow open"></span>
                        </a>

                        <ul class="sub-menu">
                                        @if (Helper::isPermissionExists('center.index'))
                                            <li class="nav-item <?php echo $routeName == 'allocate-training' ? 'start active open' : ''; ?>">
                                                <a href="{{ URL::to('allocate-training') }}" class="nav-link ">
                                                    <i class="fas fa-laptop-house"></i>
                                                    <span class="title">@lang('english.ANNUAL_TRAINING_ALLOCATION')</span>
                                                </a>
                                            </li>
                                        @endif

                                        <li class="nav-item <?php echo $routeName == 'training-setup' ? 'start active open' : ''; ?>">
                                                <a href="{{ route('trainingSetup') }}" class="nav-link ">
                                                    <i class="fas fa-laptop-house"></i>
                                                    <span class="title">@lang('english.TRAINING_SETUP')</span>
                                                </a>
                                            </li>

                                        {{-- @if (Helper::isPermissionExists('center.index')) --}}
                                            <li class="nav-item <?php echo in_array($routeName,['quota-setup/district-level-quota','quota-setup/upazila-level-quota']) ?'start active open' : ''; ?>">
                                                <a href="javascript:;" class="nav-link nav-toggle">
                                                    <i class="fas fa-laptop-house"></i>
                                                    <span class="title">@lang('english.QUOTA_SETUP')</span>
                                                    <span class="arrow <?php echo $routeName == 'quata-setup' ? 'open' : ''; ?>"></span>
                                                </a>


                                                <ul class="sub-menu">
                                                <li class="nav-item {{ $routeName == 'quota-setup/district-level-quota' ? 'active open' : '' }}">
                                                        <a href="{{ URL::to('quota-setup/district-level-quota') }}" class="nav-link">
                                                            <i class="fas fa-list"></i>
                                                            <span class="title">@lang('english.DISTRICT_LEVEL_QUOTA')</span>
                                                        </a>
                                                    </li>


                                                    <li class="nav-item <?php echo $routeName == 'quota-setup/upazila-level-quota' ? 'active open' : ''; ?>">
                                                        <a href="{{ route('upazilaLevelQuota.index') }}" class="nav-link">
                                                            <i class="fas fa-list"></i>
                                                            <span class="title">@lang('english.UPAZILA_LEVEL_QUOTA')</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>

                                        {{-- @endif --}}
                                
                        </ul>
                    </li>
                @endcanany
            {{-- End Training Configuration --}}

            {{-- Start Member Info --}}
                <li class="nav-item <?php echo in_array($routeName, ['member-info']) ? 'start active open' : ''; ?>">
                    <a href="javascript:;" class="nav-link nav-toggle">
                        <i class="fas fa-list"></i>
                        <span class="title">{{ trans('english.MEMBERS_INFORMATION') }}</span>
                        <span class="arrow open"></span>
                    </a>

                    <ul class="sub-menu">
                        {{-- @if (Helper::isPermissionExists('academic-level.index')) --}}
                        <li class="nav-item <?php echo $routeName == 'member-info' ? 'start active open' : ''; ?>">
                            <a href="{{ URL::to('member-info') }}"
                                class="nav-link ">
                                    <i class="fas fa-chalkboard"></i>
                                        <span class="title">@lang('english.MEMBER')</span>
                            </a>
                        </li>
                        {{-- @endif --}}
                    </ul>
                </li>
            {{-- End Member Info --}}
    
            {{--    Start Trainee Management  --}}
                @canany(['super-admin','uavdo'])
                    <li class="nav-item  {{ in_array($routeName, ['trainee-management/trainee-enrollment','trainee-management/enrolled-result','trainee-management/course-certification']) || in_array($currentControllerFunction[1],['CourseCertificationController']) ? 'start active open' : ''}}">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fas fa-list"></i>
                            <span class="title">{{ trans('english.TRAINEE_MANAGEMENT') }}</span>
                            <span class="arrow open"></span>
                        </a>

                        <ul class="sub-menu">
                            <li class="nav-item <?php echo $routeName =='trainee-management/trainee-enrollment' ? 'start active open' : ''; ?>">
                                <a href="{{ route('enrollment') }}"
                                    class="nav-link ">
                                        <i class="fas fa-chalkboard"></i>
                                            <span class="title">@lang('english.TRAINEE_ENROLLMENT')</span>
                                </a>
                            </li>
  
                            <li class="nav-item <?php echo $routeName == 'trainee-management/enrolled-result' ? 'start active open' : ''; ?>">
                                <a href="{{ route('enrolledResult') }}" class="nav-link ">
                                    <i class="fas fa-chalkboard"></i>
                                    <span class="title">@lang('english.RESULT_SUBMISSION')</span>
                                </a>
                            </li>

                            <li class="nav-item {{$currentControllerFunction[1]=="CourseCertificationController" ?  'start active open' : '' }}">
                                <a href="{{ route('courseCertification.index') }}" class="nav-link ">
                                    <i class="fas fa-chalkboard"></i>
                                    <span class="title">@lang('english.COURSE_CERTIFICATION')</span>
                                </a>
                            </li>
                        </ul>
                        
                    </li>
                @endcanany



          
                    <li class="nav-item <?php echo in_array($routeName, ['trainee-management/get-enrollment-request','trainee-management/get-result-request']) ? 'start active open' : ''; ?>">
                        <a href="javascript:;" class="nav-link nav-toggle">
                            <i class="fas fa-list"></i>
                            <span class="title">{{ trans('english.VERIFY_REQUEST') }}</span>
                            <span class="arrow open"></span>
                        </a>

                        <ul class="sub-menu">
                            <li class="nav-item <?php echo $routeName =='trainee-management/get-enrollment-request' ? 'start active open' : ''; ?>">
                                <a href="{{ route('getEnrollmentRequest') }}"
                                    class="nav-link ">
                                        <i class="fas fa-chalkboard"></i>
                                            <span class="title">@lang('english.ENROLLMENT_REQUEST')</span>
                                </a>
                            </li>

                              <li class="nav-item <?php echo $routeName =='trainee-management/get-result-request' ? 'start active open' : ''; ?>">
                                <a href="{{ route('getResultRequest') }}"
                                    class="nav-link ">
                                        <i class="fas fa-chalkboard"></i>
                                            <span class="title">@lang('english.RESULT') @lang('english.REQUEST')</span>
                                </a>
                            </li>

                        </ul>
                    </li>
             
            {{-- End Trainee Management --}}

        </ul>


        <!-- END SIDEBAR MENU -->
    </div>

    <!-- END SIDEBAR -->
</div>
