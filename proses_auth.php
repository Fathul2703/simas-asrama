<?php
session_start();
include 'koneksi.php';

// Pastikan parameter aksi ada
if (!isset($_GET['aksi'])) {
    header("Location: index.php");
    exit();
}

$aksi = $_GET['aksi'];

// PROSES REGISTRASI
if ($aksi == 'register') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $no_kamar = mysqli_real_escape_string($koneksi, $_POST['no_kamar']);
    $password_raw = $_POST['password'];
    
    // Menggunakan BCRYPT standar PHP
    $password_hashed = password_hash($password_raw, PASSWORD_BCRYPT); 
    $role = 'Penghuni'; 

    // Cek apakah email sudah terdaftar sebelumnya
    $cek_email = mysqli_query($koneksi, "SELECT email FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah terdaftar! Gunakan email lain.'); window.location='index.php';</script>";
        exit();
    }

    $query = "INSERT INTO users (nama, email, password, role, no_kamar) VALUES ('$nama', '$email', '$password_hashed', '$role', '$no_kamar')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Registrasi Berhasil! Silakan masuk dengan akun Anda.'); window.location='index.php';</script>";
    } else {
        echo "Gagal mendaftar: " . mysqli_error($koneksi);
    }
} 

// PROSES LOGIN
elseif ($aksi == 'login') {
    $email = trim(mysqli_real_escape_string($koneksi, $_POST['email']));
    $password_raw = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($koneksi, $query);
    
    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Fungsi utama mencocokkan password asli dengan hash di database
        if (password_verify($password_raw, $user['password'])) {
            
            // Simpan informasi ke Session browser
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nama']    = $user['nama'];
            $_SESSION['role']    = $user['role'];
            
            // Pengalihan otomatis berdasarkan Role Hak Akses
            if ($user['role'] == 'Admin') {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_penghuni.php");
            }
            exit();
        }
    }
    
    // Jika gagal, tampilkan pesan peringatan
    echo "<script>alert('Email atau Password salah! Periksa kembali.'); window.location='index.php';</script>";
}
?>