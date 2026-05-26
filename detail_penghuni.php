<?php
session_start();
include 'koneksi.php';
include 'navbar.php';

// Proteksi Halaman: Hanya Admin atau Bendahara yang boleh melihat
if (!isset($_SESSION['role']) || ($_SESSION['role'] != 'Admin' && $_SESSION['role'] != 'Bendahara')) { 
    header("Location: dashboard_penghuni.php"); 
    exit(); 
}

// Pastikan ada ID user yang dikirim melalui URL
if (!isset($_GET['id'])) {
    echo "<script>alert('Pilih penghuni terlebih dahulu!'); window.location='dashboard_admin.php';</script>";
    exit();
}

$id_target = mysqli_real_escape_string($koneksi, $_GET['id']);

// Ambil data mahasiswa tersebut
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_target' AND role = 'Penghuni'");
$mahasiswa = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$mahasiswa) {
    echo "<script>alert('Data mahasiswa tidak ditemukan!'); window.location='dashboard_admin.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAS - Profil Penghuni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow border-0">
                <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fa-solid fa-user-grad me-2"></i> Biodata Mahasiswa Asrama</h5>
                    <span class="badge bg-info">Kamar: <?= $mahasiswa['no_kamar'] ? $mahasiswa['no_kamar'] : '-' ?></span>
                </div>
                <div class="card-body p-4 text-center">
                    
                    <?php 
                    $foto_display = ($mahasiswa['foto_profil'] == 'default.png' || empty($mahasiswa['foto_profil'])) ? 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' : 'uploads/' . $mahasiswa['foto_profil'];
                    ?>
                    <img src="<?= $foto_display ?>" class="rounded-circle img-thumbnail shadow-sm mb-3" style="width: 130px; height: 130px; object-fit: cover;">
                    
                    <h4 class="fw-bold text-dark mb-1"><?= $mahasiswa['nama'] ?></h4>
                    <p class="text-secondary small mb-4"><i class="fa-solid fa-envelope me-1"></i> <?= $mahasiswa['email'] ?></p>
                    
                    <hr class="text-muted">

                    <table class="table table-borderless text-start align-middle mt-3">
                        <tr>
                            <td width="35%" class="text-secondary small fw-bold"><i class="fa-solid fa-calendar me-2"></i> Tgl Lahir</td>
                            <td width="5%">:</td>
                            <td class="fw-semibold"><?= $mahasiswa['tanggal_lahir'] ? date('d F Y', strtotime($mahasiswa['tanggal_lahir'])) : '<span class="text-muted small fw-normal">Belum diisi</span>' ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary small fw-bold"><i class="fa-solid fa-phone me-2"></i> No. HP / WA</td>
                            <td>:</td>
                            <td class="fw-semibold">
                                <?php if($mahasiswa['no_hp']): ?>
                                    <a href="https://wa.me/<?= $mahasiswa['no_hp'] ?>" target="_blank" class="text-decoration-none text-success">
                                        <?= $mahasiswa['no_hp'] ?> <i class="fa-brands fa-whatsapp ms-1"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small fw-normal">Belum diisi</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-secondary small fw-bold"><i class="fa-solid fa-building-columns me-2"></i> Kampus</td>
                            <td>:</td>
                            <td class="fw-semibold"><?= $mahasiswa['ampus'] ? $mahasiswa['kampus'] : ($mahasiswa['kampus'] ? $mahasiswa['kampus'] : '<span class="text-muted small fw-normal">Belum diisi</span>') ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary small fw-bold"><i class="fa-solid fa-graduation-cap me-2"></i> Program Studi</td>
                            <td>:</td>
                            <td class="fw-semibold"><?= $mahasiswa['jurusan'] ? $mahasiswa['jurusan'] : '<span class="text-muted small fw-normal">Belum diisi</span>' ?></td>
                        </tr>
                        <tr>
                            <td class="text-secondary small fw-bold"><i class="fa-solid fa-layer-group me-2"></i> Semester</td>
                            <td>:</td>
                            <td class="fw-semibold"><?= $mahasiswa['semester'] ? 'Semester ' . $mahasiswa['semester'] : '<span class="text-muted small fw-normal">Belum diisi</span>' ?></td>
                        </tr>
                    </table>

                    <div class="mt-4 pt-2">
                        <a href="dashboard_admin.php" class="btn btn-secondary w-100 shadow-sm"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>