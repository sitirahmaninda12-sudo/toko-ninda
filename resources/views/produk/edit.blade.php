@extends('layouts.tokoninda')

@section('title', 'Edit Produk')

@section('content')
    <div class="page-head"><h1>Edit Produk: {{ $produk->nama }}</h1></div>
    <div class="card form-card">
        @include('produk._form')
    </div>
@endsection