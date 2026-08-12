<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function show()
    {
        return view('Auth.login');
    }
    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Invalid email or password',
            ])->withInput($request->only('email'));
        }

        if (isset($user->status) && $user->status !== 'active') {
            return back()->withErrors([
                'email' => 'Your account is inactive.'
            ]);
        }

        Auth::login($user);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('success', 'Admin logged in!');
        }

    // Normal user
        return redirect()->route('index')->with('success', 'Logged in successfully!');
    }
}
