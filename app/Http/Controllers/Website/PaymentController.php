<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
class PaymentController extends Controller
{
    public function wallet(Request $request)
    {

        $userId = Auth::id();

        // Fetch transactions
        $transactions = Transaction::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculate balance only from APPROVED deposits/withdrawals
        // $deposits = $transactions->where('transaction_type', 1)->where('status', 1)->sum('amount');
        // $withdrawals = $transactions->where('transaction_type', 2)->where('status', 1)->sum('amount');
        // $balance = $deposits - $withdrawals;

        // Calculate balance dynamically
        $balance = $transactions->where('status', 1)->sum(function ($txn) {
            switch ($txn->transaction_type) {
                case 1: // deposit
                case 3: // earning
                    return $txn->amount;
                case 2: // withdrawal
                case 4: // transfer
                    return -$txn->amount;
                default:
                    return 0;
            }
        });
        $vendors = User::where('role', 2)->where('status', 1)->get();
        return view('wallet.index', compact('transactions', 'balance', 'vendors'));

    }
    public function addMoney(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10',
            'payment_method' => 'required|string|max:100',
            'screenshot' => 'nullable|image|mimes:jpg,jpeg,png|max:5120', // 5MB
        ], [
            'amount.min' => 'Minimum deposit amount is :min.',
        ]);

        DB::beginTransaction();
        try {
            $screenshotPath = null;

            // Upload screenshot (if any)
            if ($request->hasFile('screenshot')) {
                $destinationPath = 'uploads/screenshot';
                $destination = public_path($destinationPath);

                if (!is_dir($destination)) {
                    mkdir($destination, 0777, true);
                }

                $image = $request->file('screenshot');
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move($destination, $filename);

                $screenshotPath = $destinationPath . '/' . $filename;
            }

            // Save transaction
            Transaction::create([
                'user_id' => Auth::id(),
                'amount' => $request->amount,
                'transaction_type' => 1, // deposit
                'description' => 'Deposit via ' . $request->payment_method,
                'screenshot' => $screenshotPath,
            ]);

            DB::commit();

            return redirect()->back()->with('message', 'Deposit request submitted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Add Money Error: " . $e->getMessage());
            // return redirect()->back()->with('error', $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function withdrawMoney(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
        ], [
            'amount.min' => 'Minimum withdrawal amount is :min.',
        ]);

        DB::beginTransaction();
        try {
            $user = Auth::user();

            // Get available balance
            $balance = Transaction::where('user_id', $user->id)
                ->where('status', 1) // Only approved transactions affect balance
                ->select(DB::raw("
                SUM(CASE WHEN transaction_type = 1 THEN amount ELSE 0 END) - 
                SUM(CASE WHEN transaction_type = 2 THEN amount ELSE 0 END)
            as balance"))
                ->value('balance') ?? 0;

            if ($request->amount > $balance) {
                return redirect()->back()->with('error', 'Insufficient balance for withdrawal.');
            }

            // Create withdrawal transaction (status 0 = pending)
            Transaction::create([
                'user_id' => $user->id,
                'amount' => $request->amount,
                'transaction_type' => 2, // withdrawal
                'status' => 0, // Pending approval
                'description' => 'Withdrawal request',
            ]);

            DB::commit();
            return redirect()->back()->with('message', 'Withdrawal request submitted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Withdraw Money Error: " . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function transferMoney(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:1',
        ]);

        DB::beginTransaction();
        try {
            $user = Auth::user();

            // Validate vendor
            $vendor = User::where('id', $request->vendor_id)
                ->where('role', 2)   // only vendors
                ->where('status', 1) // only active
                ->first();

            if (!$vendor) {
                return back()->with('error', 'Invalid or inactive vendor selected.');
            }

            // Get available balance
            $balance = Transaction::where('user_id', $user->id)
                ->where('status', 1)
                ->select(DB::raw("
                COALESCE(SUM(CASE 
                    WHEN transaction_type IN (1, 3) THEN amount   -- deposits & earnings
                    WHEN transaction_type IN (2, 4) THEN -amount  -- withdrawals & transfers
                    ELSE 0 
                END), 0) as balance
            "))
                ->value('balance');

            if ($request->amount > $balance) {
                return back()->with('error', 'Insufficient balance for transfer.');
            }

            // Deduct from user (debit transaction)
            Transaction::create([
                'user_id' => $user->id,
                'receiver_id' => $vendor->id,
                'amount' => $request->amount,
                'transaction_type' => 4, // transfer
                'status' => 1, // completed
                'description' => "Transferred to Vendor: {$vendor->name}",
            ]);

            // Credit to vendor (earning transaction)
            Transaction::create([
                'user_id' => $vendor->id,
                'receiver_id' => $user->id,
                'amount' => $request->amount,
                'transaction_type' => 3, // earning
                'status' => 1,
                'description' => "Received from User: {$user->name}",
            ]);

            DB::commit();
            return back()->with('message', 'Money transferred successfully!');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error("Transfer Money Error: {$e->getMessage()}");

            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function simulate(Order $order)
    {
        // This is only a simulation. In production you'd integrate Razorpay/Stripe/Paytm etc.
        $order->payment_status = 'paid';
        $order->status = 'processing';
        $order->save();

        return redirect()->route('orders.show', ['id' => $order->id])->with('success', 'Payment simulated and marked as paid');
    }

}
