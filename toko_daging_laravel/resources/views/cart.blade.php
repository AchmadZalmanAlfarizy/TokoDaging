@extends('layouts.app')

@section('title', 'Cart')

@section('content')

<div class="heading">
   <h3>shopping cart</h3>
   <p> <a href="{{ route('home') }}">home</a> / cart </p>
</div>

<section class="shopping-cart">

   <h1 class="title">produk ditambahkan</h1>

   <div class="box-container">
      @php
         // pastikan variabel $grandTotal selalu ada
         $grand_total = $grandTotal ?? 0;
      @endphp

      @forelse ($cartItems as $item)
         <div class="box">
            {{-- tombol hapus item (ikon X) --}}
            <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('hapus produk ini di keranjang?');">
               @csrf
               <button type="submit" class="fas fa-times" style="border:none; background:none; cursor:pointer;"></button>
            </form>

            <img src="{{ asset('uploaded_img/' . $item->image) }}" alt="{{ $item->name }}">
            <div class="name">{{ $item->name }}</div>

            {{-- Price pakai format yang sama dengan project lama --}}
            <div class="price">${{ $item->price }}/-</div>

            {{-- Form update quantity --}}
            <form action="{{ route('cart.update', $item->id) }}" method="POST">
               @csrf
               <input type="number" min="1" name="cart_quantity" value="{{ $item->quantity }}">
               <input type="submit" name="update_cart" value="update" class="option-btn">
            </form>

            <div class="sub-total">
               sub total : 
               <span>
                  Rp{{ $item->price * $item->quantity }},00
               </span>
            </div>
         </div>
      @empty
         <p class="empty">keranjangmu kosong</p>
      @endforelse
   </div>

   <div style="margin-top: 2rem; text-align:center;">
      <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Hapus semua dari keranjang?');">
         @csrf
         <button type="submit" class="delete-btn {{ $grand_total > 1 ? '' : 'disabled' }}">
            delete all
         </button>
      </form>
   </div>

   <div class="cart-total">
      <p>grand total : <span>Rp{{ $grand_total }}/-</span></p>
      <div class="flex">
         <a href="{{ route('shop') }}" class="option-btn">continue shopping</a>
         <a href="{{ route('checkout') }}" class="btn {{ $grand_total > 1 ? '' : 'disabled' }}">checkout</a>
      </div>
   </div>

</section>

@endsection
