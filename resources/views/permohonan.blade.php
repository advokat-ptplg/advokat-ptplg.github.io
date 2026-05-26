<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>E-Advokat - Dashboard</title>

    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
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
                        <a class="nav-link" href="index">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-house-chimney"></i></div>
                            Home
                        </a>
                        <a class="nav-link active" href="permohonan">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-copy"></i></div>
                            Permohonan
                            {{-- Sesuaikan nama variabel dengan yang ada di AppServiceProvider --}}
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
                                <li class="breadcrumb-item active" aria-current="page">Persetujuan Penyumpahan Advokat</li>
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
                                    Show
                                    <select class="form-select form-select-sm d-inline-block w-auto">
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    entries
                                </div>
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
                                            <th>Organisasi Advokat</th>
                                            <th>Identitas Calon Advokat</th>
                                            <th>Dokumen Kelengkapan</th>
                                            <th>Tahapan</th>
                                            <th>Keterangan</th>
                                            <th>Edit</th>
                                        </tr>
                                    </thead>
                                    <tbody style="vertical-align: top;">
                                        @forelse($permohonans as $index => $d)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>

                                            <td class="text-center">
                                                {{ $d->created_at->format('d-m-Y') }}
                                                <div class="barcode-container text-center">
                                                    @php
                                                        $barcodeData = $d->created_at->format('dmY');
                                                    @endphp
                                                    <img src="https://bwipjs-api.metafloor.com/?bcid=code128&text={{ $barcodeData }}&scale=2&height=10&includetext" alt="Barcode" style="max-width: 150px;">
                                                </div>
                                            </td>

                                            <td>
                                                <span class="fw-bold">Organisasi Advokat</span><br>{{ $d->organisasi }}<br><br>
                                                <span class="fw-bold">Nomor Surat</span><br>{{ $d->no_surat }}
                                            </td>

                                            <td>
                                                <span class="fw-bold">Nama Calon Advokat</span>: <br>{{ $d->nama_lengkap }}<br><br>
                                                <span class="fw-bold">Nomor KTP</span>: <br>{{ $d->nik }}<br><br>
                                                <span class="fw-bold">Alamat Domisili</span>: <br>{{ $d->alamat_domisili }}<br><br>
                                                <span class="fw-bold">Jenis Kelamin</span>: <br>{{ $d->gender }}<br><br>
                                                <span class="fw-bold">Agama</span>: <br>{{ $d->agama }}<br><br>
                                                <span class="fw-bold">No Telepon</span>: <br>{{ $d->telp }}
                                            </td>

                                            <td class="text-center">
                                                <div class="d-flex flex-column gap-2 mx-auto">
                                                    @php
                                                        // Tentukan warna outline tombol berdasarkan status verifikasi (SINKRON)
                                                        $btnOutlineClass = 'btn-outline-info'; // 0: Diproses
                                                        if($d->status_verifikasi == 1) {
                                                            $btnOutlineClass = 'btn-outline-danger'; // 1: Valid
                                                        } elseif($d->status_verifikasi == 2) {
                                                            $btnOutlineClass = 'btn-outline-success'; // 2: Revisi
                                                        } elseif($d->status_verifikasi == 3) {
                                                            $btnOutlineClass = 'btn-outline-primary'; // 3: Selesai
                                                        }

                                                        $files = [
                                                            'file_permohonan' => ['Surat Permohonan', 'fa-file'],
                                                            'file_ktp' => ['KTP', 'fa-address-card'],
                                                            'file_ijazah' => ['Ijazah SH', 'fa-file'],
                                                            'file_magang' => ['Ket. Magang', 'fa-file'],
                                                            'file_pkpa' => ['Ket. PKPA', 'fa-file'],
                                                            'file_kelulusan' => ['Lulus Ujian Advokat', 'fa-file'],
                                                            'file_skck' => ['Ket. Tidak Pidana', 'fa-file'],
                                                            'file_pernyataan' => ['Pernyataan Non PNS', 'fa-file'],
                                                            'file_foto' => ['Pas Foto Terbaru', 'fa-image']
                                                        ];
                                                    @endphp

                                                    @foreach($files as $key => $val)
                                                        @if($d->$key)
                                                            <button type="button" 
                                                                onclick="viewDocument('{{ asset('storage/'.$d->$key) }}', '{{ $val[0] }}')"
                                                                class="btn btn-sm {{ $btnOutlineClass }} w-100 text-start text-nowrap">
                                                                <i class="fa-solid {{ $val[1] }} me-2"></i> {{ $val[0] }}
                                                            </button>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </td>
                                            
                                            <td class="text-center">
                                                @php 
                                                    // Paksa menjadi integer agar tidak ada masalah tipe data string/null
                                                    $statusVal = intval($d->status_verifikasi); 
                                                @endphp

                                                {{-- Logika pengkondisian tampilan Badge sesuai Tahapan proses --}}
                                                @if($statusVal === 0)
                                                    <span class="badge bg-warning text-dark">Diproses</span>
                                                @elseif($statusVal === 1)
                                                    <span class="badge bg-danger">Revisi</span>
                                                @elseif($statusVal === 2)
                                                    <span class="badge bg-success">Valid</span>
                                                @elseif($statusVal === 3)
                                                    <span class="badge bg-primary">Selesai</span>
                                                @else
                                                    {{-- Jika tidak masuk kategori manapun, tampilkan angka aslinya --}}
                                                    <span class="badge bg-secondary">Unknown ({{ $d->status_verifikasi }})</span>
                                                @endif
                                            </td>       

                                            <td class="text-center">
                                                @if($d->status_verifikasi == 2 || $d->status_verifikasi == 3)
                                                    <button class="btn btn-sm btn-outline-secondary" disabled title="Data sudah diverifikasi dan terkunci">
                                                        <i class="fas fa-lock"></i> Terkunci
                                                    </button>
                                                @else
                                                    <button type="button" 
                                                            class="btn btn-warning btn-sm" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#modalEditData"
                                                            data-id="{{ $d->id }}"
                                                            data-no_surat="{{ $d->no_surat }}"
                                                            data-nama="{{ $d->nama_lengkap }}"
                                                            data-nik="{{ $d->nik }}"
                                                            data-telp="{{ $d->telp }}"
                                                            data-alamat="{{ $d->alamat_domisili }}"
                                                            data-gender="{{ $d->gender }}"
                                                            data-agama="{{ $d->agama }}">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">Belum ada data permohonan.</td> 
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 small">
                                <div>
                                    <p class="mb-0 text-muted">Showing 1 to 1 of 1 entries</p>
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0">
                                        <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item disabled"><a class="page-link" href="#">Next</a></li>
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
                                        <label class="form-label small fw-bold">{{ $label }}</label>
                                        <input type="file" name="{{ $name }}" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                        <small class="text-muted" style="font-size: 10px italic">*Biarkan kosong jika tidak diganti</small>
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

    {{--  <div class="modal fade" id="modalUploadBerkas" tabindex="-1" aria-labelledby="modalUploadBerkasLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"> <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-primary text-white py-3">
                    <h6 class="modal-title mb-0" id="modalUploadBerkasLabel">
                        <i class="fas fa-file-upload me-2"></i>Kelengkapan Dokumen Atas Nama: <br>
                        <span id="displayNamaAdvokat" class="fw-bold text-warning"></span>
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="permohonan" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Pilih Jenis Dokumen</label>
                            <select class="form-select form-select-sm" name="jenis_dokumen" required>
                                <option value="" selected disabled>-- Pilih Dokumen --</option>
                                <option value="Surat Permohonan">Surat Permohonan</option>
                                <option value="KTP">KTP</option>
                                <option value="Ijazah SH">Ijazah SH (Legalisir)</option>
                                <option value="SK Magang">Surat Keterangan Magang (Minimal 2 Tahun)</option>
                                <option value="SK PKPA">Surat Keterangan PKPA</option>
                                <option value="Tanda Lulus">Tanda Kelulusan Ujian Advokat</option>
                                <option value="SK Tidak Pidana">Surat Keterangan Tidak Pidana (Dari PN Domisili)</option>
                                <option value="Surat Pernyataan">Surat Pernyataan (Materai 10.000)</option>
                                <option value="Pas Foto">Pas Foto</option>
                            </select>
                        </div>
                        <div class="mb-0">
                            <label class="form-label fw-bold small text-muted">Upload File</label>
                            <input type="file" class="form-control form-control-sm" name="file_dokumen" accept=".pdf,.jpg,.jpeg,.png" required>
                            <div class="form-text mt-2 small">Format: PDF/JPG/JPEG/PNG (Maks. 2MB)</div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>  --}}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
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
                });
            }
        });

        // Fitur Search Table (Optimasi performa dengan requestAnimationFrame)
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    // Pastikan ID di sini sama dengan ID di tag <table> Anda
                    const tableRows = document.querySelectorAll('#penyumpahanTable tbody tr');

                    tableRows.forEach(row => {
                        // Lewati jika ini adalah baris "Belum ada data" (empty row)
                        if (row.cells.length === 1 && row.cells[0].classList.contains('text-center')) {
                            return;
                        }

                        // Ambil teks dari kolom utama saja (Nama, NIK, No Surat, Organisasi)
                        // agar pencarian lebih akurat dan tidak terganggu elemen barcode/tombol
                        const rowText = row.innerText.toLowerCase();
                        
                        if (rowText.includes(searchTerm)) {
                            row.style.display = "";
                        } else {
                            row.style.display = "none";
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
                text: "Apakah Anda yakin ingin mengakhiri sesi ini?",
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