@extends('layouts.app')

@section('title', 'home')

@section('content')

<section class="home">

   <div class="content">
      <h3>Belanja Udang Mudah &amp; Murah di <b>DagingkuId!</b></h3>
      <p>Menyediakan daging berkualitas dengan harga terjangkau dan pengiriman cepat</p>
      {{-- di PHP lama: discover more -> about --}}
      <a href="{{ route('about') }}" class="white-btn">discover more</a>
   </div>

</section>

<section class="products">

   <h1 class="title">Daftar Produk</h1>

   <div class="box-container">

      @forelse ($products as $product)
         @php
             // kalau di DB masih ada prefix 'uploaded_img/', buang dulu
             $img = str_replace('uploaded_img/', '', $product->image);
         @endphp

         <form action="{{ route('cart.add', $product->id) }}" method="post" class="box">
            @csrf

            {{-- harga di pojok kiri atas, sama seperti project lama --}}
            <div class="price">Rp{{ $product->price }}/-</div>

            <div class="image">
               <img src="{{ asset('images/' . $img) }}" alt="{{ $product->name }}">
            </div>

            <div class="name">{{ $product->name }}</div>

            <input type="number" min="1" name="quantity" value="1" class="qty">

            {{-- hidden field untuk CartController --}}
            <input type="hidden" name="product_name" value="{{ $product->name }}">
            <input type="hidden" name="product_price" value="{{ $product->price }}">
            <input type="hidden" name="product_image" value="{{ $img }}">

            <input type="submit" value="Add To Cart" class="btn">
         </form>
      @empty
         <p class="empty">Tidak ada produk yang ditambahkan!</p>
      @endforelse

   </div>

   <div class="load-more" style="margin-top: 2rem; text-align:center">
      <a href="{{ route('shop') }}" class="option-btn">Load more</a>
   </div>

</section>

<section class="about">

   <div class="flex">

      <div class="image">
         {{-- pastikan daging.png ada di public/images/daging.png --}}
         <img src="{{ asset('images/daging.png') }}" alt="daging">
      </div>

      <div class="content">
         <h3>about us</h3>
         <p>
            <b>DagingkuId</b> hadir dengan komitmen menyediakan daging segar, halal, dan berkualitas premium 
            langsung dari sumber terbaik. Dengan proses pemilihan yang teliti dan pengemasan higienis, 
            kami memastikan setiap potongan daging yang Anda terima selalu segar, sehat, dan aman dikonsumsi
         </p>
         {{-- di PHP lama: read more -> about --}}
         <a href="{{ route('about') }}" class="btn">read more</a>
      </div>

   </div>

</section>

<section class="home-contact">

   <div class="content">
      <h3>have any questions?</h3>
      <p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami</p>
      <a href="{{ route('contact') }}" class="white-btn">contact us</a>
   </div>

</section>

@endsection
