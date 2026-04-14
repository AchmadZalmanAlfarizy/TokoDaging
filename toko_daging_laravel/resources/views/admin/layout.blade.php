<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Panel</a>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link">Produk</a></li>
            <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link">Pesanan</a></li>
            <li class="nav-item"><a href="{{ route('admin.users.index') }}" class="nav-link">User</a></li>
            <li class="nav-item"><a href="{{ route('admin.contacts.index') }}" class="nav-link">Kontak</a></li>
            <li class="nav-item">
                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-danger ms-2">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</nav>

<div class="container">
    @yield('content')
</div>

</body>
</html>
