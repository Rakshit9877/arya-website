<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $user = Auth::user();
        $subtotal = 0;
        foreach ($cart as $item)
            $subtotal += $item['price'] * $item['quantity'];
        $shipping = 0;
        $tax = 0;
        $total = $subtotal + $shipping + $tax;

        return view('checkout.index', compact('cart', 'subtotal', 'shipping', 'tax', 'total', 'user'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'payment_method' => 'required|string|in:cod,online',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        DB::beginTransaction();
        try {
            // Calculate totals
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }
            $shipping = 0;
            $tax = 0;
            $total = $subtotal + $shipping + $tax;

            // Create main order
            $order = Order::create([
                'user_id' => Auth::id(),
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'tax' => $tax,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => 'pending', // initial status
                'status' => 'new',     // initial status
            ]);

            // Create order items for each cart item
            foreach ($cart as $c) {
                $product = Product::findOrFail($c['id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'vendor_id' => $product->user_id, // store vendor/admin ID
                    'quantity' => $c['quantity'],
                    'price' => $c['price'],
                    'total' => $c['price'] * $c['quantity'],
                    'status' => 'pending',         // item-level status
                ]);

                // OPTIONAL: decrement stock if your products table has `stock` column
                // $product->decrement('stock', $c['quantity']);
            }

            DB::commit();

            // Clear cart after successful order placement
            session()->forget('cart');

            // Redirect based on payment method
            if ($request->payment_method === 'online') {
                return redirect()->route('payment.simulate', ['order' => $order->id]);
            }

            return redirect()->route('orders.show', ['id' => $order->id])
                ->with('success', 'Order placed successfully');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while placing the order.');
        }
    }


    public function OldplaceOrder(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'payment_method' => 'required|string|in:cod,online',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($cart as $item)
                $subtotal += $item['price'] * $item['quantity'];
            $shipping = 0;
            $tax = 0;
            $total = $subtotal + $shipping + $tax;

            $order = Order::create([
                'user_id' => Auth::id(),
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'tax' => $tax,
                'total' => $total,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_method === 'cod' ? 'pending' : 'pending',
                'status' => 'new',
            ]);

            foreach ($cart as $c) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $c['id'],
                    'quantity' => $c['quantity'],
                    'price' => $c['price'],
                    'total' => $c['price'] * $c['quantity'],
                ]);

                // OPTIONAL: decrement stock if your products table has `stock` column
                // DB::table('products')->where('id', $c['id'])->decrement('stock', $c['quantity']);
            }

            DB::commit();

            // clear cart
            session()->forget('cart');

            if ($request->payment_method === 'online') {
                // redirect to a payment simulator route — in real app send to a payment gateway
                return redirect()->route('payment.simulate', ['order' => $order->id]);
            }

            return redirect()->route('orders.show', ['id' => $order->id])->with('success', 'Order placed successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong while placing the order.');
        }
    }
}