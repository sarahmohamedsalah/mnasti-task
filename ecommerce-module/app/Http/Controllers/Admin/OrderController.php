<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function refund($id)
    {
        DB::transaction(function () use ($id) {

            $order = Order::with('items.product')->findOrFail($id);

            if ($order->status === 'refunded') {
                throw new \Exception("Already refunded");
            }

            foreach ($order->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);
            }

            $order->update(['status' => 'refunded']);
        });

        return response()->json(['message' => 'Order refunded successfully']);
    }
}

