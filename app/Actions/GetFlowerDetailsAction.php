<?php

namespace App\Actions;

use App\Models\Flower;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class GetFlowerDetailsAction
{
    use AsAction;

    public function handle(string $slug): Response
    {
        $flower = Flower::query()
            ->with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return Inertia::render('Flowers/Show', [
            'flower' => $flower
        ]);
    }
}
