<?php

namespace App\Filament\Resources\Options\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('article_number')
                    ->searchable(),
                    
                ImageColumn::make('image_path')
                    ->label('Image'),
                TextColumn::make('name')
                    ->searchable(),
                   
                TextColumn::make('price')
                    ->money('EUR'),
                  
                TextColumn::make('category')
                    ->searchable(),
                       
                IconColumn::make('is_attachment')
                    ->label('Attachment')
                    ->boolean(),
                    
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}