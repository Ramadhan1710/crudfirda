<?php
session_start();
require 'db.php';

// proteksi login
if (!isset($_SESSION['user'])) header("Location: login.php");

// pesan notifikasi
$msg = $_GET['msg'] ?? '';

// proses tambah / edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = $_POST['nim'];
    $nama    = $_POST['nama'];
    $gender  = $_POST['gender'];
    $no_hp   = $_POST['no_hp'];
    $nidn    = $_POST['nidn'] ?: null;

    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim,nama,gender,no_hp,nidn) VALUES (?,?,?,?,?)");
        $stmt->execute([$nim,$nama,$gender,$no_hp,$nidn]);
        header("Location: mahasiswa.php?msg=Data berhasil ditambahkan");
        exit;
    } else {
        $stmt = $pdo->prepare("UPDATE mahasiswa SET nama=?, gender=?, no_hp=?, nidn=? WHERE nim=?");
        $stmt->execute([$nama,$gender,$no_hp,$nidn,$nim]);
        header("Location: mahasiswa.php?msg=Data berhasil diperbarui");
        exit;
    }
}

// hapus data
if (isset($_GET['delete'])) {
    $nim = $_GET['delete'];
    $pdo->prepare("DELETE FROM mahasiswa WHERE nim=?")->execute([$nim]);
    header("Location: mahasiswa.php?msg=Data berhasil dihapus");
    exit;
}

// ambil data edit & data tabel
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE nim=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$dosenList = $pdo->query("SELECT nidn, nama FROM dosen ORDER BY nama")->fetchAll(PDO::FETCH_ASSOC);
$all = $pdo->query("
    SELECT m.*, d.nama AS pembimbing
    FROM mahasiswa m
    LEFT JOIN dosen d ON m.nidn = d.nidn
    ORDER BY m.nim
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Mahasiswa - SIAKAD</title>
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
    margin-top: 40px;
    text-align: center;
    color: #777;
    font-size: 14px;
    border-top: 1px solid #ddd;
    padding-top: 10px;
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
    <a href="mahasiswa.php" class="bg-light text-primary fw-bold"><i class="bi bi-people me-2"></i> Mahasiswa</a>
    <a href="matkul.php"><i class="bi bi-book me-2"></i> Mata Kuliah</a>
    <a href="krs.php"><i class="bi bi-journal-text me-2"></i> KRS</a>
    <hr style="border-color:rgba(255,255,255,0.3);">
    <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Main -->
<div class="main">
    <h4 class="fw-bold text-primary mb-4"><i class="bi bi-people"></i> Data Mahasiswa</h4>

    <?php if ($msg): ?>
        <div class="alert alert-success py-2"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <!-- Form -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-pencil-square"></i> Form Input / Edit Mahasiswa
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">

                <div class="col-md-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" required
                           value="<?= $edit ? htmlspecialchars($edit['nim']) : '' ?>"
                           <?= $edit ? 'readonly' : '' ?>>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" name="nama" class="form-control" required
                           value="<?= $edit ? htmlspecialchars($edit['nama']) : '' ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Pilih...</option>
                        <option value="L" <?= $edit && $edit['gender']=='L' ? 'selected' : '' ?>>L</option>
                        <option value="P" <?= $edit && $edit['gender']=='P' ? 'selected' : '' ?>>P</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control"
                           value="<?= $edit ? htmlspecialchars($edit['no_hp']) : '' ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Dosen Pembimbing</label>
                    <select name="nidn" class="form-select">
                        <option value="">-- Tidak Ada --</option>
                        <?php foreach ($dosenList as $d): ?>
                            <option value="<?= $d['nidn'] ?>" <?= $edit && $edit['nidn']==$d['nidn'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($d['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-12 text-end">
                    <?php if ($edit): ?>
                        <a href="mahasiswa.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-success"><?= $edit ? 'Update' : 'Simpan' ?></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card">
        <div class="card-header bg-light">
            <i class="bi bi-table"></i> Daftar Mahasiswa
        </div>
        <div class="card-body p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Gender</th>
                        <th>No HP</th>
                        <th>Dosen Pembimbing</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['nim']) ?></td>
                        <td><?= htmlspecialchars($m['nama']) ?></td>
                        <td><?= htmlspecialchars($m['gender']) ?></td>
                        <td><?= htmlspecialchars($m['no_hp']) ?></td>
                        <td><?= htmlspecialchars($m['pembimbing'] ?? '-') ?></td>
                        <td class="text-center">
                            <a href="mahasiswa.php?edit=<?= urlencode($m['nim']) ?>" class="btn btn-sm btn-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <a href="mahasiswa.php?delete=<?= urlencode($m['nim']) ?>" class="btn btn-sm btn-danger"
                               onclick="return confirm('Yakin hapus data ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>© <?= date('Y') ?> Sistem Informasi Akademik | Dibuat dengan ❤️ oleh <a href="#">Tim Developer</a></p>
    </footer>
</div>

</body>
</html>
