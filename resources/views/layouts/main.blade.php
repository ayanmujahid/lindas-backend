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

    <title>Love Of Fashion - Welcome To Our Online Store. Happy Shopping.</title>
  </head>

  <body>
    <div class="wrapper">
    
@include('layouts.header')
@yield('content')
@include('layouts.footer')
@include('layouts.script')
@stack('js')

    </div>
    
    <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: @json(session('success')),
            position: 'top-end',
            toast: true,
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: @json(session('error')),
            position: 'top-end',
            toast: true,
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true
        });
    @endif
</script>

</body>
</html>


