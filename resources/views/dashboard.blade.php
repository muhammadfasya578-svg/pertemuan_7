@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1>Dashboard Inventaris Lab</h1>
<p>Ringkasan data inventaris yang sudah tersimpan dalam database.</p>
<table>
    <tr>
        <th>Indikator</th>
        <th>Jumlah</th>
    </tr>
    <tr>
        <td>Total jenis data inventaris</td>
        <td>{{ $totalData }}</td>
    </tr>
    <tr>
        <td>Total unit barang</td>
        <td>{{ $totalBarang }}</td>
    </tr>
    <tr>
        <td>Barang rusak berat</td>
        <td>{{ $rusakBerat }}</td>
    </tr>
    <tr>
        <td>Total kategori</td>
        <td>{{ $kategoriCount }}</td>
    </tr>
</table>
@endsection