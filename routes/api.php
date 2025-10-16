<?php

use App\Http\Controllers\Api\MembersApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.verify'])->group(function () {

    //Registration
    Route::get('apply-instruction', [MembersApiController::class, 'applyInstruction'])->name('members.applyInstruction');
    Route::post('send-otp', [MembersApiController::class, 'sendOtp'])->name('members.sendOtp');
    Route::post('otp-verification', [MembersApiController::class, 'otpVerificationAndGetNidInfo'])->name('members.otpVerificationAndGetNidInfo');
    Route::get('get-basic-info', [MembersApiController::class, 'getBasicInfo'])->name('members.getBasicInfo');
    Route::post('saved-all-info', [MembersApiController::class, 'saveAllInfo'])->name('members.saveAllInfo');

    Route::post('get-district', [MembersApiController::class, 'getDistrict'])->name('members.getDistrict');
    Route::post('get-city-corporation', [MembersApiController::class, 'getCityCorporation'])->name('members.getCityCorporation');
    Route::post('get-upazila', [MembersApiController::class, 'getUpazila'])->name('members.getUpazila');
    Route::post('get-thana', [MembersApiController::class, 'getThana'])->name('members.getThana');
    Route::post('get-pourashava', [MembersApiController::class, 'getPourashava'])->name('members.getPourashava');
    Route::post('get-union', [MembersApiController::class, 'getUnion'])->name('members.getUnion');
    Route::post('get-ward', [MembersApiController::class, 'getWard'])->name('members.getWard');
    Route::get('trainings', [MembersApiController::class, 'getTrainingList'])->name('members.getTrainingList');
    Route::post('otp-send-forgot-password', [MembersApiController::class, 'otpSendForgotPassword'])->name('members.otpSendForgotPassword');
    Route::post('reset-password-otp-verify', [MembersApiController::class, 'resetPasswordOtpVerify'])->name('members.resetPasswordOtpVerify');
    Route::post('reset-password', [MembersApiController::class, 'resetPassword'])->name('members.resetPassword');
    Route::get('contact-info', [MembersApiController::class, 'contactInfo'])->name('contactInfo');
    Route::get('history', [MembersApiController::class, 'history'])->name('history');
    Route::get('scroll-message', [MembersApiController::class, 'scrollMessage'])->name('scrollMessage');
    Route::get('get-menu', [MembersApiController::class, 'getMenu'])->name('getMenu');


    // Sign In
    Route::post('sign-in', [MembersApiController::class, 'signin'])->name('members.signed-in');

    Route::middleware('auth:sanctum')->group(function () {
        // Logout
        Route::post('logout', [MembersApiController::class, 'logout'])->name('members.logout');

        // Frontend Dashboard
        Route::get('home', [MembersApiController::class, 'home'])->name('home');
        Route::get('members-profile', [MembersApiController::class, 'memberProfile'])->name('members.profile');
        Route::get('members-profile-edit', [MembersApiController::class, 'memberProfileEdit'])->name('members.membersProfileEdit');
        Route::post('members-profile-update', [MembersApiController::class, 'updateMembersProfile'])->name('members.updateMembersProfile');
        Route::post('members-login-credential-update', [MembersApiController::class, 'updateMembersLoginCredential'])->name('members.updateMembersLoginCredential');
    });
});
