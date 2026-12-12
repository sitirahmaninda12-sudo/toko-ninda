@extends('layouts.tokoninda')

@section('title', $customer->nama)

@section('content')
    @php
        $nomor = preg_replace('/\D/', '', (string) $customer->telepon);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
    @endphp

    <div class="page-head">
        <h1>{{ $customer->nama }}</h1>
        <a href="{{ route('customer.index') }}" class="btn btn-soft">&larr; Kembali</a>
    </div>

    <div class="card form-card">
        <table>
            <tbody>
                <tr>
                    <th>Email</th>
                    <td>{{ $customer->email ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>{{ $customer->telepon ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td style="white-space:pre-line;">{{ $customer->alamat ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Terdaftar</th>
                    <td>{{ $customer->created_at?->format('d/m/Y') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="actions">
            @if ($nomor !== '')
                <a href="https://wa.me/{{ $nomor }}" target="_blank" rel="noopener" class="btn">Hubungi via WhatsApp</a>
            @endif
            <a href="{{ route('customer.edit', $customer) }}" class="btn btn-soft">Edit</a>
            <form class="inline" method="POST" action="{{ route('customer.destroy', $customer) }}"
                  onsubmit="return confirm('Hapus customer ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-pink">Hapus</button>
            </form>
        </div>
    </div>
@endsection