<?php

namespace App\Http\Controllers;

use App\Models\Ride;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, Ride $ride)
    {
        $data = $request->validate([
            'amount' => 'required|numeric',
            'method' => 'in:cash,card,wallet',
        ]);

        $payment = Payment::create([
            'ride_id' => $ride->id,
            'amount' => $data['amount'],
            'method' => $data['method'],
            'status' => 'paid',
            'transaction_id' => uniqid('txn_'),
        ]);

        return response()->json($payment, 201);
    }
}
