<?php

namespace App\Actions;

use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class ShowCheckoutAction
{
    use AsAction;

    public function handle(): Response
    {
        return Inertia::render('Checkout');
    }
}
