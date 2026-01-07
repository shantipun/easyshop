<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Vendor Dashboard → Orders list
    public function index()
    {
        $vendorId = Auth::id(); // assuming vendor is authenticated

        // Get orders that have items for this vendor
        $orders = Order::whereHas('items', function($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })
        ->with(['items' => function($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId)->with('product');
        }, 'user'])
        ->orderBy('created_at', 'desc')
        ->get();

        return view('vendor.orders', compact('orders'));
         $orders = Order::with('user')->orderBy('id', 'desc')->get();

        return view('admin.orders', compact('orders'));
    }

    // Vendor → Order details
    public function show($orderId)
    {
        $vendorId = Auth::id();

        $order = Order::with(['items' => function($q) use ($vendorId) {
            $q->where('vendor_id', $vendorId)->with('product');
        }, 'user'])
        ->findOrFail($orderId);

        return view('vendor.order-detail', compact('order'));
    }

    // Mark order shipped
    public function ship($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->status = 'shipped';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as shipped!');
    }

    // Mark order completed
    public function complete($orderId)
    {
        $order = Order::findOrFail($orderId);
        $order->status = 'completed';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as completed!');
    }
 
    // Controller
   public function adminIndex()
    {
        $orders = Order::latest()->get();
        return view('admin.orders', compact('orders'));
    }

    // Admin: show single order
    public function detail($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('admin.order-detail', compact('order'));
    }
public function createOrder(Request $request)
{
    $user = Auth::user();

    // Validate required fields (adjust according to your DB)
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'address' => 'required|string|max:500',
        'city' => 'required|string|max:255',
        'postal_code' => 'required|string|max:20',
    ]);

    // Create the order
$email = Auth::user()->email;

Order::create([
    'user_id' => Auth::id(),
    'first_name' => $request->first_name,
    'last_name' => $request->last_name,
    'email' => $request->email,
    'phone' => $request->phone,
    'address' => $request->address,

        'state' => $request->state,
    'city' => $request->city,
    'country' => $request->country,   // <-- add this
    'shipping_address' => $request->address,
    'subtotal' => $subtotal,
    'total_amount' => $total,
    'status' => 'pending',
    'payment_status' => 'unpaid',
]);



    // Add order items from the cart
    foreach ($user->cart as $cartItem) {
        $order->orderItems()->create([
            'product_id' => $cartItem->product_id,
            'vendor_id' => $cartItem->product->vendor_id,
            'quantity' => $cartItem->quantity,
            'price' => $cartItem->product->price,
        ]);
    }

    // Optionally, clear the cart
    $user->cart()->delete();

    return redirect()->route('user.history')->with('success', 'Order placed successfully!');
}


}
