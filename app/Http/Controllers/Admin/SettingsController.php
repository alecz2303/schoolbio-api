<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Attendance;
use App\Models\Device;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\School;
use App\Models\SchoolSetting;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $school =
            School::query()
                ->where(
                    'active',
                    true
                )
                ->orderBy('id')
                ->firstOrFail();


        $setting =
            SchoolSetting::firstOrCreate(
                [
                    'school_id' =>
                        $school->id,
                ],
                [
                    'timezone' =>
                        'America/Mexico_City',

                    'entry_time' =>
                        '07:00:00',

                    'late_tolerance_minutes' =>
                        10,

                    'minimum_attendance_percentage' =>
                        80,

                    'device_offline_minutes' =>
                        15,

                    'daily_attendance_rule' =>
                        'first_mark',

                    'keep_all_biometric_records' =>
                        true,
                ]
            );


        /*
         * =========================================================
         * PERIODO ACTIVO
         * =========================================================
         *
         * Usamos el estado real y mantenemos active
         * como verificación de compatibilidad.
         */
        $activePeriod =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'status',
                    AcademicPeriod::
                        STATUS_ACTIVE
                )
                ->where(
                    'active',
                    true
                )
                ->orderByDesc(
                    'start_date'
                )
                ->first();


        /*
         * =========================================================
         * DISPOSITIVOS
         * =========================================================
         *
         * Configuración necesita el listado completo
         * para administrar varios SchoolBio Connect.
         */
        $devices =
            Device::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->orderByDesc(
                    'active'
                )
                ->orderByDesc(
                    'last_seen_at'
                )
                ->orderBy(
                    'name'
                )
                ->get();


        foreach (
            $devices
            as $device
        ) {
            $device->admin_connection_status =
                $this->getDeviceConnectionStatus(
                    $device,
                    (int)
                    $setting
                        ->device_offline_minutes
                );


            /*
             * Saber si ya tiene credenciales
             * SIN exponer token_hash.
             */
            $device->admin_has_token =
                !empty(
                    $device
                        ->getRawOriginal(
                            'token_hash'
                        )
                );
        }


        $devicesCount =
            $devices->count();


        $activeDevicesCount =
            $devices
                ->where(
                    'active',
                    true
                )
                ->count();


        $onlineDevicesCount =
            $devices
                ->where(
                    'admin_connection_status',
                    'online'
                )
                ->count();


        $studentsCount =
            Student::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'active',
                    true
                )
                ->count();


        $groupsCount =
            Group::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'active',
                    true
                )
                ->count();


        $enrollmentsCount = 0;


        if ($activePeriod) {

            $enrollmentsCount =
                Enrollment::query()
                    ->where(
                        'school_id',
                        $school->id
                    )
                    ->where(
                        'academic_period_id',
                        $activePeriod->id
                    )
                    ->where(
                        'status',
                        'active'
                    )
                    ->count();
        }


        $attendanceCount =
            Attendance::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->count();


        $lastAttendance =
            Attendance::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->orderByDesc(
                    'registered_at'
                )
                ->first();


        $lastDeviceSeen =
            Device::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->whereNotNull(
                    'last_seen_at'
                )
                ->orderByDesc(
                    'last_seen_at'
                )
                ->first();


        $timezones = [
            'America/Mexico_City' =>
                'Ciudad de México',

            'America/Cancun' =>
                'Cancún / Quintana Roo',

            'America/Merida' =>
                'Mérida',

            'America/Monterrey' =>
                'Monterrey',

            'America/Chihuahua' =>
                'Chihuahua',

            'America/Hermosillo' =>
                'Hermosillo',

            'America/Tijuana' =>
                'Tijuana',
        ];


        return view(
            'admin.settings.index',
            compact(
                'school',
                'setting',
                'activePeriod',
                'devices',
                'devicesCount',
                'activeDevicesCount',
                'onlineDevicesCount',
                'studentsCount',
                'groupsCount',
                'enrollmentsCount',
                'attendanceCount',
                'lastAttendance',
                'lastDeviceSeen',
                'timezones'
            )
        );
    }


    public function update(
        Request $request
    ): RedirectResponse {
        $school =
            School::query()
                ->where(
                    'active',
                    true
                )
                ->orderBy('id')
                ->firstOrFail();


        $validated =
            $request->validate([
                'school_name' => [
                    'required',
                    'string',
                    'max:150',
                ],

                'school_code' => [
                    'required',
                    'string',
                    'max:50',

                    Rule::unique(
                        'schools',
                        'code'
                    )->ignore(
                        $school->id
                    ),
                ],

                'timezone' => [
                    'required',
                    'string',
                    'max:60',
                ],

                'entry_time' => [
                    'nullable',
                    'date_format:H:i',
                ],

                'late_tolerance_minutes' => [
                    'required',
                    'integer',
                    'min:0',
                    'max:180',
                ],

                'minimum_attendance_percentage' => [
                    'required',
                    'numeric',
                    'min:0',
                    'max:100',
                ],

                'device_offline_minutes' => [
                    'required',
                    'integer',
                    'min:1',
                    'max:1440',
                ],
            ]);


        $school->update([
            'name' =>
                trim(
                    $validated[
                        'school_name'
                    ]
                ),

            'code' =>
                trim(
                    $validated[
                        'school_code'
                    ]
                ),
        ]);


        SchoolSetting::updateOrCreate(
            [
                'school_id' =>
                    $school->id,
            ],
            [
                'timezone' =>
                    $validated[
                        'timezone'
                    ],

                'entry_time' =>
                    $validated[
                        'entry_time'
                    ]
                        ?: null,

                'late_tolerance_minutes' =>
                    $validated[
                        'late_tolerance_minutes'
                    ],

                'minimum_attendance_percentage' =>
                    $validated[
                        'minimum_attendance_percentage'
                    ],

                'device_offline_minutes' =>
                    $validated[
                        'device_offline_minutes'
                    ],

                'daily_attendance_rule' =>
                    'first_mark',

                'keep_all_biometric_records' =>
                    true,
            ]
        );


        return back()->with(
            'success',
            'Configuración actualizada correctamente.'
        );
    }


    private function getDeviceConnectionStatus(
        Device $device,
        int $offlineMinutes
    ): string {
        if (
            !$device->active
        ) {
            return 'disabled';
        }


        if (
            !$device->last_seen_at
        ) {
            return 'never';
        }


        if (
            $device
                ->last_seen_at
                ->gte(
                    now()->subMinutes(
                        $offlineMinutes
                    )
                )
        ) {
            return 'online';
        }


        if (
            $device
                ->last_seen_at
                ->gte(
                    now()->subDay()
                )
        ) {
            return 'recent';
        }


        return 'offline';
    }
}