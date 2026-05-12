<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    // LIST
    public function list()
    {
        $accounts = DB::select('
            SELECT 
                a.account_id,
                CONCAT(c.first_name, " ", c.last_name) as customer,
                b.branch_name,
                a.account_type,
                a.balance,
                a.opened_at as date_opened
            FROM accounts a
            JOIN customers c ON a.customer_id = c.id
            JOIN branches b ON a.branch_id = b.branch_id
        ');

        return view('customerslist.list', compact('accounts'));
    }

    // CREATE FORM
    public function create()
    {
        $branches = DB::select('SELECT * FROM branches');
        $customers = DB::select('SELECT * FROM customers');

        return view('customerslist.create', compact('branches', 'customers'));
    }

    // STORE
    public function create_account(Request $request)
    {
        DB::insert('
            INSERT INTO accounts (customer_id, branch_id, account_type, balance, opened_at)
            VALUES (?, ?, ?, ?, ?)
        ', [
            $request->customer_id,
            $request->branch_id,
            $request->account_type,
            $request->balance,
            now()
        ]);

        return redirect()->route('customerlist.list');
    }

    // EDIT
    public function edit($account_id)
    {
        $branches = DB::select('SELECT * FROM branches');
        $customers = DB::select('SELECT * FROM customers');

        $account = DB::select('SELECT * FROM accounts WHERE account_id = ?', [$account_id])[0];

        return view('customerslist.edit', compact('account', 'branches', 'customers'));
    }

    // UPDATE
    public function update(Request $request, $account_id)
    {
        DB::update('
            UPDATE accounts 
            SET customer_id = ?, branch_id = ?, account_type = ?, balance = ?
            WHERE account_id = ?
        ', [
            $request->customer_id,
            $request->branch_id,
            $request->account_type,
            $request->balance,
            $account_id
        ]);

        return redirect()->route('customerlist.list');
    }

    // DELETE
    public function destroy($account_id)
    {
        DB::delete('DELETE FROM accounts WHERE account_id = ?', [$account_id]);

        return redirect()->route('customerlist.list');
    }
}