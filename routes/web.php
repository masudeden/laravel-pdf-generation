<?php

use App\Http\Controllers\AcademicLevelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SSOController;
use App\Http\Controllers\AllowanceCategoryController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CenterCategoryController;
use App\Http\Controllers\CenterController;
use App\Http\Controllers\CourseCertificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\UserGroupController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\DropCategoryController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\GradeTypeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\QuotaSetupController;
use App\Http\Controllers\RankController;
use App\Http\Controllers\RequestVerificationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SignatureAuthorityController;
use App\Http\Controllers\TrainingCategoryController;
use App\Http\Controllers\TrainingConfigurationController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\TrainingPhaseController;
use App\Http\Controllers\TrainingResultController;
use App\Http\Controllers\TrainingSessionController;
use App\Http\Controllers\TrainingYearController;
use App\Http\Controllers\UpazilaSerialController;
use App\Http\Controllers\UserGroupTypeController;
use App\Http\Controllers\UserPermissionController;
use App\Http\Controllers\UserReligionController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\PdfController;

Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return "Cache cleared successfully";
});

    Route::get('/login', [LoginController::class, 'loginForm'])->name('loginForm');
    Route::post('/login', [LoginController::class, 'login'])->name('login');
    Route::post('login/otp-send', [LoginController::class, 'otpSend'])->name('login.otpSend');
    Route::post('login/otp-resend', [LoginController::class, 'otpReSend'])->name('login.otpReSend');
    Route::post('login/otp-verify-and-login', [LoginController::class, 'otpVerifyAndLogin'])->name('login.otpVerifyAndLogin');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function(){
            Route::post('/get-range',[ServiceController::class,'getRange'])->name('getRange');
            Route::post('/get-district',[ServiceController::class,'getDistrict'])->name('getDistrict');
            Route::post('/get-upazila',[ServiceController::class,'getUpazila'])->name('getUpazila');
            Route::post('/get-union',[ServiceController::class,'getUnion'])->name('getUnion');
            Route::post('/get-phase',[ServiceController::class,'getPhase'])->name('getPhase');

    });



    Route::group(['middleware' => ['auth']], function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::view('/users/cpself', 'users/change_password_self')->name('change_password_self.view');

        Route::post('users/cpself/', [UsersController::class, 'cpself'])->name('change_password_self.update');

        Route::view('/users/profile', 'users/user_profile_edit')->name('user_self_profile.edit');

        Route::post('users/updateProfile/', [UsersController::class, 'updateProfile'])->name('user_self_profile.update');

        Route::get('users/userSelfProfile', [UsersController::class, 'userSelfProfile'])->name('user_self_profile.view');

        Route::post('setRecordPerPage', [UsersController::class, 'setRecordPerPage']);
    });

Route::group(['middleware' => ['auth']], function () {

    Route::resource('/training-category',TrainingCategoryController::class);

    Route::post('/training-year/change-status',[TrainingYearController::class,'changeStatus'])->name('training-year.changeStatus');
    Route::resource('/training-year',TrainingYearController::class);
    Route::resource('/training-phase',TrainingPhaseController::class);
    Route::resource('/training-session',TrainingSessionController::class);

    Route::resource('/upazila-serial', UpazilaSerialController::class);
    Route::post('upazila-serial/getUpazilaList',[UpazilaSerialController::class,'getUpazilaList'])->name('upazilaSerial.getUpazilaList');  
    Route::post('upazila-serial/saveUpazilaList',[UpazilaSerialController::class,'saveUpazilaList'])->name('upazilaSerial.saveUpazilaList');  

    Route::resource('/training',TrainingController::class);
    Route::resource('/allowance-category',AllowanceCategoryController::class);
    Route::resource('/center-category',CenterCategoryController::class);

    //center
    Route::resource('/center',CenterController::class);
    Route::post('center/getCenterInfo', [CenterController::class, 'getCenterInfo'])->name('center.getCenterInfo');


    Route::resource('userGroupType', UserGroupTypeController::class);
    
    Route::resource('/academic-level',AcademicLevelController::class);
    Route::resource('/grade-type',GradeTypeController::class);
    Route::resource('/grade', GradeController::class);
    Route::resource('/drop-category',DropCategoryController::class);
    Route::resource('/signature-authority', SignatureAuthorityController::class);
    Route::resource('/rank-management',RankController::class);
    Route::resource('/designation-management', DesignationController::class);
    Route::resource('/user-category',UserGroupController::class);
    Route::resource('/users', UsersController::class);
    Route::resource('/religion', UserReligionController::class);
    Route::resource('/allowance-category',AllowanceCategoryController::class);
    Route::resource('/userGroupType', UserGroupTypeController::class);

    //avmis member web
    Route::get('/member-info',[MemberController::class, 'index'])->name('member-info');


    //   Configuration & Settings

    // Training Allocation
    Route::get('/allocate-training',[TrainingConfigurationController::class,'allocateTrainingIndex'])->name('allocateTraining');
    Route::post('/allocate-training/save',[TrainingConfigurationController::class,'saveTrainingAllocation'])->name('allocateTraining.save');

    // Training Setup  
    Route::prefix('/training-setup')->group(function(){
            Route::get('/',[TrainingConfigurationController::class,'trainingSetupView'])->name('trainingSetup');
            Route::post('/save',[TrainingConfigurationController::class,'saveTrainingSetup'])->name('trainingSetup.save');
            Route::post('/getPreviousData',[TrainingConfigurationController::class,'showTrainingSetup'])->name('trainingSetup.getPreviousData');
    });
    //session mapping
    Route::get('session-mapping', [TrainingConfigurationController::class,'sessionMappingIndex'])->name('session.mapping');
    Route::post('session-mapping/get-phase',[TrainingConfigurationController::class,'getPhaseData'])->name('session-mapping.getphase');
    Route::post('session-mapping/get-session', [TrainingConfigurationController::class,'getSession'])->name('session-mapping.getSession');
    Route::post('session-maaping/fetch-upazila-rank',[TrainingConfigurationController::class,'fetchUpazilaRank'])->name('session-mapping.fetchUpazilaRank');
    Route::post('session-mapping/session-mapping-save',[TrainingConfigurationController::class,'sessionMappingSave'])->name('session-mapping.save');
    
    // Quota Setup
    Route::prefix('/quota-setup')->group(function(){

            Route::prefix('/district-level-quota')->group(function(){
                    Route::get('/',[QuotaSetupController::class,'districtQuotaIndex'])->name('districtLevelQuota.index');
                    Route::post('/fetch-district-data',[QuotaSetupController::class,'getDistrictData'])->name('districtLevelQuota.getDistrictData');
                    Route::post('/save-quota',[QuotaSetupController::class,'saveDistrictQuota'])->name('districtLevelQuota.saveQuota');
            });
   
            Route::prefix('/upazila-level-quota')->group(function(){
                    Route::get('/',[QuotaSetupController::class,'upazilaQuotaIndex'])->name('upazilaLevelQuota.index');
                    Route::post('/fetch-upazila-data',[QuotaSetupController::class,'getUpazilaData'])->name('upazilaLevelQuota.getUpazilaData');
                    Route::post('/save-quota',[QuotaSetupController::class,'saveUpazilaQuota'])->name('upazilaLevelQuota.saveQuota');

            });

    });



    // Trainee Management 
    Route::prefix('trainee-management')->group(function(){
           
           Route::get('/trainee-enrollment',[EnrollmentController::class,'index'])->name('enrollment');
           Route::post('/training-enrollment/getPhaseDropDown',[EnrollmentController::class,'getPhaseData'])->name('enrollment.getPhaseDropDown');
           Route::post('/training-enrollment/saveEnrollment',[EnrollmentController::class,'saveEnrollment'])->name('enrollment.saveEnrollment');

           Route::get('/enrolled-result', [TrainingResultController::class, 'index'])->name('enrolledResult');
           Route::post('/enrolled-result/getPhaseDropDown',[TrainingResultController::class,'getPhaseData'])->name('enrolledResult.getPhaseDropDown');
           Route::get('/enrolled-result/fetchTraineeData',[TrainingResultController::class,'fetchTraineeData'])->name('enrolledResult.fetchTraineeData');
           Route::post('/enrolled-result/saveTrainingResult',[TrainingResultController::class,'saveTrainingResult'])->name('enrolledResult.saveTrainingResult');

           // Enrollment Request Verification 
           Route::get('/get-enrollment-request',[RequestVerificationController::class,'getEnrollmentRequest'])->name('getEnrollmentRequest');
           Route::post('/get-enrolled-trainee-list',[RequestVerificationController::class,'getEnrolledTrainees'])->name('getEnrolledTrainees');
           Route::post('/update-enrollment-request',[RequestVerificationController::class,'updateEnrollmentRequest'])->name('updateEnrollmentRequest');


           // Result  Request Verification 
           Route::get('/get-result-request',[RequestVerificationController::class,'showResultRequest'])->name('getResultRequest');
           Route::post('/get-passed-trainee-list',[RequestVerificationController::class,'showPassedTrainees'])->name('getPassesTrainees');
           Route::post('/update-result-request',[RequestVerificationController::class,'updateResultRequest'])->name('updateResultRequest');


           //Course Certification 
           Route::get('/course-certification',[CourseCertificationController::class,'index'])->name('courseCertification.index');
           Route::post('/get-certified-trainee-list',[CourseCertificationController::class,'showCertifiedTrainees'])->name('courseCertification.getTrainees');
           Route::get('/course-certification/{member_id}/generate',[CourseCertificationController::class,'generateCertificate'])->name('courseCertification.generate');
          Route::get('/pdf-certification/{traineeId}/generate', [\App\Http\Controllers\PdfController::class, 'generateCertificate'])
    ->name('pdfCertification.generate');

Route::get('/pdf-certification/{traineeId}/preview', [\App\Http\Controllers\PdfController::class, 'previewCertificate'])
    ->name('pdfCertification.preview');

        }); 

           
 

    Route::post('userGroupType/createModal', [UserGroupTypeController::class, 'createModal'])->name('userGroupType.createModal');

    Route::resource('userGroup', UserGroupController::class);

    Route::resource('users', UsersController::class);
    Route::post('users/updateUser', [UsersController::class, 'updateUser'])->name('users.updateUser');
    Route::get('users/activate/{id}/{param?}', [UsersController::class, 'active'])->name('users.statusChange');
    Route::get('users/cp/{id}/{param?}', [UsersController::class, 'change_pass'])->name('users.change_pass');
    Route::post('users/pup/', [UsersController::class, 'pup'])->name('users.passwordUpdate');

    Route::post('users/getUserInfo', [UsersController::class, 'getUserInfo'])->name('users.getUserInfo');
    Route::post('users/getUserGroupDependentData', [UsersController::class, 'getUserGroupDependentData'])->name('users.getUserGroupDependentData');

    Route::post('users/get-range', [UsersController::class, 'getRange'])->name('users.getRange');
    Route::post('users/get-district', [UsersController::class, 'getDistrict'])->name('users.getDistrict');
    Route::post('users/get-city-corporation', [UsersController::class, 'getCityCorporation'])->name('users.getCityCorporation');
    // Route::post('users/get-upazila', [UsersController::class, 'getUpazila'])->name('users.getUpazila');
    Route::post('users/get-thana', [UsersController::class, 'getThana'])->name('users.getThana');
    Route::post('users/get-pourashava', [UsersController::class, 'getPourashava'])->name('users.getPourashava');

    Route::post('users/otp-mobile-number-setup', [UsersController::class, 'otpMobileNumberSetup'])->name('users.otpMobileNumberSetup');
    Route::post('users/otp-send', [UsersController::class, 'otpSend'])->name('users.otpSend');
    Route::post('users/otp-resend', [UsersController::class, 'otpReSend'])->name('users.otpReSend');
    Route::post('users/otp-verify-and-setup-mobile', [UsersController::class, 'otpVerifyAndSetupMobile'])->name('users.otpVerifyAndSetupMobile');

    // Role Permission
    Route::get('user-permission', [UserPermissionController::class, 'index'])->name('user-permission.index');
    Route::get('user-permission/{userId}', [UserPermissionController::class, 'showPermission'])->name('user-permission.show');
    Route::post('user-permission/save', [UserPermissionController::class, 'savePermission'])->name('user-permission.save');

    //Designation
    Route::resource('designation', DesignationController::class);

    //Directorate
    // Route::resource('directorate', DirectorateController::class);

    //Rank
    Route::resource('rank', RankController::class);

    //Appointment
    Route::resource('appointment', AppointmentController::class);

    //Grade
    Route::resource('grade', GradeController::class);

    // Branch
    // Route::resource('branch', BranchController::class);



    // TrainingCategory
    Route::resource('training-category', TrainingCategoryController::class);

    // Training
    Route::resource('training', TrainingController::class);
    Route::post('training/get-category-code', [TrainingController::class, 'getCategoryCode'])->name('training.getCategoryCode');

//     // Platoon
//     Route::resource('platoon', PlatoonController::class);
//     Route::post('platoon/get-members-per-platoon', [PlatoonController::class, 'getMemberPerPlatoon'])->name('platoon.getMemberPerPlatoon');
//     Route::post('platoon/save-member-per-platoon', [PlatoonController::class, 'saveMemberPerPlatoon'])->name('platoon.saveMemberPerPlatoon');

//     // Platoon Per Ward
//     Route::resource('platoon-per-ward', PlatoonPerWardController::class);
//     Route::post('platoon-per-ward/save-platoon-per-ward', [PlatoonPerWardController::class, 'savePlatoon'])->name('platoon-per-ward.savePlatoon');

//     // Platoon Per Ward
//     Route::resource('platoon-per-ward', PlatoonPerWardController::class);
//     Route::post('platoon-per-ward/save-platoon-per-ward', [PlatoonPerWardController::class, 'savePlatoon'])->name('platoon-per-ward.savePlatoon');


//     // Office Type
//     Route::resource('officeType', OfficeTypeController::class);

//     // Office
//     Route::resource('office', OfficeController::class);
//     Route::post('office/get-union', [OfficeController::class, 'getUnion'])->name('office.getUnion');
//     Route::post('office/get-ward', [OfficeController::class, 'getWard'])->name('office.getWard');
//     Route::post('office/getOfficeInfo', [OfficeController::class, 'getOfficeInfo'])->name('office.getOfficeInfo');

//     // Registration Compliances
//     Route::resource('registration-compliance', RegistrationComplianceController::class);

//     // Registration Compliances Info
//     Route::resource('registration-compliance-info', RegistrationComplianceInfoController::class);

   

//     // otp limit config
//     Route::get('otpLimit', [OtpLimitController::class, 'index'])->name('otpLimit.index');
//     Route::post('otpLimit', [OtpLimitController::class, 'update'])->name('otpLimit.update');

  

//     // Login-Logout report
//     Route::get('login-logout-report', [LoginReportController::class, 'index'])->name('login-logout-report.index');
//     Route::post('login-logout-report/generate', [LoginReportController::class, 'generate'])->name('login-logout-report.generate');

//     // Log Report
//     Route::get('log-report/{typeId}', [LogReportController::class, 'index'])->name('log-report.index');
//     Route::post('log-report/{typeId}/generate', [LogReportController::class, 'generate'])->name('log-report.generate');

//     // SMS Log Report
//     Route::get('sms-log-report', [SmsLogReportController::class, 'index'])->name('sms-log-report.index');
//     Route::post('sms-log-report/generate', [SmsLogReportController::class, 'generate'])->name('sms-log-report.generate');

//     // NID verify Log Report
//     Route::get('nid-verify-log-report', [NidVerifyLogReportController::class, 'index'])->name('nid-verify-log-report.index');
//     Route::post('nid-verify-log-report/generate', [NidVerifyLogReportController::class, 'generate'])->name('nid-verify-log-report.generate');

//     //Traffic Report
//     Route::get('traffic-dashboard', [TrafficDashboardController::class, 'index'])->name('traffic-dashboard.index');

//     // Page wise traffic report
//     Route::get('page-wise-traffic-report', [PageWiseTrafficReportController::class, 'index'])->name('page-wise-traffic-report.index');
//     Route::post('page-wise-traffic-report/filter', [PageWiseTrafficReportController::class, 'filter'])->name('page-wise-traffic-report.filter');

//     //Date wise traffic
//     Route::get('date-wise-traffic-report', [DateWiseTrafficReportController::class, 'index'])->name('date-wise-traffic-report.index');
//     Route::post('date-wise-traffic-report/filter', [DateWiseTrafficReportController::class, 'filter'])->name('date-wise-traffic-report.filter');
//     Route::post('date-wise-traffic-report/getUniqueVisitDetails', [DateWiseTrafficReportController::class, 'getUniqueVisitDetails'])->name('date-wise-traffic-report.getUniqueVisitDetails');
//     Route::post('date-wise-traffic-report/getMorePage', [DateWiseTrafficReportController::class, 'getMorePage'])->name('date-wise-traffic-report.getMorePage');

//     //Important links
//     Route::resource('registration-instruction', RegistrationInstructionController::class);
});

Route::get('/sso-login', [SSOController::class, 'handleSSO'])->name('handleSSO');
Route::get('/sso-logout', [SSOController::class, 'handleSSOLogout'])->name('handleSSOLogout');


