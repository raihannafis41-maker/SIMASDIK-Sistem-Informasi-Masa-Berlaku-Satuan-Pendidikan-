 @extends('layouts.appetugas')

 @section('title', 'Detail Permintaan Pelayanan')

 @section('content')
 <div class="container-fluid">

     {{-- Header --}}
     <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
         <div>
             <h4 class="fw-bold mb-1">Detail Permintaan Pelayanan</h4>
             <p class="text-muted mb-0">
                 Informasi lengkap permintaan pelayanan sekolah.
             </p>
         </div>

         <a href="{{ route('petugas.antrian.index') }}" class="btn btn-outline-secondary">
             <i class="bi bi-arrow-left me-1"></i>
             Kembali ke Antrian
         </a>
     </div>

     {{-- Informasi Permintaan --}}
     <div class="card border-0 shadow-sm mb-4">
         <div class="card-header bg-white py-3">
             <h5 class="fw-bold mb-0">
                 <i class="bi bi-clipboard-check me-2 text-primary"></i>
                 Informasi Permintaan
             </h5>
         </div>

         <div class="card-body">
             <div class="row g-4">

                 <div class="col-md-6">
                     <small class="text-muted d-block mb-1">Nomor Permintaan</small>
                     <div class="fw-semibold">
                         {{ $permintaan->nomorpermintaan ?? '-' }}
                     </div>
                 </div>

                 <div class="col-md-6">
                     <small class="text-muted d-block mb-1">Judul Permintaan</small>
                     <div class="fw-semibold">
                         {{ $permintaan->judul ?? '-' }}
                     </div>
                 </div>

                 <div class="col-md-6">
                     <small class="text-muted d-block mb-1">Prioritas</small>
                     @php
                     $warnaPrioritas = [
                     'mendesak' => 'danger',
                     'tinggi' => 'warning',
                     'normal' => 'primary',
                     ];

                     $warna = $warnaPrioritas[$permintaan->prioritas ?? ''] ?? 'secondary';
                     @endphp

                     <span class="badge bg-{{ $warna }}">
                         {{ ucfirst($permintaan->prioritas ?? 'Tidak diketahui') }}
                     </span>
                 </div>

                 <div class="col-md-6">
                     <small class="text-muted d-block mb-1">Status Permintaan</small>
                     <span class="badge bg-info text-dark">
                         {{ ucfirst(str_replace('_', ' ', $permintaan->statuspermintaan ?? '-')) }}
                     </span>
                 </div>

                 <div class="col-md-6">
                     <small class="text-muted d-block mb-1">Tanggal Permintaan</small>
                     <div>
                         {{ !empty($permintaan->dibuatpada) ? \Carbon\Carbon::parse($permintaan->dibuatpada)->translatedFormat('d F Y H:i') : '-' }}
                     </div>
                 </div>

                 @if(isset($permintaan->keterangan))
                 <div class="col-12">
                     <small class="text-muted d-block mb-1">Keterangan</small>
                     <div>{{ $permintaan->keterangan ?: '-' }}</div>
                 </div>
                 @endif

             </div>
         </div>
     </div>

     {{-- Informasi Sekolah --}}
     <div class="card border-0 shadow-sm mb-4">
         <div class="card-header bg-white py-3">
             <h5 class="fw-bold mb-0">
                 <i class="bi bi-building me-2 text-primary"></i>
                 Informasi Sekolah
             </h5>
         </div>

         <div class="card-body">
             <div class="row g-4">

                 <div class="col-md-6">
                     <small class="text-muted d-block mb-1">Nama Sekolah</small>
                     <div class="fw-semibold">
                         {{ $permintaan->namasekolah ?? '-' }}
                     </div>
                 </div>

                 <div class="col-md-6">
                     <small class="text-muted d-block mb-1">NPSN</small>
                     <div>{{ $permintaan->npsn ?? '-' }}</div>
                 </div>

                 <div class="col-12">
                     <small class="text-muted d-block mb-1">Alamat</small>
                     <div>{{ $permintaan->alamat ?? '-' }}</div>
                 </div>

                 <div class="col-md-4">
                     <small class="text-muted d-block mb-1">RT</small>
                     <div>{{ $permintaan->rt ?? '-' }}</div>
                 </div>

                 <div class="col-md-4">
                     <small class="text-muted d-block mb-1">RW</small>
                     <div>{{ $permintaan->rw ?? '-' }}</div>
                 </div>

                 <div class="col-md-4">
                     <small class="text-muted d-block mb-1">Kode Pos</small>
                     <div>{{ $permintaan->kodepos ?? '-' }}</div>
                 </div>

             </div>
         </div>
     </div>

     {{-- Riwayat Pelayanan --}}
     <div class="card border-0 shadow-sm">
         <div class="card-header bg-white py-3">
             <h5 class="fw-bold mb-0">
                 <i class="bi bi-clock-history me-2 text-primary"></i>
                 Riwayat Pelayanan
             </h5>
         </div>

         <div class="card-body">

             @forelse($riwayat as $item)
             <div class="d-flex gap-3 pb-3 mb-3 border-bottom">

                 <div class="text-primary fs-4">
                     <i class="bi bi-record-circle"></i>
                 </div>

                 <div class="flex-grow-1">
                     <div class="fw-semibold">
                         {{ $item->statusbaru ?? $item->status ?? 'Perubahan status pelayanan' }}
                     </div>

                     @if(isset($item->keterangan) && $item->keterangan)
                     <div class="text-muted small mt-1">
                         {{ $item->keterangan }}
                     </div>
                     @endif

                     <div class="text-muted small mt-1">
                         <i class="bi bi-person me-1"></i>
                         {{ $item->namauser ?? 'Sistem' }}

                         @if(!empty($item->dibuatpada))
                         <span class="mx-1">·</span>
                         <i class="bi bi-calendar3 me-1"></i>
                         {{ \Carbon\Carbon::parse($item->dibuatpada)->translatedFormat('d F Y H:i') }}
                         @endif
                     </div>
                 </div>

             </div>
             @empty
             <div class="text-center py-4">
                 <i class="bi bi-clock-history fs-1 text-muted"></i>
                 <p class="text-muted mt-2 mb-0">
                     Belum ada riwayat pelayanan.
                 </p>
             </div>
             @endforelse

         </div>
     </div>

 </div>
 @endsection