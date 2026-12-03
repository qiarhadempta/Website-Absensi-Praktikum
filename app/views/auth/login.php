<?php
// Halaman Login Split-Screen (Foto Gedung Prodi + Form Autentikasi)
// URL: GET /login, kirim ke POST /login (AuthController@login)
$pageTitle = 'Masuk - Sistem Presensi & Penilaian Praktikum Jarkom';
$error     = $error ?? null;
$oldUser   = $oldUser ?? '';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background-color: #0F172A;
            color: #F8FAFC;
        }
        .login-wrapper {
            min-height: 100vh;
        }
        .hero-panel {
            position: relative;
            background: url('/assets/infor.png') center center / cover no-repeat;
            min-height: 100vh;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                to top,
                rgba(15, 23, 42, 0.94) 0%,
                rgba(15, 23, 42, 0.45) 45%,
                rgba(15, 23, 42, 0.2) 100%
            );
        }
        .hero-caption {
            position: relative;
            z-index: 2;
        }
        .accent-line {
            width: 140px;
            height: 3px;
            background-color: #38BDF8;
        }
        .form-panel {
            background-color: #0F172A;
            min-height: 100vh;
        }
        .form-box {
            width: 100%;
            max-width: 400px;
        }
        .form-control-clean {
            background-color: #1E293B;
            border: 1px solid #334155;
            color: #F8FAFC;
            padding: 0.7rem 0.9rem;
        }
        .form-control-clean:focus {
            background-color: #1E293B;
            border-color: #38BDF8;
            color: #F8FAFC;
            box-shadow: 0 0 0 0.2rem rgba(56, 189, 248, 0.2);
        }
    </style>
</head>
<body>

<div class="container-fluid p-0 login-wrapper">
    <div class="row g-0 min-vh-100">

        <!-- Kolom Kiri: Foto Gedung Prodi & Sambutan -->
        <div class="col-lg-7 d-none d-lg-flex flex-column justify-content-end p-5 hero-panel">
            <div class="hero-overlay"></div>
            <div class="hero-caption pb-3">
                <h1 class="fw-bold text-white mb-2" style="font-size: 2.1rem; line-height: 1.25;">
                    Sistem Presensi &amp; Penilaian<br>Praktikum Jaringan Komputer
                </h1>
                <p class="text-white-50 mb-0">
                    Program Studi Teknik Informatika &mdash; Universitas Tanjungpura
                </p>
            </div>
        </div>

        <!-- Kolom Kanan: Form Login -->
        <div class="col-lg-5 d-flex flex-column justify-content-center align-items-center p-4 p-md-5 form-panel">
            <div class="form-box">
                <div class="mb-4">
                    <h2 class="fw-bold text-white mb-1">Masuk ke Sistem</h2>
                    <p class="text-white-50 small mb-0">
                        Gunakan NIM atau username akun praktikum yang telah terdaftar.
                    </p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger small py-2 mb-3"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" action="/login">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                    <div class="mb-3">
                        <label for="username" class="form-label small fw-semibold text-white">
                            NIM / Username <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="username" name="username"
                               class="form-control form-control-clean"
                               placeholder="Masukkan NIM atau username"
                               value="<?= e($oldUser) ?>" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold text-white">
                            Kata Sandi <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password" id="password" name="password"
                                   class="form-control form-control-clean"
                                   placeholder="Masukkan kata sandi" required>
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword"
                                    title="Tampilkan / Sembunyikan Sandi">
                                Lihat
                            </button>
                        </div>
                        <div class="form-text text-white-50 small mt-2">
                            Lupa kata sandi? Hubungi Dosen Pengampu atau Asisten Laboratorium untuk reset.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        Masuk
                    </button>
                </form>

                <div class="text-center text-white-50 small mt-5 pt-3 border-top border-secondary">
                    Chantiqia Rhadempta Ayu Parasasti &bull; D1041241067
                </div>
            </div>
        </div>

    </div>
</div>

<script>
document.getElementById('togglePassword')?.addEventListener('click', function () {
    const pwd = document.getElementById('password');
    if (!pwd) return;
    const isHidden = pwd.type === 'password';
    pwd.type = isHidden ? 'text' : 'password';
    this.textContent = isHidden ? 'Tutup' : 'Lihat';
});
</script>
</body>
</html>