<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('titulo')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.scss', 'resources/js/app.js'])
    @endif
</head>

<body class="container-fluid min-vh-100 p-0">
    <header>
        <div class="col-12 p-0">
            @include('admin.partial.header')
        </div>
    </header>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    @include('partial.success-error-toast')
    @stack('scripts')
</body>

</html>
