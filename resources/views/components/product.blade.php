<?php

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

$cartEntry = Cart::whereAll([
    'user_id' => Auth::id(),
    'item_id' => $item->id,
])->first();

?>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 flex flex-col items-start">
    <div class="flex items-center justify-between w-full">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">{{ $item->name }}</h3>
    </div>
    <p class="text-xs text-gray-400 mbe-4">{{ $item->category()->get()->first()->name }}</p>
    <div class="flex self-stretch justify-between items-center">
        <div class="flex flex-col">
            <span class="text-green-700">{{ $item->price }} IDR</span>
            <span class="text-xs">({{ $item->stock }} left)</span>
        </div>
        @if ($cartEntry == null)
        <form action="/api/cart" method="POST">
            <input type="hidden" name="item_id" value="{{ $item->id }}">
            <button type="submit" class="bg-green-700 text-white rounded-lg p-2 cursor-pointer">
                Add to cart
            </button>
        </form>
        @else
        {{ $cartEntry->qty }}
        @endif
    </div>
</div>