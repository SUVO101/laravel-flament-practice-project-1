<?php

namespace App\Filament\Resources\Posts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;


class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image'),
                TextColumn::make('approved_by')
                        ->label('Approved By')
                        ->badge()
                        ->color('success')
                        ->icon('heroicon-o-user')
                        ->visible(function(){
                            if(auth()->user()->role=='admin'){
                                return true;
                            }
                            return false;
                        })
                        ->placeholder('-')
                        ->searchable(),
                TextColumn::make('approved_at')
                        ->label('Approved At')
                        ->visible(function(){
                            if(auth()->user()->role=='admin'){
                                return true;
                            }
                            return false;
                        })
                        ->placeholder('-')
                        ->since(),
                TextColumn::make('user.name')->label('Author')
                ->hidden(function(){
                    if(auth()->user()->role=='author'){
                        return true;
                    }
                    return false;
                })
                    ->searchable(),
                TextColumn::make('title')
                      ->words(5,$end='...')
                      ->toggleable(
                        isToggledHiddenByDefault: auth()->user()->role === 'admin'?true:false
                      )
                      ->searchable(),
                TextColumn::make('slug')
                    ->searchable()->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('categories.name')
                             ->separator(',')
                             ->icon('heroicon-o-tag')
                             ->listWithLineBreaks()
                             ->badge()
                             ->toggleable(
                        isToggledHiddenByDefault: auth()->user()->role === 'admin'?true:false
                      )
                             ->color('success'),
                TextColumn::make('status')
                ->icon(function ($state){
                    return match ($state) {
                        'draft' => 'heroicon-o-document-text',
                        'pending' => 'heroicon-o-clock',
                        'published' => 'heroicon-o-check-badge',
                        'approved' => 'heroicon-o-check-circle',
                        'rejected' => 'heroicon-o-x-circle',
                    };
                })
                ->color(function ($state){
                    return match ($state) {
                        'draft' => 'danger',
                        'pending' => 'warning',
                        'published' => 'success',
                        'approved' => 'success',
                        'rejected' => 'danger',
                    };
                })
                    ->badge(),
                TextColumn::make('created_at')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                ->native(false)
                    ->options(function (){
                        if(auth()->user()->role=='author') {
                            return [
                                'draft' => 'Draft',
                                'pending' => 'Pending',
                            ];
                        }else if(in_array(auth()->user()->role,['editor','admin'])) {
                            return [
                                'approved' => 'Approved',
                                'rejected'=>'Rejected',
                                'pending' => 'Pending',
                                'published' => 'Published',
                            ];
                        }else{
                            return [
                                'draft' => 'Draft',
                            ];
                        }
                    })
                    ->query(function (Builder $query, array $data) {
                        if (!$data['value']) {
                            return $query;
                        }

                        return $query->where('status', $data['value']);
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make()
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
