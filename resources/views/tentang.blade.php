@extends('layouts.tokoninda')

@section('title', 'Tentang')

@section('content')
    <div class="card">
        <h1>Tentang {{ $nama }}</h1>
        <p>{{ $nama }} menjual berbagai produk rajutan buatan tangan: tas, selimut, sarung bantal, alas meja, sarung botol minum, jaket, dan gantungan kunci.</p>
        <p class="muted">Setiap produk dikerjakan dengan teliti agar nyaman dipakai dan cantik dipandang.</p>
    </div>
@endsection