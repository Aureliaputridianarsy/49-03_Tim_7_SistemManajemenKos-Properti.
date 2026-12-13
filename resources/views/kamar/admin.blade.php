@extends('layouts.app')
@section('title', 'Master Kamar')
@section('breadcrumb', 'Master Kamar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Master Kamar</h3>
        <div class="text-secondary">Kelola tipe, ukuran, harga sewa, dan fasilitas kamar.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-eye me-1"></i> Lihat Halaman Utama
        </a>
        <a href="{{ route('kamar.create') }}" class="btn btn-brand">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kamar
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card-clean stat">
            <div class="stat-icon" style="background:#ccfbf1;color:#0f766e"><i class="bi bi-door-closed-fill"></i></div>
            <div><div class="stat-num">{{ $stats['total'] }}</div><div class="stat-label">Total kamar</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-clean stat">
            <div class="stat-icon" style="background:#dcfce7;color:#166534"><i class="bi bi-arrow-down-circle-fill"></i></div>
            <div><div class="stat-num fs-5">Rp{{ number_format($stats['termurah'] ?? 0, 0, ',', '.') }}</div><div class="stat-label">Harga termurah</div></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-clean stat">
            <div class="stat-icon" style="background:#fef3c7;color:#92400e"><i class="bi bi-arrow-up-circle-fill"></i></div>
            <div><div class="stat-num fs-5">Rp{{ number_format($stats['termahal'] ?? 0, 0, ',', '.') }}</div><div class="stat-label">Harga termahal</div></div>
        </div>
    </div>
</div>

<div class="card-clean">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kamar</th>
                    <th>Tipe</th>
                    <th>Ukuran</th>
                    <th>Harga / Bulan</th>
                    <th>Fasilitas</th>
                    <th>Gambar</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kamar as $k)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $k->nama_kamar }}</td>
                        <td><span class="pill pill-aktif">{{ $k->tipe }}</span></td>
                        <td>{{ $k->ukuran }}</td>
                        <td>{{ $k->harga_rupiah }}</td>
                        <td style="max-width:240px">{{ $k->fasilitas }}</td>
                        <td>{{ $k->gambar }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('kamar.edit', $k) }}" class="icon-btn" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('kamar.destroy', $k) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus {{ $k->nama_kamar }}?')">
                                @csrf @method('DELETE')
                                <button class="icon-btn danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                            <div class="fw-semibold">Belum ada data</div>
                            <div class="text-secondary small">Klik "Tambah Kamar" untuk memulai.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
