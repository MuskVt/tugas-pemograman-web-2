```blade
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
            <h2 class="fw-bold mb-2">Data Produksi</h2>
            <p class="mb-0">
                Kelola dan pantau data produksi perusahaan.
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
                        Daftar Produksi
                    </h5>

                    {{-- TOMBOL CREATE --}}
                    <a href="{{ route('produksi.create') }}" class="btn btn-add px-4">
                        + Tambah Produksi
                    </a>
                </div>

                {{-- TABLE --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0" id="tableProduksi">

                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>ID Produksi</th>
                                <th>ID Produk</th>
                                <th>Tanggal Produksi</th>
                                <th>Jumlah Produksi</th>
                                <th>Shift</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($produksis as $produksi)
                                <tr>
                                    <td class="text-center">
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>{{ $produksi->id_produksi }}</td>
                                    <td class="fw-semibold">
                                        {{ $produksi->produk->id_produk ?? '-' }}
                                    </td>
                                    <td>
                                        {{ $produksi->tanggal_produksi }}
                                    </td>
                                    <td>
                                        {{ number_format($produksi->jumlah_produksi, 0, ',', '.') }}
                                    </td>
                                    <td>{{ $produksi->shift }}</td>
                                    <td>{{ $produksi->status }}</td>
                                    <td>{{ $produksi->catatan_produksi ?? '-' }}</td>
                                    <td class="text-center">

                                        {{-- TOMBOL DETAIL --}}
                                        <a href="{{ route('produksi.show', $produksi) }}" class="btn btn-info btn-sm">
                                            Detail
                                        </a>

                                        {{-- TOMBOL EDIT --}}
                                        <a href="{{ route('produksi.edit', $produksi) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        {{-- TOMBOL DELETE --}}
                                        <form action="{{ route('produksi.destroy', $produksi) }}" method="POST"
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
                                    <td colspan="9" class="text-center text-secondary py-4">
                                        Belum ada data produksi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>
</x-app>
```
