<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- HEADER -->
    <!-- HEADER -->
    <header class="bg-blue-700 shadow-md">
        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">

            <!-- LEFT SIDE (Logo + Title) -->
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/luis-lapad.jpg') }}" alt="School Logo" class="w-20 h-20 object-contain">

                <h1 class="text-white text-xl font-bold">
                    School Library Management System
                </h1>
            </div>

            <!-- RIGHT SIDE -->
            <p class="text-blue-100 text-sm">
                Admin Portal
            </p>

        </div>
    </header>
    <!-- LOGIN SECTION -->
    <div class="flex items-center justify-center h-[85vh]">
        <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Library Login</h2>

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-center">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" placeholder="Enter your email"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" placeholder="Enter your password"
                        class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                    Login
                </button>
            </form>

            <p class="text-sm text-gray-500 mt-4 text-center">
                &copy; 2026 Library System
            </p>
        </div>
    </div>

</body>

</html>