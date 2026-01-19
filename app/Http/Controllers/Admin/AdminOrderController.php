<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    // List Orders
    public function index()
    {
        $orders = Order::with(['user', 'vendors'])->latest()->paginate(10);
        return view('admin.order.index', compact('orders'));
    }

    // View single order details
    public function show($id)
    {
        $order = Order::with(['user', 'items.product', 'vendors'])->findOrFail($id);
        return view('admin.order.show', compact('order'));
    }

    // Update order status (for admin)
    public function update(Request $request, $id)
    {
        $order = Order::with('items')->findOrFail($id);

        if ($order->status === 'completed') {
            return redirect()->back()->with('error', 'Order is already completed. Status cannot be changed.');
        }

        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        DB::beginTransaction();
        try {
            $newStatus = $request->status;

            // Update all order items
            OrderItem::where('order_id', $order->id)
                ->update(['status' => $newStatus]);

            // Update main order status
            $order->status = $newStatus;
            $order->save();

            DB::commit();

            return redirect()->route('admin.orders.show', $id)
                ->with('success', 'Order and all order items status updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Admin updateOrderStatus error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
