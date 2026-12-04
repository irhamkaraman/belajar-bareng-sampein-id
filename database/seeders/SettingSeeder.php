<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            [
                'key' => 'site_name',
                'value' => 'Sampein',
                'type' => 'string',
                'group' => 'umum',
                'label' => 'Nama Situs',
            ],
            [
                'key' => 'tagline',
                'value' => 'Belajar bareng, sampai bisa.',
                'type' => 'string',
                'group' => 'umum',
                'label' => 'Tagline',
            ],
            [
                'key' => 'affiliate_gate_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'afiliasi',
                'label' => 'Aktifkan Gerbang Afiliasi pada Pembahasan',
            ],
            [
                'key' => 'affiliate_show_count',
                'value' => '3',
                'type' => 'integer',
                'group' => 'afiliasi',
                'label' => 'Jumlah Link Afiliasi Ditampilkan',
            ],
            [
                'key' => 'affiliate_unlock_mode',
                'value' => 'after_click',
                'type' => 'string',
                'group' => 'afiliasi',
                'label' => 'Mode Buka Pembahasan',
            ],
            [
                'key' => 'affiliate_countdown_seconds',
                'value' => '15',
                'type' => 'integer',
                'group' => 'afiliasi',
                'label' => 'Durasi Hitung Mundur (detik)',
            ],
            [
                'key' => 'affiliate_fallback_timeout_ms',
                'value' => '1500',
                'type' => 'integer',
                'group' => 'afiliasi',
                'label' => 'Batas Waktu Fallback Deep Link (ms)',
            ],
            [
                'key' => 'whatsapp_contact',
                'value' => '',
                'type' => 'string',
                'group' => 'kontak',
                'label' => 'Nomor WhatsApp Kontak',
            ],
            [
                'key' => 'footer_text',
                'value' => 'Sampein - Belajar bareng, sampai bisa. Platform latihan soal gratis untuk siswa SD & SMP.',
                'type' => 'string',
                'group' => 'umum',
                'label' => 'Teks Footer',
            ],
        ];

        foreach ($defaults as $item) {
            Setting::query()->firstOrCreate(
                ['key' => $item['key']],
                $item
            );
        }

        Setting::clearCache();
    }
}
