<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning">
            <h3 class="mb-0">✏ Edit Mahasiswa</h3>
        </div>

        <div class="card-body">

            <form action="/mahasiswa/{{ $mahasiswa->id_mahasiswa }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>NIM</label>
                    <input type="text" name="nim" class="form-control"
                           value="{{ $mahasiswa->nim }}" required>
                </div>

                <div class="mb-3">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama" class="form-control"
                           value="{{ $mahasiswa->nama }}" required>
                </div>

                <div class="mb-3">
                    <label>Jurusan</label>
                    <select name="id_jurusan" class="form-select" required>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id_jurusan }}"
                                {{ $mahasiswa->id_jurusan == $j->id_jurusan ? 'selected' : '' }}>
                                {{ $j->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="/mahasiswa" class="btn btn-secondary">⬅ Kembali</a>
                    <button class="btn btn-warning">💾 Update</button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>