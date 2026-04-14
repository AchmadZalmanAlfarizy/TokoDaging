@extends('admin.layout')

@section('title', 'User')

@section('content')
<h3 class="mb-3">Daftar User</h3>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Bergabung</th>
            <th width="10%">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->created_at }}</td>
            <td>
                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Hapus user ini?')" class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $users->links() }}

@endsection
