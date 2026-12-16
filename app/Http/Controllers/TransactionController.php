<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function print(Transaction $transaction): View
    {
        return view('transactions.print', ['transaction' => $transaction]);
    }
}
