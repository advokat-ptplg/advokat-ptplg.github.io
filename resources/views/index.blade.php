<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>E-Advokat</title>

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
        <a class="navbar-brand ps-3" href="index">E-Advokat</a>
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
                        <a class="nav-link active" href="index">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-copy"></i></div>
                            Permohonan
                            @if(isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                <span class="badge rounded-pill bg-danger ms-auto">
                                    {{ $unreadNotificationsCount }}
                                </span>
                            @endif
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

                    <div class="d-flex flex-column align-items-end mt-4 mb-4">
                        <h1 class="h3"></h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb small">
                                <li class="breadcrumb-item"><a href="index" class="text-decoration-none">Home</a></li>
                                <li class="breadcrumb-item"><a href="index" class="text-decoration-none">Permohonan</a></li>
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
                            <div class="mb-4">
                                <button type="button" class="btn btn-success btn-sm text-white shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTambahData">
                                    <i class="fas fa-plus-circle me-1"></i> Tambah Data
                                </button>
                            </div>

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
                                        @forelse ($permohonans->take(10) as $index => $d)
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
                                                                    <th style="width: 20%;">Identitas Calon Advokat</th>
                                                                    <th style="width: 20%;">Dokumen Kelengkapan</th>
                                                                    <th style="width: 10%;">Tahapan</th>
                                                                    <th style="width: 15%;">Keterangan</th>
                                                                    <th style="width: 10%;">Edit</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody style="vertical-align: top; font-size: 13px;">
                                                                <tr>
                                                                    {{-- Tanggal & Barcode --}}
                                                                    <td class="text-center">
                                                                        <div class="mb-2">{{ $d->created_at->format('d-m-Y') }}</div>
                                                                        <div class="barcode-container text-center">
                                                                            @php
                                                                                $barcodeData = $d->created_at->format('dmY');
                                                                            @endphp
                                                                            <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text={{ $barcodeData }}&scale=2&height=10&includetext" alt="Barcode" style="max-width: 150px;">
                                                                        </div>
                                                                    </td>

                                                                    {{-- Organisasi & Nomor Surat --}}
                                                                    <td>
                                                                        <strong>Organisasi Advokat</strong>: <br>
                                                                        <span class="text-muted">{{ $d->organisasi_advokat ?? 'Himpunan Advokat / Pengacara Indonesia (HAPI)' }}</span>
                                                                        <br><br>
                                                                        <strong>Nomor Surat</strong>: <br>
                                                                        <span class="text-muted text-break">{{ preg_replace('/\s\d{10}$/', '', $d->no_surat) }}</span>
                                                                    </td>

                                                                    {{-- Biodata Calon Advokat --}}
                                                                    <td>
                                                                        <strong>Nama Calon Advokat</strong>:<br>
                                                                        <span class="text-muted">{{ $d->nama_lengkap }}</span>
                                                                        <br><br>
                                                                        <strong>Nomor KTP</strong>:<br>
                                                                        <span class="text-muted">{{ $d->nik }}</span>
                                                                        <br><br>
                                                                        <strong>Alamat Domisili</strong>:<br>
                                                                        <span class="text-muted text-lowercase">{{ $d->alamat ?? 'palembang' }}</span>
                                                                        <br><br>
                                                                        <strong>Jenis Kelamin</strong>:<br>
                                                                        <span class="text-muted">{{ $d->gender }}</span>
                                                                        <br><br>
                                                                        <strong>Agama</strong>:<br>
                                                                        <span class="text-muted">{{ $d->agama ?? 'Islam' }}</span>
                                                                        <br><br>
                                                                        <strong>No Telepon</strong>:<br>
                                                                        <span class="text-mut   ed">{{ $d->telp }}</span>
                                                                    </td>

                                                                    {{-- Kelompok Berkas / Dokumen Kelengkapan --}}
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

                                                                    {{-- Badge Status Verifikasi --}}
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

                                                                            @if($statusVal !== 0 && !empty($d->username))
                                                                                <span class="text-secondary fw-semibold" style="font-size: 11px;" title="Diverifikasi oleh">
                                                                                    By: {{ $d->username }}
                                                                                </span>
                                                                            @endif
                                                                        </div>
                                                                    </td>

                                                                    {{-- Status BA Sumpah / Keterangan Admin --}}
                                                                    <td class="text-center" style="word-break: break-word; min-width: 200px;">
                                                                        @if($d->tgl_penyumpahan || $d->file_ba)
                                                                            <div class="d-flex flex-column align-items-center gap-2 py-1">
                                                                                <div class="text-center">
                                                                                    <small class="text-muted d-block" style="font-size: 10px; letter-spacing: 0.5px;">Tgl Penyumpahan</small>
                                                                                    @if($d->tgl_penyumpahan)
                                                                                        <span class="fw-bold text-primary" style="font-size: 14px;">
                                                                                            {{ \Carbon\Carbon::parse($d->tgl_penyumpahan)->format('d-m-Y') }}
                                                                                        </span>
                                                                                    @else
                                                                                        <span class="text-secondary italic small" style="font-size: 12px;">Belum dijadwalkan</span>
                                                                                    @endif
                                                                                </div>

                                                                                <div class="w-100 px-2" style="max-width: 180px;">
                                                                                    @if($d->file_ba)
                                                                                        <button type="button" 
                                                                                                class="btn btn-outline-primary w-100 py-1 px-2 d-flex align-items-center justify-content-center shadow-sm"
                                                                                                style="font-size: 11px; font-weight: 500;"
                                                                                                onclick="openPreviewSumpah('{{ $d->tgl_penyumpahan ? \Carbon\Carbon::parse($d->tgl_penyumpahan)->format('d-m-Y') : '-' }}', '{{ asset('storage/' . $d->file_ba) }}')">
                                                                                            <i class="fas fa-file-pdf text-primary me-1"></i> BA Penyumpahan
                                                                                        </button>
                                                                                    @else
                                                                                        <button type="button" 
                                                                                                class="btn btn-sm btn-outline-secondary w-100 py-1 px-2 d-flex align-items-center justify-content-center disabled"
                                                                                                style="font-size: 11px; opacity: 0.6; pointer-events: none;">
                                                                                            <i class="fas fa-times-circle me-1"></i> BA Belum Tersedia
                                                                                        </button>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        @elseif($statusVal === 0)
                                                                            <span class="text-secondary italic">Menunggu verifikasi</span>
                                                                        @elseif($statusVal === 2)
                                                                            <span class="text-success fw-semibold" style="font-size: 12px;">Permohonan valid, menunggu jadwal Penyumpahan.</span>
                                                                        @else
                                                                            {{ $d->catatan_admin ?? '-' }}
                                                                        @endif
                                                                    </td>

                                                                    {{-- Aksi / Tombol Edit (Posisinya Rata Tengah Sesuai Request Sebelumnya) --}}
                                                                    <td class="text-center">
                                                                        @if($d->status_verifikasi == 2 || $d->status_verifikasi == 3)
                                                                            <button class="btn btn-sm btn-outline-secondary" disabled title="Data sudah diverifikasi dan terkunci">
                                                                                <i class="fas fa-lock"></i> Terkunci
                                                                            </button>
                                                                        @else
                                                                            {{-- FIX: Menyelaraskan key penamaan attribute model agar singkron antara preview column dan modal injection --}}
                                                                            <button type="button" 
                                                                                    class="btn btn-warning btn-sm" 
                                                                                    data-bs-toggle="modal" 
                                                                                    data-bs-target="#modalEditData"
                                                                                    data-id="{{ $d->id }}"
                                                                                    data-no_surat="{{ $d->no_surat }}"
                                                                                    data-nama="{{ $d->nama_lengkap }}"
                                                                                    data-nik="{{ $d->no_ktp ?? $d->nik }}"
                                                                                    data-telp="{{ $d->no_telepon ?? $d->telp }}"
                                                                                    data-alamat="{{ $d->alamat ?? $d->alamat_domisili }}"
                                                                                    data-gender="{{ $d->jenis_kelamin ?? $d->gender }}"
                                                                                    data-agama="{{ $d->agama }}"
                                                                                    data-file_permohonan="{{ $d->file_permohonan }}"
                                                                                    data-file_ktp="{{ $d->file_ktp }}"
                                                                                    data-file_ijazah="{{ $d->file_ijazah }}"
                                                                                    data-file_magang="{{ $d->file_magang }}"
                                                                                    data-file_pkpa="{{ $d->file_pkpa }}"
                                                                                    data-file_kelulusan="{{ $d->file_kelulusan }}"
                                                                                    data-file_skck="{{ $d->file_skck }}"
                                                                                    data-file_pernyataan="{{ $d->file_pernyataan }}"
                                                                                    data-file_foto="{{ $d->file_foto }}">
                                                                                <i class="fas fa-edit"></i>
                                                                            </button>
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
                                        Showing {{ $permohonans->firstItem() ?? 0 }} to {{ $permohonans->lastItem() ?? 0 }} of {{ $permohonans->total() }} entries
                                    </p>
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0">
                                        {{-- Tombol Previous --}}
                                        @if ($permohonans->onFirstPage())
                                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link" href="{{ $permohonans->previousPageUrl() }}">Previous</a></li>
                                        @endif

                                        {{-- Angka Halaman --}}
                                        @foreach ($elements ?? $permohonans->links()->elements as $element)
                                            @if (is_array($element))
                                                @foreach ($element as $page => $url)
                                                    @if ($page == $permohonans->currentPage())
                                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                                    @else
                                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach

                                        {{-- Tombol Next --}}
                                        @if ($permohonans->hasMorePages())
                                            <li class="page-item"><a class="page-link" href="{{ $permohonans->nextPageUrl() }}">Next</a></li>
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

    <div class="modal fade" id="modalViewDoc" tabindex="-1" aria-labelledby="modalViewDocLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="modalViewDocLabel">Preview Dokumen</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="frameDoc" src="" frameborder="0" style="width: 100%; height: 80vh;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahData" tabindex="-1" aria-labelledby="modalTambahDataLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTambahDataLabel">Permohonan Penyumpahan Advokat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Simpan Gagal!</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <form action="{{ route('permohonan.store') }}" method="POST" enctype="multipart/form-data" id="formAdvokat">
                  @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor Surat Pengantar</label>
                                <input type="text" class="form-control form-control-sm" name="no_surat" placeholder="Masukkan nomor surat..." required>
                                <div id="errNoSurat" class="invalid-feedback-custom">Nomor surat maksimal 30 karakter.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nama Calon Advokat</label>
                                <input type="text" class="form-control form-control-sm" name="nama_lengkap" placeholder="Nama lengkap sesuai KTP..." required>
                                <div id="errNama" class="invalid-feedback-custom">Nama harus huruf dan maksimal 30 karakter.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nomor KTP</label>
                                <input type="number" class="form-control form-control-sm" name="nik" placeholder="16 digit NIK..." required>
                                <div id="errKtp" class="invalid-feedback-custom">Nomor KTP harus tepat 16 digit angka.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">No Telp / WA</label>
                                <input type="number" class="form-control form-control-sm" name="telp" placeholder="Contoh: 08123456xxx" required>
                                <div id="errTelp" class="invalid-feedback-custom">No Telp harus antara 10 sampai 12 digit.</div>
                            </div>  
                            <div class="col-12">
                                <label class="form-label fw-bold small">Alamat Domisili</label>
                                <textarea class="form-control form-control-sm" name="alamat_domisili" rows="4" placeholder="Alamat lengkap..." required></textarea>
                                <div id="errAlamat" class="invalid-feedback-custom">Alamat domisili wajib diisi.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Jenis Kelamin</label>
                                <select class="form-select form-select-sm" name="gender" required>
                                    <option value="" selected disabled>Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <div id="errGender" class="invalid-feedback-custom">Jenis Kelamin wajib diisi.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Agama</label>
                                <select class="form-select form-select-sm" name="agama" required>
                                    <option value="" selected disabled>Pilih Agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Budha">Budha</option>
                                    <option value="Khonghucu">Khonghucu</option>
                                </select>
                                <div id="errAgama" class="invalid-feedback-custom">Pilih agama.</div>
                            </div>
                            <div class="col-12">
                                <br>
                                <label class="form-label">Upload Dokumen Kelengkapan Berkas:</label>
                                <div class="row">
                                    @php
                                        $berkas = [
                                            'file_permohonan' => 'Surat Permohonan',
                                            'file_ktp' => 'KTP',
                                            'file_ijazah' => 'Ijazah SH (Legalisir)',
                                            'file_magang' => 'Surat Keterangan Magang (Minimal 2 Tahun)',
                                            'file_pkpa' => 'Surat Keterangan PKPA',
                                            'file_kelulusan' => 'Tanda Kelulusan Ujian Advokat',
                                            'file_skck' => 'Surat Keterangan Tidak Pidana (Dari PN Domisili)',
                                            'file_pernyataan' => 'Surat Pernyataan (Materai 10000)',
                                            'file_foto' => 'Pas Foto Terbaru'
                                        ];
                                    @endphp

                                    @foreach($berkas as $name => $label)
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small fw-bold">{{ $label }} <span class="text-danger">*</span></label>
                                        <input type="file" name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png" required>
                                        @error($name)
                                            <div class="invalid-feedback">{{$message}}</div>
                                        @enderror
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="reset" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSimpan" class="btn btn-primary btn-sm px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditData" tabindex="-1" aria-labelledby="modalEditDataLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-dark">
                <h5 class="modal-title text-white" id="modalEditDataLabel">Edit Permohonan Penyumpahan Advokat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="" method="POST" enctype="multipart/form-data" id="formEditAdvokat">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nomor Surat Pengantar</label>
                            <input type="text" class="form-control form-control-sm" name="no_surat" id="edit_no_surat" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nama Calon Advokat</label>
                            <input type="text" class="form-control form-control-sm" name="nama_lengkap" id="edit_nama_lengkap" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nomor KTP</label>
                            <input type="number" class="form-control form-control-sm" name="nik" id="edit_nik" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">No Telp / WA</label>
                            <input type="number" class="form-control form-control-sm" name="telp" id="edit_telp" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Alamat Domisili</label>
                            <textarea class="form-control form-control-sm" name="alamat_domisili" id="edit_alamat_domisili" rows="4" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Jenis Kelamin</label>
                            <select class="form-select form-select-sm" name="gender" id="edit_gender" required>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Agama</label>
                            <select class="form-select form-select-sm" name="agama" id="edit_agama" required>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Budha">Budha</option>
                                <option value="Khonghucu">Khonghucu</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <br>
                            <label class="form-label fw-bold text-danger">Upload Dokumen (Hanya jika ingin mengganti berkas):</label>
                            <div class="row">
                                @php
                                    $berkas = [
                                        'file_permohonan' => 'Surat Permohonan',
                                        'file_ktp' => 'KTP',
                                        'file_ijazah' => 'Ijazah SH (Legalisir)',
                                        'file_magang' => 'Surat Keterangan Magang',
                                        'file_pkpa' => 'Surat Keterangan PKPA',
                                        'file_kelulusan' => 'Tanda Kelulusan Ujian Advokat',
                                        'file_skck' => 'Surat Keterangan Tidak Pidana',
                                        'file_pernyataan' => 'Surat Pernyataan',
                                        'file_foto' => 'Pas Foto Terbaru'
                                    ];
                                @endphp

                                @foreach($berkas as $name => $label)
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold mb-1">{{ $label }}</label>
                                    <input type="file" name="{{ $name }}" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                    
                                    <div class="mt-1" id="previewContainer_{{ $name }}">
                                        <a href="#" id="previewLink_{{ $name }}" target="_blank" class="badge bg-light text-primary border text-decoration-none p-1.5" style="display: none; font-size: 11px;">
                                            <i class="fa-solid fa-file-pdf me-1"></i> Lihat Berkas Saat Ini
                                        </a>
                                        <span id="noFileBadge_{{ $name }}" class="badge bg-light text-muted border p-1.5" style="font-size: 11px;">
                                            <i class="fa-solid fa-circle-minus me-1"></i> Belum ada file
                                        </span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold">Edit</button>
                </div>
            </form>
        </div>
    </div>
</div>

    @foreach($permohonans as $d)
    <div class="modal fade" id="detailModal{{ $d->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $d->id }}" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title fw-bold" id="detailModalLabel{{ $d->id }}">
                        <i class="fa-solid fa-folder-open me-2"></i>Data Lengkap Permohonan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-close="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body bg-light text-dark p-4">
                    
                    <div class="table-responsive bg-white border rounded shadow-sm">
                        <table class="table table-bordered align-middle mb-0" style="min-width: 1000px;">
                            <thead class="table-info text-center align-middle small text-uppercase fw-bold">
                                <tr>
                                    <th style="width: 15%">Tgl Permohonan</th>
                                    <th style="width: 25%">Organisasi Advokat</th>
                                    <th style="width: 25%">Identitas Calon Advokat</th>
                                    <th style="width: 20%">Dokumen Kelengkapan</th>
                                    <th style="width: 10%">Tahapan</th>
                                    <th style="width: 15%">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody style="vertical-align: top;" class="small text-dark">
                                <tr>
                                    <td class="text-center px-2 py-3">
                                        <span class="d-block mb-2 fw-bold text-secondary">{{ $d->created_at ? $d->created_at->format('d-m-Y') : '-' }}</span>
                                        <div class="d-flex flex-column align-items-center justify-content-center">
                                            <span class="border p-2 bg-light d-inline-block text-muted small">[ Barcode Berkas ]</span>
                                            <small class="fw-bold mt-1 text-muted">{{ $d->created_at ? $d->created_at->format('dmY') : '' }}</small>
                                        </div>
                                    </td>

                                    <td class="px-3 py-3">
                                        <div class="mb-3">
                                            <span class="fw-bold d-block text-muted small text-uppercase mb-1">Organisasi Advokat:</span>
                                            <span class="text-dark fw-bold">{{ $d->organisasi_advokat ?? '-' }}</span>
                                        </div>
                                        <div>
                                            <span class="fw-bold d-block text-muted small text-uppercase mb-1">Nomor Surat:</span>
                                            <span class="text-dark font-monospace fw-bold">{{ $d->no_surat ?? '-' }}</span>
                                        </div>
                                    </td>

                                    <td class="px-3 py-3">
                                        <div class="mb-2"><span class="fw-bold text-muted small text-uppercase">Nama Calon Advokat:</span> <div class="text-dark fw-bold">{{ $d->nama_lengkap ?? '-' }}</div></div>
                                        <div class="mb-2"><span class="fw-bold text-muted small text-uppercase">Nomor KTP:</span> <div class="text-dark font-monospace">{{ $d->nik ?? '-' }}</div></div>
                                        <div class="mb-2"><span class="fw-bold text-muted small text-uppercase">Alamat Domisili:</span> <div class="text-dark text-capitalize">{{ $d->alamat_domisili ?? '-' }}</div></div>
                                        <div class="mb-2"><span class="fw-bold text-muted small text-uppercase">Jenis Kelamin:</span> <div class="text-dark">{{ $d->jenis_kelamin ?? '-' }}</div></div>
                                        <div class="mb-2"><span class="fw-bold text-muted small text-uppercase">Agama:</span> <div class="text-dark">{{ $d->agama ?? '-' }}</div></div>
                                        <div><span class="fw-bold text-muted small text-uppercase">No Telepon:</span> <div class="text-dark font-monospace">{{ $d->no_telepon ?? '-' }}</div></div>
                                    </td>

                                    <td class="px-2 py-3">
                                        <div class="d-grid gap-1">
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-file-lines me-1"></i> Surat Permohonan</a>
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-address-card me-1"></i> KTP</a>
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-graduation-cap me-1"></i> Ijazah SH</a>
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-briefcase me-1"></i> Ket. Magang</a>
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-certificate me-1"></i> Ket. PKPA</a>
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-file-signature me-1"></i> Sertifikat UPA</a>
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-shield-halved me-1"></i> Ket. Tidak Pidana</a>
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-user-tie me-1"></i> SP. Non PNS</a>
                                            <a href="#" target="_blank" class="btn btn-xs btn-outline-danger btn-sm text-start"><i class="fa-solid fa-image me-1"></i> Pas Foto Terbaru</a>
                                        </div>
                                    </td>

                                    <td class="text-center px-2 py-3">
                                        @if($statusVal === 0) <span class="badge bg-warning text-dark px-2 py-1">Diproses</span>
                                        @elseif($statusVal === 1) <span class="badge bg-danger px-2 py-1">Revisi</span>
                                        @elseif($statusVal === 2) <span class="badge bg-success px-2 py-1">Valid</span>
                                        @elseif($statusVal === 3) <span class="badge bg-primary px-2 py-1">Selesai</span>
                                        @else <span class="badge bg-secondary px-2 py-1">Unknown</span>
                                        @endif

                                        @if($statusVal !== 0)
                                            <div class="mt-2">
                                                <small class="text-muted d-block" style="font-size: 10px;">
                                                    <i class="fa-solid fa-user-check me-1"></i>
                                                    {{-- Sesuaikan nama properti/relasi operator di bawah ini --}}
                                                    {{ $d->verified_by ?? $d->operator_name ?? 'Admin' }}
                                                </small>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-2 py-3 text-start">
                                        @if($statusVal === 0)
                                            <span class="text-center font-italic">Menunggu verifikasi</span>
                                        @else
                                            {{ $d->catatan_admin ?? '-' }}
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary fw-bold" data-bs-close="modal">Tutup</button>
                    <form action="{{ route('opr.verifikasi', $d->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-warning text-dark fw-bold">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Proses Verifikasi Berkas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

    <div class="modal fade" id="modalPreviewSumpah" tabindex="-1" aria-labelledby="modalPreviewSumpahLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-dark text-white py-3">
                    <h6 class="modal-title mb-0" id="modalPreviewSumpahLabel">
                        <i class="fas fa-gavel me-2"></i> Informasi Jadwal & Berita Acara Penyumpahan
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-light border d-flex align-items-center mb-3">
                        <i class="fas fa-calendar-check text-success fa-2x me-3"></i>
                        <div>
                            <strong class="d-block text-muted small">Tanggal Penyumpahan:</strong>
                            <span id="modalTglSumpah" class="fw-bold fs-5 text-dark">-</span>
                        </div>
                    </div>

                    <div id="containerPreviewBA">
                        <label class="form-label fw-bold small text-muted mb-2">Dokumen Berita Acara (BA):</label>
                        <div class="border rounded bg-light text-center p-2" style="height: 400px; position: relative;">
                            <iframe id="framePreviewBA" src="" width="100%" height="100%" style="border: none; display: none;"></iframe>
                            <div id="noBAAvailable" class="py-5 text-muted italic small">
                                <i class="fas fa-file-pdf fa-3x mb-3 text-warning"></i> <br>
                                Dokumen Berita Acara (BA) belum diunggah oleh Operator.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function openPreviewSumpah(tglSumpah, fileBaUrl) {
            // 1. Set text tanggal sumpah
            document.getElementById('modalTglSumpah').textContent = tglSumpah;

            const iframe = document.getElementById('framePreviewBA');
            const noBAInfo = document.getElementById('noBAAvailable');

            // 2. Cek apakah file BA sudah diupload
            if (fileBaUrl && fileBaUrl !== '') {
                iframe.src = fileBaUrl;
                iframe.style.display = 'block';
                noBAInfo.style.display = 'none';
            } else {
                iframe.src = '';
                iframe.style.display = 'none';
                noBAInfo.style.display = 'block';
            }

            // 3. Trigger Modal tampil
            var myModal = new bootstrap.Modal(document.getElementById('modalPreviewSumpah'));
            myModal.show();
        }

        document.getElementById('formAdvokat').addEventListener('submit', function(event) {
            let isValid = true;
            let errorMessage = "";

            // Menggunakan selector yang lebih aman
            const nikInput = document.getElementsByName('nik')[0];
            const namaInput = document.getElementsByName('nama_lengkap')[0];
            
            const nik = nikInput ? nikInput.value : "";
            const nama = namaInput ? namaInput.value : "";
            const files = document.querySelectorAll('input[type="file"]');
            
            // 1. Validasi NIK (16 Digit & Angka)
            if (!/^\d{16}$/.test(nik)) {
                errorMessage += "- NIK harus 16 digit angka.\n";
                isValid = false;
            }

            // 2. Validasi Nama (Huruf & Tanda Baca Umum)
            if (!/^[a-zA-Z\s.,']+$/.test(nama)) {
                errorMessage += "- Nama hanya boleh huruf, titik, koma, atau petik tunggal.\n";
                isValid = false;
            }

            // 3. Validasi File (Size & Format)
            files.forEach(fileInput => {
                if (fileInput.hasAttribute('required') && fileInput.files.length === 0) {
                    isValid = false;
                    // Gunakan name field jika data-label tidak ada
                    errorMessage += `- File ${fileInput.name.replace('file_', '').replace('_', ' ')} wajib diunggah.\n`;
                } else if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    const fileSize = file.size / 1024 / 1024; // MB
                    const fileExt = file.name.split('.').pop().toLowerCase();

                    if (fileSize > 2) {
                        isValid = false;
                        errorMessage += `- File ${fileInput.name} melebihi 2MB.\n`;
                    }

                    const isImageAllowed = ['file_foto', 'file_ktp'].includes(fileInput.name);
                    if (isImageAllowed) {
                        if (!['pdf', 'jpg', 'jpeg', 'png'].includes(fileExt)) {
                            isValid = false;
                            errorMessage += `- Format ${fileInput.name} harus PDF/JPG/PNG.\n`;
                        }
                    } else {
                        if (fileExt !== 'pdf') {
                            isValid = false;
                            errorMessage += `- Format ${fileInput.name} harus PDF.\n`;
                        }
                    }
                }
            });

            if (!isValid) {
                event.preventDefault();
                // Menggunakan SweetAlert jika sudah terpasang agar UI konsisten
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: errorMessage,
                        confirmButtonColor: '#3085d6'
                    });
                } else {
                    alert("Terjadi Kesalahan:\n" + errorMessage);
                }
            }
        });

        // 1. Munculkan Popup dari Session Laravel
        @if(session('success'))
            Swal.fire('Berhasil!', "{{ session('success') }}", 'success');
        @endif

        @if(session('error'))
            Swal.fire('Gagal!', "{{ session('error') }}", 'error');
        @endif

        // 2. Debugging: Cek apakah form benar-benar terkirim
        document.getElementById('formAdvokat').onsubmit = function() {
            let btn = document.getElementById('btnSimpan');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Loading...';
            btn.disabled = true;
        };

        document.addEventListener('DOMContentLoaded', function() {
            const modalEdit = document.getElementById('modalEditData');
            if (modalEdit) {
                modalEdit.addEventListener('show.bs.modal', event => {
                    const button = event.relatedTarget; // Tombol yang diklik

                    // Ambil ID permohonan
                    const id = button.getAttribute('data-id');
                    
                    // Set action form ke route update
                    const form = modalEdit.querySelector('#formEditAdvokat');
                    form.action = `/permohonan/update/${id}`; // Sesuaikan dengan route Anda

                    // Isi field input teks/select
                    modalEdit.querySelector('#edit_no_surat').value = button.getAttribute('data-no_surat');
                    modalEdit.querySelector('#edit_nama_lengkap').value = button.getAttribute('data-nama');
                    modalEdit.querySelector('#edit_nik').value = button.getAttribute('data-nik');
                    modalEdit.querySelector('#edit_telp').value = button.getAttribute('data-telp');
                    modalEdit.querySelector('#edit_alamat_domisili').value = button.getAttribute('data-alamat');
                    modalEdit.querySelector('#edit_gender').value = button.getAttribute('data-gender');
                    modalEdit.querySelector('#edit_agama').value = button.getAttribute('data-agama');

                    // --- BAGIAN OTOMATISASI PREVIEW DOKUMEN ---
                    const listBerkas = [
                        'file_permohonan', 'file_ktp', 'file_ijazah', 'file_magang', 
                        'file_pkpa', 'file_kelulusan', 'file_skck', 'file_pernyataan', 'file_foto'
                    ];

                    listBerkas.forEach(namaField => {
                        // Ambil nama file dari atribut data-file_xxx pada tombol
                        const fileName = button.getAttribute(`data-${namaField}`);
                        
                        // Cari elemen link dan badge di dalam modal
                        const linkElement = modalEdit.querySelector(`#previewLink_${namaField}`);
                        const badgeEmpty = modalEdit.querySelector(`#noFileBadge_${namaField}`);

                        // Validasi jika string file ada dan bukan teks 'null' atau kosong
                        if (fileName && fileName !== 'null' && fileName.trim() !== '') {
                            // Buat full URL mengarah ke folder storage aplikasi Laravel Anda
                            const fullUrl = `${window.location.origin}/storage/${fileName}`;
                            
                            linkElement.setAttribute('href', fullUrl);
                            linkElement.style.display = 'inline-block'; // Munculkan link berkas
                            if (badgeEmpty) badgeEmpty.style.display = 'none';      // Sembunyikan status "Belum ada"
                        } else {
                            linkElement.style.display = 'none';       // Sembunyikan link berkas
                            if (badgeEmpty) badgeEmpty.style.display = 'inline-block'; // Munculkan status "Belum ada"
                        }
                    });
                });
            }
        });

        // Fitur Search Table (Optimasi performa dengan requestAnimationFrame)
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    const tbody = document.querySelector('#penyumpahanTable tbody');
                    if (!tbody) return;

                    // 1. Ambil semua baris utama (bukan baris collapse dan bukan baris kosong)
                    // Pastikan row utama Anda tidak memiliki class 'collapse'
                    const mainRows = tbody.querySelectorAll('tr:not(.collapse):not(.collapse-row)');

                    mainRows.forEach(mainRow => {
                        // Lewati jika ini adalah baris "Belum ada data"
                        if (mainRow.cells.length === 1 && mainRow.cells[0].classList.contains('text-center')) {
                            return;
                        }

                        // 2. Cari baris collapse pasangannya yang berada tepat di bawah baris utama
                        const collapseRow = mainRow.nextElementSibling;
                        const hasCollapse = collapseRow && (collapseRow.classList.contains('collapse') || collapseRow.id.includes('collapse'));

                        // 3. Ambil teks dari baris utama
                        let mainText = mainRow.innerText.toLowerCase();
                        
                        // 4. Ambil teks dari baris collapse jika ada
                        let collapseText = "";
                        if (hasCollapse) {
                            collapseText = collapseRow.innerText.toLowerCase();
                        }

                        // 5. Evaluasi: Apakah kata kunci ada di baris utama ATAU di baris detail collapse?
                        const isMatch = mainText.includes(searchTerm) || collapseText.includes(searchTerm);

                        // 6. Tampilkan atau sembunyikan kedua baris secara berpasangan
                        if (isMatch) {
                            mainRow.style.setProperty('display', '', 'important');
                            if (hasCollapse) {
                                // Tetap gunakan display table-row untuk baris collapse agar strukturnya tidak rusak
                                collapseRow.style.setProperty('display', 'table-row', 'important'); 
                            }
                        } else {
                            mainRow.style.setProperty('display', 'none', 'important');
                            if (hasCollapse) {
                                collapseRow.style.setProperty('display', 'none', 'important');
                            }
                        }
                    });
                });
            }
        });

        function viewDocument(url, title) {
            // 1. Ubah Judul Modal
            document.getElementById('modalViewDocLabel').innerText = 'Preview: ' + title;
            
            // 2. Masukkan URL ke Iframe
            const frame = document.getElementById('frameDoc');
            frame.src = url;
            
            // 3. Tampilkan Modal
            var myModal = new bootstrap.Modal(document.getElementById('modalViewDoc'));
            myModal.show();
        }

        // Opsional: Bersihkan src iframe saat modal ditutup agar tidak berat/suara video tetap main jika ada
        document.getElementById('modalViewDoc').addEventListener('hidden.bs.modal', function () {
            document.getElementById('frameDoc').src = '';
        });

        // Ambil elemen modal dan elemen form
        const modalTambah = document.getElementById('modalTambahData');
        const formAdvokat = document.getElementById('formAdvokat');

        // Tambahkan event listener saat modal disembunyikan (hidden)
        modalTambah.addEventListener('hidden.bs.modal', function () {
            // 1. Reset semua input text, file, select, dan textarea
            formAdvokat.reset();

            // 2. Jika Anda menggunakan custom validation manual (menambah class is-invalid), 
            // bersihkan juga class tersebut agar modal kembali bersih
            const inputs = formAdvokat.querySelectorAll('.form-control, .form-select');
            inputs.forEach(input => {
                input.classList.remove('is-invalid');
            });
            
            // 3. Sembunyikan pesan error custom jika ada
            const errorMessages = formAdvokat.querySelectorAll('.invalid-feedback-custom');
            errorMessages.forEach(msg => {
                msg.style.display = 'none';
            });
        });

        // Fungsi Logout dengan SweetAlert2
        function confirmLogout() {
            if (typeof Swal === 'undefined') {
                if (confirm("Apakah Anda yakin ingin logout?")) {
                    document.getElementById('logout-form').submit();
                }
                return;
            }

            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin keluar dari E-Advokat?",
                icon: 'warning',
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
            });
        }
    </script>
</body>
</html>