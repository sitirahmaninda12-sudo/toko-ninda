<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'        => 'required|min:3|max:100',
            'harga'       => 'required|numeric|min:1000',
            'stok'        => 'required|integer|min:0',
            'kategori_id' => 'required|exists:kategoris,id',
            'deskripsi'   => 'nullable|max:500',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function home()
    {
        // latest('id') karena created_at di tabel ini berisi nama, bukan tanggal
        $produks = Produk::with('kategori')->latest('id')->take(8)->get();

        return view('home', compact('produks'));
    }

    public function index(Request $request)
    {
        $kategoris = Kategori::orderBy('nama')->get();

        $produks = Produk::with('kategori')
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->q.'%'))
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->kategori))
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('produk.index', compact('produks', 'kategoris'));
    }

    public function show($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);

        return view('produk.show', compact('produk'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();

        return view('produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        // created_at / updated_at berisi nama pengguna yang login
        $data['created_at'] = auth()->user()->name;
        $data['updated_at'] = auth()->user()->name;

        Produk::create($data);

        return redirect()->route('produk.index')
            ->with('sukses', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        $kategoris = Kategori::orderBy('nama')->get();

        return view('produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $data['updated_at'] = auth()->user()->name;

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('sukses', 'Produk berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('sukses', 'Produk berhasil dihapus!');
    }
}