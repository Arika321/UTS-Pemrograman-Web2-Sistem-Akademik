@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h4>Edit Matakuliah</h4>
    </div>

    <div class="card-body">

        <form action="/matakuliah/{{ $matakuliah->id_matakuliah }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Matakuliah</label>
                <input type="text" name="nama_matakuliah"
                       value="{{ $matakuliah->nama_matakuliah }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>SKS</label>
                <input type="number" name="sks"
                       value="{{ $matakuliah->sks }}"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Jurusan</label>
                <select name="id_jurusan" class="form-select">
                    @foreach($jurusan as $j)
                    <option value="{{ $j->id_jurusan }}"
                        {{ $matakuliah->id_jurusan == $j->id_jurusan ? 'selected' : '' }}>
                        {{ $j->nama_jurusan }}
                    </option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-warning">Update</button>
            <a href="/matakuliah" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>
@endsection