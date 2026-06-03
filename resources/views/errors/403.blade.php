@extends('layouts.app')
@section('title', '403 - Akses Ditolak')
@section('content')
<h1>403 - Akses Ditolak</h1>
<p>Anda tidak memiliki hak akses untuk menjalankan aksi ini.</p>
<a class="btn-secondary" href="{{ route('inventaris.index') }}">Kembali ke Inventaris</a>
@endsection