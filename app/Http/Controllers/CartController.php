<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())
            ->with('product.images')
            ->get();

        return view('cart', compact('cartItems'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::with('images')->findOrFail($id);

        $cartItem = Cart::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $id,
        ]);

        $cartItem->qty = $cartItem->exists ? $cartItem->qty + 1 : 1;
        $cartItem->save();

        $cartCount = Cart::where('user_id', auth()->id())->sum('qty');

        return response()->json([
            'success' => true,
            'cart_count' => $cartCount,
            'message' => 'Product added to cart!'
        ]);
    }

    public function remove(Request $request, $id)
    {
        Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->delete();

        $cartCount = Cart::where('user_id', auth()->id())->sum('qty');

        return response()->json([
            'success' => true,
            'cart_count' => $cartCount,
        ]);
    }

    public function updateQty(Request $request, $id)
    {
        $cartItem = Cart::where('user_id', auth()->id())
            ->where('product_id', $id)
            ->first();

        if (! $cartItem) {
            return response()->json(['success' => false]);
        }

        if ($request->action === 'increase') {
            $cartItem->qty += 1;
        } elseif ($request->action === 'decrease') {
            $cartItem->qty = max(1, $cartItem->qty - 1);
        }

        $cartItem->save();

        return response()->json([
            'success' => true,
            'qty' => $cartItem->qty,
        ]);
    }
}
