<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkOut()
    {
        $uid = Auth::id();
        $taxFraction = config('app.tax_frac');

        $cartItems = Cart::where([
            'user_id' => $uid
        ])->get();

        $subtotal = $cartItems->sum(fn($ci) => $ci->qty * $ci->item->price);
        $tax = ceil($taxFraction * $subtotal);
        $total = $subtotal + $tax;

        $tid = DB::transaction(function () use ($uid, $subtotal, $total, $cartItems) {
            $transaction = Transaction::create([
                'user_id' => $uid,
                'date' => now(),
                'total' => $subtotal,
                'pay_total' => $total,
            ]);

            $cartItems->each(function (Cart $ci) use ($transaction) {
                $item = $ci->item;

                return TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'item_id' => $item->id,
                    'qty' => $ci->qty,
                    'subtotal' => $item->price * $ci->qty,
                ]);
            });

            $cartItems->each(fn($ci) => Cart::destroy($ci->id));

            return $transaction->id;
        });

        return redirect("/transactions/$tid")->with('status', 'Checkout successful!');
    }
}
