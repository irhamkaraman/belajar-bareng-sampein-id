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
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class AffiliateLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Tujuan Link & Auto-Ambil Metadata')
                    ->description('Tempel Web URL produk/afiliasi di bawah, metadata (judul, deskripsi, foto/gambar, platform, CTA, dan deep link) akan terisi otomatis.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('web_url')
                            ->label('Web URL (Wajib)')
                            ->url()
                            ->required()
                            ->live(debounce: 700)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state, ?string $old): void {
                                if (! is_string($state) || trim($state) === '' || $state === $old) {
                                    return;
                                }

                                if (filter_var(trim($state), FILTER_VALIDATE_URL) === false) {
                                    return;
                                }

                                self::applyMetadataFromUrl($get, $set, $state, overwrite: false, notify: true);
                            })
                            ->placeholder('https://id.shp.ee/... atau https://shopee.co.id/...')
                            ->helperText('Otomatis mengambil metadata saat link ditempel, atau klik tombol Ambil Metadata di kanan.')
                            ->columnSpanFull()
                            ->suffixAction(
                                Action::make('fetchMetadata')
                                    ->label('Ambil Metadata')
                                    ->icon('heroicon-o-arrow-down-tray')
                                    ->action(function (Get $get, Set $set): void {
                                        self::applyMetadataFromUrl($get, $set, $get('web_url'), overwrite: true, notify: true);
                                    })
                            ),
                        TextInput::make('android_url')
                            ->label('Android Deep Link / Intent URL (Otomatis / Opsional)')
                            ->placeholder('shopeeid://... atau intent://...')
                            ->helperText('Terisi otomatis jika halaman menyediakan App Link Android; fallback ke Web URL.'),
                        TextInput::make('ios_url')
                            ->label('iOS Deep Link / Universal Link (Otomatis / Opsional)')
                            ->placeholder('shopeeid://... atau https://...')
                            ->helperText('Terisi otomatis jika halaman menyediakan App Link iOS; fallback ke Web URL.'),
                    ]),

                Section::make('Informasi Produk / Promo Afiliasi')
                    ->columnSpanFull()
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
                            ->label('Upload Foto Banner Custom (Opsional)')
                            ->disk('public')
                            ->directory('affiliates')
                            ->image()
                            ->maxSize(2048)
                            ->live()
                            ->helperText('Jika diupload, foto ini diprioritaskan tampil di popup.'),
                        TextInput::make('meta_image_url')
                            ->label('URL Gambar / Foto Meta SEO (Otomatis / Manual)')
                            ->url()
                            ->maxLength(1000)
                            ->live(onBlur: true)
                            ->placeholder('https://.../og-image.jpg')
                            ->helperText('Terisi otomatis dari og:image link (atau tempel URL foto langsung).')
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
                                                ->title('Gambar meta tidak ditemukan di Web URL tersebut')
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
                        Placeholder::make('image_preview')
                            ->label('Preview Foto / Gambar Promo')
                            ->columnSpanFull()
                            ->content(function (Get $get): HtmlString {
                                $previewUrl = self::resolvePreviewUrl($get('image_path'), $get('meta_image_url'));
                                if ($previewUrl === null) {
                                    return new HtmlString('<p class="text-sm text-gray-500">Belum ada gambar. Tempel Web URL di atas atau unggah foto banner.</p>');
                                }

                                $safeUrl = e($previewUrl);

                                return new HtmlString(
                                    '<div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 p-2 max-w-md">'
                                    .'<img src="'.$safeUrl.'" alt="Preview Promo" class="aspect-video w-full rounded-lg object-cover">'
                                    .'</div>'
                                );
                            }),
                        TextInput::make('button_text')
                            ->label('Teks Tombol CTA')
                            ->default('Cek Sekarang')
                            ->required()
                            ->maxLength(80)
                            ->columnSpanFull(),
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

    private static function applyMetadataFromUrl(Get $get, Set $set, mixed $webUrl, bool $overwrite, bool $notify): void
    {
        if (! is_string($webUrl) || trim($webUrl) === '') {
            if ($notify) {
                Notification::make()
                    ->title('Isi Web URL terlebih dahulu')
                    ->warning()
                    ->send();
            }

            return;
        }

        $meta = app(AffiliateMetaService::class)->fetchMetadata($webUrl);
        $updatedFields = [];

        if (! empty($meta['platform'])) {
            $currentPlatform = $get('platform');
            if ($overwrite || empty($currentPlatform) || $meta['platform'] !== AffiliatePlatform::Other->value) {
                if ($currentPlatform !== $meta['platform']) {
                    $set('platform', $meta['platform']);
                    $updatedFields[] = 'platform';
                }
            }
        }

        $defaultButtonTexts = [
            '',
            'Cek Sekarang',
            'Lihat di Shopee',
            'Cek di Tokopedia',
            'Cek di TikTok Shop',
            'Lihat Promo Lazada',
        ];
        $currentButtonText = trim((string) ($get('button_text') ?? ''));
        if (! empty($meta['button_text']) && ($overwrite || in_array($currentButtonText, $defaultButtonTexts, true))) {
            if ($currentButtonText !== $meta['button_text']) {
                $set('button_text', $meta['button_text']);
                $updatedFields[] = 'CTA';
            }
        }

        $fieldMap = [
            'title' => ['label' => 'judul', 'value' => $meta['title']],
            'description' => ['label' => 'deskripsi', 'value' => $meta['description']],
            'meta_image_url' => ['label' => 'gambar', 'value' => $meta['image_url']],
            'android_url' => ['label' => 'Android link', 'value' => $meta['android_url']],
            'ios_url' => ['label' => 'iOS link', 'value' => $meta['ios_url']],
        ];

        foreach ($fieldMap as $field => $info) {
            if (empty($info['value'])) {
                continue;
            }

            $current = $get($field);
            if ($overwrite || ! is_string($current) || trim($current) === '') {
                $set($field, $info['value']);
                $updatedFields[] = $info['label'];
            }
        }

        if (! $notify) {
            return;
        }

        $source = $meta['source'] ?? 'none';
        if ($meta['image_url'] === null && $source === 'fallback') {
            Notification::make()
                ->title('Info dasar & judul otomatis diisi dari link')
                ->body('Situs tujuan membatasi pengambilan gambar meta dari IP server. Anda dapat mengedit judul atau unggah foto banner jika diperlukan.')
                ->warning()
                ->send();

            return;
        }

        if ($updatedFields === [] && $meta['title'] === null && $meta['image_url'] === null) {
            Notification::make()
                ->title('Metadata tidak dapat dibaca otomatis dari link ini')
                ->body('Pastikan Web URL valid dan dapat diakses publik, atau isi judul & gambar secara manual.')
                ->warning()
                ->send();

            return;
        }

        if ($updatedFields !== []) {
            Notification::make()
                ->title('Metadata otomatis diisi')
                ->body('Terisi: '.implode(', ', array_unique($updatedFields)).'.')
                ->success()
                ->send();
        }
    }

    private static function resolvePreviewUrl(mixed $imagePath, mixed $metaImageUrl): ?string
    {
        if (is_array($imagePath) && $imagePath !== []) {
            $firstPath = reset($imagePath);
            $imagePath = is_string($firstPath) ? $firstPath : null;
        }

        if (is_string($imagePath) && trim($imagePath) !== '') {
            $trimmed = ltrim(trim($imagePath), '/');
            if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) {
                return $trimmed;
            }

            if (str_starts_with($trimmed, 'images/') || file_exists(public_path($trimmed))) {
                return asset($trimmed);
            }

            if (Storage::disk('public')->exists($trimmed)) {
                return Storage::disk('public')->url($trimmed);
            }
        }

        if (is_string($metaImageUrl) && trim($metaImageUrl) !== '') {
            $trimmedUrl = trim($metaImageUrl);
            if (str_starts_with($trimmedUrl, 'http://') || str_starts_with($trimmedUrl, 'https://')) {
                return $trimmedUrl;
            }
        }

        return null;
    }
}
