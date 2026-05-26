<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'koneksi.php';

// Proteksi Halaman
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'Penghuni') { 
    header("Location: index.php"); 
    exit(); 
}

$id_user_login = $_SESSION['id_user'];

// Ambil info lengkap data penghuni
$query_user = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user_login'");
$data_mhs = mysqli_fetch_assoc($query_user);
$avatar_mhs = ($data_mhs['foto_profil'] == 'default.png' || empty($data_mhs['foto_profil'])) ? 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' : 'uploads/' . $data_mhs['foto_profil'];

// Logika Proses Upload Bukti Setoran Iuran
if(isset($_POST['upload_bukti'])) {
    $id_pembayaran = $_POST['id_pembayaran'];
    $file_nama = $_FILES['bukti_bayar']['name'];
    $file_tmp = $_FILES['bukti_bayar']['tmp_name'];
    $ekstensi = pathinfo($file_nama, PATHINFO_EXTENSION);
    
    $nama_baru = "STRUK_" . $id_pembayaran . "_" . time() . "." . $ekstensi;
    $folder_target = "uploads/" . $nama_baru;
    
    if(move_uploaded_file($file_tmp, $folder_target)) { 
        mysqli_query($koneksi, "UPDATE pembayaran SET bukti_bayar='$nama_baru', status='Menunggu Verifikasi' WHERE id_pembayaran='$id_pembayaran'");
        echo "<script>alert('Bukti transfer berhasil dikirim, mohon tunggu validasi admin!'); window.location='dashboard_penghuni.php#section-tagihan';</script>";
    }
}

// Perhitungan Kas Bersama
$total_masuk   = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM kas_asrama WHERE tipe='Masuk'"))['total'] ?? 0;
$total_keluar  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM kas_asrama WHERE tipe='Keluar'"))['total'] ?? 0;
$saldo_asrama  = $total_masuk - $total_keluar;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAS - Dashboard Penghuni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 90px; }
        body { background-color: #f8f9fa; }
        .sticky-navbar { position: sticky; top: 0; z-index: 1020; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        @media print {
            .sticky-navbar, form, button, .btn, #section-papan, .badge-kas, .no-print { display: none !important; }
            body { background: white; color: black; }
            .card { border: none !important; box-shadow: none !important; }
            table { width: 100% !important; border: 1px solid #000 !important; }
            th, td { border: 1px solid #000 !important; padding: 6px !important; }
            .print-only { display: block !important; }
        }
        .print-only { display: none; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-navbar">
  <div class="container-fluid px-4">
    <a class="navbar-brand fw-bold text-white" href="#"><i class="fa-solid fa-graduation-cap me-2"></i>SIMAS PORTAL</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-medium">
        <li class="nav-item"><a class="nav-link" href="#section-papan"><i class="fa-solid fa-bullhorn me-1"></i> Papan Informasi</a></li>
        <li class="nav-item"><a class="nav-link" href="#section-tagihan"><i class="fa-solid fa-receipt me-1"></i> Tagihan Iuran</a></li>
        <li class="nav-item"><a class="nav-link" href="#section-piket"><i class="fa-solid fa-broom me-1"></i> Jadwal Piket</a></li>
      </ul>
      
      <div class="d-flex align-items-center gap-3 border-start ps-3 border-light-subtle text-white dropdown">
         <div class="text-end d-none d-sm-block">
             <span class="fw-bold d-block small"><?= $data_mhs['nama']; ?></span>
             <span class="text-warning small fs-6 font-monospace">Kamar: <?= $data_mhs['no_kamar'] ? $data_mhs['no_kamar'] : '-'; ?></span>
         </div>
         <a href="#" class="dropdown-toggle d-flex align-items-center text-decoration-none" data-bs-toggle="dropdown">
             <img src="<?= $avatar_mhs; ?>" class="rounded-circle shadow-sm" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #ffc107;">
         </a>
         <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
             <li><a class="dropdown-item small" href="edit_profil.php"><i class="fa-solid fa-id-card me-2 text-secondary"></i> Update Biodata</a></li>
             <li><hr class="dropdown-divider"></li>
             <li><a class="dropdown-item small text-danger" href="logout.php"><i class="fa-solid fa-power-off me-2"></i> Keluar</a></li>
         </ul>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <div class="card shadow-sm border-0 text-white mb-4 badge-kas" style="background: linear-gradient(45deg, #11998e, #38ef7d);">
        <div class="card-body p-3 d-flex justify-content-between align-items-center">
            <div><p class="mb-0 small text-uppercase font-monospace fw-bold">Saldo Kas Asrama Saat Ini (Transparan)</p><h2 class="fw-bold mb-0">Rp <?= number_format($saldo_asrama,0,',','.') ?></h2></div>
            <button onclick="window.print()" class="btn btn-light btn-sm fw-bold shadow-sm no-print"><i class="fa-solid fa-print me-1"></i>Cetak Saldo</button>
        </div>
    </div>

    <div id="section-papan" class="card border-0 shadow-sm bg-warning-subtle border-start border-warning border-4 mb-4">
        <div class="card-body">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-bullhorn text-warning me-2"></i> Papan Informasi Terkini</h5>
            <?php 
            $q_info = mysqli_query($koneksi, "SELECT * FROM pengumuman ORDER BY id_pengumuman DESC LIMIT 3");
            if(mysqli_num_rows($q_info) == 0) { echo "<p class='small text-muted mb-0'>Belum ada pengumuman.</p>"; }
            while($info = mysqli_fetch_assoc($q_info)) {
                echo "<div class='mb-2 border-bottom pb-2'><strong>".$info['judul']."</strong><p class='small mb-0 text-secondary'>".$info['isi']."</p></div>";
            }
            ?>
        </div>
    </div>

    <div id="section-tagihan" class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3 fw-bold text-dark"><i class="fa-solid fa-receipt text-primary me-2"></i> Riwayat Pembayaran Iuran Bulanan Anda</div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Bulan Periode</th><th>Nominal</th><th>Status Pembayaran</th><th class="no-print">Aksi Upload</th></tr>
                </thead>
                <tbody>
                    <?php
                    $q_tagihan = mysqli_query($koneksi, "SELECT * FROM pembayaran WHERE id_user = '$id_user_login' ORDER BY id_pembayaran DESC");
                    if(mysqli_num_rows($q_tagihan) == 0) { echo "<tr><td colspan='4' class='text-center py-3 text-muted small'>Belum ada riwayat tagihan.</td></tr>"; }
                    while($t = mysqli_fetch_assoc($q_tagihan)) {
                    ?>
                    <tr>
                        <td class="fw-bold"><?= $t['periode'] ?></td>
                        <td>Rp <?= number_format($t['jumlah'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-<?= $t['status']=='Lunas'?'success':($t['status']=='Menunggu Verifikasi'?'warning text-dark':'danger') ?>"><?= $t['status'] ?></span></td>
                        <td class="no-print">
                            <?php if($t['status'] == 'Belum Dibayar' || $t['status'] == 'Ditolak'): ?>
                                <form method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                                    <input type="hidden" name="id_pembayaran" value="<?= $t['id_pembayaran'] ?>">
                                    <input type="file" name="bukti_bayar" class="form-control form-control-sm" required>
                                    <button type="submit" name="upload_bukti" class="btn btn-primary btn-sm">Kirim</button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted small">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div id="section-piket" class="card shadow-sm border-0 mb-5">
        <div class="card-header bg-white py-3 fw-bold text-dark"><i class="fa-solid fa-broom text-info me-2"></i> Jadwal Piket Kebersihan Asrama</div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Hari</th><th>Waktu</th><th>Petugas</th><th>Area Tugas</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php 
                    // Mengambil semua jadwal piket dan mengurutkannya berdasarkan nama hari resmi
                    $q_piket = mysqli_query($koneksi, "SELECT jadwal_piket.*, users.nama FROM jadwal_piket LEFT JOIN users ON jadwal_piket.id_user = users.id_user ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')");
                    if(mysqli_num_rows($q_piket) == 0) { echo "<tr><td colspan='5' class='text-center py-3 text-muted small'>Belum ada jadwal piket yang dibuat oleh pengelola.</td></tr>"; }
                    while($p = mysqli_fetch_assoc($q_piket)) {
                        // Menandai baris jika giliran piket adalah user yang sedang login agar lebih mencolok
                        $is_me = ($p['id_user'] == $id_user_login) ? 'table-warning fw-bold' : '';
                    ?>
                    <tr class="<?= $is_me ?>">
                        <td><strong><?= $p['hari'] ?></strong></td>
                        <td><?= $p['waktu'] ?></td>
                        <td><?= $p['nama'] ? $p['nama'] : 'Belum diatur' ?> <?= ($p['id_user'] == $id_user_login) ? '<span class="badge bg-dark ms-1">Kamu</span>' : '' ?></td>
                        <td><?= $p['area_tugas'] ?></td>
                        <td>
                            <?php if($p['status'] == 'Belum'): ?>
                                <span class="badge bg-warning text-dark">Belum Selesai</span>
                            <?php else: ?>
                                <span class="badge bg-success">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>