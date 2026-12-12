@extends('layouts.tokoninda')

@section('title', 'Beranda')

@section('content')
    <section class="hero">
        <h1>Selamat Datang di Toko Rajut Ninda</h1>
        <p>Rajutan handmade berkualitas: tas, selimut, sarung bantal, dan banyak lagi, dibuat satu per satu dengan penuh cinta.</p>
        <a class="btn" href="{{ route('produk.index') }}">Lihat Semua Produk</a>
    </section>

    <h2 class="section-title">Produk Terbaru</h2>

    <div class="grid">
        @forelse ($produks as $p)
            <article class="pcard">
                @if ($p->gambar)
                    <img class="pimg" src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}">
                @else
                    <div class="pimg-empty">Rajutan Handmade</div>
                @endif
                <div class="pbody">
                    @if ($p->kategori)
                        <span class="badge badge-blue">{{ $p->kategori->nama }}</span>
                    @endif
                    <h4>{{ $p->nama }}</h4>
                    <span class="price">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                    <a class="btn btn-soft btn-sm" href="{{ route('produk.show', $p->id) }}">Lihat Detail</a>
                    @if ($p->stok > 0)
                        <form action="{{ route('keranjang.tambah', $p->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm" style="width:100%;">+ Keranjang</button>
                        </form>
                    @else
                        <span class="badge badge-pink">Stok habis</span>
                    @endif
                </div>
            </article>
        @empty
            <p class="muted">Belum ada produk.</p>
        @endforelse
    </div>
@endsection