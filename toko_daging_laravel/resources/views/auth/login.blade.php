@extends('layouts.auth')

@section('title', 'login')

@section('content')

{{-- pesan error / info seperti versi PHP lama --}}
@if ($errors->any())
   <div class="message">
      @foreach ($errors->all() as $error)
         <span>{{ $error }}</span>
      @endforeach
      <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
   </div>
@endif

@if (session('message'))
   <div class="message">
      <span>{{ session('message') }}</span>
      <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
   </div>
@endif

<div class="form-container">

   <form action="{{ route('login.post') }}" method="post">
      @csrf
      <h3>login</h3>

      <input 
         type="email" 
         name="email" 
         placeholder="enter your email" 
         required 
         class="box"
         value="{{ old('email') }}"
      >

      <input 
         type="password" 
         name="password" 
         placeholder="enter your password" 
         required 
         class="box"
      >

      <input type="submit" name="submit" value="login" class="btn">

      <p>Don't have an account? 
         <a href="{{ route('register') }}">register now</a>
      </p>
   </form>

</div>

@endsection
