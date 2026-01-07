<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // =========================
    // SHOW CHECKOUT PAGE
    // =========================
    public function checkout()
    {
        return view('checkout');
    }

    // =========================
    // PLACE ORDER
    // =========================
    public function placeOrder(Request $request)
    {
        // 1️⃣ Get cart or empty array
        $cart = session('cart', []);

        // 2️⃣ Cart empty check
        if (count($cart) === 0) {
            return redirect()->route('checkout')
                ->with('success', 'Your cart is empty!');
        }

        // 3️⃣ Validate billing info
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'phone'      => 'required|string|max:20',
            'email'      => 'required|email',
            'country'    => 'required|string',
            'state'      => 'required|string',
            'city'       => 'required|string',
            'address'    => 'required|string',
        ]);

        // 4️⃣ Calculate total amount
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
        }

        // 5️⃣ Create Order
        $order = Order::create([
            'user_id'      => Auth::id(),
            'first_name'   => $request->first_name,
            'last_name'    => $request->last_name,
            'phone'        => $request->phone,
            'email'        => $request->email,
            'country'      => $request->country,
            'state'        => $request->state,
            'city'         => $request->city,
            'address'      => $request->address,
            'total_amount' => $totalAmount,
            'status'       => 'pending',
            'vendor_id'    => null, // optional: only set if needed
        ]);

        // 6️⃣ Save Order Items
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);

            OrderItem::create([
                'order_id'  => $order->id,
                'product_id'=> $productId,
                'vendor_id' => $product->vendor_id ?? null,
                'price'     => $item['price'],
                'quantity'  => $item['quantity'],
                'subtotal'  => $item['price'] * $item['quantity'],
            ]);
        }

        // 7️⃣ Clear Cart
        session()->forget('cart');

        // 8️⃣ Redirect with success message
        return redirect()->route('checkout')
            ->with('success', '🎉 Your order has been placed successfully!');
    }
}
