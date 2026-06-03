@extends('layouts.app')
@section('title', 'Tambah Inventaris')
@section('content')
<h1>Tambah Inventaris</h1>
<form method="POST" action="{{ route('inventaris.store') }}" enctype="multipart/form-data">
    @csrf
    @include('inventaris._form')
    <button type="submit">Simpan</button>
    <a class="btn-secondary" href="{{ route('inventaris.index') }}">Kembali</a>
</form>
@endsection