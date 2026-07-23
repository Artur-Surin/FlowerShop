<?php

namespace App\Actions;

use App\Models\Flower;
use App\Models\Category;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class HomeAction
{
    use AsAction;

    public function handle(): Response
    {
        return Inertia::render('Home', [
            'hero' => [
                'title' => 'Елегантні букети для особливих моментів',
                'subtitle' => 'Доставка квітів по Кропивницькому та області від 60 хвилин. Створюємо настрій, а не просто букети.',
                'image' => 'https://images.unsplash.com/photo-1526047932273-341f2a7631f9?q=80&w=1920'
            ],
            'categories' => Category::withCount('flowers')->take(8)->get(),
            'popular_flowers' => Flower::with('category')->where('is_active', true)->where('stock_quantity', '>', 0)->take(4)->get(),
            'sale_flowers' => Flower::with('category')->where('is_active', true)->whereNotNull('old_price')->take(4)->get(),
            'new_flowers' => Flower::with('category')->where('is_active', true)->latest()->take(4)->get(),
        ]);
    }
}
