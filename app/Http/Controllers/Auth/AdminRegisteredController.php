<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class AdminRegisteredController extends Controller
{
    /**
     * Display the admin registration view.
     */
    public function create(): View
    {
        return view('auth.register-admin');
    }

    /**
     * Handle an incoming admin registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'admin_code' => ['required', 'string'],
        ]);

        // Verify admin secret code
        $adminSecret = config('app.admin_secret') ?? env('ADMIN_SECRET');
        
        if ($request->admin_code !== $adminSecret) {
            return back()->withErrors(['admin_code' => 'The admin secret code is incorrect.']);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->intended(route('admin.dashboard'));
    }
}
