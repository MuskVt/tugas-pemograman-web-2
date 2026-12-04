<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="container py-3">

        {{-- HEADER --}}
        <div class="mb-4">
            <h2 class="fw-bold" style="color: #19365f;">Edit Data Karyawan</h2>
            <p class="text-secondary">
                Perbarui informasi Produk Perusahaan.
            </p>
        </div>

        {{-- CARD FORM --}}
        <div class="card border-0 shadow-sm rounded-3">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0" style="color: #19365f;">
                    Informasi Produk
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

                {{-- Form Edit --}}
                <form method="POST" action="{{ route('produk.update', $produk) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">

                        {{-- Nama Produk --}}
                        <div class="col-md-6 mb-3">
                            <label for="nama_produk" class="form-label fw-semibold">
                                Nama Produk
                            </label>

                            <input type="text" class="form-control @error('nama_produk') is-invalid @enderror"
                                id="nama_produk" name="nama_produk" placeholder="Masukkan Nama Produk"
                                value="{{ old('nama_produk', $produk->nama_produk) }}">

                            @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Kode Produk --}}
                        <div class="col-md-6 mb-3">
                            <label for="kode_produk" class="form-label fw-semibold">
                                Kode Produk
                            </label>

                            <input type="text" class="form-control @error('kode_produk') is-invalid @enderror"
                                id="kode_produk" name="kode_produk" placeholder="Contoh: P001"
                                value="{{ old('kode_produk', $produk->kode_produk) }}" pattern="P[0-9]{3}"
                                maxlength="4" title="Kode Produk harus diawali P dan diikuti 3 angka">

                            @error('kode_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="text-muted">
                                Format ID: P diikuti 3 angka (contoh: P001).
                            </small>
                        </div>

                        {{-- Kategori Barang --}}
                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label fw-semibold">
                                Kategori Barang
                            </label>

                            <select class="form-select @error('kategori') is-invalid @enderror" id="kategori"
                                name="kategori">

                                <option value="" disabled @selected(old('kategori') === null)>
                                    Pilih Kategori Barang
                                </option>

                                <option value="Makanan" @selected(old('kategori', $produk->kategori) === 'Makanan')>
                                    Makanan
                                </option>

                                <option value="Minuman" @selected(old('kategori', $produk->kategori) === 'Minuman')>
                                    Minuman
                                </option>

                                <option value="Perawatan Tubuh" @selected(old('kategori', $produk->kategori) === 'Perawatan Tubuh')>
                                    Perawatan Tubuh
                                </option>

                                <option value="Bahan Pokok" @selected(old('kategori', $produk->kategori) === 'Bahan Pokok')>
                                    Bahan Pokok
                                </option>
                            </select>

                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Harga Produk --}}
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label fw-semibold">
                                Harga Produk
                            </label>

                            <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                id="harga" name="harga" placeholder="Masukkan Harga Produk"
                                value="{{ old('harga', $produk->harga) }}" min="1">

                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        {{-- TOMBOL --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('produk.index') }}" class="btn btn-secondary px-4">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary px-4">
                                Simpan Produk
                            </button>

                        </div>

                </form>

            </div>
        </div>

    </div>

</x-app>
