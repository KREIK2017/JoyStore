<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $cart = $request->input('cart', []); 

        try {
            DB::beginTransaction();

            // 1. Виклик процедури ініціалізації (Критерій 12)
            DB::statement("CALL sp_InitJoyOrder(?, @p_order_id)", [1]); // ID=1 для демо
            $orderId = DB::select("SELECT @p_order_id as id")[0]->id;

            // 2. Додавання товарів
            foreach ($cart as $productId => $quantity) {
                $product = \App\Models\Product::findOrFail($productId);
                
                \App\Models\OrderItem::create([
                    'order_id' => $orderId,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product->price
                ]);
            }

            DB::commit();

            // Отримуємо дані замовлення, щоб побачити знижку від тригера
            $order = \App\Models\Order::find($orderId);

            return redirect()->back()->with('success', 
                "Ура! Замовлення створено. Сума: {$order->total_price} ₴ (Знижка від SQL-тригера: {$order->discount_amount} ₴)"
            );

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Помилка: ' . $e->getMessage());
        }
    }
}
