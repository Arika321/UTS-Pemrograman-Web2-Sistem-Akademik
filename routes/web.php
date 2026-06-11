<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MahasiswaController;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // DASHBOARD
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

    // EXPORT JURUSAN
    Route::get('/jurusan/excel', [JurusanController::class, 'exportExcel'])->name('jurusan.excel');
    Route::get('/jurusan/pdf', [JurusanController::class, 'exportPdf'])->name('jurusan.pdf');

    // EXPORT MAHASISWA
    Route::get('/mahasiswa/excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.excel');
    Route::get('/mahasiswa/pdf', [MahasiswaController::class, 'exportPdf'])->name('mahasiswa.pdf');

});

require __DIR__.'/auth.php';