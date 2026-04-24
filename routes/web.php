<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MatakuliahController;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

/*
|--------------------------------------------------------------------------
| Redirect ke login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

/*
|--------------------------------------------------------------------------
| Route dengan AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // ✅ DASHBOARD
    Route::get('/dashboard', function () {

        $jurusan = Jurusan::withCount('mahasiswa')->get();

        return view('dashboard', [
            'totalJurusan' => Jurusan::count(),
            'totalMahasiswa' => Mahasiswa::count(),
            'totalMatakuliah' => Matakuliah::count(),
            'namaJurusan' => $jurusan->pluck('nama_jurusan'),
            'jumlahMahasiswa' => $jurusan->pluck('mahasiswa_count'),
        ]);

    })->name('dashboard');

    // ✅ CRUD (WAJIB DI LUAR DASHBOARD)
    Route::resource('jurusan', JurusanController::class);
    Route::resource('mahasiswa', MahasiswaController::class);
    Route::resource('matakuliah', MatakuliahController::class);
});

/*
|--------------------------------------------------------------------------
| Auth bawaan Laravel
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';