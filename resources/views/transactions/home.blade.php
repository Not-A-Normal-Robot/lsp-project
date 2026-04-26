<?php

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

$transactions = Transaction::where(['user_id' => Auth::id()])
    ->orderByDesc('date')
    ->get();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - {{ config('app.name') }}</title>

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
        <h1 id="label-tx-hist" class="text-2xl font-semibold mb-6">Transaction History</h1>
        <table
            aria-labelledby="label-tx-hist"
            class="min-w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wide">
                <tr>
                    <th scope="col" class="text-left px-4 py-3">Date</th>
                    <th scope="col" class="text-left px-4 py-3">Price of Products</th>
                    <th scope="col" class="text-left px-4 py-3">Price Paid</th>
                    <th scope="col" class="text-left px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100 bg-white">
                @if ($transactions->isEmpty())
                <tr>
                    <td colspan="4" class="px-4 py-10 text-center text-gray-500 italic">
                        You have not made any transactions.
                    </td>
                </tr>
                @else
                @foreach ($transactions as $transaction)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-900">
                        {{ $transaction->date }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $transaction->total }} IDR
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $transaction->pay_total }} IDR
                    </td>

                    <td class="px-4 py-3 font-semibold text-gray-900">
                        <a href="/transactions/{{ $transaction->id }}">Details</a>
                    </td>
                </tr>
                @endforeach
                @endif
            </tbody>
        </table>
    </main><x-footer />
</body>

</html>