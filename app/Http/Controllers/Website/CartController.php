<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = $request->quantity ? (int)$request->quantity : 1;

        $cart = session()->get('cart', []);

        $price = $product->price ?? ($product->sale_price ?? 0);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
            $cart[$product->id]['total'] = $cart[$product->id]['quantity'] * $cart[$product->id]['price'];
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'title' => $product->title ?? 'Product',
                'price' => (float)$price,
                'quantity' => $qty,
                'image' => $product->image ?? 'images/product.png',
                'total' => (float)$price * $qty,
            ];
        }

        session(['cart' => $cart]);

        $cartCount = array_sum(array_column($cart, 'quantity'));

        return response()->json(['status' => 'success', 'message' => 'Product added to cart', 'cartCount' => $cartCount]);
    }


    /**
     * Add product to cart (supports one-time and booking (date range) products).
     *
     * Session cart structure:
     *  session('cart') = [
     *      '123' => [ 'id'=>123, 'title'=>'...', 'price'=>99.0, 'quantity'=>2, 'total'=>198.0, 'image'=>'...', ],
     *      '45|2025-09-20|2025-09-26' => [ 'id'=>45, 'title'=>'Milk (weekly)', 'price'=>20.0, 'per_day_qty'=>1, 'days'=>7, 'quantity'=>7, 'start_date'=>'2025-09-20', 'end_date'=>'2025-09-26', 'total'=>140.0 ],
     *  ];
     */
    // public function add(Request $request)
    // {
    //     // Basic validation of fields that are common / optional
    //     $request->validate([
    //         'product_id' => 'required|integer|exists:products,id',
    //         'quantity' => 'nullable|integer|min:1',
    //         'start_date' => 'nullable|date',
    //         'end_date' => 'nullable|date|after_or_equal:start_date',
    //         'per_day_qty' => 'nullable|integer|min:1',
    //     ]);

    //     $product = Product::findOrFail($request->product_id);

    //     // load cart from session
    //     $cart = session()->get('cart', []);

    //     // choose price: prefer product->price or sale_price if present
    //     $price = $product->price ?? ($product->sale_price ?? 0);
    //     $price = (float) $price;

    //     // handle booking products (booking_type == 1)
    //     if ((int) $product->booking_type === 1) {
    //         // ensure dates present (extra safety)
    //         if (!$request->start_date || !$request->end_date) {
    //             return response()->json(['status' => 'error', 'message' => 'Please provide start and end dates for booking.'], 422);
    //         }

    //         // parse dates
    //         try {
    //             $start = Carbon::parse($request->start_date)->startOfDay();
    //             $end = Carbon::parse($request->end_date)->startOfDay();
    //         } catch (\Exception $e) {
    //             return response()->json(['status' => 'error', 'message' => 'Invalid dates provided.'], 422);
    //         }

    //         if ($end->lt($start)) {
    //             return response()->json(['status' => 'error', 'message' => 'End date cannot be before start date.'], 422);
    //         }

    //         // days is inclusive
    //         $days = $start->diffInDays($end) + 1;

    //         $perDayQty = (int) ($request->per_day_qty ?? 1);
    //         $perDayQty = max(1, $perDayQty);

    //         $lineQuantity = $perDayQty * $days; // total units billed

    //         // Composite cart key so same product can be booked for different ranges
    //         $key = $product->id . '|' . $start->toDateString() . '|' . $end->toDateString();

    //         if (isset($cart[$key])) {
    //             // If exists, increment per_day_qty and quantity
    //             // We treat quantity stored as total units (perDayQty * days)
    //             $cart[$key]['per_day_qty'] += $perDayQty;
    //             $cart[$key]['quantity'] += $lineQuantity;
    //             $cart[$key]['days'] = $days; // keep last computed days (should be same)
    //             $cart[$key]['total'] = round($cart[$key]['price'] * $cart[$key]['quantity'], 2);
    //         } else {
    //             $cart[$key] = [
    //                 'id' => $product->id,
    //                 'title' => $product->title ?? 'Product',
    //                 'price' => $price,
    //                 'per_day_qty' => $perDayQty,
    //                 'days' => $days,
    //                 'quantity' => $lineQuantity,
    //                 'start_date' => $start->toDateString(),
    //                 'end_date' => $end->toDateString(),
    //                 'image' => $product->image ?? 'images/product.png',
    //                 'total' => round($price * $lineQuantity, 2),
    //             ];
    //         }
    //     } else {
    //         // Normal one-time product
    //         $qty = (int) ($request->quantity ?? 1);
    //         $qty = max(1, $qty);

    //         // key is product id so same product increments quantity
    //         $key = (string) $product->id;

    //         if (isset($cart[$key])) {
    //             $cart[$key]['quantity'] += $qty;
    //             $cart[$key]['total'] = round($cart[$key]['price'] * $cart[$key]['quantity'], 2);
    //         } else {
    //             $cart[$key] = [
    //                 'id' => $product->id,
    //                 'title' => $product->title ?? 'Product',
    //                 'price' => $price,
    //                 'quantity' => $qty,
    //                 'image' => $product->image ?? 'images/product.png',
    //                 'total' => round($price * $qty, 2),
    //             ];
    //         }
    //     }

    //     // save back to session
    //     session(['cart' => $cart]);

    //     // calculate cartCount as sum of quantities (bookings count as units)
    //     $cartCount = array_sum(array_column($cart, 'quantity'));

    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Product added to cart',
    //         'cartCount' => $cartCount,
    //     ]);
    // }

    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $shipping = 0; // change as needed
        $tax = 0; // change as needed
        $total = $subtotal + $shipping + $tax;

        return view('cart.index', compact('cart', 'subtotal', 'shipping', 'tax', 'total'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$request->product_id])) {
            return redirect()->back()->with('error', 'Product not found in cart');
        }

        $cart[$request->product_id]['quantity'] = (int) $request->quantity;
        $cart[$request->product_id]['total'] = $cart[$request->product_id]['price'] * $cart[$request->product_id]['quantity'];

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('message', 'Cart updated');
    }

    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required|integer|exists:products,id']);

        $cart = session()->get('cart', []);

        if (isset($cart[$request->product_id])) {
            unset($cart[$request->product_id]);
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index')->with('message', 'Item removed from cart');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('message', 'Cart cleared');
    }
}