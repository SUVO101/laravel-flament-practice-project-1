<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Auth;
use Filament\Widgets\ChartWidget;

class UserStatusChart extends ChartWidget
{
    protected ?string $heading = 'User Status Chart';
    protected ?string $pollingInterval = null;
    protected static ?int $sort = 4;

    public static function canView(): bool
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }

    protected function getData(): array
    {
       return [
            'datasets' => [
                [
                    'data' => [
                        User::where('role', 'admin')->count(),
                        User::where('role', 'editor')->count(),
                        User::where('role', 'author')->count(),
                        User::where('role', 'viewer')->count(),
                    ],
                    'backgroundColor' => [
                        'rgb(188, 0, 0)',
                        'rgb(255, 165, 0)',
                        'rgb(0, 128, 0)',
                        'rgb(0, 0, 255)',
                    ],
                ],
            ],
            'labels' => [
                'Admin',
                'Editor',
                'Author',
                'Viewer',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
