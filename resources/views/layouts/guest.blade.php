<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Eli Fishing Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- debug purpose -->
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md px-4">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold">Eli Fishing Store</h2>
            <p class="text-gray-500 text-sm">Fishing Tools, Sales &amp; Inventory Management</p>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            @include('partials.alerts')
            @yield('content')
        </div>
    </div>
</body>
</html>
