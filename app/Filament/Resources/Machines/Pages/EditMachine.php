<?php

namespace App\Filament\Resources\Machines\Pages;

use App\Filament\Resources\Machines\MachineResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMachine extends EditRecord
{
    protected static string $resource = MachineResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterSave(): void
    {
        if ($this->record->wasChanged('base_price')) {
            $now = now();

            $this->record->priceHistories()
                ->whereNull('valid_to')
                ->update(['valid_to' => $now]);

            $this->record->priceHistories()->create([
                'price' => $this->record->base_price,
                'valid_from' => $now,
                'is_manual' => true,
            ]);
        }
    }
    

    protected function getHeaderActions(): array
    {
        return [
            
        ];
    }
}
