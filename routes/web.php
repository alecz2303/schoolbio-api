<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\AcademicPeriodController;
use App\Http\Controllers\Admin\DeviceController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AcademicCalendarController;
use App\Http\Controllers\Admin\AbsenceJustificationController;
use App\Http\Controllers\Admin\ReportController;


Route::middleware('guest')
    ->group(function () {

        Route::get(
            '/login',
            [AuthController::class, 'showLogin']
        )->name('login');


        Route::post(
            '/login',
            [AuthController::class, 'login']
        )->name('login.store');
    });


Route::post(
    '/logout',
    [AuthController::class, 'logout']
)
    ->middleware('auth')
    ->name('logout');


Route::get('/', function () {
    return view('welcome');
});


Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {


        Route::get(
            '/',
            [DashboardController::class, 'index']
        )->name('dashboard');


        Route::get(
            '/attendances',
            [AttendanceController::class, 'index']
        )->name('attendances.index');


        /*
         * =========================================================
         * ALUMNOS
         * =========================================================
         */

        Route::get(
            '/students',
            [StudentController::class, 'index']
        )->name('students.index');


        Route::get(
            '/students/create',
            [StudentController::class, 'create']
        )->name('students.create');


        Route::post(
            '/students',
            [StudentController::class, 'store']
        )->name('students.store');


        Route::get(
            '/students/import',
            [StudentController::class, 'importForm']
        )->name('students.import');


        Route::post(
            '/students/import',
            [StudentController::class, 'importCsv']
        )->name('students.import.store');


        Route::get(
            '/students/{student}/edit',
            [StudentController::class, 'edit']
        )->name('students.edit');


        Route::put(
            '/students/{student}',
            [StudentController::class, 'update']
        )->name('students.update');


        Route::patch(
            '/students/{student}/status',
            [StudentController::class, 'toggleStatus']
        )->name('students.toggle-status');


        Route::get(
            '/students/{student}/history',
            [StudentController::class, 'history']
        )->name('students.history');


        /*
         * IMPORTANTE:
         *
         * Esta ruta debe ir después de create, import, edit,
         * history y status para evitar que Laravel intente
         * interpretar esas palabras como un {student}.
         */
        Route::get(
            '/students/{student}',
            [StudentController::class, 'show']
        )->name('students.show');


        Route::post(
            '/students/{student}/enroll-active-period',
            [EnrollmentController::class, 'enrollStudent']
        )->name('enrollments.enroll-active-period');


        Route::post(
            '/students/{student}/periods/{period}/absence-justifications',
            [
                AbsenceJustificationController::class,
                'store',
            ]
        )->name(
            'students.absence-justifications.store'
        );


        Route::delete(
            '/students/{student}/periods/{period}/absence-justifications/{justification}',
            [
                AbsenceJustificationController::class,
                'destroy',
            ]
        )->name(
            'students.absence-justifications.destroy'
        );


        /*
         * =========================================================
         * INSCRIPCIONES / PERIODOS / CALENDARIO
         * =========================================================
         */

        Route::put(
            '/periods/{period}/students/{student}/group',
            [EnrollmentController::class, 'changeGroup']
        )->name('enrollments.change-group');


        Route::put(
            '/periods/{period}/students/{student}/withdraw',
            [EnrollmentController::class, 'withdrawStudent']
        )->name('enrollments.withdraw');


        Route::get(
            '/periods/{period}/calendar',
            [AcademicCalendarController::class, 'edit']
        )->name('calendar.edit');


        Route::put(
            '/periods/{period}/calendar',
            [AcademicCalendarController::class, 'updateSetting']
        )->name('calendar.update');


        Route::post(
            '/periods/{period}/calendar/exceptions',
            [AcademicCalendarController::class, 'storeException']
        )->name('calendar.exceptions.store');


        Route::delete(
            '/periods/{period}/calendar/exceptions/{exception}',
            [AcademicCalendarController::class, 'destroyException']
        )->name('calendar.exceptions.destroy');


        /*
         * =========================================================
         * GRUPOS
         * =========================================================
         */

        Route::get(
            '/groups',
            [GroupController::class, 'index']
        )->name('groups.index');


        Route::get(
            '/groups/create',
            [GroupController::class, 'create']
        )->name('groups.create');


        Route::post(
            '/groups',
            [GroupController::class, 'store']
        )->name('groups.store');


        Route::get(
            '/groups/{group}/edit',
            [GroupController::class, 'edit']
        )->name('groups.edit');


        Route::put(
            '/groups/{group}',
            [GroupController::class, 'update']
        )->name('groups.update');


        Route::patch(
            '/groups/{group}/status',
            [GroupController::class, 'toggleStatus']
        )->name('groups.toggle-status');


        /*
         * =========================================================
         * PERIODOS
         * =========================================================
         */

        Route::get(
            '/periods',
            [AcademicPeriodController::class, 'index']
        )->name('periods.index');


        Route::get(
            '/periods/create',
            [AcademicPeriodController::class, 'create']
        )->name('periods.create');


        Route::post(
            '/periods',
            [AcademicPeriodController::class, 'store']
        )->name('periods.store');


        Route::get(
            '/periods/{period}/edit',
            [AcademicPeriodController::class, 'edit']
        )->name('periods.edit');


        Route::put(
            '/periods/{period}',
            [AcademicPeriodController::class, 'update']
        )->name('periods.update');


        Route::patch(
            '/periods/{period}/activate',
            [
                AcademicPeriodController::class,
                'activate',
            ]
        )->name(
            'periods.activate'
        );


        Route::patch(
            '/periods/{period}/finish',
            [
                AcademicPeriodController::class,
                'finish',
            ]
        )->name(
            'periods.finish'
        );


        /*
         * =========================================================
         * INSCRIPCIONES
         * =========================================================
         */

        Route::get(
            '/periods/{period}/enrollments',
            [EnrollmentController::class, 'index']
        )->name('enrollments.index');


        Route::put(
            '/periods/{period}/enrollments/bulk',
            [EnrollmentController::class, 'bulkSave']
        )->name('enrollments.bulk-save');


        Route::put(
            '/periods/{period}/enrollments/{student}',
            [EnrollmentController::class, 'save']
        )->name('enrollments.save');


        Route::delete(
            '/periods/{period}/enrollments/{student}',
            [EnrollmentController::class, 'remove']
        )->name('enrollments.remove');


        Route::post(
            '/periods/{period}/enrollments/copy-previous',
            [EnrollmentController::class, 'copyPrevious']
        )->name('enrollments.copy-previous');


        /*
         * =========================================================
         * PROMOCIONES
         * =========================================================
         */

        Route::get(
            '/periods/{period}/promotion',
            [PromotionController::class, 'index']
        )->name('promotions.index');


        Route::post(
            '/periods/{period}/promotion',
            [PromotionController::class, 'execute']
        )->name('promotions.execute');


        /*
         * =========================================================
         * DISPOSITIVOS
         * =========================================================
         */

        Route::get(
            '/devices',
            [DeviceController::class, 'index']
        )->name('devices.index');


        Route::post(
            '/devices',
            [
                DeviceController::class,
                'store',
            ]
        )->name(
            'devices.store'
        );


        Route::post(
            '/devices/{device}/token',
            [
                DeviceController::class,
                'generateToken',
            ]
        )->name(
            'devices.generate-token'
        );


        Route::patch(
            '/devices/{device}/status',
            [
                DeviceController::class,
                'toggleStatus',
            ]
        )->name(
            'devices.toggle-status'
        );


        /*
         * =========================================================
         * CONFIGURACIÓN
         * =========================================================
         */

        Route::get(
            '/settings',
            [SettingsController::class, 'index']
        )->name('settings.index');


        Route::put(
            '/settings',
            [SettingsController::class, 'update']
        )->name('settings.update');

        /*
         * =========================================================
         * REPORTES
         * =========================================================
         */

        Route::get(
            '/reports',
            [ReportController::class, 'index']
        )->name('reports.index');

        Route::get(
            '/reports/pdf',
            [ReportController::class, 'pdf']
        )->name('reports.pdf');
    });