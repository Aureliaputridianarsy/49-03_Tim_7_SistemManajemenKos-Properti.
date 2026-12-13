@extends('layouts.public')
@section('title', 'Beranda')

@section('content')
{{-- Hero Landing Page --}}
<section class="hero-banner shadow-sm">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="hero-badge">
                <i class="bi bi-building-check"></i> Sistem Manajemen Kos &amp; Properti &bull; Kelompok 7
            </span>
            <h1 class="fw-bold display-6 mb-3">Hunian Kos Nyaman, Terkelola Rapi &amp; Transparan</h1>
            <p class="mb-4" style="color: #cbd5e1; max-width: 620px;">
                Temukan pilihan kamar kos sesuai kebutuhan Anda lengkap dengan informasi tipe, ukuran,
                fasilitas, serta harga sewa bulanan. Pengelola dan staf dapat masuk ke dashboard untuk
                mengelola kamar, penghuni, housekeeper, dan inventaris aset.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="#daftar-kamar" class="btn btn-light fw-semibold px-4" style="border-radius: 10px; color: #0f766e;">
                    <i class="bi bi-door-open me-1"></i> Lihat Pilihan Kamar
                </a>
                <a href="{{ route('kamar.detail') }}" class="btn btn-outline-light fw-semibold px-4" style="border-radius: 10px;">
                    <i class="bi bi-card-list me-1"></i> Detail Fasilitas
                </a>
                @auth
                    <a href="{{ route('inventaris.index') }}" class="btn btn-warning fw-semibold px-4" style="border-radius: 10px;">
                        <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-warning fw-semibold px-4" style="border-radius: 10px;">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login Pengelola / Penghuni
                    </a>
                @endauth
            </div>
        </div>
        <div class="col-lg-4 d-none d-lg-block">
            <div class="p-4 rounded-4" style="background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18);">
                <div class="small text-uppercase fw-semibold mb-2" style="color: #99f6e4; letter-spacing: .06em;">Ringkasan Properti</div>
                <div class="d-flex justify-content-between py-2 border-bottom border-light border-opacity-10">
                    <span>Tipe Kamar Tersedia</span>
                    <strong>{{ $kamar->count() }} Pilihan</strong>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom border-light border-opacity-10">
                    <span>Harga Mulai Dari</span>
                    <strong>
                        @if($kamar->count() > 0)
                            Rp{{ number_format($kamar->min('harga'), 0, ',', '.') }}/bln
                        @else
                            -
                        @endif
                    </strong>
                </div>
                <div class="d-flex justify-content-between pt-2">
                    <span>Modul Terintegrasi</span>
                    <strong>4 Modul</strong>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Showcase Kartu Kamar --}}
<section id="daftar-kamar" class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-1">Pilihan Kamar Kos</h3>
            <div class="text-secondary">Informasi tipe, ukuran, fasilitas, dan tarif sewa per bulan.</div>
        </div>
        <a href="{{ route('kamar.detail') }}" class="btn btn-brand">
            <i class="bi bi-card-list me-1"></i> Selengkapnya
        </a>
    </div>

    <div class="row g-4">
        @forelse ($kamar as $k)
            <div class="col-md-6">
                <div class="card-clean h-100 d-flex flex-column shadow-sm overflow-hidden">
                    @if ($k->gambar)
                        <img src="{{ asset('img/' . rawurlencode($k->gambar)) }}"
                             alt="Gambar {{ $k->nama_kamar }}"
                             class="room-card-img">
                    @endif
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <h4 class="fw-bold mb-1">{{ $k->nama_kamar }}</h4>
                                <div class="small text-secondary">
                                    <i class="bi bi-arrows-fullscreen me-1"></i> Ukuran {{ $k->ukuran }}
                                </div>
                            </div>
                            <span class="pill">{{ $k->tipe }}</span>
                        </div>

                        <div class="small fw-semibold text-secondary mt-2 mb-1">Fasilitas:</div>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($k->daftar_fasilitas as $f)
                                <span class="badge bg-light text-dark border fw-normal">{{ $f }}</span>
                            @endforeach
                        </div>

                        <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small text-secondary">Harga Sewa</div>
                                <div class="fw-bold fs-5" style="color: var(--brand);">{{ $k->harga_rupiah }} <span class="fs-6 fw-normal text-secondary">/ bulan</span></div>
                            </div>
                            <a href="{{ route('kamar.detail') }}" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 9px;">
                                Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card-clean p-5 text-center text-secondary">
                    <i class="bi bi-door-closed fs-1 d-block mb-2 opacity-50"></i>
                    Belum ada data kamar yang tersedia.
                </div>
            </div>
        @endforelse
    </div>
</section>

{{-- Tabel Ringkasan Daftar Kamar --}}
<section>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Daftar Kamar</h4>
    </div>
    <div class="card-clean">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Kamar</th>
                        <th>Tipe</th>
                        <th>Ukuran</th>
                        <th>Harga / Bulan</th>
                        <th>Fasilitas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kamar as $k)
                        <tr>
                            <td class="fw-semibold">{{ $k->nama_kamar }}</td>
                            <td><span class="pill">{{ $k->tipe }}</span></td>
                            <td>{{ $k->ukuran }}</td>
                            <td class="fw-semibold">{{ $k->harga_rupiah }}</td>
                            <td>{{ $k->fasilitas }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">Belum ada data kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
