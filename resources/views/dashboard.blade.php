<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ config('app.name') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body>
    <x-header />
    <main class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-6xl mx-auto">

            <!-- Card 1: Categories -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 flex flex-col items-start">
                <div class="flex items-center justify-between w-full mb-4">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Categories</h3>
                    <!-- Optional Icon Placeholder -->
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <div class="text-4xl font-bold text-gray-800">{{ $categories }}</div>
                <p class="text-xs text-gray-400 mt-2">Total unique categories</p>
            </div>

            <!-- Card 2: Items -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 flex flex-col items-start">
                <div class="flex items-center justify-between w-full mb-4">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Items</h3>
                    <!-- Optional Icon Placeholder -->
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div class="text-4xl font-bold text-gray-800">{{ $items }}</div>
                <p class="text-xs text-gray-400 mt-2">Total inventory count</p>
            </div>

            <!-- Card 3: Transactions -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 flex flex-col items-start">
                <div class="flex items-center justify-between w-full mb-4">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">Transactions</h3>
                    <!-- Optional Icon Placeholder -->
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="text-4xl font-bold text-gray-800">{{ $transactions }}</div>
                <p class="text-xs text-gray-400 mt-2">Completed transactions</p>
            </div>

        </div>
    </main><x-footer />
</body>

</html>