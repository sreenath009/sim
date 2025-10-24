<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Esimira')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="scrollbar-hide">

    {{-- Header --}}
    @include('includes.header') {{-- corrected path --}}

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('includes.footer') {{-- corrected path --}}

    {{-- Additional Scripts --}}
    @stack('scripts')
</body>
</html>
