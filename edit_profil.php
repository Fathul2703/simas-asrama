<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$role_user = isset($_SESSION['role']) ? $_SESSION['role'] : 'Penghuni'; 

// 1. Ambil data profil user saat ini
$query = mysqli_query($koneksi, "SELECT * FROM users WHERE id_user = '$id_user'");
$user = mysqli_fetch_assoc($query);

// 2. Proses saat tombol "Simpan Perubahan" diklik
if (isset($_POST['update_profil'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    
    // SOLUSI STRICT MODE: Jika tanggal lahir kosong, berikan nilai NULL untuk query SQL
    $tanggal_lahir_input = $_POST['tanggal_lahir'];
    if (empty($tanggal_lahir_input)) {
        $tanggal_lahir = "NULL";
    } else {
        $tanggal_lahir = "'" . mysqli_real_escape_string($koneksi, $tanggal_lahir_input) . "'";
    }
    
    // Logika Fleksibel untuk data akademik
    $kampus = ($role_user == 'Penghuni') ? mysqli_real_escape_string($koneksi, $_POST['kampus']) : (isset($user['kampus']) ? $user['kampus'] : '');
    $jurusan = ($role_user == 'Penghuni') ? mysqli_real_escape_string($koneksi, $_POST['jurusan']) : (isset($user['jurusan']) ? $user['jurusan'] : '');
    $semester = ($role_user == 'Penghuni') ? intval($_POST['semester']) : (isset($user['semester']) ? intval($user['semester']) : 0);
    
    // Default foto lama
    $nama_foto_baru = $user['foto_profil'];

    // Cek apakah ada file foto yang diupload
    if (isset($_FILES['foto']['name']) && $_FILES['foto']['name'] != '') {
        $foto_nama = $_FILES['foto']['name'];
        $foto_tmp = $_FILES['foto']['tmp_name'];
        $ekstensi = strtolower(pathinfo($foto_nama, PATHINFO_EXTENSION));
        
        $nama_foto_baru = "foto_" . $id_user . "_" . time() . "." . $ekstensi;
        $target_folder = __DIR__ . "/uploads/" . $nama_foto_baru;

        if (!is_dir(__DIR__ . '/uploads')) {
            mkdir(__DIR__ . '/uploads', 0777, true);
        }

        if (!move_uploaded_file($foto_tmp, $target_folder)) {
            $nama_foto_baru = $user['foto_profil']; 
        }
    }

    // UPDATE DATA UTAMA (Perhatikan variabel $tanggal_lahir tidak memakai tanda petik lagi di query karena sudah dikondisikan di atas)
    $query_update = "UPDATE users SET 
                        nama = '$nama', 
                        tanggal_lahir = $tanggal_lahir, 
                        no_hp = '$no_hp', 
                        kampus = '$kampus', 
                        jurusan = '$jurusan', 
                        semester = '$semester', 
                        foto_profil = '$nama_foto_baru' 
                     WHERE id_user = '$id_user'";
    
    $eksekusi_utama = mysqli_query($koneksi, $query_update);

    // UPDATE PASSWORD (Sesuai dengan BCRYPT di proses_auth.php)
    if (isset($_POST['password_baru']) && !empty($_POST['password_baru'])) {
        $password_baru = $_POST['password_baru'];
        $password_hashed = password_hash($password_baru, PASSWORD_BCRYPT); 
        mysqli_query($koneksi, "UPDATE users SET password = '$password_hashed' WHERE id_user = '$id_user'");
    }

    if ($eksekusi_utama) {
        $_SESSION['nama'] = $nama; 
        
        if ($role_user == 'Admin' || $role_user == 'Bendahara') {
            echo "<script>alert('Profil Berhasil Diperbarui!'); window.location='dashboard_admin.php';</script>";
        } else {
            echo "<script>alert('Profil Berhasil Diperbarui!'); window.location='dashboard_penghuni.php';</script>";
        }
        exit();
    } else {
        echo "<script>alert('Gagal memperbarui database: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAS - Edit Profil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="fa-solid fa-user-gear me-2"></i> Pengaturan Profil (<?= $role_user ?>)</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" enctype="multipart/form-data">
                        
                        <div class="text-center mb-4">
                            <?php 
                            $foto_display = ($user['foto_profil'] == 'default.png' || empty($user['foto_profil'])) ? 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png' : 'uploads/' . $user['foto_profil'];
                            ?>
                            <img src="<?= $foto_display ?>" class="rounded-circle img-thumbnail shadow-sm mb-3" style="width: 140px; height: 140px; object-fit: cover;">
                            <div class="mx-auto" style="max-width: 300px;">
                                <label class="form-label small text-secondary fw-bold">Ganti Foto Profil</label>
                                <input type="file" name="foto" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>

                        <hr class="text-muted mb-4">

                        <h6 class="text-primary fw-bold mb-3"><i class="fa-solid fa-id-card me-2"></i> Data Pribadi</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?= isset($user['nama']) ? $user['nama'] : '' ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Email (Akses)</label>
                                <input type="email" class="form-control bg-light" value="<?= isset($user['email']) ? $user['email'] : '' ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="<?= isset($user['tanggal_lahir']) ? $user['tanggal_lahir'] : '' ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Nomor WhatsApp / HP</label>
                                <input type="text" name="no_hp" class="form-control" value="<?= isset($user['no_hp']) ? $user['no_hp'] : '' ?>">
                            </div>
                            <?php if($role_user == 'Penghuni'): ?>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Nomor Kamar</label>
                                <input type="text" class="form-control bg-light" value="<?= !empty($user['no_kamar']) ? $user['no_kamar'] : 'Belum diatur' ?>" readonly>
                            </div>
                            <?php endif; ?>
                        </div>

                        <?php if($role_user == 'Penghuni'): ?>
                        <h6 class="text-info fw-bold mb-3"><i class="fa-solid fa-graduation-cap me-2"></i> Informasi Akademik Mahasiswa</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-secondary">Nama Kampus / Universitas</label>
                                <input type="text" name="kampus" class="form-control" value="<?= isset($user['kampus']) ? $user['kampus'] : '' ?>">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label small fw-bold text-secondary">Program Studi / Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" value="<?= isset($user['jurusan']) ? $user['jurusan'] : '' ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-secondary">Semester</label>
                                <select name="semester" class="form-select">
                                    <option value="0">-- Pilih --</option>
                                    <?php for($i=1; $i<=14; $i++): ?>
                                        <option value="<?= $i ?>" <?= (isset($user['semester']) && $user['semester'] == $i) ? 'selected' : '' ?>>Semester <?= $i ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <?php endif; ?>

                        <h6 class="text-danger fw-bold mb-3"><i class="fa-solid fa-key me-2"></i> Keamanan Akun (Kosongkan jika tidak diganti)</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-secondary">Password Baru</label>
                                <input type="password" name="password_baru" class="form-control" placeholder="Masukkan password baru jika ingin diganti">
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2 justify-content-end pt-2">
                            <a href="<?= ($role_user == 'Penghuni') ? 'dashboard_penghuni.php' : 'dashboard_admin.php' ?>" class="btn btn-outline-secondary px-4">Kembali</a>
                            <button type="submit" name="update_profil" class="btn btn-primary px-4 shadow-sm"><i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>