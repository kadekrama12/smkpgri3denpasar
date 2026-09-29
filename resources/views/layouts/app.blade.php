<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Website Resmi SMK PGRI 3 Denpasar">

    <title>
        @yield('title', 'SMK PGRI 3 Denpasar')
    </title>

    {{-- Google Fonts --}}
    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
          rel="stylesheet">

    {{-- Bootstrap 5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    {{-- CSS --}}
    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.css"
>

    @stack('styles')
  

</head>

<body>

    @if(isset($specialNavbar))

    @include($specialNavbar)

@else

    @include('partials.navbar')

@endif


    {{-- Content --}}
    @yield('content')


    {{-- Footer --}}
    @include('partials.footer')


   <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script
    src="https://cdn.jsdelivr.net/npm/pannellum@2.5.6/build/pannellum.js">
</script>

<script src="{{ asset('js/script.js') }}"></script>   


</body>

</html>