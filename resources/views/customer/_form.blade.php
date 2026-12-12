@php($customer = $customer ?? null)

<div class="field">
    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $customer->nama ?? '') }}" required>
    @error('nama') <p class="hint" style="color:var(--pink-600);">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ old('email', $customer->email ?? '') }}">
    @error('email') <p class="hint" style="color:var(--pink-600);">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="telepon">Telepon / WhatsApp</label>
    <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $customer->telepon ?? '') }}" placeholder="08xxxxxxxxxx">
    @error('telepon') <p class="hint" style="color:var(--pink-600);">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label for="alamat">Alamat</label>
    <textarea id="alamat" name="alamat">{{ old('alamat', $customer->alamat ?? '') }}</textarea>
    @error('alamat') <p class="hint" style="color:var(--pink-600);">{{ $message }}</p> @enderror
</div>