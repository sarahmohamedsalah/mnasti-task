<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request, CartService $cart)
    {
        $product = Product::findOrFail($request->product_id);

        $cart->add($product, $request->quantity);

        return response()->json(['message' => 'Added to cart']);
    }

    public function view(CartService $cart)
    {
        return response()->json($cart->getCart());
    }
}
