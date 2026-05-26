<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMAS - Masuk Sistem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Mengatur halaman agar berada di tengah-tengah secara vertikal & horizontal */
        body, html {
            height: 100%;
        }
        body {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
            background: #ffffff;
            overflow: hidden;
        }
        .login-header {
            background: #1e3c72;
            color: #ffffff;
            padding: 2.5rem 2rem 1.5rem 2rem;
            text-align: center;
        }
        .login-header i {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #1e3c72;
        }
        .input-group-text {
            background-color: #f8f9fa;
            color: #6c757d;
        }
        .btn-login {
            background: #1e3c72;
            border: none;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: #152b52;
            color: white;
            transform: translateY(-2px);
        }
        /* Style khusus tombol mata biar menyatu */
        #togglePassword {
            cursor: pointer;
            border-left: none;
            background-color: #fff;
        }
        #passwordInput {
            border-right: none;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-10 col-md-7 col-lg-5 col-xl-4">
            
            <div class="card login-card animate__animated animate__fadeIn">
                <div class="login-header">
                    <i class="fa-solid fa-hotel fa-2x"></i>
                    <h3 class="fw-bold mb-1">SIMAS</h3>
                    <p class="small mb-0" style="opacity: 0.8;">Sistem Informasi Manajemen Asrama</p>
                </div>
                
                <div class="card-body p-4">
                    <form action="proses_auth.php?aksi=login" method="POST">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                <input type="email" name="email" class="form-control form-control-lg fs-6" placeholder="Masukkan email anda" required>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-secondary">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                <input type="password" name="password" id="passwordInput" class="form-control form-control-lg fs-6" placeholder="Masukkan password" required>
                                <span class="input-group-text" id="togglePassword">
                                    <i class="fa-solid fa-eye" id="eyeIcon"></i>
                                </span>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-login btn-lg w-100 py-2.5 shadow-sm mb-3">
                            Masuk Ke Sistem <i class="fa-solid fa-right-to-bracket ms-2"></i>
                        </button>

                        <div class="text-center">
                            <span class="small text-muted">Belum punya akun?</span> 
                            <a href="#" class="small text-decoration-none fw-bold" style="color: #1e3c72;" data-bs-toggle="modal" data-bs-target="#registerModal">Daftar Sekarang</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content style border-0" style="border-radius: 12px;">
      <form action="proses_auth.php?aksi=register" method="POST">
        <div class="modal-header text-white" style="background: #1e3c72; border-top-left-radius: 12px; border-top-right-radius: 12px;">
          <h5 class="modal-title fw-bold"><i class="fa-solid fa-user-plus me-2"></i>Registrasi Penghuni Baru</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-shadow="none"></button>
        </div>
        <div class="modal-body p-4">
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama sesuai KTM" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                <input type="email" name="email" class="form-control" placeholder="contoh@student.com" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Nomor Kamar</label>
                <input type="text" name="no_kamar" class="form-control" placeholder="Contoh: Kamar 204" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-secondary">Kata Sandi Akun</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required>
            </div>
        </div>
        <div class="modal-footer bg-light" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm text-white px-4" style="background: #1e3c72;">Daftar Akun</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const passwordInput = document.getElementById('passwordInput');
    const togglePassword = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
        // Cek tipe input saat ini
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // Mengubah gambar icon mata (buka / coret)
        if (type === 'text') {
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    });
</script>
</body>
</html>