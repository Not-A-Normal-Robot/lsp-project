<nav class="bg-white shadow-md py-3 px-4">
    <ul class="flex flex-wrap items-center gap-6 mx-auto max-w-7xl">
        <li>
            <a href="/" class="text-2xl font-bold text-gray-800 hover:text-blue-600 transition-colors duration-200">
                {{ config('app.name') }}
            </a>
        </li>

        <li>
            <a href="/master" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200">
                Master
            </a>
        </li>
        <li>
            <a href="/products" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200">
                Products
            </a>
        </li>
        <li>
            <a href="/cart" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200 relative group">
                Cart
            </a>
        </li>
        <li>
            <a href="/transactions" class="text-gray-700 hover:text-blue-600 font-medium transition-colors duration-200">
                History
            </a>
        </li>
    </ul>
</nav>