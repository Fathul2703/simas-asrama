<?php
include 'koneksi.php';

// Menghapus data admin lama jika ada agar tidak duplikat/bentrok
mysqli_query($koneksi, "DELETE FROM users WHERE email='admin@simas.com'");

// Membuat password "123456" yang di-hash murni oleh versi PHP di komputer Anda
$password_asli = "123456";
$password_hashed = password_hash($password_asli, PASSWORD_BCRYPT);

$nama = "Ahmad Admin";
$email = "admin@simas.com";
$role = "Admin";

// Memasukkan data ke database
$query = "INSERT INTO users (nama, email, password, role, no_kamar) VALUES ('$nama', '$email', '$password_hashed', '$role', NULL)";

if (mysqli_query($koneksi, $query)) {
    echo "<div style='padding: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; font-family: sans-serif; border-radius: 5px; max-width: 600px; margin: 50px auto;'>";
    echo "<h3>✓ Akun Admin Berhasil Dibuat Secara Akurat!</h3>";
    echo "<p>Sistem PHP Anda sukses mendaftarkan akun dengan data berikut:</p>";
    echo "<ul>";
    echo "<li><strong>Email:</strong> admin@simas.com</li>";
    echo "<li><strong>Password:</strong> 123456</li>";
    echo "</ul>";
    echo "<p><a href='index.php' style='background: #28a745; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-top: 10px;'>Buka Halaman Login</a></p>";
    echo "</div>";
} else {
    echo "Gagal membuat akun admin: " . mysqli_error($koneksi);
}
?>