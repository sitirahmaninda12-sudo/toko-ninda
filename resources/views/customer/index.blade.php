@extends('layouts.tokoninda')

@section('title', 'Customer')

@section('content')
    <div class="page-head">
        <h1>Customer</h1>
        <a href="{{ route('customer.create') }}" class="btn btn-pink">+ Tambah Customer</a>
    </div>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customers->firstItem() + $loop->index }}</td>
                        <td>
                            {{-- Nama customer: bisa diklik, membuka halaman detail --}}
                            <a href="{{ route('customer.show', $customer) }}"
                               style="font-weight:700; color:var(--pink-600);"
                               title="Lihat detail {{ $customer->nama }}">
                                {{ $customer->nama }}
                            </a>
                        </td>
                        <td>{{ $customer->telepon ?: '-' }}</td>
                        <td>{{ $customer->email ?: '-' }}</td>
                        <td class="nowrap">
                            <a href="{{ route('customer.edit', $customer) }}" class="btn btn-soft btn-sm">Edit</a>
                            <form class="inline" method="POST" action="{{ route('customer.destroy', $customer) }}"
                                  onsubmit="return confirm('Hapus customer ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-pink btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="muted" style="text-align:center;">Belum ada customer.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager-wrap">
        {{ $customers->links('vendor.pagination.tokoninda') }}
    </div>
@endsection