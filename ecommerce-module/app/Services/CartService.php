<?php
// app/Services/CartService.php

namespace App\Services;

use App\Models\Product;

class CartService
{
    protected $cart;

    public function __construct()
    {
        $this->cart = session()->get('cart', []);
    }

    public function add(Product $product, int $quantity)
    {
        if (isset($this->cart[$product->id])) {
            $this->cart[$product->id]['quantity'] += $quantity;
        } else {
            $this->cart[$product->id] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $this->cart);
    }

    public function getCart()
    {
        return $this->cart;
    }

    public function clear()
    {
        session()->forget('cart');
    }

    public function total()
    {
        return collect($this->cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });
    }
}
