@extends('layouts.tokoninda')

@section('title', 'Keranjang Belanja')

@section('content')
    <div class="page-head">
        <h1>Keranjang Belanja</h1>
    </div>

    @if (count($items) === 0)
        <div class="card">
            <p>Keranjang masih kosong. Yuk pilih rajutan favorit Anda.</p>
            <a class="btn" href="{{ route('produk.index') }}">Lihat Produk</a>
        </div>
    @else
        <div class="card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        @php $p = $item['produk']; @endphp
                        <tr>
                            <td>
                                <div class="row-product">
                                    @if ($p->gambar)
                                        <img class="thumb" src="{{ asset('storage/' . $p->gambar) }}" alt="{{ $p->nama }}" width="56" height="56">
                                    @endif
                                    <div>
                                        <a href="{{ route('produk.show', $p->id) }}"><strong>{{ $p->nama }}</strong></a>
                                        @if ($p->kategori)
                                            <div><span class="badge badge-blue">{{ $p->kategori->nama }}</span></div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="nowrap">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td>
                                <form class="inline" action="{{ route('keranjang.ubah', $p->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input class="qty" type="number" name="jumlah" min="1" max="{{ $p->stok }}" value="{{ $item['qty'] }}">
                                    <button type="submit" class="btn btn-soft btn-sm">Ubah</button>
                                </form>
                                <div class="hint">Stok tersedia: {{ $p->stok }}</div>
                            </td>
                            <td class="nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                            <td>
                                <form class="inline" action="{{ route('keranjang.hapus', $p->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-pink btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="card order-box">
            <div class="cart-summary">
                <div>
                    <div class="muted">Total belanja</div>
                    <div class="cart-total">Rp {{ number_format($total, 0, ',', '.') }}</div>
                </div>
                <form class="inline" action="{{ route('keranjang.kosongkan') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-soft btn-sm" onclick="return confirm('Kosongkan seluruh keranjang?')">Kosongkan Keranjang</button>
                </form>
            </div>

            <h2>Pesan Sekarang</h2>
            <p>Isi keranjang otomatis menjadi pesan untuk penjual. Pilih WhatsApp atau Instagram.</p>

            <div class="field">
                <label for="pesan">Isi pesan pesanan</label>
                <textarea id="pesan" readonly rows="9">{{ $pesan }}</textarea>
            </div>

            <div class="actions">
                <a class="btn" href="{{ $linkWa }}" target="_blank" rel="noopener">Pesan via WhatsApp</a>
                <a class="btn btn-pink" href="{{ $linkIg }}" target="_blank" rel="noopener" onclick="salinPesan()">Salin Pesan &amp; Buka Instagram</a>
            </div>
            <p class="hint">Instagram tidak bisa mengisi pesan otomatis. Pesan disalin saat tombol diklik, lalu tinggal tempel (paste) di chat Instagram penjual.</p>
        </div>

        <script>
            function salinPesan() {
                var kotak = document.getElementById('pesan');
                kotak.focus();
                kotak.select();
                kotak.setSelectionRange(0, 99999);
                try { document.execCommand('copy'); } catch (e) {}
            }
        </script>
    @endif
@endsection