<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>@yield('title', 'DagingkuId')</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   {{-- CSS --}}
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

{{-- ============================= --}}
{{-- MESSAGE ALERT (DARI SESSION) --}}
{{-- ============================= --}}
@if(!request()->routeIs('login', 'register') && session('message'))
   <div class="message">
      <span>{{ session('message') }}</span>
      <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
   </div>
@endif

{{-- ============================= --}}
{{-- HEADER (disembunyikan di login & register) --}}
{{-- ============================= --}}
@if(!request()->routeIs('login', 'register'))
<header class="header">

   {{-- HEADER 1 --}}
   <div class="header-1">
      <div class="flex">
         <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-linkedin"></a>
         </div>

         {{-- LOGIN / REGISTER --}}
         @guest
            <p> new 
               <a href="{{ route('login') }}">login</a> | 
               <a href="{{ route('register') }}">register</a> 
            </p>
         @endguest
      </div>
   </div>

   {{-- HEADER 2 --}}
   <div class="header-2">
      <div class="flex">

         {{-- LOGO --}}
         <a href="{{ route('home') }}" class="logo">DagingkuId.</a>

         {{-- NAVBAR --}}
         <nav class="navbar">
            <a href="{{ route('home') }}">home</a>
            <a href="{{ route('about') }}">about</a>
            <a href="{{ route('shop') }}">shop</a>
            <a href="{{ route('contact') }}">contact</a>

            @auth
               <a href="{{ route('orders') }}">orders</a>
               <a href="{{ route('diskon') }}">discount</a>
            @endauth
         </nav>

         {{-- ICONS --}}
         <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <a href="{{ route('search') }}" class="fas fa-search"></a>
            <div id="user-btn" class="fas fa-user"></div>

            {{-- CART COUNT --}}
            @php
               $cartCount = auth()->check()
                  ? \App\Models\Cart::where('user_id', auth()->id())->count()
                  : 0;
            @endphp

            @auth
            <a href="{{ route('cart') }}">
               <i class="fas fa-shopping-cart"></i> 
               <span>({{ $cartCount }})</span>
            </a>
            @endauth
         </div>

         {{-- USER BOX --}}
         @auth
         <div class="user-box">
            <p>username : <span>{{ auth()->user()->name }}</span></p>
            <p>email : <span>{{ auth()->user()->email }}</span></p>

            <form action="{{ route('logout') }}" method="POST">
               @csrf
               <button type="submit" class="delete-btn">logout</button>
            </form>
         </div>
         @endauth

      </div>
   </div>

</header>
@endif

{{-- ============================= --}}
{{-- KONTEN HALAMAN --}}
{{-- ============================= --}}
<main>
   @yield('content')
</main>

{{-- ============================= --}}
{{-- FOOTER (disembunyikan di login & register) --}}
{{-- ============================= --}}
@if(!request()->routeIs('login', 'register'))
<section class="footer">

   <div class="box-container">

      <div class="box">
         <h3>quick links</h3>
         <a href="{{ route('home') }}">home</a>
         <a href="{{ route('about') }}">about</a>
         <a href="{{ route('shop') }}">shop</a>
         <a href="{{ route('contact') }}">contact</a>
      </div>

      <div class="box">
         <h3>extra links</h3>

         @guest
            <a href="{{ route('login') }}">login</a>
            <a href="{{ route('register') }}">register</a>
         @endguest

         @auth
            <a href="{{ route('cart') }}">cart</a>
            <a href="{{ route('orders') }}">orders</a>
         @endauth
      </div>

      <div class="box">
         <h3>contact info</h3>
         <p> <i class="fas fa-phone"></i> 0878 3421 4583 </p>
         <p> <i class="fas fa-phone"></i> 0822 5642 4561 </p>
         <p> <i class="fas fa-envelope"></i> web@gmail.com.com </p>
         <p> <i class="fas fa-map-marker-alt"></i> Batu, Indonesia - 65222 </p>
      </div>

      <div class="box">
         <h3>follow us</h3>
         <a href="#"> <i class="fab fa-facebook-f"></i> facebook </a>
         <a href="#"> <i class="fab fa-twitter"></i> twitter </a>
         <a href="#"> <i class="fab fa-instagram"></i> instagram </a>
         <a href="#"> <i class="fab fa-linkedin"></i> linkedin </a>
      </div>

   </div>

   <p class="credit">
      &copy; copyright @ {{ date('Y') }} by <span>WEB H</span>
   </p>

</section>
@endif

{{-- JS --}}
<script src="{{ asset('js/script.js') }}"></script>

</body>
</html>
