<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
require 'db.php';

$msg = $_GET['msg'] ?? '';

// proses tambah/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = $_POST['kode_matkul'] ?? null;
    $nama = $_POST['nama'] ?? '';
    $sks = (int)($_POST['sks'] ?? 0);

    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO matkul (kode_matkul, nama, sks) VALUES (?, ?, ?)");
        $stmt->execute([$kode, $nama, $sks]);
        header("Location: matkul.php?msg=ditambahkan");
        exit;
    } else {
        $stmt = $pdo->prepare("UPDATE matkul SET nama=?, sks=? WHERE kode_matkul=?");
        $stmt->execute([$nama, $sks, $kode]);
        header("Location: matkul.php?msg=diupdate");
        exit;
    }
}

// hapus
if (isset($_GET['delete'])) {
    $kode = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM matkul WHERE kode_matkul=?");
    $stmt->execute([$kode]);
    header("Location: matkul.php?msg=dihapus");
    exit;
}

// ambil data edit
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM matkul WHERE kode_matkul=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$all = $pdo->query("SELECT * FROM matkul ORDER BY kode_matkul")->fetchAll(PDO::FETCH_ASSOC);
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Mata Kuliah - Sistem Informasi Akademik</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="assets/css/custom.css" rel="stylesheet">
<style>
body {
    background-color: #f4f6fa;
    font-family: "Poppins", sans-serif;
}
.sidebar {
    width: 240px;
    min-height: 100vh;
    background: linear-gradient(180deg, #0d6efd, #0a58ca);
    position: fixed;
    top: 0; left: 0;
    color: #fff;
    padding: 20px 0;
}
.sidebar h4 {
    font-weight: 600;
    text-align: center;
    margin-bottom: 25px;
}
.sidebar .nav-link {
    color: #dbe4f3;
    display: block;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 8px;
    margin: 4px 10px;
    transition: 0.2s;
}
.sidebar .nav-link:hover {
    background-color: rgba(255,255,255,0.2);
    color: #fff;
}
.sidebar .nav-link.active {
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
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}
footer {
    margin-top: 50px;
    text-align: center;
    font-size: 14px;
    color: #777;
    border-top: 1px solid #ddd;
    padding-top: 10px;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4><i class="bi bi-mortarboard"></i> SIAKAD</h4>
    <ul class="nav flex-column">
        <li><a href="dashboard.php" class="nav-link <?= $current=='dashboard.php'?'active':'' ?>"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
        <li><a href="dosen.php" class="nav-link <?= $current=='dosen.php'?'active':'' ?>"><i class="bi bi-person-badge me-2"></i> Dosen</a></li>
        <li><a href="mahasiswa.php" class="nav-link <?= $current=='mahasiswa.php'?'active':'' ?>"><i class="bi bi-people me-2"></i> Mahasiswa</a></li>
        <li><a href="matkul.php" class="nav-link <?= $current=='matkul.php'?'active':'' ?>"><i class="bi bi-book me-2"></i> Mata Kuliah</a></li>
        <li><a href="krs.php" class="nav-link <?= $current=='krs.php'?'active':'' ?>"><i class="bi bi-journal-text me-2"></i> KRS</a></li>
        <li><hr style="border-color:rgba(255,255,255,0.3);"></li>
        <li><a href="logout.php" class="nav-link"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main">
    <h3 class="mb-4 text-primary"><i class="bi bi-book"></i> Data Mata Kuliah</h3>

    <?php if($msg): ?>
        <div class="alert alert-success shadow-sm">
            <i class="bi bi-check-circle"></i> Data berhasil <?= htmlspecialchars($msg) ?>.
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-pencil-square"></i> <?= $edit ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' ?>
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                <div class="col-md-3">
                    <label class="form-label">Kode</label>
                    <input type="text" name="kode_matkul" class="form-control" required 
                           value="<?= $edit ? htmlspecialchars($edit['kode_matkul']) : '' ?>" <?= $edit ? 'readonly' : '' ?>>
                </div>
                <div class="col-md-7">
                    <label class="form-label">Nama Mata Kuliah</label>
                    <input type="text" name="nama" class="form-control" required 
                           value="<?= $edit ? htmlspecialchars($edit['nama']) : '' ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">SKS</label>
                    <input type="number" name="sks" min="1" class="form-control" required 
                           value="<?= $edit ? (int)$edit['sks'] : 3 ?>">
                </div>
                <div class="col-12 text-end">
                    <?php if($edit): ?><a href="matkul.php" class="btn btn-secondary">Batal</a><?php endif; ?>
                    <button class="btn btn-success"><i class="bi bi-save"></i> <?= $edit ? 'Update' : 'Simpan' ?></button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL -->
    <div class="card">
        <div class="card-header bg-light"><i class="bi bi-list-task"></i> Daftar Mata Kuliah</div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0 align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>SKS</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($all as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['kode_matkul']) ?></td>
                        <td><?= htmlspecialchars($r['nama']) ?></td>
                        <td><?= htmlspecialchars($r['sks']) ?></td>
                        <td>
                            <a href="matkul.php?edit=<?= urlencode($r['kode_matkul']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="matkul.php?delete=<?= urlencode($r['kode_matkul']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus matkul ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>© <?= date('Y') ?> Sistem Informasi Akademik | Dibuat oleh <b>Tim Developer</b>.</p>
    </footer>
</div>
</body>
</html>
