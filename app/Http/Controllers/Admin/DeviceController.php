<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\School;
use App\Models\SchoolSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DeviceController extends Controller
{
    public function index(
        Request $request
    ): View {
        $school =
            $this->getSchool();


        $setting =
            SchoolSetting::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->first();


        $offlineMinutes =
            $setting?->device_offline_minutes
            ?? 15;


        $query =
            Device::query()
                ->where(
                    'school_id',
                    $school->id
                );


        if (
            $request->filled(
                'search'
            )
        ) {
            $search =
                trim(
                    $request->search
                );


            $query->where(
                function (
                    $deviceQuery
                ) use (
                    $search
                ) {
                    $deviceQuery
                        ->where(
                            'name',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'device_code',
                            'like',
                            "%{$search}%"
                        )
                        ->orWhere(
                            'ip_address',
                            'like',
                            "%{$search}%"
                        );
                }
            );
        }


        if (
            $request->filled(
                'status'
            )
        ) {
            if (
                $request->status ===
                'active'
            ) {
                $query->where(
                    'active',
                    true
                );
            }


            if (
                $request->status ===
                'inactive'
            ) {
                $query->where(
                    'active',
                    false
                );
            }
        }


        $devices =
            $query
                ->orderByDesc(
                    'last_seen_at'
                )
                ->orderBy(
                    'name'
                )
                ->paginate(20)
                ->withQueryString();


        foreach (
            $devices
            as $device
        ) {
            $this->decorateDevice(
                $device,
                $offlineMinutes
            );
        }


        $totalDevices =
            Device::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->count();


        $activeDevices =
            Device::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'active',
                    true
                )
                ->count();


        $recentDevices =
            Device::query()
                ->where(
                    'school_id',
                    $school->id
                )
                ->where(
                    'active',
                    true
                )
                ->whereNotNull(
                    'last_seen_at'
                )
                ->where(
                    'last_seen_at',
                    '>=',
                    now()->subMinutes(
                        $offlineMinutes
                    )
                )
                ->count();


        return view(
            'admin.devices.index',
            compact(
                'school',
                'devices',
                'totalDevices',
                'activeDevices',
                'recentDevices',
                'offlineMinutes'
            )
        );
    }


    /*
     * =========================================================
     * REGISTRAR DISPOSITIVO
     * =========================================================
     */
    public function store(
        Request $request
    ): RedirectResponse {
        $school =
            $this->getSchool();


        $validated =
            $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:120',
                ],

                'device_code' => [
                    'required',
                    'string',
                    'max:100',

                    Rule::unique(
                        'devices',
                        'device_code'
                    ),
                ],
            ]);


        $device =
            Device::query()
                ->create([
                    'school_id' =>
                        $school->id,

                    'name' =>
                        trim(
                            $validated[
                                'name'
                            ]
                        ),

                    'device_code' =>
                        strtoupper(
                            trim(
                                $validated[
                                    'device_code'
                                ]
                            )
                        ),

                    /*
                     * El token todavía no existe.
                     * Se genera explícitamente
                     * desde Configuración.
                     */
                    'token_hash' =>
                        null,

                    'active' =>
                        true,
                ]);


        return redirect()
            ->route(
                'admin.settings.index'
            )
            ->with(
                'success',
                'Dispositivo registrado correctamente.'
            )
            ->with(
                'created_device_id',
                $device->id
            );
    }


    /*
     * =========================================================
     * GENERAR / REGENERAR TOKEN
     * =========================================================
     *
     * El token real:
     * - se genera aquí;
     * - se muestra una sola vez;
     * - NO se almacena en texto plano.
     *
     * En BD solo guardamos SHA-256.
     */
    public function generateToken(
        Device $device
    ): RedirectResponse {
        $school =
            $this->getSchool();


        abort_unless(
            $device->school_id ===
                $school->id,
            404
        );


        $plainToken =
            'SB_' .
            Str::random(64);


        $device->forceFill([
            'token_hash' =>
                hash(
                    'sha256',
                    $plainToken
                ),

            /*
             * Generar credenciales no debe
             * revivir automáticamente un
             * dispositivo revocado.
             */
            'active' =>
                $device->active,
        ])->save();


        return redirect()
            ->route(
                'admin.settings.index'
            )
            ->with(
                'success',
                $device->wasChanged(
                    'token_hash'
                )
                    ? 'Token generado correctamente.'
                    : 'Token actualizado correctamente.'
            )
            ->with(
                'generated_device_token',
                [
                    'device_id' =>
                        $device->id,

                    'device_name' =>
                        $device->name,

                    'device_code' =>
                        $device->device_code,

                    'token' =>
                        $plainToken,
                ]
            );
    }


    /*
     * =========================================================
     * ACTIVAR / DESACTIVAR
     * =========================================================
     *
     * No elimina el dispositivo.
     * Conserva todo el historial.
     */
    public function toggleStatus(
        Device $device
    ): RedirectResponse {
        $school =
            $this->getSchool();


        abort_unless(
            $device->school_id ===
                $school->id,
            404
        );


        $newStatus =
            !$device->active;


        $device->forceFill([
            'active' =>
                $newStatus,
        ])->save();


        return redirect()
            ->route(
                'admin.settings.index'
            )
            ->with(
                'success',
                $newStatus
                    ? 'Dispositivo activado correctamente.'
                    : 'Dispositivo desactivado correctamente.'
            );
    }


    private function decorateDevice(
        Device $device,
        int $offlineMinutes
    ): void {
        $device->admin_connection_status =
            'never';


        if (
            !$device->active
        ) {
            $device->admin_connection_status =
                'disabled';

            return;
        }


        if (
            !$device->last_seen_at
        ) {
            return;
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
            $device->admin_connection_status =
                'online';

            return;
        }


        if (
            $device
                ->last_seen_at
                ->gte(
                    now()->subDay()
                )
        ) {
            $device->admin_connection_status =
                'recent';

            return;
        }


        $device->admin_connection_status =
            'offline';
    }


    private function getSchool(): School
    {
        return School::query()
            ->where(
                'active',
                true
            )
            ->orderBy('id')
            ->firstOrFail();
    }
}