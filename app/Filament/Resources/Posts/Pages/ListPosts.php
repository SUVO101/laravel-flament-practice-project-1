<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use App\Notifications\PostStatusChanged;
use App\Notifications\Test;
use Filament\Actions\CreateAction;
use Filament\Facades\Filament;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    // public function mount():void{
    //     Filament::auth()->user()->notify(
    //             new PostStatusChanged(
    //                 'hiiiii',
    //                 'hiiiii',
    //                 Filament::auth()->user()->name
    //             )
    //         );
    //    // dd('notification sent');
    // }
    public function getTabs(): array
    {
        return [
            'All' => Tab::make(),
            'Draft' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'draft'))
                ->visible(auth()->user()->role == 'author'),
            'Pending' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'pending'))
                ->hidden(auth()->user()->role == 'admin'),
            'Approved' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'approved')),
            'Rejected' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'rejected'))
                ->hidden(auth()->user()->role == 'admin'),
            'Published' => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('status', 'published')),
        ];
    }

}
