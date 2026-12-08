
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'JANO')</title>

<link rel="icon" type="image/png" href="{{ asset('/images/jano-favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    @if (!View::hasSection('hideNavbar'))
        @include('partials.navbar')
    @endif

    <main>
        @yield('content')
    </main>

    @if (!View::hasSection('hideNavbar'))
        @include('partials.footer')
    @endif

</body>
</html>
