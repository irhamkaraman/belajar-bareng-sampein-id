<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Mata Pelajaran')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Pelajaran')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(120),
                        Select::make('icon')
                            ->label('Ikon Pelajaran')
                            ->options([
                                'book-open' => 'Buku Terbuka (Bahasa / Umum)',
                                'calculator' => 'Kalkulator (Matematika)',
                                'beaker' => 'Tabung Sains (IPA / IPAS)',
                                'globe-alt' => 'Bola Dunia (IPS / Geografi)',
                                'language' => 'Bahasa (Bahasa Inggris / Daerah)',
                                'shield-check' => 'Perisai (Pendidikan Pancasila)',
                                'academic-cap' => 'Topi Akademik (AKM / TKA / Umum)',
                                'sparkles' => 'Bintang / Percikan (Kreatif / AI)',
                                'chat-bubble-left-right' => 'Percakapan (Bahasa / Komunikasi)',
                                'code-bracket' => 'Kode Program (Koding & AI)',
                                'computer-desktop' => 'Komputer (Informatika)',
                                'cpu-chip' => 'Chip Prosesor (Teknologi / AI)',
                                'heart' => 'Hati (Agama / Budi Pekerti)',
                                'map-pin' => 'Pin Peta (Sejarah / Geografi)',
                                'moon' => 'Bulan (Pendidikan Agama Islam)',
                                'musical-note' => 'Not Musik (Seni Musik)',
                                'paint-brush' => 'Kuas Lukis (Seni Budaya)',
                                'puzzle-piece' => 'Keping Puzzle (Logika / AKM)',
                                'sun' => 'Matahari (Pendidikan Agama Hindu)',
                                'trophy' => 'Piala (PJOK / Olahraga)',
                                'wrench-screwdriver' => 'Perkakas (Prakarya / Rekayasa)',
                            ])
                            ->default('book-open')
                            ->searchable(),
                        ColorPicker::make('color')
                            ->label('Warna Aksen')
                            ->default('#6D28D9'),
                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),
            ]);
    }
}
