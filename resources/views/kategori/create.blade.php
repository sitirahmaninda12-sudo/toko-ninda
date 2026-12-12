@extends('layouts.tokoninda')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="page-head"><h1>Tambah Kategori</h1></div>
    <div class="card form-card">
        @include('kategori._form')
    </div>
@endsection