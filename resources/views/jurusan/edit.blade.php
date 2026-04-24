<div class="container mt-5">

<h3>Edit Jurusan</h3>

<form method="POST" action="{{ route('jurusan.update', $jurusan->id_jurusan) }}">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Nama Jurusan</label>
    <input type="text" name="nama_jurusan" value="{{ $jurusan->nama_jurusan }}" class="form-control">
</div>

<div class="mb-3">
    <label>Akreditasi</label>
    <input type="text" name="akreditasi" value="{{ $jurusan->akreditasi }}" class="form-control">
</div>

<button class="btn btn-success">Update</button>

</form>

</div>