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
            <h2 class="fw-bold mb-2">Data Karyawan</h2>
            <p class="mb-0">
                Kelola dan pantau data karyawan perusahaan.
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
                        Daftar Karyawan
                    </h5>

                    {{--   TOMBOL CREATE --}}
                    <a href="{{ route('karyawan.create') }}" class="btn btn-add px-4">
                        + Tambah Karyawan
                    </a>
                </div>

                {{-- Tombol Pencarian --}}
                <div class="mb-3">
                    <input type="text" id="searchKaryawan" class="form-control"
                        placeholder="Cari nama, NIK, atau jabatan...">
                </div>

                {{-- TABLE --}}
                <div class="table-responsive">

                    <table class="table table-bordered table-hover mb-0" id="tableKaryawan">

                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>NIK</th>
                                <th>Nama Karyawan</th>
                                <th>Jenis Kelamin</th>
                                <th>Jabatan</th>
                                <th>Tanggal Gabung</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($karyawans as $karyawan)
                                <tr>
                                    <td class="text-center">
                                        {{ $karyawans->firstItem() + $loop->index }}
                                    </td>

                                    <td>{{ $karyawan->nik }}</td>
                                    <td class="fw-semibold">
                                        {{ $karyawan->name }}
                                    </td>

                                    <td>{{ $karyawan->kelamin }}</td>
                                    <td>{{ $karyawan->jabatan }}</td>
                                    <td>{{ $karyawan->tglgabung }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('karyawan.edit', $karyawan) }}"
                                            class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <form action="{{ route('karyawan.destroy', $karyawan) }}" method="POST"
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
                                        Belum ada data karyawan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
                {{-- PAGINATION --}}
                <div class="d-flex justify-content-between align-items-center mt-3">

                    <span class="text-secondary">
                        Menampilkan {{ $karyawans->count() }}
                        sampai {{ $karyawans->lastItem() ?? 0 }}
                        dari {{ $karyawans->total() }} karyawan
                    </span>

                    {{ $karyawans->links('pagination::bootstrap-5') }}

                </div>

                {{-- FOOTER TABEL YANG MENAMPILKAN TOTAL KARYAWAN --}}
                <div class="d-flex justify-content-between
                    align-items-center mt-3 flex-wrap gap-2">

                    <span class="text-secondary">
                        Total Karyawan:
                        <strong>{{ $karyawans->count() }}</strong>
                    </span>

                </div>

            </div>
        </div>

    </div>

    {{-- Fitur Pencarian --}}
    <script>
        document.getElementById('searchKaryawan')
            .addEventListener('keyup', function() {

                let keyword = this.value.toLowerCase();

                document.querySelectorAll('#tableKaryawan tbody tr')
                    .forEach(function(row) {

                        let content = row.textContent.toLowerCase();

                        row.style.display =
                            content.includes(keyword) ? '' : 'none';
                    });
            });
    </script>

</x-app>
