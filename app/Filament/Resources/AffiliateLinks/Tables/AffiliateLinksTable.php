<?php

namespace App\Filament\Resources\AffiliateLinks\Tables;

use App\Enums\AffiliatePlatform;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class AffiliateLinksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(36),
                TextColumn::make('platform')
                    ->label('Platform')
                    ->badge()
                    ->formatStateUsing(fn (AffiliatePlatform|string $state): string => $state instanceof AffiliatePlatform ? $state->label() : (AffiliatePlatform::tryFrom($state)?->label() ?? (string) $state))
                    ->color(fn (AffiliatePlatform|string $state): string => ($state instanceof AffiliatePlatform ? $state : AffiliatePlatform::tryFrom($state))?->badgeColor() ?? 'gray')
                    ->sortable(),
                TextColumn::make('priority')
                    ->label('Prioritas')
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                TextColumn::make('clicks_count')
                    ->label('Total Klik')
                    ->counts('clicks')
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                SelectFilter::make('platform')
                    ->label('Platform')
                    ->options(collect(AffiliatePlatform::cases())->mapWithKeys(
                        fn (AffiliatePlatform $platform): array => [$platform->value => $platform->label()]
                    )),
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }
}
