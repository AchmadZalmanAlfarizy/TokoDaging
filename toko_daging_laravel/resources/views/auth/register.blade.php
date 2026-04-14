@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<section class="form-container">

   <form action="{{ route('register.post') }}" method="POST">
      @csrf
      <h3>register</h3>

      {{-- tampilkan error validasi --}}
      @if ($errors->any())
         <div class="message" style="margin-bottom: 1rem;">
            @foreach ($errors->all() as $error)
               <span>{{ $error }}</span><br>
            @endforeach
         </div>
      @endif

      <input 
         type="text" 
         name="name" 
         class="box" 
         placeholder="nama lengkap" 
         value="{{ old('name') }}" 
         required
      >

      <input 
         type="email" 
         name="email" 
         class="box" 
         placeholder="email" 
         value="{{ old('email') }}" 
         required
      >

      <input 
         type="password" 
         name="password" 
         class="box" 
         placeholder="password" 
         required
      >

      <input 
         type="password" 
         name="password_confirmation" 
         class="box" 
         placeholder="konfirmasi password" 
         required
      >

      <button type="submit" class="btn">register</button>

      <p>sudah punya akun? <a href="{{ route('login') }}">login</a></p>
   </form>

</section>

@endsection
