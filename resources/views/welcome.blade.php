<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eli Fishing Store Inventory System</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-sky-100 via-blue-50 to-white min-h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl p-10 max-w-xl w-full text-center">

        

        <!-- Title -->
        <h1 class="text-4xl font-bold text-gray-800">
            Eli Fishing Store
        </h1>

        <p class="text-lg text-blue-600 font-medium mt-2">
            Sales & Inventory Management System
        </p>

        <p class="text-gray-500 mt-5 leading-relaxed">
            Manage fishing products, monitor inventory,
            and record sales through one simple dashboard.
        </p>    

        <!-- Buttons -->
        <div class="mt-8 flex justify-center gap-4">

            <a href="{{ route('login') }}"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 shadow">
                Login
            </a>

            <a href="{{ route('register') }}"
                class="border border-blue-600 text-blue-600 hover:bg-blue-50 px-6 py-3 rounded-lg font-medium transition duration-200">
                Register
            </a>

        </div>

    </div>

</body>
</html>