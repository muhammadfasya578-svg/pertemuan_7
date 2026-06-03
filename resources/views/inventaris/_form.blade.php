<label>Kode Barang</label>
<input type="text" name="kode_barang" value="{{ old('kode_barang', $inventaris->kode_barang ?? '') }}"
    placeholder="LAB-LPT-001">
@error('kode_barang') <div class="alert-error">{{ $message }}</div> @enderror

<label>Nama Barang</label>
<input type="text" name="nama_barang" value="{{ old('nama_barang', $inventaris->nama_barang ?? '') }}"
    placeholder="Laptop Praktikum">
@error('nama_barang') <div class="alert-error">{{ $message }}</div> @enderror

<label>Kategori</label>
<select name="kategori_id">
    <option value="">-- Pilih Kategori --</option>
    @foreach ($kategoris as $kategori)
        <option value="{{ $kategori->id }}" @selected(old('kategori_id', $inventaris->kategori_id ?? '') == $kategori->id)>
            {{ $kategori->nama }}
        </option>
    @endforeach
</select>
@error('kategori_id') <div class="alert-error">{{ $message }}</div> @enderror

<label>Merek</label>
<input type="text" name="merek" value="{{ old('merek', $inventaris->merek ?? '') }}" placeholder="Contoh: ASUS">
@error('merek') <div class="alert-error">{{ $message }}</div> @enderror

<label>Lokasi</label>
<input type="text" name="lokasi" value="{{ old('lokasi', $inventaris->lokasi ?? '') }}"
    placeholder="Contoh: Lab Komputer 1">
@error('lokasi') <div class="alert-error">{{ $message }}</div> @enderror

<label>Kondisi</label>
<select name="kondisi">
    @foreach ($kondisiList as $kondisi)
        <option value="{{ $kondisi }}" @selected(old('kondisi', $inventaris->kondisi ?? '') === $kondisi)>
            {{ $kondisi }}
        </option>
    @endforeach
</select>
@error('kondisi') <div class="alert-error">{{ $message }}</div> @enderror

<label>Jumlah</label>
<input type="number" name="jumlah" value="{{ old('jumlah', $inventaris->jumlah ?? 1) }}" min="1">
@error('jumlah') <div class="alert-error">{{ $message }}</div> @enderror

<label>Tanggal Pengadaan</label>
<input type="date" name="tanggal_pengadaan" value="{{ old('tanggal_pengadaan', $inventaris?->tanggal_pengadaan ? date('Y-m-d', strtotime($inventaris->tanggal_pengadaan)) : date('Y-m-d')) }}">
@error('tanggal_pengadaan') <div class="alert-error">{{ $message }}</div> @enderror

<label>Deskripsi</label>
<textarea name="keterangan" rows="4">{{ old('keterangan', $inventaris->keterangan ?? '') }}</textarea>
@error('keterangan') <div class="alert-error">{{ $message }}</div> @enderror

<label>Foto Barang</label>
<input type="file" name="foto_barang" accept="image/png,image/jpeg,image/jpg,image/webp">
@error('foto_barang') <div class="alert-error">{{ $message }}</div> @enderror
@if (!empty($inventaris?->foto_path))
    <div class="file-preview">
        <p class="muted">Foto saat ini:</p>
        <img src="{{ asset('storage/' . $inventaris->foto_path) }}" alt="Foto {{ $inventaris->nama_barang }}" width="160">
    </div>
@endif

<label>Dokumen Pendukung</label>
<input type="file" name="dokumen_pendukung" accept=".pdf,.doc,.docx">
@error('dokumen_pendukung') <div class="alert-error">{{ $message }}</div> @enderror
@if (!empty($inventaris?->dokumen_path))
    <p class="muted">
        Dokumen saat ini:
        <a href="{{ asset('storage/' . $inventaris->dokumen_path) }}" target="_blank">Lihat dokumen</a>
    </p>
@endif