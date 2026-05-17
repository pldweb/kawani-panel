<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CrudController;
use App\Http\Controllers\Api\V1\DashboardController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::middleware('throttle:auth-api')->group(function () {
        Route::post('auth/login', [AuthController::class, 'login']);
        Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);
    });

    Route::middleware(['auth:sanctum', 'throttle:api'])->group(function () {
        Route::get('auth/me', [AuthController::class, 'me']);
        Route::post('auth/refresh', [AuthController::class, 'refresh']);
        Route::post('auth/logout', [AuthController::class, 'logout']);

        Route::get('dashboard/summary', [DashboardController::class, 'summary']);

        foreach ([
            'roles',
            'permissions',
            'employees',
            'employee-documents',
            'employee-position-histories',
            'departments',
            'positions',
            'work-locations',
            'work-schedules',
            'employee-schedules',
            'attendances',
            'leave-types',
            'leave-balances',
            'leave-requests',
            'leave-approvals',
            'salary-components',
            'employee-salary-components',
            'payroll-periods',
            'payroll-runs',
            'payslips',
            'payslip-items',
            'education-levels',
            'skills',
            'employee-educations',
            'employee-skills',
            'announcements',
            'performance-periods',
            'performance-reviews',
            'job-postings',
            'job-applications',
        ] as $resource) {
            Route::get($resource, [CrudController::class, 'index'])->defaults('resource', $resource);
            Route::post($resource, [CrudController::class, 'store'])->defaults('resource', $resource);
            Route::get($resource.'/{id}', [CrudController::class, 'show'])->defaults('resource', $resource);
            Route::patch($resource.'/{id}', [CrudController::class, 'update'])->defaults('resource', $resource);
            Route::delete($resource.'/{id}', [CrudController::class, 'destroy'])->defaults('resource', $resource);
        }
    });
});
