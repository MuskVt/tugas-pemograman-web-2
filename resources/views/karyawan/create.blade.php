<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    <div class="container py-3">

        {{-- HEADER --}}
        <div class="mb-4">
            <h2 class="fw-bold" style="color: #19365f;">
                Tambah Data Karyawan
            </h2>

            <p class="text-secondary">
                Masukkan informasi karyawan baru perusahaan.
            </p>
        </div>

        {{-- CARD FORM --}}
        <div class="card border-0 shadow-sm rounded-3">

            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0" style="color: #19365f;">
                    Informasi Karyawan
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

                <form method="POST" action="{{ route('karyawan.store') }}">
                    @csrf

                    <div class="row">

                        {{-- NAMA --}}
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-semibold">
                                Nama Karyawan
                            </label>

                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                id="name" name="name" placeholder="Masukkan nama karyawan"
                                value="{{ old('name') }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- NIK --}}
                        <div class="col-md-6 mb-3">
                            <label for="nik" class="form-label fw-semibold">
                                NIK
                            </label>

                            <input type="text" class="form-control @error('nik') is-invalid @enderror" id="nik"
                                name="nik" placeholder="Masukkan NIK karyawan" value="{{ old('nik') }}">

                            @error('nik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- JENIS KELAMIN --}}
                        <div class="col-md-6 mb-3">
                            <label for="kelamin" class="form-label fw-semibold">
                                Jenis Kelamin
                            </label>

                            <select class="form-select @error('kelamin') is-invalid @enderror" id="kelamin"
                                name="kelamin">

                                <option value="" disabled @selected(old('kelamin') === null)>
                                    Pilih Jenis Kelamin
                                </option>

                                <option value="laki-laki" @selected(old('kelamin') === 'laki-laki')>
                                    Laki-Laki
                                </option>

                                <option value="perempuan" @selected(old('kelamin') === 'perempuan')>
                                    Perempuan
                                </option>
                            </select>

                            @error('kelamin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- JABATAN --}}
                        <div class="col-md-6 mb-3">
                            <label for="jabatan" class="form-label fw-semibold">
                                Jabatan
                            </label>

                            <select class="form-select @error('jabatan') is-invalid @enderror" id="jabatan"
                                name="jabatan">

                                <option value="" disabled @selected(old('jabatan') === null)>
                                    Pilih Jabatan
                                </option>

                                <option value="Manejer Produksi" @selected(old('jabatan') === 'Manejer Produksi')>
                                    Manajer Produksi
                                </option>

                                <option value="Kepala Pabrik" @selected(old('jabatan') === 'Kepala Pabrik')>
                                    Kepala Pabrik
                                </option>

                                <option value="Kepala Gudang" @selected(old('jabatan') === 'Kepala Gudang')>
                                    Kepala Gudang
                                </option>

                                <option value="Pekerja Produksi" @selected(old('jabatan') === 'Pekerja Produksi')>
                                    Pekerja Produksi
                                </option>

                                <option value="Pekerja Gudang" @selected(old('jabatan') === 'Pekerja Gudang')>
                                    Pekerja Gudang
                                </option>
                            </select>

                            @error('jabatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- TANGGAL BERGABUNG --}}
                        <div class="col-md-6 mb-4">
                            <label for="tglgabung" class="form-label fw-semibold">
                                Tanggal Bergabung
                            </label>

                            <input type="date" class="form-control @error('tglgabung') is-invalid @enderror"
                                id="tglgabung" name="tglgabung" value="{{ old('tglgabung') }}">

                            @error('tglgabung')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <hr>

                    {{-- TOMBOL --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('karyawan.index') }}" class="btn btn-secondary px-4">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            Simpan Karyawan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

</x-app>
