<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class MoneyController extends Controller
{
    // Show all pending requests (both deposits & withdrawals)
    public function index(Request $request)
    {
        $query = Transaction::with('user')
            ->whereIn('transaction_type', [1, 2]) // only Deposit & Withdrawal
            ->orderBy('created_at', 'desc');

        if ($request->type == 'Deposit') {
            $query->where('transaction_type', 1);
        } elseif ($request->type == 'Withdrawal') {
            $query->where('transaction_type', 2);
        }

        $requests = $query->get();

        return view('admin.money.index', compact('requests'));
    }

    // Approve request
    public function approve($id)
    {
        $txn = Transaction::findOrFail($id);

        if ($txn->status != 0) {
            return redirect()->back()->with('error', 'This request is already processed.');
        }

        $txn->status = 1; // Approved
        $txn->save();

        return redirect()->back()->with('message', 'Request approved successfully.');
    }

    // Reject request
    public function reject($id)
    {
        $txn = Transaction::findOrFail($id);

        if ($txn->status != 0) {
            return redirect()->back()->with('error', 'This request is already processed.');
        }

        $txn->status = 2; // Rejected
        $txn->save();

        return redirect()->back()->with('message', 'Request rejected successfully.');
    }
}
