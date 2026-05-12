<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // ✅ IMPORTANT

class AccountsController extends Controller
{
    public function account()
    {
        // Get data from database WITHOUT model
        $accounts = DB::Select('SELECT * FROM accounts');

        // Send to view
        return view('accounts.account', compact('accounts'));
    }
}
