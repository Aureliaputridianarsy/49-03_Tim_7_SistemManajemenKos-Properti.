@extends('layouts.app')
@section('title', 'Tambah Kamar')
@section('breadcrumb', 'Tambah Kamar')

@section('content')
<h4 class="mb-3">Tambah Kamar</h4>

<form action="{{ route('kamar.store') }}" method="POST" class="card card-body">
    @csrf
    @include('kamar._form')
    <div>
        <button class="btn btn-brand">Simpan</button>
        <a href="{{ route('kamar.admin') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
