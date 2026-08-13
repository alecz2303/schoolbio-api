<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateDevice
{
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $plainToken = $request->header('X-Device-Token');

        if (!$plainToken) {
            return response()->json([
                'success' => false,
                'message' => 'Token del dispositivo no proporcionado.',
            ], 401);
        }

        $tokenHash = hash('sha256', $plainToken);

        $device = Device::query()
            ->with('school')
            ->where('token_hash', $tokenHash)
            ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Token del dispositivo inválido.',
            ], 401);
        }

        if (!$device->active) {
            return response()->json([
                'success' => false,
                'message' => 'El dispositivo está deshabilitado.',
            ], 403);
        }

        if (!$device->school || !$device->school->active) {
            return response()->json([
                'success' => false,
                'message' => 'La escuela está deshabilitada.',
            ], 403);
        }

        $device->forceFill([
            'last_seen_at' => now(),
            'app_version' => $request->header(
                'X-App-Version'
            ),
            'ip_address' => $request->ip(),
        ])->save();

        $request->attributes->set(
            'schoolbio_device',
            $device
        );

        return $next($request);
    }
}