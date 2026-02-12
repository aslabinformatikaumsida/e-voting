<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //halaman login 
// Tampilkan halaman login
    public function showLogin()
    {
        return view('admin.login');
    }


    public function login(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'] // Password admin atau Token pemilih
        ]);

        $identity = $request->username;
        $key = $request->password;

        //cek admin
        if (Auth::attempt(['username' => $identity, 'password' => $key], $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/voters');
        }

        //cek user/voter
        $voter = \App\Models\Voter::where('nim', $identity)
                                ->where('token', $key)
                                ->first();

        if ($voter) {
            // Cek status sudah memilih
            if ($voter->has_voted) {
               return back()->with('error', 'already_voted')->withInput();
            }

            
            session(['voter_id' => $voter->id, 'voter_name' => $voter->name]);
            return redirect()->route('voter.dashboard');
        }

        return back()->withErrors([
            'username' => 'Kredensial tidak ditemukan di sistem kami.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
 
        Auth::logout();

        $request->session()->forget(['voter_id', 'voter_name']);

        // Hancurkan semua session dan buat token baru (Keamanan)
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Lempar kembali ke halaman login
        return redirect('/login')->with('success', 'Berhasil logout!');
    }
    }
