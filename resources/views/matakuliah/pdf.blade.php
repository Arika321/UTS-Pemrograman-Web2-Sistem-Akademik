<!DOCTYPE html>
<html>
<head>
    <title>Data Matakuliah</title>
</head>
<body>

<h2>Data Matakuliah</h2>

<table border="1" width="100%" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama Matakuliah</th>
        <th>SKS</th>
        <th>Jurusan</th>
    </tr>

    @foreach($matakuliah as $index => $mk)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $mk->kode_mk }}</td>
        <td>{{ $mk->nama_mk }}</td>
        <td>{{ $mk->sks }}</td>
        <td>{{ $mk->jurusan->nama_jurusan ?? '-' }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>