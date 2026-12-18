<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">
    <title>Park and Go</title>
    <link rel="stylesheet" href="{{ asset('assets/css/parkandgo.css') }}">
    @stack('head')
</head>
<body class="{{ $class ?? '' }} @auth pg-shell @endauth">
    @guest
        @yield('content')
    @endguest

    @auth
        @include('layouts.navbars.auth.sidenav')
        <main class="pg-main" id="main-content">
            @yield('content')
        </main>
    @endauth

    <script src="{{ asset('assets/js/parkandgo.js') }}" defer></script>
    @stack('js')
</body>
</html>
