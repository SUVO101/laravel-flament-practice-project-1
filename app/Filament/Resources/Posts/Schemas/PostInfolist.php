<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\TextSize;

class PostInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               Section::make()
                    ->schema([
                           
 // 1️⃣ Featured Image (Full Width)
                ImageEntry::make('featured_image')
                    ->hiddenLabel()
                    ->columnSpanFull()
                    ->alignCenter()
                    ->height(500)
                    ->extraImgAttributes(['class' => 'object-cover rounded-lg'])
                    ->placeholder('-'),

                // 2️⃣ Title
                TextEntry::make('title')
                    ->hiddenLabel()
                    ->size(TextSize::Large)
                    ->weight('bold')
                    ->columnSpanFull(),


Group::make([
    
    TextEntry::make('categories.name')
        ->hiddenLabel()
        ->color('success')
        ->badge()
        ->separator(', ')
        ->icon('heroicon-o-tag')->columnSpan(2),

    TextEntry::make('user.name')
        ->hiddenLabel()
        ->color('info')
        ->badge()
        ->icon('heroicon-o-user'),

    TextEntry::make('status')
        ->hiddenLabel()
        ->badge()
        ->icon(fn ($state) => match ($state) {
            'draft' => 'heroicon-o-document-text',
            'pending' => 'heroicon-o-clock',
            'published' => 'heroicon-o-check-circle',
            'approved' => 'heroicon-o-check-circle',
            'rejected' => 'heroicon-o-x-circle',
        })
        ->color(fn ($state) => match ($state) {
            'draft' => 'danger',
            'pending' => 'warning',
            'published' => 'success',
            'approved' => 'success',
            'rejected' => 'danger',
        }),

    TextEntry::make('updated_at')
        ->hiddenLabel()
        ->since()
        ->badge()
        ->icon('heroicon-o-clock'),

])
->columns(5),

                    // 4️⃣ Body Content
                    TextEntry::make('body')
                        ->hiddenLabel()
                        ->markdown()
                        ->columnSpanFull(),


                ])->columnSpanFull()->collapsible(),
            ]);
    }
}
