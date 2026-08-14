<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\DeviceController;
use App\Http\Controllers\Api\StudentBiometricController;
use App\Http\Controllers\Api\SyncController;

Route::get(
    '/health',
    function () {
        return response()->json([
            'success' => true,
            'service' => 'SchoolBio API',
            'status' => 'online',
            'version' => '1.0.0',
            'server_time' =>
                now()->toIso8601String(),
        ]);
    }
);

Route::middleware(
    'device.auth'
)
    ->group(function () {

        Route::get(
            '/device/status',
            [DeviceController::class, 'status']
        );

        Route::get(
            '/sync/bootstrap',
            [SyncController::class, 'bootstrap']
        );

        Route::post(
            '/attendance',
            [AttendanceController::class, 'store']
        );

        /*
         * =====================================================
         * BIOMETRÍA
         * =====================================================
         */

        Route::get(
            '/sync/students/{student}/fingerprint',
            [
                StudentBiometricController::class,
                'show',
            ]
        );
        
        

        Route::post(
            '/sync/students/{student}/fingerprint',
            [
                StudentBiometricController::class,
                'store',
            ]
        );
        
        
        
    
    });