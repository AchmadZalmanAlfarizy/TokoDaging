@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<h3 class="mb-4">Dashboard Admin</h3>

<div class="row">
    <div class="col-md-4">
        <div class="card text-bg-primary mb-3">
            <div class="card-body">
                <h4>{{ $products }}</h4>
                <p>Total Produk</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-success mb-3">
            <div class="card-body">
                <h4>{{ $orders }}</h4>
                <p>Total Pesanan</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-bg-warning mb-3">
            <div class="card-body">
                <h4>{{ $users }}</h4>
                <p>Total User</p>
            </div>
        </div>
    </div>
</div>
@endsection
