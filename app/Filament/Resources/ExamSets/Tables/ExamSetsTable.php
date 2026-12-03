<?php

namespace App\Filament\Resources\ExamSets\Tables;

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
use Illuminate\Database\Eloquent\Builder;

class ExamSetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Judul Paket')
                    ->searchable()
                    ->sortable()
                    ->limit(40),
                TextColumn::make('subject.name')
                    ->label('Pelajaran')
                    ->badge()
                    ->sortable(),
                TextColumn::make('grade.level.name')
                    ->label('Tingkat')
                    ->badge()
                    ->color('info'),
                TextColumn::make('grade.name')
                    ->label('Kelas')
                    ->sortable(),
                TextColumn::make('questions_count')
                    ->label('Soal')
                    ->counts('questions')
                    ->sortable(),
                TextColumn::make('duration_minutes')
                    ->label('Durasi')
                    ->formatStateUsing(fn (?int $state): string => $state ? "{$state} mnt" : 'Bebas'),
                ToggleColumn::make('is_published')
                    ->label('Terbit'),
            ])
            ->filters([
                SelectFilter::make('subject_id')
                    ->label('Mata Pelajaran')
                    ->relationship('subject', 'name'),
                SelectFilter::make('level_id')
                    ->label('Tingkatan')
                    ->relationship('grade.level', 'name'),
                SelectFilter::make('grade_id')
                    ->label('Kelas')
                    ->relationship('grade', 'name'),
                TernaryFilter::make('is_published')
                    ->label('Status Terbit'),
                TrashedFilter::make(),
            ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['subject', 'grade.level']))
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
