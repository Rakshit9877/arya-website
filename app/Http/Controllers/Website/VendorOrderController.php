<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;

class VendorOrderController extends Controller
{
    public function index()
    {
        $vendorId = Auth::id();

        // Orders that include at least one product of this vendor
        $orders = Order::whereHas('items.product', function ($q) use ($vendorId) {
            $q->where('user_id', $vendorId);
        })
            ->with(['user', 'items.product'])
            ->latest()
            ->paginate(12);

        return view('vendor.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $vendorId = Auth::id();

        $order = Order::whereHas('items.product', function ($q) use ($vendorId) {
            $q->where('user_id', $vendorId);
        })
            ->with(['user', 'items.product'])
            ->findOrFail($id);

        return view('vendor.orders.show', compact('order'));
    }

    /**
     * Vendor requests to update order status.
     * This will:
     *  - validate input
     *  - ensure vendor has items in the order
     *  - disallow changing status if order already completed
     *  - update vendor-specific order_items status for consistency
     *  - set the order status to requested one, and if after update all items are completed, mark order completed
     */

    public function updateStatus(Request $request, $id)
    {
        $vendorId = Auth::id();

        // Validate the status input
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        // Fetch the order, ensure it has items for this vendor
        $order = Order::whereHas('items', function ($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId);
        })
            ->with('items')
            ->findOrFail($id);

        // Prevent updating if the order is already completed
        if ($order->status === 'completed') {
            return redirect()->back()->with('error', 'Order is already completed. Status cannot be changed.');
        }

        DB::beginTransaction();
        try {
            $newStatus = $request->status;

            // Update only the items that belong to this vendor
            OrderItem::where('order_id', $order->id)
                ->where('vendor_id', $vendorId)
                ->update(['status' => $newStatus]);

            // Check if all order items are completed
            $notCompletedCount = OrderItem::where('order_id', $order->id)
                ->where('status', '!=', 'completed')
                ->count();

            if ($notCompletedCount === 0) {
                // All items completed → mark main order as completed
                $order->status = 'completed';
            } else {
                // Optional: you could set order status to 'processing' or keep current
                $order->status = $newStatus;
            }

            $order->save();

            DB::commit();

            return redirect()->route('vendor.orders.index')
                ->with('message', 'Order status updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Vendor updateStatus error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function OldupdateStatus(Request $request, $id)
    {
        $vendorId = Auth::id();

        $order = Order::findOrFail($id);

        if ($order->status === 'completed') {
            return redirect()->back()->with('error', 'Order is already completed. Status cannot be changed.');
        }
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->route('vendor.orders.index', $id)
            ->with('message', 'Order status updated successfully.');

    }
}
