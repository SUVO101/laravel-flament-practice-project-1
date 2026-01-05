<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Widgets\ChartWidget;

class PostStatusChart extends ChartWidget
{
    protected ?string $heading = 'Post Status Chart';
    protected string $color = 'success';
    protected ?string $pollingInterval = null;
    protected static ?int $sort = 2;
    protected function getData(): array
    {
        $user = auth()->user();
     
        if ($user->role == 'author') {
            return [
                'datasets' => [
                    [
                        'label' => 'Posts',
                        'data' => [
                            Post::whereStatus('draft')->where('user_id', $user->id)->count(),
                            Post::whereStatus('pending')->where('user_id', $user->id)->count(),
                            Post::whereStatus('approved')->where('user_id', $user->id)->count(),
                            Post::whereStatus('rejected')->where('user_id', $user->id)->count(),
                            Post::whereStatus('published')->where('user_id', $user->id)->count(),
                        ],
                    ],
                ],
                'labels' => ['Draft', 'Pending', 'Approved', 'Rejected', 'Published'],
            ];
        }
        if ($user->role == 'editor') {
            return [
                'datasets' => [
                    [
                        'label' => 'Posts',
                        'data' => [
                            Post::whereStatus('pending')->count(),
                            Post::whereStatus('approved')->count(),
                            Post::whereStatus('rejected')->count(),
                            Post::whereStatus('published')->count(),
                        ],
                    ],
                ],
                'labels' => ['Pending', 'Approved', 'Rejected', 'Published'],
            ];
        }

        return [
                'datasets' => [
                    [
                        'label' => 'Posts',
                        'data' => [
                            Post::whereStatus('approved')->count(),
                            Post::whereStatus('published')->count(),
                        ],
                    ],
                ],
                'labels' => ['Approved','Published'],
            ];
        
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
