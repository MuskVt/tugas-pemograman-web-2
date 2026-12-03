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

        /* Pagination */
        .pagination .page-link {
            color: #19365f;
            border-color: #dee2e6;
            padding: 8px 14px;
        }

        .pagination .page-item.active .page-link {
            background-color: #19365f;
            border-color: #19365f;
            color: white;
        }

        .pagination .page-item .page-link:hover {
            background-color: #e9f0f8;
            color: #142b4f;
        }

        .pagination .page-item.disabled .page-link {
            color: #adb5bd;
            background-color: #f8f9fa;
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


                {{-- FITUR PENCARIAN DAN FILTER --}}
                <form action="{{ route('produk.index') }}" method="GET" class="mb-3">
                    <div class="d-flex align-items-center gap-2 flex-nowrap">

                        {{-- PENCARIAN NAMA / ID PRODUK --}}
                        <input type="text" name="search" class="form-control"
                            placeholder="Cari nama atau ID produk..." value="{{ request('search') }}"
                            style="flex: 2; min-width: 0;">

                        {{-- FILTER KATEGORI --}}
                        <select name="kategori" class="form-select" style="flex: 2; min-width: 0;">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoris as $kategori)
                                <option value="{{ $kategori }}"
                                    {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                    {{ $kategori }}
                                </option>
                            @endforeach
                        </select>

                        {{-- TOMBOL SEARCH --}}
                        <button type="submit" class="btn btn-success">
                            Search
                        </button>
                    </div>
                </form>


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
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>{{ $produk->id_produk }}</td>
                                    <td class="fw-semibold">
                                        {{ $produk->nama_produk }}
                                    </td>

                                    <td>{{ $produk->kategori }}</td>
                                    <td>{{ $produk->harga }}</td>
                                    <td class="text-center">

                                        {{-- TOMBOL DETAIL --}}
                                        <a href="{{ route('produk.show', $produk) }}" class="btn btn-info btn-sm">
                                            Detail
                                        </a>

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('produk.edit', $produk) }}" class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        {{-- Tombol Delete --}}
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

            </div>
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center mt-4 px-4 pb-3">

            {{-- NAVIGASI HALAMAN (KIRI) --}}
            <nav aria-label="Page navigation">
                <ul class="pagination mb-0">

                    {{-- PREVIOUS --}}
                    <li class="page-item {{ $produks->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $produks->previousPageUrl() ?? '#' }}">
                            &laquo;
                        </a>
                    </li>

                    {{-- NOMOR HALAMAN --}}
                    @foreach ($produks->getUrlRange(1, $produks->lastPage()) as $page => $url)
                        <li class="page-item {{ $produks->currentPage() == $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ $url }}">
                                {{ $page }}
                            </a>
                        </li>
                    @endforeach

                    {{-- NEXT --}}
                    <li class="page-item {{ !$produks->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $produks->nextPageUrl() ?? '#' }}">
                            &raquo;
                        </a>
                    </li>

                </ul>
            </nav>

            {{-- JUMLAH DATA (KANAN) --}}
            <div class="text-secondary small">
                Menampilkan
                {{ $produks->firstItem() ?? 0 }}
                sampai
                {{ $produks->lastItem() ?? 0 }}
                dari {{ $produks->total() }} data produk
            </div>
        </div>
    </div>
</x-app>
