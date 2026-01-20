<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class AdminAuthController extends Controller
{


    public function showLogin()
    {
/*        echo Auth::user();
        ;exit();*/

        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }


    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required',
        ]);

        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'mobile';

        if (!Auth::attempt([$field => $request->login, 'password' => $request->password])) {
            return back()->withErrors(['login' => 'Invalid credentials']);
        }

        $request->session()->regenerate();

        // ✅ THIS WORKS
        Auth::user()->update([
            'last_login_at' => now(),
            'is_online' => true
        ]);

        return redirect()->route('admin.dashboard');
    }


    public function logout(Request $request)
    {
        if (auth()->check()) {
            auth()->user()->update(['is_online' => false]);
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}

