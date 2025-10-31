<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengumuman - Gereja HKBP Bengkalis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            margin: 0;
        }
        .topbar {
            background-color: #e6e6e6; padding: 15px 25px; font-weight: 600;
            display: flex; align-items: center; justify-content: space-between;
            position: fixed; width: 100%; top: 0; z-index: 10;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .topbar i { margin-right: 8px; color: #2c3e50; }
        .user-info { display: flex; align-items: center; gap: 10px; }
        .user-info img { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; }
        .sidebar {
            background-color: #7eb4ec; width: 240px; height: 100vh;
            position: fixed; top: 60px; left: 0; padding-top: 25px;
            box-shadow: 2px 0 6px rgba(0,0,0,0.05);
        }
        .sidebar h5 { color: #fff; text-align: center; margin-bottom: 30px; letter-spacing: 1px; }
        .sidebar a {
            display: flex; align-items: center; color: #ffffff;
            padding: 12px 25px; text-decoration: none;
            transition: all 0.3s ease; font-size: 15px;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #5da3e0;
            border-left: 4px solid #fff;
        }
        .sidebar a i { margin-right: 10px; font-size: 17px; }
        .main-content {
            margin-left: 240px;
            padding: 100px 30px 30px 30px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div>
            <i class="bi bi-geo-alt-fill"></i> GEREJA HKBP BENGKALIS
        </div>
        <div class="user-info">
            <span>Admin</span>
            <img src="https://ui-avatars.com/api/?name=Admin&background=0D8ABC&color=fff" alt="Admin">
        </div>
    </div>

    <div class="sidebar">
        <h5>Menu Admin</h5>
    
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="#">
            <i class="bi bi-people-fill"></i> Data Jemaat
        </a>
        <a href="{{ route('jadwal.index') }}" class="{{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-event"></i> Jadwal Ibadah
        </a>
        
        <a href="{{ route('pengumuman.index') }}" class="{{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i> Pengumuman
        </a>

        <a href="#"><i class="bi bi-wallet2"></i> Saldo Gereja</a>
        <a href="#"><i class="bi bi-hand-index-thumb"></i> Pengajuan Bantuan</a>
        
        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
           <i class="bi bi-box-arrow-right"></i> Logout
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
    </div>


    <div class="main-content">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Manajemen Pengumuman</h5>
                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#tambahModal">
                    <i class="bi bi-plus-circle"></i> Tambah Pengumuman
                </button>
            </div>
            <div class="card-body">
                
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Judul Pengumuman</th>
                                <th scope="col">Isi (Singkat)</th>
                                <th scope="col">Tanggal Publikasi</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengumuman as $item)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $item->judul }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($item->isi, 50, '...') }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_publikasi)->format('d-m-Y') }}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editModal"
                                            data-id="{{ $item->id }}"
                                            data-judul="{{ $item->judul }}"
                                            data-isi="{{ $item->isi }}"
                                            data-tanggal="{{ $item->tanggal_publikasi }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    
                                    <form action="{{ route('pengumuman.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada pengumuman.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="tambahModalLabel">Tambah Pengumuman Baru</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="{{ route('pengumuman.store') }}" method="POST">
            @csrf
            <div class="modal-body">
                <div class="mb-3">
                  <label for="judul" class="form-label">Judul Pengumuman</label>
                  <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" required>
                </div>
                <div class="mb-3">
                  <label for="isi" class="form-label">Isi Pengumuman</label>
                  <textarea class="form-control" id="isi" name="isi" rows="5" required>{{ old('isi') }}</textarea>
                </div>
                <div class="mb-3">
                  <label for="tanggal_publikasi" class="form-label">Tanggal Publikasi</label>
                  <input type="date" class="form-control" id="tanggal_publikasi" name="tanggal_publikasi" value="{{ old('tanggal_publikasi') }}" required>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="editModalLabel">Edit Pengumuman</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST">
              @csrf
              @method('PUT')
              <div class="modal-body">
                  <div class="mb-3">
                    <label for="edit_judul" class="form-label">Judul Pengumuman</label>
                    <input type="text" class="form-control" id="edit_judul" name="judul" required>
                  </div>
                  <div class="mb-3">
                    <label for="edit_isi" class="form-label">Isi Pengumuman</label>
                    <textarea class="form-control" id="edit_isi" name="isi" rows="5" required></textarea>
                  </div>
                  <div class="mb-3">
                    <label for="edit_tanggal_publikasi" class="form-label">Tanggal Publikasi</label>
                    <input type="date" class="form-control" id="edit_tanggal_publikasi" name="tanggal_publikasi" required>
                  </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Update</button>
              </div>
            </form>
          </div>
        </div>
      </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Script ini akan mengambil data dari tombol "Edit" 
        // dan memasukkannya ke dalam form modal edit
        const editModal = document.getElementById('editModal');
        if (editModal) {
            editModal.addEventListener('show.bs.modal', (event) => {
                // Tombol yang memicu modal
                const button = event.relatedTarget;
                
                // Ambil data dari atribut data-*
                const id = button.getAttribute('data-id');
                const judul = button.getAttribute('data-judul');
                const isi = button.getAttribute('data-isi');
                const tanggal = button.getAttribute('data-tanggal');
                
                // Cari form di dalam modal
                const form = editModal.querySelector('#editForm');
                
                // Set action form-nya (cth: /pengumuman/1)
                // Pastikan URL-nya benar, sesuaikan dengan prefix route Anda
                // Jika prefix Anda 'admin', maka URL-nya harus 'admin/pengumuman/id'
                form.action = `/admin/pengumuman/${id}`; 
                
                // Set value untuk setiap input di modal
                editModal.querySelector('#edit_judul').value = judul;
                editModal.querySelector('#edit_isi').value = isi;
                editModal.querySelector('#edit_tanggal_publikasi').value = tanggal;
            });
        }

        // Jika ada error validasi saat MENAMBAH, buka kembali modal tambah
        @if ($errors->any() && old('judul') !== null)
            var tambahModal = new bootstrap.Modal(document.getElementById('tambahModal'), {});
            tambahModal.show();
        @endif
    </script>
</body>
</html>