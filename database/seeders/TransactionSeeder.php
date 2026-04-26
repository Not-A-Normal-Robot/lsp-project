<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $items = Item::all();

        $users->each(function ($user) use ($items) {
            $uninit_details = $items
                ->random(3)
                ->map(function ($item) {
                    $qty = fake()->numberBetween(1, 10);
                    return [
                        'item_id' => $item->id,
                        'qty' => $qty,
                        'subtotal' => $qty * $item->price,
                    ];
                });

            $total = $uninit_details
                ->sum(fn($d) => $d['subtotal']);

            $trans_id = Transaction::factory()
                ->create([
                    'user_id' => $user->id,
                    'total' => $total,
                    'pay_total' => $total,
                ])
                ->id;

            $uninit_details->each(
                fn($d) =>
                TransactionDetail::factory()
                    ->create([
                        'transaction_id' => $trans_id,
                        'item_id' => $d['item_id'],
                        'qty' => $d['qty'],
                        'subtotal' => $d['subtotal'],
                    ])
            );
        });
    }
}
