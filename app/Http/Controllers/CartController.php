<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    // Show cart page
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart-list', compact('cart')); // <-- here view name matches your file
    }

    // Add to cart
public function addAjax(Request $request)
{
    $productId = $request->product_id;
    $quantity = $request->quantity ?? 1;

    $cart = session()->get('cart', []);

    if(isset($cart[$productId])){
        $cart[$productId]['quantity'] += $quantity;
    } else {
        $product = \App\Models\Product::findOrFail($productId);
        $cart[$productId] = [
            "name" => $product->name,
            "quantity" => $quantity,
            "price" => $product->price,
            "image" => $product->image
        ];
    }

    session()->put('cart', $cart);

    // Return updated cart count
    $cartCount = array_sum(array_column($cart, 'quantity'));

    return response()->json(['count' => $cartCount]);
}
}
