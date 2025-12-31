<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Pilot;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cek apakah admin
        $admin = Admin::where('email', $request->email)->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            session(['role' => 'admin', 'user' => $admin]);
            return redirect('/admin/dashboard');
        }

        // Cek apakah pilot
        $pilot = Pilot::where('email', $request->email)->first();
        if ($pilot && Hash::check($request->password, $pilot->password)) {
            session(['role' => 'pilot', 'user' => $pilot]);
            return redirect('/pilot/dashboard');
        }

        return back()->with('error', 'Email atau password salah!');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }
}
