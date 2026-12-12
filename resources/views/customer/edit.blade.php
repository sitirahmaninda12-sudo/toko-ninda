@extends('layouts.tokoninda')

@section('title', 'Edit Customer')

@section('content')
    <div class="page-head">
        <h1>Edit Customer</h1>
    </div>

    <form method="POST" action="{{ route('customer.update', $customer) }}" class="card form-card">
        @csrf
        @method('PUT')
        @include('customer._form')

        <div class="actions">
            <button type="submit" class="btn btn-pink">Perbarui</button>
            <a href="{{ route('customer.show', $customer) }}" class="btn btn-soft">Batal</a>
        </div>
    </form>
@endsection