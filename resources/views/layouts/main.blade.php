<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf_token" content="{{ csrf_token() }}" />
    <link rel="icon" href="images/favicon.png">
    
   @include('layouts.css')
   @stack('css')

    <title>PURPE CAN APPAREL</title>
  </head>

  <body>
    <div class="wrapper">
    
@include('layouts.header')
@yield('content')
@include('layouts.footer')
@include('layouts.script')
@stack('js')

    </div>
</body>
</html>


