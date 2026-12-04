<?php

namespace Database\Seeders;

use App\Enums\AffiliatePlatform;
use App\Models\AffiliateLink;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Subject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class AffiliateLinkSeeder extends Seeder
{
    public function run(): void
    {
        $this->ensurePromoImagesExist();

        if (AffiliateLink::query()->exists()) {
            $imageMap = [
                'Matematika' => 'images/affiliates/promo-matematika.png',
                'IPA' => 'images/affiliates/promo-ipa.png',
                'Alat Tulis' => 'images/affiliates/promo-alat-tulis.png',
                'Lampu Belajar' => 'images/affiliates/promo-lampu-belajar.png',
            ];

            AffiliateLink::query()
                ->where(function ($query): void {
                    $query->whereNull('image_path')
                        ->orWhere('image_path', 'like', 'affiliates/promo-%');
                })
                ->get()
                ->each(function (AffiliateLink $link) use ($imageMap): void {
                    foreach ($imageMap as $keyword => $path) {
                        if (str_contains($link->title, $keyword)) {
                            $link->update(['image_path' => $path]);

                            break;
                        }
                    }
                });

            Cache::forget('sampein.affiliate_links.active');

            return;
        }

        $matematika = Subject::query()->where('slug', 'matematika')->first();
        $kelas4 = Grade::query()->where('slug', 'kelas-4')->first();
        $smp = Level::query()->where('slug', 'smp')->first();

        $link1 = AffiliateLink::query()->create([
            'title' => 'Buku Latihan Matematika SD Lengkap & Mudah Dipahami',
            'platform' => AffiliatePlatform::Shopee,
            'description' => 'Rekomendasi buku latihan soal Matematika SD dilengkapi langkah penyelesaian ramah anak.',
            'image_path' => 'images/affiliates/promo-matematika.png',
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
            'image_path' => 'images/affiliates/promo-ipa.png',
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
            'image_path' => 'images/affiliates/promo-alat-tulis.png',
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
            'image_path' => 'images/affiliates/promo-lampu-belajar.png',
            'button_text' => 'Lihat Promo Lazada',
            'web_url' => 'https://www.lazada.co.id/catalog/?q=lampu+belajar+led',
            'android_url' => null,
            'ios_url' => null,
            'priority' => 50,
            'sort_order' => 4,
            'is_active' => true,
        ]);
    }

    private function ensurePromoImagesExist(): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            return;
        }

        $promos = [
            'images/affiliates/promo-matematika.png' => [
                'badge' => 'SHOPEE',
                'title' => 'Buku Latihan Matematika SD',
                'sub' => 'Pembahasan langkah demi langkah ramah anak',
                'bg' => [109, 40, 217],
                'accent' => [249, 115, 22],
            ],
            'images/affiliates/promo-ipa.png' => [
                'badge' => 'TIKTOK SHOP',
                'title' => 'Paket Buku Pintar IPA SMP',
                'sub' => 'Ringkasan materi & latihan soal HOTS lengkap',
                'bg' => [31, 27, 46],
                'accent' => [250, 204, 21],
            ],
            'images/affiliates/promo-alat-tulis.png' => [
                'badge' => 'TOKOPEDIA',
                'title' => 'Set Alat Tulis Sekolah Ungu',
                'sub' => 'Pulpen gel, stabilo pastel & buku catatan rapi',
                'bg' => [76, 29, 149],
                'accent' => [16, 185, 129],
            ],
            'images/affiliates/promo-lampu-belajar.png' => [
                'badge' => 'LAZADA',
                'title' => 'Lampu Belajar Meja LED',
                'sub' => 'Cahaya lembut anti silau nyaman di mata anak',
                'bg' => [37, 99, 235],
                'accent' => [250, 204, 21],
            ],
        ];

        File::ensureDirectoryExists(public_path('images/affiliates'));

        foreach ($promos as $relativePath => $meta) {
            $fullPath = public_path($relativePath);
            if (file_exists($fullPath)) {
                continue;
            }

            $w = 800;
            $h = 450;
            $im = imagecreatetruecolor($w, $h);
            $bg = imagecolorallocate($im, $meta['bg'][0], $meta['bg'][1], $meta['bg'][2]);
            $accent = imagecolorallocate($im, $meta['accent'][0], $meta['accent'][1], $meta['accent'][2]);
            $white = imagecolorallocate($im, 255, 255, 255);
            $soft = imagecolorallocate($im, 245, 243, 255);

            imagefilledrectangle($im, 0, 0, $w, $h, $bg);
            imagefilledrectangle($im, 0, 0, $w, 14, $accent);
            imagefilledellipse($im, 710, 95, 190, 190, $accent);

            $fontBold = 'C:/Windows/Fonts/segoeuib.ttf';
            $fontReg = 'C:/Windows/Fonts/segoeui.ttf';
            if (file_exists($fontBold)) {
                imagettftext($im, 16, 0, 48, 86, $accent, $fontBold, $meta['badge'].' | REKOMENDASI SAMPEIN');
                imagettftext($im, 32, 0, 48, 210, $white, $fontBold, $meta['title']);
                if (file_exists($fontReg)) {
                    imagettftext($im, 20, 0, 48, 265, $soft, $fontReg, $meta['sub']);
                }
            } else {
                imagestring($im, 5, 48, 70, $meta['badge'].' | REKOMENDASI SAMPEIN', $accent);
                imagestring($im, 5, 48, 190, $meta['title'], $white);
                imagestring($im, 4, 48, 235, $meta['sub'], $soft);
            }

            ob_start();
            imagepng($im);
            $pngBinary = ob_get_clean();
            imagedestroy($im);

            if (is_string($pngBinary) && $pngBinary !== '') {
                file_put_contents($fullPath, $pngBinary);
            }
        }
    }
}
