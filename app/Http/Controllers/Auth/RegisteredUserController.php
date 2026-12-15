<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\NewPassword;
use App\Support\AlphaGate;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', new NewPassword(details: [$request->input('name'), $request->input('email')])],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        event(new Registered($user));

        // Alpha gate on: the account lands pending with no session; approval
        // happens from the support dashboard, and getting-started auto-shows
        // on first login after approval instead of here.
        if (AlphaGate::enabled()) {
            return redirect()->route('approval.pending');
        }

        $user->forceFill(['approved_at' => now()])->save();

        Auth::login($user);

        if ($user->gettingStartedNeedsAutoShow()) {
            return redirect()->route('getting-started.welcome');
        }

        return redirect(route('dashboard', absolute: false));
    }
}
