@php $edit = isset($penghuni); @endphp
@extends('layouts.app')
@section('title', $edit ? 'Edit Penghuni' : 'Tambah Penghuni')
@section('breadcrumb', $edit ? 'Edit Penghuni' : 'Tambah Penghuni')

@section('content')
<h4 class="mb-3">{{ $edit ? 'Edit Data Penghuni' : 'Tambah Penghuni' }}</h4>

<form method="POST"
      action="{{ $edit ? route('penghuni.update', $penghuni) : route('penghuni.store') }}"
      class="card card-body">
    @csrf
    @if ($edit) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="nama" value="{{ old('nama', $penghuni->nama ?? '') }}"
               class="form-control @error('nama') is-invalid @enderror">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Nomor KTP</label>
        <input type="text" name="no_ktp" value="{{ old('no_ktp', $penghuni->no_ktp ?? '') }}"
               class="form-control @error('no_ktp') is-invalid @enderror">
        @error('no_ktp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Pekerjaan</label>
        <input type="text" name="pekerjaan" value="{{ old('pekerjaan', $penghuni->pekerjaan ?? '') }}"
               class="form-control @error('pekerjaan') is-invalid @enderror">
        @error('pekerjaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">No. Kamar</label>
        <select name="no_kamar" class="form-select @error('no_kamar') is-invalid @enderror">
            <option value="">-- Pilih kamar --</option>
            @foreach ($daftarKamar as $kamar)
                <option value="{{ $kamar }}" @selected(old('no_kamar', $penghuni->no_kamar ?? '') == $kamar)>{{ $kamar }}</option>
            @endforeach
        </select>
        @error('no_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Kontak Darurat</label>
        <input type="text" name="kontak_darurat" value="{{ old('kontak_darurat', $penghuni->kontak_darurat ?? '') }}"
               class="form-control @error('kontak_darurat') is-invalid @enderror"
               placeholder="Nama (08123456789)">
        @error('kontak_darurat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div>
        <button class="btn btn-brand">{{ $edit ? 'Perbarui' : 'Simpan' }}</button>
        <a href="{{ route('penghuni.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
