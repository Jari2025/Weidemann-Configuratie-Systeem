<?php

namespace App\Filament\Resources\Machines\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PriceHistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'priceHistories';

    protected static ?string $title = 'Price History';

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('valid_from', 'desc')
            ->columns([
                TextColumn::make('price')
                    ->label('Price')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('valid_from')
                    ->label('Valid From')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('valid_to')
                    ->label('Valid To')
                    ->dateTime()
                    ->placeholder('Active'),
                IconColumn::make('is_manual')
                    ->label('Manual')
                    ->boolean(),
            ]);
    }
}