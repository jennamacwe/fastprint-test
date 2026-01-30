<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Produk</title>

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>

</head>
<body>

<div class="d-flex">
    {{-- SIDEBAR --}}
    <aside class="sidebar p-3 d-flex flex-column justify-content-between">
        <div>
            <h5 class="fw-bold mb-4">FastPrint</h5>

            <ul class="nav flex-column gap-1">
                <li class="nav-item">
                    <a href="/produk" class="nav-link active">
                        <i class="bi bi-box"></i> Daftar Produk
                    </a>
                </li>
            </ul>
        </div>

        {{-- akun (dummy) --}}
        <div class="border-top pt-3">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center"
                     style="width:40px;height:40px;">
                    JM
                </div>
                <div>
                    <div class="fw-semibold">Jennatul Macwe</div>
                    <small class="text-muted">jennatmc@gmail.com</small>
                </div>
            </div>

            <a href="#" class="text-danger d-block mt-3 text-decoration-none">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </aside>

    {{-- CONTENT --}}
    <main class="flex-grow-1 content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Daftar Produk</h4>

            {{-- <a href="/produk/create" class="btn btn-warning text-white">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </a> --}}
            <button class="btn btn-warning text-white" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg"></i> Tambah Produk
            </button>
        </div>

        {{-- flash message --}}
        @if(session('success'))
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <div class="toast align-items-center text-bg-success border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    {{-- <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button> --}}
                </div>
            </div>
        </div>

        <script>
            setTimeout(() => {
                const toastEl = document.querySelector('.toast');
                if (toastEl) {
                    const toast = bootstrap.Toast.getOrCreateInstance(toastEl);
                    toast.hide();
                }
            }, 3000);
        </script>
        @endif

        {{-- tabel produk --}}

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                    <table class="table align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th style="width:60px;">No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th style="width:120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produk as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $item->nama_produk }}</td>
                                    <td>{{ $item->kategori->nama_kategori }}</td>
                                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            {{-- <a href="/produk/{{ $item->id_produk }}/edit"
                                            class="btn btn-sm btn-warning btn-action text-white">
                                                <i class="bi bi-pencil"></i>
                                            </a> --}}
                                            <button
                                                class="btn btn-sm btn-warning btn-action text-white"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit"
                                                data-id="{{ $item->id_produk }}"
                                                data-nama="{{ $item->nama_produk }}"
                                                data-harga="{{ $item->harga }}"
                                                data-kategori="{{ $item->kategori_id }}"
                                                data-status="{{ $item->status_id }}"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </button>


                                            {{-- <a href="/produk/{{ $item->id_produk }}/delete"
                                            onclick="return confirm('Data yang dihapus tidak dapat dikembalikan. Yakin?')"
                                            class="btn btn-sm btn-outline-danger btn-action">
                                                <i class="bi bi-trash"></i>
                                            </a> --}}
                                            <button
                                                class="btn btn-sm btn-outline-danger btn-action"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus"
                                                data-id="{{ $item->id_produk }}"
                                                data-nama="{{ $item->nama_produk }}"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Tidak ada produk
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- MODAL TAMBAH PRODUK -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="/produk">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-select" required>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id_kategori }}">
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status_id" class="form-select" required>
                            @foreach($status as $s)
                                <option value="{{ $s->id_status }}">
                                    {{ $s->nama_status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-warning text-white">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT PRODUK -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" id="formEdit">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Edit Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" id="editNama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" id="editHarga" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" id="editKategori" class="form-select" required>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id_kategori }}">
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status_id" id="editStatus" class="form-select" required>
                            @foreach($status as $s)
                                <option value="{{ $s->id_status }}">
                                    {{ $s->nama_status }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-warning text-white">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- MODAL HAPUS PRODUK -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Hapus Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p class="mb-0">
                    Apakah kamu yakin ingin menghapus produk
                    <strong id="hapusNama"></strong>?
                </p>
                <small class="text-muted">
                    Data yang dihapus tidak dapat dikembalikan.
                </small>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Batal
                </button>

                <a href="#" id="btnHapus" class="btn btn-danger">
                    Ya, Hapus
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>