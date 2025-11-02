<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
require 'db.php';

$msg = $_GET['msg'] ?? '';

// HANDLE POST ADD / UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nidn = $_POST['nidn'] ?? null;
    $nama = $_POST['nama'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $no_hp = $_POST['no_hp'] ?? '';

    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO dosen (nidn,nama,gender,no_hp) VALUES (?,?,?,?)");
        $stmt->execute([$nidn, $nama, $gender, $no_hp]);
        header("Location: dosen.php?msg=ditambahkan");
        exit;
    } elseif ($_POST['action'] === 'edit') {
        $stmt = $pdo->prepare("UPDATE dosen SET nama=?, gender=?, no_hp=? WHERE nidn=?");
        $stmt->execute([$nama, $gender, $no_hp, $nidn]);
        header("Location: dosen.php?msg=diupdate");
        exit;
    }
}

// HANDLE DELETE
if (isset($_GET['delete'])) {
    $nidn = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM dosen WHERE nidn=?");
    $stmt->execute([$nidn]);
    header("Location: dosen.php?msg=dihapus");
    exit;
}

// DATA UNTUK TABEL
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM dosen WHERE nidn=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
$dosenAll = $pdo->query("SELECT * FROM dosen ORDER BY nidn")->fetchAll(PDO::FETCH_ASSOC);

// CEK HALAMAN AKTIF UNTUK SIDEBAR
$current = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dosen - Sistem Informasi Akademik</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    background-color: #f5f7fb;
    font-family: "Poppins", sans-serif;
}

/* === SIDEBAR === */
.sidebar {
    background: linear-gradient(180deg, #007bff, #0056b3);
    color: #fff;
    width: 240px;
    min-height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
    padding-top: 20px;
    box-shadow: 2px 0 8px rgba(0,0,0,0.08);
}
.sidebar h4 {
    text-align: center;
    font-weight: 600;
}
.sidebar hr {
    border-color: rgba(255,255,255,0.3);
}
.sidebar a {
    color: #fff;
    display: block;
    text-decoration: none;
    padding: 10px 20px;
    margin: 4px 10px;
    border-radius: 8px;
    transition: all 0.25s ease;
}
.sidebar a:hover {
    background-color: rgba(255,255,255,0.2);
}
.sidebar a.active {
    background-color: #fff;
    color: #0d6efd;
    font-weight: 600;
    box-shadow: inset 0 0 6px rgba(0,0,0,0.1);
}

/* === MAIN === */
.main {
    margin-left: 240px;
    padding: 30px;
}
.card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

/* === FOOTER === */
footer {
    margin-top: 50px;
    text-align: center;
    font-size: 14px;
    color: #777;
    border-top: 1px solid #ddd;
    padding-top: 10px;
}
footer a {
    color: #007bff;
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
    <hr>
    <a href="dashboard.php" class="<?= $current=='dashboard.php'?'active':'' ?>"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
    <a href="dosen.php" class="<?= $current=='dosen.php'?'active':'' ?>"><i class="bi bi-person-badge me-2"></i> Dosen</a>
    <a href="mahasiswa.php" class="<?= $current=='mahasiswa.php'?'active':'' ?>"><i class="bi bi-people me-2"></i> Mahasiswa</a>
    <a href="matkul.php" class="<?= $current=='matkul.php'?'active':'' ?>"><i class="bi bi-book me-2"></i> Mata Kuliah</a>
    <a href="krs.php" class="<?= $current=='krs.php'?'active':'' ?>"><i class="bi bi-journal-text me-2"></i> KRS</a>
    <hr>
    <a href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="main">
    <h3 class="mb-4 text-primary"><i class="bi bi-person-badge"></i> Data Dosen</h3>

    <?php if($msg): ?>
        <div class="alert alert-success shadow-sm">
            <i class="bi bi-check-circle"></i> Data berhasil <?= htmlspecialchars($msg) ?>.
        </div>
    <?php endif; ?>

    <!-- Form Input / Edit -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="bi bi-pencil-square"></i> <?= $edit ? 'Edit Dosen' : 'Tambah Dosen' ?>
        </div>
        <div class="card-body">
            <form method="post" class="row g-3">
                <input type="hidden" name="action" value="<?= $edit ? 'edit' : 'add' ?>">
                <div class="col-md-3">
                    <label class="form-label">NIDN</label>
                    <input type="text" name="nidn" class="form-control" required 
                        value="<?= $edit ? htmlspecialchars($edit['nidn']) : '' ?>" <?= $edit ? 'readonly' : '' ?>>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Nama Dosen</label>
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
                <div class="col-md-2">
                    <label class="form-label">No HP</label>
                    <input type="text" name="no_hp" class="form-control" 
                        value="<?= $edit ? htmlspecialchars($edit['no_hp']) : '' ?>">
                </div>
                <div class="col-12 text-end">
                    <?php if($edit): ?>
                        <a href="dosen.php" class="btn btn-secondary">Batal</a>
                    <?php endif; ?>
                    <button class="btn btn-success"><i class="bi bi-save"></i> <?= $edit ? 'Update' : 'Simpan' ?></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Dosen -->
    <div class="card">
        <div class="card-header bg-light"><i class="bi bi-list-task"></i> Daftar Dosen</div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0 align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>NIDN</th>
                        <th>Nama</th>
                        <th>Gender</th>
                        <th>No HP</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($dosenAll as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['nidn']) ?></td>
                        <td><?= htmlspecialchars($d['nama']) ?></td>
                        <td><?= htmlspecialchars($d['gender']) ?></td>
                        <td><?= htmlspecialchars($d['no_hp']) ?></td>
                        <td>
                            <a href="dosen.php?edit=<?= urlencode($d['nidn']) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="dosen.php?delete=<?= urlencode($d['nidn']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus dosen ini?')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>© <?= date('Y') ?> Sistem Informasi Akademik | Dibuat dengan ❤️ oleh <a href="#">Tim Developer</a>.</p>
    </footer>
</div>
</body>
</html>
