<?php

namespace Database\Seeders;

use App\Enums\QuestionType;
use App\Models\EssayAnswerKey;
use App\Models\ExamSet;
use App\Models\Grade;
use App\Models\Level;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\Subject;
use Database\Seeders\BankSoal\AgamaMulokAkmBankSeeder;
use Database\Seeders\BankSoal\HinduBuddhaFillSeeder;
use Database\Seeders\BankSoal\IpasTechKaryaBankSeeder;
use Database\Seeders\BankSoal\KhonghucuMulokFillSeeder;
use Database\Seeders\BankSoal\KristenKatolikFillSeeder;
use Database\Seeders\BankSoal\SdWajibBankSeeder;
use Database\Seeders\BankSoal\SmpWajibBankSeeder;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            [
                'name' => 'Bahasa Indonesia',
                'slug' => 'bahasa-indonesia',
                'icon' => 'book-open',
                'color' => '#7C3AED',
                'description' => 'Latihan membaca pemahaman, tata bahasa, ide pokok, dan menulis kalimat efektif.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Matematika',
                'slug' => 'matematika',
                'icon' => 'calculator',
                'color' => '#6D28D9',
                'description' => 'Latihan berhitung, pecahan, geometri, aljabar, dan soal cerita sehari-hari.',
                'sort_order' => 2,
            ],
            [
                'name' => 'IPA',
                'slug' => 'ipa',
                'icon' => 'beaker',
                'color' => '#0284C7',
                'description' => 'Mengenal alam, makhluk hidup, energi, dan percobaan sains seru untuk SMP.',
                'sort_order' => 3,
            ],
            [
                'name' => 'IPS',
                'slug' => 'ips',
                'icon' => 'globe-alt',
                'color' => '#0D9488',
                'description' => 'Belajar geografi, sejarah Indonesia, ekonomi, dan kehidupan sosial.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Bahasa Inggris',
                'slug' => 'bahasa-inggris',
                'icon' => 'language',
                'color' => '#4F46E5',
                'description' => 'Kosakata, grammar dasar, dan bacaan bahasa Inggris yang mudah dipahami.',
                'sort_order' => 5,
            ],
            [
                'name' => 'Pendidikan Pancasila',
                'slug' => 'pkn',
                'icon' => 'shield-check',
                'color' => '#DC2626',
                'description' => 'Pancasila, UUD 1945, hak dan kewajiban, serta nilai kebersamaan.',
                'sort_order' => 6,
            ],
            [
                'name' => 'IPAS',
                'slug' => 'ipas',
                'icon' => 'sparkles',
                'color' => '#059669',
                'description' => 'Ilmu Pengetahuan Alam dan Sosial untuk siswa SD kelas 3 sampai 6.',
                'sort_order' => 7,
            ],
            [
                'name' => 'Informatika',
                'slug' => 'informatika',
                'icon' => 'computer-desktop',
                'color' => '#2563EB',
                'description' => 'Berpikir komputasional, perangkat komputer, internet aman, dan analisis data.',
                'sort_order' => 8,
            ],
            [
                'name' => 'Koding & Kecerdasan Artifisial',
                'slug' => 'koding-ai',
                'icon' => 'code-bracket',
                'color' => '#7C3AED',
                'description' => 'Belajar logika pemrograman dasar, algoritma, dan etika penggunaan AI.',
                'sort_order' => 9,
            ],
            [
                'name' => 'PJOK',
                'slug' => 'pjok',
                'icon' => 'trophy',
                'color' => '#EA580C',
                'description' => 'Latihan gerak dasar, permainan bola, kebugaran jasmani, dan pola hidup sehat.',
                'sort_order' => 10,
            ],
            [
                'name' => 'Seni Budaya',
                'slug' => 'seni-budaya',
                'icon' => 'paint-brush',
                'color' => '#DB2777',
                'description' => 'Mengenal seni rupa, musik, tari, dan teater Nusantara yang kreatif.',
                'sort_order' => 11,
            ],
            [
                'name' => 'Prakarya',
                'slug' => 'prakarya',
                'icon' => 'wrench-screwdriver',
                'color' => '#D97706',
                'description' => 'Latihan kerajinan, rekayasa teknologi sederhana, budi daya, dan pengolahan.',
                'sort_order' => 12,
            ],
            [
                'name' => 'Pendidikan Agama Islam',
                'slug' => 'pai',
                'icon' => 'moon',
                'color' => '#16A34A',
                'description' => 'Belajar huruf hijaiah, ibadah, akhlak mulia, Al-Quran, dan sejarah Islam.',
                'sort_order' => 13,
            ],
            [
                'name' => 'Pendidikan Agama Kristen',
                'slug' => 'pak',
                'icon' => 'heart',
                'color' => '#0369A1',
                'description' => 'Mengenal kasih Tuhan, nilai Alkitab, doa, dan sikap melayani sesama.',
                'sort_order' => 14,
            ],
            [
                'name' => 'Pendidikan Agama Katolik',
                'slug' => 'pendidikan-agama-katolik',
                'icon' => 'heart',
                'color' => '#4338CA',
                'description' => 'Mendalami iman Katolik, sakramen, ajaran kasih, dan kehidupan menggereja.',
                'sort_order' => 15,
            ],
            [
                'name' => 'Pendidikan Agama Hindu',
                'slug' => 'pendidikan-agama-hindu',
                'icon' => 'sun',
                'color' => '#C2410C',
                'description' => 'Belajar ajaran Dharma, Tri Hita Karana, doa, dan nilai budi pekerti Hindu.',
                'sort_order' => 16,
            ],
            [
                'name' => 'Pendidikan Agama Buddha',
                'slug' => 'pendidikan-agama-buddha',
                'icon' => 'sparkles',
                'color' => '#B45309',
                'description' => 'Memahami nilai kasih sayang, Pancasila Buddhis, dan kebijaksanaan hidup.',
                'sort_order' => 17,
            ],
            [
                'name' => 'Pendidikan Agama Khonghucu',
                'slug' => 'pendidikan-agama-khonghucu',
                'icon' => 'academic-cap',
                'color' => '#991B1B',
                'description' => 'Belajar kebajikan, bakti kepada orang tua, kejujuran, dan harmoni sesama.',
                'sort_order' => 18,
            ],
            [
                'name' => 'Bahasa Daerah',
                'slug' => 'bahasa-daerah',
                'icon' => 'chat-bubble-left-right',
                'color' => '#0F766E',
                'description' => 'Melestarikan bahasa Jawa dan Sunda lewat unggah-ungguh, aksara, dan tembang.',
                'sort_order' => 19,
            ],
            [
                'name' => 'AKM & TKA',
                'slug' => 'akm-tka',
                'icon' => 'puzzle-piece',
                'color' => '#9333EA',
                'description' => 'Simulasi literasi membaca, numerasi, dan Tes Kemampuan Akademik SD dan SMP.',
                'sort_order' => 20,
            ],
        ];

        $subjectModels = [];
        foreach ($subjects as $subjectData) {
            $subjectModels[$subjectData['slug']] = Subject::query()->updateOrCreate(
                ['slug' => $subjectData['slug']],
                [...$subjectData, 'is_active' => true]
            );
        }

        $sd = Level::query()->updateOrCreate(
            ['slug' => 'sd'],
            ['name' => 'SD', 'sort_order' => 1, 'is_active' => true]
        );

        $smp = Level::query()->updateOrCreate(
            ['slug' => 'smp'],
            ['name' => 'SMP', 'sort_order' => 2, 'is_active' => true]
        );

        $gradeModels = [];
        for ($i = 1; $i <= 6; $i++) {
            $gradeModels[$i] = Grade::query()->updateOrCreate(
                ['slug' => "kelas-{$i}"],
                [
                    'level_id' => $sd->id,
                    'name' => "Kelas {$i}",
                    'number' => $i,
                    'sort_order' => $i,
                    'is_active' => true,
                ]
            );
        }

        for ($i = 7; $i <= 9; $i++) {
            $gradeModels[$i] = Grade::query()->updateOrCreate(
                ['slug' => "kelas-{$i}"],
                [
                    'level_id' => $smp->id,
                    'name' => "Kelas {$i}",
                    'number' => $i,
                    'sort_order' => $i,
                    'is_active' => true,
                ]
            );
        }

        $this->seedExamSet(
            subject: $subjectModels['matematika'],
            grade: $gradeModels[4],
            slug: 'matematika-kelas-4-operasi-hitung-pecahan',
            title: 'Operasi Hitung Bilangan & Pecahan Dasar',
            description: 'Paket latihan Matematika Kelas 4 SD tentang perkalian, pembagian, FPB/KPK sederhana, dan pecahan senilai.',
            durationMinutes: 20,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Hasil dari <strong>24 × 15</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>24 × 15 bisa dihitung dengan (24 × 10) + (24 × 5) = 240 + 120 = <strong>360</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '340', 'is_correct' => false],
                        ['label' => 'B', 'body' => '360', 'is_correct' => true],
                        ['label' => 'C', 'body' => '380', 'is_correct' => false],
                        ['label' => 'D', 'body' => '420', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Pecahan yang senilai dengan <strong>1/2</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Jika pembilang dan penyebut 1/2 sama-sama dikalikan 3, hasilnya adalah <strong>3/6</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '2/5', 'is_correct' => false],
                        ['label' => 'B', 'body' => '3/6', 'is_correct' => true],
                        ['label' => 'C', 'body' => '3/8', 'is_correct' => false],
                        ['label' => 'D', 'body' => '4/6', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Ibu membeli 3 kantong jeruk. Setiap kantong berisi 12 buah jeruk. Berapa jumlah seluruh jeruk yang dibeli Ibu?</p>',
                    'points' => 10,
                    'explanation' => '<p>3 kantong × 12 buah jeruk = <strong>36 buah jeruk</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '24 buah', 'is_correct' => false],
                        ['label' => 'B', 'body' => '32 buah', 'is_correct' => false],
                        ['label' => 'C', 'body' => '36 buah', 'is_correct' => true],
                        ['label' => 'D', 'body' => '48 buah', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Keliling persegi dengan panjang sisi <strong>9 cm</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Rumus keliling persegi adalah 4 × sisi = 4 × 9 cm = <strong>36 cm</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '18 cm', 'is_correct' => false],
                        ['label' => 'B', 'body' => '27 cm', 'is_correct' => false],
                        ['label' => 'C', 'body' => '36 cm', 'is_correct' => true],
                        ['label' => 'D', 'body' => '81 cm', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Hasil dari <strong>3/4 + 1/4</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Karena penyebut sudah sama (4), tinggal jumlahkan pembilangnya: (3 + 1) / 4 = 4/4 = <strong>1</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '4/8', 'is_correct' => false],
                        ['label' => 'B', 'body' => '1/2', 'is_correct' => false],
                        ['label' => 'C', 'body' => '3/8', 'is_correct' => false],
                        ['label' => 'D', 'body' => '1', 'is_correct' => true],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan dengan singkat cara mencari pecahan yang senilai dengan <strong>2/3</strong> beserta satu contohnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Pecahan senilai diperoleh dengan mengalikan atau membagi pembilang dan penyebut dengan bilangan yang sama (bukan nol). Contoh: 2/3 dikali 2/2 menjadi 4/6.</p>',
                    'essay_key' => [
                        'model_answer' => 'Kalikan pembilang dan penyebut dengan angka yang sama, misalnya dikali 2 sehingga 2/3 menjadi 4/6.',
                        'keywords' => [
                            ['keyword' => 'pembilang', 'weight' => 1],
                            ['keyword' => 'penyebut', 'weight' => 1],
                            ['keyword' => 'sama', 'weight' => 1],
                            ['keyword' => '4/6', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebuah taman berbentuk persegi panjang memiliki panjang <strong>10 meter</strong> dan lebar <strong>6 meter</strong>. Hitunglah keliling taman tersebut dan tuliskan caranya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Keliling persegi panjang = 2 × (panjang + lebar) = 2 × (10 + 6) = 2 × 16 = <strong>32 meter</strong>.</p>',
                    'essay_key' => [
                        'model_answer' => 'Keliling = 2 × (panjang + lebar) = 2 × (10 + 6) = 32 meter.',
                        'keywords' => [
                            ['keyword' => '32', 'weight' => 2],
                            ['keyword' => 'panjang', 'weight' => 1],
                            ['keyword' => 'lebar', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
            ]
        );

        $this->seedExamSet(
            subject: $subjectModels['ipa'],
            grade: $gradeModels[7],
            slug: 'ipa-kelas-7-makhluk-hidup-fotosintesis',
            title: 'Ciri Makhluk Hidup & Proses Fotosintesis',
            description: 'Latihan soal IPA Kelas 7 SMP mengenai klasifikasi makhluk hidup, sel tumbuhan, dan proses fotosintesis.',
            durationMinutes: 25,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Zat hijau daun pada tumbuhan yang berperan menyerap energi cahaya matahari saat fotosintesis disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Klorofil</strong> adalah pigmen hijau daun di dalam kloroplas yang menangkap energi cahaya matahari.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Stomata', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Klorofil', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Xilem', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Floem', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Gas yang dihasilkan oleh tumbuhan hijau selama proses fotosintesis adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Fotosintesis mengubah karbon dioksida dan air menjadi glukosa dan gas <strong>oksigen (O₂)</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Karbon dioksida', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Nitrogen', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Oksigen', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Metana', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Bagian tumbuhan yang berfungsi mengangkut air dan mineral dari akar menuju daun adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Pembuluh <strong>xilem</strong> mengangkut air dan unsur hara dari akar ke daun, sedangkan floem mengedarkan hasil fotosintesis.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Xilem', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Floem', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Kambium', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Epidermis', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Kemampuan makhluk hidup untuk menyesuaikan diri dengan lingkungannya disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Adaptasi</strong> adalah penyesuaian diri makhluk hidup terhadap lingkungan agar dapat bertahan hidup.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Iritabilitas', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Respirasi', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Ekskresi', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Adaptasi', 'is_correct' => true],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Urutan tingkatan takson tumbuhan dari yang paling tinggi ke paling rendah adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Urutan takson dari tertinggi ke terendah: Kingdom - Divisi - Kelas - Ordo - Famili - Genus - Spesies.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Kingdom - Divisi - Kelas - Ordo - Famili - Genus - Spesies', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Kingdom - Kelas - Divisi - Ordo - Famili - Genus - Spesies', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Spesies - Genus - Famili - Ordo - Kelas - Divisi - Kingdom', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Kingdom - Ordo - Divisi - Kelas - Genus - Famili - Spesies', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Tuliskan bahan-bahan yang dibutuhkan tumbuhan untuk melakukan fotosintesis dan hasil akhirnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Tumbuhan membutuhkan air, karbon dioksida, serta bantuan cahaya matahari dan klorofil untuk menghasilkan glukosa (karbohidrat) dan oksigen.</p>',
                    'essay_key' => [
                        'model_answer' => 'Bahan yang dibutuhkan adalah air dan karbon dioksida dengan bantuan cahaya matahari serta klorofil. Hasilnya adalah glukosa dan oksigen.',
                        'keywords' => [
                            ['keyword' => 'air', 'weight' => 1],
                            ['keyword' => 'karbon dioksida', 'weight' => 1],
                            ['keyword' => 'cahaya', 'weight' => 1],
                            ['keyword' => 'glukosa', 'weight' => 1],
                            ['keyword' => 'oksigen', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Berikan dua contoh adaptasi tumbuhan terhadap lingkungan kering (xerofit)!</p>',
                    'points' => 25,
                    'explanation' => '<p>Contoh tumbuhan xerofit adalah kaktus yang memiliki daun berbentuk duri untuk mengurangi penguapan, batang tebal berlapis lilin untuk menyimpan air, dan akar panjang.</p>',
                    'essay_key' => [
                        'model_answer' => 'Contohnya kaktus memiliki daun berbentuk duri untuk mengurangi penguapan dan batang tebal untuk menyimpan air.',
                        'keywords' => [
                            ['keyword' => 'duri', 'weight' => 1],
                            ['keyword' => 'penguapan', 'weight' => 1],
                            ['keyword' => 'batang', 'weight' => 1],
                            ['keyword' => 'air', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
            ]
        );

        $this->seedExamSet(
            subject: $subjectModels['bahasa-indonesia'],
            grade: $gradeModels[5],
            slug: 'bahasa-indonesia-kelas-5-ide-pokok-kalimat-efektif',
            title: 'Ide Pokok Paragraf & Kalimat Efektif',
            description: 'Latihan Bahasa Indonesia Kelas 5 SD tentang menentukan ide pokok, antonim/sinonim, dan perbaikan kalimat efektif.',
            durationMinutes: null,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Gagasan utama yang menjadi dasar pengembangan sebuah paragraf disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Ide pokok</strong> (gagasan utama) adalah inti permasalahan yang dibahas di dalam suatu paragraf.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Kalimat penjelas', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Ide pokok', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Judul bacaan', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Kata hubung', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Manakah kalimat di bawah ini yang merupakan <strong>kalimat efektif</strong>?</p>',
                    'points' => 10,
                    'explanation' => '<p>Kalimat "Para siswa sedang belajar di kelas" tidak boros kata, berbeda dengan "para siswa-siswa" atau "sangat sekali".</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Para siswa-siswa sedang belajar di kelas.', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Bunga mawar itu sangat harum sekali baunya.', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Para siswa sedang belajar di kelas.', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Demi untuk kesehatan, kita harus berolahraga.', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Sinonim dari kata <strong>"cermat"</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Teliti</strong> memiliki arti yang sama atau mirip (sinonim) dengan kata cermat.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Ceroboh', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Teliti', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Malas', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Cepat', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Antonim dari kata <strong>"hemat"</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Lawan kata (antonim) dari hemat adalah <strong>boros</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Irit', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Rajin', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Boros', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Cukup', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Tanda baca yang tepat digunakan untuk mengakhiri kalimat tanya adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Kalimat tanya selalu diakhiri dengan <strong>tanda tanya (?)</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Tanda titik (.)', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Tanda seru (!)', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Tanda koma (,)', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Tanda tanya (?)', 'is_correct' => true],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Perbaikilah kalimat tidak efektif berikut agar menjadi kalimat efektif: <em>"Semua anak-anak kelas lima pergi ke perpustakaan bersama-sama."</em></p>',
                    'points' => 25,
                    'explanation' => '<p>Hindari bentuk jamak ganda ("semua anak-anak"). Cukup gunakan "Semua anak kelas lima pergi ke perpustakaan bersama-sama" atau "Anak-anak kelas lima pergi ke perpustakaan bersama-sama."</p>',
                    'essay_key' => [
                        'model_answer' => 'Semua anak kelas lima pergi ke perpustakaan bersama-sama.',
                        'keywords' => [
                            ['keyword' => 'semua anak', 'weight' => 1],
                            ['keyword' => 'kelas lima', 'weight' => 1],
                            ['keyword' => 'perpustakaan', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebutkan dua ciri kalimat efektif dalam Bahasa Indonesia!</p>',
                    'points' => 25,
                    'explanation' => '<p>Ciri kalimat efektif antara lain: memiliki struktur jelas (subjek dan predikat), hemat kata (tidak bertele-tele), logis, dan sesuai ejaan yang berlaku.</p>',
                    'essay_key' => [
                        'model_answer' => 'Hemat kata atau tidak boros kata, memiliki subjek dan predikat yang jelas, logis, dan sesuai ejaan.',
                        'keywords' => [
                            ['keyword' => 'hemat', 'weight' => 1],
                            ['keyword' => 'subjek', 'weight' => 1],
                            ['keyword' => 'predikat', 'weight' => 1],
                            ['keyword' => 'logis', 'weight' => 1],
                            ['keyword' => 'ejaan', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );

        $bankSeeders = [
            SdWajibBankSeeder::class,
            SmpWajibBankSeeder::class,
            IpasTechKaryaBankSeeder::class,
            AgamaMulokAkmBankSeeder::class,
            KristenKatolikFillSeeder::class,
            HinduBuddhaFillSeeder::class,
            KhonghucuMulokFillSeeder::class,
        ];

        foreach ($bankSeeders as $seederClass) {
            if (class_exists($seederClass)) {
                $this->call($seederClass);
            }
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     */
    private function seedExamSet(
        Subject $subject,
        Grade $grade,
        string $slug,
        string $title,
        string $description,
        ?int $durationMinutes,
        array $questions,
    ): void {
        $examSet = ExamSet::query()->updateOrCreate(
            ['slug' => $slug],
            [
                'subject_id' => $subject->id,
                'grade_id' => $grade->id,
                'title' => $title,
                'description' => $description,
                'duration_minutes' => $durationMinutes,
                'pass_score' => 70,
                'shuffle_questions' => false,
                'shuffle_options' => false,
                'is_published' => true,
                'sort_order' => 1,
            ]
        );

        if ($examSet->questions()->exists()) {
            return;
        }

        foreach ($questions as $index => $qData) {
            $question = Question::query()->create([
                'exam_set_id' => $examSet->id,
                'type' => $qData['type'],
                'body' => $qData['body'],
                'points' => $qData['points'],
                'explanation' => $qData['explanation'],
                'sort_order' => $index + 1,
            ]);

            if ($qData['type'] === QuestionType::MultipleChoice && ! empty($qData['options'])) {
                foreach ($qData['options'] as $optIndex => $opt) {
                    QuestionOption::query()->create([
                        'question_id' => $question->id,
                        'label' => $opt['label'],
                        'body' => $opt['body'],
                        'is_correct' => $opt['is_correct'],
                        'sort_order' => $optIndex + 1,
                    ]);
                }
            }

            if ($qData['type'] === QuestionType::Essay && ! empty($qData['essay_key'])) {
                EssayAnswerKey::query()->create([
                    'question_id' => $question->id,
                    'model_answer' => $qData['essay_key']['model_answer'],
                    'keywords' => $qData['essay_key']['keywords'],
                    'min_keyword_ratio' => $qData['essay_key']['min_keyword_ratio'],
                ]);
            }
        }
    }
}
