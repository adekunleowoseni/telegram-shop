<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Setting;

class MaintenanceModeMiddleware
{
    public function handle(Request $request, \Closure $next): Response
    {
        $route = $request->path();
        $setting = Setting::getValue('maintenance_mode', 0);
        // Debug output
        if ($request->has('debug_maintenance')) {
            return response()->json([
                'route' => $route,
                'maintenance_mode_setting' => $setting,
                'should_show_maintenance' => !($request->is('admin*') || $request->is('login') || $request->is('logout')) && $setting,
            ]);
        }
        // Allow admin routes and login
        if ($request->is('admin*') || $request->is('login') || $request->is('logout')) {
            return $next($request);
        }
        // Only check for authenticated vendor users
        if (auth()->check() && auth()->user()->role === 'vendor') {
            if ($setting) {
                return response()->view('maintenance');
            }
        }
        return $next($request);
    }
} 