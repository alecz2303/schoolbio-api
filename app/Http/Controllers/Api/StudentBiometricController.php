<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\Student;
use App\Models\StudentBiometric;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;

class StudentBiometricController extends Controller
{
    public function show(
        Request $request,
        Student $student
    ): JsonResponse {
        $device =
            $this->resolveDevice(
                $request
            );

        $this->ensureStudentBelongsToDeviceSchool(
            $student,
            $device
        );

        $biometric =
            StudentBiometric::query()
                ->where(
                    'school_id',
                    $device->school_id
                )
                ->where(
                    'student_id',
                    $student->id
                )
                ->first();

        if (!$biometric) {
            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'El alumno no tiene una huella biométrica registrada.',
                ],
                404
            );
        }

        try {
            /*
             * Laravel descifra la copia central y entrega el
             * template Base64 únicamente al dispositivo autenticado.
             *
             * SchoolBio Connect volverá a cifrar el template con
             * el DPAPI local de la PC que lo descargó.
             */
            $templateBase64 =
                Crypt::decryptString(
                    $biometric->template_encrypted
                );
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        'No fue posible recuperar el template biométrico.',
                ],
                500
            );
        }

        return response()->json([
            'success' => true,

            'student' => [
                'id' =>
                    $student->id,

                'enrollment' =>
                    $student->enrollment,

                'full_name' =>
                    $student->full_name,
            ],

            'biometric' => [
                'biometric_data' =>
                    $templateBase64,

                'template_hash' =>
                    $biometric->template_hash,

                'format' =>
                    $biometric->format,

                'version' =>
                    $biometric->version,

                'updated_at' =>
                    optional(
                        $biometric->updated_at
                    )->toIso8601String(),
            ],
        ]);
    }


    public function store(
        Request $request,
        Student $student
    ): JsonResponse {
        
        
        $device =
            $this->resolveDevice(
                $request
            );

        $this->ensureStudentBelongsToDeviceSchool(
            $student,
            $device
        );

        $validated =
            $request->validate([
                'biometric_data' => [
                    'required',
                    'string',
                    'max:100000',
                ],

                'format' => [
                    'nullable',
                    'string',
                    'max:50',
                ],
            ]);

        $templateBytes =
            base64_decode(
                $validated[
                    'biometric_data'
                ],
                true
            );

        if (
            $templateBytes === false ||
            strlen($templateBytes) === 0
        ) {
            throw ValidationException::withMessages([
                'biometric_data' =>
                    'El template biométrico no es Base64 válido.',
            ]);
        }

        if (strlen($templateBytes) > 65536) {
            throw ValidationException::withMessages([
                'biometric_data' =>
                    'El template biométrico excede el tamaño permitido.',
            ]);
        }

        $templateHash =
            hash(
                'sha256',
                $templateBytes
            );

        $existing =
            StudentBiometric::query()
                ->where(
                    'school_id',
                    $device->school_id
                )
                ->where(
                    'student_id',
                    $student->id
                )
                ->first();


        /*
         * =========================================================
         * SUBIDA IDEMPOTENTE
         * =========================================================
         *
         * Si una PC reintenta exactamente el mismo template
         * (por ejemplo, porque perdió la respuesta HTTP anterior),
         * no incrementamos la versión innecesariamente.
         */
        if (
            $existing &&
            hash_equals(
                (string) $existing->template_hash,
                $templateHash
            )
        ) {
            $existing->update([
                'format' =>
                    $validated[
                        'format'
                    ] ?? $existing->format,

                'uploaded_by_device_id' =>
                    $device->id,
            ]);

            return response()->json([
                'success' => true,

                'message' =>
                    'La huella biométrica ya estaba sincronizada.',

                'biometric' => [
                    'template_hash' =>
                        $existing->template_hash,

                    'format' =>
                        $existing->format,

                    'version' =>
                        $existing->version,

                    'updated_at' =>
                        optional(
                            $existing->updated_at
                        )->toIso8601String(),
                ],
            ]);
        }


        $nextVersion =
            $existing
                ? $existing->version + 1
                : 1;

        $biometric =
            StudentBiometric::updateOrCreate(
                [
                    'school_id' =>
                        $device->school_id,

                    'student_id' =>
                        $student->id,
                ],
                [
                    /*
                     * La copia central se cifra con APP_KEY.
                     */
                    'template_encrypted' =>
                        Crypt::encryptString(
                            base64_encode(
                                $templateBytes
                            )
                        ),

                    'template_hash' =>
                        $templateHash,

                    'format' =>
                        $validated[
                            'format'
                        ] ?? 'digitalpersona',

                    'version' =>
                        $nextVersion,

                    'uploaded_by_device_id' =>
                        $device->id,
                ]
            );

        return response()->json([
            'success' => true,

            'message' =>
                $existing
                    ? 'Huella biométrica actualizada correctamente.'
                    : 'Huella biométrica registrada correctamente.',

            'biometric' => [
                'template_hash' =>
                    $biometric->template_hash,

                'format' =>
                    $biometric->format,

                'version' =>
                    $biometric->version,

                'updated_at' =>
                    optional(
                        $biometric->updated_at
                    )->toIso8601String(),
            ],
        ]);
    }


    private function resolveDevice(
        Request $request
    ): Device {
        /** @var Device|null $device */
        $device =
            $request->attributes->get(
                'schoolbio_device'
            );

        if (!$device) {
            abort(
                401,
                'Dispositivo no identificado.'
            );
        }

        return $device;
    }


    private function ensureStudentBelongsToDeviceSchool(
        Student $student,
        Device $device
    ): void {
        if (
            (int) $student->school_id !==
            (int) $device->school_id
        ) {
            abort(
                404,
                'Alumno no encontrado.'
            );
        }
    }
}