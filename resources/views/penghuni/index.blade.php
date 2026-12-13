@extends('layouts.app')
@section('title', 'Data Penghuni')
@section('breadcrumb', 'Data Penghuni')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Penghuni</h3>
        <div class="text-secondary">Kelola data penghuni kos beserta kamar dan kontak daruratnya.</div>
    </div>
    <a href="{{ route('penghuni.create') }}" class="btn btn-brand">
        <i class="bi bi-plus-lg me-1"></i> Tambah Penghuni
    </a>
</div>

{{-- Kartu ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card-clean stat">
            <div class="stat-icon" style="background:#ccfbf1;color:#0f766e"><i class="bi bi-people-fill"></i></div>
            <div><div class="stat-num">{{ $penghuni->count() }}</div><div class="stat-label">Total penghuni</div></div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-clean stat">
            <div class="stat-icon" style="background:#e0f2fe;color:#075985"><i class="bi bi-door-closed-fill"></i></div>
            <div><div class="stat-num">{{ $penghuni->pluck('no_kamar')->unique()->count() }}</div><div class="stat-label">Kamar terisi</div></div>
        </div>
    </div>
</div>

<div class="card-clean">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Penghuni</th>
                    <th>No. KTP</th>
                    <th>Pekerjaan</th>
                    <th>No. Kamar</th>
                    <th>Kontak Darurat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penghuni as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar">{{ strtoupper(substr($p->nama, 0, 1)) }}</div>
                                <div class="fw-semibold">{{ $p->nama }}</div>
                            </div>
                        </td>
                        <td>{{ $p->no_ktp }}</td>
                        <td>{{ $p->pekerjaan }}</td>
                        <td><span class="pill pill-siang">{{ $p->no_kamar }}</span></td>
                        <td><i class="bi bi-telephone text-secondary me-1"></i>{{ $p->kontak_darurat }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('penghuni.edit', $p) }}" class="icon-btn" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('penghuni.destroy', $p) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus {{ $p->nama }}?')">
                                @csrf @method('DELETE')
                                <button class="icon-btn danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                            <div class="fw-semibold">Belum ada data</div>
                            <div class="text-secondary small">Klik "Tambah Penghuni" untuk memulai.</div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
