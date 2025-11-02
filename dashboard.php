<?php
// dashboard.php (versi modern - disamakan gaya dengan mahasiswa.php)

defined('APP_ENV') or define('APP_ENV', 'development');
session_start();

if (APP_ENV === 'development' && !isset($_SESSION['user'])) {
    $_SESSION['user'] = 'dev_admin';
}

if (APP_ENV !== 'development' && !isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require 'db.php';

// Hitung total data
$jumlahDosen  = $pdo->query("SELECT COUNT(*) FROM dosen")->fetchColumn();
$jumlahMhs    = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$jumlahMatkul = $pdo->query("SELECT COUNT(*) FROM matkul")->fetchColumn();
$jumlahKrs    = $pdo->query("SELECT COUNT(*) FROM krs")->fetchColumn();

$mhsL = $pdo->query("SELECT COUNT(*) FROM mahasiswa WHERE gender='L'")->fetchColumn();
$mhsP = $pdo->query("SELECT COUNT(*) FROM mahasiswa WHERE gender='P'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard - SIAKAD</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {
    background-color: #f4f6f9;
    font-family: "Poppins", sans-serif;
}
.sidebar {
    background: linear-gradient(180deg, #0d6efd, #0b5ed7);
    color: #fff;
    min-height: 100vh;
    width: 240px;
    position: fixed;
    left: 0; top: 0;
    padding-top: 20px;
    box-shadow: 2px 0 8px rgba(0,0,0,0.1);
}
.sidebar h4 {
    text-align: center;
    font-weight: 600;
}
.sidebar a {
    color: #fff;
    text-decoration: none;
    display: block;
    padding: 10px 20px;
    border-radius: 6px;
    margin: 4px 10px;
    transition: 0.2s;
}
.sidebar a:hover {
    background-color: rgba(255,255,255,0.2);
}
.sidebar a.active {
    background-color: #fff;
    color: #0d6efd;
    font-weight: 600;
}
.main {
    margin-left: 240px;
    padding: 30px;
}
.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-5px);
}
.card-header {
    font-weight: 600;
}
footer {
    margin-top: 60px;
    padding: 15px 0;
    text-align: center;
    font-size: 14px;
    color: #777;
    border-top: 1px solid #ddd;
    background-color: #f9fafc;
}
footer a {
    color: #0d6efd;
    text-decoration: none;
}
footer a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4><i class="bi bi-mortarboard"></i> SIAKAD</h4>
    <hr style="border-color:rgba(255,255,255,0.3);">
    <a href="dashboard.php" class="active"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="dosen.php"><i class="bi bi-person-badge me-2"></i> Dosen</a>
    <a href="mahasiswa.php"><i class="bi bi-people me-2"></i> Mahasiswa</a>
    <a href="matkul.php"><i class="bi bi-book me-2"></i> Mata Kuliah</a>
    <a href="krs.php"><i class="bi bi-journal-text me-2"></i> KRS</a>
    <hr style="border-color:rgba(255,255,255,0.3);">
    <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h4 class="mb-4 text-primary fw-bold"><i class="bi bi-speedometer2"></i> Dashboard Sistem Akademik</h4>

    <!-- Kartu Ringkasan -->
    <div class="row g-3">
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="bi bi-person-badge text-primary"></i>
                    <h5 class="mt-2"><?= $jumlahDosen ?></h5>
                    <p class="text-muted mb-2">Dosen</p>
                    <a href="dosen.php" class="btn btn-sm btn-outline-primary">Lihat</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="bi bi-people text-success"></i>
                    <h5 class="mt-2"><?= $jumlahMhs ?></h5>
                    <p class="text-muted mb-2">Mahasiswa</p>
                    <a href="mahasiswa.php" class="btn btn-sm btn-outline-success">Lihat</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="bi bi-book text-warning"></i>
                    <h5 class="mt-2"><?= $jumlahMatkul ?></h5>
                    <p class="text-muted mb-2">Mata Kuliah</p>
                    <a href="matkul.php" class="btn btn-sm btn-outline-warning">Lihat</a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <i class="bi bi-journal-text text-danger"></i>
                    <h5 class="mt-2"><?= $jumlahKrs ?></h5>
                    <p class="text-muted mb-2">KRS</p>
                    <a href="krs.php" class="btn btn-sm btn-outline-danger">Lihat</a>
                </div>
            </div>
        </div>
    </div>

    <hr class="my-4">

    <!-- Grafik Statistik -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-bar-chart"></i> Mahasiswa Berdasarkan Gender
                </div>
                <div class="card-body">
                    <canvas id="chartGender" height="180"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-pie-chart"></i> Komposisi Data Sistem
                </div>
                <div class="card-body">
                    <canvas id="chartData" height="180"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© <?= date('Y') ?> Sistem Informasi Akademik | Dibuat dengan ❤️ oleh <a href="#">Tim Developer</a>.</p>
    </footer>
</div>

<!-- Chart.js Script -->
<script>
new Chart(document.getElementById('chartGender'), {
    type: 'bar',
    data: {
        labels: ['Laki-laki', 'Perempuan'],
        datasets: [{
            label: 'Jumlah Mahasiswa',
            data: [<?= (int)$mhsL ?>, <?= (int)$mhsP ?>],
            backgroundColor: ['#0d6efd', '#e83e8c']
        }]
    },
    options: { scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('chartData'), {
    type: 'doughnut',
    data: {
        labels: ['Dosen', 'Mahasiswa', 'Mata Kuliah', 'KRS'],
        datasets: [{
            data: [<?= (int)$jumlahDosen ?>, <?= (int)$jumlahMhs ?>, <?= (int)$jumlahMatkul ?>, <?= (int)$jumlahKrs ?>],
            backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545']
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>

</body>
</html>
