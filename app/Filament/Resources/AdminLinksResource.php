<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminLinksResource\Pages;
use App\Models\Link;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AdminLinksResource extends Resource
{
    protected static ?string $model = Link::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationLabel = 'All Links';

    protected static ?string $slug = 'admin-links';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->user()->hasRole('super_admin');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),
                Tables\Columns\TextColumn::make('original_url')
                    ->limit(50)
                    ->searchable()
                    ->label('Original URL'),
                Tables\Columns\TextColumn::make('short_url')
                    ->label('Short URL')
                    ->copyable()
                    ->state(fn ($record) => url("/{$record->short_code}")),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Active'),
                Tables\Columns\TextColumn::make('clicks_count')
                    ->sortable()
                    ->label('Clicks'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->label('Created'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAdminLinks::route('/'),
            'edit' => Pages\EditAdminLink::route('/{record}/edit'),
            'view' => Pages\ViewAdminLink::route('/{record}'),
        ];
    }
}
