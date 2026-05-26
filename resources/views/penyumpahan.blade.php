<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>E-Advokat | Verifikasi Permohonan</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">

    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <style>
        .breadcrumb { margin-bottom: 0; }
        .invalid-feedback-custom {
            font-size: 0.75rem;
            color: #dc3545;
            display: none; 
            margin-top: 0.25rem;
        }
    </style>
</head>

    <body class="sb-nav-fixed">

    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index.html">E-Advokat</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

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
                        <a class="nav-link" href="dashboard">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-house-chimney"></i></div>
                            Home
                        </a>
                        <a class="nav-link active" href="penyumpahan">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-copy"></i></div>
                            Permohonan
                        </a>
                        <a class="nav-link" href="user">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-user-group"></i></div>
                            Master Pengguna
                        </a>
                        <a class="nav-link" href="#" onclick="confirmLogout()">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-arrow-right-from-bracket"></i></div>
                            Logout
                        </a>
                        <form id="logout-form" action="logout" method="POST" style="display: none;"></form>
                    </div>
                </div>
            </nav>
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">

                    <div class="d-flex flex-column align-items-end mt-4 mb-4">
                        <h1 class="h3"></h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb small">
                                <li class="breadcrumb-item"><a href="dashboard" class="text-decoration-none">Home</a></li>
                                <li class="breadcrumb-item"><a href="penyumpahan" class="text-decoration-none">Permohonan</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Permohonan Penyumpahan Advokat</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="card shadow-sm mb-5">
                        <div class="card-header bg-white py-3">
                            <div class="d-flex align-items-center">
                                <img src="assets/img/logo.png" alt="Logo" style="width: 40px;" class="me-3">
                                <div>
                                    <h6 class="mb-0 text-primary fw-bold">Permohonan Penyumpahan Advokat</h6>
                                    <small class="text-muted">Pengadilan Tinggi Palembang</small>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between align-items-center mb-3 small">
                                <div>
                                    Search: <input type="text" id="searchInput" class="form-control form-control-sm d-inline-block w-auto" placeholder="Cari data...">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="penyumpahanTable" class="table table-bordered table-hover align-top">
                                    <thead class="table-info text-center">
                                        <tr>
                                            <th>No</th>
                                            <th>Tgl Permohonan</th>
                                            <th>Nomor Surat</th>
                                            <th>Nama</th>
                                            <th>Tahapan</th>
                                            <th>Detail</th>
                                        </tr>
                                    </thead>
                                    <tbody style="vertical-align: top;">
                                        @forelse ($datas->take(10) as $index => $d)
                                            <tr>
                                                <td class="text-center align-middle">{{ $index + 1 }}</td>
                                                <td class="text-center align-middle">
                                                    {{ $d->created_at->format('d-m-Y') }}
                                                </td>
                                                <td class="align-middle">
                                                    {{ preg_replace('/\s\d{10}$/', '', $d->no_surat) }}
                                                </td>
                                                <td class="align-middle">{{ $d->nama_lengkap }}</td>
                                                <td class="text-center">
                                                    @php 
                                                        $statusVal = intval($d->status_verifikasi); 
                                                    @endphp

                                                    <div class="d-flex flex-column align-items-center justify-content-center gap-1">
                                                        @if($statusVal === 0)
                                                            <span class="badge bg-warning text-dark">Diproses</span>
                                                        @elseif($statusVal === 1)
                                                            <span class="badge bg-danger">Revisi</span>
                                                        @elseif($statusVal === 2)
                                                            <span class="badge bg-success">Valid</span>
                                                        @elseif($statusVal === 3)
                                                            <span class="badge bg-primary">Selesai</span>
                                                        @else
                                                            <span class="badge bg-secondary">Unknown ({{ $d->status_verifikasi }})</span>
                                                        @endif

                                                        {{-- Menampilkan username verifikator jika ada --}}
                                                        @if($statusVal !== 0 && !empty($d->username))
                                                            <small class="text-muted" style="font-size: 11px;">
                                                                {{ $d->username }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <button type="button" class="btn btn-sm btn-info text-white fw-bold px-3" 
                                                            data-bs-toggle="collapse" 
                                                            data-bs-target="#collapseDetail{{ $d->id }}" 
                                                            aria-expanded="false" 
                                                            aria-controls="collapseDetail{{ $d->id }}">
                                                        <i class="fa-solid fa-eye me-1"></i> Detail
                                                    </button>
                                                </td>
                                            </tr>

                                            <tr class="collapse" id="collapseDetail{{ $d->id }}">
                                                <td colspan="6" class="bg-light p-0">
                                                    <div class="table-responsive p-3 bg-white">
                                                        <table class="table table-bordered mb-0" style="table-layout: fixed; width: 100%;">
                                                            <thead>
                                                                <tr class="text-center" style="background-color: #d1f2f9; color: #000; font-weight: bold; font-size: 14px;">
                                                                    <th style="width: 15%;">Tgl Permohonan</th>
                                                                    <th style="width: 20%;">Organisasi Advokat</th>
                                                                    <th style="width: 25%;">Identitas Calon Advokat</th>
                                                                    <th style="width: 20%;">Dokumen Kelengkapan</th>
                                                                    <th style="width: 10%;">Tahapan</th>
                                                                    <th style="width: 10%;">Keterangan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody style="vertical-align: top; font-size: 13px;">
                                                                <tr>
                                                                    <td class="text-center">
                                                                        <div class="mb-2">{{ $d->created_at->format('d-m-Y') }}</div>
                                                                        <div class="barcode-container text-center">
                                                                            @php
                                                                                $barcodeData = $d->created_at->format('dmY');
                                                                            @endphp
                                                                            <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text={{ $barcodeData }}&scale=2&height=10&includetext" alt="Barcode" style="max-width: 150px;">
                                                                        </div>
                                                                    </td>

                                                                    <td>
                                                                        <strong>Organisasi Advokat</strong>: <br>
                                                                        <span class="text-muted">{{ $d->organisasi_advokat ?? 'Himpunan Advokat / Pengacara Indonesia (HAPI)' }}</span>
                                                                        <br><br>
                                                                        <strong>Nomor Surat</strong>: <br>
                                                                        <span class="text-muted text-break">{{ preg_replace('/\s\d{10}$/', '', $d->no_surat) }}</span>
                                                                    </td>

                                                                    <td>
                                                                        <strong>Nama Calon Advokat</strong>:<br>
                                                                        <span class="text-muted">{{ $d->nama_lengkap }}</span>
                                                                        <br><br>
                                                                        <strong>Nomor KTP</strong>:<br>
                                                                        <span class="text-muted">{{ $d->no_ktp ?? '1671167116711671' }}</span>
                                                                        <br><br>
                                                                        <strong>Alamat Domisili</strong>:<br>
                                                                        <span class="text-muted text-lowercase">{{ $d->alamat ?? 'palembang' }}</span>
                                                                        <br><br>
                                                                        <strong>Jenis Kelamin</strong>:<br>
                                                                        <span class="text-muted">{{ $d->jenis_kelamin ?? 'Laki-laki' }}</span>
                                                                        <br><br>
                                                                        <strong>Agama</strong>:<br>
                                                                        <span class="text-muted">{{ $d->agama ?? 'Islam' }}</span>
                                                                        <br><br>
                                                                        <strong>No Telepon</strong>:<br>
                                                                        <span class="text-muted">{{ $d->no_telepon ?? '081994889229' }}</span>
                                                                    </td>

                                                                    <td class="text-center">
                                                                        <div class="d-flex flex-column gap-2 mx-auto">
                                                                            @php
                                                                                $files = [
                                                                                    'file_permohonan' => ['Surat Permohonan', 'fa-file'],
                                                                                    'file_ktp'        => ['KTP', 'fa-address-card'],
                                                                                    'file_ijazah'     => ['Ijazah SH', 'fa-file'],
                                                                                    'file_magang'     => ['Ket. Magang', 'fa-file'],
                                                                                    'file_pkpa'       => ['Ket. PKPA', 'fa-file'],
                                                                                    'file_kelulusan'  => ['Lulus Ujian Advokat', 'fa-file'],
                                                                                    'file_skck'       => ['Ket. Tidak Pidana', 'fa-file'],
                                                                                    'file_pernyataan' => ['Pernyataan Non PNS', 'fa-file'],
                                                                                    'file_foto'       => ['Pas Foto Terbaru', 'fa-image']
                                                                                ];
                                                                            @endphp

                                                                            @foreach($files as $key => $val)
                                                                                @if($d->$key)
                                                                                    @php
                                                                                        // Ambil properti status berkas, contoh: $d->status_file_permohonan
                                                                                        $statusFileKey = 'status_' . $key;
                                                                                        $statusFileVal = isset($d->$statusFileKey) ? intval($d->$statusFileKey) : 0;

                                                                                        $fileOutlineClass = 'btn-outline-info'; // 0: Diproses
                                                                                        if($d->status_verifikasi == 1) {
                                                                                            $fileOutlineClass = 'btn-outline-danger'; // 1: Valid
                                                                                        } elseif($d->status_verifikasi == 2) {
                                                                                            $fileOutlineClass = 'btn-outline-success'; // 2: Revisi
                                                                                        } elseif($d->status_verifikasi == 3) {
                                                                                            $fileOutlineClass = 'btn-outline-primary'; // 3: Selesai
                                                                                        }
                                                                                    @endphp
                                                                                    <button type="button" 
                                                                                            onclick="viewDocument('{{ asset('storage/'.$d->$key) }}', '{{ $val[0] }}')"
                                                                                            class="btn btn-sm {{ $fileOutlineClass }} w-100 text-start text-nowrap d-flex justify-content-between align-items-center">
                                                                                        <span><i class="fa-solid {{ $val[1] }} me-2"></i> {{ $val[0] }}</span>
                                                                                        
                                                                                        @if($statusFileVal === 1)
                                                                                            <span class="badge bg-danger text-white" style="font-size: 9px;">Revisi</span>
                                                                                        @elseif($statusFileVal === 2)
                                                                                            <span class="badge bg-success text-white" style="font-size: 9px;">Valid</span>
                                                                                        @else
                                                                                            <span class="badge bg-info text-dark" style="font-size: 9px;">Proses</span>
                                                                                        @endif
                                                                                    </button>
                                                                                @endif
                                                                            @endforeach
                                                                        </div>
                                                                        <br>
                                                                    </td>

                                                                    <td class="text-center">
                                                                        <div class="d-flex flex-column align-items-center gap-1">
                                                                            @if($statusVal === 1)
                                                                                <span class="badge bg-danger rounded-1" style="font-size: 11px;">Revisi</span>
                                                                            @elseif($statusVal === 2)
                                                                                <span class="badge bg-success rounded-1" style="font-size: 11px;">Valid</span>
                                                                            @elseif($statusVal === 3)
                                                                                <span class="badge bg-primary rounded-1" style="font-size: 11px;">Selesai</span>
                                                                            @else
                                                                                <span class="badge bg-warning text-dark rounded-1" style="font-size: 11px;">Diproses</span>
                                                                            @endif

                                                                            {{-- Menampilkan username verifikator di detail permohonan --}}
                                                                            @if($statusVal !== 0 && !empty($d->username))
                                                                                <span class="text-secondary fw-semibold" style="font-size: 11px;" title="Diverifikasi oleh">
                                                                                    By: {{ $d->username }}
                                                                                </span>
                                                                            @endif
                                                                        </div>
                                                                    </td>

                                                                    <td class="text-center" style="word-break: break-word;">
                                                                        @if($statusVal === 0)
                                                                            <span class="text-secondary italic">Menunggu verifikasi</span>
                                                                        @elseif($statusVal === 2)
                                                                            <span class="text-success fw-semibold">Permohonan valid, menunggu jadwal Penyumpahan.</span>
                                                                        @else
                                                                            {{ $d->keterangan_verifikasi ?? '-' }}
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center text-muted py-3">Belum ada data permohonan.</td> 
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 small">
                                <div>
                                    <p class="mb-0 text-muted">
                                        Showing {{ $datas->firstItem() ?? 0 }} to {{ $datas->lastItem() ?? 0 }} of {{ $datas->total() }} entries
                                    </p>
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0">
                                        {{-- Tombol Previous --}}
                                        @if ($datas->onFirstPage())
                                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link" href="{{ $datas->previousPageUrl() }}">Previous</a></li>
                                        @endif

                                        {{-- Angka Halaman --}}
                                        @foreach ($elements ?? $datas->links()->elements as $element)
                                            @if (is_array($element))
                                                @foreach ($element as $page => $url)
                                                    @if ($page == $datas->currentPage())
                                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                                    @else
                                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach

                                        {{-- Tombol Next --}}
                                        @if ($datas->hasMorePages())
                                            <li class="page-item"><a class="page-link" href="{{ $datas->nextPageUrl() }}">Next</a></li>
                                        @else
                                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                                        @endif
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <footer class="py-4 bg-light mt-auto border-top">
                <div class="container-fluid px-4">
                    <div class="text-end small text-muted">
                        Copyright &copy; 2026 <b><a href="index" class="text-decoration-none">E-Advokat</a></b>
                        &bull; Pengadilan Tinggi Palembang
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Modal Preview Dokumen -->
    <div class="modal fade" id="modalPreview" tabindex="-1" aria-labelledby="modalPreviewLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl"> <!-- Menggunakan modal-xl agar preview PDF lebih luas -->
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="modalPreviewTitle">Preview Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="modalPreviewBody" class="d-flex justify-content-center align-items-center" style="min-height: 400px;">
                        <!-- Konten File Muncul di Sini -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a id="btnDownload" href="#" class="btn btn-primary" target="_blank">
                        <i class="fa-solid fa-download me-1"></i> Buka di Tab Baru
                    </a>
                </div>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function viewDocument(url, title) {
            const container = document.getElementById('modalPreviewBody');
            const titleElement = document.getElementById('modalPreviewTitle');
            const downloadBtn = document.getElementById('btnDownload');
            
            // Set judul modal
            titleElement.innerText = 'Preview: ' + title;
            downloadBtn.href = url;
            
            // Kosongkan kontainer sebelum memuat file baru
            container.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';

            // Cek ekstensi file
            const extension = url.split('.').pop().toLowerCase();

            if (extension === 'pdf') {
                // Jika PDF, gunakan tag <embed> atau <iframe>
                container.innerHTML = `<embed src="${url}" type="application/pdf" width="100%" height="600px">`;
            } else if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) {
                // Jika Gambar
                container.innerHTML = `<img src="${url}" class="img-fluid p-2" style="max-height: 80vh;" alt="${title}">`;
            } else {
                // Jika format lain tidak didukung preview langsung
                container.innerHTML = `
                    <div class="text-center p-5">
                        <i class="fa-solid fa-file-circle-exclamation fa-4x mb-3 text-warning"></i>
                        <p>Pratinjau tidak tersedia untuk format ini.<br>Silakan klik tombol di bawah untuk mengunduh.</p>
                        <a href="${url}" class="btn btn-outline-primary" target="_blank">Download File</a>
                    </div>`;
            }

            // Tampilkan Modal (Bootstrap 5)
            var myModal = new bootstrap.Modal(document.getElementById('modalPreview'));
            myModal.show();
        }

        // Fitur Search Table
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#penyumpahanTable tbody tr');

            tableRows.forEach(row => {
                // Mengambil teks dari seluruh kolom di dalam baris tersebut
                const rowText = row.textContent.toLowerCase();
                
                // Jika teks pencarian ditemukan dalam baris, tampilkan baris, jika tidak sembunyikan
                if (rowText.includes(searchTerm)) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            });

            // Opsional: Menampilkan pesan jika tidak ada data yang cocok
            const visibleRows = Array.from(tableRows).filter(row => row.style.display !== "none");
            const emptyMsg = document.getElementById('emptySearchMsg');
            
            // Logika sederhana untuk menangani baris "Belum ada data" agar tidak ikut terfilter secara aneh
            if (visibleRows.length === 0 && searchTerm !== "") {
                // Anda bisa menambahkan baris "Data tidak ditemukan" secara dinamis di sini jika perlu
            }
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