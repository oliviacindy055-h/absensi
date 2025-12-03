<?php

namespace App\Http\Middleware;

use App\Models\prangkat_iot;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-API-KEY') ?? $request->bearerToken();
        if (!$key) {
            return response()->json(['message' => 'API key dibutuhkan'], 401);
        }

        $device = prangkat_iot::where('api_key', $key)->where('is_active', true)->first();
        if (!$device) {
            return response()->json(['message' => 'API key tidak valid atau device non-aktif'], 403);
        }

        // update last_online
        $device->update(['last_online' => now()]);

        // attach device for controller use
        $request->attributes->set('perangkat', $device);

        return $next($request);
    }
}
