<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'koneksi.php';

// Proteksi Halaman: Pastikan aman dari nilai null/kosong
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Bendahara')) { 
    header("Location: index.php"); 
    exit(); 
}
include 'navbar.php';

// ... (Sisa kode proses tagihan, kas, pengumuman ke bawah jangan diubah, biarkan tetap sama)

// ==========================================
//          LOGIKA PROSES ACTION (POST/GET)
// ==========================================

// 1. TERBITKAN IURAN BULANAN (TAGIHAN)
if(isset($_POST['buat_tagihan'])) {
    $periode = mysqli_real_escape_string($koneksi, $_POST['periode']);
    $jumlah = $_POST['jumlah'];
    $users = mysqli_query($koneksi, "SELECT id_user FROM users WHERE role='Penghuni'");
    while($u = mysqli_fetch_assoc($users)) {
        $uid = $u['id_user'];
        mysqli_query($koneksi, "INSERT INTO pembayaran (id_user, periode, jumlah, status) VALUES ('$uid', '$periode', '$jumlah', 'Belum Dibayar')");
    }
    echo "<script>alert('Tagihan periode $periode berhasil diterbitkan ke semua penghuni!'); window.location='dashboard_admin.php';</script>";
}

// 2. VERIFIKASI IURAN (Masuk ke Kas Otomatis jika Lunas)
if(isset($_GET['verifikasi'])) {
    $id_p = $_GET['verifikasi'];
    $status_baru = $_GET['status']; 
    
    if ($status_baru == 'Lunas') {
        $pembayaran_info = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT p.*, u.nama FROM pembayaran p JOIN users u ON p.id_user=u.id_user WHERE p.id_pembayaran='$id_p'"));
        $nominal = $pembayaran_info['jumlah'];
        $ket_kas = "Iuran Bulanan (" . $pembayaran_info['periode'] . ") - " . $pembayaran_info['nama'];
        
        // Validasi double input kas
        $cek_double = mysqli_query($koneksi, "SELECT * FROM kas_asrama WHERE keterangan='$ket_kas'");
        if (mysqli_num_rows($cek_double) == 0) {
            mysqli_query($koneksi, "INSERT INTO kas_asrama (tipe, keterangan, jumlah) VALUES ('Masuk', '$ket_kas', '$nominal')");
        }
    }
    mysqli_query($koneksi, "UPDATE pembayaran SET status='$status_baru' WHERE id_pembayaran='$id_p'");
    header("Location: dashboard_admin.php");
}

// 3. INPUT MANUAL FINANSIAL (KAS MASUK/KELUAR)
if(isset($_POST['tambah_kas_manual'])) {
    $tipe = $_POST['tipe'];
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $jumlah = $_POST['jumlah'];
    mysqli_query($koneksi, "INSERT INTO kas_asrama (tipe, keterangan, jumlah) VALUES ('$tipe', '$keterangan', '$jumlah')");
    echo "<script>alert('Transaksi Kas berhasil dicatat!'); window.location='dashboard_admin.php';</script>";
}

// 4. SIARKAN PENGUMUMAN BARU
if(isset($_POST['tambah_pengumuman'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    mysqli_query($koneksi, "INSERT INTO pengumuman (judul, isi) VALUES ('$judul', '$isi')");
    echo "<script>alert('Pengumuman resmi berhasil disiarkan!'); window.location='dashboard_admin.php';</script>";
}

// 5. TAMBAH JADWAL PIKET BARU
if(isset($_POST['tambah_piket'])) {
    $hari = $_POST['hari'];
    $waktu = mysqli_real_escape_string($koneksi, $_POST['waktu']);
    $area_tugas = mysqli_real_escape_string($koneksi, $_POST['area_tugas']);
    $id_user = $_POST['id_user'];
    mysqli_query($koneksi, "INSERT INTO jadwal_piket (hari, waktu, area_tugas, id_user, status) VALUES ('$hari', '$waktu', '$area_tugas', '$id_user', 'Belum')");
    echo "<script>alert('Jadwal piket berhasil disimpan!'); window.location='dashboard_admin.php';</script>";
}

// 6. UBAH STATUS PIKET JADI SELESAI
if(isset($_GET['piket_selesai'])) {
    $id_j = $_GET['piket_selesai'];
    mysqli_query($koneksi, "UPDATE jadwal_piket SET status='Selesai' WHERE id_jadwal='$id_j'");
    header("Location: dashboard_admin.php");
}

// ==========================================
//          KUMPULAN DATA STATISTIK
// ==========================================
$hitung_penghuni = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE role='Penghuni'"))['total'];
$hitung_menunggu = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pembayaran WHERE status='Menunggu Verifikasi'"))['total'];
$total_masuk     = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM kas_asrama WHERE tipe='Masuk'"))['total'] ?? 0;
$total_keluar    = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT SUM(jumlah) as total FROM kas_asrama WHERE tipe='Keluar'"))['total'] ?? 0;
$saldo_saat_ini  = $total_masuk - $total_keluar;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAS - Dashboard Pengelola Kelompok 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container-fluid px-4 mt-4">
    
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white shadow-sm border-0">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small mb-1" style="opacity: 0.8;">Total Penghuni</h6>
                    <h3 class="fw-bold mb-0"><?= $hitung_penghuni; ?> Mahasiswa</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white shadow-sm border-0">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small mb-1" style="opacity: 0.8;">Total Kas Masuk</h6>
                    <h3 class="fw-bold mb-0">Rp <?= number_format($total_masuk, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-danger text-white shadow-sm border-0">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small mb-1" style="opacity: 0.8;">Total Kas Keluar</h6>
                    <h3 class="fw-bold mb-0">Rp <?= number_format($total_keluar, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-dark text-warning shadow-sm border-0">
                <div class="card-body p-4">
                    <h6 class="text-uppercase small mb-1 text-white" style="opacity: 0.8;">Sisa Saldo Bersih</h6>
                    <h3 class="fw-bold mb-0">Rp <?= number_format($saldo_saat_ini, 0, ',', '.'); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 fw-bold text-secondary">
                    <i class="fa-solid fa-chart-line text-primary me-2"></i> Monitor Arus Buku Besar Finansial Asrama
                </div>
                <div class="card-body p-4">
                    <canvas id="keuanganChart" style="max-height: 230px; width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-primary text-white py-3 fw-bold">
                    <i class="fa-solid fa-file-invoice-dollar me-2"></i> 1. Tagih Iuran Bulanan
                </div>
                <div class="card-body p-3">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Periode Bulan</label>
                            <input type="text" name="periode" class="form-control" placeholder="Contoh: Agustus 2026" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Nominal (Rp)</label>
                            <input type="number" name="jumlah" class="form-control" value="750000" required>
                        </div>
                        <button type="submit" name="buat_tagihan" class="btn btn-primary w-100">Sebarkan Tagihan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-warning text-dark py-3 fw-bold">
                    <i class="fa-solid fa-calculator me-2"></i> 2. Log Kas Keluar/Masuk
                </div>
                <div class="card-body p-3">
                    <form method="POST">
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary">Jenis</label>
                            <select name="tipe" class="form-select" required>
                                <option value="Keluar">Kas Keluar (Operasional)</option>
                                <option value="Masuk">Kas Masuk (Sumbangan/Lainnya)</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary">Keterangan Dana</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Beli sapu / Perbaikan wifi" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary">Jumlah (Rp)</label>
                            <input type="number" name="jumlah" class="form-control" placeholder="Angka tanpa titik" required>
                        </div>
                        <button type="submit" name="tambah_kas_manual" class="btn btn-warning w-100 fw-bold">Catat di Kas</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-danger text-white py-3 fw-bold">
                    <i class="fa-solid fa-bullhorn me-2"></i> 3. Siarkan Pengumuman
                </div>
                <div class="card-body p-3">
                    <form method="POST">
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary">Judul Informasi</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Jam Malam Asrama" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-bold text-secondary">Detail Berita</label>
                            <textarea name="isi" class="form-control" rows="2" placeholder="Tulis instruksi di sini..." required></textarea>
                        </div>
                        <button type="submit" name="tambah_pengumuman" class="btn btn-danger w-100">Siarkan Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 fw-bold text-dark d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-receipt text-success me-2"></i> Persetujuan Verifikasi Iuran (<?= $hitung_menunggu ?>)</span>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-secondary small">
                            <tr><th>Nama</th><th>Bulan</th><th>Struk</th><th>Opsi</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $q_verif = mysqli_query($koneksi, "SELECT pembayaran.*, users.nama FROM pembayaran JOIN users ON pembayaran.id_user = users.id_user WHERE pembayaran.status='Menunggu Verifikasi'");
                            if(mysqli_num_rows($q_verif) == 0) { echo "<tr><td colspan='4' class='text-center text-muted py-4 small'>Tidak ada struk baru yang masuk.</td></tr>"; }
                            while($v = mysqli_fetch_assoc($q_verif)) {
                            ?>
                            <tr>
                                <td class="fw-bold"><?= $v['nama'] ?></td>
                                <td><?= $v['periode'] ?></td>
                                <td><a href="uploads/<?= $v['bukti_bayar'] ?>" target="_blank" class="btn btn-sm btn-outline-info py-0">Buka</a></td>
                                <td>
                                    <a href="dashboard_admin.php?verifikasi=<?= $v['id_pembayaran'] ?>&status=Lunas" class="btn btn-sm btn-success py-0 px-2">Terima</a>
                                    <a href="dashboard_admin.php?verifikasi=<?= $v['id_pembayaran'] ?>&status=Ditolak" class="btn btn-sm btn-danger py-0 px-2">Tolak</a>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 fw-bold text-dark d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-broom text-info me-2"></i> Jadwal Piket Kebersihan</span>
                    <button class="btn btn-sm btn-outline-primary py-1" data-bs-toggle="modal" data-bs-target="#piketModal"><i class="fa-solid fa-plus"></i> Atur Piket</button>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-secondary small">
                            <tr><th>Hari</th><th>Petugas</th><th>Area</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php 
                            $q_all_piket = mysqli_query($koneksi, "SELECT jadwal_piket.*, users.nama FROM jadwal_piket LEFT JOIN users ON jadwal_piket.id_user = users.id_user ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')");
                            if(mysqli_num_rows($q_all_piket) == 0) { echo "<tr><td colspan='4' class='text-center text-muted py-4 small'>Jadwal piket masih kosong.</td></tr>"; }
                            while($p = mysqli_fetch_assoc($q_all_piket)) {
                            ?>
                            <tr>
                                <td><strong><?= $p['hari'] ?></strong> <br><small class="text-muted"><?= $p['waktu'] ?></small></td>
                                <td class="small fw-bold"><?= $p['nama'] ? $p['nama'] : 'Belum diatur' ?></td>
                                <td class="small"><?= $p['area_tugas'] ?></td>
                                <td>
                                    <?php if($p['status'] == 'Belum'): ?>
                                        <a href="dashboard_admin.php?piket_selesai=<?= $p['id_jadwal'] ?>" class="btn btn-xs btn-warning py-0 px-1 text-xs" style="font-size: 11px;">Set Selesai</a>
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
    </div>

    <div class="row mb-5">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3 fw-bold">
                    <i class="fa-solid fa-address-book text-info me-2"></i> Master Database Seluruh Penghuni Asrama
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light text-secondary small text-uppercase">
                            <tr>
                                <th class="ps-3">Foto</th><th>Nama Lengkap</th><th>Kamar</th><th>Kampus & Jurusan</th><th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $q_all_mhs = mysqli_query($koneksi, "SELECT * FROM users WHERE role='Penghuni' ORDER BY nama ASC");
                            while($mhs = mysqli_fetch_assoc($q_all_mhs)) {
                                $avatar = ($mhs['foto_profil'] == 'default.png' || empty($mhs['foto_profil'])) ? 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' : 'uploads/' . $mhs['foto_profil'];
                            ?>
                            <tr>
                                <td class="ps-3"><img src="<?= $avatar ?>" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;"></td>
                                <td><span class="fw-bold text-dark d-block"><?= $mhs['nama'] ?></span><small class="text-muted"><?= $mhs['email'] ?></small></td>
                                <td><span class="badge bg-secondary"><?= $mhs['no_kamar'] ? $mhs['no_kamar'] : '-' ?></span></td>
                                <td class="small"><strong><?= $mhs['kampus'] ? $mhs['kampus'] : '-' ?></strong><br><span class="text-muted"><?= $mhs['jurusan'] ? $mhs['jurusan'] . ' (Smstr '.$mhs['semester'].')' : '-' ?></span></td>
                                <td><a href="detail_penghuni.php?id=<?= $mhs['id_user'] ?>" class="btn btn-sm btn-primary py-1"><i class="fa-solid fa-eye"></i> Profil</a></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="piketModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0">
      <form method="POST">
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title fw-bold">Tambah Jadwal Piket</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-3">
            <div class="mb-2"><label class="form-label small fw-bold text-secondary">Hari</label>
                <select name="hari" class="form-select"><option value="Senin">Senin</option><option value="Selasa">Selasa</option><option value="Rabu">Rabu</option><option value="Kamis">Kamis</option><option value="Jumat">Jumat</option><option value="Sabtu">Sabtu</option><option value="Minggu">Minggu</option></select>
            </div>
            <div class="mb-2"><label class="form-label small fw-bold text-secondary">Waktu / Jam</label><input type="text" name="waktu" class="form-control" placeholder="Contoh: 07.30 WIB" required></div>
            <div class="mb-2"><label class="form-label small fw-bold text-secondary">Area Tugas Kebersihan</label><input type="text" name="area_tugas" class="form-control" placeholder="Contoh: Ruang Tamu & Teras" required></div>
            <div class="mb-2"><label class="form-label small fw-bold text-secondary">Pilih Petugas (Mahasiswa)</label>
                <select name="id_user" class="form-select" required><option value="">-- Pilih Mahasiswa --</option>
                    <?php $p_user = mysqli_query($koneksi, "SELECT id_user, nama FROM users WHERE role='Penghuni'"); while($u = mysqli_fetch_assoc($p_user)) { echo "<option value='".$u['id_user']."'>".$u['nama']."</option>"; } ?>
                </select>
            </div>
        </div>
        <div class="modal-footer bg-light"><button type="submit" name="tambah_piket" class="btn btn-primary">Simpan Jadwal</button></div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('keuanganChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Kas Masuk (Gross)', 'Kas Keluar (Beban)', 'Saldo Bersih (Net)'],
            datasets: [{
                label: 'Arus Finansial (Rupiah)',
                data: [<?= $total_masuk ?>, <?= $total_keluar ?>, <?= $saldo_saat_ini ?>],
                backgroundColor: ['rgba(40, 167, 69, 0.8)', 'rgba(220, 53, 69, 0.8)', 'rgba(255, 193, 7, 0.8)'],
                borderColor: ['rgba(40, 167, 69, 1)', 'rgba(220, 53, 69, 1)', 'rgba(255, 193, 7, 1)'],
                borderWidth: 2,
                borderRadius: 5
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
</script>
</body>
</html>