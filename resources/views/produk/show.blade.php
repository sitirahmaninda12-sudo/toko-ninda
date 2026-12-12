@extends('layouts.tokoninda')

@section('title', $produk->nama)

@section('content')
    @php
        $pesanWa = 'Halo Toko Rajut Ninda, saya ingin memesan '.$produk->nama
            .' (Rp '.number_format($produk->harga, 0, ',', '.').'). Apakah masih tersedia?';
        $linkWa = 'https://wa.me/'.config('toko.whatsapp').'?text='.rawurlencode($pesanWa);
        $linkIg = 'https://ig.me/m/'.config('toko.instagram');
    @endphp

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

            @if ($produk->stok > 0)
                <form class="actions" action="{{ route('keranjang.tambah', $produk->id) }}" method="POST">
                    @csrf
                    <input class="qty" type="number" name="jumlah" min="1" max="{{ $produk->stok }}" value="1">
                    <button type="submit" class="btn">+ Masukkan Keranjang</button>
                </form>
            @else
                <p><span class="badge badge-pink">Stok habis</span></p>
            @endif

            <div class="actions">
                <a class="btn btn-soft" href="{{ $linkWa }}" target="_blank" rel="noopener">Pesan via WhatsApp</a>
                <a class="btn btn-soft" href="{{ $linkIg }}" target="_blank" rel="noopener">Tanya via Instagram</a>
            </div>

            <div class="actions">
                <a class="btn btn-soft" href="{{ route('keranjang.index') }}">Lihat Keranjang</a>
                <a class="btn btn-soft" href="{{ route('home') }}">&larr; Beranda</a>
                @if (auth()->user()?->role === 'admin')
                    <a class="btn" href="{{ route('produk.edit', $produk->id) }}">Edit Produk</a>
                @endif
            </div>
        </div>
    </div>
@endsection