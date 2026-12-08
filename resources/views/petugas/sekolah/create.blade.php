 @extends('layouts.appetugas')

 @section('title', 'Tambah Sekolah')
 @section('page-heading', 'Tambah Data Sekolah')

 @section('content')
 <div class="container-fluid">

     <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
         <div>
             <h4 class="fw-bold mb-1">Tambah Data Sekolah</h4>
             <p class="text-muted mb-0">Lengkapi informasi satuan pendidikan berikut.</p>
         </div>

         <a href="{{ route('petugas.sekolah.index') }}" class="btn btn-outline-secondary">
             <i class="bi bi-arrow-left me-1"></i> Kembali
         </a>
     </div>

     @if ($errors->any())
     <div class="alert alert-danger alert-dismissible fade show" role="alert">
         <div class="fw-semibold mb-2">
             <i class="bi bi-exclamation-triangle me-1"></i>
             Terdapat kesalahan pada pengisian data:
         </div>
         <ul class="mb-0 ps-3">
             @foreach ($errors->all() as $error)
             <li>{{ $error }}</li>
             @endforeach
         </ul>
         <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
     </div>
     @endif

     <form action="{{ route('petugas.sekolah.store') }}" method="POST" enctype="multipart/form-data">
         @csrf

         <div class="card border-0 shadow-sm mb-4">
             <div class="card-header bg-white py-3">
                 <h6 class="fw-bold mb-0">
                     <i class="bi bi-building me-2 text-success"></i>Identitas Sekolah
                 </h6>
             </div>

             <div class="card-body">
                 <div class="row g-3">

                     <div class="col-md-6">
                         <label for="namasekolah" class="form-label fw-semibold">
                             Nama Sekolah <span class="text-danger">*</span>
                         </label>
                         <input
                             type="text"
                             name="namasekolah"
                             id="namasekolah"
                             class="form-control @error('namasekolah') is-invalid @enderror"
                             value="{{ old('namasekolah') }}"
                             placeholder="Masukkan nama sekolah"
                             required>
                         @error('namasekolah')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="npsn" class="form-label fw-semibold">NPSN</label>
                         <input
                             type="text"
                             name="npsn"
                             id="npsn"
                             class="form-control @error('npsn') is-invalid @enderror"
                             value="{{ old('npsn') }}"
                             maxlength="8"
                             inputmode="numeric"
                             placeholder="Masukkan 8 digit NPSN">
                         @error('npsn')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="idjenis" class="form-label fw-semibold">
                             Jenis Sekolah <span class="text-danger">*</span>
                         </label>
                         <select
                             name="idjenis"
                             id="idjenis"
                             class="form-select @error('idjenis') is-invalid @enderror"
                             required>
                             <option value="">-- Pilih Jenis Sekolah --</option>
                             @foreach ($jenisSekolah as $jenis)
                             <option value="{{ $jenis->idjenis }}"
                                 {{ old('idjenis') == $jenis->idjenis ? 'selected' : '' }}>
                                 {{ $jenis->namajenis }}
                             </option>
                             @endforeach
                         </select>
                         @error('idjenis')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="statussekolah" class="form-label fw-semibold">
                             Status Sekolah <span class="text-danger">*</span>
                         </label>
                         <select
                             name="statussekolah"
                             id="statussekolah"
                             class="form-select @error('statussekolah') is-invalid @enderror"
                             required>
                             <option value="">-- Pilih Status --</option>
                             <option value="negeri" {{ old('statussekolah') === 'negeri' ? 'selected' : '' }}>
                                 Negeri
                             </option>
                             <option value="swasta" {{ old('statussekolah') === 'swasta' ? 'selected' : '' }}>
                                 Swasta
                             </option>
                         </select>
                         @error('statussekolah')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="tahunberdiri" class="form-label fw-semibold">Tahun Berdiri</label>
                         <input
                             type="number"
                             name="tahunberdiri"
                             id="tahunberdiri"
                             class="form-control @error('tahunberdiri') is-invalid @enderror"
                             value="{{ old('tahunberdiri') }}"
                             min="1900"
                             max="{{ date('Y') }}"
                             placeholder="Contoh: 2015">
                         @error('tahunberdiri')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="penyelenggara" class="form-label fw-semibold">Penyelenggara</label>
                         <input
                             type="text"
                             name="penyelenggara"
                             id="penyelenggara"
                             class="form-control @error('penyelenggara') is-invalid @enderror"
                             value="{{ old('penyelenggara') }}"
                             placeholder="Nama yayasan atau penyelenggara">
                         @error('penyelenggara')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                 </div>
             </div>
         </div>

         <div class="card border-0 shadow-sm mb-4">
             <div class="card-header bg-white py-3">
                 <h6 class="fw-bold mb-0">
                     <i class="bi bi-geo-alt me-2 text-success"></i>Alamat dan Wilayah
                 </h6>
             </div>

             <div class="card-body">
                 <div class="row g-3">

                     <div class="col-12">
                         <label for="alamat" class="form-label fw-semibold">
                             Alamat Lengkap <span class="text-danger">*</span>
                         </label>
                         <textarea
                             name="alamat"
                             id="alamat"
                             rows="3"
                             class="form-control @error('alamat') is-invalid @enderror"
                             placeholder="Masukkan alamat lengkap sekolah"
                             required>{{ old('alamat') }}</textarea>
                         @error('alamat')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="iddesa" class="form-label fw-semibold">
                             Desa / Kelurahan <span class="text-danger">*</span>
                         </label>
                         <select
                             name="iddesa"
                             id="iddesa"
                             class="form-select @error('iddesa') is-invalid @enderror"
                             required>
                             <option value="">-- Pilih Desa --</option>
                             @foreach ($desa as $item)
                             <option value="{{ $item->iddesa }}"
                                 {{ old('iddesa') == $item->iddesa ? 'selected' : '' }}>
                                 {{ $item->namadesa }} — {{ $item->namakecamatan }}
                             </option>
                             @endforeach
                         </select>
                         @error('iddesa')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-2">
                         <label for="rt" class="form-label fw-semibold">RT</label>
                         <input
                             type="text"
                             name="rt"
                             id="rt"
                             class="form-control @error('rt') is-invalid @enderror"
                             value="{{ old('rt') }}"
                             placeholder="RT">
                         @error('rt')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-2">
                         <label for="rw" class="form-label fw-semibold">RW</label>
                         <input
                             type="text"
                             name="rw"
                             id="rw"
                             class="form-control @error('rw') is-invalid @enderror"
                             value="{{ old('rw') }}"
                             placeholder="RW">
                         @error('rw')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-2">
                         <label for="kodepos" class="form-label fw-semibold">Kode Pos</label>
                         <input
                             type="text"
                             name="kodepos"
                             id="kodepos"
                             class="form-control @error('kodepos') is-invalid @enderror"
                             value="{{ old('kodepos') }}"
                             maxlength="10"
                             placeholder="Kode pos">
                         @error('kodepos')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                 </div>
             </div>
         </div>

         <div class="card border-0 shadow-sm mb-4">
             <div class="card-header bg-white py-3">
                 <h6 class="fw-bold mb-0">
                     <i class="bi bi-pin-map me-2 text-success"></i>Informasi Lokasi
                 </h6>
             </div>

             <div class="card-body">
                 <div class="alert alert-info small">
                     <i class="bi bi-info-circle me-1"></i>
                     Koordinat dan informasi peta boleh dikosongkan jika lokasi belum ditemukan atau diverifikasi.
                 </div>

                 <div class="row g-3">

                     <div class="col-md-6">
                         <label for="latitude" class="form-label fw-semibold">Latitude</label>
                         <input
                             type="number"
                             step="any"
                             name="latitude"
                             id="latitude"
                             class="form-control @error('latitude') is-invalid @enderror"
                             value="{{ old('latitude') }}"
                             placeholder="Contoh: 4.123456">
                         @error('latitude')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="longitude" class="form-label fw-semibold">Longitude</label>
                         <input
                             type="number"
                             step="any"
                             name="longitude"
                             id="longitude"
                             class="form-control @error('longitude') is-invalid @enderror"
                             value="{{ old('longitude') }}"
                             placeholder="Contoh: 97.123456">
                         @error('longitude')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="placeid" class="form-label fw-semibold">Place ID</label>
                         <input
                             type="text"
                             name="placeid"
                             id="placeid"
                             class="form-control @error('placeid') is-invalid @enderror"
                             value="{{ old('placeid') }}"
                             placeholder="Place ID jika tersedia">
                         @error('placeid')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label for="sumberlokasi" class="form-label fw-semibold">Sumber Lokasi</label>
                         <input
                             type="text"
                             name="sumberlokasi"
                             id="sumberlokasi"
                             class="form-control @error('sumberlokasi') is-invalid @enderror"
                             value="{{ old('sumberlokasi') }}"
                             placeholder="Contoh: Google Maps">
                         @error('sumberlokasi')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                 </div>
             </div>
         </div>

         <div class="card border-0 shadow-sm mb-4">
             <div class="card-header bg-white py-3">
                 <h6 class="fw-bold mb-0">
                     <i class="bi bi-camera me-2 text-success"></i>Foto Sekolah
                 </h6>
             </div>

             <div class="card-body">
                 <label for="fotosekolah" class="form-label fw-semibold">Unggah Foto</label>
                 <input
                     type="file"
                     name="fotosekolah"
                     id="fotosekolah"
                     class="form-control @error('fotosekolah') is-invalid @enderror"
                     accept="image/*">
                 <div class="form-text">Format gambar yang didukung mengikuti validasi aplikasi. Maksimal 2 MB.</div>
                 @error('fotosekolah')
                 <div class="invalid-feedback">{{ $message }}</div>
                 @enderror
             </div>
         </div>

         <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">
             <a href="{{ route('petugas.sekolah.index') }}" class="btn btn-light border">
                 Batal
             </a>
             <button type="submit" class="btn btn-success">
                 <i class="bi bi-save me-1"></i> Simpan Data Sekolah
             </button>
         </div>

     </form>
 </div>
 @endsection