<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::withCount('produks')->orderBy('id')->get();

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama'      => 'required|min:3|max:100|unique:kategoris,nama',
            'deskripsi' => 'nullable|max:255',
        ]);

        Kategori::create($data);

        return redirect()->route('kategori.index')
            ->with('sukses', 'Kategori berhasil ditambahkan!');
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama'      => 'required|min:3|max:100|unique:kategoris,nama,'.$kategori->id,
            'deskripsi' => 'nullable|max:255',
        ]);

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('sukses', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Kategori $kategori)
    {
        // onDelete('set null'): produk tetap ada, kategori_id menjadi kosong
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('sukses', 'Kategori berhasil dihapus!');
    }
}