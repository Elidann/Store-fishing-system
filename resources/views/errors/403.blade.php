<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>403 - Unauthorized</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto text-center py-24 px-4">
        <h1 class="text-6xl font-bold text-red-500 mb-2">403</h1>
        <h4 class="text-xl font-semibold mb-2">Unauthorized Access</h4>
        <p class="text-gray-500 mb-6">{{ $exception->getMessage() ?: 'You do not have permission to access this page.' }}</p>
        <a href="{{ url('/') }}" class="inline-block bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">Go Home</a>
    </div>
</body>
</html>
