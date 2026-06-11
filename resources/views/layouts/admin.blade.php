<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel Akademik</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <div class="w-64 bg-slate-900 text-white flex flex-col">

        <div class="p-5 text-xl font-bold border-b border-gray-700">
            🎓 Akademik Panel
        </div>

        <a href="/dashboard" class="p-4 hover:bg-slate-700">Dashboard</a>
        <a href="#" class="p-4 hover:bg-slate-700">Jurusan</a>
        <a href="#" class="p-4 hover:bg-slate-700">Mahasiswa</a>
        <a href="#" class="p-4 hover:bg-slate-700">Matakuliah</a>

    </div>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <div class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="font-bold text-gray-700">Dashboard</h1>
            <div class="text-sm text-gray-600">
                👤 {{ Auth::user()->name }}
            </div>
        </div>

        <!-- CONTENT -->
        <main class="p-6 overflow-y-auto">
            {{ $slot }}
        </main>

    </div>
</div>

</body>
</html>