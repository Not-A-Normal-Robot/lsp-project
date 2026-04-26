<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class TransactionMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'transactionDetails.item']);

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $transactions = $query->latest()->get();

        return response()->json($transactions);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Assuming user_id comes from auth or request
        $userId = Auth::id();

        if (!$userId) {
            return response()->json(['error' => 'User ID is required'], 422);
        }

        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'pay_total' => 'required|integer|min:0',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|exists:items,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            $detailsData = [];

            foreach ($request->items as $itemData) {
                $item = Item::findOrFail($itemData['item_id']);

                if ($item->stock < $itemData['qty']) {
                    throw new \Exception("Insufficient stock for item: {$item->name}");
                }

                $subtotal = $item->price * $itemData['qty'];
                $totalAmount += $subtotal;

                // Deduct stock
                $item->decrement('stock', $itemData['qty']);

                $detailsData[] = [
                    'item_id' => $item->id,
                    'qty' => $itemData['qty'],
                    'subtotal' => $subtotal,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            $transaction = Transaction::create([
                'user_id' => $userId,
                'date' => $request->date,
                'total' => $totalAmount,
                'pay_total' => $request->pay_total,
            ]);

            // Insert details
            foreach ($detailsData as $detail) {
                $detail['transaction_id'] = $transaction->id;
                TransactionDetail::create($detail);
            }

            DB::commit();

            return response()->json($transaction->load('transactionDetails.item'), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'transactionDetails.item']);
        return response()->json($transaction);
    }

    /**
     * Update the specified resource in storage.
     * Note: Updating transactions with stock implications is complex. 
     * Usually, transactions are immutable. This implementation allows basic field updates.
     */
    public function update(Request $request, Transaction $transaction)
    {
        // Typically, we don't allow updating transaction totals or items once created to maintain audit trails.
        // If you must allow date/pay_total updates:

        $validator = Validator::make($request->all(), [
            'date' => 'sometimes|required|date',
            'pay_total' => 'sometimes|required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $transaction->update($request->only(['date', 'pay_total']));

        return response()->json($transaction);
    }

    /**
     * Remove the specified resource from storage.
     * Note: Deleting a transaction should ideally restore stock.
     */
    public function destroy(Transaction $transaction)
    {
        DB::beginTransaction();

        try {
            // Restore stock
            foreach ($transaction->transactionDetails() as $detail) {
                $item = Item::findOrFail($detail->item_id);
                $item->increment('stock', $detail->qty);
            }

            $transaction->delete();

            DB::commit();

            return response()->json(['message' => 'Transaction deleted and stock restored']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);
            return response()->json(['error' => 'Failed to delete transaction'], 500);
        }
    }
}
