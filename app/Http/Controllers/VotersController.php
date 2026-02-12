<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str; 
use Illuminate\Http\Request;
use App\Models\Voter;
use Illuminate\Support\Facades\DB;


class VotersController extends Controller
{
    public function index() {
        $voters = Voter::all();
        return view('admin.voters.index', compact('voters'));
    }

    public function import(Request $request)
    {

    $request->validate([
        'file' => 'required|mimes:csv,txt'
    ]);

    $file = fopen($request->file('file')->getRealPath(), 'r');

    fgetcsv($file);

 
    while (($row = fgetcsv($file, 1000, ",")) !== FALSE) {
        
        if (count($row) >= 2) {
            Voter::create([
                'nim'   => trim($row[0]),
                'name'  => trim($row[1]),
            ]);
        }
    }


    fclose($file);

    return redirect()->back()->with('success', 'Voter Data Successfully Imported!');
    }

    public function generateTokens()
    {
        // Ambil voter yang benar-benar belum punya token
        $voters = Voter::whereNull('token')->orWhere('token', '')->get();

        if ($voters->isEmpty()) {
            return redirect()->back()->with('info', 'Semua voter sudah memiliki token.');
        }

        foreach ($voters as $voter) {
            $voter->update([
                'token' => strtoupper(Str::random(6))
            ]);
        }

        return redirect()->back()->with('success', $voters->count() . ' Token berhasil di-generate!');
    }

    public function delete($id)
    {
        $voters = \App\Models\Voter::findOrFail($id); // Cari data berdasarkan ID
        $voters->delete(); // Hapus data tersebut
        
        return redirect()->back()->with('success', 'Voters deleted successfully!');
    }

    public function deleteAll()
    {
        try {
            // Matikan pengecekan relasi database (satpam dimatikan sementara)
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // 2. Kosongkan tabel votes (suara yang sudah masuk harus ikut dihapus)
            DB::table('votes')->truncate();

            // 3. Kosongkan tabel voters dan reset Auto-Increment ID ke 1
            Voter::truncate();

            // 4. Hidupkan kembali pengecekan relasi (satpam aktif kembali)
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return redirect()->back()->with('success', 'Berhasil! Seluruh data pemilih dan riwayat suara telah dikosongkan.');
            
        } catch (\Exception $e) {
            // Jika ada error, pastikan security dinyalakan lagi sebelum keluar
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            return redirect()->back()->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}