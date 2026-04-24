@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card card-custom p-4">
        <h4 class="mb-3">➕ Tambah Jurusan</h4>

        <form action="{{ route('jurusan.store') }}" method="POST">
            @csrf

            <!-- NAMA JURUSAN -->
            <div class="mb-3">
                <label class="form-label">Nama Jurusan</label>
                <select name="nama_jurusan" class="form-control" required>
                    <option value="">-- Pilih Jurusan --</option>
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Teknik Komputer">Teknik Komputer</option>
                    <option value="Manajemen Informatika">Manajemen Informatika</option>
                </select>
            </div>

            <!-- AKREDITASI -->
            <div class="mb-3">
                <label class="form-label">Akreditasi</label>
                <select name="akreditasi" class="form-control" required>
                    <option value="">-- Pilih Akreditasi --</option>
                    <option value="A">A (Unggul)</option>
                    <option value="B">B (Baik Sekali)</option>
                    <option value="C">C (Baik)</option>
                </select>
            </div>

            <button class="btn btn-success">💾 Simpan</button>
            <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>

</div>
@endsection