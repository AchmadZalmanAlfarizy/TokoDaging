@extends('layouts.app')

@section('title', 'Shop')

@section('content')

<div class="heading">
   <h3>shop</h3>
   <p> <a href="{{ route('home') }}">home</a> / shop </p>
</div>

<section class="products">

   <h1 class="title">Daftar Produk</h1>

   <div class="box-container">

      @forelse ($products as $product)
         @php
            // kalau di DB masih tersimpan "uploaded_img/namafile.jpg", buang prefix-nya
            $img = str_replace('uploaded_img/', '', $product->image);
         @endphp

         <form action="{{ route('cart.add', $product->id) }}" method="post" class="box">
            @csrf

            {{-- HARGA DI POJOK ATAS --}}
            <div class="price">Rp{{ $product->price }}/-</div>

            {{-- WRAPPER IMAGE DENGAN FRAME --}}
            <div class="image">
               <img src="{{ asset('images/' . $img) }}" alt="{{ $product->name }}">
            </div>

            <div class="name">{{ $product->name }}</div>

            <input type="number" min="1" name="quantity" value="1" class="qty">

            {{-- hidden field (kalau CartController masih pakai name/price/image dari request) --}}
            <input type="hidden" name="product_name" value="{{ $product->name }}">
            <input type="hidden" name="product_price" value="{{ $product->price }}">
            <input type="hidden" name="product_image" value="{{ $img }}">

            <input type="submit" value="Add To Cart" class="btn">
         </form>
      @empty
         <p class="empty">Tidak ada produk yang ditambahkan!</p>
      @endforelse

   </div>

</section>

@endsection
