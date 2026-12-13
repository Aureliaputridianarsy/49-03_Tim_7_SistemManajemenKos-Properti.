@extends('layouts.app')
@section('title', 'Edit Kamar')
@section('breadcrumb', 'Edit Kamar')

@section('content')
<h4 class="mb-3">Edit Kamar</h4>

<form action="{{ route('kamar.update', $kamar) }}" method="POST" class="card card-body">
    @csrf
    @method('PUT')
    @include('kamar._form')
    <div>
        <button class="btn btn-brand">Perbarui</button>
        <a href="{{ route('kamar.admin') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection
