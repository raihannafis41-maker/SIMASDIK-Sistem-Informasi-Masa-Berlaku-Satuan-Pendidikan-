 @extends('layouts.appetugas')

 @section('title', 'Edit Kepala Sekolah')

 @section('content')
 <div class="container-fluid">

     <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
         <div>
             <h4 class="fw-bold mb-1">Edit Data Kepala Sekolah</h4>
             <p class="text-muted mb-0">Perbarui informasi kepala sekolah.</p>
         </div>

         <a href="{{ route('petugas.kepalasekolah.show', $kepala->idkepala) }}"
             class="btn btn-outline-secondary">
             <i class="bi bi-arrow-left me-1"></i> Kembali
         </a>
     </div>

     @if ($errors->any())
     <div class="alert alert-danger">
         <div class="fw-semibold mb-1">Periksa kembali data yang dimasukkan:</div>
         <ul class="mb-0">
             @foreach ($errors->all() as $error)
             <li>{{ $error }}</li>
             @endforeach
         </ul>
     </div>
     @endif

     <div class="card border-0 shadow-sm">
         <div class="card-header bg-white py-3">
             <h6 class="fw-bold mb-0">Informasi Kepala Sekolah</h6>
         </div>

         <div class="card-body">
             <form action="{{ route('petugas.kepalasekolah.update', $kepala->idkepala) }}"
                 method="POST">
                 @csrf
                 @method('PUT')

                 <div class="row g-3">

                     <div class="col-md-6">
                         <label class="form-label fw-semibold">Nama Lengkap</label>
                         <input type="text"
                             name="nama"
                             class="form-control @error('nama') is-invalid @enderror"
                             value="{{ old('nama', $kepala->nama) }}"
                             maxlength="150"
                             required>
                         @error('nama')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label class="form-label fw-semibold">NIK</label>
                         <input type="text"
                             name="nik"
                             class="form-control @error('nik') is-invalid @enderror"
                             value="{{ old('nik', $kepala->nik) }}"
                             maxlength="16"
                             inputmode="numeric">
                         @error('nik')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                         <small class="text-muted">Opsional, isi 16 digit jika tersedia.</small>
                     </div>

                     <div class="col-md-6">
                         <label class="form-label fw-semibold">Nomor HP</label>
                         <input type="text"
                             name="nohp"
                             class="form-control @error('nohp') is-invalid @enderror"
                             value="{{ old('nohp', $kepala->nohp) }}"
                             maxlength="20">
                         @error('nohp')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label class="form-label fw-semibold">Nomor WhatsApp</label>
                         <input type="text"
                             name="whatsapp"
                             class="form-control @error('whatsapp') is-invalid @enderror"
                             value="{{ old('whatsapp', $kepala->whatsapp) }}"
                             maxlength="20">
                         @error('whatsapp')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                         <small class="text-muted">Wajib diisi jika menyetujui notifikasi WhatsApp.</small>
                     </div>

                     <div class="col-md-6">
                         <label class="form-label fw-semibold">Email</label>
                         <input type="email"
                             name="email"
                             class="form-control @error('email') is-invalid @enderror"
                             value="{{ old('email', $kepala->email) }}"
                             maxlength="150">
                         @error('email')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                     <div class="col-md-6">
                         <label class="form-label fw-semibold">Persetujuan Notifikasi WhatsApp</label>

                         <select name="persetujuanwhatsapp"
                             class="form-select @error('persetujuanwhatsapp') is-invalid @enderror"
                             required>
                             <option value="1"
                                 {{ old('persetujuanwhatsapp', (string) $kepala->persetujuanwhatsapp) == '1' ? 'selected' : '' }}>
                                 Menyetujui
                             </option>
                             <option value="0"
                                 {{ old('persetujuanwhatsapp', (string) $kepala->persetujuanwhatsapp) == '0' ? 'selected' : '' }}>
                                 Tidak Menyetujui
                             </option>
                         </select>

                         @error('persetujuanwhatsapp')
                         <div class="invalid-feedback">{{ $message }}</div>
                         @enderror
                     </div>

                 </div>

                 <hr class="my-4">

                 <div class="d-flex justify-content-end gap-2">
                     <a href="{{ route('petugas.kepalasekolah.show', $kepala->idkepala) }}"
                         class="btn btn-light border">
                         Batal
                     </a>

                     <button type="submit" class="btn btn-success">
                         <i class="bi bi-save me-1"></i> Simpan Perubahan
                     </button>
                 </div>

             </form>
         </div>
     </div>

 </div>
 @endsection