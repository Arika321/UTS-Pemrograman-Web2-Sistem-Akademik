@extends('layouts.app')

@section('content')
<div class="card shadow">
    <div class="card-header bg-warning">
        <h4>📚 Data Matakuliah</h4>
    </div>

    <div class="card-body">

        <a href="/matakuliah/create" class="btn btn-success mb-3">
            + Tambah Matakuliah
        </a>

        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama Matakuliah</th>
                <th>SKS</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>

            @foreach($matakuliah as $m)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $m->nama_matakuliah }}</td>
                <td>{{ $m->sks }}</td>
                <td>{{ $m->jurusan->nama_jurusan ?? '-' }}</td>
                <td>
                    <a href="/matakuliah/{{ $m->id_matakuliah }}/edit"
                       class="btn btn-warning btn-sm">Edit</a>

                    <form action="/matakuliah/{{ $m->id_matakuliah }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus data?')"
                                class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach

        </table>
    </div>
</div>
@endsection