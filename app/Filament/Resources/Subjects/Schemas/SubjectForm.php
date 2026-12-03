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
                                'beaker' => 'Tabung Sains (IPA)',
                                'globe-alt' => 'Bola Dunia (IPS)',
                                'language' => 'Bahasa (Bahasa Inggris)',
                                'shield-check' => 'Perisai (PKN)',
                                'academic-cap' => 'Topi Akademik',
                                'sparkles' => 'Bintang',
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
