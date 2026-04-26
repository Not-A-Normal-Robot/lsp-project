<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SelfCartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Cart::where([
            'user_id' => Auth::id(),
        ])->orderByDesc('created_at');

        return response()->json();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required'],
            'qty' => ['sometimes', 'min:1', 'max:50000'],
        ]);

        $cart = Cart::create([
            'user_id' => Auth::id(),
            'item_id' => $validated['item_id'],
            'qty' => $validated['qty'] ?? 1,
        ]);

        if ($request->expectsJson()) {
            return response()->json($cart, 201);
        } else {
            return back()->with([
                'status' => 'Successfully added item to cart',
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        if (Auth::id() == null) {
            abort(401);
        }

        if ($cart->user_id != Auth::id()) {
            abort(404);
        }
        $cart->load('item');

        return response()->json($cart);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        if (Auth::id() == null) {
            abort(401);
        }

        if ($cart->user_id != Auth::id()) {
            abort(404);
        }

        $validated = $request->validate([
            'qty' => ['required', 'int', 'min:0'],
        ]);

        if ($validated['qty'] == 0) {
            return $this->destroy($cart);
        }

        $cart->update(['qty' => $validated['qty']]);

        if ($request->expectsJson()) {
            return response()->json($cart);
        } else {
            return back()->with(['status' => 'Successfully updated cart item!']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        if (Auth::id() == null) {
            abort(401);
        }

        if ($cart->user_id != Auth::id()) {
            abort(404);
        }

        $cart->delete();

        // return response()->json(['message' => 'Cart deleted successfully']);
        return back()->with(['status' => 'Successfully deleted cart item!']);
    }
}
