<?php

namespace App\Filament\Widgets;

use App\Models\ExamSet;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class TopExamSets extends TableWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Top 5 Paket Soal Terpopuler';

    public function table(Table $table): Table
    {
        return $table
            ->paginated(false)
            ->query(fn (): Builder => ExamSet::query()
                ->with(['subject', 'grade'])
                ->withCount('attempts')
                ->orderByDesc('attempts_count')
                ->limit(5))
            ->columns([
                TextColumn::make('title')
                    ->label('Paket Soal')
                    ->limit(32),
                TextColumn::make('subject.name')
                    ->label('Mapel')
                    ->badge(),
                TextColumn::make('grade.name')
                    ->label('Kelas'),
                TextColumn::make('attempts_count')
                    ->label('Pengerjaan')
                    ->numeric(),
            ]);
    }
}
