<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_authenticated')) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Simple hardcoded admin credentials (change in production)
        if ($request->username === 'admin' && $request->password === 'admin123') {
            session(['admin_authenticated' => true]);
            return redirect()->route('admin.dashboard')->with('success', 'Welcome to Admin Panel!');
        }

        return back()->withErrors(['credentials' => 'Invalid credentials']);
    }

    public function logout()
    {
        session()->forget('admin_authenticated');
        return redirect()->route('pos.index')->with('success', 'Logged out successfully');
    }
}