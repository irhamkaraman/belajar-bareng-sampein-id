<?php

namespace App\Filament\Resources\Attempts\Tables;

use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AttemptsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('participant_name')
                    ->label('Nama Siswa')
                    ->default('Anonim')
                    ->searchable(),
                TextColumn::make('examSet.title')
                    ->label('Paket Soal')
                    ->limit(35)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('score')
                    ->label('Nilai')
                    ->numeric(decimalPlaces: 1)
                    ->sortable(),
                IconColumn::make('is_passed')
                    ->label('Lulus')
                    ->boolean(),
                TextColumn::make('correct_count')
                    ->label('Benar'),
                TextColumn::make('wrong_count')
                    ->label('Salah'),
                TextColumn::make('explanation_unlocked_at')
                    ->label('Pembahasan Dibuka')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Belum'),
                TextColumn::make('finished_at')
                    ->label('Selesai')
                    ->dateTime('d M Y H:i')
                    ->placeholder('Berlangsung')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('exam_set_id')
                    ->label('Paket Soal')
                    ->relationship('examSet', 'title'),
                Filter::make('created_at')
                    ->label('Tanggal Pengerjaan')
                    ->form([
                        DatePicker::make('from')->label('Dari Tanggal'),
                        DatePicker::make('until')->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'] ?? null, fn (Builder $q, string $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['until'] ?? null, fn (Builder $q, string $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('examSet'))
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
