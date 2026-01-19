<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',          // user who made the transaction
        'receiver_id',      // optional: for transfers (vendor, another user, etc.)
        'amount',           // transaction amount
        'transaction_type', // 1=Deposit, 2=Withdrawal, 3=Earning, 4=Transfer, 5=Refund, etc.
        'status',           // 0=Pending, 1=Approved, 2=Rejected
        'description',      // custom notes (e.g., "Transferred to Vendor X")
        'screenshot',       // proof of payment (optional)
        'reference_id',     // optional: external reference (bank txn id, stripe id, etc.)
        'meta',             // JSON field for extra dynamic data (device, IP, order_id etc.)
    ];

    // optional cast
    protected $casts = [
        'amount' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
