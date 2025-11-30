<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;

class CartController extends Controller
{

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $user = auth('api')->user();
        $product = Product::find($request->product_id);
        $quantity = $request->quantity ?? 1;

        // active cart automatically
        $cart = Cart::firstOrCreate(
            ['user_id' => $user->id, 'status' => 'active'],
            ['total_amount' => 0]
        );

        CartItem::updateOrCreate(
            ['cart_id' => $cart->id, 'product_id' => $product->id],
            [
                'user_id' => $user->id,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'line_total' => $product->price * $quantity,
            ]
        );

        // cart total
        $cart->total_amount = $cart->cartItems()->sum('line_total');
        $cart->save();

        return response()->json([
            'message' => 'Product added to cart successfully.',
            'cart' => $cart->load('cartItems.product')
        ], 201);
    }

}
