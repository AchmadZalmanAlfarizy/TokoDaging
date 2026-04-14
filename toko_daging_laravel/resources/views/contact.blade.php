@extends('layouts.app')

@section('title', 'contact')

@section('content')

<div class="heading">
   <h3>contact us</h3>
   <p> <a href="{{ route('home') }}">home</a> / contact </p>
</div>

<section class="contact">

   {{-- form sama seperti contact.php lama --}}
   <form action="{{ route('contact.send') }}" method="post">
      @csrf
      <h3>Buat Pesan!</h3>

      <input type="text"
             name="name"
             required
             placeholder="enter your name"
             class="box"
             value="{{ old('name') }}">

      <input type="email"
             name="email"
             required
             placeholder="enter your email"
             class="box"
             value="{{ old('email') }}">

      <input type="number"
             name="number"
             required
             placeholder="enter your number"
             class="box"
             value="{{ old('number') }}">

      <textarea name="message"
                class="box"
                placeholder="enter your message"
                cols="30"
                rows="10">{{ old('message') }}</textarea>

      <input type="submit" value="send message" name="send" class="btn">
   </form>

</section>

@endsection
