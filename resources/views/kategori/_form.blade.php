@php $isEdit = isset($kategori); @endphp

@if ($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $isEdit ? route('kategori.update', $kategori) : route('kategori.store') }}" method="POST">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="field">
        <label for="nama">Nama Kategori</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $kategori->nama ?? '') }}" required>
    </div>

    <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    </div>

    <div class="actions">
        <button type="submit" class="btn">{{ $isEdit ? 'Update' : 'Simpan' }}</button>
        <a class="btn btn-soft" href="{{ route('kategori.index') }}">Batal</a>
    </div>
</form>