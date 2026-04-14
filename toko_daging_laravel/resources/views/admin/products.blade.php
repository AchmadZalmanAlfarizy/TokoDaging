@extends('admin.layout')

@section('title', 'Produk')

@section('content')
<h3 class="mb-3">Kelola Produk</h3>

<a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">+ Tambah Produk</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Stok</th>
            <th width="15%">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($products as $p)
        <tr>
            <td>
                @if($p->gambar)
                <img src="{{ asset('storage/'.$p->gambar) }}" width="70">
                @else
                <span class="text-muted">Tidak Ada</span>
                @endif
            </td>
            <td>{{ $p->nama }}</td>
            <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
            <td>{{ $p->stok }}</td>
            <td>
                <a href="{{ route('admin.products.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Hapus produk ini?')" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $products->links() }}

@endsection
