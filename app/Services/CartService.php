<?php

namespace App\Services;

use App\Models\Flower;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'shopping_cart';

    public function get(): array
    {
        $cart = Session::get($this->sessionKey, []);
        
        if (empty($cart)) {
            return [];
        }

        // Devil: Отримуємо свіжі ціни з бази даних
        $flowerIds = array_keys($cart);
        $flowers = Flower::whereIn('id', $flowerIds)->get()->keyBy('id');

        foreach ($cart as $id => $item) {
            if (isset($flowers[$id])) {
                $cart[$id]['price'] = $flowers[$id]->price;
                $cart[$id]['name'] = $flowers[$id]->name;
                $cart[$id]['image'] = $flowers[$id]->image_path;
                $cart[$id]['stock'] = $flowers[$id]->stock_quantity;
            } else {
                // Якщо товар видалено з бази — прибираємо його з кошика
                unset($cart[$id]);
            }
        }

        return $cart;
    }

    public function add(Flower $flower, int $quantity = 1): void
    {
        $cart = Session::get($this->sessionKey, []);

        if (isset($cart[$flower->id])) {
            $cart[$flower->id]['quantity'] += $quantity;
        } else {
            $cart[$flower->id] = [
                'id' => $flower->id,
                'name' => $flower->name,
                'price' => $flower->price,
                'quantity' => $quantity,
                'image' => $flower->image_path,
            ];
        }

        Session::put($this->sessionKey, $cart);
    }

    public function update(int $flowerId, int $quantity): void
    {
        $cart = Session::get($this->sessionKey, []);

        if (isset($cart[$flowerId])) {
            if ($quantity <= 0) {
                $this->remove($flowerId);
                return;
            }
            $cart[$flowerId]['quantity'] = $quantity;
            Session::put($this->sessionKey, $cart);
        }
    }

    public function remove(int $flowerId): void
    {
        $cart = Session::get($this->sessionKey, []);
        unset($cart[$flowerId]);
        Session::put($this->sessionKey, $cart);
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->get() as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function getCount(): int
    {
        $count = 0;
        foreach ($this->get() as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }

    public function clear(): void
    {
        Session::forget($this->sessionKey);
    }
}
