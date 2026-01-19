<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    // Fillable fields for mass assignment
    protected $fillable = [
        'order_id',   // The order this item belongs to
        'product_id', // The product being ordered
        'vendor_id',  // The vendor/admin who owns this product
        'quantity',   // Quantity ordered
        'price',      // Price per unit
        'total',      // Total price for this item (price * quantity)
        'status',     // Status of this order item (pending, processing, completed, cancelled)
    ];

    /**
     * An OrderItem belongs to an Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * An OrderItem belongs to a Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function vendor()
    {
        return $this->belongsTo(\App\Models\User::class, 'vendor_id');
    }

}
