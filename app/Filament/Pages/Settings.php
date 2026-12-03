<?php

namespace App\Filament\Pages;

use App\Enums\AffiliateUnlockMode;
use App\Models\Setting;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class Settings extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan';

    protected static ?string $title = 'Pengaturan Platform';

    protected static string|UnitEnum|null $navigationGroup = 'Laporan & Pengaturan';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.settings';

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'site_name' => Setting::getValue('site_name', 'Sampein'),
            'tagline' => Setting::getValue('tagline', 'Belajar bareng, sampai bisa.'),
            'affiliate_gate_enabled' => Setting::getBool('affiliate_gate_enabled', true),
            'affiliate_show_count' => Setting::getInt('affiliate_show_count', 3),
            'affiliate_unlock_mode' => Setting::getValue('affiliate_unlock_mode', AffiliateUnlockMode::AfterClick->value),
            'affiliate_countdown_seconds' => Setting::getInt('affiliate_countdown_seconds', 10),
            'affiliate_fallback_timeout_ms' => Setting::getInt('affiliate_fallback_timeout_ms', 1500),
            'whatsapp_contact' => Setting::getValue('whatsapp_contact', ''),
            'footer_text' => Setting::getValue('footer_text', ''),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identitas Situs')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Nama Situs')
                            ->required()
                            ->maxLength(100),
                        TextInput::make('tagline')
                            ->label('Tagline')
                            ->required()
                            ->maxLength(180),
                        TextInput::make('whatsapp_contact')
                            ->label('Kontak WhatsApp (Opsional)')
                            ->placeholder('6281234567890')
                            ->maxLength(30),
                        Textarea::make('footer_text')
                            ->label('Teks Footer')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('Pengaturan Gerbang Afiliasi & Pembahasan')
                    ->columns(2)
                    ->schema([
                        Toggle::make('affiliate_gate_enabled')
                            ->label('Aktifkan Gerbang Afiliasi pada "Lihat Pembahasan"')
                            ->helperText('Jika aktif, siswa melihat rekomendasi afiliasi sebelum membuka pembahasan.')
                            ->columnSpanFull(),
                        Select::make('affiliate_unlock_mode')
                            ->label('Mode Pembukaan Pembahasan')
                            ->options([
                                AffiliateUnlockMode::AfterClick->value => AffiliateUnlockMode::AfterClick->label(),
                                AffiliateUnlockMode::AfterCountdown->value => AffiliateUnlockMode::AfterCountdown->label(),
                            ])
                            ->required(),
                        TextInput::make('affiliate_show_count')
                            ->label('Jumlah Link Afiliasi Ditampilkan')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10)
                            ->required(),
                        TextInput::make('affiliate_countdown_seconds')
                            ->label('Durasi Hitung Mundur (detik)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(120)
                            ->required()
                            ->helperText('Dipakai jika mode = Setelah Hitung Mundur.'),
                        TextInput::make('affiliate_fallback_timeout_ms')
                            ->label('Timeout Fallback Deep Link Mobile (ms)')
                            ->numeric()
                            ->minValue(500)
                            ->maxValue(10000)
                            ->required()
                            ->helperText('Waktu tunggu sebelum fallback ke Web URL saat membuka aplikasi di HP (default 1500 ms).'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $state = $this->form->getState();

        Setting::setValue('site_name', $state['site_name'], 'string', 'umum', 'Nama Situs');
        Setting::setValue('tagline', $state['tagline'], 'string', 'umum', 'Tagline');
        Setting::setValue('affiliate_gate_enabled', (bool) $state['affiliate_gate_enabled'], 'boolean', 'afiliasi', 'Aktifkan Gerbang Afiliasi');
        Setting::setValue('affiliate_show_count', (int) $state['affiliate_show_count'], 'integer', 'afiliasi', 'Jumlah Link Afiliasi');
        Setting::setValue('affiliate_unlock_mode', $state['affiliate_unlock_mode'], 'string', 'afiliasi', 'Mode Buka Pembahasan');
        Setting::setValue('affiliate_countdown_seconds', (int) $state['affiliate_countdown_seconds'], 'integer', 'afiliasi', 'Durasi Hitung Mundur');
        Setting::setValue('affiliate_fallback_timeout_ms', (int) $state['affiliate_fallback_timeout_ms'], 'integer', 'afiliasi', 'Timeout Fallback Deep Link');
        Setting::setValue('whatsapp_contact', $state['whatsapp_contact'] ?? '', 'string', 'kontak', 'Nomor WhatsApp');
        Setting::setValue('footer_text', $state['footer_text'] ?? '', 'string', 'umum', 'Teks Footer');

        Notification::make()
            ->title('Pengaturan berhasil disimpan')
            ->success()
            ->send();
    }
}
