<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function checkout(CartService $cart)
    {
        $cartItems = $cart->getCart();

        DB::transaction(function () use ($cart, $cartItems) {

            foreach ($cartItems as $item) {
                $product = Product::find($item['product_id']);

                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Not enough stock for {$product->name}");
                }
            }

            $order = Order::create([
                'total_amount' => $cart->total(),
                'status' => 'completed'
            ]);

            foreach ($cartItems as $item) {
                $product = Product::find($item['product_id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price
                ]);

                $product->decrement('stock_quantity', $item['quantity']);
            }

            $cart->clear();
        });

        return response()->json(['message' => 'Order placed successfully']);
    }
}
