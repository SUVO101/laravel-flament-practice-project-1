<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("Create Category")->components([
                    TextInput::make('name')
                    ->live(onBlur:true)
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('slug', str($state)->slug());
                    })
                    ->required(),
                TextInput::make('slug')->readOnly()
                    ->required(),
                Toggle::make('is_active')->label("Is Active")
                    ->required()->default(true),
                ])->columns(3)
            ])->columns(1);
    }
}
