<?php

namespace App\Actions\Cart;

use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class RemoveFromCartAction
{
    use AsAction;

    public function handle(int $flowerId, CartService $cartService): RedirectResponse
    {
        $cartService->remove($flowerId);

        return back()->with('success', 'Товар видалено з кошика');
    }
}
