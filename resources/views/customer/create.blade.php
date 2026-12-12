@extends('layouts.tokoninda')

@section('title', 'Tambah Customer')

@section('content')
    <div class="page-head">
        <h1>Tambah Customer</h1>
    </div>

    <form method="POST" action="{{ route('customer.store') }}" class="card form-card">
        @csrf
        @include('customer._form')

        <div class="actions">
            <button type="submit" class="btn btn-pink">Simpan</button>
            <a href="{{ route('customer.index') }}" class="btn btn-soft">Batal</a>
        </div>
    </form>
@endsection