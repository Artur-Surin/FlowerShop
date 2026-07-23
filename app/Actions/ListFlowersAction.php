<?php

namespace App\Actions;

use App\Models\Flower;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class ListFlowersAction
{
    use AsAction;

    public function handle(\Illuminate\Http\Request $request): Response
    {
        $query = Flower::query()
            ->with('category')
            ->where('is_active', true);

        if ($request->filled('category')) {
            $cat = $request->input('category');
            if ($cat === 'sales') {
                $query->whereNotNull('old_price');
            } else {
                $query->whereHas('category', function ($q) use ($cat) {
                    $q->where('slug', $cat);
                });
            }
        }

        $sort = $request->input('sort');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } else {
            $query->latest();
        }

        $flowers = $query->get();

        return Inertia::render('Flowers/Index', [
            'flowers' => $flowers,
            'filters' => $request->only(['category', 'sort'])
        ]);
    }
}
