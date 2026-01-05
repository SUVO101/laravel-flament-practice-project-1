<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;

class PostsPerCategory extends ChartWidget
{
    protected ?string $heading = 'Posts Per Category';
    protected ?string $pollingInterval = null;
    protected static ?int $sort = 3;

    // protected int|string|array $columnSpan = 'full';
    // public static function canView(): bool
    // {
    //     return Auth::check() && Auth::user()->role === 'admin';
    // }

    protected function getData(): array
    {
        if (in_array(Auth::user()->role, ['admin', 'editor'])) {
            $categories = Category::withCount('posts')->get();
        } else {
            $categories = Category::withCount(['posts as posts_count' => function ($q) {
                $q->where('user_id', Auth::user()->id); }])->whereHas('posts', function ($q) {
                    $q->where('user_id', Auth::user()->id); })->get();
        }
       

        return [
            'labels' => $categories->pluck('name')->toArray(),

            'datasets' => [
                [
                    'label' => 'Posts per Category',
                    'data' => $categories->pluck('posts_count')->toArray(),
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
        'responsive' => true,
        'indexAxis' => 'y',   // <-- move it here

        'scales' => [
            'y' => [
                'beginAtZero' => true,
                'ticks' => [
                    'precision' => 0,
                ],
            ],
        ],
    ];
    }
}
