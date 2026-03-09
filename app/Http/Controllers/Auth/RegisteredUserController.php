<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\StoreRegisterUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;


class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        if ($request->has('referredBy')) {
            session(['referredBy' => $request->query('referredBy')]);
        }
        return view('auth.auth-tabs.main');
        // return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(StoreRegisterUser $request): RedirectResponse
    {
        // dd($request->toArray());
        // Validate and get sanitized data
        $validated = $request->validated();
        $referredBy = null;

        if (session()->has('referredBy')) {
            $code = trim(session()->pull('referredBy')); // remove whitespace or special characters
            $referredBy = User::where('username', $code)->first();
            // dd($referredBy);
        }

        $userCode = strtoupper(substr($request->username, 0, 3)) . rand(10000, 99999);

        // Create the user
        $user = User::create([
            'username' => $validated['username'],
            'usercode' => $userCode,
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'country' => $validated['country'],
            'password' => Hash::make($validated['password']),
            'referredBy' => $referredBy ? $referredBy->username : 'system',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
