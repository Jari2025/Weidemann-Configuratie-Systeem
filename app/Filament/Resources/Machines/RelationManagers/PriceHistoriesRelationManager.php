<?php

namespace App\Filament\Resources\MachineResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class PriceHistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'priceHistories';

    protected static ?string $title = 'Price History';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('price')
            ->columns([
                Tables\Columns\TextColumn::make('price')
                    ->label('Price')
                    ->money('EUR')
                    ->sortable(),
                Tables\Columns\TextColumn::make('valid_from')
                    ->label('Valid From')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('valid_to')
                    ->label('Valid To')
                    ->dateTime('Y-m-d H:i')
                    ->placeholder('Current')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_manual')
                    ->label('Manual')
                    ->boolean(),
            ])
            ->defaultSort('valid_from', 'desc')
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}