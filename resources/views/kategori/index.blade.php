@extends('layouts.tokoninda')

@section('title', 'Kategori')

@section('content')
    <div class="page-head">
        <h1>Kategori Produk</h1>
        <a class="btn" href="{{ route('kategori.create') }}">+ Tambah Kategori</a>
    </div>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $index => $k)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $k->nama }}</strong></td>
                        <td>{{ $k->deskripsi ?: '-' }}</td>
                        <td><span class="badge badge-blue">{{ $k->produks_count }} produk</span></td>
                        <td class="nowrap">
                            <a class="btn btn-soft btn-sm" href="{{ route('kategori.edit', $k) }}">Edit</a>
                            <form class="inline" action="{{ route('kategori.destroy', $k) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-pink btn-sm" onclick="return confirm('Yakin hapus kategori ini? Produknya tetap ada.')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection