@extends('layouts.app')

@section('title', 'search page')

@section('content')

<div class="heading">
   <h3>search page</h3>
   <p> <a href="{{ route('home') }}">home</a> / search </p>
</div>

<section class="search-form">
   <form action="{{ route('search') }}" method="GET">
      <input type="text"
             name="search"
             placeholder="search products..."
             class="box"
             value="{{ request('search') }}">
      <input type="submit" name="submit" value="search" class="btn">
   </form>
</section>

<section class="products" style="padding-top: 0;">

   <div class="box-container">

      @if(request()->filled('search'))
         @if($products->count())
            @foreach($products as $product)
               @php
                   // samakan cara ambil gambar dengan home/shop (pakai folder public/images)
                   $img = str_replace('uploaded_img/', '', $product->image);
               @endphp

               <form action="{{ route('cart.add', $product->id) }}" method="post" class="box">
                  @csrf

                  {{-- gambar produk --}}
                  <div class="image">
                     <img src="{{ asset('images/' . $img) }}" alt="{{ $product->name }}" class="image">
                  </div>

                  <div class="name">{{ $product->name }}</div>

                  {{-- harga: samakan dengan halaman lain (Rp.../-) --}}
                  <div class="price">Rp{{ $product->price }}/-</div>

                  <input type="number" class="qty" name="quantity" min="1" value="1">

                  {{-- hidden field untuk CartController --}}
                  <input type="hidden" name="product_name" value="{{ $product->name }}">
                  <input type="hidden" name="product_price" value="{{ $product->price }}">
                  <input type="hidden" name="product_image" value="{{ $img }}">

                  <input type="submit" class="btn" value="add to cart">
               </form>
            @endforeach
         @else
            <p class="empty">no result found!</p>
         @endif
      @else
         <p class="empty">search something!</p>
      @endif

   </div>

</section>

@endsection
