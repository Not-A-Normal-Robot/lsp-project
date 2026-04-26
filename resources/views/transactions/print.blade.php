<?php
function format4($n)
{
    if ($n < 0) $n = 0;

    // 0 – 9999 → right-aligned number
    if ($n < 10000) {
        return str_pad((string)$n, 4, ' ', STR_PAD_LEFT);
    }

    // 10k – 999k
    if ($n < 1000000) {
        $k = intdiv($n, 1000); // floor to k
        $s = str_pad((string)$k, 3, ' ', STR_PAD_LEFT) . 'k';
        return substr($s, 0, 4);
    }

    $m = $n / 1000000;

    // 1.0M – 9.9M
    if ($n < 10000000) {
        $v = round($m, 1);
        $s = sprintf("%3.1fM", $v); // e.g. " 1.0M"
        return substr($s, 0, 4);
    }

    // 10M – 999M
    if ($n < 1000000000) {
        $mInt = intdiv($n, 1000000);
        $s = str_pad((string)$mInt, 3, ' ', STR_PAD_LEFT) . 'M';
        return substr($s, 0, 4);
    }

    // clamp max (999M)
    return "999M";
}

$details = $transaction
    ->transactionDetails
    ->map(function ($det) {
        $shortname = mb_substr($det->item->name, 0, 15, 'UTF-8');
        $qty = format4($det->qty);
        $subtotal = str_pad((string)$det->subtotal, 10, ' ', STR_PAD_LEFT);

        return [
            'item' => $shortname,
            'qty' => $qty,
            'subtotal' => $subtotal,
        ];
    })
    ->map(function ($det) {
        $name = str_pad($det['item'], 15, ' ');

        return $name . ' ' . $det['qty'] . ' ' . $det['subtotal'];
    });

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction #{{ $transaction->id }} - {{ config('app.name') }}</title>

    <style>
        :root,
        body {
            margin: 0;
            padding: 0;
            font-family: monospace;
            background: #fff;
            color: #000;
        }
    </style>
</head>

<body>
    <pre>===============================
{{ str_pad(config('app.name'), 32, ' ', STR_PAD_BOTH) }}
  **Receipt for Transaction**
===============================
#{{ $transaction->id }}

{{ $transaction->created_at }}

ITEMS           QTY    SUBTOTAL
-------------------------------
@foreach ($details as $detail)
{{ $detail }}
@endforeach
-------------------------------

SUBTOTAL: {{ str_pad($transaction->total, 21, ' ', STR_PAD_LEFT) }}
AMT PAID: {{ str_pad($transaction->pay_total, 21, ' ', STR_PAD_LEFT) }}

Thank you for shopping at
{{ config('app.name') }}!
</pre>

    <script>
        print()
    </script>
</body>

</html>