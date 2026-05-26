<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>E-Advokat | Admin Dashboard</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">

    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    
    <style>
        /* Container Slideshow */
        .carousel-container {
            width: 100%;
            max-width: 100%;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .carousel-item {
            height: 650px; 
            background-color: #f8f9fa;
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover; 
            object-position: center;
        }

        /* Responsif untuk layar HP */
        @media (max-width: 768px) {
            .carousel-item {
                height: 250px;
            }
        }
        
        .breadcrumb { margin-bottom: 0; }
    </style>
</head>
    
<body class="sb-nav-fixed">

    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="dashboard">E-Advokat</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        
        <ul class="navbar-nav ms-auto me-3 me-lg-4">
            <li class="nav-item d-none d-lg-block me-3">
                <span class="navbar-text text-white small">
                    Selamat Datang, <span class="text-warning fw-bold">{{ Auth::user()->username }}</span> di Aplikasi E-Advokat PT Palembang, 
                    Satker / Organisasi : <span class="text-warning fw-bold">{{ Auth::user()->name ?? 'PT Palembang' }}</span>
                </span>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center p-0" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="position-relative">
                        <i class="fa-regular fa-bell" style="font-size: 1.1rem;"></i>
                        @if(Auth::user()->notifications()->where('is_read', false)->count() > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.5rem;">
                                {{ Auth::user()->notifications()->where('is_read', false)->count() }}
                            </span>
                        @endif
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown" style="width: 300px; max-height: 400px; overflow-y: auto;">
                    <li class="dropdown-header border-bottom">Notifikasi</li>
                    
                    @forelse(Auth::user()->notifications as $notif)
                        <li>
                            <a href="{{ route('notifications.markAsRead', $notif->id) }}" 
                            class="dropdown-item py-2 {{ $notif->is_read ? 'text-muted' : 'bg-light fw-bold border-start border-primary border-4' }}" 
                            style="white-space: normal;">
                                
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-primary">{{ $notif->title }}</span>
                                    @if(!$notif->is_read)
                                        <span class="badge bg-primary" style="font-size: 0.4rem;"><i class="fa-solid fa-circle"></i></span>
                                    @endif
                                </div>
                                
                                <div class="small text-dark">{{ $notif->message }}</div>
                                
                                <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                    <i class="fa-regular fa-clock me-1"></i> {{ $notif->created_at->format('d/m/Y H:i') }}
                                </div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider m-0"></li>
                    @empty
                        <li><a class="dropdown-item text-center small text-muted" href="#">Tidak ada notifikasi</a></li>
                    @endforelse

                    @if(Auth::user()->notifications->count() > 0)
                        <li>
                            <a class="dropdown-item text-center small text-primary" href="#">Tandai Semua Sudah Dibaca</a>
                        </li>
                    @endif
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link active" href="dashboard">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-house-chimney"></i></div>
                            Home
                        </a>
                        <a class="nav-link" href="penyumpahan">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-copy"></i></div>
                            Permohonan
                        </a>
                        <a class="nav-link" href="user">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-group"></i></div>
                            Master Pengguna
                        </a>
                        <a class="nav-link" href="javascript:void(0)" onclick="confirmLogout()">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-from-bracket"></i></div>
                            Logout
                        </a>
                        <form id="logout-form" action="/logout" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                        <div>
                            <h3 class="fw-bold text-dark mb-0">DASHBOARD E-ADVOKAT PENGADILAN TINGGI PALEMBANG</h3><br>
                        </div>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard" class="text-decoration-none">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-stat border-0 shadow-sm text-white" style="background-color: #0d6efd;">
                                <div class="card-body d-flex justify-content-between align-items-center py-4">
                                    <div>
                                        <div class="text-white-50 small fw-bold text-uppercase">Total Permohonan</div>
                                        <div class="display-6 fw-bold mt-1">{{ $totalPermohonan }}</div>
                                    </div>
                                    <i class="fa-solid fa-folder-open fa-3x text-white-50"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card card-stat border-0 shadow-sm text-white" style="background-color: #ffc107;">
                                <div class="card-body d-flex justify-content-between align-items-center py-4">
                                    <div>
                                        <div class="text-dark-50 small fw-bold text-uppercase text-dark">Menunggu Verifikasi</div>
                                        <div class="display-6 fw-bold mt-1 text-dark">{{ $menungguVerifikasi }}</div>
                                    </div>
                                    <i class="fa-solid fa-clock-rotate-left fa-3x text-dark-50 text-dark" style="opacity: 0.5;"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card card-stat border-0 shadow-sm text-white" style="background-color: #dc3545;">
                                <div class="card-body d-flex justify-content-between align-items-center py-4">
                                    <div>
                                        <div class="text-white-50 small fw-bold text-uppercase">Perlu Revisi</div>
                                        <div class="display-6 fw-bold mt-1">{{ $perluRevisi }}</div>
                                    </div>
                                    <i class="fa-solid fa-triangle-exclamation fa-3x text-white-50"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card card-stat border-0 shadow-sm text-white" style="background-color: #198754;">
                                <div class="card-body d-flex justify-content-between align-items-center py-4">
                                    <div>
                                        <div class="text-white-50 small fw-bold text-uppercase">Terselesaikan</div>
                                        <div class="display-6 fw-bold mt-1">{{ $terselesaikan }}</div>
                                    </div>
                                    <i class="fa-solid fa-circle-check fa-3x text-white-50"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white py-3 border-bottom">
                                    <h6 class="m-0 font-weight-bold text-primary fw-bold">
                                        <i class="fas fa-chart-bar me-1"></i> Fluktuasi Jumlah Permohonan Per Bulan
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div style="position: relative; height:320px;">
                                        <canvas id="fluktuasiChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 mb-5">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h6 class="m-0 font-weight-bold text-primary fw-bold">
                                <i class="fas fa-history me-1"></i>Daftar Permohonan Terbaru
                            </h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="penyumpahanTable" class="table table-bordered table-hover align-middle">
                                    <thead class="table-info text-center align-middle small text-uppercase fw-bold">
                                        <tr>
                                            <th style="width: 5%">No</th>
                                            <th style="width: 15%">No. Permohonan</th>
                                            <th style="width: 15%">Tgl Permohonan</th>
                                            <th style="width: 15%">Tgl Penyumpahan</th>
                                            <th style="width: 15%">Lama Proses</th>
                                            <th style="width: 15%">Status Permohonan</th>
                                            <th style="width: 20%">Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody style="vertical-align: top;" class="small">
                                        @forelse($recentPermohonan as $index => $d)
                                        <tr>
                                            <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>

                                            <td>
                                                <span class="fw-bold text-dark d-block mb-1">{{ preg_replace('/\s\d{10}$/', '', $d->no_surat) }}</span>
                                            </td>

                                            <td class="text-center">
                                                <span class="fw-bold">{{ $d->created_at->format('d/m/Y') }}</span>
                                            </td>

                                            <td class="text-center">
                                                @if($d->tgl_penyumpahan)
                                                    <span class="fw-bold text-success">{{ \Carbon\Carbon::parse($d->tgl_penyumpahan)->format('d/m/Y') }}</span>
                                                @else
                                                    <span class="text-muted italic small">Belum Dijadwalkan</span>
                                                @endif
                                            </td>

                                            <td class="text-center fw-bold text-dark">
                                                @php
                                                    $tglAwal = \Carbon\Carbon::parse($d->created_at);
                                                    $tglAkhir = $d->tgl_penyumpahan ? \Carbon\Carbon::parse($d->tgl_penyumpahan) : \Carbon\Carbon::now();
                                                    
                                                    // Memaksa hasil selisih hari menjadi tipe data Integer (Angka Bulat)
                                                    $selisihHari = (int) $tglAwal->diffInDays($tglAkhir);
                                                @endphp
                                                
                                                {{ $selisihHari }} Hari
                                            </td>

                                            <td class="text-center">
                                                @if($d->status_verifikasi == 1)
                                                    <span class="badge bg-danger px-2 py-2 w-100">REVISI</span>
                                                @elseif($d->status_verifikasi == 2)
                                                    <span class="badge bg-success px-2 py-2 w-100">VALID</span>
                                                @elseif($d->status_verifikasi == 3)
                                                    <span class="badge bg-primary px-2 py-2 w-100">SELESAI</span>
                                                @else
                                                    <span class="badge bg-warning text-dark px-2 py-2 w-100">DIPROSES</span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                @if($d->status_verifikasi == 3)
                                                    <span class="badge bg-light text-success border border-success px-2 py-1fw-bold">
                                                        <i class="fa-solid fa-circle-check me-1"></i> Permohonan Selesai
                                                    </span>
                                                @elseif($d->catatan_admin)
                                                    <div class="text" style="white-space: pre-wrap; line-height: 1.3;">
                                                        {{ $d->catatan_admin }}
                                                    </div>
                                                @else
                                                    <span class="text-muted small">Tidak ada catatan admin.</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data permohonan.</td> 
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="py-4 bg-light mt-auto border-top">
                <div class="container-fluid px-4">
                    <div class="text-end small text-muted">
                        Copyright &copy; <b><a href="index" class="text-decoration-none">E-Advokat</a></b>
                        &bull; Pengadilan Tinggi Palembang
                    </div>
                </div>
            </footer>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('fluktuasiChart');
            
            // Validasi pencegahan error jika element tidak ditemukan
            if (!ctx) return;

            // Ambil data yang dikirim dari controller
            const labels = {!! json_encode($chartLabels) !!};
            const values = {!! json_encode($chartValues) !!};

            // Jika data kosong, tampilkan info log di console untuk mempermudah debugging
            if (labels.length === 0) {
                console.warn('Data Chart kosong. Periksa apakah tabel permohonan sudah terisi.');
            }

            new Chart(ctx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels, 
                    datasets: [{
                        label: 'Jumlah Permohonan Berkas',
                        data: values, 
                        backgroundColor: '#0d6efd',
                        borderColor: '#0b5ed7',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { 
                                precision: 0 
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        });

        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin mengakhiri sesi ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Sedang Keluar...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    document.getElementById('logout-form').submit();
                }
            })
        }
    </script>
</body>
</html>