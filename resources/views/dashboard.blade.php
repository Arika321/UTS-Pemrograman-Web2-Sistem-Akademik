@extends('layouts.app')

@section('content')
<div class="container fade-in">

    <!-- HEADER -->
    <div class="card-custom p-3 mb-3">
        <h5 class="mb-1">📊 Dashboard</h5>
        <small>Welcome, {{ auth()->user()->name }}</small>
    </div>

    <!-- STAT -->
    <div class="row text-center mb-3">
        <div class="col-md-4">
            <div class="card-custom p-2">
                <h5>{{ $totalJurusan }}</h5>
                <small>Jurusan</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom p-2">
                <h5>{{ $totalMahasiswa }}</h5>
                <small>Mahasiswa</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-custom p-2">
                <h5>{{ $totalMatakuliah }}</h5>
                <small>Matakuliah</small>
            </div>
        </div>
    </div>

    <!-- MENU -->
    <div class="row mb-3">
        <div class="col-md-4">
            <a href="{{ route('jurusan.index') }}" class="menu-card">
                <div class="card-custom p-2 text-center">🏫 Jurusan</div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('mahasiswa.index') }}" class="menu-card">
                <div class="card-custom p-2 text-center">🎓 Mahasiswa</div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('matakuliah.index') }}" class="menu-card">
                <div class="card-custom p-2 text-center">📚 Matakuliah</div>
            </a>
        </div>
    </div>

    <!-- CHART -->
    <div class="row">
        <div class="col-md-6">
            <div class="card-custom p-3">
                <h6>📈 Mahasiswa per Jurusan</h6>
                <div class="chart-box">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card-custom p-3">
                <h6>🥧 Distribusi</h6>
                <div class="chart-box">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
const labels = @json($namaJurusan);
const data = @json($jumlahMahasiswa);

function generateColors(count) {
    let colors = [];
    for (let i = 0; i < count; i++) {
        colors.push(`hsl(${i * 60}, 70%, 60%)`);
    }
    return colors;
}

const colors = generateColors(labels.length);

// BAR
new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: colors,
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, // 🔥 sekarang aman karena ada chart-box
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: { ticks: { color: '#e2e8f0' }},
            y: { ticks: { color: '#e2e8f0' }}
        }
    }
});

// PIE
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: labels,
        datasets: [{
            data: data,
            backgroundColor: colors
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

@endsection