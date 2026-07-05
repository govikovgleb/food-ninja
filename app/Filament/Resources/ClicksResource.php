<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClicksResource\Pages;
use App\Models\Click;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ClicksResource extends Resource
{
    protected static ?string $model = Click::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-up';

    protected static ?string $navigationLabel = 'Clicks';

    protected static ?string $slug = 'clicks';

    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('super_admin');
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('link.original_url')
                    ->limit(40)
                    ->label('Link'),
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP'),
                Tables\Columns\TextColumn::make('user_agent')
                    ->limit(30)
                    ->label('User Agent'),
                Tables\Columns\TextColumn::make('referer')
                    ->limit(30)
                    ->label('Referer'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Time'),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('link');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClicks::route('/'),
        ];
    }
}
