<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankController extends Controller
{
   public function banklist()
{
    // Get accounts with customer names
    $banks = DB::select("
        SELECT 
    a.account_id,
    a.customer_id,
    c.first_name,
    c.last_name,
    a.branch_id,
    a.account_type,
    a.balance
FROM accounts a
INNER JOIN customers c
ON a.customer_id = c.id;
    ");

    // Send to view
    return view('bank.banklist', compact('banks'));
}
}
