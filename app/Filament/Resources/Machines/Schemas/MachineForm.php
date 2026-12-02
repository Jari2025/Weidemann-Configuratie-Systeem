<?php

namespace App\Filament\Resources\Machines\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class MachineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('article_number')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('model_name')
                    ->required(),
                TextInput::make('base_price')
                    ->required()
                    ->numeric()
                    ->prefix('EUR'),
                FileUpload::make('image_path')
                    ->image()
                    ->directory('machines'),
                Select::make('extra_options')
                    ->label('Extra Options')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->relationship(
                        name: 'options',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn(Builder $query) => $query->where('is_attachment', false),
                    ),
                Select::make('attachments')
                    ->label('Attachments')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->relationship(
                        name: 'options',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn(Builder $query) => $query->where('is_attachment', true),
                    ),
            ]);
    }
}