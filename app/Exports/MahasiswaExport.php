<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MahasiswaExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Mahasiswa::select(
            'id_mahasiswa',
            'nim',
            'nama',
            'email',
            'id_jurusan'
        )->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'NIM',
            'Nama',
            'Email',
            'ID Jurusan'
        ];
    }
}