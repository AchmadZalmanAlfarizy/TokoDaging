@extends('layouts.app')

@section('title', 'About')

@section('content')

<div class="heading">
   <h3>about us</h3>
   <p> <a href="{{ route('home') }}">home</a> / about </p>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         {{-- pastikan file-nya ada di public/images/about.jpg --}}
         <img src="{{ asset('images/about.jpg') }}" alt="about">
      </div>

      <div class="content">
         <h3>why choose me?</h3>
         <p>
            Kami menyediakan berbagai pilihan daging sapi berkualitas tinggi yang diproses 
            dengan standar profesional untuk menjaga kesegaran dan cita rasa terbaik. Dari 
            potongan daging premium yang empuk hingga daging giling segar, setiap produk 
            kami dipilih dengan cermat dari peternakan terbaik dan melalui proses yang higienis
         </p>
         <a href="{{ route('contact') }}" class="btn">contact us</a>
      </div>

   </div>

</section>

<section class="reviews">

   <h1 class="title">Review Pelanggan</h1>

   <div class="box-container">

      <div class="box">
         <img src="{{ asset('images/pic-1.png') }}" alt="Johan">
         <p>
            Saya sangat puas belanja di DagingkuId. Dagingnya benar-benar segar, bersih, dan kualitas premium. 
            Masakan saya jadi jauh lebih enak! Pengiriman juga cepat. Terima kasih, DagingkuId!
         </p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Johan</h3>
      </div>

      <div class="box">
         <img src="{{ asset('images/pic-2.png') }}" alt="Manuela">
         <p>
            Belanja daging jadi lebih mudah sejak kenal DagingkuId. Tinggal klik, daging segar langsung diantar ke rumah. 
            Sangat membantu untuk yang sibuk seperti saya!
         </p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Manuela</h3>
      </div>

      <div class="box">
         <img src="{{ asset('images/pic-3.png') }}" alt="Erlangga">
         <p>
            Sudah beberapa kali beli di DagingkuId, dan tidak pernah kecewa. Harganya ramah di kantong, 
            tapi kualitas dagingnya premium. Sangat recommended!
         </p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Erlangga</h3>
      </div>

   </div>

</section>

@endsection
