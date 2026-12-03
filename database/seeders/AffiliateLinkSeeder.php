<?php

namespace Database\Seeders;

use App\Enums\AffiliatePlatform;
use App\Models\AffiliateLink;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class AffiliateLinkSeeder extends Seeder
{
    public function run(): void
    {
        if (AffiliateLink::query()->exists()) {
            return;
        }

        $matematika = Subject::query()->where('slug', 'matematika')->first();
        $kelas4 = Grade::query()->where('slug', 'kelas-4')->first();
        $smp = Level::query()->where('slug', 'smp')->first();

        $link1 = AffiliateLink::query()->create([
            'title' => 'Buku Latihan Matematika SD Lengkap & Mudah Dipahami',
            'platform' => AffiliatePlatform::Shopee,
            'description' => 'Rekomendasi buku latihan soal Matematika SD dilengkapi langkah penyelesaian ramah anak.',
            'button_text' => 'Lihat di Shopee',
            'web_url' => 'https://shopee.co.id/search?keyword=buku+latihan+matematika+sd',
            'android_url' => 'shopeeid://reactPath?path=search',
            'ios_url' => 'shopeeid://',
            'priority' => 100,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        if ($matematika && $kelas4) {
            $link1->targets()->create([
                'grade_id' => $kelas4->id,
                'subject_id' => $matematika->id,
            ]);
        }

        $link2 = AffiliateLink::query()->create([
            'title' => 'Paket Buku Pintar IPA & Sains SMP Kurikulum Merdeka',
            'platform' => AffiliatePlatform::Tiktok,
            'description' => 'Ringkasan materi IPA SMP plus ratusan latihan soal HOTS dan pembahasannya.',
            'button_text' => 'Cek di TikTok Shop',
            'web_url' => 'https://www.tiktok.com/shop',
            'android_url' => 'snssdk1233://',
            'ios_url' => 'snssdk1233://',
            'priority' => 90,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        if ($smp) {
            $link2->targets()->create([
                'level_id' => $smp->id,
            ]);
        }

        AffiliateLink::query()->create([
            'title' => 'Set Alat Tulis Sekolah Estetik Warna Ungu (Paket Hemat)',
            'platform' => AffiliatePlatform::Tokopedia,
            'description' => 'Pulpen gel, stabilo pastel, dan buku catatan rapi biar makin semangat belajar!',
            'button_text' => 'Cek di Tokopedia',
            'web_url' => 'https://www.tokopedia.com/search?st=product&q=alat+tulis+sekolah',
            'android_url' => null,
            'ios_url' => null,
            'priority' => 70,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        AffiliateLink::query()->create([
            'title' => 'Lampu Belajar Meja LED Pelindung Mata Anak',
            'platform' => AffiliatePlatform::Lazada,
            'description' => 'Cahaya lembut anti silau, cocok untuk menemani belajar malam hari.',
            'button_text' => 'Lihat Promo Lazada',
            'web_url' => 'https://www.lazada.co.id/catalog/?q=lampu+belajar+led',
            'android_url' => null,
            'ios_url' => null,
            'priority' => 50,
            'sort_order' => 4,
            'is_active' => true,
        ]);
    }
}
