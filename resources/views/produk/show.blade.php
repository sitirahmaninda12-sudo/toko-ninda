@extends('layouts.tokoninda')

@section('title', $produk->nama)

@section('content')
    <p><a href="{{ route('produk.index') }}">&larr; Kembali ke katalog</a></p>

    <div class="card detail">
        <div>
            @if ($produk->gambar)
                <img class="pimg" src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}">
            @else
                <div class="pimg-empty">Rajutan Handmade</div>
            @endif
        </div>
        <div>
            @if ($produk->kategori)
                <span class="badge badge-blue">{{ $produk->kategori->nama }}</span>
            @endif
            <h1>{{ $produk->nama }}</h1>
            <div class="price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
            <p>{{ $produk->deskripsi ?: 'Belum ada deskripsi.' }}</p>
            <p><strong>Stok:</strong> {{ $produk->stok }}</p>

            <div class="actions">
                <a class="btn btn-soft" href="{{ route('home') }}">&larr; Kembali ke Beranda</a>
                @if (auth()->user()?->role === 'admin')
                    <a class="btn" href="{{ route('produk.edit', $produk->id) }}">Edit Produk</a>
                @endif
            </div>
        </div>
    </div>
@endsection