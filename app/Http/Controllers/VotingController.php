<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VotingController extends Controller
{
    public function index() {
        $judul = "Pemilihan Ketua Umum Aslab 2026/2027";
        return view('voting_page', compact('judul'));
    }
}
