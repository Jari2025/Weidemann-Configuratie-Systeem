<?php

namespace App\Filament\Resources\Machines\RelationManagers;

use App\Filament\Resources\Machines\Pages\ViewMachine;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class PriceHistoriesRelationManager extends RelationManager
{
    protected static string $relationship = 'priceHistories';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return $pageClass === ViewMachine::class;
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('price')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('valid_from')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('valid_to')
                    ->dateTime()
                    ->placeholder('Current')
                    ->sortable(),
                IconColumn::make('is_manual')
                    ->boolean(),
            ])
            ->defaultSort('valid_from', 'desc');
    }
}