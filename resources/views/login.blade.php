<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Advokat</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body, html {
            height: 100%;
            margin: 0;
        }

        /* 1. Background Gambar Statis & Fixed */
        .bg-fixed-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            /* Ganti URL di bawah dengan path gambar asli Anda */
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                              url('https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=1600');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        /* 2. Kontainer Utama */
        .content-overlay {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* 3. Kartu Login Melayang */
        .login-card {
            background-color: rgba(253, 250, 243, 0.95);
            border-radius: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(8px); /* Efek blur pada background di bawah kartu */
        }

        .branding-text {
            color: white;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.7);
        }

        /* Warna Tombol Custom */
        .btn-login { background-color: #f43f5e; border: none; font-weight: 600; transition: 0.3s; }
        .btn-login:hover { background-color: #e11d48; transform: translateY(-1px); }
        .btn-forgot { background-color: #f97316; border: none; font-weight: 600; transition: 0.3s; }
        .btn-forgot:hover { background-color: #ea580c; transform: translateY(-1px); }
        
        .captcha-box {
            background: #eee url('https://dummyimage.com/400x100/ccc/555.png&text=Wp+HKdZ') center;
            background-size: cover;
            height: 60px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>

    <div class="bg-fixed-wrapper"></div>

    <div class="content-overlay container-fluid">
        <div class="row w-100 align-items-center justify-content-center">
            
            <div class="col-lg-5 d-none d-lg-block branding-text pe-5">
                <h1 class="display-3 fw-bold mb-0">E-Advokat</h1>
                <p class="h3 fw-light mb-3">PENGADILAN TINGGI<br>PALEMBANG</p>
                <div style="width: 60px; height: 4px; background: white; margin-bottom: 20px;"></div>
                <p class="mb-1">Jl. Jendral Sudirman KM. 3,5. Kota Palembang</p>
                <p class="opacity-75">Sumatera Selatan, Indonesia</p>
            </div>

            <div class="col-lg-4 col-md-8 col-12 d-flex justify-content-center">
                <div class="login-card">
                    <div class="text-center mb-4">
                        <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                            <span class="text-dark h3 fw-bold mb-0">E</span>
                            <span class="h3 fw-bold mb-0 text-dark">- Advokat</span>
                        </div>
                        <p class="text-muted small mb-0">Elektronik <span class="text-danger fw-bold">Berkas</span> Penyumpahan <span class="text-danger fw-bold">Advokat</span></p>
                        <h4 class="fw-bold mt-4">LOGIN</h4>
                    </div>

                    <form action="login" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-secondary">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-login text-white py-2 shadow-sm">
                                <i class="bi bi-person-fill me-2"></i> Login
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">Belum punya akun silahkan menghubungi admin Pengadilan Tinggi Palembang</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>