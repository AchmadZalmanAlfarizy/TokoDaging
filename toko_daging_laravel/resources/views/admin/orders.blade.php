@extends('admin.layout')

@section('title', 'Pesanan')

@section('content')
<h3 class="mb-3">Daftar Pesanan</h3>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Pemesan</th>
            <th>Total</th>
            <th>Tanggal</th>
            <th width="10%">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($orders as $o)
        <tr>
            <td>{{ $o->id }}</td>
            <td>{{ $o->nama }}</td>
            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td>{{ $o->created_at }}</td>
            <td>
                <a href="{{ route('admin.orders.show', $o->id) }}" class="btn btn-sm btn-info">Detail</a>

                <form action="{{ route('admin.orders.destroy', $o->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Hapus pesanan ini?')" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $orders->links() }}

@endsection
