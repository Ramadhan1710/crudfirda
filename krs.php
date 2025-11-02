<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';
$msg = $_GET['msg'] ?? '';

// Tambah data KRS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = $_POST['nim'] ?? '';
    $kode_matkul = $_POST['kode_matkul'] ?? '';

    if ($nim && $kode_matkul) {
        try {
            $stmt = $pdo->prepare("INSERT INTO krs (nim, kode_matkul) VALUES (?, ?)");
            $stmt->execute([$nim, $kode_matkul]);
            header("Location: krs.php?msg=✅ KRS berhasil ditambahkan");
            exit;
        } catch (PDOException $e) {
            $msg = ($e->getCode() == 23000)
                ? "❗ KRS sudah ada untuk mahasiswa ini!"
                : "Terjadi kesalahan: " . $e->getMessage();
        }
    } else {
        $msg = "Lengkapi semua data!";
    }
}

// Hapus data KRS
if (isset($_GET['delete'])) {
    $kode = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM krs WHERE kode = ?");
    $stmt->execute([$kode]);
    header("Location: krs.php?msg=🗑️ KRS berhasil dihapus");
    exit;
}

// Ambil data
$mahasiswa = $pdo->query("SELECT nim, nama FROM mahasiswa ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);
$matkul = $pdo->query("SELECT kode_matkul, nama, sks FROM matkul ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);
$sql = "
SELECT k.kode, k.nim, m.nama AS nama_mahasiswa, 
       k.kode_matkul, mk.nama AS nama_matkul, mk.sks
FROM krs k
JOIN mahasiswa m ON k.nim = m.nim
JOIN matkul mk ON k.kode_matkul = mk.kode_matkul
ORDER BY m.nama
";
$krsList = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data KRS - SIAKAD</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
    <a href="dashboard.php"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="dosen.php"><i class="bi bi-person-badge me-2"></i> Dosen</a>
    <a href="mahasiswa.php"><i class="bi bi-people me-2"></i> Mahasiswa</a>
    <a href="matkul.php"><i class="bi bi-book me-2"></i> Mata Kuliah</a>
    <a href="krs.php" class="active"><i class="bi bi-journal-text me-2"></i> KRS</a>
    <hr style="border-color:rgba(255,255,255,0.3);">
    <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Main -->
<div class="main">
    <h4 class="mb-4 text-primary fw-bold"><i class="bi bi-journal-text"></i> Data KRS Mahasiswa</h4>

    <?php if($msg): ?>
        <div class="alert alert-info shadow-sm"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <!-- Form Tambah -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white"><i class="bi bi-plus-circle"></i> Tambah KRS</div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">Mahasiswa</label>
                    <select name="nim" class="form-select" required>
                        <option value="">-- Pilih Mahasiswa --</option>
                        <?php foreach($mahasiswa as $m): ?>
                        <option value="<?= htmlspecialchars($m['nim']) ?>">
                            <?= htmlspecialchars($m['nim'].' - '.$m['nama']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Mata Kuliah</label>
                    <select name="kode_matkul" class="form-select" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach($matkul as $mk): ?>
                        <option value="<?= htmlspecialchars($mk['kode_matkul']) ?>">
                            <?= htmlspecialchars($mk['kode_matkul'].' - '.$mk['nama'].' ('.$mk['sks'].' SKS)') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

   <!-- ... Bagian atas tetap sama ... -->

<!-- Tabel Data -->
<div class="card">
    <div class="card-header bg-light">
        <i class="bi bi-list-task"></i> Daftar KRS Mahasiswa
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0 align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>Kode</th>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Kode Matkul</th>
                    <th>Nama Matkul</th>
                    <th>SKS</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if($krsList): ?>
                <?php foreach($krsList as $k): ?>
                <tr>
                    <td class="text-center"><?= htmlspecialchars($k['kode']) ?></td>
                    <td><?= htmlspecialchars($k['nim']) ?></td>
                    <td><?= htmlspecialchars($k['nama_mahasiswa']) ?></td>
                    <td><?= htmlspecialchars($k['kode_matkul']) ?></td>
                    <td><?= htmlspecialchars($k['nama_matkul']) ?></td>
                    <td class="text-center"><?= htmlspecialchars($k['sks']) ?></td>
                    <td class="text-center">
                        <a href="krs.php?delete=<?= $k['kode'] ?>" 
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                           <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center py-3">Belum ada data KRS</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

