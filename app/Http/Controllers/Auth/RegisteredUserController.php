<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        if (!Setting::getValue('enable_registration', 1)) {
            abort(403, 'Registration is currently disabled.');
        }
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        if (!Setting::getValue('enable_registration', 1)) {
            abort(403, 'Registration is currently disabled.');
        }
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'company_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'role' => User::ROLE_VENDOR,
            'is_active' => true,
        ]);

        // Start 7-day free trial
        $user->startTrial(7);

        event(new Registered($user));

        if (Setting::getValue('enable_email_verification', 1)) {
            // Default Laravel behavior: send verification email
            // (event(new Registered($user)) already triggers this if using MustVerifyEmail)
        } else {
            // Mark email as verified immediately
            $user->markEmailAsVerified();
        }

        Auth::login($user);

        return redirect(route('vendor.dashboard', absolute: false));
    }
}
