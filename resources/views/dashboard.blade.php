<x-layouts.admin>

<div class="h-screen overflow-hidden bg-gray-100 p-5">

    <!-- HEADER -->
    <div class="mb-4">
        <h1 class="text-xl font-bold text-gray-800">
            Dashboard Sistem Akademik
        </h1>
        <p class="text-sm text-gray-500">
            Overview Jurusan, Mahasiswa, dan Matakuliah
        </p>
    </div>

    <!-- STAT CARD -->
    <div class="grid grid-cols-3 gap-4 mb-4">

        <div class="bg-white border-l-4 border-blue-500 rounded-lg shadow p-4">
            <p class="text-gray-500 text-sm">Total Jurusan</p>
            <p class="text-2xl font-bold text-blue-600">{{ $totalJurusan }}</p>
        </div>

        <div class="bg-white border-l-4 border-green-500 rounded-lg shadow p-4">
            <p class="text-gray-500 text-sm">Total Mahasiswa</p>
            <p class="text-2xl font-bold text-green-600">{{ $totalMahasiswa }}</p>
        </div>

        <div class="bg-white border-l-4 border-purple-500 rounded-lg shadow p-4">
            <p class="text-gray-500 text-sm">Total Matakuliah</p>
            <p class="text-2xl font-bold text-purple-600">{{ $totalMatakuliah }}</p>
        </div>

    </div>

    <!-- EXPORT -->
    <div class="bg-white rounded-lg shadow p-4 mb-4">

        <h2 class="text-sm font-bold text-gray-700 mb-3">
            Export Data
        </h2>

        <div class="flex gap-2 flex-wrap text-xs">

            <a href="{{ route('jurusan.excel') }}"
               class="bg-green-500 text-white px-3 py-2 rounded">
                Jurusan Excel
            </a>

            <a href="{{ route('jurusan.pdf') }}"
               class="bg-red-500 text-white px-3 py-2 rounded">
                Jurusan PDF
            </a>

            <a href="{{ route('mahasiswa.excel') }}"
               class="bg-green-600 text-white px-3 py-2 rounded">
                Mahasiswa Excel
            </a>

            <a href="{{ route('mahasiswa.pdf') }}"
               class="bg-red-600 text-white px-3 py-2 rounded">
                Mahasiswa PDF
            </a>

        </div>

    </div>

    <!-- DATA JURUSAN -->
    <div class="bg-white rounded-lg shadow p-4">

        <h2 class="text-sm font-bold text-gray-700 mb-3">
            Data Jurusan
        </h2>

        <div class="space-y-2 text-sm">

            @foreach($namaJurusan as $i => $nama)
                <div class="flex justify-between border-b pb-1 text-gray-700">
                    <span>{{ $nama }}</span>
                    <span class="font-semibold text-gray-900">
                        {{ $jumlahMahasiswa[$i] }} mhs
                    </span>
                </div>
            @endforeach

        </div>

    </div>

</div>

</x-layouts.admin>