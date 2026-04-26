<?php

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

$taxFraction = config('app.tax_frac');
$taxPercent = 100 * $taxFraction;

$uid = Auth::id();
$cartItems = Cart::where([
    'user_id' => $uid,
])->get();
$empty = $cartItems->isEmpty();
$subtotal = $cartItems->sum(fn($cartItem) => $cartItem->qty * $cartItem->item()->get()->first()->price);
$tax = ceil($taxFraction * $subtotal);
$total = $subtotal + $tax;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - {{ config('app.name') }}</title>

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
    <main class="max-w-6xl mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left: Items -->
            <section class="lg:col-span-2">
                <h1 id="label-your-cart" class="text-2xl font-semibold mb-6">
                    Your Cart
                </h1>

                <div class="overflow-x-auto">
                    <table
                        aria-labelledby="label-your-cart"
                        class="min-w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wide">
                            <tr>
                                <th scope="col" class="text-left px-4 py-3">Name</th>
                                <th scope="col" class="text-left px-4 py-3">Unit price</th>
                                <th scope="col" class="text-left px-4 py-3">
                                    <abbr title="quantity">Qty.</abbr>
                                </th>
                                <th scope="col" class="text-left px-4 py-3">Subtotal</th>
                                <th scope="col" class="text-left px-4 py-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @if ($cartItems->isEmpty())
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-gray-500 italic">
                                    Your cart is empty
                                </td>
                            </tr>
                            @else
                            @foreach ($cartItems as $cartItem)
                            <?php
                            $item = $cartItem->item()->get()->first();
                            ?>
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ $item->name }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $item->price }} IDR
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $cartItem->qty }}
                                </td>

                                <td class="px-4 py-3 font-semibold text-gray-900">
                                    {{ $item->price * $cartItem->qty }} IDR
                                </td>

                                <td class="px-4 py-3 font-semibold text-gray-900">
                                    <form action="/api/cart/{{ $cartItem->id }}" method="POST">
                                        <input type="hidden" name="_method" value="DELETE">
                                        @csrf
                                        <button type="submit" class="rounded-lg p-2 bg-red-700 cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" viewBox="0 0 16 16" title="Delete" aria-label="Delete">
                                                <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Right: Summary -->
            <section class="lg:col-span-1">
                <div class="sticky top-8 border rounded-xl p-6 shadow-sm bg-white">
                    <h2 class="text-xl font-semibold mb-4">Summary</h2>

                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>{{ $subtotal }} IDR</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Tax ({{ $taxPercent }}%)</span>
                            <span>{{ $tax }} IDR</span>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="flex justify-between font-semibold text-lg">
                        <span>Total</span>
                        <span>{{ $total }} IDR</span>
                    </div>

                    <form action="/api/checkout" method="post">
                        @csrf
                        <button class="mt-6 w-full bg-green-700 text-white py-3 rounded-lg {{ $cartItems->isEmpty() ? 'cursor-not-allowed' : 'cursor-pointer' }}" {{ $cartItems->isEmpty() ? 'disabled' : '' }}>
                            Checkout
                        </button>
                    </form>
                </div>
            </section>

        </div>
    </main><x-footer />
</body>

</html>