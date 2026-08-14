<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\Device;
use App\Models\Enrollment;
use App\Models\Group;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SyncController extends Controller
{
    public function bootstrap(
        Request $request
    ): JsonResponse {
        /** @var Device|null $device */
        $device =
            $request->attributes->get(
                'schoolbio_device'
            );

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Dispositivo no identificado.',
            ], 401);
        }

        $school =
            $device->school;

        if (!$school) {
            return response()->json([
                'success' => false,
                'message' =>
                    'El dispositivo no tiene una escuela asociada.',
            ], 422);
        }

        $activePeriod =
            AcademicPeriod::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'active',
                    true
                )
                ->orderByDesc(
                    'start_date'
                )
                ->first();

        $groups =
            collect();

        $students =
            collect();

        $enrollments =
            collect();

        if ($activePeriod) {
            $enrollmentModels =
                Enrollment::query()
                    ->with([
                        'student' =>
                            function ($query) {
                                $query
                                    ->select([
                                        'id',
                                        'school_id',
                                        'enrollment',
                                        'full_name',
                                        'active',
                                        'updated_at',
                                    ])
                                    ->with([
                                        'biometric:id,school_id,student_id,template_hash,format,version,updated_at',
                                    ]);
                            },

                        'group:id,school_id,name,grade_name,shift_name,program_name,active,updated_at',
                    ])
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
                    ->get();

            /*
             * Alumnos que realmente participan
             * en el periodo activo.
             */
            $students =
                $enrollmentModels
                    ->pluck('student')
                    ->filter()
                    ->where(
                        'active',
                        true
                    )
                    ->unique('id')
                    ->sortBy('full_name')
                    ->values();

            /*
             * Grupos que realmente participan
             * en el periodo activo.
             */
            $groups =
                $enrollmentModels
                    ->pluck('group')
                    ->filter()
                    ->where(
                        'active',
                        true
                    )
                    ->unique('id')
                    ->sortBy('name')
                    ->values();

            /*
             * Inscripciones activas.
             */
            $enrollments =
                $enrollmentModels
                    ->map(function (
                        Enrollment $enrollment
                    ) {
                        return [
                            'id' =>
                                $enrollment->id,

                            'student_id' =>
                                $enrollment->student_id,

                            'academic_period_id' =>
                                $enrollment->academic_period_id,

                            'group_id' =>
                                $enrollment->group_id,

                            'status' =>
                                $enrollment->status,

                            'group' =>
                                $enrollment->group
                                    ? [
                                        'id' =>
                                            $enrollment->group->id,

                                        'name' =>
                                            $enrollment->group->name,

                                        'grade_name' =>
                                            $enrollment->group->grade_name,

                                        'shift_name' =>
                                            $enrollment->group->shift_name,

                                        'program_name' =>
                                            $enrollment->group->program_name,
                                    ]
                                    : null,

                            'updated_at' =>
                                optional(
                                    $enrollment->updated_at
                                )->toIso8601String(),
                        ];
                    })
                    ->values();
        }

        return response()->json([
            'success' => true,

            'school' => [
                'id' =>
                    $school->id,

                'name' =>
                    $school->name,

                'code' =>
                    $school->code,
            ],

            'device' => [
                'id' =>
                    $device->id,

                'name' =>
                    $device->name,

                'code' =>
                    $device->device_code,
            ],

            'active_period' =>
                $activePeriod
                    ? [
                        'id' =>
                            $activePeriod->id,

                        'name' =>
                            $activePeriod->name,

                        'start_date' =>
                            $activePeriod
                                ->start_date
                                ->format('Y-m-d'),

                        'end_date' =>
                            $activePeriod
                                ->end_date
                                ->format('Y-m-d'),

                        'active' =>
                            $activePeriod->active,

                        'updated_at' =>
                            optional(
                                $activePeriod->updated_at
                            )->toIso8601String(),
                    ]
                    : null,

            'groups' =>
                $groups
                    ->map(function (
                        Group $group
                    ) {
                        return [
                            'id' =>
                                $group->id,

                            'name' =>
                                $group->name,

                            'grade_name' =>
                                $group->grade_name,

                            'shift_name' =>
                                $group->shift_name,

                            'program_name' =>
                                $group->program_name,

                            'active' =>
                                $group->active,

                            'updated_at' =>
                                optional(
                                    $group->updated_at
                                )->toIso8601String(),
                        ];
                    })
                    ->values(),

            'students' =>
                $students
                    ->map(function (
                        Student $student
                    ) {
                        $biometric =
                            $student->biometric;

                        return [
                            'id' =>
                                $student->id,

                            'enrollment' =>
                                $student->enrollment,

                            'full_name' =>
                                $student->full_name,

                            'active' =>
                                $student->active,

                            'updated_at' =>
                                optional(
                                    $student->updated_at
                                )->toIso8601String(),

                            /*
                             * IMPORTANTE:
                             * El bootstrap NO transporta el
                             * template biométrico completo.
                             *
                             * Solo informa si existe y qué
                             * versión tiene.
                             */
                            'biometric' => [
                                'has_template' =>
                                    $biometric !== null,

                                'template_hash' =>
                                    $biometric?->template_hash,

                                'format' =>
                                    $biometric?->format,

                                'version' =>
                                    $biometric?->version  ?? 0,

                                'updated_at' =>
                                    optional(
                                        $biometric?->updated_at
                                    )->toIso8601String(),
                            ],
                        ];
                    })
                    ->values(),

            'enrollments' =>
                $enrollments,

            'meta' => [
                'groups_count' =>
                    $groups->count(),

                'students_count' =>
                    $students->count(),

                'enrollments_count' =>
                    $enrollments->count(),

                'students_with_biometrics_count' =>
                    $students
                        ->filter(
                            fn (Student $student) =>
                                $student->biometric !== null
                        )
                        ->count(),

                'server_time' =>
                    now()->toIso8601String(),
            ],
        ]);
    }
}