@extends('layouts.app')
@section('title', 'Detail Inventaris')
@section('content')
<h1>Detail Inventaris</h1>
<table>
    <tr>
        <th>Kode Barang</th>
        <td>{{ $inventaris->kode_barang }}</td>
    </tr>
    <tr>
        <th>Nama Barang</th>
        <td>{{ $inventaris->nama_barang }}</td>
    </tr>
    <tr>
        <th>Kategori</th>
        <td>{{ $inventaris->kategori->nama ?? '-' }}</td>
    </tr>
    <tr>
        <th>Kondisi</th>
        <td>{{ $inventaris->kondisi }}</td>
    </tr>
    <tr>
        <th>Jumlah</th>
        <td>{{ $inventaris->jumlah }}</td>
    </tr>
    <tr>
        <th>Tanggal Pengadaan</th>
        <td>{{ $inventaris->tanggal_pengadaan }}</td>
    </tr>
    <tr>
        <th>Deskripsi</th>
        <td>{{ $inventaris->keterangan ?? '-' }}</td>
    </tr>
    <tr>
        <th>Foto Barang</th>
        <td>
            @if ($inventaris->foto_path)
            <img src="{{ asset('storage/' . $inventaris->foto_path) }}" alt="Foto {{ $inventaris->nama_barang }}" width="260">
            @else
            Belum ada foto
            @endif
        </td>
    </tr>
    <tr>
        <th>Dokumen Pendukung</th>
        <td>
            @if ($inventaris->dokumen_path)
            <a href="{{ asset('storage/' . $inventaris->dokumen_path) }}" target="_blank">Buka dokumen
                pendukung</a>
            @else
            Belum ada dokumen
            @endif
        </td>
    </tr>
</table>
<a class="btn btn-secondary" href="{{ route('inventaris.index') }}">Kembali</a>
@endsection