<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VotingController;
use App\Http\Controllers\CandidatesController;
use App\Http\Controllers\VotersController;
use App\Http\Controllers\AuthVoterController;
use App\Http\Controllers\AuthController;
use App\Models\Candidate;

// Halaman Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Login Tunggal
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//INI AREA ADMIN
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Dashboard & Manajemen Pemilih
    Route::get('/voters', [VotersController::class, 'index'])->name('voters.index');
    Route::post('/voters/import', [VotersController::class, 'import'])->name('voters.import');
    Route::post('/voters/generate-tokens', [VotersController::class, 'generateTokens'])->name('voters.generate-tokens');
    Route::delete('/voters-reset', [VotersController::class, 'deleteAll'])->name('voters.deleteAll');
    Route::delete('/voters/{id}', [VotersController::class, 'delete'])->name('voters.delete');

    // Manajemen Kandidat
    Route::resource('candidates', CandidatesController::class)->names([
        'index'   => 'candidate.index',
        'store'   => 'candidate.store',
        'update'  => 'candidate.update',
        'destroy' => 'candidate.destroy',
    ])->except(['create', 'edit']); 

    // Fitur Khusus Admin
    Route::get('/quick-count', [CandidatesController::class, 'quickCount'])->name('admin.quick-count');
    Route::post('/candidates-reset', [CandidatesController::class, 'reset'])->name('admin.candidates.reset');
});


// 3. VOTER AREA 
Route::middleware(['web'])->group(function () {
    
    Route::get('/dashboard', function () {
        if (!session()->has('voter_id')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        $candidates = Candidate::all();
        return view('voter.dashboard', compact('candidates'));
    })->name('voter.dashboard');

    // Proses Nyoblos
    Route::post('/vote/{candidate_id}', [AuthVoterController::class, 'vote'])->name('voter.vote');
    
    // Logout khusus voter (menghapus session)
    Route::post('/logout-voter', [AuthVoterController::class, 'logout'])->name('voter.logout');
});