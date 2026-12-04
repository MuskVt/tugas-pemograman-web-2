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

        .detail-label {
            color: #64748b;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .detail-value {
            color: #19365f;
            font-weight: 600;
            font-size: 16px;
        }

        .btn-back {
            background-color: #64748b;
            color: white;
        }

        .btn-back:hover {
            background-color: #475569;
            color: white;
        }

        .btn-edit {
            background-color: #1769d2;
            color: white;
        }

        .btn-edit:hover {
            background-color: #1255ad;
            color: white;
        }
    </style>

    <div class="container py-3">

        {{-- HEADER --}}
        <div class="employee-header">
            <h2 class="fw-bold mb-2">Detail Produksi</h2>
            <p class="mb-0">
                Informasi lengkap mengenai data produksi yang dipilih.
            </p>
        </div>

        {{-- DETAIL CARD --}}
        <div class="card employee-card">
            <div class="card-body p-4">

                <div class="row g-4">

                    {{-- KODE PRODUKSI --}}
                    <div class="col-md-6">
                        <div class="detail-label">Kode Produksi</div>
                        <div class="detail-value">
                            {{ $produksi->kode_produksi }}
                        </div>
                    </div>

                    {{-- NAMA PRODUK --}}
                    <div class="col-md-6">
                        <div class="detail-label">Nama Produk</div>
                        <div class="detail-value">
                            {{ $produksi->produk->nama_produk ?? '-' }}
                        </div>
                    </div>

                    {{-- KODE PRODUK --}}
                    <div class="col-md-6">
                        <div class="detail-label">Kode Produk</div>
                        <div class="detail-value">
                            {{ $produksi->kode_produk }}
                        </div>
                    </div>

                    {{-- TANGGAL PRODUKSI --}}
                    <div class="col-md-6">
                        <div class="detail-label">Tanggal Produksi</div>
                        <div class="detail-value">
                            {{ \Carbon\Carbon::parse($produksi->tanggal_produksi)->format('d-m-Y') }}
                        </div>
                    </div>

                    {{-- JUMLAH PRODUKSI --}}
                    <div class="col-md-6">
                        <div class="detail-label">Jumlah Produksi</div>
                        <div class="detail-value">
                            {{ number_format($produksi->jumlah_produksi, 0, ',', '.') }} Unit
                        </div>
                    </div>

                    {{-- SHIFT --}}
                    <div class="col-md-6">
                        <div class="detail-label">Shift Produksi</div>
                        <div class="detail-value">
                            {{ $produksi->shift }}
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-6">
                        <div class="detail-label">Status Produksi</div>
                        <div class="detail-value">
                            {{ $produksi->status }}
                        </div>
                    </div>

                    {{-- CATATAN --}}
                    <div class="col-md-6">
                        <div class="detail-label">Catatan Produksi</div>
                        <div class="detail-value">
                            {{ $produksi->catatan_produksi }}
                        </div>
                    </div>

                    {{-- TANGGAL DIBUAT --}}
                    <div class="col-md-6">
                        <div class="detail-label">Tanggal Ditambahkan</div>
                        <div class="detail-value">
                            {{ $produksi->created_at->format('d-m-Y H:i') }}
                        </div>
                    </div>

                    {{-- TERAKHIR DIPERBARUI --}}
                    <div class="col-md-6">
                        <div class="detail-label">Terakhir Diperbarui</div>
                        <div class="detail-value">
                            {{ $produksi->updated_at->format('d-m-Y H:i') }}
                        </div>
                    </div>

                </div>

                <hr class="my-4">

                {{-- TOMBOL KEMBALI DAN EDIT --}}
                <div class="d-flex justify-content-between">

                    <a href="{{ route('produksi.index') }}" class="btn btn-back">
                        Kembali
                    </a>

                    <a href="{{ route('produksi.edit', $produksi) }}" class="btn btn-edit">
                        Edit Produksi
                    </a>

                </div>

            </div>
        </div>

    </div>
</x-app>
