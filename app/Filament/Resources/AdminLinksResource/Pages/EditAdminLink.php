<?php

namespace App\Filament\Resources\AdminLinksResource\Pages;

use App\Filament\Resources\AdminLinksResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAdminLink extends EditRecord
{
    protected static string $resource = AdminLinksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
