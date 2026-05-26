<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>E-Advokat | Verifikasi Permohonan</title>

    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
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
                        <a class="nav-link {{ request()->is('operator/permohonan*') ? 'active' : '' }}" href="{{ route('opr.permohonan') }}">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-copy"></i></div>
                            Permohonan 
                            @if($notifPermohonan > 0)
                                <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.7rem;">{{ $notifPermohonan }}</span>
                            @endif
                        </a>

                        <a class="nav-link {{ request()->is('operator/berita_acara*') ? 'active' : '' }}" href="{{ route('berita_acara') }}">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-calendar-check"></i></div>
                            Penyumpahan 
                            @if($notifPenyumpahan > 0)
                                <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.7rem;">{{ $notifPenyumpahan }}</span>
                            @endif
                        </a>

                        <a class="nav-link" href="#" onclick="confirmLogout()">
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
                                <li class="breadcrumb-item active" aria-current="page">Verifikasi Permohonan</li>
                            </ol>
                        </nav>
                    </div>

                    <div class="card shadow-sm mb-5">
                        <div class="card-header bg-white py-3">
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('assets/img/logo.png') }}" alt="Logo" style="width: 40px;" class="me-3">
                                <div>
                                    <h6 class="mb-0 text-primary fw-bold">Permohonan Penyumpahan Advokat</h6>
                                    <small class="text-muted">Pengadilan Tinggi Palembang</small>
                                </div>
                            </div>
                        </div>

                        <div class="card-body">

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
                                            <th>Verifikasi</th>
                                        </tr>
                                    </thead>
                                    <tbody style="vertical-align: top;">
                                        @forelse($datas as $index => $d)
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
                                                <span class="fw-bold">No Telepon</span>: <br>{{ $d->telp }}<br><br>
                                            </td>

                                            <td class="text-center">
                                                <div class="d-flex flex-column gap-2 mx-auto">
                                                    @php
                                                        // Mapping berkas sesuai struktur desain tombol asli Anda
                                                        $daftarBerkas = [
                                                            'file_permohonan' => ['label' => 'Surat Permohonan', 'icon' => 'fa-file-lines'],
                                                            'file_ktp'        => ['label' => 'KTP', 'icon' => 'fa-address-card'],
                                                            'file_ijazah'     => ['label' => 'Ijazah SH', 'icon' => 'fa-graduation-cap'],
                                                            'file_magang'     => ['label' => 'Ket. Magang', 'icon' => 'fa-briefcase'],
                                                            'file_pkpa'       => ['label' => 'Ket. PKPA', 'icon' => 'fa-certificate'],
                                                            'file_kelulusan'  => ['label' => 'Lulus Ujian Advokat', 'icon' => 'fa-file-signature'],
                                                            'file_skck'       => ['label' => 'Ket. Tidak Pidana', 'icon' => 'fa-shield-halved'],
                                                            'file_pernyataan' => ['label' => 'Pernyataan Non PNS', 'icon' => 'fa-user-tie'],
                                                            'file_foto'       => ['label' => 'Pas Foto Terbaru', 'icon' => 'fa-image']
                                                        ];
                                                    @endphp

                                                    @foreach($daftarBerkas as $field => $info)
                                                        @php
                                                            // Ambil nilai status berkas dari model ($d)
                                                            $statusField = 'status_' . $field;
                                                            $statusFile = intval($d->$statusField ?? 0);

                                                            // Tentukan badge indikator kecil di ujung kanan tombol
                                                            if ($statusFile === 2) {
                                                                $badgeStatus = '<span class="badge bg-success float-end fw-normal" style="font-size: 9px; padding: 2px 5px;">Valid</span>';
                                                            } elseif ($statusFile === 1) {
                                                                $badgeStatus = '<span class="badge bg-danger float-end fw-normal" style="font-size: 9px; padding: 2px 5px;">Revisi</span>';
                                                            } else {
                                                                $badgeStatus = '<span class="badge bg-warning text-dark float-end fw-normal" style="font-size: 9px; padding: 2px 5px;">Proses</span>';
                                                            }
                                                        @endphp

                                                        <a href="{{ $d->$field ? asset('storage/' . $d->$field) : '#' }}" 
                                                        target="_blank" 
                                                        class="btn btn-outline-danger text-start"
                                                        @if(!$d->$field) onclick="event.preventDefault(); alert('Berkas belum diunggah.');" @endif>
                                                            <i class="fa-solid {{ $info['icon'] }} me-1"></i> {{ $info['label'] }}
                                                            {!! $badgeStatus !!}
                                                        </a>
                                                    @endforeach

                                                    {{--  @php
                                                        // Tentukan warna outline tombol berdasarkan status verifikasi
                                                        $status = $d->status_verifikasi;
                                                        if($status == 1) {
                                                            $btnOutlineClass = 'btn-outline-danger';  // Revisi (Merah)
                                                        } elseif($status == 2) {
                                                            $btnOutlineClass = 'btn-outline-success'; // Valid (Biru)
                                                        } elseif($status == 3) {
                                                            $btnOutlineClass = 'btn-outline-primary'; // Selesai (Hijau)
                                                        } else {
                                                            $btnOutlineClass = 'btn-outline-info'; // Diproses (Abu-abu/Info)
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
                                                    @endforeach  --}}
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                @switch($d->status_verifikasi)
                                                    @case(1)
                                                        <span class="badge bg-danger">Revisi</span>
                                                        @break
                                                    @case(2)
                                                        <span class="badge bg-success">Valid</span>
                                                        @break
                                                    @case(3)
                                                        <span class="badge bg-primary">Selesai</span>
                                                        @break
                                                    @default
                                                        <span class="badge bg-warning text-dark">Diproses</span>
                                                @endswitch
                                            </td>

                                            <td class="text-center">
                                                @if($d->catatan_admin)
                                                    <small class="text d-block" style="max-width: 200px; white-space: pre-wrap;">{{ $d->catatan_admin }}</small>
                                                @else
                                                    <span class="text small italic"> - </span>
                                                @endif
                                            </td>

                                            <td>
                                                @if($d->status_verifikasi >= '2')
                                                    {{-- Opsi 1: Tombol terlihat tapi abu-abu (Disabled) --}}
                                                    <button class="btn btn-secondary btn-sm" disabled title="Sudah diverifikasi">
                                                        Terverifikasi
                                                    </button>
                                                @else
                                                    {{-- Tombol Aktif --}}
                                                    <button type="button" class="btn btn-primary btn-sm px-3 shadow-sm" 
                                                        onclick="showVerifikasiModal(
                                                            '{{ \Illuminate\Support\Facades\Crypt::encryptString($d->no_surat) }}', 
                                                            '{{ addslashes($d->nama_lengkap) }}', 
                                                            '{{ addslashes($d->catatan_admin) }}'
                                                        )">
                                                        Verifikasi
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

    <div class="modal fade" id="modalVerifikasi" tabindex="-1" aria-labelledby="modalVerifikasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg"> 
            <!-- Ukuran diperbesar ke modal-lg agar nyaman dilihat -->
            <div class="modal-content shadow-lg border-0">
                <div class="modal-header bg-primary text-white py-3">
                    <h6 class="modal-title mb-0" id="modalVerifikasiLabel">
                        <i class="fas fa-check-circle me-2"></i> Verifikasi Permohonan Atas Nama: <br>
                        <span id="verifNamaAdvokat" class="fw-bold text-warning"></span>
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form id="formVerifikasi" action="" method="post">
                    @csrf
                    @method('PUT')
                    
                    <div class="modal-body p-4">
                        <p class="small text-muted mb-3 italic">* Silahkan tentukan status verifikasi untuk setiap kategori berkas di bawah ini.</p>
                        
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead class="table-light small">
                                    <tr>
                                        <th class="text-center">Kategori Berkas</th>
                                        <th class="text-center" style="width: 200px;">Status Verifikasi</th>
                                    </tr>
                                </thead>
                                <tbody id="containerVerifikasiBerkas">
                                    @php
                                        $kategoriBerkas = [
                                            'status_file_permohonan' => 'Surat Permohonan',
                                            'status_file_ktp' => 'KTP',
                                            'status_file_ijazah' => 'Ijazah SH',
                                            'status_file_magang' => 'Ket. Magang',
                                            'status_file_pkpa' => 'Ket. PKPA',
                                            'status_file_kelulusan' => 'Lulus Ujian Advokat',
                                            'status_file_skck' => 'Ket. Tidak Pidana',
                                            'status_file_pernyataan' => 'Pernyataan Non PNS',
                                            'status_file_foto' => 'Pas Foto Terbaru'
                                        ];
                                    @endphp

                                    @foreach($kategoriBerkas as $name => $label)
                                    <tr>
                                        <td class="ps-3 fw-bold small text-muted">{{ $label }}</td>
                                        <td>
                                            <select class="form-select form-select-sm" name="{{ $name }}" required>
                                                <option value="">-Status Verifikasi-</option>
                                                <option value="1">Revisi</option>
                                                <option value="2">Valid</option>
                                            </select>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Keterangan Tambahan/Global -->
                        <div class="mt-3">
                            <label class="form-label fw-bold small text-muted">Keterangan*</label>
                            <textarea class="form-control form-control-sm" name="catatan_admin" rows="3" placeholder="Tuliskan keterangan proses Permohonan.."></textarea>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-outline-secondary btn-sm px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm px-4 shadow-sm"> 
                            Verifikasi
                        </button>
                    </div>
                </form>
            </div>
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

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Terjadi Kesalahan',
                text: "{{ session('error') }}",
                confirmButtonColor: '#d33'
            });
        @endif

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

        // SCRIPT BARU: Fungsi untuk memunculkan Modal Verifikasi
        function showVerifikasiModal(encryptedNoSurat, namaLengkap, keteranganLama) {
            document.getElementById('verifNamaAdvokat').textContent = namaLengkap;
            
            const form = document.getElementById('formVerifikasi');
            
            // PERBAIKAN: Pastikan name textarea sesuai dengan di Controller (catatan_admin)
            const textarea = document.querySelector('#formVerifikasi textarea[name="catatan_admin"]');
            
            if(textarea) {
                textarea.value = (keteranganLama && keteranganLama !== 'null') ? keteranganLama : '';
            }
            
            // PERBAIKAN: URL harus sama dengan web.php (operator/permohonan/verifikasi/)
            // Bukan /admin/permohonan/verify/
            form.action = "/operator/permohonan/verifikasi/" + encryptedNoSurat; 
            
            var modalElement = document.getElementById('modalVerifikasi');
            var verifikasiModal = new bootstrap.Modal(modalElement);
            verifikasiModal.show();
        }

        // ==========================================
        // SCRIPT LAMA DI BAWAH INI
        // ==========================================

        if(document.getElementById('formAdvokat')) {
            document.getElementById('formAdvokat').addEventListener('submit', function(event) {
                event.preventDefault();
                let isValid = true;

                // 1. Validasi Nomor Surat (Max 30)
                const noSurat = document.getElementById('noSurat');
                const errNoSurat = document.getElementById('errNoSurat');
                if (noSurat.value.trim() === "" || noSurat.value.length > 30) {
                    errNoSurat.style.display = 'block';
                    isValid = false;
                } else {
                    errNoSurat.style.display = 'none';
                }

                // 2. Validasi Nama (Huruf saja, Max 30)
                const nama = document.getElementById('namaAdvokat');
                const errNama = document.getElementById('errNama');
                const nameRegex = /^[A-Za-z\s]+$/;
                if (!nameRegex.test(nama.value) || nama.value.length > 30) {
                    errNama.style.display = 'block';
                    isValid = false;
                } else {
                    errNama.style.display = 'none';
                }

                // 3. Validasi KTP (Harus 16 Digit)
                const ktp = document.getElementById('noKtp');
                const errKtp = document.getElementById('errKtp');
                if (ktp.value.length !== 16) {
                    errKtp.style.display = 'block';
                    isValid = false;
                } else {
                    errKtp.style.display = 'none';
                }

                // 4. Validasi Telp (10-12 Digit)
                const telp = document.getElementById('noTelp');
                const errTelp = document.getElementById('errTelp');
                if (telp.value.length < 10 || telp.value.length > 12) {
                    errTelp.style.display = 'block';
                    isValid = false;
                } else {
                    errTelp.style.display = 'none';
                }

                // 5. Validasi Kelengkapan (Alamat, Gender, Agama)
                const listField = ['alamat', 'gender', 'agama'];
                listField.forEach(id => {
                    const field = document.getElementById(id);
                    const error = document.getElementById('err' + id.charAt(0).toUpperCase() + id.slice(1));
                    if (field.value === "" || field.value === null) {
                        error.style.display = 'block';
                        isValid = false;
                    } else {
                        error.style.display = 'none';
                    }
                });

                if (isValid) {
                    alert("Data berhasil disimpan!");
                    location.reload();
                }
            });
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