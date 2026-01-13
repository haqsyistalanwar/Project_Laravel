<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController
{
    // Ini buat proses masuk (Login)
    public function login(Request $request)
    {
        $user_bener = "haqsyist"; 
        $pass_bener = "M.A.HAQSYIST14"; 

        if ($request->username == $user_bener && $request->password == $pass_bener) {
            session(['is_login' => true]);
            return redirect('/');
        }
        return back()->with('error', 'Username atau Sandi Salah Bray!');
    }

    // Ini buat proses keluar (Logout)
    public function logout()
    {
        session()->forget('is_login'); // Buang kuncinya
        return redirect('/'); // Tendang balik ke tampilan login awal
    }
}