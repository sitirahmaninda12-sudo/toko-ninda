@php $isEdit = isset($produk); @endphp

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- enctype wajib agar file gambar ikut terkirim --}}
<form action="{{ $isEdit ? route('produk.update', $produk->id) : route('produk.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="field">
        <label for="nama">Nama Produk</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $produk->nama ?? '') }}" required>
    </div>

    <div class="field">
        <label for="kategori_id">Kategori</label>
        <select id="kategori_id" name="kategori_id" required>
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" @selected((string) old('kategori_id', $produk->kategori_id ?? '') === (string) $k->id)>
                    {{ $k->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="1000" value="{{ old('harga', $produk->harga ?? '') }}" required>
    </div>

    <div class="field">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0" value="{{ old('stok', $produk->stok ?? 0) }}" required>
    </div>

    <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
    </div>

    <div class="field">
        <label for="gambar">Gambar Produk</label>
        @if ($isEdit && $produk->gambar)
            <img class="thumb" src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" width="96" height="96" style="margin-bottom:8px;">
        @endif
        <input type="file" id="gambar" name="gambar" accept="image/*">
        <div class="hint">Format jpg, jpeg, atau png, maksimal 2 MB.{{ $isEdit ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
    </div>

    <div class="actions">
        <button type="submit" class="btn">{{ $isEdit ? 'Update' : 'Simpan' }}</button>
        <a class="btn btn-soft" href="{{ route('produk.index') }}">Batal</a>
    </div>
</form>