<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInventarisRequest;
use App\Http\Requests\UpdateInventarisRequest;
use App\Models\Inventaris;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class InventarisController extends Controller
{
    public function dashboard(): View
    {
        return view('dashboard', [
            'totalBarang' => Inventaris::sum('jumlah'),
            'totalData' => Inventaris::count(),
            'rusakBerat' => Inventaris::where('kondisi', 'Rusak Berat')->count(),
            'kategoriCount' => Kategori::count(),
        ]);
    }
    public function index(Request $request): View
    {
        $query = Inventaris::with('kategori')->latest();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }
        return view('inventaris.index', [
            'inventaris' => $query->paginate(10)->withQueryString(),
            'kondisiList' => ['Baik', 'Rusak Ringan', 'Rusak Berat'],
        ]);
    }
    public function create(): View
    {
        return view('inventaris.create', [
            'inventaris' => null,
            'kategoris' => Kategori::orderBy('nama')->get(),
            'kondisiList' => ['Baik', 'Rusak Ringan', 'Rusak Berat'],
        ]);
    }
    public function store(StoreInventarisRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto_barang'], $data['dokumen_pendukung']);
        if ($request->hasFile('foto_barang')) {
            $data['foto_path'] = $request->file('foto_barang')
                ->store('inventaris/foto', 'public');
        }
        if ($request->hasFile('dokumen_pendukung')) {
            $data['dokumen_path'] = $request->file('dokumen_pendukung')
                ->store('inventaris/dokumen', 'public');
        }
        Inventaris::create($data);
        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil ditambahkan.');
    }
    public function show(Inventaris $inventaris): View
    {
        $inventaris->load('kategori');
        return view('inventaris.show', compact('inventaris'));
    }
    public function edit(Inventaris $inventaris): View
    {
        return view('inventaris.edit', [
            'inventaris' => $inventaris,
            'kategoris' => Kategori::orderBy('nama')->get(),
            'kondisiList' => ['Baik', 'Rusak Ringan', 'Rusak Berat'],
        ]);
    }
    public function update(UpdateInventarisRequest $request, Inventaris $inventaris): RedirectResponse
    {
        $data = $request->validated();
        unset($data['foto_barang'], $data['dokumen_pendukung']);
        if ($request->hasFile('foto_barang')) {
            $this->deletePublicFile($inventaris->foto_path);
            $data['foto_path'] = $request->file('foto_barang')
                ->store('inventaris/foto', 'public');
        }
        if ($request->hasFile('dokumen_pendukung')) {
            $this->deletePublicFile($inventaris->dokumen_path);
            $data['dokumen_path'] = $request->file('dokumen_pendukung')
                ->store('inventaris/dokumen', 'public');
        }
        $inventaris->update($data);
        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil diperbarui.');
    }
    public function destroy(Inventaris $inventaris): RedirectResponse
    {
        $this->deletePublicFile($inventaris->foto_path);
        $this->deletePublicFile($inventaris->dokumen_path);
        $inventaris->delete();
        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data inventaris berhasil dihapus.');
    }

    private function deletePublicFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
