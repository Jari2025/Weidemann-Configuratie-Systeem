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
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('model_name')
                    ->required(),
                TextInput::make('base_price')
                    ->numeric()
                    ->required(),
                FileUpload::make('image_path')
                    ->image()
                    ->directory('machines')
                    ->disk('public')
                    ->nullable(),
            ]);
    }
}