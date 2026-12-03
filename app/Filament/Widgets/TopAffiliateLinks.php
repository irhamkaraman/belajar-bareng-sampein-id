<?php

namespace App\Filament\Widgets;

use App\Enums\AffiliatePlatform;
use App\Models\AffiliateLink;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopAffiliateLinks extends TableWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Top 5 Link Afiliasi';

    public function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->query(fn (): Builder => AffiliateLink::query()
                ->withCount('clicks')
                ->orderByDesc('clicks_count')
                ->limit(5))
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Promo')
                    ->limit(32),
                TextColumn::make('platform')
                    ->label('Platform')
                    ->badge()
                    ->formatStateUsing(fn (AffiliatePlatform|string $state): string => $state instanceof AffiliatePlatform ? $state->label() : (AffiliatePlatform::tryFrom($state)?->label() ?? (string) $state)),
                TextColumn::make('clicks_count')
                    ->label('Klik')
                    ->numeric(),
            ]);
    }
}
