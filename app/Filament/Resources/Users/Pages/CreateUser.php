<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        $user = $this->record;

        if ($user->role === 'customer') {
            $data = $this->form->getRawState();

            $user->customer()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $user->name,
                    'email' => $user->email,
                    'company_name' => $data['company_name'] ?? null,
                    'phone_number' => $data['phone_number'] ?? null,
                ]
            );
        }
    }
}