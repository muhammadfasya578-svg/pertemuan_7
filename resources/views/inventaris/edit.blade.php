@extends('layouts.app')
@section('title', 'Edit Inventaris')
@section('content')
<h1>Edit Inventaris</h1>
<form method="POST" action="{{ route('inventaris.update', $inventaris) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('inventaris._form')
    <button type="submit">Update</button>
    <a class="btn btn-secondary" href="{{ route('inventaris.index') }}">Kembali</a>
</form>
@endsection