@extends('layouts.app')

@section('title', 'diskon')

@section('content')

<div class="heading">
   <h3>Diskon Hari Raya Idul Fitri!</h3>
   <p class="small-text">Jangan lewatkan kesempatan ini!</p>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         {{-- pastikan file ada di public/images/idulfitri.jpg --}}
         <img src="{{ asset('images/idulfitri.jpg') }}" alt="diskon">
      </div>

      <div class="content">
         <h3>DISCOUNT HARI RAYA!</h3>

         <p>
            Selamat Hari Raya Idul Fitri! Kami berbagi kebahagiaan dengan memberikan potongan harga 
            <strong>70%</strong> untuk pembelian minimal Rp 200.000.
            Jangan lewatkan kesempatan ini untuk mendapatkan produk favorit Anda dengan harga terbaik. 
            Segera belanja dan rasakan kemeriahannya bersama kami! 🎉✨  
            Promo berlaku selama periode Hari Raya Idul Fitri.  
            Ayo, manfaatkan penawaran istimewa ini sekarang juga!
         </p>

         <a href="{{ route('shop') }}" class="btn">Belanja Sekarang</a>
      </div>

   </div>

</section>

@endsection
