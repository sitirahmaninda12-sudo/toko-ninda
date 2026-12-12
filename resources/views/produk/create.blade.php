@extends('layouts.tokoninda')

@section('title', 'Tambah Produk')

@section('content')
    <div class="page-head"><h1>Tambah Produk Baru</h1></div>
    <div class="card form-card">
        @include('produk._form')
    </div>
@endsection