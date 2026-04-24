@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h4>Tambah Matakuliah</h4>
    </div>

    <div class="card-body">

        <form action="/matakuliah" method="POST">
            @csrf

        <div class="mb-3">
    <label class="form-label text-dark">Nama Matakuliah</label>
    <input type="text" name="nama_matakuliah" class="form-control text-dark" required>
</div>

<div class="mb-3">
    <label class="form-label text-dark">SKS</label>
    <input type="number" name="sks" class="form-control text-dark" required>
</div>


            <div class="mb-3">
                <label>Jurusan</label>
                <select name="id_jurusan" class="form-select">
                    @foreach($jurusan as $j)
                    <option value="{{ $j->id_jurusan }}">
                        {{ $j->nama_jurusan }}
                    </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="/matakuliah" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>
@endsection