<?php

namespace App\Actions\Cart;

use App\Models\Flower;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class AddToCartAction
{
    use AsAction;

    public function handle(Flower $flower, CartService $cartService, int $quantity = 1): RedirectResponse
    {
        // Валідація залишків (Devil's advice)
        if ($flower->stock_quantity < $quantity) {
            return back()->with('error', 'Вибачте, недостатньо товару на складі.');
        }

        $cartService->add($flower, $quantity);

        return back()->with('success', 'Квітку додано до кошика!');
    }
}
