<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Check if user has the required role
        if ($user->role !== $role) {
            // Redirect based on user's actual role
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard')
                    ->with('error', 'Access denied. Admin area only.');
            } elseif ($user->isVendor()) {
                return redirect()->route('vendor.dashboard')
                    ->with('error', 'Access denied. Vendor area only.');
            } else {
                return redirect()->route('dashboard')
                    ->with('error', 'Access denied.');
            }
        }

        return $next($request);
    }
}
