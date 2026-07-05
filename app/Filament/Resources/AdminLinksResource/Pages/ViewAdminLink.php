<?php

namespace App\Filament\Resources\AdminLinksResource\Pages;

use App\Filament\Resources\AdminLinksResource;
use Filament\Actions;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewAdminLink extends ViewRecord
{
    protected static string $resource = AdminLinksResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                TextEntry::make('short_url')
                    ->label('Short URL')
                    ->state(fn ($record) => url("/{$record->short_code}"))
                    ->copyable()
                    ->copyMessage('Short link copied!'),
                TextEntry::make('original_url')
                    ->label('Original URL')
                    ->url(fn ($record) => $record->original_url),
                TextEntry::make('user.name')
                    ->label('Owner'),
                TextEntry::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->color(fn (bool $state): string => $state ? 'success' : 'danger')
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive'),
                TextEntry::make('clicks_count')
                    ->label('Total Clicks'),
                TextEntry::make('created_at')
                    ->label('Created')
                    ->dateTime(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
