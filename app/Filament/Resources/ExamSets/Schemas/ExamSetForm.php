<?php

namespace App\Filament\Resources\ExamSets\Schemas;

use App\Models\Grade;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ExamSetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Paket Soal')
                    ->columns(2)
                    ->schema([
                        Select::make('subject_id')
                            ->label('Mata Pelajaran')
                            ->relationship('subject', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('grade_id')
                            ->label('Kelas')
                            ->options(fn () => Grade::query()->with('level')->ordered()->get()->mapWithKeys(
                                fn (Grade $grade): array => [$grade->id => "{$grade->level->name} - {$grade->name}"]
                            ))
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('title')
                            ->label('Judul Paket Soal')
                            ->required()
                            ->maxLength(180)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(180),
                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Pengaturan Pengerjaan')
                    ->columns(3)
                    ->schema([
                        TextInput::make('duration_minutes')
                            ->label('Durasi (menit)')
                            ->numeric()
                            ->minValue(1)
                            ->nullable()
                            ->helperText('Kosongkan jika tanpa batas waktu.'),
                        TextInput::make('pass_score')
                            ->label('Nilai KKM / Lulus')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(70)
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('shuffle_questions')
                            ->label('Acak Urutan Soal')
                            ->default(false),
                        Toggle::make('shuffle_options')
                            ->label('Acak Pilihan Jawaban')
                            ->default(false),
                        Toggle::make('is_published')
                            ->label('Terbitkan (Publik)')
                            ->default(false),
                    ]),
            ]);
    }
}
