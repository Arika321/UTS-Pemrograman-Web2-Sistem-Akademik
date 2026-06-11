@extends('layouts.app')

@section('content')
<div class="container mt-4 fade-in">

    <!-- CARD BACKGROUND DARK -->
    <div class="card-custom p-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between mb-3">
            <h4>🎓 Data Mahasiswa</h4>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-success btn-sm">
                + Tambah Mahasiswa
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- TABEL (TIDAK DIUBAH) -->
        <table class="table table-bordered table-hover bg-white text-dark">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($mahasiswa as $index => $m)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $m->nim }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->jurusan->nama_jurusan ?? '-' }}</td>
                    <td class="text-center">

                        <a href="{{ route('mahasiswa.edit', $m) }}" class="btn btn-warning btn-sm">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('mahasiswa.destroy', $m) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus?')">
                                🗑️ Hapus
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="{{route('mahasiswa.print'} }}" target="_blank">
            Export PDF
        </a>

        <a href="{{url('/mahasiswa/export-csv'} }}" target="_blank">
        </a>

</body>

</html>

    </div>
</div>
@endsection