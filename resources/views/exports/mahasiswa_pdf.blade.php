<h2>Data Mahasiswa</h2>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>NIM</th>
        <th>Nama</th>
        <th>Email</th>
        <th>ID Jurusan</th>
    </tr>

    @foreach($data as $mhs)
    <tr>
        <td>{{ $mhs->id_mahasiswa }}</td>
        <td>{{ $mhs->nim }}</td>
        <td>{{ $mhs->nama }}</td>
        <td>{{ $mhs->email }}</td>
        <td>{{ $mhs->id_jurusan }}</td>
    </tr>
    @endforeach
</table>