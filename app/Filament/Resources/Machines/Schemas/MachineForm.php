<?php

namespace App\Filament\Resources\Machines\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MachineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('article_number')
                    ->required(),
                TextInput::make('model_name')
                    ->required(),
                TextInput::make('base_price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                FileUpload::make('image_path')
                    ->image(),
                TextInput::make('color')
                    ->default(null),
            ]);
    }
}
