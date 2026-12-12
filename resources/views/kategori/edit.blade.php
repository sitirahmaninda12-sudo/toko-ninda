@extends('layouts.tokoninda')

@section('title', 'Edit Kategori')

@section('content')
    <div class="page-head"><h1>Edit Kategori: {{ $kategori->nama }}</h1></div>
    <div class="card form-card">
        @include('kategori._form')
    </div>
@endsection