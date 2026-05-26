<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>E-Advokat | CRUD Pengguna</title>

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
                        <a class="nav-link" href="dashboard">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-house-chimney"></i></div>
                            Home
                        </a>
                        <a class="nav-link" href="penyumpahan">
                            <div class="sb-nav-link-icon"><i class="fa-solid fa-copy"></i></div>
                            Permohonan
                        </a>
                        <a class="nav-link active" href="user">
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

                    <div class="d-flex flex-column align-items-end mt-4 mb-4">
                        <h1 class="h3"></h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb small">
                                <li class="breadcrumb-item"><a href="dashboard" class="text-decoration-none">Home</a></li>
                                <li class="breadcrumb-item"><a href="penyumpahan" class="text-decoration-none">Permohonan</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Master Pengguna</li>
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
                                <button type="button" class="btn btn-primary btn-sm text-white shadow-sm px-3" data-bs-toggle="modal" data-bs-target="#modalAddUser">
                                    <i class="fa-solid fa-user-plus"></i> Tambah Pengguna
                                </button>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3 small">
                                <div>
                                    Search: <input type="text" id="searchInput" class="form-control form-control-sm d-inline-block w-auto" placeholder="Cari data...">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="masterPengguna" class="table table-bordered table-hover align-middle small">
                                    <thead class="table-info text-center">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>No. Hp</th>
                                            <th>Role User</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody style="vertical-align: top;">
                                        @forelse($users->take(10) as $key => $user)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->username }}</td>
                                            <td>{{ $user->email ?? '-' }}</td>
                                            <td>{{ $user->hp ?? '-' }}</td>
                                            <td class="text-center">
                                                <span class="badge {{ $user->role == 'superadmin' ? 'bg-danger' : ($user->role == 'operator' ? 'bg-primary' : 'bg-success') }}">
                                                    {{ ucfirst($user->role) }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $user->is_active ? 'Aktif' : 'Non-Aktif' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" 
                                                        class="btn btn-warning btn-sm btn-edit" 
                                                        data-id="{{ $user->id }}"
                                                        data-name="{{ $user->name }}"
                                                        data-username="{{ $user->username }}"
                                                        data-email="{{ $user->email }}"
                                                        data-hp="{{ $user->hp }}"
                                                        data-role="{{ $user->role }}"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#modalEditUser">
                                                    <i class="fas fa-edit"></i> Edit Data
                                                </button>
                                                
                                                {{-- Tombol Disable/Enable sebagai pengganti Delete --}}
                                                <a href="{{ route('user.toggle', $user->id) }}" 
                                                class="btn btn-sm btn-toggle-status {{ $user->is_active ? 'btn-danger' : 'btn-success' }}">
                                                    <i class="fa {{ $user->is_active ? 'fa-ban' : 'fa-lock-open' }}"></i>
                                                    {{ $user->is_active ? 'Disable' : 'Enable' }}
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">Belum ada data pengguna.</td> </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 small">
                                <div>
                                    <p class="mb-0 text-muted">
                                        Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} entries
                                    </p>
                                </div>
                                <nav>
                                    <ul class="pagination pagination-sm mb-0">
                                        {{-- Tombol Previous --}}
                                        @if ($users->onFirstPage())
                                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                                        @else
                                            <li class="page-item"><a class="page-link" href="{{ $users->previousPageUrl() }}">Previous</a></li>
                                        @endif

                                        {{-- Angka Halaman --}}
                                        @foreach ($elements ?? $users->links()->elements as $element)
                                            @if (is_array($element))
                                                @foreach ($element as $page => $url)
                                                    @if ($page == $users->currentPage())
                                                        <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                                                    @else
                                                        <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                                    @endif
                                                @endforeach
                                            @endif
                                        @endforeach

                                        {{-- Tombol Next --}}
                                        @if ($users->hasMorePages())
                                            <li class="page-item"><a class="page-link" href="{{ $users->nextPageUrl() }}">Next</a></li>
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

    <div class="modal fade" id="modalAddUser" tabindex="-1" aria-labelledby="modalAddUserLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    @if ($errors->any())
                        Swal.fire({
                            icon: 'error',
                            title: 'Kesalahan Input!',
                            html: '{!! implode("<br>", $errors->all()) !!}'
                        });
                    @endif
                    <h5 class="modal-title" id="modalTambahDataLabel">Tambah Data Pengguna E-Advokat</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nama</label>
                                <input type="text" class="form-control form-control-sm" name="name" placeholder="Masukkan nama.." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Username</label>
                                <input type="text" class="form-control form-control-sm" name="username" placeholder="Masukkan username.." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Email</label>
                                <input type="email" class="form-control form-control-sm" name="email" placeholder="Masukkan email Anda.." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">No. Telp/WA</label>
                                <input type="text" class="form-control form-control-sm" name="hp" placeholder="08xxxx" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Role User</label>
                                <select class="form-select form-select-sm" name="role" required>
                                    <option value="" selected disabled>Pilih Role Pengguna..</option>
                                    <option value="operator">Operator (Petugas Verifikator)</option>
                                    <option value="user">Advokat (User Advokat)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Password</label>
                                <input type="password" class="form-control form-control-sm" name="password" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="btn btn-success btn-sm">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalEditUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Pengguna</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <!-- Form Action akan diisi lewat JS -->
                <form id="formEditUser" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Nama</label>
                                <input type="text" class="form-control form-control-sm" name="name" id="edit_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Username</label>
                                <input type="text" class="form-control form-control-sm" name="username" id="edit_username" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Email</label>
                                <input type="email" class="form-control form-control-sm" name="email" id="edit_email" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">No. Telp/WA</label>
                                <input type="text" class="form-control form-control-sm" name="hp" id="edit_hp" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Role User</label>
                                <select class="form-select form-select-sm" name="role" id="edit_role" required>
                                    <option value="operator">Operator (Petugas Verifikator)</option>
                                    <option value="user">Advokat (User Advokat)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Password (Kosongkan jika tidak ganti)</label>
                                <input type="password" class="form-control form-control-sm" name="password">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Edit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Opsional: Reset form saat modal ditutup
        const myModalEl = document.getElementById('modalAddUser') // Ganti dengan ID modal Anda
        myModalEl.addEventListener('hidden.bs.modal', function (event) {
            myModalEl.querySelector('form').reset();
        })
        // Sidebar Toggle
        window.addEventListener('DOMContentLoaded', event => {
            const sidebarToggle = document.body.querySelector('#sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-sidenav-toggled');
                });
            }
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

        // SweetAlert Notifications
        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}", timer: 2000, showConfirmButton: false });
        @endif

        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Gagal!', text: "{{ session('error') }}" });
        @endif

        // Gunakan script ini setelah JQuery dimuat
        $(document).ready(function() {
            $('.btn-edit').on('click', function() {
                // 1. Ambil data dari atribut tombol
                const id = $(this).data('id');
                const name = $(this).data('name');
                const username = $(this).data('username');
                const email = $(this).data('email');
                const hp = $(this).data('hp');
                const role = $(this).data('role');

                // 2. Isi ke dalam form modal edit
                $('#edit_name').val(name);
                $('#edit_username').val(username);
                $('#edit_email').val(email);
                $('#edit_hp').val(hp);
                $('#edit_role').val(role);

                // 3. Update Action Form secara dinamis
                let url = "{{ route('admin.user.update', ':id') }}";
                url = url.replace(':id', id); 
                
                $('#formEditUser').attr('action', url);
            });
        });

        // Logic untuk Konfirmasi Hapus
        function confirmDelete(id) {
            Swal.fire({
                title: 'Hapus Pengguna?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-form-${id}`).submit();
                }
            })
        }

        // Logout Confirmation
        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin mengakhiri sesi ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            })
        }
    </script>
</body>
</html>