<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

class AkademikSeeder extends Seeder
{
    public function run(): void
    {
        // =====================
        // JURUSAN
        // =====================
        $ti = Jurusan::create([
            'nama_jurusan' => 'Teknik Informatika',
            'akreditasi' => 'A'
        ]);

        $si = Jurusan::create([
            'nama_jurusan' => 'Sistem Informasi',
            'akreditasi' => 'B'
        ]);

        // =====================
        // MAHASISWA
        // =====================
        Mahasiswa::create([
            'nim' => '10101',
            'nama' => 'Budi Santoso',
            'id_jurusan' => $ti->id_jurusan
        ]);

        Mahasiswa::create([
            'nim' => '10102',
            'nama' => 'Siti Aminah',
            'id_jurusan' => $si->id_jurusan
        ]);

        Mahasiswa::create([
            'nim' => '10103',
            'nama' => 'Andi Pratama',
            'id_jurusan' => $ti->id_jurusan
        ]);

        // =====================
        // MATAKULIAH
        // =====================
        Matakuliah::create([
            'nama_matakuliah' => 'Pemrograman Web',
            'sks' => 3,
            'id_jurusan' => $ti->id_jurusan
        ]);

        Matakuliah::create([
            'nama_matakuliah' => 'Basis Data',
            'sks' => 3,
            'id_jurusan' => $ti->id_jurusan
        ]);

        Matakuliah::create([
            'nama_matakuliah' => 'Sistem Informasi Manajemen',
            'sks' => 2,
            'id_jurusan' => $si->id_jurusan
        ]);
    }
}