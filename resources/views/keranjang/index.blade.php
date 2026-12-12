@extends('layouts.tokoninda')

@section('title', 'Keranjang')

@section('content')
    <div class="page-head">
        <h1>Keranjang Belanja</h1>
        <a href="{{ route('produk.index') }}" class="btn btn-soft">&larr; Lanjut Belanja</a>
    </div>

    @if ($items->isEmpty())
        <div class="card" style="text-align:center;">
            <p class="muted">Keranjang Anda masih kosong.</p>
            <a href="{{ route('produk.index') }}" class="btn btn-pink">Mulai Belanja</a>
        </div>
    @else
        {{-- Daftar barang --}}
        <div class="card table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        @php
                            $p = $item->produk;
                            $gambar = $p->gambar_url ?? ($p->gambar ? asset('storage/' . $p->gambar) : null);
                        @endphp
                        <tr>
                            <td>
                                <div class="row-product">
                                    @if ($gambar)
                                        <img src="{{ $gambar }}" alt="{{ $p->nama }}" width="56" height="56" class="thumb">
                                    @endif
                                    @if (Route::has('produk.show'))
                                        <a href="{{ route('produk.show', $p) }}"><strong>{{ $p->nama }}</strong></a>
                                    @else
                                        <strong>{{ $p->nama }}</strong>
                                    @endif
                                </div>
                            </td>
                            <td class="nowrap">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td>
                                <form class="inline" method="POST" action="{{ route('keranjang.update', $p) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="0" max="{{ $p->stok }}" class="qty">
                                    <button type="submit" class="btn btn-soft btn-sm">Ubah</button>
                                </form>
                            </td>
                            <td class="nowrap"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                            <td>
                                <form class="inline" method="POST" action="{{ route('keranjang.hapus', $p) }}"
                                      onsubmit="return confirm('Hapus dari keranjang?')">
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

        {{-- Data pemesanan, ongkir, pembayaran --}}
        <div class="card order-box">
            <h2 style="margin-top:0;">Data Pemesanan</h2>

            <div class="field">
                <label for="c-nama">Nama lengkap</label>
                <input type="text" id="c-nama" autocomplete="name">
            </div>

            <div class="field">
                <label for="c-telp">Nomor WhatsApp Anda</label>
                <input type="text" id="c-telp" placeholder="08xxxxxxxxxx" autocomplete="tel">
            </div>

            <div class="field">
                <label for="c-alamat">Alamat lengkap pengiriman</label>
                <textarea id="c-alamat" style="min-height:90px; background:#fff;" autocomplete="street-address"></textarea>
            </div>

            <div class="field">
                <label for="c-wilayah">Wilayah pengiriman (ongkos kirim)</label>
                <select id="c-wilayah" style="width:100%;">
                    <option value="">-- Pilih wilayah --</option>
                    @foreach ($ongkir as $kode => $o)
                        <option value="{{ $kode }}">
                            {{ $o['label'] }} — {{ $o['biaya'] > 0 ? 'Rp ' . number_format($o['biaya'], 0, ',', '.') : 'Gratis' }}
                        </option>
                    @endforeach
                </select>
                @if ($gratisMin > 0)
                    <p class="hint">Gratis ongkir untuk belanja minimal Rp {{ number_format($gratisMin, 0, ',', '.') }}.</p>
                @endif
            </div>

            <div class="field">
                <label for="c-bayar">Cara pembayaran</label>
                <select id="c-bayar" style="width:100%;">
                    <option value="">-- Pilih cara pembayaran --</option>
                    @foreach ($pembayaran as $kode => $b)
                        <option value="{{ $kode }}">{{ $b['label'] }}</option>
                    @endforeach
                </select>
                <div id="info-bayar" class="alert alert-sukses" style="display:none; white-space:pre-line; margin:10px 0 0;"></div>
            </div>

            <div class="field">
                <label for="c-catatan">Catatan (opsional)</label>
                <textarea id="c-catatan" style="min-height:70px; background:#fff;" placeholder="Contoh: warna, ukuran, atau permintaan lain"></textarea>
            </div>

            {{-- Ringkasan biaya --}}
            <table style="margin-bottom:12px;">
                <tbody>
                    <tr>
                        <td>Subtotal</td>
                        <td style="text-align:right;">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Ongkos kirim <span class="muted" id="v-ongkir-label"></span></td>
                        <td style="text-align:right;" id="v-ongkir">Pilih wilayah</td>
                    </tr>
                    <tr>
                        <td><strong>Total bayar</strong></td>
                        <td style="text-align:right;" class="cart-total" id="v-total">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="field">
                <label for="c-pratinjau">Pratinjau pesan yang akan dikirim</label>
                <textarea id="c-pratinjau" readonly></textarea>
            </div>

            <div class="actions">
                <button type="button" id="btn-wa" class="btn" style="background:#1f9d55;">Pesan via WhatsApp</button>
                <button type="button" id="btn-ig" class="btn btn-pink">Pesan via Instagram</button>
            </div>
            <p class="hint">
                WhatsApp terbuka dengan pesan sudah terisi, tinggal tekan kirim.
                Instagram tidak bisa diisi otomatis: teks disalin otomatis, lalu tempel (Ctrl + V) di chat.
            </p>
        </div>

        <form method="POST" action="{{ route('keranjang.kosongkan') }}" style="margin-top:14px;"
              onsubmit="return confirm('Kosongkan keranjang?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-soft btn-sm">Kosongkan keranjang</button>
        </form>

        @php
            $dataKeranjang = [
                'toko' => config('toko.nama'),
                'wa' => $nomorWa,
                'ig' => $igUser,
                'gratisMin' => $gratisMin,
                'subtotal' => $subtotal,
                'ongkir' => $ongkir,
                'pembayaran' => $pembayaran,
                'items' => $items->map(fn ($i) => [
                    'nama' => $i->produk->nama,
                    'jumlah' => $i->jumlah,
                    'subtotal' => $i->subtotal,
                ])->values(),
            ];
        @endphp

        <script>
            (function () {
                var D = @json($dataKeranjang);
                var $ = function (id) { return document.getElementById(id); };
                var f = {
                    nama: $('c-nama'), telp: $('c-telp'), alamat: $('c-alamat'),
                    wilayah: $('c-wilayah'), bayar: $('c-bayar'), catatan: $('c-catatan')
                };

                function rp(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

                function hitung() {
                    var w = D.ongkir[f.wilayah.value];
                    var biaya = w ? Number(w.biaya) : 0;
                    var gratis = false;
                    if (w && biaya > 0 && D.gratisMin > 0 && D.subtotal >= D.gratisMin) {
                        biaya = 0;
                        gratis = true;
                    }
                    return { ada: !!w, label: w ? w.label : '-', biaya: biaya, gratis: gratis, total: D.subtotal + biaya };
                }

                function pesan() {
                    var o = hitung();
                    var b = D.pembayaran[f.bayar.value];
                    var baris = D.items.map(function (it, i) {
                        return (i + 1) + '. ' + it.nama + ' x' + it.jumlah + ' = ' + rp(it.subtotal);
                    }).join('\n');

                    var teks = 'Halo ' + D.toko + ', saya ingin memesan:\n\n' + baris + '\n\n'
                        + 'Subtotal: ' + rp(D.subtotal) + '\n'
                        + 'Ongkir (' + o.label + '): ' + (o.gratis ? 'GRATIS' : rp(o.biaya)) + '\n'
                        + 'TOTAL: ' + rp(o.total) + '\n\n'
                        + 'Nama: ' + f.nama.value.trim() + '\n'
                        + 'No. WhatsApp: ' + f.telp.value.trim() + '\n'
                        + 'Alamat: ' + f.alamat.value.trim() + '\n'
                        + 'Pembayaran: ' + (b ? b.label : '-') + '\n';

                    if (f.catatan.value.trim()) {
                        teks += 'Catatan: ' + f.catatan.value.trim() + '\n';
                    }
                    return teks;
                }

                function tampilkan() {
                    var o = hitung();
                    var b = D.pembayaran[f.bayar.value];

                    $('v-ongkir-label').textContent = o.ada ? '(' + o.label + ')' : '';
                    $('v-ongkir').textContent = !o.ada ? 'Pilih wilayah' : (o.gratis ? 'GRATIS' : (o.biaya === 0 ? 'Rp 0' : rp(o.biaya)));
                    $('v-total').textContent = rp(o.total);

                    var info = $('info-bayar');
                    if (b && b.keterangan) {
                        info.textContent = b.keterangan;
                        info.style.display = 'block';
                    } else {
                        info.style.display = 'none';
                    }

                    $('c-pratinjau').value = pesan();
                }

                function lengkap() {
                    var kurang = [];
                    if (!f.nama.value.trim()) kurang.push('nama');
                    if (!f.telp.value.trim()) kurang.push('nomor WhatsApp');
                    if (!f.alamat.value.trim()) kurang.push('alamat');
                    if (!f.wilayah.value) kurang.push('wilayah pengiriman');
                    if (!f.bayar.value) kurang.push('cara pembayaran');
                    if (kurang.length) {
                        alert('Mohon lengkapi dulu: ' + kurang.join(', ') + '.');
                        return false;
                    }
                    return true;
                }

                function salin(teks) {
                    if (navigator.clipboard && window.isSecureContext) {
                        return navigator.clipboard.writeText(teks).then(function () { return true; }, function () { return false; });
                    }
                    var t = document.createElement('textarea');
                    t.value = teks;
                    t.style.position = 'fixed';
                    t.style.opacity = '0';
                    document.body.appendChild(t);
                    t.select();
                    var ok = false;
                    try { ok = document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(t);
                    return Promise.resolve(ok);
                }

                ['input', 'change'].forEach(function (ev) {
                    Object.keys(f).forEach(function (k) { f[k].addEventListener(ev, tampilkan); });
                });

                // WhatsApp: pesan langsung terisi, tanpa tempel
                $('btn-wa').addEventListener('click', function () {
                    if (!lengkap()) return;
                    window.open('https://wa.me/' + D.wa + '?text=' + encodeURIComponent(pesan()), '_blank');
                });

                // Instagram: buka chat + salin teks otomatis (Instagram tidak mendukung teks terisi)
                $('btn-ig').addEventListener('click', function () {
                    if (!lengkap()) return;
                    var teks = pesan();
                    window.open('https://ig.me/m/' + D.ig, '_blank');
                    salin(teks).then(function (ok) {
                        if (ok) {
                            alert('Pesanan sudah disalin. Di chat Instagram, tempel (Ctrl + V) lalu kirim.');
                        } else {
                            prompt('Salin teks ini lalu tempel di chat Instagram:', teks);
                        }
                    });
                });

                tampilkan();
            })();
        </script>
    @endif
@endsection