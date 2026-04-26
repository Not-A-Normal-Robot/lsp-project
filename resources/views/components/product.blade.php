<?php

use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

$cartEntry = Cart::where([
    'user_id' => Auth::id(),
    'item_id' => $item->id,
])->first();

?>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-300 flex flex-col items-start">
    <div class="flex items-center justify-between w-full">
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide">{{ $item->name }}</h3>
    </div>
    <p class="text-xs text-gray-400">{{ $item->category()->get()->first()->name }}</p>
    <div class="flex self-stretch justify-between items-center my-4">
        <div class="flex flex-col">
            <span class="text-green-700">{{ $item->price }} IDR</span>
            <span class="text-xs">({{ $item->stock }} left)</span>
        </div>
        @if ($cartEntry == null)
        <form action="/api/cart" method="POST">
            <input type="hidden" name="item_id" value="{{ $item->id }}">
            @csrf
            <button type="submit" class="bg-green-700 text-white rounded-lg p-2 cursor-pointer">
                Add to cart
            </button>
        </form>
        @else
        <p>
            In cart
        </p>
        @endif
    </div>
    @if ($cartEntry != null)
    <form action="/api/cart/{{ $cartEntry->id }}" method="POST" id="delete-product-{{ $cartEntry->id }}" hidden>
        <input type="hidden" name="_method" value="DELETE">
        @csrf
    </form>

    <form action="/api/cart/{{ $cartEntry->id }}" method="POST" class="flex flex-col self-stretch gap-2">
        <div class="flex self-stretch justify-between items-center gap-2">
            <div>
                <input type="hidden" name="_method" value="PATCH">
                @csrf
                <label for="qty-{{ $item->id }}">Qty:</label>
                <input class="w-16 border rounded-lg px-2 py-1" type="number" name="qty" id="qty-{{ $item->id }}" value="{{ $cartEntry->qty }}">
            </div>
            <button type="submit" class="rounded-lg p-2 bg-red-700 cursor-pointer" form="delete-product-{{ $cartEntry->id }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" viewBox="0 0 16 16" title="Delete" aria-label="Delete">
                    <path d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                </svg>
            </button>
        </div>
        <button class="flex flex-col grow rounded-lg p-2 bg-green-700 text-white cursor-pointer" type="submit">Save</button>
    </form>
    @endif
</div>