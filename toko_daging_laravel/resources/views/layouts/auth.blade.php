<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>@yield('title', 'Auth')</title>
   <meta name="viewport" content="width=device-width, initial-scale=1.0">

   {{-- CSS --}}
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

   {{-- KONTEN TANPA HEADER & FOOTER --}}
   @yield('content')

</body>
</html>
