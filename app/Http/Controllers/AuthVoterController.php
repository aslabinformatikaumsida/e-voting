<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voter;
use Illuminate\Support\Facades\Session;
use App\Models\Candidate;

class AuthVoterController extends Controller
{
    public function showLogin() {
        return view('voter.login');
    }

    public function login(Request $request) {
        $request->validate([
            'nim'   => 'required',
            'token' => 'required'
        ]);

        // Cari pemilih berdasarkan NIM dan Token
        $voter = Voter::where('nim', $request->nim)
                      ->where('token', $request->token)
                      ->first();
        // dd($voter->has_voted);

        if ($voter) {
            // Cek udah pernah milih apa belum
            if ($voter->has_voted == 1 || $voter->has_voted == true) {
                return redirect()->back()->with('error', 'This NIM has already been used for selection!');
            }

            Session::put('voter_id', $voter->id);
            Session::put('voter_name', $voter->name);

            return redirect()->route('voter.dashboard');
        }

        return redirect()->back()->with('error', 'Incorrect NIM or Token! Please check again.');
    }

    public function vote($candidate_id) 
    {
        // Cek apakah session voter_id benar-benar ada
        if (!session()->has('voter_id')) {
            return redirect()->route('voter.login')->with('error', 'Sesi Anda habis, silakan login kembali.');
        }

        $voterId = session('voter_id');
        $voter = Voter::find($voterId);

        // DEBUG: Jika voter tidak ketemu, kita stop di sini buat liat ID-nya
        if (!$voter) {
            dd("Pemilih dengan ID $voterId tidak ditemukan di database!");
        }

        // Eksekusi Update
        $voter->has_voted = 1;
        $voter->candidate_id = $candidate_id;
        
        if ($voter->save()) {
            // Jika pemilih berhasil diupdate, baru tambah suara kandidat
            Candidate::where('id', $candidate_id)->increment('votes_count');
            
            session()->flush();
            return redirect()->route('login')->with('success', 'Vote berhasil disimpan!');
        } else {
            dd("Gagal menyimpan data ke database. Cek koneksi atau proteksi model.");
        }
    }
    public function logout() {
        Session::flush();
        return redirect()->route('login');
    }
}
