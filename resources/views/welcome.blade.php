<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Copilot - AI-Powered Development</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">LaracopilotAI</span>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="#features" class="text-gray-600 hover:text-gray-900 transition">Features</a>
                    <a href="#about" class="text-gray-600 hover:text-gray-900 transition">About</a>
                    <a href="#contact" class="text-gray-600 hover:text-gray-900 transition">Contact</a>
                    <a href="{{ route('admin.login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">Admin Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl font-bold mb-6">Build Laravel Apps with AI</h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100">Your intelligent coding assistant for rapid Laravel development</p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('admin.login') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition transform hover:scale-105">Get Started</a>
                <a href="#features" class="bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-800 transition transform hover:scale-105">Learn More</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-900">Powerful Features</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="text-blue-600 text-4xl mb-4">⚡</div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Lightning Fast</h3>
                    <p class="text-gray-600">Generate complete Laravel features in seconds with AI-powered code generation and intelligent scaffolding.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="text-purple-600 text-4xl mb-4">🎯</div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Smart Automation</h3>
                    <p class="text-gray-600">Automate repetitive tasks including CRUD operations, authentication, and database migrations effortlessly.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <div class="text-green-600 text-4xl mb-4">🚀</div>
                    <h3 class="text-2xl font-bold mb-4 text-gray-900">Production Ready</h3>
                    <p class="text-gray-600">Generate clean, maintainable code following Laravel best practices and industry standards.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="bg-gray-100 py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold mb-6 text-gray-900">About LaracopilotAI</h2>
                    <p class="text-gray-600 text-lg mb-4">LaracopilotAI is your intelligent development companion, designed to accelerate Laravel application development through AI-powered assistance.</p>
                    <p class="text-gray-600 text-lg mb-4">We help developers build faster, write better code, and focus on solving business problems rather than boilerplate implementation.</p>
                    <p class="text-gray-600 text-lg">Whether you're building an e-commerce platform, SaaS application, or enterprise system, LaracopilotAI adapts to your project needs.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-lg">
                    <h3 class="text-2xl font-bold mb-6 text-gray-900">Why Choose Us?</h3>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <span class="text-green-600 text-xl mr-3">✓</span>
                            <span class="text-gray-600">Complete CRUD generation with views and controllers</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 text-xl mr-3">✓</span>
                            <span class="text-gray-600">Intelligent database schema design and migrations</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 text-xl mr-3">✓</span>
                            <span class="text-gray-600">Beautiful, responsive UI with Tailwind CSS</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-green-600 text-xl mr-3">✓</span>
                            <span class="text-gray-600">Built-in authentication and authorization</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-900">What We Build</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-xl font-bold mb-2">E-commerce</h3>
                    <p class="text-blue-100">Product catalogs, shopping carts, and checkout systems</p>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-xl font-bold mb-2">SaaS Platforms</h3>
                    <p class="text-purple-100">Subscription management and user dashboards</p>
                </div>
                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-xl font-bold mb-2">Admin Panels</h3>
                    <p class="text-green-100">Complete admin interfaces with analytics</p>
                </div>
                <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-xl font-bold mb-2">APIs</h3>
                    <p class="text-orange-100">RESTful APIs and integrations</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="bg-gray-900 text-white py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-6">Get Started Today</h2>
            <p class="text-xl text-gray-300 mb-8">Ready to accelerate your Laravel development?</p>
            <a href="{{ route('admin.login') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition transform hover:scale-105">Access Admin Panel</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white">
        <div class="max-w-7xl mx-auto px-4 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <h3 class="text-xl font-bold mb-4">LaracopilotAI</h3>
                <p class="text-gray-400">AI-powered Laravel development assistant for building modern web applications faster.</p>
            </div>
            <div>
                <h4 class="text-lg font-semibold mb-4">Product</h4>
                <ul class="space-y-2">
                    <li><a href="#features" class="text-gray-400 hover:text-white transition">Features</a></li>
                    <li><a href="#about" class="text-gray-400 hover:text-white transition">About</a></li>
                    <li><a href="{{ route('admin.login') }}" class="text-gray-400 hover:text-white transition">Admin Panel</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-semibold mb-4">Resources</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-400 hover:text-white transition">Documentation</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition">Tutorials</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition">Support</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-lg font-semibold mb-4">Connect</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-400 hover:text-white transition">GitHub</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition">Twitter</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-white transition">Discord</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-700 py-6 text-center text-sm">
            <p>© {{ date('Y') }} LaracopilotAI. All rights reserved.</p>
            <p class="mt-2">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="hover:underline text-blue-400">LaraCopilot</a></p>
        </div>
    </footer>
</body>
</html>
