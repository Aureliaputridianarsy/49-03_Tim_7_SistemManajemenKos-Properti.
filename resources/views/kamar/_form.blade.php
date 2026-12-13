@php $k = $kamar ?? null; @endphp

<div class="mb-3">
    <label class="form-label">Nama Kamar</label>
    <input type="text" name="nama_kamar" value="{{ old('nama_kamar', $k->nama_kamar ?? '') }}"
           class="form-control @error('nama_kamar') is-invalid @enderror">
    @error('nama_kamar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Tipe</label>
    <input type="text" name="tipe" value="{{ old('tipe', $k->tipe ?? '') }}"
           class="form-control @error('tipe') is-invalid @enderror" placeholder="Standard / Premium">
    @error('tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Ukuran</label>
    <input type="text" name="ukuran" value="{{ old('ukuran', $k->ukuran ?? '') }}"
           class="form-control @error('ukuran') is-invalid @enderror" placeholder="3 x 3 m">
    @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Harga / Bulan</label>
    <input type="number" name="harga" min="0" value="{{ old('harga', $k->harga ?? '') }}"
           class="form-control @error('harga') is-invalid @enderror">
    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Fasilitas</label>
    <textarea name="fasilitas" rows="3"
              class="form-control @error('fasilitas') is-invalid @enderror"
              placeholder="Kasur, Lemari, Meja">{{ old('fasilitas', $k->fasilitas ?? '') }}</textarea>
    @error('fasilitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama File Gambar</label>
    <input type="text" name="gambar" value="{{ old('gambar', $k->gambar ?? '') }}"
           class="form-control @error('gambar') is-invalid @enderror" placeholder="Kamar C.webp">
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
