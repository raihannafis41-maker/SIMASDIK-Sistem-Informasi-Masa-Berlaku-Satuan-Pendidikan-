 @extends('layouts.appetugas')

 @section('title', 'Antrian Pelayanan')

 @section('content')
 <div class="container-fluid">

     {{-- HEADER --}}
     <div class="mb-4">
         <h4 class="fw-bold mb-1">Antrian Pelayanan</h4>
         <p class="text-muted mb-0">
             Lihat permintaan pelayanan sekolah dan ambil tugas yang tersedia.
         </p>
     </div>

     {{-- NOTIFIKASI --}}
     @if (session('success'))
     <div class="alert alert-success alert-dismissible fade show" role="alert">
         <i class="bi bi-check-circle me-2"></i>
         {{ session('success') }}
         <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
     </div>
     @endif

     @if (session('error'))
     <div class="alert alert-danger alert-dismissible fade show" role="alert">
         <i class="bi bi-exclamation-circle me-2"></i>
         {{ session('error') }}
         <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
     </div>
     @endif

     {{-- VALIDASI --}}
     @if ($errors->any())
     <div class="alert alert-danger">
         <strong>Terjadi kesalahan:</strong>
         <ul class="mb-0 mt-2">
             @foreach ($errors->all() as $error)
             <li>{{ $error }}</li>
             @endforeach
         </ul>
     </div>
     @endif

     {{-- TUGAS AKTIF --}}
     @if ($tugasAktif)
     <div class="card border-0 shadow-sm mb-4">
         <div class="card-header bg-success text-white py-3">
             <h6 class="fw-bold mb-0">
                 <i class="bi bi-clipboard-check me-2"></i>
                 Tugas Pelayanan Aktif
             </h6>
         </div>

         <div class="card-body">
             <div class="d-flex flex-wrap justify-content-between gap-3">
                 <div>
                     <div class="fw-bold fs-5">
                         {{ $tugasAktif->judul }}
                     </div>

                     <div class="text-muted small mt-1">
                         {{ $tugasAktif->nomorpermintaan }}
                     </div>

                     <div class="mt-3">
                         <i class="bi bi-building me-2 text-success"></i>
                         {{ $tugasAktif->namasekolah }}
                     </div>

                     <div class="text-muted small mt-1">
                         <i class="bi bi-geo-alt me-2"></i>
                         {{ $tugasAktif->alamat ?: 'Alamat belum tersedia' }}
                     </div>
                 </div>

                 <div class="text-md-end">
                     <span class="badge bg-success">
                         Sedang Ditangani
                     </span>

                     <div class="small text-muted mt-2">
                         Diambil pada:
                         {{ $tugasAktif->diambilpada
                                ? \Carbon\Carbon::parse($tugasAktif->diambilpada)->format('d-m-Y H:i')
                                : '-' }}
                     </div>
                 </div>
             </div>
         </div>
     </div>
     @endif

     {{-- FILTER ANTRIAN --}}
     <div class="card border-0 shadow-sm mb-4">
         <div class="card-body">
             <form action="{{ route('petugas.antrian.index') }}" method="GET">
                 <div class="row g-3 align-items-end">

                     <div class="col-lg-6 col-md-12">
                         <label for="cari" class="form-label fw-semibold">
                             Cari Permintaan
                         </label>

                         <input
                             type="text"
                             name="cari"
                             id="cari"
                             class="form-control"
                             value="{{ request('cari') }}"
                             placeholder="Nomor permintaan, judul, atau nama sekolah...">
                     </div>

                     <div class="col-lg-4 col-md-8">
                         <label for="prioritas" class="form-label fw-semibold">
                             Prioritas
                         </label>

                         <select name="prioritas" id="prioritas" class="form-select">
                             <option value="">Semua Prioritas</option>
                             <option value="mendesak" @selected(request('prioritas')==='mendesak' )>
                                 Mendesak
                             </option>
                             <option value="tinggi" @selected(request('prioritas')==='tinggi' )>
                                 Tinggi
                             </option>
                             <option value="normal" @selected(request('prioritas')==='normal' )>
                                 Normal
                             </option>
                         </select>
                     </div>

                     <div class="col-lg-2 col-md-4 d-flex gap-2">
                         <button type="submit" class="btn btn-success flex-fill">
                             <i class="bi bi-search me-1"></i>
                             Cari
                         </button>

                         <a href="{{ route('petugas.antrian.index') }}"
                             class="btn btn-outline-secondary"
                             title="Reset filter">
                             <i class="bi bi-arrow-counterclockwise"></i>
                         </a>
                     </div>

                 </div>
             </form>
         </div>
     </div>

     {{-- DAFTAR ANTRIAN --}}
     <div class="card border-0 shadow-sm">

         <div class="card-header bg-white py-3">
             <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                 <h6 class="fw-bold mb-0">
                     <i class="bi bi-list-task text-success me-2"></i>
                     Permintaan Pelayanan Tersedia
                 </h6>

                 <span class="text-muted small">
                     Total: {{ $antrian->total() }} permintaan
                 </span>
             </div>
         </div>

         <div class="card-body p-0">
             <div class="table-responsive">
                 <table class="table table-hover align-middle mb-0">

                     <thead class="table-light">
                         <tr>
                             <th class="px-3">No.</th>
                             <th>Nomor Permintaan</th>
                             <th>Sekolah</th>
                             <th>Judul Permintaan</th>
                             <th>Prioritas</th>
                             <th>Tanggal Pengajuan</th>
                             <th class="text-center">Aksi</th>
                         </tr>
                     </thead>

                     <tbody>
                         @forelse ($antrian as $item)
                         @php
                         $prioritas = match ($item->prioritas) {
                         'mendesak' => ['Mendesak', 'danger'],
                         'tinggi' => ['Tinggi', 'warning'],
                         'normal' => ['Normal', 'primary'],
                         default => [
                         ucfirst(str_replace('_', ' ', $item->prioritas ?? '-')),
                         'secondary'
                         ],
                         };
                         @endphp

                         <tr>
                             <td class="px-3">
                                 {{ $antrian->firstItem() + $loop->index }}
                             </td>

                             <td class="fw-semibold">
                                 {{ $item->nomorpermintaan ?? '-' }}
                             </td>

                             <td>
                                 <div class="fw-semibold">
                                     {{ $item->namasekolah ?? '-' }}
                                 </div>

                                 <small class="text-muted">
                                     NPSN: {{ $item->npsn ?: '-' }}
                                 </small>
                             </td>

                             <td>
                                 {{ $item->judul ?? '-' }}
                             </td>

                             <td>
                                 <span class="badge bg-{{ $prioritas[1] }}">
                                     {{ $prioritas[0] }}
                                 </span>
                             </td>

                             <td>
                                 {{ $item->dibuatpada
                                        ? \Carbon\Carbon::parse($item->dibuatpada)->format('d-m-Y H:i')
                                        : '-' }}
                             </td>

                             <td>
                                 <div class="d-flex justify-content-center flex-wrap gap-2">

                                     <a href="{{ route('petugas.antrian.show', $item->idpermintaan) }}"
                                         class="btn btn-sm btn-outline-primary">
                                         <i class="bi bi-eye me-1"></i>
                                         Detail
                                     </a>

                                     @if (!$tugasAktif)
                                     <form action="{{ route('petugas.antrian.ambil', $item->idpermintaan) }}"
                                         method="POST"
                                         onsubmit="return confirm('Apakah kamu yakin ingin mengambil permintaan pelayanan ini?')">
                                         @csrf

                                         <button type="submit" class="btn btn-sm btn-success">
                                             <i class="bi bi-hand-index-thumb me-1"></i>
                                             Ambil
                                         </button>
                                     </form>
                                     @else
                                     <button type="button"
                                         class="btn btn-sm btn-secondary"
                                         disabled
                                         title="Selesaikan tugas aktif terlebih dahulu">
                                         <i class="bi bi-lock me-1"></i>
                                         Tidak Tersedia
                                     </button>
                                     @endif

                                 </div>
                             </td>
                         </tr>

                         @empty
                         <tr>
                             <td colspan="7" class="text-center py-5">
                                 <i class="bi bi-inbox fs-1 text-muted"></i>

                                 <p class="fw-semibold mt-2 mb-1">
                                     Belum Ada Antrian Pelayanan
                                 </p>

                                 <p class="text-muted small mb-0">
                                     Saat ini belum ada permintaan pelayanan yang menunggu penanganan.
                                 </p>
                             </td>
                         </tr>
                         @endforelse
                     </tbody>

                 </table>
             </div>
         </div>

         {{-- PAGINATION --}}
         @if ($antrian->hasPages())
         <div class="card-footer bg-white">
             <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                 <small class="text-muted">
                     Menampilkan {{ $antrian->firstItem() }}–{{ $antrian->lastItem() }}
                     dari {{ $antrian->total() }} permintaan
                 </small>

                 {{ $antrian->withQueryString()->links() }}

             </div>
         </div>
         @endif

     </div>

 </div>
 @endsection