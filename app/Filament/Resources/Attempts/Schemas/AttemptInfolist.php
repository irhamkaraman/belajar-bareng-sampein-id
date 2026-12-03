<?php

namespace App\Filament\Resources\Attempts\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AttemptInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pengerjaan Siswa')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('uuid')
                            ->label('UUID'),
                        TextEntry::make('participant_name')
                            ->label('Nama Siswa')
                            ->default('Anonim'),
                        TextEntry::make('examSet.title')
                            ->label('Paket Soal'),
                        TextEntry::make('score')
                            ->label('Nilai Akhir')
                            ->suffix(' / 100'),
                        IconEntry::make('is_passed')
                            ->label('Status Lulus')
                            ->boolean(),
                        TextEntry::make('earned_points')
                            ->label('Poin Didapat'),
                        TextEntry::make('total_points')
                            ->label('Total Poin'),
                        TextEntry::make('correct_count')
                            ->label('Jumlah Benar'),
                        TextEntry::make('wrong_count')
                            ->label('Jumlah Salah'),
                        TextEntry::make('started_at')
                            ->label('Mulai')
                            ->dateTime('d M Y H:i:s'),
                        TextEntry::make('finished_at')
                            ->label('Selesai')
                            ->dateTime('d M Y H:i:s')
                            ->placeholder('-'),
                        TextEntry::make('explanation_unlocked_at')
                            ->label('Pembahasan Dibuka')
                            ->dateTime('d M Y H:i:s')
                            ->placeholder('Belum dibuka'),
                    ]),
            ]);
    }
}
