<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <style>
        body {
            background-color: #f1f5f9;
        }

        .employee-header {
            background: linear-gradient(120deg, #142b4f, #24548b);
            color: white;
            padding: 35px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .employee-card {
            background: white;
            border: none;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .table thead th {
            background-color: #19365f;
            color: white;
            padding: 15px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 13px 15px;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f1f6fc;
        }

        .btn-add {
            background-color: #1769d2;
            color: white;
        }

        .btn-add:hover {
            background-color: #1254aa;
            color: white;
        }
    </style>

    <div class="container-fluid py-4">

        {{-- HEADER --}}
        <div class="employee-header">
            <h2 class="fw-bold mb-2">Data Produk</h2>
            <p class="mb-0">
                Kelola dan pantau data produk perusahaan.
            </p>
        </div>

        {{-- NOTIFIKASI --}}
        @session('success')
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endsession

        {{-- CARD TABEL --}}
        <div class="card employee-card">

            <div class="card-body p-4">

                {{-- JUDUL --}}
                <div class="d-flex justify-content-between
                    align-items-center flex-wrap gap-3 mb-4">
                    <h5 class="fw-bold mb-0" style="color: #19365f;">
                        Daftar Produk
                    </h5>

                    {{--   TOMBOL CREATE --}}
                    <a href="{{ route('produk.create') }}" class="btn btn-add px-4">
                        + Tambah Produk
                    </a>
                </div>

                {{-- Tombol Pencarian --}}
                <div class="mb-3">
                    <input type="text" id="searchProduk" class="form-control"
                        placeholder="Cari nama produk, atau harga...">
                </div>

                {{-- TABLE --}}
                <div class="table-responsive">

                    <table class="table table-bordered table-hover mb-0" id="tableProduk">

                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>ID Produk</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($produks as $produk)
                                <tr>
                                    <td class="text-center">
                                        {{ $produks->firstItem() + $loop->index }}
                                    </td>

                                    <td>{{ $produk->id_produk }}</td>
                                    <td class="fw-semibold">
                                        {{ $produk->nama_produk }}
                                    </td>

                                    <td>{{ $produk->kategori }}</td>
                                    <td>{{ $produk->harga }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('produk.edit', $produk) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('produk.destroy', $produk) }}" method="POST"
                                            class="d-inline">

                                            @method('DELETE')
                                            @csrf

                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Anda yakin ingin menghapus data ini?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary py-4">
                                        Belum ada data produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
                {{-- PAGINATION --}}
                <div class="d-flex justify-content-between align-items-center mt-3">

                    <span class="text-secondary">
                        Menampilkan {{ $produks->count() }}
                        sampai {{ $produks->lastItem() ?? 0 }}
                        dari {{ $produks->total() }} produk
                    </span>

                    {{ $produks->links('pagination::bootstrap-5') }}

                </div>

                {{-- FOOTER TABEL YANG MENAMPILKAN TOTAL PRODUK --}}
                <div class="d-flex justify-content-between
                    align-items-center mt-3 flex-wrap gap-2">

                    <span class="text-secondary">
                        Total Produk:
                        <strong>{{ $produks->count() }}</strong>
                    </span>

                </div>

            </div>
        </div>

    </div>

    {{-- Fitur Pencarian --}}
    <script>
        document.getElementById('searchProduk')
            .addEventListener('keyup', function() {

                let keyword = this.value.toLowerCase();

                document.querySelectorAll('#tableProduk tbody tr')
                    .forEach(function(row) {

                        let content = row.textContent.toLowerCase();

                        row.style.display =
                            content.includes(keyword) ? '' : 'none';
                    });
            });
    </script>

</x-app>
