@extends('layouts.tokoninda')

@section('title', 'Katalog Produk')

@section('content')
    @php $isAdmin = auth()->user()?->role === 'admin'; @endphp

    <div class="page-head">
        <h1>Katalog Produk</h1>
        @if ($isAdmin)
            <a class="btn" href="{{ route('produk.create') }}">+ Tambah Produk</a>
        @endif
    </div>

    <form method="GET" action="{{ route('produk.index') }}" class="filter">
        <label for="kategori">Kategori</label>
        <select name="kategori" id="kategori">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-soft">Terapkan</button>
        @if (request()->filled('kategori'))
            <a href="{{ route('produk.index') }}">Reset</a>
        @endif
    </form>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    @if ($isAdmin)
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($produks as $index => $p)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if ($p->gambar)
                                <img class="thumb" src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" width="64" height="64">
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                        <td><a href="{{ route('produk.show', $p->id) }}">{{ $p->nama }}</a></td>
                        <td>
                            @if ($p->kategori)
                                <span class="badge badge-blue">{{ $p->kategori->nama }}</span>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                        <td class="nowrap">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>
                            {{ $p->stok }}
                            @if ($p->stok <= 5)
                                <span class="badge badge-pink">menipis</span>
                            @endif
                        </td>
                        @if ($isAdmin)
                            <td class="nowrap">
                                <a class="btn btn-soft btn-sm" href="{{ route('produk.edit', $p->id) }}">Edit</a>
                                <form class="inline" action="{{ route('produk.destroy', $p->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-pink btn-sm" onclick="return confirm('Yakin hapus produk ini?')">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ $isAdmin ? 7 : 6 }}">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection