@extends('layouts.app')

@section('title', 'Orders')

@section('content')

<div class="heading">
   <h3>your orders</h3>
   <p> <a href="{{ route('home') }}">home</a> / orders </p>
</div>

<section class="placed-orders">

   <h1 class="title">Pesanan</h1>

   <div class="box-container">

      @forelse ($orders as $order)
         <div class="box">
            <p> tgl pesanan : <span>{{ $order->placed_on }}</span> </p>
            <p> name : <span>{{ $order->name }}</span> </p>
            <p> number : <span>{{ $order->number }}</span> </p>
            <p> alamat : <span>{{ $order->address }}</span> </p>
            <p> metode pembayaran : <span>{{ $order->method }}</span> </p>
            <p> pesananmu : <span>{{ $order->total_products }}</span> </p>
            <p> total harga : 
               <span>Rp{{ $order->total_price }},00</span> 
            </p>
            @php
               $statusColor = $order->payment_status == 'pending' ? 'red' : 'green';
            @endphp
            <p> status pembayaran : 
               <span style="color:{{ $statusColor }};">
                  {{ $order->payment_status }}
               </span> 
            </p>
         </div>
      @empty
         <p class="empty">Tidak ada pesanan disini!</p>
      @endforelse

   </div>

</section>

@endsection
