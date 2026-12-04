<x-app>
    <x-slot:title>{{ $title }}</x-slot>

    <div class="container py-3">

        {{-- HEADER --}}
        <div class="mb-4">
            <h2 class="fw-bold" style="color: #19365f;">
                Tambah Data Produksi
            </h2>

            <p class="text-secondary">
                Masukkan informasi produksi baru perusahaan.
            </p>
        </div>

        {{-- CARD FORM --}}
        <div class="card border-0 shadow-sm rounded-3">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0" style="color: #19365f;">
                    Informasi Produksi
                </h5>
            </div>

            <div class="card-body p-4">

                {{-- VALIDASI --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        Data belum berhasil disimpan.
                        Periksa kembali isian yang ditandai.
                    </div>
                @endif

                <form method="POST" action="{{ route('produksi.store') }}">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Kode produksi --}}
                        <div class="col-md-6 mb-3">
                            <label for="kode_produksi" class="form-label fw-semibold">
                                Kode produksi
                            </label>

                            <input type="text" class="form-control @error('kode_produksi') is-invalid @enderror"
                                id="kode_produksi" name="kode_produksi" placeholder="Contoh: #00001"
                                value="{{ old('kode_produksi', $produksi->kode_produksi) }}" maxlength="6">

                            @error('kode_produksi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Masukkan Kode produksi dengan maksimal 6 karakter.
                            </small>
                        </div>

                        {{-- Kode produk --}}
                        <div class="col-md-6 mb-3">
                            <label for="id_produk" class="form-label fw-semibold">
                                Kode produk
                            </label>

                            <select class="form-select @error('id_produk') is-invalid @enderror" id="id_produk"
                                name="id_produk">

                                <option value="" disabled @selected(old('id_produk') === null)>
                                    Pilih Produk
                                </option>

                                @foreach ($produks as $produk)
                                    <option value="{{ $produk->id_produk }}" @selected(old('id_produk', $produksi->id_produk) == $produk->id_produk)>
                                        {{ $produk->id_produk }} - {{ $produk->nama_produk }}
                                    </option> {{-- cara kejanya adalah oldnya aka memanggil dari model produk --}}
                                @endforeach

                            </select>

                            @error('id_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tanggal Produksi --}}
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_produksi" class="form-label fw-semibold">
                                Tanggal Produksi
                            </label>

                            <input type="date" class="form-control @error('tanggal_produksi') is-invalid @enderror"
                                id="tanggal_produksi" name="tanggal_produksi"
                                value="{{ old('tanggal_produksi', $produksi->tanggal_produksi) }}">

                            @error('tanggal_produksi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Jumlah Produksi --}}
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_produksi" class="form-label fw-semibold">
                                Jumlah Produksi
                            </label>

                            <input type="number" class="form-control @error('jumlah_produksi') is-invalid @enderror"
                                id="jumlah_produksi" name="jumlah_produksi" placeholder="Masukkan Jumlah Produksi"
                                value="{{ old('jumlah_produksi', $produksi->jumlah_produksi) }}" min="1">

                            @error('jumlah_produksi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Shift --}}
                        <div class="col-md-6 mb-3">
                            <label for="shift" class="form-label fw-semibold">
                                Shift Produksi
                            </label>

                            <select class="form-select @error('shift') is-invalid @enderror" id="shift"
                                name="shift">

                                <option value="" disabled @selected(old('shift') === null)>
                                    Pilih Shift
                                </option>

                                <option value="Pagi" @selected(old('shift', $produksi->shift) === 'Pagi')>
                                    Pagi
                                </option>

                                <option value="Siang" @selected(old('shift', $produksi->shift) === 'Siang')>
                                    Siang
                                </option>

                                <option value="Malam" @selected(old('shift', $produksi->shift) === 'Malam')>
                                    Malam
                                </option>

                            </select>

                            @error('shift')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label fw-semibold">
                                Status Produksi
                            </label>

                            <select class="form-select @error('status') is-invalid @enderror" id="status"
                                name="status">

                                <option value="" disabled @selected(old('status') === null)>
                                    Pilih Status Produksi
                                </option>

                                <option value="Direncanakan" @selected(old('status', $produksi->status) === 'Direncanakan')>
                                    Direncanakan
                                </option>

                                <option value="Sedang Berlangsung" @selected(old('status', $produksi->status) === 'Sedang Berlangsung')>
                                    Sedang Berlangsung
                                </option>

                                <option value="Selesai" @selected(old('status', $produksi->status) === 'Selesai')>
                                    Selesai
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Catatan Produksi --}}
                        <div class="col-md-6 mb-3">
                            <label for="catatan_produksi" class="form-label fw-semibold">
                                Catatan Produksi
                            </label>

                            <select class="form-select @error('catatan_produksi') is-invalid @enderror"
                                id="catatan_produksi" name="catatan_produksi">

                                <option value="" disabled @selected(old('catatan_produksi') === null)>
                                    Pilih Catatan Produksi
                                </option>

                                <option value="Produksi berjalan normal" @selected(old('catatan_produksi', $produksi->catatan_produksi) === 'Produksi berjalan normal')>
                                    Produksi berjalan normal
                                </option>

                                <option value="Terdapat keterlambatan produksi" @selected(old('catatan_produksi', $produksi->catatan_produksi) === 'Terdapat keterlambatan produksi')>
                                    Terdapat keterlambatan produksi
                                </option>

                                <option value="Mesin sedang dalam perawatan (maintenance)"
                                    @selected(old('catatan_produksi', $produksi->catatan_produksi) === 'Mesin sedang dalam perawatan (maintenance)')>
                                    Mesin sedang dalam perawatan (maintenance)
                                </option>

                            </select>

                            @error('catatan_produksi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        {{-- TOMBOL --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('produksi.index') }}" class="btn btn-secondary px-4">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary px-4">
                                Simpan Produksi
                            </button>

                        </div>

                    </div>
                </form>

            </div>
        </div>

    </div>
</x-app>
