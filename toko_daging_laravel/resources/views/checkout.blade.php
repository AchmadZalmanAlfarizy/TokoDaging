@extends('layouts.app')

@section('title', 'checkout')

@section('content')

<div class="heading">
   <h3>checkout</h3>
   <p> <a href="{{ route('home') }}">home</a> / checkout </p>
</div>

<section class="display-order">

   @php
      $grand_total = $grandTotal ?? 0;
   @endphp

   @forelse ($cartItems as $item)
      @php
         $total_price = $item->price * $item->quantity;
      @endphp
      <p>
         {{ $item->name }}
         <span>
            ({{ 'Rp'.$item->price.'/-'.' x '.$item->quantity }})
         </span>
      </p>
   @empty
      <p class="empty">keranjangmu kosong</p>
   @endforelse

   <div class="grand-total">
      jumlah total : <span>Rp{{ $grand_total }},00</span>
   </div>

</section>

<section class="checkout">

   <form action="{{ route('checkout.place') }}" method="POST">
      @csrf
      <h3>Pesan disini</h3>

      {{-- tampilkan error validasi kalau ada --}}
      @if ($errors->any())
         <div class="message" style="margin-bottom:1rem;">
            @foreach ($errors->all() as $error)
               <span>{{ $error }}</span><br>
            @endforeach
         </div>
      @endif

      {{-- tampilkan flash message kalau ada (misal keranjang kosong / pesanan sudah ada) --}}
      @if (session('message'))
         <div class="message" style="margin-bottom:1rem;">
            <span>{{ session('message') }}</span>
         </div>
      @endif

      <div class="flex">
         <div class="inputBox">
            <span>your name :</span>
            <input type="text" name="name" required placeholder="enter your name"
                   value="{{ old('name', auth()->user()->name ?? '') }}">
         </div>

         <div class="inputBox">
            <span>your number :</span>
            <input type="number" name="number" required placeholder="enter your number"
                   value="{{ old('number') }}">
         </div>

         <div class="inputBox">
            <span>payment method :</span>
            <select name="method">
               <option value="cash on delivery" {{ old('method') == 'cash on delivery' ? 'selected' : '' }}>cash on delivery</option>
               <option value="credit card" {{ old('method') == 'credit card' ? 'selected' : '' }}>credit card</option>
               <option value="paypal" {{ old('method') == 'paypal' ? 'selected' : '' }}>paypal</option>
               <option value="paytm" {{ old('method') == 'paytm' ? 'selected' : '' }}>ATM</option>
            </select>
         </div>

         <div class="inputBox">
            <span>address line 01 :</span>
            <input type="number" min="0" name="flat" required placeholder="e.g. No."
                   value="{{ old('flat') }}">
         </div>

         <div class="inputBox">
            <span>address line 02 :</span>
            <input type="text" name="street" required placeholder="e.g. street name"
                   value="{{ old('street') }}">
         </div>

         <div class="inputBox">
            <span>city :</span>
            <input type="text" name="city" required placeholder="e.g. Surabaya"
                   value="{{ old('city') }}">
         </div>

         <div class="inputBox">
            <span>state :</span>
            <select name="state">
               @php
                  $states = [
                     'Aceh','Sumatra Utara','Sumatra Barat','Riau','Kepulauan Riau','Jambi',
                     'Sumatra Selatan','Bangka Belitung','Bengkulu','Lampung','DKI Jakarta',
                     'Jawa Barat','Jawa Tengah','Jawa Timur','DI Yogyakarta','Bali',
                     'Nusa Tenggara Barat','Nusa Tenggara Timur','Kalimantan Barat',
                     'Kalimantan Tengah','Kalimantan Selatan','Kalimantan Timur','Kalimantan Utara',
                     'Sulawesi Utara','Sulawesi Tengah','Sulawesi Selatan','Sulawesi Tenggara',
                     'Gorontalo','Sulawesi Barat','Maluku','Maluku Utara','Papua','Papua Barat',
                     'Papua Barat Daya','Papua Selatan','Papua Pegunungan','Papua Tengah'
                  ];
               @endphp
               @foreach ($states as $state)
                  <option value="{{ $state }}" {{ old('state') == $state ? 'selected' : '' }}>
                     {{ $state }}
                  </option>
               @endforeach
            </select>
         </div>

         <div class="inputBox">
            <span>country :</span>
            <input type="text" name="country" required placeholder="e.g. Indonesia"
                   value="{{ old('country', 'Indonesia') }}">
         </div>

         <div class="inputBox">
            <span>pin code :</span>
            <input type="number" min="0" name="pin_code" required placeholder="e.g. 123456"
                   value="{{ old('pin_code') }}">
         </div>
      </div>

      <input type="submit" value="order now" class="btn" name="order_btn">

   </form>

</section>

@endsection
