<?php

namespace Database\Seeders\BankSoal;

use App\Enums\QuestionType;
use Illuminate\Database\Seeder;

class SmpWajibBankSeeder extends Seeder
{
    /**
     * Run the database seeds for SMP mandatory subjects (Grades 7-9).
     */
    public function run(): void
    {
        $this->seedBahasaIndonesia();
        $this->seedMatematika();
        $this->seedIpa();
        $this->seedIps();
        $this->seedPkn();
        $this->seedBahasaInggris();
    }

    private function seedBahasaIndonesia(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 7,
            slug: 'bahasa-indonesia-kelas-7-deskripsi-fantasi-prosedur',
            title: 'Teks Deskripsi, Cerita Fantasi, dan Teks Prosedur',
            description: 'Latihan Bahasa Indonesia Kelas 7 SMP tentang ciri teks deskripsi, unsur cerita fantasi, dan struktur teks prosedur.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Bacalah kutipan berikut: <em>"Debur ombak Pantai Parangtritis menyapa kakiku dengan lembut. Angin sore membawa aroma garam laut yang segar."</em> Citraan pancaindra yang paling dominan pada kalimat kedua adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Frasa <strong>aroma garam laut</strong> berkaitan dengan indra penciuman (pembauan).</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Penglihatan', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Pendengaran', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Penciuman', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Pengecapan', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Kalimat manakah yang menggunakan <strong>majas personifikasi</strong> dalam teks deskripsi?</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Majas personifikasi</strong> memberi sifat manusia kepada benda mati, misalnya pohon cemara yang melambai-lambai.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Air terjun itu memiliki ketinggian sekitar 40 meter.', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Pohon cemara di tepi bukit melambai-lambai ditiup angin.', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Taman kota ini dibuka setiap hari mulai pukul enam pagi.', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Warna dinding museum tersebut dicat putih bersih.', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Ciri utama yang membedakan <strong>cerita fantasi</strong> dengan cerita realistis adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Cerita fantasi mengandung keajaiban, keanehan, atau kemisteriusan yang tidak terjadi di dunia nyata.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Selalu memakai latar tempat di sekolah atau rumah', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Memuat peristiwa ajaib dan imajinatif di luar logika dunia nyata', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Berisi data hasil pengamatan ilmiah secara lengkap', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Tidak memiliki tokoh dan alur cerita yang jelas', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Perhatikan kalimat prosedur berikut: <em>"Rebuslah air hingga mendidih, lalu masukkan mi ke dalam panci."</em> Kata <strong>rebuslah</strong> dan <strong>masukkan</strong> termasuk jenis kata ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Kata kerja yang meminta pembaca melakukan tindakan langsung disebut <strong>kata kerja imperatif</strong> (kalimat perintah).</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Kata benda', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Kata sifat', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Kata kerja imperatif', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Kata ganti orang', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Bagian awal teks prosedur yang berisi tujuan pembuatan sesuatu atau alasan melakukan suatu kegiatan disebut bagian ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Struktur teks prosedur terdiri atas <strong>tujuan</strong>, alat dan bahan (opsional), langkah-langkah, dan penutup atau simpulan.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Tujuan', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Resolusi', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Koda', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Komplikasi', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Tuliskan dua kalimat deskripsi tentang ruang kelasmu dengan melibatkan indra penglihatan dan pendengaran!</p>',
                    'points' => 25,
                    'explanation' => '<p>Kalimat deskripsi yang baik menggambarkan objek secara konkret agar pembaca seolah melihat atau mendengar langsung.</p>',
                    'essay_key' => [
                        'model_answer' => 'Dinding kelas kami dicat biru muda dengan papan tulis putih bersih di depan. Terdengar suara kipas angin berputar pelan saat teman-teman membaca buku dengan tenang.',
                        'keywords' => [
                            ['keyword' => 'kelas', 'weight' => 1],
                            ['keyword' => 'warna', 'weight' => 1],
                            ['keyword' => 'suara', 'weight' => 1],
                            ['keyword' => 'terlihat', 'weight' => 1],
                            ['keyword' => 'terdengar', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Buatlah tiga langkah teks prosedur singkat cara mencuci tangan dengan sabun yang benar menggunakan kalimat perintah!</p>',
                    'points' => 25,
                    'explanation' => '<p>Langkah teks prosedur harus urut dan menggunakan kalimat perintah seperti basahi, gosoklah, dan bilaslah.</p>',
                    'essay_key' => [
                        'model_answer' => '1. Basahi kedua tangan dengan air mengalir. 2. Usapkan sabun lalu gosok telapak, punggung tangan, dan sela jari selama 20 detik. 3. Bilas tangan hingga bersih lalu keringkan dengan handuk.',
                        'keywords' => [
                            ['keyword' => 'basahi', 'weight' => 1],
                            ['keyword' => 'sabun', 'weight' => 1],
                            ['keyword' => 'gosok', 'weight' => 1],
                            ['keyword' => 'bilas', 'weight' => 1],
                            ['keyword' => 'air', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 8,
            slug: 'bahasa-indonesia-kelas-8-lho-berita-pidato',
            title: 'Laporan Hasil Observasi, Iklan, Berita, dan Pidato',
            description: 'Latihan Bahasa Indonesia Kelas 8 SMP tentang teks LHO, iklan dan slogan, unsur berita, serta struktur pidato.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Kalimat manakah yang merupakan <strong>kalimat definisi</strong> dalam teks Laporan Hasil Observasi (LHO)?</p>',
                    'points' => 10,
                    'explanation' => '<p>Kalimat definisi menjelaskan pengertian umum suatu objek, biasanya memakai kata penghubung seperti <strong>adalah</strong> atau <strong>merupakan</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Becak adalah kendaraan tradisional beroda tiga yang digerakkan tenaga manusia atau mesin.', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Kemarin pagi saya melihat dua becak melintas di depan pasar.', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Sebaiknya pengemudi becak beristirahat di tempat yang teduh.', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Warna cat becak di Yogyakarta sangat menarik perhatian wisatawan.', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Perhatikan kalimat berikut: <em>"Membaca membuka jendela dunia."</em> Kalimat singkat yang mudah diingat dan bertujuan mengajak atau memotivasi tersebut termasuk ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Slogan</strong> adalah perkataan atau kalimat pendek yang menarik dan mudah diingat untuk menyampaikan tujuan atau ajakan.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Teras berita', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Slogan', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Data observasi', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Iklan baris', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Dalam teks berita, rumus <strong>ADIKSIMBA</strong> digunakan untuk memeriksa kelengkapan informasi. Huruf <strong>M</strong> pada ADIKSIMBA menanyakan ...</p>',
                    'points' => 10,
                    'explanation' => '<p>ADIKSIMBA adalah singkatan dari <strong>Apa, Di mana, Kapan, Siapa, Mengapa, dan Bagaimana</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Manfaat kejadian', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Mengapa peristiwa terjadi', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Masa depan berita', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Modal pembuatan berita', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Bagian paragraf pertama teks berita yang memuat inti peristiwa paling penting disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Teras berita (lead)</strong> berada di awal berita dan merangkum pokok informasi seperti apa, siapa, di mana, dan kapan.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Kepala berita (judul)', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Teras berita', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Ekor berita', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Daftar pustaka', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Kalimat ajakan yang tepat digunakan pada bagian isi pidato bertema kebersihan sekolah adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Pidato persuasif memakai kata ajakan seperti <strong>marilah</strong> atau <strong>ayo</strong> agar pendengar tergerak bertindak.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Sekian pidato dari saya, terima kasih atas perhatian Bapak dan Ibu.', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Marilah kita membuang sampah pada tempatnya demi kenyamanan belajar bersama.', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Selamat pagi teman-teman kelas delapan yang saya banggakan.', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Lapangan sekolah kita luasnya mencapai dua ratus meter persegi.', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan mengapa teks Laporan Hasil Observasi (LHO) harus ditulis secara objektif berdasarkan fakta!</p>',
                    'points' => 25,
                    'explanation' => '<p>Teks LHO bertujuan menyampaikan informasi sesuai kenyataan pengamatan tanpa opini pribadi agar data dapat dipercaya.</p>',
                    'essay_key' => [
                        'model_answer' => 'Karena teks LHO berisi informasi nyata hasil pengamatan langsung, bukan pendapat atau rekaan pribadi penulis, sehingga datanya akurat dan dapat dipercaya.',
                        'keywords' => [
                            ['keyword' => 'fakta', 'weight' => 1],
                            ['keyword' => 'pengamatan', 'weight' => 1],
                            ['keyword' => 'opini', 'weight' => 1],
                            ['keyword' => 'nyata', 'weight' => 1],
                            ['keyword' => 'akurat', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Buatlah satu contoh iklan layanan masyarakat singkat (2 sampai 3 kalimat) tentang pentingnya menghemat air bersih!</p>',
                    'points' => 25,
                    'explanation' => '<p>Iklan layanan masyarakat berisi pesan sosial yang jelas, ringkas, dan mengajak masyarakat bertindak positif.</p>',
                    'essay_key' => [
                        'model_answer' => 'Setetes air sangat berharga bagi masa depan kita. Tutup keran air setelah digunakan dan gunakan air secukupnya. Ayo hemat air mulai dari rumah sekarang!',
                        'keywords' => [
                            ['keyword' => 'air', 'weight' => 1],
                            ['keyword' => 'hemat', 'weight' => 1],
                            ['keyword' => 'keran', 'weight' => 1],
                            ['keyword' => 'ayo', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 9,
            slug: 'bahasa-indonesia-kelas-9-rekon-eksplanasi-argumentasi',
            title: 'Teks Rekon, Eksplanasi, Laporan, dan Argumentasi',
            description: 'Latihan Bahasa Indonesia Kelas 9 SMP tentang teks rekon, eksplanasi sebab-akibat, laporan, serta membedakan fakta dan opini dalam argumentasi.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Teks yang menceritakan kembali peristiwa atau pengalaman masa lalu secara urut berdasarkan waktu terjadinya disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Teks rekon</strong> (cerita ulang) menyajikan rangkaian kejadian masa lampau secara kronologis, baik berupa pengalaman pribadi maupun peristiwa faktual.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Teks prosedur', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Teks rekon', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Teks iklan', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Teks tanggapan', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Konjungsi yang paling sering dipakai dalam <strong>teks eksplanasi</strong> untuk menunjukkan hubungan sebab-akibat adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Teks eksplanasi menjelaskan proses terjadinya fenomena alam atau sosial, sehingga banyak memakai kata hubung kausalitas seperti <strong>karena</strong>, <strong>sebab</strong>, dan <strong>akibatnya</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Atau, melainkan, sedangkan', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Karena, oleh sebab itu, akibatnya', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Ayo, mari, silakan', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Meskipun, walaupun, kendati', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Manakah di bawah ini yang merupakan <strong>kalimat fakta</strong> untuk mendukung teks argumentasi?</p>',
                    'points' => 10,
                    'explanation' => '<p>Fakta adalah hal yang benar-benar terjadi dan dapat dibuktikan dengan data, angka, atau sumber resmi.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Menurut saya, belajar di pagi hari terasa jauh lebih menyenangkan.', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Berdasarkan catatan perpustakaan sekolah, jumlah peminjam buku naik 20 persen pada semester ini.', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Perpustakaan sekolah akan terlihat lebih indah jika dicat warna hijau.', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Semua siswa seharusnya membaca dua buku setiap minggu.', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Urutan struktur teks eksplanasi yang benar adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Struktur teks eksplanasi dimulai dari <strong>pernyataan umum</strong> (gambaran awal fenomena), diikuti <strong>urutan sebab akibat</strong> (deretan penjelas), dan diakhiri <strong>interpretasi</strong> atau simpulan.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Orientasi, komplikasi, resolusi', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Pernyataan umum, deretan penjelas sebab akibat, interpretasi', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Tujuan, alat dan bahan, langkah-langkah', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Tesis, rangkaian argumen, daftar pustaka', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Tujuan utama penulisan <strong>teks argumentasi</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Teks argumentasi bertujuan meyakinkan pembaca terhadap suatu pendapat dengan menyertakan alasan logis dan bukti pendukung.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Menghibur pembaca dengan kisah fiksi yang lucu', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Meyakinkan pembaca dengan pendapat yang disertai alasan dan bukti kuat', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Menjelaskan langkah merakit alat elektronik', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Menggambarkan keindahan alam secara puitis', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan perbedaan antara <strong>fakta</strong> dan <strong>opini</strong> serta berilah masing-masing satu contoh kalimatnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Fakta bersifat objektif dan dapat dibuktikan kebenarannya, sedangkan opini merupakan pendapat atau penilaian seseorang yang bersifat subjektif.</p>',
                    'essay_key' => [
                        'model_answer' => 'Fakta adalah kenyataan yang dapat dibuktikan dengan data, contohnya Indonesia merdeka pada 17 Agustus 1945. Opini adalah pendapat pribadi seseorang, contohnya film dokumenter itu sangat menarik untuk ditonton.',
                        'keywords' => [
                            ['keyword' => 'fakta', 'weight' => 1],
                            ['keyword' => 'dibuktikan', 'weight' => 1],
                            ['keyword' => 'opini', 'weight' => 1],
                            ['keyword' => 'pendapat', 'weight' => 1],
                            ['keyword' => 'contoh', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Tuliskan satu paragraf singkat teks eksplanasi (3 kalimat) tentang penyebab terjadinya banjir di daerah perkotaan!</p>',
                    'points' => 25,
                    'explanation' => '<p>Paragraf eksplanasi harus menjelaskan hubungan sebab akibat terjadinya banjir secara runtut dengan konjungsi kausalitas.</p>',
                    'essay_key' => [
                        'model_answer' => 'Banjir di perkotaan sering terjadi ketika curah hujan tinggi turun dalam waktu lama. Saluran air tersumbat oleh sampah sehingga air hujan tidak dapat mengalir lancar ke sungai. Akibatnya, air meluap ke jalan dan permukiman warga.',
                        'keywords' => [
                            ['keyword' => 'hujan', 'weight' => 1],
                            ['keyword' => 'sampah', 'weight' => 1],
                            ['keyword' => 'saluran', 'weight' => 1],
                            ['keyword' => 'sehingga', 'weight' => 1],
                            ['keyword' => 'meluap', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );
    }

    private function seedMatematika(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 7,
            slug: 'matematika-kelas-7-bilangan-aljabar-kesebangunan',
            title: 'Bilangan Bulat, Rasional, Rasio, Aljabar, dan Kesebangunan',
            description: 'Latihan Matematika Kelas 7 SMP meliputi operasi bilangan bulat, bilangan rasional, rasio perbandingan, penyederhanaan aljabar, dan kesebangunan.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Pada pagi hari, suhu di kota A adalah <strong>-4 derajat Celcius</strong>. Pada siang hari suhu naik <strong>11 derajat Celcius</strong>, lalu pada malam hari turun <strong>5 derajat Celcius</strong>. Suhu kota A pada malam hari adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>-4 + 11 - 5 = 7 - 5 = <strong>2 derajat Celcius</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '-2 derajat Celcius', 'is_correct' => false],
                        ['label' => 'B', 'body' => '2 derajat Celcius', 'is_correct' => true],
                        ['label' => 'C', 'body' => '10 derajat Celcius', 'is_correct' => false],
                        ['label' => 'D', 'body' => '12 derajat Celcius', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Hasil dari operasi pecahan <strong>3/4 - 1/6 + 1/2</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Samakan penyebut menjadi 12: 9/12 - 2/12 + 6/12 = 13/12 = <strong>1 1/12</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '11/12', 'is_correct' => false],
                        ['label' => 'B', 'body' => '1 1/12', 'is_correct' => true],
                        ['label' => 'C', 'body' => '1 1/6', 'is_correct' => false],
                        ['label' => 'D', 'body' => '3/4', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Perbandingan uang Budi dan Ani adalah <strong>3 : 5</strong>. Jika uang Ani adalah <strong>Rp40.000,00</strong>, maka jumlah uang mereka berdua adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Uang Budi = (3/5) x Rp40.000,00 = Rp24.000,00. Jumlah uang mereka = Rp24.000,00 + Rp40.000,00 = <strong>Rp64.000,00</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Rp24.000,00', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Rp56.000,00', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Rp64.000,00', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Rp72.000,00', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Bentuk sederhana dari <strong>5x - 3y + 2x + 7y - 4</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Gabungkan suku sejenis: (5x + 2x) + (-3y + 7y) - 4 = <strong>7x + 4y - 4</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '7x + 4y - 4', 'is_correct' => true],
                        ['label' => 'B', 'body' => '7x - 10y - 4', 'is_correct' => false],
                        ['label' => 'C', 'body' => '3x + 4y - 4', 'is_correct' => false],
                        ['label' => 'D', 'body' => '7x + 10y - 4', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Dua persegi panjang saling sebangun. Persegi panjang pertama berukuran panjang <strong>12 cm</strong> dan lebar <strong>8 cm</strong>. Jika persegi panjang kedua memiliki panjang <strong>18 cm</strong>, maka lebarnya adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Perbandingan sisi bersesuaian sama: lebar / 8 = 18 / 12, sehingga lebar = (18 / 12) x 8 = 1,5 x 8 = <strong>12 cm</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '10 cm', 'is_correct' => false],
                        ['label' => 'B', 'body' => '12 cm', 'is_correct' => true],
                        ['label' => 'C', 'body' => '14 cm', 'is_correct' => false],
                        ['label' => 'D', 'body' => '27 cm', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sederhanakan bentuk aljabar berikut dan tuliskan langkahnya: <strong>3(2a - 4) + 5a + 7</strong></p>',
                    'points' => 25,
                    'explanation' => '<p>Kalikan 3 ke dalam kurung: 6a - 12 + 5a + 7. Lalu jumlahkan suku sejenis: (6a + 5a) + (-12 + 7) = <strong>11a - 5</strong>.</p>',
                    'essay_key' => [
                        'model_answer' => '3(2a - 4) + 5a + 7 = 6a - 12 + 5a + 7 = 11a - 5.',
                        'keywords' => [
                            ['keyword' => '11a', 'weight' => 2],
                            ['keyword' => '5', 'weight' => 1],
                            ['keyword' => '6a', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jarak kota P dan Q pada sebuah peta berskala <strong>1 : 500.000</strong> adalah <strong>6 cm</strong>. Hitunglah jarak sebenarnya kedua kota dalam satuan kilometer (km)!</p>',
                    'points' => 25,
                    'explanation' => '<p>Jarak sebenarnya = 6 cm x 500.000 = 3.000.000 cm. Karena 1 km = 100.000 cm, maka jarak sebenarnya = 3.000.000 / 100.000 = <strong>30 km</strong>.</p>',
                    'essay_key' => [
                        'model_answer' => 'Jarak sebenarnya = 6 x 500.000 cm = 3.000.000 cm = 30 km.',
                        'keywords' => [
                            ['keyword' => '30', 'weight' => 2],
                            ['keyword' => 'km', 'weight' => 1],
                            ['keyword' => '500', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 8,
            slug: 'matematika-kelas-8-pangkat-pythagoras-plsv',
            title: 'Bilangan Berpangkat, Bentuk Akar, Pythagoras, dan PLSV/PtLSV',
            description: 'Latihan Matematika Kelas 8 SMP tentang sifat bilangan berpangkat, operasi bentuk akar, teorema Pythagoras, serta PLSV dan PtLSV.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Hasil dari <strong>(2<sup>3</sup> x 2<sup>4</sup>) / 2<sup>2</sup></strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Gunakan sifat pangkat: 2<sup>(3 + 4 - 2)</sup> = 2<sup>5</sup> = <strong>32</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '16', 'is_correct' => false],
                        ['label' => 'B', 'body' => '32', 'is_correct' => true],
                        ['label' => 'C', 'body' => '64', 'is_correct' => false],
                        ['label' => 'D', 'body' => '128', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Bentuk sederhana dari <strong>√48 + √12</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>√48 = √(16 x 3) = 4√3, dan √12 = √(4 x 3) = 2√3. Jadi, 4√3 + 2√3 = <strong>6√3</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '5√3', 'is_correct' => false],
                        ['label' => 'B', 'body' => '6√3', 'is_correct' => true],
                        ['label' => 'C', 'body' => '8√3', 'is_correct' => false],
                        ['label' => 'D', 'body' => '√60', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Sebuah tangga sepanjang <strong>10 meter</strong> disandarkan pada dinding tegak. Jarak kaki tangga ke dinding adalah <strong>6 meter</strong>. Tinggi dinding yang dicapai ujung tangga adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Dengan Teorema Pythagoras: t<sup>2</sup> = 10<sup>2</sup> - 6<sup>2</sup> = 100 - 36 = 64, sehingga t = √64 = <strong>8 meter</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '4 meter', 'is_correct' => false],
                        ['label' => 'B', 'body' => '7 meter', 'is_correct' => false],
                        ['label' => 'C', 'body' => '8 meter', 'is_correct' => true],
                        ['label' => 'D', 'body' => '12 meter', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Nilai x yang memenuhi persamaan <strong>3x - 7 = 14</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>3x = 14 + 7, maka 3x = 21, sehingga x = 21 / 3 = <strong>7</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '5', 'is_correct' => false],
                        ['label' => 'B', 'body' => '7', 'is_correct' => true],
                        ['label' => 'C', 'body' => '9', 'is_correct' => false],
                        ['label' => 'D', 'body' => '21', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Himpunan penyelesaian dari pertidaksamaan <strong>2x + 5 &lt;= 13</strong> untuk x bilangan asli adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>2x &lt;= 13 - 5, maka 2x &lt;= 8, sehingga x &lt;= 4. Bilangan asli yang kurang dari atau sama dengan 4 adalah <strong>{1, 2, 3, 4}</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '{1, 2, 3}', 'is_correct' => false],
                        ['label' => 'B', 'body' => '{1, 2, 3, 4}', 'is_correct' => true],
                        ['label' => 'C', 'body' => '{0, 1, 2, 3, 4}', 'is_correct' => false],
                        ['label' => 'D', 'body' => '{4, 5, 6}', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebuah segitiga siku-siku memiliki panjang kedua sisi penyiku <strong>9 cm</strong> dan <strong>12 cm</strong>. Hitunglah panjang sisi miring (hipotenusa) segitiga tersebut beserta langkahnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>c<sup>2</sup> = 9<sup>2</sup> + 12<sup>2</sup> = 81 + 144 = 225, maka c = √225 = <strong>15 cm</strong>.</p>',
                    'essay_key' => [
                        'model_answer' => 'Panjang sisi miring = akar dari (9 kuadrat + 12 kuadrat) = akar dari (81 + 144) = akar dari 225 = 15 cm.',
                        'keywords' => [
                            ['keyword' => '15', 'weight' => 2],
                            ['keyword' => '225', 'weight' => 1],
                            ['keyword' => '81', 'weight' => 1],
                            ['keyword' => '144', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Keliling sebuah persegi panjang adalah <strong>44 cm</strong>. Jika panjangnya <strong>(2x + 4) cm</strong> dan lebarnya <strong>x cm</strong>, tentukan nilai <strong>x</strong>!</p>',
                    'points' => 25,
                    'explanation' => '<p>Keliling = 2 x (panjang + lebar) = 44, maka (2x + 4) + x = 22, sehingga 3x + 4 = 22, 3x = 18, dan <strong>x = 6</strong>.</p>',
                    'essay_key' => [
                        'model_answer' => '2((2x + 4) + x) = 44, maka 3x + 4 = 22, lalu 3x = 18 sehingga x = 6.',
                        'keywords' => [
                            ['keyword' => '6', 'weight' => 2],
                            ['keyword' => '18', 'weight' => 1],
                            ['keyword' => '22', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 9,
            slug: 'matematika-kelas-9-spldv-transformasi-peluang',
            title: 'SPLDV, Bangun Ruang, Transformasi Geometri, dan Peluang',
            description: 'Latihan Matematika Kelas 9 SMP tentang sistem persamaan linear dua variabel, volume bangun ruang sisi lengkung, transformasi geometri, dan peluang kejadian.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Diketahui sistem persamaan <strong>x + y = 10</strong> dan <strong>x - y = 4</strong>. Nilai dari <strong>2x + y</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Jumlahkan kedua persamaan: 2x = 14, jadi x = 7 dan y = 3. Maka 2x + y = 2(7) + 3 = <strong>17</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '13', 'is_correct' => false],
                        ['label' => 'B', 'body' => '14', 'is_correct' => false],
                        ['label' => 'C', 'body' => '17', 'is_correct' => true],
                        ['label' => 'D', 'body' => '20', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Sebuah tabung memiliki jari-jari alas <strong>7 cm</strong> dan tinggi <strong>10 cm</strong> (gunakan phi = 22/7). Volume tabung tersebut adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Volume tabung = phi x r<sup>2</sup> x t = (22/7) x 7 x 7 x 10 = 154 x 10 = <strong>1.540 cm<sup>3</sup></strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '440 cm3', 'is_correct' => false],
                        ['label' => 'B', 'body' => '770 cm3', 'is_correct' => false],
                        ['label' => 'C', 'body' => '1.540 cm3', 'is_correct' => true],
                        ['label' => 'D', 'body' => '3.080 cm3', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Titik <strong>A(3, -5)</strong> direfleksikan (dicerminkan) terhadap <strong>sumbu-X</strong>. Koordinat bayangan titik A adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Refleksi terhadap sumbu-X mengubah (x, y) menjadi (x, -y). Maka A(3, -5) menjadi <strong>A\'(3, 5)</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'A\'(-3, -5)', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'A\'(3, 5)', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'A\'(-3, 5)', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'A\'(-5, 3)', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Titik <strong>B(-2, 4)</strong> didilatasi dengan pusat (0, 0) dan faktor skala <strong>3</strong>. Koordinat bayangan titik B adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Dilatasi pusat (0, 0) dengan skala k mengalikan masing-masing koordinat dengan k: (-2 x 3, 4 x 3) = <strong>B\'(-6, 12)</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'B\'(-6, 12)', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'B\'(1, 7)', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'B\'(-6, 4)', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'B\'(6, -12)', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Sebuah dadu bersisi enam dilempar satu kali. Peluang munculnya mata dadu <strong>bilangan prima</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Bilangan prima pada dadu adalah {2, 3, 5}, ada 3 kejadian dari 6 ruang sampel. Peluang = 3/6 = <strong>1/2</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '1/6', 'is_correct' => false],
                        ['label' => 'B', 'body' => '1/3', 'is_correct' => false],
                        ['label' => 'C', 'body' => '1/2', 'is_correct' => true],
                        ['label' => 'D', 'body' => '2/3', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jumlah dua bilangan adalah <strong>18</strong> dan selisih kedua bilangan tersebut adalah <strong>4</strong>. Gunakan metode SPLDV untuk menentukan kedua bilangan itu!</p>',
                    'points' => 25,
                    'explanation' => '<p>Misalkan bilangan tersebut x dan y. x + y = 18 dan x - y = 4. Jika dijumlahkan, 2x = 22 maka x = 11, dan y = 18 - 11 = 7.</p>',
                    'essay_key' => [
                        'model_answer' => 'Misalkan x + y = 18 dan x - y = 4. Jumlahkan keduanya sehingga 2x = 22, diperoleh x = 11 dan y = 7. Jadi kedua bilangan tersebut adalah 11 dan 7.',
                        'keywords' => [
                            ['keyword' => '11', 'weight' => 2],
                            ['keyword' => '7', 'weight' => 2],
                            ['keyword' => '22', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebuah kerucut memiliki jari-jari alas <strong>7 cm</strong> dan tinggi <strong>12 cm</strong> (gunakan phi = 22/7). Hitunglah volume kerucut tersebut!</p>',
                    'points' => 25,
                    'explanation' => '<p>Volume kerucut = (1/3) x phi x r<sup>2</sup> x t = (1/3) x (22/7) x 7 x 7 x 12 = 154 x 4 = <strong>616 cm<sup>3</sup></strong>.</p>',
                    'essay_key' => [
                        'model_answer' => 'Volume kerucut = 1/3 x 22/7 x 7 x 7 x 12 = 154 x 4 = 616 cm3.',
                        'keywords' => [
                            ['keyword' => '616', 'weight' => 2],
                            ['keyword' => '154', 'weight' => 1],
                            ['keyword' => '1/3', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
            ]
        );
    }

    private function seedIpa(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'ipa',
            gradeNumber: 7,
            slug: 'ipa-kelas-7-pengukuran-kalor-tata-surya',
            title: 'Pengukuran, Zat, Suhu-Kalor, Gerak, dan Tata Surya',
            description: 'Latihan IPA Kelas 7 SMP tentang besaran dan satuan pengukuran, wujud zat, perpindahan kalor, kelajuan gerak, dan anggota tata surya.',
            durationMinutes: 25,
            sortOrder: 2,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Dalam Sistem Internasional (SI), satuan untuk besaran pokok <strong>panjang, massa, dan waktu</strong> berturut-turut adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Satuan baku SI untuk panjang adalah <strong>meter</strong>, massa adalah <strong>kilogram</strong>, dan waktu adalah <strong>sekon</strong> (detik).</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Sentimeter, gram, menit', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Meter, kilogram, sekon', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Kilometer, ton, jam', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Meter, gram, jam', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Perubahan wujud zat langsung dari <strong>gas menjadi padat</strong> tanpa melewati fase cair, seperti terbentuknya bunga es atau kristal kapur barus di udara dingin, disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Mengkristal (deposisi)</strong> adalah perubahan wujud dari gas menjadi padat ketika melepaskan kalor.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Menyublim', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Mengembun', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Mengkristal (deposisi)', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Membeku', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Saat mengaduk teh panas menggunakan sendok logam, ujung sendok yang kita pegang lama-kelamaan terasa panas. Peristiwa perpindahan panas ini terjadi secara ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Konduksi</strong> adalah perpindahan kalor melalui zat perantara padat tanpa disertai perpindahan partikel zat tersebut.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Konduksi', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Konveksi', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Radiasi', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Evaporasi', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Sebuah sepeda melaju menempuh jarak <strong>120 meter</strong> dalam waktu <strong>20 sekon</strong>. Kelajuan rata-rata sepeda tersebut adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Kelajuan = jarak / waktu = 120 meter / 20 sekon = <strong>6 m/s</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '4 m/s', 'is_correct' => false],
                        ['label' => 'B', 'body' => '6 m/s', 'is_correct' => true],
                        ['label' => 'C', 'body' => '10 m/s', 'is_correct' => false],
                        ['label' => 'D', 'body' => '24 m/s', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Planet terbesar dalam sistem tata surya kita yang termasuk kelompok planet luar (raksasa gas) adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Jupiter</strong> adalah planet terbesar di tata surya, tersusun sebagian besar atas gas hidrogen dan helium.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Mars', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Saturnus', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Jupiter', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Uranus', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan perbedaan perpindahan kalor secara <strong>konduksi, konveksi, dan radiasi</strong> beserta masing-masing satu contohnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Konduksi merambat tanpa perpindahan partikel (sendok logam panas), konveksi disertai aliran partikel (air mendidih), dan radiasi tanpa zat perantara (panas matahari ke bumi).</p>',
                    'essay_key' => [
                        'model_answer' => 'Konduksi adalah perpindahan panas melalui zat padat tanpa memindahkan partikelnya, contohnya ujung sendok logam terasa panas. Konveksi disertai aliran partikel zat cair atau gas, contohnya air mendidih dalam panci. Radiasi adalah perpindahan panas tanpa zat perantara, contohnya panas matahari sampai ke bumi.',
                        'keywords' => [
                            ['keyword' => 'konduksi', 'weight' => 1],
                            ['keyword' => 'konveksi', 'weight' => 1],
                            ['keyword' => 'radiasi', 'weight' => 1],
                            ['keyword' => 'perantara', 'weight' => 1],
                            ['keyword' => 'partikel', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan perbedaan utama antara <strong>perubahan fisika</strong> dan <strong>perubahan kimia</strong>, lalu berikan masing-masing satu contoh!</p>',
                    'points' => 25,
                    'explanation' => '<p>Perubahan fisika tidak menghasilkan zat baru dan umumnya dapat kembali ke wujud semula, sedangkan perubahan kimia menghasilkan zat baru dengan sifat berbeda.</p>',
                    'essay_key' => [
                        'model_answer' => 'Perubahan fisika tidak menghasilkan zat baru, contohnya es batu mencair menjadi air. Perubahan kimia menghasilkan zat baru yang berbeda dari zat asal, contohnya kayu dibakar menjadi abu dan arang.',
                        'keywords' => [
                            ['keyword' => 'fisika', 'weight' => 1],
                            ['keyword' => 'kimia', 'weight' => 1],
                            ['keyword' => 'zat baru', 'weight' => 2],
                            ['keyword' => 'mencair', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'ipa',
            gradeNumber: 8,
            slug: 'ipa-kelas-8-sistem-tubuh-usaha-tekanan',
            title: 'Sistem Tubuh Manusia, Usaha-Energi, Tekanan, dan Gelombang',
            description: 'Latihan IPA Kelas 8 SMP tentang sistem pencernaan dan peredaran darah, usaha dan energi, tekanan zat cair, serta frekuensi getaran dan gelombang.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Enzim yang terdapat di dalam rongga mulut untuk mengubah amilum (karbohidrat) menjadi gula sederhana (maltosa) adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Kelenjar ludah menghasilkan enzim <strong>amilase (ptialin)</strong> yang memulai pencernaan kimiawi karbohidrat di mulut.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Pepsin', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Amilase (ptialin)', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Lipase', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Tripsin', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Komponen darah manusia yang berfungsi mengikat dan mengangkut oksigen ke seluruh jaringan tubuh karena mengandung hemoglobin adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Sel darah merah (eritrosit)</strong> mengandung hemoglobin yang mengikat oksigen untuk diedarkan ke sel-sel tubuh.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Sel darah merah (eritrosit)', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Sel darah putih (leukosit)', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Keping darah (trombosit)', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Plasma darah', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Raka mendorong sebuah kotak dengan gaya sebesar <strong>40 N</strong> sehingga kotak berpindah sejauh <strong>5 meter</strong> searah gaya. Besar usaha yang dilakukan Raka adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Usaha (W) = gaya (F) x perpindahan (s) = 40 N x 5 m = <strong>200 Joule</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '8 Joule', 'is_correct' => false],
                        ['label' => 'B', 'body' => '45 Joule', 'is_correct' => false],
                        ['label' => 'C', 'body' => '160 Joule', 'is_correct' => false],
                        ['label' => 'D', 'body' => '200 Joule', 'is_correct' => true],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Semakin dalam seorang penyelam turun ke dasar laut, tekanan air yang dirasakan semakin besar. Faktor yang memengaruhi besarnya tekanan hidrostatis tersebut adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Tekanan hidrostatis dirumuskan P = rho x g x h, yang bergantung pada <strong>massa jenis zat cair, percepatan gravitasi, dan kedalaman</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Bentuk wadah dan luas permukaan air', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Massa jenis zat cair, gravitasi, dan kedalaman', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Massa tubuh penyelam dan warna air laut', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Suhu udara di permukaan dan arah angin', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Sebuah bandul bergetar sebanyak <strong>60 kali</strong> dalam waktu <strong>15 sekon</strong>. Frekuensi getaran bandul tersebut adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Frekuensi (f) = jumlah getaran (n) / waktu (t) = 60 / 15 = <strong>4 Hz</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '0,25 Hz', 'is_correct' => false],
                        ['label' => 'B', 'body' => '4 Hz', 'is_correct' => true],
                        ['label' => 'C', 'body' => '45 Hz', 'is_correct' => false],
                        ['label' => 'D', 'body' => '75 Hz', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebutkan tiga jenis pesawat sederhana yang sering digunakan sehari-hari beserta masing-masing satu contoh alatnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Pesawat sederhana meliputi tuas/pengungkit (gunting, jungkat-jungkit), katrol (katrol sumur), bidang miring (tangga, pisau, sekrup), dan roda berporos.</p>',
                    'essay_key' => [
                        'model_answer' => '1. Tuas atau pengungkit, contohnya gunting dan linggis. 2. Katrol, contohnya katrol timba sumur. 3. Bidang miring, contohnya tangga atau papan miring untuk menaikkan barang.',
                        'keywords' => [
                            ['keyword' => 'tuas', 'weight' => 1],
                            ['keyword' => 'katrol', 'weight' => 1],
                            ['keyword' => 'bidang miring', 'weight' => 1],
                            ['keyword' => 'gunting', 'weight' => 1],
                            ['keyword' => 'tangga', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan mekanisme pernapasan dada dan pernapasan perut pada manusia saat menarik napas (inspirasi)!</p>',
                    'points' => 25,
                    'explanation' => '<p>Saat inspirasi, otot antartulang rusuk (pernapasan dada) atau otot diafragma (pernapasan perut) berkontraksi sehingga volume rongga dada membesar dan udara masuk ke paru-paru.</p>',
                    'essay_key' => [
                        'model_answer' => 'Pada pernapasan dada saat inspirasi, otot antartulang rusuk luar berkontraksi sehingga tulang rusuk terangkat dan rongga dada membesar. Pada pernapasan perut saat inspirasi, otot diafragma berkontraksi dan mendatar sehingga rongga dada membesar dan udara masuk ke paru-paru.',
                        'keywords' => [
                            ['keyword' => 'antartulang rusuk', 'weight' => 1],
                            ['keyword' => 'diafragma', 'weight' => 1],
                            ['keyword' => 'kontraksi', 'weight' => 1],
                            ['keyword' => 'rongga dada', 'weight' => 1],
                            ['keyword' => 'udara masuk', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'ipa',
            gradeNumber: 9,
            slug: 'ipa-kelas-9-listrik-kimia-pewarisan-sifat',
            title: 'Sistem Koordinasi, Listrik-Magnet, Reaksi Kimia, dan Pewarisan Sifat',
            description: 'Latihan IPA Kelas 9 SMP tentang sistem saraf, hukum Ohm dan listrik dinamis, kemagnetan, sifat asam-basa, serta persilangan pewarisan sifat.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Bagian sel saraf (neuron) yang berfungsi menerima rangsangan dari luar atau neuron lain dan meneruskannya ke badan sel adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Dendrit</strong> berupa percabangan pendek yang menerima impuls saraf, sedangkan akson meneruskan impuls menjauhi badan sel.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Akson (neurit)', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Dendrit', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Selubung mielin', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Sinapsis', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Sebuah lampu memiliki hambatan <strong>12 ohm</strong> dan dihubungkan pada sumber tegangan <strong>24 volt</strong>. Kuat arus listrik yang mengalir pada lampu tersebut adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Menurut Hukum Ohm, I = V / R = 24 volt / 12 ohm = <strong>2 Ampere</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '0,5 Ampere', 'is_correct' => false],
                        ['label' => 'B', 'body' => '2 Ampere', 'is_correct' => true],
                        ['label' => 'C', 'body' => '12 Ampere', 'is_correct' => false],
                        ['label' => 'D', 'body' => '288 Ampere', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Cara membuat magnet sementara dengan melilitkan kawat berarus listrik searah pada batang besi lunak disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Elektromagnet</strong> menghasilkan medan magnet selama arus listrik mengalir pada kumparan kawat yang meliliti inti besi.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Induksi statis', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Menggosok searah', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Elektromagnet', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Demagnetisasi', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Suatu larutan diuji menggunakan kertas lakmus. Hasilnya, kertas lakmus biru berubah menjadi merah dan pH larutan kurang dari 7. Larutan tersebut bersifat ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Larutan <strong>asam</strong> memiliki pH di bawah 7 dan mengubah kertas lakmus biru menjadi merah.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Asam', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Basa', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Netral', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Garam', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Persilangan monohibrid antara tanaman berbunga merah dominan (<strong>MM</strong>) dengan tanaman berbunga putih resesif (<strong>mm</strong>) menghasilkan keturunan pertama (F1) seluruhnya bergenotipe Mm dengan sifat tampak ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Karena alel M (merah) bersifat dominan penuh terhadap m (putih), maka genotipe heterozigot Mm seluruhnya menampakkan bunga <strong>100% merah</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => '100% putih', 'is_correct' => false],
                        ['label' => 'B', 'body' => '50% merah dan 50% putih', 'is_correct' => false],
                        ['label' => 'C', 'body' => '100% merah', 'is_correct' => true],
                        ['label' => 'D', 'body' => '75% merah dan 25% putih', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebuah setrika listrik berdaya <strong>300 watt</strong> digunakan selama <strong>2 jam</strong>. Hitunglah energi listrik yang terpakai dalam satuan <strong>Wh</strong> dan <strong>kWh</strong>!</p>',
                    'points' => 25,
                    'explanation' => '<p>Energi W = daya x waktu = 300 watt x 2 jam = 600 Wh. Karena 1 kWh = 1.000 Wh, maka 600 / 1.000 = <strong>0,6 kWh</strong>.</p>',
                    'essay_key' => [
                        'model_answer' => 'Energi = 300 watt x 2 jam = 600 Wh. Jika diubah ke kWh menjadi 600 / 1.000 = 0,6 kWh.',
                        'keywords' => [
                            ['keyword' => '600', 'weight' => 2],
                            ['keyword' => '0 6', 'weight' => 2],
                            ['keyword' => 'kwh', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan perbedaan antara <strong>sifat dominan</strong> dan <strong>sifat resesif</strong> dalam pewarisan sifat beserta cara penulisan simbol hurufnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Sifat dominan mampu menutupi sifat pasangannya dan ditulis dengan huruf kapital (misalnya M), sedangkan sifat resesif tertutupi jika berpasangan dengan dominan dan ditulis dengan huruf kecil (misalnya m).</p>',
                    'essay_key' => [
                        'model_answer' => 'Sifat dominan adalah sifat yang lebih kuat sehingga menutupi sifat pasangannya dan disimbolkan dengan huruf kapital (misal M). Sifat resesif adalah sifat yang tertutupi oleh sifat dominan dan baru muncul jika berpasangan sesama resesif, disimbolkan dengan huruf kecil (misal m).',
                        'keywords' => [
                            ['keyword' => 'dominan', 'weight' => 1],
                            ['keyword' => 'resesif', 'weight' => 1],
                            ['keyword' => 'menutupi', 'weight' => 1],
                            ['keyword' => 'huruf kapital', 'weight' => 1],
                            ['keyword' => 'huruf kecil', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );
    }

    private function seedIps(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'ips',
            gradeNumber: 7,
            slug: 'ips-kelas-7-geografis-interaksi-ekonomi',
            title: 'Lokasi Geografis, Interaksi Sosial, dan Potensi Ekonomi',
            description: 'Latihan IPS Kelas 7 SMP tentang letak geografis Indonesia, syarat interaksi sosial, lembaga sosial, serta kegiatan produksi, distribusi, dan konsumsi.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Indonesia secara geografis terletak di antara dua benua (Asia dan Australia) serta dua samudra (Hindia dan Pasifik). Keuntungan utama letak geografis tersebut adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Posisi silang Indonesia menjadikan wilayah nusantara sebagai <strong>jalur strategis perdagangan dan pelayaran internasional</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Indonesia memiliki empat musim sepanjang tahun', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Menjadi jalur strategis perdagangan dan pelayaran internasional', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Tidak pernah mengalami perubahan arah angin musim', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Seluruh wilayah Indonesia berupa padang pasir kering', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Garis khayal pada peta yang melingkari bumi pada lintang 0 derajat dan membagi bumi menjadi belahan utara dan selatan disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Garis khatulistiwa (ekuator)</strong> berada di lintang 0 derajat dan melintasi wilayah Indonesia seperti Kota Pontianak.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Garis bujur utama', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Garis khatulistiwa (ekuator)', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Garis balik utara', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Garis kontur', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Interaksi sosial dalam masyarakat hanya dapat terjadi apabila memenuhi dua syarat utama, yaitu ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Dua syarat terjadinya interaksi sosial adalah adanya <strong>kontak sosial</strong> dan <strong>komunikasi</strong> antara pihak yang terlibat.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Persaingan dan pertentangan', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Kontak sosial dan komunikasi', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Status sosial dan kekuasaan', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Kepadatan penduduk dan pekerjaan', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Lembaga sosial pertama yang dikenal anak sejak lahir dan berperan utama menanamkan kasih sayang serta dasar perilaku adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Lembaga keluarga</strong> adalah unit sosial terkecil yang menjadi tempat sosialisasi pertama bagi seorang anak.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Lembaga ekonomi', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Lembaga politik', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Lembaga keluarga', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Lembaga hukum', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Seorang pedagang grosir membeli hasil panen sayur dari petani lalu menyalurkannya ke warung-warung di kota agar mudah dibeli warga. Kegiatan ekonomi yang dilakukan pedagang tersebut adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Distribusi</strong> adalah kegiatan menyalurkan barang atau jasa dari produsen hingga sampai ke tangan konsumen.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Produksi', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Distribusi', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Konsumsi', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Eksplorasi', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan perbedaan antara interaksi sosial <strong>asosiatif</strong> dan <strong>disosiatif</strong>, serta berikan masing-masing satu contoh di sekolah!</p>',
                    'points' => 25,
                    'explanation' => '<p>Interaksi asosiatif mengarah pada persatuan dan kerja sama, sedangkan interaksi disosiatif mengarah pada perpecahan atau persaingan.</p>',
                    'essay_key' => [
                        'model_answer' => 'Interaksi asosiatif mengarah pada kerja sama dan persatuan, contohnya siswa kerja bakti membersihkan kelas bersama. Interaksi disosiatif mengarah pada persaingan atau pertentangan, contohnya dua kelompok siswa bersaing memperebutkan juara lomba cerdas cermat atau berdebat tidak sehat.',
                        'keywords' => [
                            ['keyword' => 'asosiatif', 'weight' => 1],
                            ['keyword' => 'disosiatif', 'weight' => 1],
                            ['keyword' => 'kerja sama', 'weight' => 1],
                            ['keyword' => 'persaingan', 'weight' => 1],
                            ['keyword' => 'konflik', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Mengapa masalah <strong>kelangkaan</strong> sumber daya ekonomi dapat terjadi, dan bagaimana sikap bijak siswa untuk menghadapinya?</p>',
                    'points' => 25,
                    'explanation' => '<p>Kelangkaan terjadi karena alat pemuas kebutuhan terbatas sedangkan kebutuhan manusia tidak terbatas. Siswa dapat membuat skala prioritas dan bersikap hemat.</p>',
                    'essay_key' => [
                        'model_answer' => 'Kelangkaan terjadi karena jumlah sumber daya atau alat pemuas kebutuhan terbatas, sementara kebutuhan manusia terus bertambah dan tidak terbatas. Sikap bijak siswa adalah menyusun skala prioritas dan menggunakan barang secara hemat.',
                        'keywords' => [
                            ['keyword' => 'terbatas', 'weight' => 1],
                            ['keyword' => 'kebutuhan', 'weight' => 1],
                            ['keyword' => 'prioritas', 'weight' => 1],
                            ['keyword' => 'hemat', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'ips',
            gradeNumber: 8,
            slug: 'ips-kelas-8-sda-indonesia-pergerakan-ekonomi',
            title: 'Pelestarian SDA Indonesia, Pergerakan Nasional, dan Perekonomian',
            description: 'Latihan IPS Kelas 8 SMP tentang pemanfaatan dan pelestarian sumber daya alam, organisasi pergerakan nasional, Sumpah Pemuda, dan perdagangan antarpulau.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Manakah kelompok sumber daya alam yang termasuk <strong>sumber daya alam dapat diperbarui</strong>?</p>',
                    'points' => 10,
                    'explanation' => '<p>Air, hutan, tanah subur, dan hasil pertanian dapat pulih kembali melalui siklus alami atau budi daya manusia.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Batu bara, minyak bumi, dan emas', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Hutan, air, dan hasil pertanian', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Nikel, timah, dan gas alam', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Bauksit, tembaga, dan aspal', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Pelestarian hutan mangrove di kawasan pesisir Indonesia memberikan manfaat ekologis penting, yaitu ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Akar pohon mangrove menahan gelombang laut sehingga <strong>mencegah abrasi pantai</strong> sekaligus menjadi tempat hidup ikan dan kepiting.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Mempercepat pengikisan tanah oleh ombak', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Mencegah abrasi pantai dan menjadi habitat biota laut', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Mengubah air laut menjadi air tawar', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Menghilangkan seluruh arus laut di sekitar pulau', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Organisasi pergerakan nasional modern pertama di Indonesia yang didirikan pada tanggal <strong>20 Mei 1908</strong> oleh dr. Sutomo dan mahasiswa STOVIA adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Budi Utomo</strong> berdiri pada 20 Mei 1908 dan diperingati setiap tahun sebagai Hari Kebangkitan Nasional.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Sarekat Islam', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Indische Partij', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Budi Utomo', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Perhimpunan Indonesia', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Kongres Pemuda II tanggal 28 Oktober 1928 menghasilkan ikrar Sumpah Pemuda yang menegaskan persatuan Indonesia dalam tiga aspek, yaitu ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Sumpah Pemuda menegaskan bertumpah darah yang satu (tanah air Indonesia), berbangsa yang satu (bangsa Indonesia), dan menjunjung bahasa persatuan (bahasa Indonesia).</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Satu mata uang, satu suku, dan satu budaya', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Satu tanah air, satu bangsa, dan satu bahasa', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Satu adat istiadat, satu pulau, dan satu organisasi', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Satu lagu daerah, satu pakaian, dan satu partai', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Salah satu faktor pendorong terjadinya <strong>perdagangan antarpulau</strong> di Indonesia adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Setiap pulau memiliki hasil bumi dan sumber daya alam yang berbeda sehingga perlu bertukar barang untuk memenuhi kebutuhan masing-masing daerah.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Semua daerah menghasilkan barang yang sama persis', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Perbedaan potensi sumber daya alam dan faktor produksi tiap daerah', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Larangan menjual barang keluar daerah asal', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Tingginya biaya pengiriman yang disengaja', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan makna penting peristiwa <strong>Sumpah Pemuda 28 Oktober 1928</strong> bagi perjuangan meraih kemerdekaan Indonesia!</p>',
                    'points' => 25,
                    'explanation' => '<p>Sumpah Pemuda menyatukan berbagai organisasi pemuda kedaerahan menjadi satu kekuatan nasional dalam satu bangsa, tanah air, dan bahasa Indonesia.</p>',
                    'essay_key' => [
                        'model_answer' => 'Sumpah Pemuda menumbuhkan semangat persatuan nasional dengan menghapus sifat kedaerahan, menegaskan identitas satu tanah air, satu bangsa, dan satu bahasa Indonesia sehingga perjuangan menuju kemerdekaan menjadi lebih kuat dan bersatu.',
                        'keywords' => [
                            ['keyword' => 'persatuan', 'weight' => 1],
                            ['keyword' => 'bangsa', 'weight' => 1],
                            ['keyword' => 'bahasa', 'weight' => 1],
                            ['keyword' => 'tanah air', 'weight' => 1],
                            ['keyword' => 'kemerdekaan', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebutkan tiga tindakan nyata yang dapat dilakukan pelajar untuk melestarikan sumber daya alam air dan energi di rumah atau sekolah!</p>',
                    'points' => 25,
                    'explanation' => '<p>Pelajar dapat menghemat air, mematikan lampu atau alat listrik saat tidak dipakai, serta menanam pohon di lingkungan sekolah.</p>',
                    'essay_key' => [
                        'model_answer' => '1. Mematikan lampu dan kipas angin saat meninggalkan ruang kelas. 2. Menutup keran air dengan rapat setelah mencuci tangan agar air tidak terbuang. 3. Menanam pohon di halaman sekolah dan mengurangi sampah plastik.',
                        'keywords' => [
                            ['keyword' => 'hemat', 'weight' => 1],
                            ['keyword' => 'matikan', 'weight' => 1],
                            ['keyword' => 'keran', 'weight' => 1],
                            ['keyword' => 'lampu', 'weight' => 1],
                            ['keyword' => 'air', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'ips',
            gradeNumber: 9,
            slug: 'ips-kelas-9-globalisasi-ekonomi-digital',
            title: 'Perubahan Sosial, Globalisasi, Ekonomi Digital, dan Mitigasi Bencana',
            description: 'Latihan IPS Kelas 9 SMP tentang bentuk perubahan sosial, dampak globalisasi, perkembangan ekonomi digital, perdagangan internasional, dan mitigasi bencana.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Perubahan sosial dalam masyarakat yang berlangsung secara lambat dan bertahap dalam waktu yang lama disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Evolusi</strong> adalah perubahan sosial lambat yang terjadi tanpa rencana besar secara bertahap, sedangkan revolusi adalah perubahan yang sangat cepat.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Revolusi', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Evolusi', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Asimilasi', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Disorganisasi', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Contoh dampak positif <strong>globalisasi</strong> di bidang pendidikan bagi siswa SMP adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Globalisasi mempermudah akses ilmu pengetahuan, buku elektronik, dan sumber belajar dari berbagai negara melalui jaringan internet.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Berkurangnya minat membaca buku pelajaran', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Mudahnya mengakses sumber belajar digital dan informasi ilmu pengetahuan', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Hilangnya seluruh permainan tradisional daerah', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Meningkatnya perilaku meniru gaya hidup boros', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Transaksi jual beli melalui toko daring (e-commerce) menggunakan metode pembayaran QRIS atau dompet digital termasuk kegiatan dalam ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Ekonomi digital</strong> mencakup aktivitas ekonomi yang memanfaatkan teknologi informasi, jaringan internet, dan transaksi elektronik.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Sistem barter tradisional', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Ekonomi digital', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Ekonomi agraris', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Perdagangan monopoli', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Kebijakan pemerintah membatasi jumlah maksimal barang impor tertentu yang boleh masuk ke dalam negeri untuk melindungi produsen lokal disebut ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Kuota impor</strong> menetapkan batas jumlah fisik barang yang boleh diimpor dalam periode tertentu.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Subsidi ekspor', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Kuota impor', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Dumping', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Devaluasi', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Saat berada di ruang kelas lantai satu dan tiba-tiba terjadi gempa bumi, tindakan mitigasi bencana yang paling tepat dilakukan siswa adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Saat gempa berlangsung, berlindunglah di bawah meja yang kokoh sambil melindungi kepala, lalu keluar dengan tertib menuju titik kumpul setelah guncangan mereda.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Berlarian saling mendahului di pintu kelas saat guncangan kuat', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Berlindung di bawah meja sambil melindungi kepala, lalu menuju titik kumpul setelah guncangan reda', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Berdiri di dekat jendela kaca untuk melihat keadaan di luar', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Tetap duduk santai tanpa melindungi kepala', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebutkan dua dampak negatif globalisasi di bidang sosial budaya dan jelaskan cara generasi muda menyaringnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Dampak negatif meliputi gaya hidup konsumtif, pudarnya budaya lokal, dan sikap individualistis. Cara menyaringnya adalah bersikap kritis dan tetap berpegang pada nilai Pancasila serta budaya daerah.</p>',
                    'essay_key' => [
                        'model_answer' => 'Dampak negatif globalisasi antara lain munculnya gaya hidup konsumtif dan memudarnya minat terhadap budaya daerah. Generasi muda dapat menyaringnya dengan bersikap kritis terhadap budaya asing, berpegang pada nilai Pancasila, dan ikut melestarikan kesenian lokal.',
                        'keywords' => [
                            ['keyword' => 'konsumtif', 'weight' => 1],
                            ['keyword' => 'budaya', 'weight' => 1],
                            ['keyword' => 'kritis', 'weight' => 1],
                            ['keyword' => 'pancasila', 'weight' => 1],
                            ['keyword' => 'lokal', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan dua manfaat dan dua risiko dari penggunaan transaksi ekonomi digital (dompet digital atau belanja online)!</p>',
                    'points' => 25,
                    'explanation' => '<p>Transaksi digital cepat dan praktis, tetapi memiliki risiko penipuan daring, kebocoran data pribadi, atau mendorong belanja berlebihan.</p>',
                    'essay_key' => [
                        'model_answer' => 'Manfaatnya adalah transaksi lebih cepat dan praktis serta mudah mencatat riwayat pengeluaran. Risikonya antara lain potensi penipuan online, kebocoran privasi data pribadi, dan perilaku belanja boros jika tidak dikontrol.',
                        'keywords' => [
                            ['keyword' => 'praktis', 'weight' => 1],
                            ['keyword' => 'cepat', 'weight' => 1],
                            ['keyword' => 'penipuan', 'weight' => 1],
                            ['keyword' => 'privasi', 'weight' => 1],
                            ['keyword' => 'data', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );
    }

    private function seedPkn(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 7,
            slug: 'pkn-kelas-7-sejarah-pancasila-norma',
            title: 'Sejarah Kelahiran Pancasila dan Norma UUD 1945',
            description: 'Latihan Pendidikan Pancasila Kelas 7 SMP tentang sidang BPUPKI, Panitia Sembilan, pengesahan UUD 1945, norma masyarakat, dan Bhinneka Tunggal Ika.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Pada sidang BPUPKI pertama tanggal <strong>1 Juni 1945</strong>, tokoh yang menyampaikan gagasan lima prinsip dasar negara dengan nama <strong>Pancasila</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Ir. Soekarno</strong> berpidato pada 1 Juni 1945 dan mengusulkan nama Pancasila bagi dasar negara Indonesia merdeka.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Mohammad Hatta', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Ir. Soekarno', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Dr. Radjiman Wedyodiningrat', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Ki Hadjar Dewantara', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Dokumen rancangan pembukaan hukum dasar yang disepakati oleh <strong>Panitia Sembilan</strong> pada tanggal 22 Juni 1945 dikenal dengan nama ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Hasil kerja Panitia Sembilan pada 22 Juni 1945 dinamakan <strong>Piagam Jakarta</strong> (Jakarta Charter).</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Piagam Jakarta', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Dekrit Presiden', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Teks Proklamasi', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Traktat Linggarjati', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Norma yang dibuat oleh lembaga negara berwenang, bersifat memaksa, dan memiliki sanksi tegas berupa denda atau pidana penjara adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Norma hukum</strong> memiliki sanksi tegas dan nyata yang ditegakkan oleh aparat penegak hukum negara.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Norma kesopanan', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Norma kesusilaan', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Norma agama', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Norma hukum', 'is_correct' => true],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Lembaga yang mengesahkan Pancasila sebagai dasar negara dan UUD Negara Republik Indonesia Tahun 1945 pada tanggal <strong>18 Agustus 1945</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>PPKI</strong> (Panitia Persiapan Kemerdekaan Indonesia) bersidang pada 18 Agustus 1945 untuk mengesahkan UUD 1945 serta memilih Presiden dan Wakil Presiden.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'BPUPKI', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'PPKI', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'MPR sementara', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'KNIP', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Perilaku siswa di sekolah yang mencerminkan semboyan <strong>Bhinneka Tunggal Ika</strong> adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Bhinneka Tunggal Ika berarti berbeda-beda tetapi tetap satu jua, yang terwujud melalui sikap saling menghormati di tengah keberagaman.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Hanya mau berteman dengan teman yang berasal dari daerah sama', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Menghormati teman yang berbeda agama dan suku saat bekerja kelompok', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Menganggap budaya daerah sendiri paling unggul dari daerah lain', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Menolak mengikuti kegiatan upacara hari besar nasional', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan nilai keteladanan para pendiri bangsa ketika menyepakati perubahan rumusan sila pertama Piagam Jakarta menjadi "Ketuhanan Yang Maha Esa" pada 18 Agustus 1945!</p>',
                    'points' => 25,
                    'explanation' => '<p>Para tokoh menunjukkan sikap mengutamakan persatuan bangsa, toleransi, musyawarah mufakat, dan keikhlasan demi keutuhan Indonesia.</p>',
                    'essay_key' => [
                        'model_answer' => 'Para pendiri bangsa meneladankan sikap mengutamakan persatuan dan kesatuan bangsa di atas kepentingan golongan, berjiwa besar untuk bermusyawarah, serta menjunjung tinggi toleransi demi keutuhan Indonesia.',
                        'keywords' => [
                            ['keyword' => 'persatuan', 'weight' => 1],
                            ['keyword' => 'toleransi', 'weight' => 1],
                            ['keyword' => 'musyawarah', 'weight' => 1],
                            ['keyword' => 'kepentingan', 'weight' => 1],
                            ['keyword' => 'bangsa', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebutkan dan jelaskan dua jenis norma yang berlaku di masyarakat selain norma hukum beserta contohnya!</p>',
                    'points' => 25,
                    'explanation' => '<p>Selain norma hukum, terdapat norma agama, norma kesusilaan (hati nurani), dan norma kesopanan (tata krama pergaulan).</p>',
                    'essay_key' => [
                        'model_answer' => '1. Norma kesopanan adalah aturan tata krama dalam pergaulan, contohnya mengucapkan permisi atau memberi salam kepada guru. 2. Norma kesusilaan adalah aturan yang bersumber dari hati nurani manusia, contohnya bersikap jujur dan tidak menyontek saat ujian.',
                        'keywords' => [
                            ['keyword' => 'kesopanan', 'weight' => 1],
                            ['keyword' => 'kesusilaan', 'weight' => 1],
                            ['keyword' => 'agama', 'weight' => 1],
                            ['keyword' => 'jujur', 'weight' => 1],
                            ['keyword' => 'sopan', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 8,
            slug: 'pkn-kelas-8-peraturan-lembaga-negara',
            title: 'Kedudukan Pancasila, Peraturan Perundang-undangan, dan Lembaga Negara',
            description: 'Latihan Pendidikan Pancasila Kelas 8 SMP tentang kedudukan Pancasila, tata urutan peraturan perundang-undangan nasional, serta tugas lembaga negara.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Kedudukan Pancasila sebagai <strong>sumber dari segala sumber hukum negara</strong> memiliki arti bahwa ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Semua peraturan hukum di Indonesia harus bersumber pada nilai Pancasila dan tidak boleh bertentangan dengannya.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Pancasila menggantikan seluruh peraturan daerah yang berlaku', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Seluruh peraturan perundang-undangan tidak boleh bertentangan dengan nilai Pancasila', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Hukum tertulis hanya berlaku bagi aparatur pemerintah', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Setiap warga bebas membuat undang-undang sendiri', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Berdasarkan UU Nomor 12 Tahun 2011, peraturan perundang-undangan yang menempati urutan paling tinggi dalam sistem hukum Indonesia adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>UUD Negara Republik Indonesia Tahun 1945</strong> merupakan hukum dasar tertulis tertinggi di Indonesia.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Ketetapan MPR', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Undang-Undang', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'UUD Negara Republik Indonesia Tahun 1945', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Peraturan Pemerintah', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Lembaga negara yang memegang kekuasaan membentuk undang-undang bersama Presiden adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Menurut Pasal 20 UUD NRI Tahun 1945, <strong>DPR</strong> memegang kekuasaan membentuk undang-undang yang dibahas bersama Presiden untuk disetujui bersama.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Mahkamah Agung (MA)', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Dewan Perwakilan Rakyat (DPR)', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Badan Pemeriksa Keuangan (BPK)', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Komisi Yudisial (KY)', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Lembaga peradilan yang berwenang menguji undang-undang terhadap UUD NRI Tahun 1945 dan memutus perselisihan hasil pemilihan umum adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Mahkamah Konstitusi (MK)</strong> berwenang menguji undang-undang terhadap UUD 1945 pada tingkat pertama dan terakhir.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Mahkamah Konstitusi (MK)', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Mahkamah Agung (MA)', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Komisi Yudisial (KY)', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Dewan Perwakilan Daerah (DPD)', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Siswa yang menaati tata tertib sekolah dan peraturan lalu lintas saat berkendara di jalan raya bersama orang tua menunjukkan sikap ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Mematuhi aturan tertulis tanpa paksaan merupakan bukti kesadaran hukum dan tanggung jawab warga negara.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Menghindari sanksi secara terpaksa', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Kesadaran hukum dan tanggung jawab warga negara', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Mencari pujian dari pengguna jalan lain', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Menuntut hak pribadi secara berlebihan', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Tuliskan urutan hierarki peraturan perundang-undangan di Indonesia dari yang paling tinggi hingga Peraturan Daerah menurut UU Nomor 12 Tahun 2011!</p>',
                    'points' => 25,
                    'explanation' => '<p>Urutannya adalah: UUD NRI Tahun 1945, Ketetapan MPR, UU/Perppu, Peraturan Pemerintah, Peraturan Presiden, Perda Provinsi, dan Perda Kabupaten/Kota.</p>',
                    'essay_key' => [
                        'model_answer' => '1. UUD NRI Tahun 1945. 2. Ketetapan MPR. 3. Undang-Undang atau Perppu. 4. Peraturan Pemerintah. 5. Peraturan Presiden. 6. Peraturan Daerah Provinsi. 7. Peraturan Daerah Kabupaten atau Kota.',
                        'keywords' => [
                            ['keyword' => 'uud', 'weight' => 1],
                            ['keyword' => 'mpr', 'weight' => 1],
                            ['keyword' => 'undang', 'weight' => 1],
                            ['keyword' => 'pemerintah', 'weight' => 1],
                            ['keyword' => 'daerah', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan perbedaan tugas utama antara <strong>DPR (lembaga legislatif)</strong> dan <strong>Presiden (lembaga eksekutif)</strong> di Indonesia!</p>',
                    'points' => 25,
                    'explanation' => '<p>DPR menjalankan fungsi legislasi (membuat undang-undang), anggaran, dan pengawasan, sedangkan Presiden menjalankan pemerintahan dan melaksanakan undang-undang.</p>',
                    'essay_key' => [
                        'model_answer' => 'DPR sebagai lembaga legislatif bertugas membentuk undang-undang bersama Presiden, menyusun anggaran, dan mengawasi jalannya pemerintahan. Presiden sebagai lembaga eksekutif bertugas menjalankan roda pemerintahan sehari-hari dan melaksanakan undang-undang.',
                        'keywords' => [
                            ['keyword' => 'legislatif', 'weight' => 1],
                            ['keyword' => 'eksekutif', 'weight' => 1],
                            ['keyword' => 'undang', 'weight' => 1],
                            ['keyword' => 'melaksanakan', 'weight' => 1],
                            ['keyword' => 'mengawasi', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 9,
            slug: 'pkn-kelas-9-kedaulatan-nkri',
            title: 'Penerapan Pancasila, Pembukaan UUD 1945, dan Kedaulatan NKRI',
            description: 'Latihan Pendidikan Pancasila Kelas 9 SMP tentang perwujudan nilai Pancasila, pokok pikiran Pembukaan UUD 1945, dan kedaulatan rakyat dalam NKRI.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Contoh penerapan sila keempat Pancasila dalam kehidupan demokrasi di lingkungan sekolah adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Sila keempat menekankan kerakyatan dan permusyawaratan, misalnya dalam pemilihan ketua OSIS yang jujur dan musyawarah kelas.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Memilih ketua OSIS secara musyawarah atau pemungutan suara yang jujur', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Menunjuk ketua kelas hanya berdasarkan kehendak satu orang', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Membantu teman yang sedang tertimpa bencana banjir', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Menjalankan ibadah sesuai keyakinan masing-masing', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Pokok pikiran pertama Pembukaan UUD NRI Tahun 1945 menyatakan bahwa negara melindungi segenap bangsa Indonesia dan seluruh tumpah darah Indonesia. Pokok pikiran ini merupakan penjabaran sila ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Pokok pikiran pertama berdasar pada <strong>Persatuan Indonesia</strong> (sila ketiga Pancasila).</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Ketuhanan Yang Maha Esa', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Kemanusiaan yang adil dan beradab', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Persatuan Indonesia', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Keadilan sosial bagi seluruh rakyat Indonesia', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Alinea pertama Pembukaan UUD NRI Tahun 1945 menegaskan prinsip bahwa kemerdekaan adalah hak segala bangsa, sehingga ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Alinea pertama menyatakan bahwa penjajahan di atas dunia harus dihapuskan karena tidak sesuai dengan perikemanusiaan dan perikeadilan.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Penjajahan di atas dunia harus dihapuskan', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Negara harus memperluas wilayah ke luar negeri', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Hanya bangsa besar yang boleh menentukan nasibnya', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Setiap negara tidak boleh menjalin kerja sama ekonomi', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Sesuai Pasal 1 ayat (2) UUD NRI Tahun 1945 hasil amendemen, kedaulatan berada di tangan rakyat dan dilaksanakan menurut ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Indonesia menganut kedaulatan rakyat sekaligus negara hukum yang dijalankan berdasarkan <strong>Undang-Undang Dasar</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Keputusan Presiden semata', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Undang-Undang Dasar', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Peraturan Pemerintah Daerah', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Kesepakatan partai politik saja', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Wujud keikutsertaan siswa SMP dalam upaya <strong>bela negara</strong> sesuai perannya sebagai pelajar adalah ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Pelajar melaksanakan bela negara melalui pendidikan kewarganegaraan, belajar tekun, menaati tata tertib, dan mengharumkan nama bangsa lewat prestasi.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Mengabaikan jadwal belajar demi bermain gim', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Belajar dengan tekun, berdisiplin, dan menjaga nama baik bangsa', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Menolak mengikuti pelajaran Pendidikan Pancasila', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Memaksakan kehendak pribadi dalam diskusi kelas', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Sebutkan empat tujuan negara Indonesia yang tercantum dalam alinea keempat Pembukaan UUD NRI Tahun 1945!</p>',
                    'points' => 25,
                    'explanation' => '<p>Alinea keempat memuat tujuan melindungi segenap bangsa, memajukan kesejahteraan umum, mencerdaskan kehidupan bangsa, serta ikut melaksanakan ketertiban dunia.</p>',
                    'essay_key' => [
                        'model_answer' => '1. Melindungi segenap bangsa Indonesia dan seluruh tumpah darah Indonesia. 2. Memajukan kesejahteraan umum. 3. Mencerdaskan kehidupan bangsa. 4. Ikut melaksanakan ketertiban dunia yang berdasarkan kemerdekaan, perdamaian abadi, dan keadilan sosial.',
                        'keywords' => [
                            ['keyword' => 'melindungi', 'weight' => 1],
                            ['keyword' => 'kesejahteraan', 'weight' => 1],
                            ['keyword' => 'mencerdaskan', 'weight' => 1],
                            ['keyword' => 'ketertiban dunia', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Jelaskan mengapa pemilihan umum (pemilu) disebut sebagai wujud nyata pelaksanaan <strong>kedaulatan rakyat</strong> di Indonesia!</p>',
                    'points' => 25,
                    'explanation' => '<p>Melalui pemilu yang langsung, umum, bebas, rahasia, jujur, dan adil, rakyat menyalurkan suara untuk memilih wakil rakyat serta presiden dan wakil presiden.</p>',
                    'essay_key' => [
                        'model_answer' => 'Karena melalui pemilu, rakyat menggunakan hak suaranya secara langsung untuk memilih wakil rakyat di DPR/DPD/DPRD serta memilih Presiden dan Wakil Presiden sebagai pemimpin pemerintahan.',
                        'keywords' => [
                            ['keyword' => 'rakyat', 'weight' => 1],
                            ['keyword' => 'memilih', 'weight' => 1],
                            ['keyword' => 'pemimpin', 'weight' => 1],
                            ['keyword' => 'wakil', 'weight' => 1],
                            ['keyword' => 'suara', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );
    }

    private function seedBahasaInggris(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 7,
            slug: 'bahasa-inggris-kelas-7-hobbies-culinary-home',
            title: 'Self-Introduction, Hobbies, Culinary Procedure, and Home',
            description: 'Latihan Bahasa Inggris Kelas 7 SMP (English for Nusantara) tentang perkenalan diri, hobi, teks prosedur kuliner, dan kosakata bagian rumah.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Read the dialogue:<br>Galang: "Hello, my name is Galang. I am from Kalimantan."<br>Andre: "Hi, Galang! Nice to meet you. What do you like doing in your free time?"<br>Galang: "I love fishing with my dad. What about you?"<br><br>Which expression correctly completes the introduction: <em>"My hobbies ___ cycling and drawing."</em></p>',
                    'points' => 10,
                    'explanation' => '<p>Subjek kalimat adalah <strong>My hobbies</strong> (jamak/plural), sehingga kata kerja bantu (to be) Simple Present yang tepat adalah <strong>are</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'am', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'is', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'are', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'was', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Monita enjoys reading storybooks after school. Which sentence is grammatically correct in Simple Present Tense?</p>',
                    'points' => 10,
                    'explanation' => '<p>Untuk subjek orang ketiga tunggal (<strong>She / Monita</strong>) pada Simple Present Tense, kata kerja ditambah akhiran <strong>-s</strong> menjadi <strong>reads</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'She read storybooks every afternoon.', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'She reads storybooks every afternoon.', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'She reading storybooks every afternoon.', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'She are read storybooks every afternoon.', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Read the cooking step for banana fritters (pisang goreng):<br><em>"___ the bananas, then slice them into thin pieces before dipping them into the flour batter."</em><br>The best imperative verb to complete the step is ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Sebelum mengiris pisang, langkah yang tepat adalah mengupasnya. Dalam bahasa Inggris, mengupas adalah <strong>peel</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Peel', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Boil', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Pour', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Drink', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Look at the description of Galang\'s house:<br><em>"Mother usually cooks fried rice and washes the vegetables in the ___."</em><br>Which room fits the sentence best?</p>',
                    'points' => 10,
                    'explanation' => '<p>Ruangan untuk memasak makanan dan mencuci bahan masakan adalah dapur atau <strong>kitchen</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Bedroom', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Garage', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Kitchen', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'Attic', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>In the living room, there is a small table right <strong>between</strong> the two armchairs, and a lamp stands <strong>___</strong> the table. Choose the correct preposition for a lamp resting on the surface of a table.</p>',
                    'points' => 10,
                    'explanation' => '<p>Untuk benda yang berada menempel di atas permukaan meja, preposisi tempat yang tepat adalah <strong>on</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'in', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'on', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'under', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'behind', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Write two sentences in English to introduce your name, your grade, and your favorite hobby!</p>',
                    'points' => 25,
                    'explanation' => '<p>Perkenalan diri dalam bahasa Inggris dapat memakai pola "Hello, my name is ... I am in grade 7. My hobby is ... / I like ...".</p>',
                    'essay_key' => [
                        'model_answer' => 'Hello, my name is Dimas and I am a grade 7 student. My favorite hobby is playing badminton because I like sports.',
                        'keywords' => [
                            ['keyword' => 'name', 'weight' => 1],
                            ['keyword' => 'grade', 'weight' => 1],
                            ['keyword' => 'hobby', 'weight' => 1],
                            ['keyword' => 'like', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Write two simple procedure steps in English to make a cup of hot tea using imperative verbs!</p>',
                    'points' => 25,
                    'explanation' => '<p>Kalimat prosedur bahasa Inggris dimulai dengan kata kerja bentuk dasar (imperative verb) seperti Put, Pour, dan Stir.</p>',
                    'essay_key' => [
                        'model_answer' => 'First, put a tea bag and one spoon of sugar into a cup. Next, pour hot water into the cup and stir it well.',
                        'keywords' => [
                            ['keyword' => 'put', 'weight' => 1],
                            ['keyword' => 'pour', 'weight' => 1],
                            ['keyword' => 'tea', 'weight' => 1],
                            ['keyword' => 'water', 'weight' => 1],
                            ['keyword' => 'stir', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 8,
            slug: 'bahasa-inggris-kelas-8-recount-narrative',
            title: 'Recount Text, Simple Past, and Narrative Stories',
            description: 'Latihan Bahasa Inggris Kelas 8 SMP (English for Nusantara) tentang Recount Text, Simple Past Tense, dan teks naratif.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Read the sentence about Independence Day:<br><em>"Last August, our class ___ the sack race and won the first prize."</em><br>Choose the correct Simple Past Tense verb.</p>',
                    'points' => 10,
                    'explanation' => '<p>Penanda waktu <strong>Last August</strong> menunjukkan masa lampau, sehingga digunakan kata kerja bentuk kedua (Verb 2) yaitu <strong>joined</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'join', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'joins', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'joined', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'joining', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Which negative Simple Past sentence is grammatically correct?</p>',
                    'points' => 10,
                    'explanation' => '<p>Pada kalimat negatif Simple Past Tense, gunakan <strong>did not</strong> diikuti kata kerja bentuk dasar (Verb 1), yaitu <strong>did not bring</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Budi did not brought his umbrella yesterday.', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Budi did not bring his umbrella yesterday.', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Budi does not bring his umbrella yesterday.', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Budi was not bring his umbrella yesterday.', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Read the short recount paragraph:<br><em>"Yesterday morning, Sari and I walked to the riverbank to pick up plastic bottles. ___, we sorted the trash and put it into recycling bins."</em><br>The best time connective to complete the sentence is ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Untuk menunjukkan urutan peristiwa setelah kegiatan sebelumnya, kata sambung waktu yang sesuai adalah <strong>Then</strong> atau <strong>After that</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Because', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Then', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Although', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Tomorrow', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Read the narrative excerpt:<br><em>"Once upon a time, an Ugly Duckling felt sad because the other ducks laughed at him. One spring morning, he saw his reflection in the clear pond and realized he had grown into a graceful swan."</em><br>What is the moral value of the story?</p>',
                    'points' => 10,
                    'explanation' => '<p>Cerita Ugly Duckling mengajarkan agar tidak menghakimi atau mengejek seseorang hanya dari penampilan luarnya.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Never swim in a clear pond alone.', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Do not judge or mock others by their appearance.', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Only beautiful birds deserve to have friends.', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Spring is the worst season for ducks.', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>In a Narrative text, the part where the problem or conflict starts to happen to the characters is called ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Struktur Narrative text terdiri atas Orientation (pengenalan), <strong>Complication</strong> (munculnya masalah), dan Resolution (penyelesaian masalah).</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Orientation', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'Complication', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'Resolution', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Identification', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Rewrite this sentence into Simple Past Tense in English: <em>"I go to the library and read a storybook."</em> (Add "yesterday" at the end!)</p>',
                    'points' => 25,
                    'explanation' => '<p>Bentuk lampau dari <em>go</em> adalah <strong>went</strong>, sedangkan bentuk lampau dari <em>read</em> tetap ditulis <strong>read</strong> (dibaca "red").</p>',
                    'essay_key' => [
                        'model_answer' => 'I went to the library and read a storybook yesterday.',
                        'keywords' => [
                            ['keyword' => 'went', 'weight' => 2],
                            ['keyword' => 'read', 'weight' => 1],
                            ['keyword' => 'library', 'weight' => 1],
                            ['keyword' => 'yesterday', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Write the three main parts (generic structure) of a Narrative text and explain each briefly in English or Indonesian!</p>',
                    'points' => 25,
                    'explanation' => '<p>Narrative text tersusun atas Orientation (pengenalan tokoh dan latar), Complication (munculnya konflik atau masalah), dan Resolution (penyelesaian konflik).</p>',
                    'essay_key' => [
                        'model_answer' => '1. Orientation: introduces the characters, time, and place of the story. 2. Complication: shows the problems or conflicts faced by the characters. 3. Resolution: tells how the conflict is solved.',
                        'keywords' => [
                            ['keyword' => 'orientation', 'weight' => 1],
                            ['keyword' => 'complication', 'weight' => 1],
                            ['keyword' => 'resolution', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.6,
                    ],
                ],
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 9,
            slug: 'bahasa-inggris-kelas-9-report-passive-voice',
            title: 'Report Text on Indonesian Fauna, Passive Voice, and Upcycling',
            description: 'Latihan Bahasa Inggris Kelas 9 SMP (English for Nusantara) tentang Report Text fauna Indonesia, Passive Voice (Present dan Past), serta tema upcycling.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Read the report text:<br><em>"Bekantan is a reddish-brown monkey with a long and big nose. Its weight is about 6 to 22 kilograms. Bekantan lives in mangrove forests in Kalimantan."</em><br>What is the main purpose of this report text?</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Report text</strong> bertujuan menyampaikan fakta umum tentang suatu spesies atau kelompok objek berdasarkan pengamatan.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'To tell a funny personal trip to Kalimantan', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'To give general factual information about Bekantan', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'To persuade readers to buy exotic pets', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'To explain step-by-step how to feed monkeys', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Complete the passive voice sentence:<br><em>"Cendrawasih birds ___ in Papua and nearby islands."</em></p>',
                    'points' => 10,
                    'explanation' => '<p>Subjek jamak <strong>Cendrawasih birds</strong> memakai to be <strong>are</strong> diikuti Verb 3 (<strong>found</strong>) untuk menyatakan kalimat pasif fakta umum.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'is found', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'are find', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'are found', 'is_correct' => true],
                        ['label' => 'D', 'body' => 'was found', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Read the past passive sentence:<br><em>"This colorful tote bag ___ from used coffee sachets by our art club last month."</em><br>Choose the correct verb form.</p>',
                    'points' => 10,
                    'explanation' => '<p>Subjek tunggal <strong>This colorful tote bag</strong> dengan keterangan waktu lampau <strong>last month</strong> memakai Past Passive: <strong>was made</strong>.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'is made', 'is_correct' => false],
                        ['label' => 'B', 'body' => 'was made', 'is_correct' => true],
                        ['label' => 'C', 'body' => 'were made', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'was making', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>Turning old glass jars into decorative flower vases without melting the glass is an example of ...</p>',
                    'points' => 10,
                    'explanation' => '<p><strong>Upcycling</strong> berarti mengolah barang bekas menjadi produk baru yang lebih bernilai fungsi atau seni tanpa menghancurkan bahan aslinya.</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'Upcycling', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Littering', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Deforestation', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Polluting', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::MultipleChoice,
                    'body' => '<p>In a Report text, the first paragraph that introduces what the subject is in general (such as its scientific name or group) is called ...</p>',
                    'points' => 10,
                    'explanation' => '<p>Struktur Report text terdiri atas <strong>General Classification</strong> (klasifikasi umum) dan <strong>Description</strong> (ciri fisik, habitat, perilaku).</p>',
                    'options' => [
                        ['label' => 'A', 'body' => 'General Classification', 'is_correct' => true],
                        ['label' => 'B', 'body' => 'Complication', 'is_correct' => false],
                        ['label' => 'C', 'body' => 'Orientation', 'is_correct' => false],
                        ['label' => 'D', 'body' => 'Reorientation', 'is_correct' => false],
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Change this active sentence into Passive Voice in English: <em>"Students recycle plastic bottles into pencil cases."</em></p>',
                    'points' => 25,
                    'explanation' => '<p>Objek kalimat aktif (<em>plastic bottles</em>) menjadi subjek kalimat pasif, diikuti <strong>are recycled</strong> karena bentuknya jamak dan Simple Present.</p>',
                    'essay_key' => [
                        'model_answer' => 'Plastic bottles are recycled by students into pencil cases.',
                        'keywords' => [
                            ['keyword' => 'plastic bottles', 'weight' => 1],
                            ['keyword' => 'are recycled', 'weight' => 2],
                            ['keyword' => 'pencil cases', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.5,
                    ],
                ],
                [
                    'type' => QuestionType::Essay,
                    'body' => '<p>Explain the difference between a <strong>Report Text</strong> and a <strong>Descriptive Text</strong> in English or Indonesian!</p>',
                    'points' => 25,
                    'explanation' => '<p>Report text membahas objek secara umum (seperti spesies hewan), sedangkan Descriptive text membahas satu objek tertentu yang spesifik (seperti kucing peliharaan milik sendiri).</p>',
                    'essay_key' => [
                        'model_answer' => 'Report text describes a subject in general based on factual observation, such as Orangutans as a species. Descriptive text describes one specific thing or individual, such as my pet cat named Miko.',
                        'keywords' => [
                            ['keyword' => 'general', 'weight' => 1],
                            ['keyword' => 'umum', 'weight' => 1],
                            ['keyword' => 'specific', 'weight' => 1],
                            ['keyword' => 'khusus', 'weight' => 1],
                            ['keyword' => 'report', 'weight' => 1],
                        ],
                        'min_keyword_ratio' => 0.4,
                    ],
                ],
            ]
        );
    }
}
