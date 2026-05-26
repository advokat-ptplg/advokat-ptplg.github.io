<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>E-Advokat | Berita Acara</title>

    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">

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
                        </a>
                        <a class="nav-link {{ request()->is('operator/berita_acara*') ? 'active' : '' }}" href="{{ route('berita_acara') }}">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-calendar-check"></i></div>
                            Penyumpahan 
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
                                <li class="breadcrumb-item"><a href="permohonan" class="text-decoration-none">Home</a></li>
                                <li class="breadcrumb-item"><a href="berita_acara" class="text-decoration-none">Permohonan</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Berita Acara Penyumpahan</li>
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

                            <div class="mb-4">
                                <button type="button" class="btn btn-primary btn-sm text-white shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTglPenyumpahan">
                                    <i class="fa-solid fa-calendar-days me-1"></i> Tanggal Penyumpahan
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
                                            <th>Organisasi Advokat</th>
                                            <th>Identitas Calon Advokat</th>
                                            <th>Tgl Penyumpahan</th>
                                            <th>BA Penyumpahan</th>
                                            <th>Tahapan</th>
                                        </tr>
                                    </thead>
                                    <tbody style="vertical-align: top;">
                                        @forelse($datas->take(10) as $index => $d)
                                        <tr>
                                            <td class="text-center">
                                                <input type="checkbox" name="ids[]" value="{{ $d->id }}" class="form-check-input cb-child">
                                                <div class="mt-1 small text-muted">{{ $index + 1 }}</div>
                                            </td>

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
                                                <span class="fw-bold">Nomor Surat</span><br>{{ preg_replace('/\s\d{10}$/', '', $d->no_surat) }}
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
                                                @if($d->tgl_penyumpahan)
                                                    <div class="fw-bold text-primary">
                                                        {{ \Carbon\Carbon::parse($d->tgl_penyumpahan)->translatedFormat('d F Y') }}
                                                    </div>
                                                    <small class="text-muted">(Ditetapkan)</small>
                                                @else
                                                    <span class="badge rounded-pill border border-danger text-danger">Belum Diatur</span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                @if($d->file_ba)
                                                    <div class="btn-group" role="group">
                                                        <!-- Tombol Pemicu Modal Preview -->
                                                        <button type="button" class="btn btn-success btn-sm" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#previewBAModal{{ $d->id }}">
                                                            <i class="fas fa-eye"></i> Lihat BA
                                                        </button>
                                                        
                                                        <!-- Tombol Edit/Ganti Tetap Merujuk ke Modal Upload -->
                                                        <button type="button" class="btn btn-outline-secondary btn-sm" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#uploadModal{{ $d->id }}">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                    </div>
                                                @else
                                                    <button type="button" class="btn btn-primary btn-sm" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#uploadModal{{ $d->id }}">
                                                        <i class="fas fa-upload"></i> Upload BA
                                                    </button>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                @php
                                                    // Logika Sinkronisasi Otomatis: 
                                                    // Jika sudah ada Tgl Penyumpahan DAN File BA, paksa tampilkan status Selesai (3)
                                                    $displayStatus = $d->status_verifikasi;
                                                    if($d->tgl_penyumpahan && $d->file_ba) {
                                                        $displayStatus = 3;
                                                    }
                                                @endphp

                                                @if($displayStatus == 0)
                                                    <span class="badge bg-warning text-dark">Diproses</span>
                                                @elseif($displayStatus == 1)
                                                    <span class="badge bg-danger">Revisi</span>
                                                @elseif($displayStatus == 2)
                                                    <span class="badge bg-success">Valid</span>
                                                @elseif($displayStatus == 3)
                                                    <span class="badge bg-primary">Selesai</span>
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

    <!-- Modal Penetapan Tanggal Penyumpahan Massal -->
    <div class="modal fade" id="modalTglPenyumpahan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('ba.tetapkan_tgl') }}" method="POST" id="formMassal">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="fas fa-calendar-alt me-2"></i>Tetapkan Tgl Penyumpahan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Container untuk ID yang dipilih -->
                        <div id="selectedIdsContainer"></div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal Penyumpahan</label>
                            <input type="date" name="tgl_penyumpahan" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @foreach($datas as $d)
        <!-- Modal Upload BA -->
        <div class="modal fade" id="uploadModal{{ $d->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('ba.upload', $d->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Upload BA: {{ $d->nama_lengkap }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="file" name="file_ba" class="form-control" accept=".pdf" required>
                            <small class="text-danger">*Format PDF, Maks 2MB</small>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Preview BA -->
        <div class="modal fade" id="previewBAModal{{ $d->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title">Preview BA: {{ $d->nama_lengkap }}</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-0" style="height: 75vh;">
                        <iframe src="{{ asset('storage/' . $d->file_ba) }}" width="100%" height="100%"></iframe>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('formMassal').addEventListener('submit', function(e) {
            const container = document.getElementById('selectedIdsContainer');
            container.innerHTML = ''; 
            
            const selectedCheckboxes = document.querySelectorAll('.cb-child:checked');
            
            if (selectedCheckboxes.length === 0) {
                e.preventDefault();
                Swal.fire('Peringatan', 'Pilih minimal satu data terlebih dahulu!', 'warning');
                return;
            }

            // Tambahkan Konfirmasi sebelum submit
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Jadwal',
                text: `Anda akan menetapkan tanggal penyumpahan untuk ${selectedCheckboxes.length} data.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        didOpen: () => { Swal.showLoading(); }
                    });

                    selectedCheckboxes.forEach(cb => {
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'ids[]';
                        input.value = cb.value;
                        container.appendChild(input);
                    });
                    this.submit(); // Submit form asli
                }
            });
        });

        // Fitur Search Table
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            
            if (searchInput) {
                searchInput.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    // Pastikan ID di sini sama dengan ID di tag <table> Anda
                    const tableRows = document.querySelectorAll('table tbody tr');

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

        // Notifikasi SweetAlert2 untuk Session Flash Success/Error
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: "{{ session('error') }}",
                });
            @endif
        });

        function confirmLogout() {
            Swal.fire({
                title: 'Logout?',
                text: "Sesi Anda akan berakhir.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Logout'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            })
        }
    </script>
</body>

</html>