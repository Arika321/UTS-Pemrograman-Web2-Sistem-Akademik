@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <div class="card shadow">
        <!-- Header -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">📚 Data Jurusan</h4>
            <a href="{{ route('jurusan.create') }}" class="btn btn-success">
                + Tambah Jurusan
            </a>
        </div>

        <!-- Body -->
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered table-hover">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Jurusan</th>
                        <th>Akreditasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($jurusan as $index => $j)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $j->nama_jurusan }}</td>
                        <td>{{ $j->akreditasi }}</td>
                        <td class="text-center">

                            <!-- Edit -->
                            <a href="{{ route('jurusan.edit', $j) }}" class="btn btn-warning btn-sm">
                                ✏️ Edit
                            </a>

                            <!-- Hapus -->
                            <form action="{{ route('jurusan.destroy', $j) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                    🗑️ Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection