<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>{{ config('app.name', 'TK Inventory System') }}</title>

    <!-- Tailwind via CDN (for rapid prototyping) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* If you want dark mode by class, etc. */
        .dark .dark\:bg-custom {
            background-color: #111; /* example dark bg override */
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 flex flex-col items-center p-6 lg:p-8 min-h-screen">

<!-- Header / Nav -->
<header class="w-full max-w-4xl flex justify-end mb-6">
    <nav class="flex gap-4 text-sm">
        @if (Route::has('login'))
            @auth
                <a href="{{ url('/dashboard') }}"
                   class="px-4 py-2 border border-transparent hover:border-gray-300 rounded text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-800">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="px-4 py-2 bg-white dark:bg-gray-800 border border-transparent hover:border-gray-300 rounded">
                    Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 border border-transparent hover:border-gray-300 rounded">
                        Register
                    </a>
                @endif
            @endauth
        @endif
    </nav>
</header>

<!-- Main content -->
<div class="flex flex-col-reverse lg:flex-row w-full max-w-5xl flex-grow bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
    <!-- Left: text / CTAs / features -->
    <div class="flex-1 p-8 lg:p-16 space-y-6">
        <h1 class="text-3xl lg:text-4xl font-bold">Welcome to TK Group Dashboard</h1>
        <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
            Manage Inventory, POS, and E‑commerce operations all in one place. Real-time analytics, streamlined processes, and robust control for your business.
        </p>

        <ul class="space-y-4">
            <li class="flex items-start gap-3">
                <div class="mt-1 w-3 h-3 rounded-full bg-red-500"></div>
                <div>Inventory management with low stock alerts</div>
            </li>
            <li class="flex items-start gap-3">
                <div class="mt-1 w-3 h-3 rounded-full bg-yellow-500"></div>
                <div>Point of Sale interface & receipt printing</div>
            </li>
            <li class="flex items-start gap-3">
                <div class="mt-1 w-3 h-3 rounded-full bg-green-500"></div>
                <div>E‑commerce integration, orders & shipping</div>
            </li>
        </ul>

        <div class="flex gap-4">
            <a href="{{ url('ecom/shop') }}"
               class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700">
                Go to eCommerce
            </a>
            <a href="#learn-more"
               class="px-6 py-3 border border-gray-300 dark:border-gray-600 rounded hover:bg-gray-100 dark:hover:bg-gray-700">
                Learn More
            </a>
        </div>
    </div>

    <!-- Right: image / decorative panel -->
    <div class="lg:w-1/2 w-full h-96 lg:h-auto relative">
        <img
            src="https://www.barnomalainterior.com/images/uploads/71610-t-k-group.jpg"
            alt="TK Group"
            class="w-full h-full object-contain"
        />
        <!-- Optional overlay for text contrast -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
    </div>
</div>

<!-- Footer / bottom spacing (optional) -->
<div class="h-16"></div>

</body>
</html>
