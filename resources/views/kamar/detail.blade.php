@extends('layouts.public')
@section('title', 'Detail Kamar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Detail Kamar</h3>
    <a href="{{ route('kamar.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

@forelse ($kamar as $k)
    <div class="card-clean mb-4 overflow-hidden">
        <div class="row g-0">
            <div class="col-md-4">
                @if ($k->gambar)
                    <img src="{{ asset('img/' . rawurlencode($k->gambar)) }}"
                         alt="Gambar {{ $k->nama_kamar }}" class="room-img">
                @endif
            </div>
            <div class="col-md-8 p-4">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h4 class="fw-bold mb-0">{{ $k->nama_kamar }}</h4>
                    <span class="pill">{{ $k->tipe }}</span>
                </div>
                <p class="text-secondary">
                    {{ $k->nama_kamar }} merupakan kamar {{ strtolower($k->tipe) }}
                    dengan ukuran {{ $k->ukuran }}.
                </p>

                <div class="fw-semibold mb-1">Fasilitas</div>
                <ul class="mb-3">
                    @foreach ($k->daftar_fasilitas as $f)
                        <li>{{ $f }}</li>
                    @endforeach
                </ul>

                <div><strong>Harga:</strong> {{ $k->harga_rupiah }} / bulan</div>
            </div>
        </div>
    </div>
@empty
    <div class="card-clean p-5 text-center text-secondary">Belum ada data kamar.</div>
@endforelse
@endsection
