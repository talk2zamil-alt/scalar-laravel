<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $details = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($details, $request->boolean('remember'))) {
            // Don't say which one is wrong. That would help a stranger.
            throw ValidationException::withMessages([
                'email' => 'The email or the password is not right.',
            ]);
        }

        // A new session id after login, so nobody can reuse the old one.
        $request->session()->regenerate();

        return redirect()->intended('/admin/services');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
