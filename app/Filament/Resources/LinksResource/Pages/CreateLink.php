<?php

namespace App\Filament\Resources\LinksResource\Pages;

use App\Filament\Resources\LinksResource;
use App\Models\Link;
use App\Services\LinkService;
use Filament\Resources\Pages\CreateRecord;

class CreateLink extends CreateRecord
{
    protected static string $resource = LinksResource::class;

    protected function handleRecordCreation(array $data): Link
    {
        return app(LinkService::class)->create(
            user: auth()->user(),
            originalUrl: $data['original_url'],
        );
    }
}
