<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MyWidget extends StatsOverviewWidget
{
    protected ?string $pollingInterval = null;
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        $user = auth()->user();

        // AUTHOR
        if ($user->role === 'author') {
            return [
                Stat::make('Drafts', Post::where('user_id', $user->id)
                                    ->where('status', 'draft')->count())
                                    ->icon('heroicon-o-document-text'),
                Stat::make('Pending', Post::where('user_id', $user->id)
                                ->where('status', 'pending')->count())
                                ->icon('heroicon-o-clock'),
                Stat::make('Approved', Post::where('user_id', $user->id)
                                  ->where('status', 'approved')->count())
                                  ->icon('heroicon-o-check-circle'),
                Stat::make('Rejected', Post::where('user_id', $user->id)
                           ->where('status', 'rejected')->count())
                           ->icon('heroicon-o-x-circle'),
            ];
        }

        // EDITOR
        if ($user->role === 'editor') {
            return [
                Stat::make('Pending', Post::where('status', 'pending')->count())
                             ->icon('heroicon-o-clock'),
                Stat::make('Approved', Post::where('status', 'approved')->count())
                             ->icon('heroicon-o-check-circle'),
                Stat::make('Rejected', Post::where('status', 'rejected')->count())
                             ->icon('heroicon-o-x-circle'),
            ];
        }

        // ADMIN
        return [
            Stat::make('Approved Posts', Post::where('status', 'approved')->count())
                             ->icon('heroicon-o-check-circle'),
            Stat::make('Published Posts', Post::where('status', 'published')->count())
                            ->icon('heroicon-o-document-text'),
        ];
    }
}
