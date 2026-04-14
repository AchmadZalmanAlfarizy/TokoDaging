@extends('admin.layout')

@section('title', 'Pesan Masuk')

@section('content')
<h3 class="mb-3">Pesan Masuk</h3>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
            <th>Tanggal</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($messages as $m)
        <tr>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->email }}</td>
            <td>{{ $m->pesan }}</td>
            <td>{{ $m->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $messages->links() }}

@endsection
