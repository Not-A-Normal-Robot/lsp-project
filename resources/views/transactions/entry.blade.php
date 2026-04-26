<?php
$transaction->load('transactionDetails.item');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction #{{ $transaction->id }} - {{ config('app.name') }}</title>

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
        <div class="flex flex-row items-center justify-between flex-wrap">
            <h1 class="text-2xl font-semibold">Transaction #{{ $transaction->id }}</h1>
            <a href="/transactions/{{ $transaction->id }}/print">
                <button type="button" class="cursor-pointer px-4 py-2 my-2 rounded-lg bg-blue-600 text-white">
                    Print a receipt for this transaction
                </button>
        </div>

        </a>

        <ul>
            <li>
                Date: <strong>{{ $transaction->date }}</strong>
            </li>
            <li>
                Created at: <strong>{{ $transaction->created_at }}</strong>
            </li>
            <li>
                Updated at: <strong>{{ $transaction->updated_at }}</strong>
            </li>
            <li>
                Price of products: <strong>{{ $transaction->total }} IDR</strong>
            </li>
            <li>
                Price paid: <strong>{{ $transaction->pay_total }} IDR</strong>
            </li>
        </ul>

        <h2 id="label-tx-items" class="text-xl font-bold my-4">Items in Transaction</h2>

        <table aria-labelledby="label-tx-items" class="min-w-full text-sm border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wide">
                <tr>
                    <th scope="col" class="text-left px-4 py-3">Item</th>
                    <th scope="col" class="text-left px-4 py-3">Unit Price</th>
                    <th scope="col" class="text-left px-4 py-3">
                        <abbr title="quantity">Qty.</abbr>
                    </th>
                    <th scope="col" class="text-left px-4 py-3">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach ($transaction->transactionDetails as $detail)

                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 font-medium text-gray-900">
                        {{ $detail->item->name }}
                    </td>

                    <td class="px-4 py-3 font-medium text-gray-900">
                        {{ $detail->subtotal / $detail->qty }}
                    </td>

                    <td class="px-4 py-3 text-gray-700">
                        {{ $detail->qty }}
                    </td>

                    <td class="px-4 py-3 font-semibold text-gray-900">
                        {{ $detail->subtotal }} IDR
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </main><x-footer />
</body>

</html>