<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Device;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        /** @var Device|null $device */
        $device = $request->attributes->get(
            'schoolbio_device'
        );

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Dispositivo no identificado.',
            ], 401);
        }

        $validated = $request->validate([
            'client_event_id' =>
                ['required', 'string', 'max:64'],

            'student_id' =>
                ['required', 'integer'],

            'academic_period_id' =>
                ['nullable', 'integer'],

            'registered_at' =>
                ['required', 'date'],

            'type' =>
                ['required', 'string', 'max:30'],

            'far_achieved' =>
                ['nullable', 'integer'],
        ]);

        $student = Student::query()
            ->where('id', $validated['student_id'])
            ->where('school_id', $device->school_id)
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' =>
                    'El alumno no pertenece a esta escuela.',
            ], 422);
        }

        $existing = Attendance::query()
            ->where(
                'device_id',
                $device->id
            )
            ->where(
                'client_event_id',
                $validated['client_event_id']
            )
            ->first();

        if ($existing) {
            return response()->json([
                'success' => true,
                'duplicate' => true,

                'attendance' => [
                    'id' => $existing->id,
                    'client_event_id' =>
                        $existing->client_event_id,
                    'registered_at' =>
                        $existing->registered_at
                            ->toIso8601String(),
                ],
            ]);
        }

        $attendance = Attendance::create([
            'school_id' =>
                $device->school_id,

            'device_id' =>
                $device->id,

            'student_id' =>
                $student->id,

            'academic_period_id' =>
                $validated['academic_period_id']
                    ?? null,

            'client_event_id' =>
                $validated['client_event_id'],

            'type' =>
                $validated['type'],

            'registered_at' =>
                $validated['registered_at'],

            'far_achieved' =>
                $validated['far_achieved']
                    ?? null,
        ]);

        return response()->json([
            'success' => true,
            'duplicate' => false,

            'attendance' => [
                'id' => $attendance->id,
                'client_event_id' =>
                    $attendance->client_event_id,
                'registered_at' =>
                    $attendance->registered_at
                        ->toIso8601String(),
            ],
        ], 201);
    }
}