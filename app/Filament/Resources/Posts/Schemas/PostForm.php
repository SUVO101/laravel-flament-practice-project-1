<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Select::make('user_id')
                //     ->relationship('user', 'name')
                //     ->required(),
                TextInput::make('title')
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('slug', str($state)->slug());
                    })
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                FileUpload::make('featured_image')
                    ->image(),
                Select::make('category_id')
                    ->relationship('categories', 'name', modifyQueryUsing: fn (Builder $query) => $query->where('is_active', true))
                    ->multiple()
                    ->preload()
                    ->required(),
                RichEditor::make('body')->fileAttachmentsAcceptedFileTypes(['image/png', 'image/jpeg'])
                    ->required()->extraAttributes([
                            'style' => 'min-height: 400px;',
                        ])
                    ->columnSpanFull(),
                
                Select::make('status')
                    ->options(function () {
                        $role=auth()->user()->role;
                        if($role=='author'){
                            return [
                                'draft' => 'Draft',
                                'pending' => 'Pending',
                            ];
                        }else if(in_array($role,['editor','admin'])){
                            return [
                                'draft' => 'Draft',
                                'pending' => 'Pending',
                                'approved' => '✔ Approved',
                                'rejected' => '❌ Rejected',
                                'published' => 'Published',
                            ];
                        }else{
                            return [
                                'draft' => 'Draft',
                            ];
                        }
                    })
                    ->default('draft')->native(false)
                    ->required(),
            ])->columns(1);
    }
}
