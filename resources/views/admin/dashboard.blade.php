@extends('layouts.tokoninda')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="page-head">
        <h1>Dashboard Admin</h1>
        <a class="btn" href="{{ route('produk.create') }}">+ Tambah Produk</a>
    </div>

    <div class="stats">
        <div class="stat pink">
            <p>Total Produk</p>
            <h2>{{ $totalProduk }}</h2>
        </div>
        <div class="stat blue">
            <p>Total Kategori</p>
            <h2>{{ $totalKategori }}</h2>
        </div>
        <div class="stat pink">
            <p>Total Stok</p>
            <h2>{{ number_format($totalStok, 0, ',', '.') }}</h2>
        </div>
        <div class="stat blue">
            <p>Nilai Inventaris</p>
            <h2>Rp {{ number_format($nilaiInventaris, 0, ',', '.') }}</h2>
        </div>
    </div>

    <h2 class="section-title">5 Produk Terbaru</h2>
    <div class="card table-wrap">
        <table>
            <thead>
                <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr>
            </thead>
            <tbody>
                @forelse ($produkTerbaru as $p)
                    <tr>
                        <td>{{ $p->nama }}</td>
                        <td>
                            @if ($p->kategori)
                                <span class="badge badge-blue">{{ $p->kategori->nama }}</span>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                        <td class="nowrap">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>{{ $p->stok }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">Belum ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection