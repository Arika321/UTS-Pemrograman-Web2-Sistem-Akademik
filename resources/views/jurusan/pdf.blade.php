<!DOCTYPE html>
<html>
<head>
    <title>Data Jurusan</title>
</head>
<body>

<h2>Data Jurusan</h2>

<table border="1" width="100%" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama Jurusan</th>
        <th>Akreditasi</th>
    </tr>

    @foreach($jurusan as $index => $j)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $j->nama_jurusan }}</td>
        <td>{{ $j->akreditasi }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>