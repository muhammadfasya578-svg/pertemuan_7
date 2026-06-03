@extends('layouts.app')
@section('title', 'Data Inventaris')
@section('content')
    <h1>Data Inventaris Laboratorium</h1>
    <p class="muted">Halaman ini sudah dilindungi middleware auth dan output Blade aman dari
        XSS.</p>
    <a class="btn" href="{{ route('inventaris.create') }}">+ Tambah Barang</a>
    <form method="GET" action="{{ route('inventaris.index') }}" style="margin-top:16px;">
        <label>Pencarian</label>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau nama barang">
        <label>Filter Kondisi</label>
        <select name="kondisi">
            <option value="">Semua kondisi</option>
            @foreach ($kondisiList as $kondisi)
                <option value="{{ $kondisi }}" @selected(request('kondisi') === $kondisi)>{{$kondisi }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Terapkan Filter</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Dokumen</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $item)
                <tr>
                    <td>
                        @if ($item->foto_path)
                            <img src="{{ asset('storage/' . $item->foto_path) }}" alt="Foto {{ $item->nama_barang }}" width="70">
                        @else
                            <span class="muted">Belum ada foto</span>
                        @endif
                    </td>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori->nama ?? '-' }}</td>
                    <td>{{ $item->kondisi }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>
                        @if ($item->dokumen_path)
                            <a href="{{ asset('storage/' . $item->dokumen_path) }}" target="_blank">Ada dokumen</a>
                        @else
                            <span class="muted">Belum ada</span>
                        @endif
                    </td>
                    <td>
                        <a class="btn btn-secondary" href="{{ route('inventaris.show', $item) }}">Detail</a>
                        <a class="btn btn-primary" href="{{ route('inventaris.edit', $item) }}">Edit</a>
                            <form class="inline" method="POST" action="{{ route('inventaris.destroy', $item) }}"
                                onsubmit="return confirm('Yakin hapus data?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Data inventaris belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $inventaris->links() }}
@endsection