<?php
if (!isset($_SESSION)) { session_start(); }
if (!isset($_SESSION['id_user'])) { header("Location: index.php"); exit(); }
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow">
  <div class="container-fluid">
    <a class="navbar-brand font-weight-bold" href="#">SIMAS Asrama</a>
    <button class="navbar-collapse navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
      <ul class="navbar-nav">
        <?php if ($_SESSION['role'] == 'Admin' || $_SESSION['role'] == 'Bendahara'): ?>
            <li class="nav-item"><a class="nav-link" href="dashboard_admin.php">Dashboard Admin</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="dashboard_penghuni.php">Dashboard Penghuni</a></li>
        <li class="nav-item">
    <a class="nav-link text-white fw-bold me-2" href="edit_profil.php">
        <i class="fa-solid fa-user-pen me-1"></i> Profil Saya
    </a>
</li>
      </ul>
      <span class="navbar-text text-white me-3">
         Halo, <strong><?= $_SESSION['nama']; ?> (<?= $_SESSION['role']; ?>)</strong> 
         <a href="logout.php" class="btn btn-sm btn-danger ms-2">Keluar</a>
      </span>
    </div>
  </div>
</nav>