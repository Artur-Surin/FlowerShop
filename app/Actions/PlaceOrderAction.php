<?php

namespace App\Actions;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Flower;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Lorisleiva\Actions\Concerns\AsAction;

class PlaceOrderAction
{
    use AsAction;

    public function handle(Request $request, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'delivery_address' => 'required|string',
            'delivery_date' => 'required|string',
            'delivery_time' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $cartItems = $cartService->get();
        if (empty($cartItems)) {
            return back()->with('error', 'Ваш кошик порожній.');
        }

        return DB::transaction(function () use ($validated, $cartItems, $cartService) {
            $order = Order::create([
                ...$validated,
                'total_price' => $cartService->getTotal(),
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {
                // Створюємо запис про товар у замовленні
                OrderItem::create([
                    'order_id' => $order->id,
                    'flower_id' => $item['id'],
                    'flower_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['price'] * $item['quantity'],
                ]);

                // Зменшуємо залишки на складі
                $flower = Flower::find($item['id']);
                if ($flower) {
                    $flower->decrement('stock_quantity', $item['quantity']);
                }
            }

            $cartService->clear();

            return redirect()->route('home')->with('success', "Замовлення №{$order->id} успішно оформлено! Ми зателефонуємо вам найближчим часом.");
        });
    }
}
