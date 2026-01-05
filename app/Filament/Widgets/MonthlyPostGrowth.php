<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MonthlyPostGrowth extends ChartWidget
{
    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }
    protected ?string $heading = 'Monthly Post Growth';
    protected ?string $pollingInterval=null;
    protected static ?int $sort = 5;

    protected function getData(): array
    {
        $data = Post::select(
                DB::raw('MONTH(updated_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('updated_at', now()->year)
            ->where('status','published')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $months = [];
        $totals = [];

        foreach ($data as $row) {
            $months[] = date('M', mktime(0, 0, 0, $row->month, 1));
            $totals[] = $row->total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Posts',
                    'data' => $totals,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
