<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function status(Request $request): JsonResponse
    {
        /** @var Device $device */
        $device = $request->attributes->get(
            'schoolbio_device'
        );

        return response()->json([
            'success' => true,

            'device' => [
                'id' => $device->id,
                'name' => $device->name,
                'code' => $device->device_code,
                'active' => $device->active,
                'last_seen_at' => $device->last_seen_at,
            ],

            'school' => [
                'id' => $device->school->id,
                'name' => $device->school->name,
                'code' => $device->school->code,
            ],

            'server_time' => now()->toIso8601String(),
        ]);
    }
}