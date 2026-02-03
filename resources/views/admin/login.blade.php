<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Laravel Copilot</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-600 to-purple-600 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-2xl p-8 max-w-md w-full mx-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Admin Login</h1>
            <p class="text-gray-600">Sign in to access the admin panel</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/admin/login" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="admin@laravel.app" required>
            </div>
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Password</label>
                <input type="password" name="password" class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 transition" placeholder="Enter password" required>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition transform hover:scale-105">
                Sign In
            </button>
        </form>

        <div class="mt-8 p-6 bg-gray-50 rounded-lg">
            <h3 class="font-semibold text-gray-900 mb-3">Test Credentials:</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between items-center p-2 bg-white rounded">
                    <span class="text-gray-600">admin@laravel.app</span>
                    <span class="text-gray-900 font-mono">admin123</span>
                </div>
                <div class="flex justify-between items-center p-2 bg-white rounded">
                    <span class="text-gray-600">manager@laravel.app</span>
                    <span class="text-gray-900 font-mono">manager123</span>
                </div>
                <div class="flex justify-between items-center p-2 bg-white rounded">
                    <span class="text-gray-600">developer@laravel.app</span>
                    <span class="text-gray-900 font-mono">dev123</span>
                </div>
            </div>
        </div>

        <div class="mt-6 text-center">
            <a href="/" class="text-blue-600 hover:underline">← Back to Home</a>
        </div>
    </div>
</body>
</html>
