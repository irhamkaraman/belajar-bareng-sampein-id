<?php

namespace App\Filament\Resources\AffiliateLinks\Schemas;

use App\Enums\AffiliatePlatform;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Subject;
use App\Services\AffiliateMetaService;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class AffiliateLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk / Promo Afiliasi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Promo / Produk')
                            ->required()
                            ->maxLength(180),
                        Select::make('platform')
                            ->label('Platform')
                            ->options(collect(AffiliatePlatform::cases())->mapWithKeys(
                                fn (AffiliatePlatform $platform): array => [$platform->value => $platform->label()]
                            ))
                            ->required()
                            ->default(AffiliatePlatform::Shopee->value),
                        Textarea::make('description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Upload Foto Banner (Opsional)')
                            ->disk('public')
                            ->directory('affiliates')
                            ->image()
                            ->maxSize(2048)
                            ->helperText('Jika diupload, foto ini diprioritaskan tampil di popup.'),
                        TextInput::make('meta_image_url')
                            ->label('URL Gambar Meta SEO (Otomatis / Manual)')
                            ->url()
                            ->maxLength(1000)
                            ->placeholder('https://.../og-image.jpg')
                            ->helperText('Kosongkan untuk mengambil gambar otomatis (og:image) dari Web URL saat disimpan.')
                            ->suffixAction(
                                Action::make('fetchMetaImage')
                                    ->label('Ambil dari Link')
                                    ->icon('heroicon-o-arrow-down-tray')
                                    ->action(function (Get $get, Set $set): void {
                                        $webUrl = $get('web_url');
                                        if (! is_string($webUrl) || trim($webUrl) === '') {
                                            Notification::make()
                                                ->title('Isi Web URL terlebih dahulu')
                                                ->warning()
                                                ->send();

                                            return;
                                        }

                                        $imageUrl = app(AffiliateMetaService::class)->fetchOgImage($webUrl);
                                        if ($imageUrl === null) {
                                            Notification::make()
                                                ->title('Meta gambar tidak ditemukan di Web URL tersebut')
                                                ->body('Silakan upload foto banner secara manual atau tempel URL gambar langsung.')
                                                ->warning()
                                                ->send();

                                            return;
                                        }

                                        $set('meta_image_url', $imageUrl);
                                        Notification::make()
                                            ->title('Gambar meta SEO berhasil diambil')
                                            ->success()
                                            ->send();
                                    })
                            ),
                        TextInput::make('button_text')
                            ->label('Teks Tombol CTA')
                            ->default('Cek Sekarang')
                            ->required()
                            ->maxLength(80)
                            ->columnSpanFull(),
                    ]),

                Section::make('Tujuan Link & Deep Link Aplikasi')
                    ->columns(2)
                    ->schema([
                        TextInput::make('web_url')
                            ->label('Web URL (Wajib)')
                            ->url()
                            ->required()
                            ->placeholder('https://shopee.co.id/...')
                            ->helperText('URL utama yang dibuka di desktop dan menjadi fallback di mobile.')
                            ->columnSpanFull(),
                        TextInput::make('android_url')
                            ->label('Android Deep Link / Intent URL (Opsional)')
                            ->placeholder('shopeeid://... atau intent://...')
                            ->helperText('Jika diisi, HP Android mencoba membuka aplikasi terlebih dahulu sebelum fallback ke Web URL.'),
                        TextInput::make('ios_url')
                            ->label('iOS Deep Link / Universal Link (Opsional)')
                            ->placeholder('shopeeid://... atau https://...')
                            ->helperText('Jika diisi, perangkat iOS mencoba membuka aplikasi terlebih dahulu sebelum fallback ke Web URL.'),
                    ]),

                Section::make('Prioritas, Urutan & Jadwal Tayang')
                    ->columns(3)
                    ->schema([
                        TextInput::make('priority')
                            ->label('Prioritas')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->helperText('Prioritas lebih tinggi tampil lebih dulu; jika prioritas sama, urut berdasarkan sort_order.'),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil (sort_order)')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        TextInput::make('max_display')
                            ->label('Batas Jumlah Tampil (Opsional)')
                            ->numeric()
                            ->minValue(1)
                            ->nullable(),
                        DateTimePicker::make('starts_at')
                            ->label('Mulai Tayang (Opsional)'),
                        DateTimePicker::make('ends_at')
                            ->label('Selesai Tayang (Opsional)'),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ]),

                Section::make('Penargetan')
                    ->description('Kosongkan semua pilihan di bawah jika link ini ingin ditampilkan untuk semua tingkatan, kelas, dan pelajaran.')
                    ->columns(3)
                    ->schema([
                        Select::make('target_level_ids')
                            ->label('Tingkatan (SD / SMP)')
                            ->multiple()
                            ->options(fn () => Level::query()->ordered()->pluck('name', 'id'))
                            ->searchable()
                            ->preload(),
                        Select::make('target_grade_ids')
                            ->label('Kelas')
                            ->multiple()
                            ->options(fn () => Grade::query()->with('level')->ordered()->get()->mapWithKeys(
                                fn (Grade $grade): array => [$grade->id => "{$grade->level->name} - {$grade->name}"]
                            ))
                            ->searchable()
                            ->preload(),
                        Select::make('target_subject_ids')
                            ->label('Mata Pelajaran')
                            ->multiple()
                            ->options(fn () => Subject::query()->ordered()->pluck('name', 'id'))
                            ->searchable()
                            ->preload(),
                    ]),
            ]);
    }
}
