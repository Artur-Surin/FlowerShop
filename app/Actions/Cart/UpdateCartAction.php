<?php

namespace App\Actions\Cart;

use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Lorisleiva\Actions\Concerns\AsAction;

class UpdateCartAction
{
    use AsAction;

    public function handle(int $flowerId, int $quantity, CartService $cartService): RedirectResponse
    {
        $cartService->update($flowerId, $quantity);

        return back();
    }
}
