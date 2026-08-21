<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Eli Fishing Store

    </title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
</head>
<body class="bg-gray-100 text-gray-900">
    @include('partials.navigation')

    <div class="max-w-6xl mx-auto px-4 py-6">
        @include('partials.alerts')
        @yield('content')
    </div>

    <footer class="text-center text-gray-500 text-sm py-6">
        &copy; {{ date('Y') }} Eli Fishing Store &amp; Inventory System
    </footer>

    @yield('scripts')
</body>
</html>
