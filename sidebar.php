<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar bg-dark text-light p-3" style="width:250px; min-height:100vh;">
  <h5 class="text-center mb-4">📘 Sistem Akademik</h5>
  <ul class="nav flex-column">
    <li class="nav-item mb-1">
      <a href="dashboard.php" class="nav-link <?= $current=='dashboard.php'?'active':'' ?>">🏠 Dashboard</a>
    </li>
    <li class="nav-item mb-1">
      <a href="dosen.php" class="nav-link <?= $current=='dosen.php'?'active':'' ?>">👨‍🏫 Dosen</a>
    </li>
    <li class="nav-item mb-1">
      <a href="mahasiswa.php" class="nav-link <?= $current=='mahasiswa.php'?'active':'' ?>">🎓 Mahasiswa</a>
    </li>
    <li class="nav-item mb-1">
      <a href="matkul.php" class="nav-link <?= $current=='matkul.php'?'active':'' ?>">📚 Matkul</a>
    </li>
    <li class="nav-item mb-1">
      <a href="krs.php" class="nav-link <?= $current=='krs.php'?'active':'' ?>">🗂️ KRS</a>
    </li>
    <li class="nav-item mt-3">
      <a href="logout.php" class="btn btn-danger w-100">Logout</a>
    </li>
  </ul>
</div>
