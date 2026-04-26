<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Cart::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required'],
            'item_id' => ['required'],
            'qty' => ['sometimes', 'min:1', 'max:50000'],
        ]);

        $cart = Cart::create([
            'user_id' => $validated['user_id'],
            'item_id' => $validated['item_id'],
            'qty' => $validated['qty'] ?? 1,
        ]);

        return response()->json($cart, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        $cart->load('item');
        return response()->json($cart);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        $validated = $request->validate([
            'qty' => ['required', 'number', 'min:0'],
        ]);

        if ($validated['qty'] == 0) {
            return $this->destroy($cart);
        }

        $cart->update($validated['qty']);

        return response()->json($cart);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        $cart->delete();

        return response()->json(['message' => 'Cart deleted successfully']);
    }
}
