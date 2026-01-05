<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               Section::make("User Information")
               ->columns(3)
               ->schema([
                    TextEntry::make('name'),
                    TextEntry::make('email')
                        ->label('Email address'),
                    TextEntry::make('role')
                        ->label('Role')->badge()->color(fn (string $state): string => match ($state) {
                            'author' => 'info',
                            'editor' => 'warning',
                            'admin' => 'success',
                            'viewer' => 'danger',
                        }),
                    TextEntry::make('created_at')
                        ->dateTime()
                        ->placeholder('-')->since(),
                    TextEntry::make('updated_at')
                        ->dateTime()
                        ->placeholder('-')->since(),
               ])
            ])->columns(1);
    }
}
