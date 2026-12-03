<?php

namespace Database\Seeders\BankSoal;

use App\Enums\QuestionType;
use Illuminate\Database\Seeder;

class SdWajibBankSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedBahasaIndonesia();
        $this->seedMatematika();
        $this->seedPendidikanPancasila();
        $this->seedBahasaInggris();
    }

    private function seedBahasaIndonesia(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 1,
            slug: 'bahasa-indonesia-kelas-1-huruf-suku-kata',
            title: 'Mengenal Huruf, Suku Kata, dan Kalimat Sederhana',
            description: 'Latihan Bahasa Indonesia Kelas 1 SD tentang huruf vokal dan konsonan, memenggal suku kata, serta menyusun kalimat pendek.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Di bawah ini yang termasuk huruf vokal adalah ...</p>',
                    explanation: '<p>Huruf vokal berjumlah lima, yaitu <strong>a, i, u, e, dan o</strong>. Huruf b, c, d, dan k adalah huruf konsonan.</p>',
                    options: [
                        ['A', 'b, c, d', false],
                        ['B', 'a, i, u, e, o', true],
                        ['C', 'k, l, m, n', false],
                        ['D', 'p, r, s, t', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Pemenggalan suku kata yang tepat untuk kata <strong>"sekolah"</strong> adalah ...</p>',
                    explanation: '<p>Kata "sekolah" terdiri atas tiga suku kata, yaitu <strong>se - ko - lah</strong>.</p>',
                    options: [
                        ['A', 'sek - o - lah', false],
                        ['B', 'se - kol - ah', false],
                        ['C', 'se - ko - lah', true],
                        ['D', 's - e - ko - lah', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Susunan kata berikut agar menjadi kalimat yang tepat adalah: <strong>buku - membaca - Rani</strong>.</p>',
                    explanation: '<p>Kalimat yang baik dimulai dari pelaku (Rani), lalu kegiatan (membaca), dan benda yang dibaca (buku): <strong>Rani membaca buku</strong>.</p>',
                    options: [
                        ['A', 'Membaca buku Rani', false],
                        ['B', 'Buku Rani membaca', false],
                        ['C', 'Rani buku membaca', false],
                        ['D', 'Rani membaca buku', true],
                    ],
                ),
                $this->mc(
                    body: '<p>Kata yang diawali oleh suku kata <strong>"ba-"</strong> adalah ...</p>',
                    explanation: '<p>Kata <strong>baju</strong> diawali suku kata ba- (ba-ju). Kata buku diawali bu-, bola diawali bo-, dan biru diawali bi-.</p>',
                    options: [
                        ['A', 'buku', false],
                        ['B', 'baju', true],
                        ['C', 'bola', false],
                        ['D', 'biru', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Penulisan nama orang yang benar di awal kalimat adalah ...</p>',
                    explanation: '<p>Nama orang selalu diawali huruf kapital (huruf besar). Jadi penulisan yang tepat adalah <strong>Budi bermain bola.</strong></p>',
                    options: [
                        ['A', 'budi bermain bola.', false],
                        ['B', 'budi Bermain Bola.', false],
                        ['C', 'Budi bermain bola.', true],
                        ['D', 'BUDI bermain bola.', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Pisahkan dua kata berikut menurut suku katanya: <strong>kucing</strong> dan <strong>sepatu</strong>!</p>',
                    explanation: '<p>Kata kucing dipenggal menjadi ku-cing, sedangkan sepatu dipenggal menjadi se-pa-tu.</p>',
                    modelAnswer: 'ku-cing dan se-pa-tu',
                    keywords: [
                        ['ku-cing', 1],
                        ['se-pa-tu', 1],
                    ],
                    minRatio: 0.5,
                ),
                $this->essay(
                    body: '<p>Buatlah satu kalimat sederhana menggunakan kata <strong>"makan"</strong> dan <strong>"apel"</strong>!</p>',
                    explanation: '<p>Contoh kalimat sederhana yang benar misalnya: Saya makan buah apel, atau Adik makan apel merah.</p>',
                    modelAnswer: 'Adik makan buah apel yang manis.',
                    keywords: [
                        ['makan', 1],
                        ['apel', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 2,
            slug: 'bahasa-indonesia-kelas-2-kalimat-tanya-fabel',
            title: 'Kalimat Tanya, Kata Benda, dan Cerita Fabel',
            description: 'Latihan Bahasa Indonesia Kelas 2 SD tentang kata tanya, mengenal kata benda, dan memahami pesan cerita fabel.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Kata tanya yang digunakan untuk menanyakan tempat adalah ...</p>',
                    explanation: '<p>Kata tanya <strong>di mana</strong> dipakai untuk menanyakan lokasi atau tempat terjadinya peristiwa.</p>',
                    options: [
                        ['A', 'Siapa', false],
                        ['B', 'Kapan', false],
                        ['C', 'Di mana', true],
                        ['D', 'Berapa', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Di antara kata-kata berikut, yang termasuk <strong>kata benda</strong> adalah ...</p>',
                    explanation: '<p><strong>Meja</strong> adalah nama benda. Kata berlari, tidur, dan menulis adalah kata kerja.</p>',
                    options: [
                        ['A', 'Berlari', false],
                        ['B', 'Meja', true],
                        ['C', 'Tidur', false],
                        ['D', 'Menulis', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Cerita fabel adalah cerita dongeng yang tokoh-tokohnya berupa ...</p>',
                    explanation: '<p>Dalam cerita <strong>fabel</strong>, tokoh utamanya adalah hewan yang bisa berbicara dan bertingkah laku seperti manusia.</p>',
                    options: [
                        ['A', 'Hewan', true],
                        ['B', 'Batu dan air', false],
                        ['C', 'Raja dan ratu', false],
                        ['D', 'Robot luar angkasa', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Bacalah penggalan fabel berikut: <em>"Semut rajin mengumpulkan makanan sepanjang musim panas, sedangkan Belalang hanya bermain musik."</em> Sifat Semut dalam cerita tersebut adalah ...</p>',
                    explanation: '<p>Semut mau bekerja keras menyiapkan persediaan makanan sebelum musim hujan tiba. Jadi Semut bersifat <strong>rajin</strong>.</p>',
                    options: [
                        ['A', 'Pemalas', false],
                        ['B', 'Sombong', false],
                        ['C', 'Rajin', true],
                        ['D', 'Penakut', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Penulisan kalimat tanya yang tepat di bawah ini adalah ...</p>',
                    explanation: '<p>Kalimat tanya diawali huruf kapital pada awal kata dan diakhiri tanda tanya (?). Jadi yang benar adalah <strong>Siapa nama adikmu?</strong></p>',
                    options: [
                        ['A', 'Siapa nama adikmu.', false],
                        ['B', 'siapa nama adikmu?', false],
                        ['C', 'Siapa nama adikmu!', false],
                        ['D', 'Siapa nama adikmu?', true],
                    ],
                ),
                $this->essay(
                    body: '<p>Ubahlah pernyataan berikut menjadi kalimat tanya menggunakan kata tanya <strong>"kapan"</strong>: <em>"Siti pergi ke rumah nenek pada hari Minggu."</em></p>',
                    explanation: '<p>Karena jawabannya adalah waktu ("hari Minggu"), kalimat tanya yang tepat adalah: Kapan Siti pergi ke rumah nenek?</p>',
                    modelAnswer: 'Kapan Siti pergi ke rumah nenek?',
                    keywords: [
                        ['kapan', 1],
                        ['siti', 1],
                        ['rumah nenek', 1],
                    ],
                    minRatio: 0.6,
                ),
                $this->essay(
                    body: '<p>Dalam cerita fabel Kancil dan Kura-kura, Kancil kalah lomba lari karena meremehkan Kura-kura dan tertidur di jalan. Apa pesan baik dari cerita tersebut?</p>',
                    explanation: '<p>Pesan cerita fabel tersebut adalah kita tidak boleh sombong atau meremehkan orang lain, dan harus berusaha tekun sampai selesai.</p>',
                    modelAnswer: 'Kita tidak boleh sombong atau meremehkan orang lain.',
                    keywords: [
                        ['tidak boleh', 1],
                        ['sombong', 1],
                        ['meremehkan', 1],
                    ],
                    minRatio: 0.3,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 3,
            slug: 'bahasa-indonesia-kelas-3-ide-pokok-spok',
            title: 'Ide Pokok, Kalimat Tunggal SPOK, dan Huruf Kapital',
            description: 'Latihan Bahasa Indonesia Kelas 3 SD tentang menemukan ide pokok paragraf, pola kalimat SPOK, dan aturan huruf kapital.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Bacalah paragraf berikut:<br><em>"Menjaga kebersihan kelas adalah tugas seluruh siswa. Setiap pagi, petugas piket menyapu lantai dan menghapus papan tulis. Kelas yang bersih membuat belajar terasa nyaman."</em><br>Ide pokok paragraf tersebut adalah ...</p>',
                    explanation: '<p>Kalimat pertama menyampaikan inti pembahasan seluruh paragraf, yaitu <strong>menjaga kebersihan kelas adalah tugas seluruh siswa</strong>.</p>',
                    options: [
                        ['A', 'Menghapus papan tulis setiap sore', false],
                        ['B', 'Menjaga kebersihan kelas adalah tugas seluruh siswa', true],
                        ['C', 'Siswa tidak suka menyapu lantai', false],
                        ['D', 'Papan tulis harus selalu penuh tulisan', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Perhatikan kalimat: <strong>"Ayah mencuci mobil di halaman."</strong> Kata yang berfungsi sebagai <strong>Objek (O)</strong> adalah ...</p>',
                    explanation: '<p>Ayah = Subjek, mencuci = Predikat, <strong>mobil</strong> = Objek (benda yang dikenai pekerjaan), dan di halaman = Keterangan tempat.</p>',
                    options: [
                        ['A', 'Ayah', false],
                        ['B', 'mencuci', false],
                        ['C', 'mobil', true],
                        ['D', 'di halaman', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Penulisan huruf kapital yang tepat untuk nama hari dan nama kota adalah ...</p>',
                    explanation: '<p>Huruf kapital wajib dipakai pada awal kalimat, nama hari (Senin), dan nama tempat atau kota (Bandung).</p>',
                    options: [
                        ['A', 'Pada hari senin kami berangkat ke bandung.', false],
                        ['B', 'Pada Hari Senin kami berangkat ke Bandung.', false],
                        ['C', 'Pada hari Senin kami berangkat ke Bandung.', true],
                        ['D', 'pada hari Senin kami berangkat ke Bandung.', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Dalam kalimat <strong>"Ibu membeli sayur di pasar pagi"</strong>, bagian <strong>"di pasar pagi"</strong> berfungsi sebagai ...</p>',
                    explanation: '<p>"di pasar pagi" menunjukkan lokasi terjadinya kegiatan membeli, sehingga berfungsi sebagai <strong>keterangan tempat</strong>.</p>',
                    options: [
                        ['A', 'Subjek', false],
                        ['B', 'Predikat', false],
                        ['C', 'Objek', false],
                        ['D', 'Keterangan tempat', true],
                    ],
                ),
                $this->mc(
                    body: '<p>Tanda baca yang digunakan untuk memisahkan nama kota dan tanggal pada kepala surat atau catatan adalah ...</p>',
                    explanation: '<p>Penulisan tempat dan tanggal dipisahkan dengan <strong>tanda koma (,)</strong>, misalnya: Surabaya, 12 Mei 2026.</p>',
                    options: [
                        ['A', 'Tanda koma (,)', true],
                        ['B', 'Tanda titik (.)', false],
                        ['C', 'Tanda seru (!)', false],
                        ['D', 'Tanda tanya (?)', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Tentukan unsur <strong>Subjek (S), Predikat (P), Objek (O), dan Keterangan (K)</strong> pada kalimat: <em>"Dina menanam bunga mawar di taman."</em></p>',
                    explanation: '<p>Subjek adalah Dina, Predikat adalah menanam, Objek adalah bunga mawar, dan Keterangan tempat adalah di taman.</p>',
                    modelAnswer: 'Subjek: Dina, Predikat: menanam, Objek: bunga mawar, Keterangan: di taman.',
                    keywords: [
                        ['dina', 1],
                        ['menanam', 1],
                        ['bunga mawar', 1],
                        ['di taman', 1],
                    ],
                    minRatio: 0.75,
                ),
                $this->essay(
                    body: '<p>Perbaikilah pemakaian huruf kapital pada kalimat berikut: <em>"pada bulan agustus, paman doni berkunjung ke yogyakarta."</em></p>',
                    explanation: '<p>Awal kalimat, nama bulan (Agustus), nama orang (Doni), dan nama kota (Yogyakarta) diawali huruf kapital. Kata "paman" tidak diikuti nama pada awal kalimat? Karena diikuti nama diri "Doni", "Paman Doni" ditulis kapital.</p>',
                    modelAnswer: 'Pada bulan Agustus, Paman Doni berkunjung ke Yogyakarta.',
                    keywords: [
                        ['pada', 1],
                        ['agustus', 1],
                        ['doni', 1],
                        ['yogyakarta', 1],
                    ],
                    minRatio: 0.75,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 4,
            slug: 'bahasa-indonesia-kelas-4-transitif-imbuhan',
            title: 'Kalimat Transitif-Intransitif dan Imbuhan',
            description: 'Latihan Bahasa Indonesia Kelas 4 SD tentang kalimat transitif dan intransitif serta penggunaan imbuhan me- dan ber-.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Manakah di bawah ini yang termasuk <strong>kalimat transitif</strong> (memerlukan objek)?</p>',
                    explanation: '<p>Kalimat <strong>Lani menyiram tanaman</strong> memiliki objek yaitu "tanaman". Kalimat lainnya tidak memiliki objek (intransitif).</p>',
                    options: [
                        ['A', 'Adik menangis tersedu-sedu.', false],
                        ['B', 'Lani menyiram tanaman.', true],
                        ['C', 'Burung terbang di langit.', false],
                        ['D', 'Kakek duduk di teras.', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kalimat yang predikatnya tidak memerlukan objek disebut kalimat ...</p>',
                    explanation: '<p>Kalimat tanpa objek, seperti "Bayi itu tertidur pulas", disebut <strong>kalimat intransitif</strong>.</p>',
                    options: [
                        ['A', 'Transitif', false],
                        ['B', 'Intransitif', true],
                        ['C', 'Tanya', false],
                        ['D', 'Perintah', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kata dasar <strong>"sapu"</strong> jika diberi awalan <strong>me-</strong> akan berubah menjadi ...</p>',
                    explanation: '<p>Huruf awal "s" pada kata dasar "sapu" luluh ketika bertemu awalan me-, sehingga menjadi <strong>menyapu</strong>.</p>',
                    options: [
                        ['A', 'mensapu', false],
                        ['B', 'mesapu', false],
                        ['C', 'menyapu', true],
                        ['D', 'mengsapu', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kata dasar <strong>"tulis"</strong> jika diberi awalan <strong>me-</strong> yang benar menjadi ...</p>',
                    explanation: '<p>Huruf awal "t" pada kata dasar "tulis" luluh saat mendapat awalan me-, sehingga menjadi <strong>menulis</strong>.</p>',
                    options: [
                        ['A', 'mentulis', false],
                        ['B', 'menulis', true],
                        ['C', 'metulis', false],
                        ['D', 'mengtulis', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Arti awalan <strong>ber-</strong> pada kata <strong>"bersepeda"</strong> dalam kalimat <em>"Bima bersepeda ke sekolah"</em> adalah ...</p>',
                    explanation: '<p>Awalan ber- pada kata "bersepeda" berarti <strong>menggunakan atau mengendarai sepeda</strong>.</p>',
                    options: [
                        ['A', 'Memiliki sepeda', false],
                        ['B', 'Menjual sepeda', false],
                        ['C', 'Menggunakan atau mengendarai sepeda', true],
                        ['D', 'Membuat sepeda', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Tuliskan masing-masing satu contoh <strong>kalimat transitif</strong> dan satu contoh <strong>kalimat intransitif</strong>!</p>',
                    explanation: '<p>Kalimat transitif memiliki objek setelah predikat (mis. Kakak membaca buku), sedangkan kalimat intransitif tidak membutuhkan objek (mis. Adik tertawa).</p>',
                    modelAnswer: 'Kalimat transitif: Kakak membaca buku cerita. Kalimat intransitif: Adik tertawa riang.',
                    keywords: [
                        ['transitif', 1],
                        ['intransitif', 1],
                    ],
                    minRatio: 0.5,
                ),
                $this->essay(
                    body: '<p>Berikan bentuk kata berimbuhan <strong>me-</strong> yang benar untuk kata dasar <strong>"potong"</strong> dan <strong>"kupas"</strong>!</p>',
                    explanation: '<p>Huruf p dan k pada kata dasar luluh setelah awalan me-, sehingga menjadi memotong dan mengupas.</p>',
                    modelAnswer: 'memotong dan mengupas',
                    keywords: [
                        ['memotong', 1],
                        ['mengupas', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 5,
            slug: 'bahasa-indonesia-kelas-5-majas-fakta-opini',
            title: 'Unsur Intrinsik Cerita, Majas, dan Fakta vs Opini',
            description: 'Latihan Bahasa Indonesia Kelas 5 SD tentang tokoh dan latar cerita, mengenal majas, serta membedakan kalimat fakta dan opini.',
            durationMinutes: 20,
            sortOrder: 2,
            questions: [
                $this->mc(
                    body: '<p>Unsur dalam cerita yang menjelaskan waktu dan tempat terjadinya peristiwa disebut ...</p>',
                    explanation: '<p><strong>Latar</strong> (setting) menerangkan di mana, kapan, dan bagaimana suasana peristiwa dalam cerita berlangsung.</p>',
                    options: [
                        ['A', 'Tokoh', false],
                        ['B', 'Latar', true],
                        ['C', 'Amanat', false],
                        ['D', 'Alur', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Perhatikan kalimat berikut: <em>"Angin malam berbisik lembut membelai dedaunan."</em> Kalimat tersebut menggunakan majas ...</p>',
                    explanation: '<p>Majas <strong>personifikasi</strong> mengumpamakan benda mati (angin) seolah-olah bisa melakukan perbuatan manusia (berbisik dan membelai).</p>',
                    options: [
                        ['A', 'Hiperbola', false],
                        ['B', 'Metafora', false],
                        ['C', 'Personifikasi', true],
                        ['D', 'Simile', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kalimat di bawah ini yang merupakan <strong>fakta</strong> adalah ...</p>',
                    explanation: '<p><strong>Indonesia merdeka pada tanggal 17 Agustus 1945</strong> adalah kenyataan sejarah yang dapat dibuktikan kebenarannya. Pilihan lain berisi pendapat pribadi (opini).</p>',
                    options: [
                        ['A', 'Bakso buatan Pak Joko paling enak di dunia.', false],
                        ['B', 'Indonesia merdeka pada tanggal 17 Agustus 1945.', true],
                        ['C', 'Pelajaran Matematika terasa sangat mudah bagi semua orang.', false],
                        ['D', 'Warna biru lebih indah daripada warna hijau.', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Makna ungkapan <strong>"bintang kelas"</strong> dalam kalimat <em>"Nadia menjadi bintang kelas tahun ini"</em> adalah ...</p>',
                    explanation: '<p>Ungkapan (metafora) <strong>bintang kelas</strong> berarti siswa yang paling berprestasi atau pandai di kelasnya.</p>',
                    options: [
                        ['A', 'Siswa yang suka melihat bintang', false],
                        ['B', 'Siswa yang paling berprestasi di kelas', true],
                        ['C', 'Siswa yang bertugas menyapu kelas', false],
                        ['D', 'Siswa yang sering datang terlambat', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kalimat <strong>"Suaranya menggelegar membelah angkasa"</strong> termasuk majas hiperbola karena ...</p>',
                    explanation: '<p>Majas <strong>hiperbola</strong> melebih-lebihkan kenyataan (suara manusia tidak mungkin benar-benar membelah angkasa).</p>',
                    options: [
                        ['A', 'Membandingkan dua benda secara langsung', false],
                        ['B', 'Mengumpamakan benda mati seperti manusia', false],
                        ['C', 'Menggunakan pernyataan yang dilebih-lebihkan', true],
                        ['D', 'Menyatakan kebalikan dari makna sebenarnya', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Jelaskan perbedaan antara <strong>kalimat fakta</strong> dan <strong>kalimat opini</strong>!</p>',
                    explanation: '<p>Fakta adalah hal yang benar-benar terjadi dan dapat dibuktikan kebenarannya, sedangkan opini adalah pendapat, perkiraan, atau perasaan seseorang yang belum tentu sama bagi semua orang.</p>',
                    modelAnswer: 'Fakta adalah kejadian nyata yang bisa dibuktikan, sedangkan opini adalah pendapat atau penilaian pribadi seseorang.',
                    keywords: [
                        ['fakta', 1],
                        ['dibuktikan', 1],
                        ['opini', 1],
                        ['pendapat', 1],
                    ],
                    minRatio: 0.5,
                ),
                $this->essay(
                    body: '<p>Buatlah satu contoh kalimat yang menggunakan <strong>majas personifikasi</strong>!</p>',
                    explanation: '<p>Majas personifikasi memberi sifat manusia pada benda mati, misalnya: Matahari tersenyum cerah di pagi hari, atau Ombak berlarian menuju pantai.</p>',
                    modelAnswer: 'Matahari tersenyum cerah menyambut pagi hari.',
                    keywords: [
                        ['tersenyum', 1],
                        ['berlari', 1],
                        ['menari', 1],
                        ['berbisik', 1],
                        ['menangis', 1],
                    ],
                    minRatio: 0.2,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-indonesia',
            gradeNumber: 6,
            slug: 'bahasa-indonesia-kelas-6-pidato-surat-resmi',
            title: 'Pidato, Formulir, Surat Resmi, dan Kesimpulan Bacaan',
            description: 'Latihan Bahasa Indonesia Kelas 6 SD tentang struktur teks pidato, mengisi formulir, ciri surat resmi, dan menyimpulkan isi bacaan.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Bagian teks pidato yang berisi ucapan terima kasih dan permohonan maaf atas kesalahan ucapan pembicara adalah ...</p>',
                    explanation: '<p>Ucapan terima kasih atas perhatian pendengar dan permintaan maaf berada di bagian <strong>penutup pidato</strong>.</p>',
                    options: [
                        ['A', 'Salam pembuka', false],
                        ['B', 'Pendahuluan', false],
                        ['C', 'Isi pidato', false],
                        ['D', 'Penutup pidato', true],
                    ],
                ),
                $this->mc(
                    body: '<p>Bagian yang selalu ada pada <strong>surat resmi</strong> tetapi tidak ada pada surat pribadi adalah ...</p>',
                    explanation: '<p>Surat resmi dikirim oleh lembaga atau instansi sehingga memakai <strong>kop surat (kepala surat)</strong> dan nomor surat, sedangkan surat pribadi tidak.</p>',
                    options: [
                        ['A', 'Tanggal penulisan surat', false],
                        ['B', 'Nama pengirim surat', false],
                        ['C', 'Kop surat dan nomor surat', true],
                        ['D', 'Salam pembuka dan isi surat', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Saat mengisi formulir pendaftaran lomba, bagian <strong>"Tempat, Tanggal Lahir"</strong> yang tepat adalah ...</p>',
                    explanation: '<p>Format penulisan tempat dan tanggal lahir yang rapi pada formulir memisahkan nama kota dan tanggal dengan koma, yaitu <strong>Semarang, 14 Mei 2014</strong>.</p>',
                    options: [
                        ['A', 'Jalan Mawar Nomor 5', false],
                        ['B', 'Semarang, 14 Mei 2014', true],
                        ['C', 'Kelas 6 SDN Harapan', false],
                        ['D', 'Membaca dan menggambar', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Bacalah paragraf berikut:<br><em>"Sampah plastik sulit terurai oleh tanah. Jika dibuang sembarangan ke sungai, sampah plastik dapat menyumbat aliran air dan memicu banjir. Oleh sebab itu, kurangi pemakaian kantong plastik sekali pakai."</em><br>Kesimpulan yang paling tepat adalah ...</p>',
                    explanation: '<p>Bacaan menjelaskan bahaya sampah plastik bagi tanah dan aliran sungai serta ajakan mengurangi pemakaiannya.</p>',
                    options: [
                        ['A', 'Sampah plastik mudah hancur di dalam tanah.', false],
                        ['B', 'Kita perlu mengurangi kantong plastik karena dapat mencemari dan memicu banjir.', true],
                        ['C', 'Sungai adalah tempat yang aman untuk membuang sampah.', false],
                        ['D', 'Banjir hanya terjadi karena hujan deras.', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kalimat pembuka pidato yang sopan di depan kepala sekolah dan guru adalah ...</p>',
                    explanation: '<p>Sapaan pidato dimulai dari jabatan paling tinggi, menggunakan bahasa baku yang sopan: <strong>Yang terhormat Ibu Kepala Sekolah serta Bapak dan Ibu Guru</strong>.</p>',
                    options: [
                        ['A', 'Hai teman-teman dan guru semua, dengerin aku ya!', false],
                        ['B', 'Yang terhormat Ibu Kepala Sekolah serta Bapak dan Ibu Guru.', true],
                        ['C', 'Permisi, saya mau cepat-cepat selesai pidato.', false],
                        ['D', 'Halo semuanya, mari kita pulang sekarang.', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Sebutkan tiga bagian utama dalam susunan teks <strong>pidato</strong> yang urut!</p>',
                    explanation: '<p>Susunan teks pidato secara berurutan terdiri atas pembukaan (salam pembuka dan pendahuluan), isi pidato, serta penutup (kesimpulan, permohonan maaf, dan salam penutup).</p>',
                    modelAnswer: 'Pembukaan (pendahuluan), isi pidato, dan penutup.',
                    keywords: [
                        ['pembukaan', 1],
                        ['isi', 1],
                        ['penutup', 1],
                    ],
                    minRatio: 0.65,
                ),
                $this->essay(
                    body: '<p>Mengapa kita harus menuliskan data diri dengan jujur dan jelas saat mengisi sebuah <strong>formulir</strong>?</p>',
                    explanation: '<p>Data pada formulir dipakai oleh panitia atau lembaga untuk mengenali identitas pendaftar dan menghubungi peserta dengan tepat tanpa kesalahan informasi.</p>',
                    modelAnswer: 'Agar identitas kita jelas, mudah dihubungi, dan tidak terjadi kesalahan data.',
                    keywords: [
                        ['identitas', 1],
                        ['jelas', 1],
                        ['kesalahan', 1],
                    ],
                    minRatio: 0.3,
                ),
            ],
        );
    }

    private function seedMatematika(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 1,
            slug: 'matematika-kelas-1-bilangan-penjumlahan',
            title: 'Bilangan 1-100, Penjumlahan, dan Pengurangan',
            description: 'Latihan Matematika Kelas 1 SD tentang membilang 1 sampai 100, nilai tempat puluhan dan satuan, serta penjumlahan dan pengurangan.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Pada bilangan <strong>47</strong>, angka 4 menempati nilai tempat ...</p>',
                    explanation: '<p>Bilangan 47 terdiri dari 4 puluhan (40) dan 7 satuan (7). Jadi angka 4 menempati nilai tempat <strong>puluhan</strong>.</p>',
                    options: [
                        ['A', 'Satuan', false],
                        ['B', 'Puluhan', true],
                        ['C', 'Ratusan', false],
                        ['D', 'Ribuan', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Hasil dari <strong>14 + 12</strong> adalah ...</p>',
                    explanation: '<p>14 + 12 = (10 + 10) + (4 + 2) = 20 + 6 = <strong>26</strong>.</p>',
                    options: [
                        ['A', '24', false],
                        ['B', '25', false],
                        ['C', '26', true],
                        ['D', '28', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Di dalam keranjang ada <strong>18</strong> buah mangga. Sebanyak <strong>5</strong> mangga diberikan kepada tetangga. Sisa mangga di keranjang ada ...</p>',
                    explanation: '<p>18 - 5 = <strong>13</strong> buah mangga.</p>',
                    options: [
                        ['A', '11 buah', false],
                        ['B', '12 buah', false],
                        ['C', '13 buah', true],
                        ['D', '23 buah', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Urutan bilangan berikut dari yang <strong>terkecil</strong> ke yang terbesar adalah ...</p>',
                    explanation: '<p>Dari bilangan 32, 19, 25, dan 41, urutan dari terkecil ke terbesar adalah <strong>19, 25, 32, 41</strong>.</p>',
                    options: [
                        ['A', '19, 25, 32, 41', true],
                        ['B', '41, 32, 25, 19', false],
                        ['C', '19, 32, 25, 41', false],
                        ['D', '25, 19, 32, 41', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Benda di bawah ini yang permukaannya berbentuk <strong>lingkaran</strong> adalah ...</p>',
                    explanation: '<p><strong>Uang koin</strong> berbentuk lingkaran, sedangkan buku tulis dan papan tulis berbentuk persegi panjang.</p>',
                    options: [
                        ['A', 'Buku tulis', false],
                        ['B', 'Papan tulis', false],
                        ['C', 'Uang koin', true],
                        ['D', 'Penggaris segitiga', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Tono mempunyai <strong>15</strong> kelereng. Kakak memberi Tono <strong>10</strong> kelereng lagi. Berapa jumlah kelereng Tono sekarang?</p>',
                    explanation: '<p>15 + 10 = 25 kelereng.</p>',
                    modelAnswer: '15 + 10 = 25 kelereng.',
                    keywords: [
                        ['25', 1],
                    ],
                    minRatio: 1.0,
                ),
                $this->essay(
                    body: '<p>Tuliskan bentuk penjumlahan puluhan dan satuan dari bilangan <strong>63</strong>!</p>',
                    explanation: '<p>Bilangan 63 terdiri dari 6 puluhan (60) ditambah 3 satuan (3).</p>',
                    modelAnswer: '6 puluhan dan 3 satuan (60 + 3).',
                    keywords: [
                        ['60', 1],
                        ['3', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 2,
            slug: 'matematika-kelas-2-perkalian-pembagian',
            title: 'Bilangan sampai 1.000, Perkalian, dan Pembagian Dasar',
            description: 'Latihan Matematika Kelas 2 SD tentang bilangan ratusan, konsep perkalian dan pembagian dasar, serta pengukuran panjang dan waktu.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Lambang bilangan dari <strong>"tiga ratus lima puluh delapan"</strong> adalah ...</p>',
                    explanation: '<p>3 ratusan = 300, 5 puluhan = 50, dan 8 satuan = 8, sehingga ditulis <strong>358</strong>.</p>',
                    options: [
                        ['A', '385', false],
                        ['B', '358', true],
                        ['C', '538', false],
                        ['D', '3058', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Bentuk perkalian dari penjumlahan berulang <strong>6 + 6 + 6 + 6</strong> adalah ...</p>',
                    explanation: '<p>Angka 6 dijumlahkan sebanyak 4 kali, sehingga bentuk perkaliannya adalah <strong>4 x 6</strong>.</p>',
                    options: [
                        ['A', '4 x 6', true],
                        ['B', '6 x 6', false],
                        ['C', '4 x 4', false],
                        ['D', '3 x 6', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Ibu memiliki <strong>24</strong> kue donat yang dibagikan sama rata ke dalam <strong>4</strong> piring. Banyak donat di setiap piring adalah ...</p>',
                    explanation: '<p>24 dibagi 4 sama dengan <strong>6 kue donat</strong> di setiap piring.</p>',
                    options: [
                        ['A', '4 buah', false],
                        ['B', '5 buah', false],
                        ['C', '6 buah', true],
                        ['D', '8 buah', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Panjang tali pita Ani adalah <strong>2 meter</strong>. Panjang tali tersebut sama dengan ...</p>',
                    explanation: '<p>1 meter = 100 sentimeter (cm). Jadi 2 meter = 2 x 100 cm = <strong>200 cm</strong>.</p>',
                    options: [
                        ['A', '20 cm', false],
                        ['B', '100 cm', false],
                        ['C', '200 cm', true],
                        ['D', '2.000 cm', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Jarum pendek jam menunjuk angka <strong>8</strong> dan jarum panjang menunjuk angka <strong>12</strong>. Jam tersebut menunjukkan pukul ...</p>',
                    explanation: '<p>Jika jarum panjang tepat di angka 12 dan jarum pendek di angka 8, maka pukul <strong>08.00</strong>.</p>',
                    options: [
                        ['A', '08.00', true],
                        ['B', '08.12', false],
                        ['C', '12.08', false],
                        ['D', '06.00', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Hitunglah hasil dari <strong>7 x 5</strong> dengan menuliskan bentuk penjumlahan berulangnya terlebih dahulu!</p>',
                    explanation: '<p>7 x 5 berarti 5 + 5 + 5 + 5 + 5 + 5 + 5 = 35.</p>',
                    modelAnswer: '5 + 5 + 5 + 5 + 5 + 5 + 5 = 35.',
                    keywords: [
                        ['35', 2],
                        ['5', 1],
                    ],
                    minRatio: 0.6,
                ),
                $this->essay(
                    body: '<p>Ayah membawa <strong>30</strong> jeruk untuk dibagikan kepada <strong>5</strong> anak sama banyak. Berapa jeruk yang diterima setiap anak?</p>',
                    explanation: '<p>30 : 5 = 6 jeruk untuk setiap anak.</p>',
                    modelAnswer: '30 : 5 = 6 jeruk.',
                    keywords: [
                        ['6', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 3,
            slug: 'matematika-kelas-3-keliling-data',
            title: 'Bilangan Cacah, Keliling Bangun Datar, dan Data',
            description: 'Latihan Matematika Kelas 3 SD tentang operasi bilangan cacah, menghitung keliling bangun datar, dan membaca tabel data.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Hasil dari <strong>425 + 368</strong> adalah ...</p>',
                    explanation: '<p>Satuan: 5 + 8 = 13 (tulis 3 simpan 1). Puluhan: 1 + 2 + 6 = 9. Ratusan: 4 + 3 = 7. Hasilnya <strong>793</strong>.</p>',
                    options: [
                        ['A', '783', false],
                        ['B', '793', true],
                        ['C', '893', false],
                        ['D', '795', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Sebuah segitiga memiliki panjang sisi masing-masing <strong>7 cm, 8 cm, dan 10 cm</strong>. Keliling segitiga tersebut adalah ...</p>',
                    explanation: '<p>Keliling segitiga adalah jumlah semua panjang sisinya: 7 + 8 + 10 = <strong>25 cm</strong>.</p>',
                    options: [
                        ['A', '15 cm', false],
                        ['B', '24 cm', false],
                        ['C', '25 cm', true],
                        ['D', '30 cm', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Berat sebungkus beras adalah <strong>3 kg</strong>. Jika diubah ke satuan gram, berat beras itu adalah ...</p>',
                    explanation: '<p>1 kilogram (kg) = 1.000 gram. Jadi 3 kg = 3 x 1.000 = <strong>3.000 gram</strong>.</p>',
                    options: [
                        ['A', '300 gram', false],
                        ['B', '3.000 gram', true],
                        ['C', '30 gram', false],
                        ['D', '30.000 gram', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Perhatikan data buah kesukaan siswa Kelas 3:<br>Mangga: 8 siswa, Apel: 12 siswa, Jeruk: 6 siswa, Pisang: 9 siswa.<br>Buah yang paling banyak disukai adalah ...</p>',
                    explanation: '<p>Jumlah pemilih terbanyak adalah 12 siswa yang memilih buah <strong>Apel</strong>.</p>',
                    options: [
                        ['A', 'Mangga', false],
                        ['B', 'Apel', true],
                        ['C', 'Jeruk', false],
                        ['D', 'Pisang', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Sebuah taplak meja berbentuk persegi mempunyai panjang sisi <strong>15 cm</strong>. Keliling taplak meja tersebut adalah ...</p>',
                    explanation: '<p>Keliling persegi = 4 x sisi = 4 x 15 cm = <strong>60 cm</strong>.</p>',
                    options: [
                        ['A', '30 cm', false],
                        ['B', '45 cm', false],
                        ['C', '60 cm', true],
                        ['D', '225 cm', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Lapangan bermain berbentuk persegi panjang memiliki panjang <strong>14 meter</strong> dan lebar <strong>8 meter</strong>. Hitunglah keliling lapangan tersebut!</p>',
                    explanation: '<p>Keliling persegi panjang = 2 x (14 + 8) = 2 x 22 = 44 meter.</p>',
                    modelAnswer: 'Keliling = 2 x (14 + 8) = 44 meter.',
                    keywords: [
                        ['44', 1],
                    ],
                    minRatio: 1.0,
                ),
                $this->essay(
                    body: '<p>Perpustakaan sekolah memiliki <strong>650</strong> buku cerita. Hari ini dipinjam siswa sebanyak <strong>125</strong> buku. Berapa buku cerita yang masih ada di perpustakaan?</p>',
                    explanation: '<p>650 - 125 = 525 buku cerita.</p>',
                    modelAnswer: '650 - 125 = 525 buku cerita.',
                    keywords: [
                        ['525', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 4,
            slug: 'matematika-kelas-4-fpb-kpk',
            title: 'Faktor, Kelipatan, FPB, dan KPK',
            description: 'Latihan Matematika Kelas 4 SD tentang menentukan faktor, kelipatan bilangan, bilangan prima, FPB, dan KPK.',
            durationMinutes: 20,
            sortOrder: 2,
            questions: [
                $this->mc(
                    body: '<p>Semua faktor dari bilangan <strong>12</strong> adalah ...</p>',
                    explanation: '<p>12 habis dibagi oleh <strong>1, 2, 3, 4, 6, dan 12</strong>.</p>',
                    options: [
                        ['A', '1, 2, 3, 4, 6, 12', true],
                        ['B', '1, 2, 4, 6, 12', false],
                        ['C', '2, 3, 4, 6, 12', false],
                        ['D', '1, 3, 4, 8, 12', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Empat bilangan kelipatan <strong>6</strong> yang pertama adalah ...</p>',
                    explanation: '<p>Kelipatan 6 dimulai dari 6 x 1 = 6, 6 x 2 = 12, 6 x 3 = 18, dan 6 x 4 = 24.</p>',
                    options: [
                        ['A', '6, 12, 16, 24', false],
                        ['B', '6, 12, 18, 24', true],
                        ['C', '1, 6, 12, 18', false],
                        ['D', '6, 8, 10, 12', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Di bawah ini yang termasuk <strong>bilangan prima</strong> adalah ...</p>',
                    explanation: '<p>Bilangan prima hanya memiliki dua faktor, yaitu 1 dan dirinya sendiri. Angka <strong>11</strong> hanya habis dibagi 1 dan 11. Angka 9 (habis dibagi 3), 15 (dibagi 3 dan 5), dan 21 (dibagi 3 dan 7) bukan prima.</p>',
                    options: [
                        ['A', '9', false],
                        ['B', '11', true],
                        ['C', '15', false],
                        ['D', '21', false],
                    ],
                ),
                $this->mc(
                    body: '<p>KPK (Kelipatan Persekutuan Terkecil) dari <strong>4</strong> dan <strong>6</strong> adalah ...</p>',
                    explanation: '<p>Kelipatan 4: 4, 8, 12, 16. Kelipatan 6: 6, 12, 18. Kelipatan persekutuan terkecilnya adalah <strong>12</strong>.</p>',
                    options: [
                        ['A', '2', false],
                        ['B', '8', false],
                        ['C', '12', true],
                        ['D', '24', false],
                    ],
                ),
                $this->mc(
                    body: '<p>FPB (Faktor Persekutuan Terbesar) dari <strong>18</strong> dan <strong>24</strong> adalah ...</p>',
                    explanation: '<p>Faktor 18: 1, 2, 3, 6, 9, 18. Faktor 24: 1, 2, 3, 4, 6, 8, 12, 24. Faktor yang sama paling besar adalah <strong>6</strong>.</p>',
                    options: [
                        ['A', '2', false],
                        ['B', '3', false],
                        ['C', '6', true],
                        ['D', '12', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Ani berlatih renang setiap <strong>3 hari</strong> sekali, sedangkan Budi berlatih setiap <strong>4 hari</strong> sekali. Jika hari ini mereka berlatih bersama, berapa hari lagi mereka akan berlatih bersama kembali?</p>',
                    explanation: '<p>Soal ini mencari KPK dari 3 dan 4. Kelipatan 3 (3, 6, 9, 12) dan kelipatan 4 (4, 8, 12). Jadi mereka bertemu lagi dalam 12 hari.</p>',
                    modelAnswer: 'KPK dari 3 dan 4 adalah 12, jadi mereka berlatih bersama lagi dalam 12 hari.',
                    keywords: [
                        ['12', 2],
                        ['kpk', 1],
                    ],
                    minRatio: 0.6,
                ),
                $this->essay(
                    body: '<p>Ibu mempunyai <strong>12</strong> jeruk dan <strong>16</strong> apel yang akan dimasukkan ke dalam kantong dengan jumlah isi sama banyak. Berapa paling banyak kantong yang bisa dibuat Ibu?</p>',
                    explanation: '<p>Soal ini mencari FPB dari 12 dan 16. Faktor 12 (1, 2, 3, 4, 6, 12) dan faktor 16 (1, 2, 4, 8, 16). FPB-nya adalah 4 kantong.</p>',
                    modelAnswer: 'FPB dari 12 dan 16 adalah 4, jadi paling banyak 4 kantong.',
                    keywords: [
                        ['4', 2],
                        ['fpb', 1],
                    ],
                    minRatio: 0.6,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 5,
            slug: 'matematika-kelas-5-pecahan-desimal-volume',
            title: 'Pecahan Campuran, Desimal, Persen, dan Volume',
            description: 'Latihan Matematika Kelas 5 SD tentang operasi pecahan campuran, mengubah ke desimal dan persen, serta volume kubus dan balok.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Bentuk desimal dari pecahan <strong>3/4</strong> adalah ...</p>',
                    explanation: '<p>3 dibagi 4 = 0,75. Bisa juga dikalikan 25/25 menjadi 75/100 = <strong>0,75</strong>.</p>',
                    options: [
                        ['A', '0,25', false],
                        ['B', '0,34', false],
                        ['C', '0,75', true],
                        ['D', '0,85', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Pecahan <strong>2/5</strong> jika diubah menjadi persen adalah ...</p>',
                    explanation: '<p>2/5 x 100% = 200% / 5 = <strong>40%</strong>.</p>',
                    options: [
                        ['A', '20%', false],
                        ['B', '25%', false],
                        ['C', '40%', true],
                        ['D', '50%', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Hasil dari penjumlahan pecahan <strong>1 1/2 + 2 1/4</strong> adalah ...</p>',
                    explanation: '<p>1 + 2 = 3. Lalu 1/2 + 1/4 = 2/4 + 1/4 = 3/4. Jadi hasilnya <strong>3 3/4</strong>.</p>',
                    options: [
                        ['A', '3 2/6', false],
                        ['B', '3 3/4', true],
                        ['C', '3 1/4', false],
                        ['D', '4 1/4', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Sebuah bak mandi berbentuk kubus memiliki panjang rusuk <strong>50 cm</strong>. Volume bak mandi tersebut adalah ...</p>',
                    explanation: '<p>Volume kubus = sisi x sisi x sisi = 50 x 50 x 50 = <strong>125.000 cm3</strong>.</p>',
                    options: [
                        ['A', '2.500 cm3', false],
                        ['B', '15.000 cm3', false],
                        ['C', '125.000 cm3', true],
                        ['D', '250.000 cm3', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Di sebuah kelas terdapat 40 siswa. Sebanyak <strong>25%</strong> siswa mengikuti ekstrakurikuler pramuka. Banyak siswa yang ikut pramuka adalah ...</p>',
                    explanation: '<p>25% dari 40 = (25/100) x 40 = (1/4) x 40 = <strong>10 siswa</strong>.</p>',
                    options: [
                        ['A', '8 siswa', false],
                        ['B', '10 siswa', true],
                        ['C', '15 siswa', false],
                        ['D', '25 siswa', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Sebuah akuarium berbentuk balok memiliki panjang <strong>40 cm</strong>, lebar <strong>20 cm</strong>, dan tinggi <strong>30 cm</strong>. Hitunglah volume akuarium tersebut!</p>',
                    explanation: '<p>Volume balok = panjang x lebar x tinggi = 40 x 20 x 30 = 24.000 cm3.</p>',
                    modelAnswer: 'Volume = 40 x 20 x 30 = 24.000 cm3.',
                    keywords: [
                        ['24', 1],
                    ],
                    minRatio: 1.0,
                ),
                $this->essay(
                    body: '<p>Harga sebuah buku tulis adalah Rp10.000. Jika toko memberikan diskon <strong>20%</strong>, berapa rupiah harga yang harus dibayar?</p>',
                    explanation: '<p>Diskon = 20% x 10.000 = 2.000. Harga bayar = 10.000 - 2.000 = Rp8.000.</p>',
                    modelAnswer: 'Diskon Rp2.000, sehingga harga yang dibayar adalah Rp8.000.',
                    keywords: [
                        ['8', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'matematika',
            gradeNumber: 6,
            slug: 'matematika-kelas-6-rasio-lingkaran-statistika',
            title: 'Bilangan Bulat, Rasio, Lingkaran, dan Mean-Median-Modus',
            description: 'Latihan Matematika Kelas 6 SD tentang operasi bilangan bulat, perbandingan rasio, keliling dan luas lingkaran, serta statistika dasar.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Suhu di puncak gunung pada malam hari adalah <strong>-4 derajat C</strong>. Pada siang hari suhunya naik <strong>11 derajat C</strong>. Suhu pada siang hari adalah ...</p>',
                    explanation: '<p>-4 + 11 = <strong>7 derajat C</strong>.</p>',
                    options: [
                        ['A', '-15 derajat C', false],
                        ['B', '-7 derajat C', false],
                        ['C', '7 derajat C', true],
                        ['D', '15 derajat C', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Perbandingan kelereng Edo dan Beni adalah <strong>3 : 5</strong>. Jika jumlah kelereng Edo <strong>15 butir</strong>, maka kelereng Beni berjumlah ...</p>',
                    explanation: '<p>Kelereng Beni = (5 / 3) x 15 = 5 x 5 = <strong>25 butir</strong>.</p>',
                    options: [
                        ['A', '9 butir', false],
                        ['B', '20 butir', false],
                        ['C', '25 butir', true],
                        ['D', '45 butir', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Sebuah roda sepeda memiliki jari-jari <strong>14 cm</strong> (phi = 22/7). Keliling roda sepeda tersebut adalah ...</p>',
                    explanation: '<p>Keliling lingkaran = 2 x phi x r = 2 x (22/7) x 14 = 2 x 44 = <strong>88 cm</strong>.</p>',
                    options: [
                        ['A', '44 cm', false],
                        ['B', '88 cm', true],
                        ['C', '154 cm', false],
                        ['D', '616 cm', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Nilai ulangan Matematika Raka adalah: <strong>70, 80, 80, 90, 80</strong>. Modus dari data nilai tersebut adalah ...</p>',
                    explanation: '<p>Modus adalah nilai yang paling sering muncul. Nilai <strong>80</strong> muncul paling banyak (3 kali).</p>',
                    options: [
                        ['A', '70', false],
                        ['B', '80', true],
                        ['C', '85', false],
                        ['D', '90', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Luas sebuah lingkaran dengan jari-jari <strong>10 cm</strong> (phi = 3,14) adalah ...</p>',
                    explanation: '<p>Luas lingkaran = phi x r x r = 3,14 x 10 x 10 = <strong>314 cm2</strong>.</p>',
                    options: [
                        ['A', '31,4 cm2', false],
                        ['B', '62,8 cm2', false],
                        ['C', '314 cm2', true],
                        ['D', '628 cm2', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Diketahui data tinggi badan 5 siswa (dalam cm): <strong>140, 145, 138, 142, 135</strong>. Hitunglah nilai rata-rata (mean) dan median dari data tersebut!</p>',
                    explanation: '<p>Mean = (140 + 145 + 138 + 142 + 135) / 5 = 700 / 5 = 140 cm. Setelah diurutkan (135, 138, 140, 142, 145), nilai tengah (median) juga 140 cm.</p>',
                    modelAnswer: 'Mean = 700 : 5 = 140 cm, dan median = 140 cm.',
                    keywords: [
                        ['140', 2],
                        ['mean', 1],
                        ['median', 1],
                    ],
                    minRatio: 0.5,
                ),
                $this->essay(
                    body: '<p>Sebuah taman berbentuk lingkaran berdiameter <strong>14 meter</strong> (phi = 22/7). Hitunglah luas taman tersebut!</p>',
                    explanation: '<p>Diameter 14 meter berarti jari-jarinya r = 7 meter. Luas = (22/7) x 7 x 7 = 154 m2.</p>',
                    modelAnswer: 'Jari-jari = 7 m, jadi luas = 22/7 x 7 x 7 = 154 m2.',
                    keywords: [
                        ['154', 2],
                        ['7', 1],
                    ],
                    minRatio: 0.6,
                ),
            ],
        );
    }

    private function seedPendidikanPancasila(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 1,
            slug: 'pkn-kelas-1-simbol-sila-pancasila',
            title: 'Simbol Sila Pancasila dan Aturan di Rumah',
            description: 'Latihan Pendidikan Pancasila Kelas 1 SD tentang mengenal simbol sila Pancasila dan aturan sederhana di rumah.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Simbol sila pertama Pancasila (Ketuhanan Yang Maha Esa) adalah ...</p>',
                    explanation: '<p>Sila pertama Pancasila bersimbol <strong>Bintang</strong> emas.</p>',
                    options: [
                        ['A', 'Bintang', true],
                        ['B', 'Rantai', false],
                        ['C', 'Pohon Beringin', false],
                        ['D', 'Kepala Banteng', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Bunyi sila kedua Pancasila adalah ...</p>',
                    explanation: '<p>Sila kedua Pancasila berbunyi <strong>Kemanusiaan yang adil dan beradab</strong> dengan simbol rantai.</p>',
                    options: [
                        ['A', 'Ketuhanan Yang Maha Esa', false],
                        ['B', 'Kemanusiaan yang adil dan beradab', true],
                        ['C', 'Persatuan Indonesia', false],
                        ['D', 'Keadilan sosial bagi seluruh rakyat Indonesia', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Contoh perbuatan baik yang menaati aturan di rumah adalah ...</p>',
                    explanation: '<p>Berpamitan kepada orang tua sebelum berangkat sekolah dan merapikan mainan adalah contoh tertib aturan di rumah.</p>',
                    options: [
                        ['A', 'Membiarkan mainan berserakan di ruang tamu', false],
                        ['B', 'Berpamitan kepada orang tua sebelum berangkat sekolah', true],
                        ['C', 'Menonton televisi sampai larut malam', false],
                        ['D', 'Membantah nasihat ibu', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Simbol sila kelima Pancasila adalah ...</p>',
                    explanation: '<p>Sila kelima Pancasila (Keadilan sosial bagi seluruh rakyat Indonesia) dilambangkan dengan <strong>Padi dan Kapas</strong>.</p>',
                    options: [
                        ['A', 'Pohon Beringin', false],
                        ['B', 'Kepala Banteng', false],
                        ['C', 'Padi dan Kapas', true],
                        ['D', 'Rantai', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Sebelum makan bersama keluarga, sikap yang sesuai dengan sila pertama Pancasila adalah ...</p>',
                    explanation: '<p><strong>Berdoa</strong> sebelum makan adalah wujud rasa syukur kepada Tuhan sesuai sila pertama.</p>',
                    options: [
                        ['A', 'Berebut makanan paling enak', false],
                        ['B', 'Berdoa terlebih dahulu', true],
                        ['C', 'Langsung berlari keluar rumah', false],
                        ['D', 'Berbicara keras saat mulut penuh', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Sebutkan tiga contoh aturan di rumah yang biasa kamu lakukan setiap hari!</p>',
                    explanation: '<p>Contoh aturan di rumah misalnya merapikan tempat tidur, mencuci tangan sebelum makan, berpamitan kepada orang tua, dan belajar tepat waktu.</p>',
                    modelAnswer: 'Merapikan mainan setelah bermain, berpamitan sebelum pergi sekolah, dan berdoa sebelum makan.',
                    keywords: [
                        ['merapikan', 1],
                        ['pamit', 1],
                        ['doa', 1],
                        ['cuci tangan', 1],
                        ['belajar', 1],
                    ],
                    minRatio: 0.2,
                ),
                $this->essay(
                    body: '<p>Apa simbol sila ketiga Pancasila dan bagaimana bunyi silanya?</p>',
                    explanation: '<p>Sila ketiga Pancasila bersimbol Pohon Beringin dan berbunyi Persatuan Indonesia.</p>',
                    modelAnswer: 'Simbolnya Pohon Beringin dan bunyinya Persatuan Indonesia.',
                    keywords: [
                        ['pohon beringin', 1],
                        ['persatuan indonesia', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 2,
            slug: 'pkn-kelas-2-aturan-kerukunan-keluarga',
            title: 'Aturan di Sekolah, Garuda Pancasila, dan Hidup Rukun',
            description: 'Latihan Pendidikan Pancasila Kelas 2 SD tentang lambang Garuda Pancasila, menaati aturan sekolah, dan menjaga kerukunan.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Lambang negara Indonesia adalah ...</p>',
                    explanation: '<p>Lambang negara Republik Indonesia adalah <strong>Garuda Pancasila</strong>.</p>',
                    options: [
                        ['A', 'Harimau Sumatera', false],
                        ['B', 'Garuda Pancasila', true],
                        ['C', 'Bendera Merah Putih', false],
                        ['D', 'Monumen Nasional', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Semboyan bangsa Indonesia yang tertulis pada pita yang dicengkeram burung Garuda adalah ...</p>',
                    explanation: '<p>Pita tersebut bertuliskan <strong>Bhinneka Tunggal Ika</strong> yang artinya berbeda-beda tetapi tetap satu jua.</p>',
                    options: [
                        ['A', 'Tut Wuri Handayani', false],
                        ['B', 'Bhinneka Tunggal Ika', true],
                        ['C', 'Bersatu Kita Teguh', false],
                        ['D', 'Indonesia Raya', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Contoh menaati aturan di sekolah adalah ...</p>',
                    explanation: '<p><strong>Memakai seragam rapi dan datang tepat waktu</strong> menunjukkan sikap disiplin mengikuti tata tertib sekolah.</p>',
                    options: [
                        ['A', 'Membuang sampah di kolong meja', false],
                        ['B', 'Datang tepat waktu dan memakai seragam rapi', true],
                        ['C', 'Mengobrol saat guru sedang menjelaskan', false],
                        ['D', 'Mencoret dinding kelas', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Jika adik meminjam pensilmu tanpa sengaja menjatuhkannya hingga patah, sikap rukun yang baik adalah ...</p>',
                    explanation: '<p>Sikap rukun di keluarga ditunjukkan dengan memaafkan dengan sabar dan tidak bertengkar.</p>',
                    options: [
                        ['A', 'Memarahi adik dengan keras', false],
                        ['B', 'Memaafkan adik dengan sabar', true],
                        ['C', 'Membalas merusak mainan adik', false],
                        ['D', 'Menangis seharian', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Sila keempat Pancasila dilambangkan dengan gambar ...</p>',
                    explanation: '<p>Sila keempat Pancasila (Kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan/perwakilan) bersimbol <strong>Kepala Banteng</strong>.</p>',
                    options: [
                        ['A', 'Kepala Banteng', true],
                        ['B', 'Rantai Emas', false],
                        ['C', 'Pohon Beringin', false],
                        ['D', 'Padi dan Kapas', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Jelaskan arti dari semboyan <strong>Bhinneka Tunggal Ika</strong>!</p>',
                    explanation: '<p>Bhinneka Tunggal Ika artinya walaupun berbeda-beda (suku, bahasa, budaya, dan agama), tetapi tetap satu kesatuan bangsa Indonesia.</p>',
                    modelAnswer: 'Berbeda-beda tetapi tetap satu jua.',
                    keywords: [
                        ['berbeda', 1],
                        ['tetap satu', 1],
                    ],
                    minRatio: 1.0,
                ),
                $this->essay(
                    body: '<p>Mengapa semua siswa harus melaksanakan tugas piket kelas secara bersama-sama?</p>',
                    explanation: '<p>Bekerja sama saat piket membuat pekerjaan cepat selesai, lebih ringan, dan menjaga ruang kelas tetap bersih serta nyaman.</p>',
                    modelAnswer: 'Supaya pekerjaan cepat selesai, terasa ringan, dan kelas menjadi bersih.',
                    keywords: [
                        ['cepat selesai', 1],
                        ['ringan', 1],
                        ['bersih', 1],
                    ],
                    minRatio: 0.3,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 3,
            slug: 'pkn-kelas-3-identitas-gotong-royong',
            title: 'Identitas Diri, Keberagaman Budaya, dan Gotong Royong',
            description: 'Latihan Pendidikan Pancasila Kelas 3 SD tentang menghargai keberagaman suku dan budaya serta menerapkan gotong royong.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Di sekolah ada teman yang berasal dari suku Jawa, Sunda, Minang, dan Papua. Sikap kita terhadap perbedaan suku dan bahasa daerah adalah ...</p>',
                    explanation: '<p>Keberagaman adalah kekayaan bangsa. Kita harus saling menghormati dan berteman tanpa membeda-bedakan asal daerah.</p>',
                    options: [
                        ['A', 'Hanya berteman dengan yang satu daerah', false],
                        ['B', 'Saling menghormati dan berteman dengan semua', true],
                        ['C', 'Menertawakan logat bahasa teman', false],
                        ['D', 'Menghindari teman yang berbeda suku', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kegiatan membersihkan selokan dan jalan lingkungan bersama warga kampung disebut ...</p>',
                    explanation: '<p>Bekerja bersama secara sukarela untuk kepentingan umum disebut <strong>gotong royong</strong>.</p>',
                    options: [
                        ['A', 'Perlombaan', false],
                        ['B', 'Gotong royong', true],
                        ['C', 'Musyawarah', false],
                        ['D', 'Pertunjukan', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Berikut ini yang termasuk contoh <strong>aturan tidak tertulis</strong> di masyarakat adalah ...</p>',
                    explanation: '<p>Mengucapkan salam atau permisi saat lewat di depan orang tua adalah aturan sopan santun tidak tertulis, berbeda dengan rambu lalu lintas atau tata tertib tertulis sekolah.</p>',
                    options: [
                        ['A', 'Tata tertib peminjaman buku di perpustakaan', false],
                        ['B', 'Rambu lalu lintas di jalan raya', false],
                        ['C', 'Mengucapkan permisi saat lewat di depan orang yang lebih tua', true],
                        ['D', 'Jadwal pelajaran yang ditempel di kelas', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Saat memperkenalkan identitas diri di depan kelas, informasi yang tepat untuk disebutkan adalah ...</p>',
                    explanation: '<p>Identitas diri dasar meliputi nama lengkap, tempat tinggal atau asal daerah, dan kelas atau sekolah.</p>',
                    options: [
                        ['A', 'Jumlah uang tabungan di rumah', false],
                        ['B', 'Nama lengkap, kelas, dan alamat atau asal daerah', true],
                        ['C', 'Rahasia keluarga', false],
                        ['D', 'Harga sepatu yang dipakai', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Rumah adat Tongkonan berasal dari provinsi ...</p>',
                    explanation: '<p>Rumah adat <strong>Tongkonan</strong> berasal dari Toraja, Sulawesi Selatan.</p>',
                    options: [
                        ['A', 'Jawa Tengah', false],
                        ['B', 'Sumatera Barat', false],
                        ['C', 'Sulawesi Selatan', true],
                        ['D', 'Bali', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Sebutkan dua manfaat dari kegiatan <strong>gotong royong</strong> di lingkungan sekolah atau rumah!</p>',
                    explanation: '<p>Manfaat gotong royong antara lain mempererat kerukunan antarwarga atau teman, mempercepat selesainya pekerjaan, dan meringankan beban tugas.</p>',
                    modelAnswer: 'Pekerjaan cepat selesai dan mempererat persatuan serta kerukunan.',
                    keywords: [
                        ['cepat', 1],
                        ['ringan', 1],
                        ['rukun', 1],
                        ['persatuan', 1],
                    ],
                    minRatio: 0.25,
                ),
                $this->essay(
                    body: '<p>Bagaimana sikapmu jika ada teman baru yang belum lancar berbahasa Indonesia karena terbiasa memakai bahasa daerahnya?</p>',
                    explanation: '<p>Kita tidak boleh mengejeknya, melainkan membantu mengajari dengan ramah dan tetap mengajaknya bermain serta belajar bersama.</p>',
                    modelAnswer: 'Tidak mengejek, tetap berteman dengan ramah, dan membantunya belajar berbahasa Indonesia.',
                    keywords: [
                        ['tidak mengejek', 1],
                        ['membantu', 1],
                        ['ramah', 1],
                        ['berteman', 1],
                    ],
                    minRatio: 0.25,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 4,
            slug: 'pkn-kelas-4-makna-pancasila-musyawarah',
            title: 'Makna Sila Pancasila, Hak dan Kewajiban, serta Musyawarah',
            description: 'Latihan Pendidikan Pancasila Kelas 4 SD tentang makna sila Pancasila, keseimbangan hak dan kewajiban, dan cara bermusyawarah.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Untuk memilih ketua kelas secara adil tanpa paksaan, cara terbaik sesuai sila keempat Pancasila adalah ...</p>',
                    explanation: '<p>Sila keempat mengajarkan penyelesaian masalah bersama lewat <strong>musyawarah untuk mufakat</strong> atau pemungutan suara yang adil.</p>',
                    options: [
                        ['A', 'Menunjuk teman akrab sendiri secara diam-diam', false],
                        ['B', 'Mengadakan musyawarah kelas secara terbuka', true],
                        ['C', 'Memilih siswa yang paling tinggi badannya', false],
                        ['D', 'Membiarkan kelas tanpa ketua', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Salah satu contoh <strong>hak siswa</strong> di sekolah adalah ...</p>',
                    explanation: '<p>Hak adalah sesuatu yang pantas kita terima, seperti mendapat pelajaran dari guru dan memakai fasilitas perpustakaan. Memakai seragam dan piket adalah kewajiban.</p>',
                    options: [
                        ['A', 'Mengikuti upacara bendera setiap Senin', false],
                        ['B', 'Mendapatkan pelajaran dan bimbingan dari guru', true],
                        ['C', 'Menjaga kebersihan halaman sekolah', false],
                        ['D', 'Mengerjakan pekerjaan rumah tepat waktu', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Menjenguk teman yang sedang sakit dan menolong korban bencana alam merupakan pengamalan Pancasila sila ke- ...</p>',
                    explanation: '<p>Sikap peduli dan menolong sesama manusia mencerminkan sila kedua, <strong>Kemanusiaan yang adil dan beradab</strong>.</p>',
                    options: [
                        ['A', 'Satu', false],
                        ['B', 'Dua', true],
                        ['C', 'Tiga', false],
                        ['D', 'Empat', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Pemimpin pemerintahan di tingkat desa dipilih langsung oleh warga dan disebut ...</p>',
                    explanation: '<p>Desa dipimpin oleh <strong>Kepala Desa</strong>, sedangkan kelurahan dipimpin oleh Lurah.</p>',
                    options: [
                        ['A', 'Bupati', false],
                        ['B', 'Camat', false],
                        ['C', 'Kepala Desa', true],
                        ['D', 'Gubernur', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Ketika usul kita tidak terpilih menjadi keputusan dalam musyawarah kelas, sikap yang benar adalah ...</p>',
                    explanation: '<p>Hasil musyawarah adalah keputusan bersama yang wajib diterima dengan lapang dada dan dilaksanakan bersama.</p>',
                    options: [
                        ['A', 'Marah dan keluar dari ruang kelas', false],
                        ['B', 'Menolak ikut menjalankan keputusan', false],
                        ['C', 'Menerima dengan lapang dada dan ikut melaksanakan', true],
                        ['D', 'Mengajak teman lain untuk protes terus', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Jelaskan hubungan antara <strong>hak</strong> dan <strong>kewajiban</strong> dalam kehidupan sehari-hari!</p>',
                    explanation: '<p>Hak dan kewajiban harus dijalankan secara seimbang. Kita melaksanakan kewajiban terlebih dahulu dengan penuh tanggung jawab sebelum menuntut hak kita.</p>',
                    modelAnswer: 'Hak dan kewajiban harus seimbang, kita melaksanakan kewajiban dulu baru menerima hak.',
                    keywords: [
                        ['seimbang', 1],
                        ['kewajiban', 1],
                        ['hak', 1],
                    ],
                    minRatio: 0.6,
                ),
                $this->essay(
                    body: '<p>Tuliskan dua contoh sikap menghargai hasil keputusan <strong>musyawarah</strong> di sekolah!</p>',
                    explanation: '<p>Contoh sikapnya adalah menerima hasil keputusan walau berbeda dari usul sendiri, melaksanakan kesepakatan dengan ikhlas, dan tidak memaksakan kehendak.</p>',
                    modelAnswer: 'Menerima keputusan bersama dengan lapang dada dan ikut melaksanakannya dengan tanggung jawab.',
                    keywords: [
                        ['menerima', 1],
                        ['melaksanakan', 1],
                        ['bersama', 1],
                    ],
                    minRatio: 0.3,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 5,
            slug: 'pkn-kelas-5-norma-hak-kewajiban',
            title: 'Norma di Masyarakat, Bhinneka Tunggal Ika, dan Musyawarah',
            description: 'Latihan Pendidikan Pancasila Kelas 5 SD tentang jenis-jenis norma dalam masyarakat, toleransi beragama, dan sejarah lahirnya Pancasila.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Aturan hidup yang bersumber dari peraturan negara dan memiliki sanksi tegas berupa denda atau penjara disebut ...</p>',
                    explanation: '<p><strong>Norma hukum</strong> dibuat oleh lembaga negara dan sanksinya tegas serta memaksa (seperti denda tilang atau hukuman penjara).</p>',
                    options: [
                        ['A', 'Norma kesopanan', false],
                        ['B', 'Norma kesusilaan', false],
                        ['C', 'Norma agama', false],
                        ['D', 'Norma hukum', true],
                    ],
                ),
                $this->mc(
                    body: '<p>Memakai helm saat naik sepeda motor di jalan raya adalah contoh ketaatan terhadap ...</p>',
                    explanation: '<p>Aturan lalu lintas di jalan raya merupakan bagian dari <strong>norma hukum</strong> yang berlaku bagi semua pengendara.</p>',
                    options: [
                        ['A', 'Norma hukum', true],
                        ['B', 'Norma kesopanan', false],
                        ['C', 'Norma adat istiadat', false],
                        ['D', 'Norma kesusilaan', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Sikap yang paling tepat saat tetangga yang berbeda agama sedang merayakan hari rayanya adalah ...</p>',
                    explanation: '<p>Menghormati tetangga yang beribadah dan merayakan hari besar agamanya merupakan wujud <strong>toleransi</strong> sesuai sila pertama Pancasila.</p>',
                    options: [
                        ['A', 'Memutar musik keras-keras di depan rumahnya', false],
                        ['B', 'Menghormati dan menjaga ketenangan lingkungan', true],
                        ['C', 'Melarang tetangga mengundang tamu', false],
                        ['D', 'Menutup jalan kampung tanpa izin', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Hari lahirnya Pancasila diperingati setiap tanggal ...</p>',
                    explanation: '<p>Pidato Bung Karno mengenai dasar negara Pancasila disampaikan dalam sidang BPUPKI pada tanggal <strong>1 Juni 1945</strong>.</p>',
                    options: [
                        ['A', '17 Agustus', false],
                        ['B', '1 Juni', true],
                        ['C', '28 Oktober', false],
                        ['D', '10 November', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Rasa bersalah di dalam hati setelah berbohong kepada orang tua menunjukkan pelanggaran terhadap ...</p>',
                    explanation: '<p><strong>Norma kesusilaan</strong> bersumber dari suara hati nurani manusia, dengan sanksi berupa rasa bersalah atau menyesal.</p>',
                    options: [
                        ['A', 'Norma kesusilaan', true],
                        ['B', 'Norma hukum', false],
                        ['C', 'Norma kesopanan', false],
                        ['D', 'Norma olahraga', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Sebutkan empat macam <strong>norma</strong> yang berlaku di dalam kehidupan masyarakat Indonesia!</p>',
                    explanation: '<p>Empat norma tersebut adalah norma agama, norma kesusilaan, norma kesopanan, dan norma hukum.</p>',
                    modelAnswer: 'Norma agama, norma kesusilaan, norma kesopanan, dan norma hukum.',
                    keywords: [
                        ['agama', 1],
                        ['kesusilaan', 1],
                        ['kesopanan', 1],
                        ['hukum', 1],
                    ],
                    minRatio: 0.75,
                ),
                $this->essay(
                    body: '<p>Berikan dua contoh perilaku yang menunjukkan sikap <strong>hemat dan peduli lingkungan</strong> sebagai pengamalan sila kelima Pancasila!</p>',
                    explanation: '<p>Menutup keran air setelah dipakai, mematikan lampu di siang hari, tidak jajan berlebihan, dan menabung adalah wujud hidup hemat dan adil terhadap sumber daya.</p>',
                    modelAnswer: 'Mematikan lampu saat siang hari, menutup keran air setelah dipakai, dan gemar menabung.',
                    keywords: [
                        ['lampu', 1],
                        ['air', 1],
                        ['menabung', 1],
                        ['sampah', 1],
                    ],
                    minRatio: 0.25,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pkn',
            gradeNumber: 6,
            slug: 'pkn-kelas-6-nilai-pancasila-nkri',
            title: 'Penerapan Nilai Pancasila, Persatuan NKRI, dan Bela Negara',
            description: 'Latihan Pendidikan Pancasila Kelas 6 SD tentang penerapan Pancasila secara utuh, menjaga persatuan NKRI, dan bela negara bagi pelajar.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Kelima sila Pancasila saling berkaitan dan tidak dapat dipisahkan karena merupakan satu kesatuan yang utuh. Sikap memperlakukan semua teman secara adil tanpa membedakan latar belakang adalah cerminan sila kedua dan ke- ...</p>',
                    explanation: '<p>Bersikap adil kepada sesama manusia mencerminkan sila kedua (Kemanusiaan yang adil dan beradab) serta sila kelima (<strong>Keadilan sosial bagi seluruh rakyat Indonesia</strong>).</p>',
                    options: [
                        ['A', 'Satu', false],
                        ['B', 'Tiga', false],
                        ['C', 'Empat', false],
                        ['D', 'Lima', true],
                    ],
                ),
                $this->mc(
                    body: '<p>Bentuk negara Indonesia sebagaimana tercantum dalam Pasal 1 ayat (1) UUD NRI Tahun 1945 adalah ...</p>',
                    explanation: '<p>Pasal 1 ayat (1) UUD NRI 1945 berbunyi: Negara Indonesia ialah <strong>Negara Kesatuan, yang berbentuk Republik</strong>.</p>',
                    options: [
                        ['A', 'Negara Serikat berbentuk Kerajaan', false],
                        ['B', 'Negara Kesatuan berbentuk Republik', true],
                        ['C', 'Negara Bagian berbentuk Federasi', false],
                        ['D', 'Negara Kesatuan berbentuk Monarki', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Bagi seorang pelajar SD, cara nyata melakukan <strong>bela negara</strong> adalah ...</p>',
                    explanation: '<p>Pelajar membela dan membangun bangsa dengan belajar sungguh-sungguh, menaati aturan, dan mencintai budaya serta produk dalam negeri.</p>',
                    options: [
                        ['A', 'Ikut berperang membawa senjata', false],
                        ['B', 'Belajar sungguh-sungguh dan mencintai produk dalam negeri', true],
                        ['C', 'Bermain gim sepanjang hari', false],
                        ['D', 'Menolak belajar bahasa daerah', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Mengutamakan kepentingan umum di atas kepentingan pribadi saat kerja bakti membangun pos ronda adalah wujud dari nilai ...</p>',
                    explanation: '<p>Mendahulukan kepentingan bersama demi keutuhan masyarakat mencerminkan semangat <strong>persatuan dan gotong royong</strong> (sila ketiga Pancasila).</p>',
                    options: [
                        ['A', 'Persatuan dan gotong royong', true],
                        ['B', 'Persaingan bebas', false],
                        ['C', 'Sikap mementingkan diri sendiri', false],
                        ['D', 'Kemewahan hidup', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Salah satu contoh perilaku cinta tanah air dan menghargai warisan budaya bangsa adalah ...</p>',
                    explanation: '<p>Memakai batik atau mempelajari tarian tradisional daerah ikut melestarikan budaya Indonesia agar tidak punah.</p>',
                    options: [
                        ['A', 'Malu memakai baju batik saat acara sekolah', false],
                        ['B', 'Bangga memakai batik dan mempelajari kesenian daerah', true],
                        ['C', 'Menganggap budaya luar negeri selalu lebih baik', false],
                        ['D', 'Merusak benda bersejarah di museum', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Mengapa menjaga <strong>persatuan dan kesatuan</strong> sangat penting bagi bangsa Indonesia yang memiliki ribuan pulau dan ratusan suku?</p>',
                    explanation: '<p>Tanpa persatuan, perbedaan mudah memicu perpecahan. Dengan bersatu, bangsa Indonesia menjadi kuat, damai, dan mampu membangun negara bersama.</p>',
                    modelAnswer: 'Agar tidak terjadi perpecahan di tengah keberagaman sehingga negara tetap aman, damai, dan kuat.',
                    keywords: [
                        ['perpecahan', 1],
                        ['damai', 1],
                        ['aman', 1],
                        ['kuat', 1],
                    ],
                    minRatio: 0.25,
                ),
                $this->essay(
                    body: '<p>Tuliskan dua contoh tindakan nyata yang dapat kamu lakukan untuk menjaga nama baik sekolah dan bangsa Indonesia!</p>',
                    explanation: '<p>Pelajar bisa berprestasi dalam bidang akademik atau olahraga, bersikap jujur, disiplin, sopan di media sosial maupun kehidupan nyata, serta menjaga lingkungan.</p>',
                    modelAnswer: 'Rajin belajar hingga berprestasi, bersikap jujur dan disiplin, serta menjaga kelestarian lingkungan.',
                    keywords: [
                        ['belajar', 1],
                        ['prestasi', 1],
                        ['jujur', 1],
                        ['disiplin', 1],
                    ],
                    minRatio: 0.25,
                ),
            ],
        );
    }

    private function seedBahasaInggris(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 1,
            slug: 'bahasa-inggris-kelas-1-greetings-colors',
            title: 'Greetings, Numbers 1-10, Colors, and Classroom',
            description: 'Latihan Bahasa Inggris Kelas 1 SD (My Next Words) tentang sapaan, angka 1 sampai 10, warna, dan benda di dalam kelas.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Saat bertemu ibu guru di pagi hari, sapaan bahasa Inggris yang tepat adalah ...</p>',
                    explanation: '<p><strong>Good morning</strong> artinya selamat pagi. Good afternoon untuk siang/sore, dan Good night untuk ucapan selamat tidur di malam hari.</p>',
                    options: [
                        ['A', 'Good night', false],
                        ['B', 'Good morning', true],
                        ['C', 'Goodbye', false],
                        ['D', 'Good afternoon', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Angka <strong>7</strong> dalam bahasa Inggris disebut ...</p>',
                    explanation: '<p>Urutan angka 5 sampai 8 dalam bahasa Inggris: five (5), six (6), <strong>seven (7)</strong>, eight (8).</p>',
                    options: [
                        ['A', 'Five', false],
                        ['B', 'Six', false],
                        ['C', 'Seven', true],
                        ['D', 'Eight', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Daun di taman umumnya berwarna hijau. Warna hijau dalam bahasa Inggris adalah ...</p>',
                    explanation: '<p>Red = merah, Blue = biru, Yellow = kuning, dan <strong>Green</strong> = hijau.</p>',
                    options: [
                        ['A', 'Red', false],
                        ['B', 'Blue', false],
                        ['C', 'Yellow', false],
                        ['D', 'Green', true],
                    ],
                ),
                $this->mc(
                    body: '<p>Benda di dalam tas sekolah yang bernama <strong>"pencil"</strong> dalam bahasa Indonesia adalah ...</p>',
                    explanation: '<p><strong>Pencil</strong> artinya pensil. Book artinya buku, bag artinya tas, dan ruler artinya penggaris.</p>',
                    options: [
                        ['A', 'Pensil', true],
                        ['B', 'Buku', false],
                        ['C', 'Penghapus', false],
                        ['D', 'Penggaris', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Jika teman bertanya: <em>"How are you?"</em>, jawaban yang tepat adalah ...</p>',
                    explanation: '<p>"How are you?" menanyakan kabar (Apa kabarmu?). Jawaban yang sopan adalah <strong>I am fine, thank you</strong> (Saya baik, terima kasih).</p>',
                    options: [
                        ['A', 'My name is Budi.', false],
                        ['B', 'I am fine, thank you.', true],
                        ['C', 'I have two books.', false],
                        ['D', 'It is blue.', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Tuliskan arti tiga warna berikut dalam bahasa Indonesia: <strong>red</strong>, <strong>blue</strong>, dan <strong>yellow</strong>!</p>',
                    explanation: '<p>Red berarti merah, blue berarti biru, dan yellow berarti kuning.</p>',
                    modelAnswer: 'red = merah, blue = biru, yellow = kuning.',
                    keywords: [
                        ['merah', 1],
                        ['biru', 1],
                        ['kuning', 1],
                    ],
                    minRatio: 1.0,
                ),
                $this->essay(
                    body: '<p>Terjemahkan frasa berikut ke dalam bahasa Inggris: <strong>"tiga buku"</strong>!</p>',
                    explanation: '<p>Tiga = three, buku (jamak lebih dari satu) = books. Jadi "three books" (atau "three book").</p>',
                    modelAnswer: 'three books',
                    keywords: [
                        ['three', 1],
                        ['book', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 2,
            slug: 'bahasa-inggris-kelas-2-likes-prepositions',
            title: 'Likes, Dislikes, Family, and Prepositions',
            description: 'Latihan Bahasa Inggris Kelas 2 SD (My Next Words) tentang mengungkapkan suka/tidak suka, anggota keluarga, dan kata depan tempat.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Lengkapilah kalimat berikut:<br><em>"Siti likes bananas, but she ... oranges."</em> (Siti tidak suka jeruk)</p>',
                    explanation: '<p>Untuk subjek tunggal <strong>she</strong> pada kalimat negatif sederhana, kita memakai <strong>does not like</strong>.</p>',
                    options: [
                        ['A', 'do not like', false],
                        ['B', 'does not like', true],
                        ['C', 'is not like', false],
                        ['D', 'likes not', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kata bahasa Inggris untuk <strong>"ayah"</strong> dan <strong>"ibu"</strong> adalah ...</p>',
                    explanation: '<p><strong>Father</strong> artinya ayah dan <strong>mother</strong> artinya ibu. Brother = saudara laki-laki, sister = saudara perempuan.</p>',
                    options: [
                        ['A', 'Brother and sister', false],
                        ['B', 'Uncle and aunt', false],
                        ['C', 'Father and mother', true],
                        ['D', 'Grandfather and grandmother', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kucing sedang tidur di bawah meja. Dalam bahasa Inggris, kata depan yang berarti <strong>"di bawah"</strong> adalah ...</p>',
                    explanation: '<p>In = di dalam, On = di atas (menempel), dan <strong>Under</strong> = di bawah.</p>',
                    options: [
                        ['A', 'In', false],
                        ['B', 'On', false],
                        ['C', 'Under', true],
                        ['D', 'Behind', false],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"The pencil is ... the pencil case."</em> (Pensil itu ada di dalam tempat pensil). Kata yang tepat adalah ...</p>',
                    explanation: '<p>Karena pensil berada di dalam wadah tertutup, kata depan yang benar adalah <strong>in</strong>.</p>',
                    options: [
                        ['A', 'in', true],
                        ['B', 'on', false],
                        ['C', 'under', false],
                        ['D', 'between', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Arti dari kalimat <em>"I like watermelon"</em> adalah ...</p>',
                    explanation: '<p><strong>Watermelon</strong> artinya buah semangka. Jadi artinya: Saya suka semangka.</p>',
                    options: [
                        ['A', 'Saya tidak suka nanas', false],
                        ['B', 'Saya suka semangka', true],
                        ['C', 'Dia suka mangga', false],
                        ['D', 'Kamu suka apel', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Susunlah kata berikut menjadi kalimat yang benar: <strong>on - The book - the table - is</strong>.</p>',
                    explanation: '<p>Urutan yang benar adalah Subjek + to be + preposisi + benda: The book is on the table (Buku itu ada di atas meja).</p>',
                    modelAnswer: 'The book is on the table.',
                    keywords: [
                        ['the book', 1],
                        ['is', 1],
                        ['on', 1],
                        ['the table', 1],
                    ],
                    minRatio: 1.0,
                ),
                $this->essay(
                    body: '<p>Sebutkan nama tiga anggota keluarga dalam bahasa Inggris beserta artinya!</p>',
                    explanation: '<p>Contoh anggota keluarga: father (ayah), mother (ibu), brother (saudara laki-laki), sister (saudara perempuan).</p>',
                    modelAnswer: 'father (ayah), mother (ibu), sister (saudara perempuan).',
                    keywords: [
                        ['father', 1],
                        ['mother', 1],
                        ['brother', 1],
                        ['sister', 1],
                    ],
                    minRatio: 0.5,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 3,
            slug: 'bahasa-inggris-kelas-3-food-time-school',
            title: 'Food, Telling Time, Days, and School Rooms',
            description: 'Latihan Bahasa Inggris Kelas 3 SD (My Next Words) tentang makanan, membaca jam, nama hari, dan ruangan di sekolah.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p>Makanan favorit Ani adalah <strong>nasi goreng</strong>. Dalam bahasa Inggris, nasi goreng adalah ...</p>',
                    explanation: '<p><strong>Fried rice</strong> artinya nasi goreng. Fried chicken = ayam goreng, noodle = mi, bread = roti.</p>',
                    options: [
                        ['A', 'Fried chicken', false],
                        ['B', 'Fried rice', true],
                        ['C', 'Noodle', false],
                        ['D', 'Bread', false],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"It is seven o\'clock."</em> Kalimat tersebut menunjukkan pukul ...</p>',
                    explanation: '<p>Seven = 7 dan o\'clock dipakai untuk jam tepat, jadi artinya <strong>pukul 07.00</strong>.</p>',
                    options: [
                        ['A', '06.00', false],
                        ['B', '07.00', true],
                        ['C', '07.30', false],
                        ['D', '11.00', false],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"Today is Monday. Tomorrow is ..."</em> (Hari ini Senin. Besok adalah ...)</p>',
                    explanation: '<p>Setelah Monday (Senin) adalah <strong>Tuesday</strong> (Selasa).</p>',
                    options: [
                        ['A', 'Sunday', false],
                        ['B', 'Tuesday', true],
                        ['C', 'Wednesday', false],
                        ['D', 'Friday', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Siswa membaca dan meminjam buku di ruang perpustakaan sekolah. Perpustakaan dalam bahasa Inggris adalah ...</p>',
                    explanation: '<p><strong>Library</strong> artinya perpustakaan. Canteen = kantin, schoolyard = halaman sekolah, toilet = kamar mandi.</p>',
                    options: [
                        ['A', 'Canteen', false],
                        ['B', 'Classroom', false],
                        ['C', 'Library', true],
                        ['D', 'Office', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Pukul <strong>08.30</strong> dalam bahasa Inggris dapat diucapkan ...</p>',
                    explanation: '<p>Setengah jam lewat pukul 8 (08.30) disebut <strong>half past eight</strong>.</p>',
                    options: [
                        ['A', 'eight o\'clock', false],
                        ['B', 'half past eight', true],
                        ['C', 'half past nine', false],
                        ['D', 'a quarter past eight', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Tuliskan nama tiga hari pertama dalam seminggu (Senin, Selasa, Rabu) menggunakan bahasa Inggris!</p>',
                    explanation: '<p>Senin = Monday, Selasa = Tuesday, dan Rabu = Wednesday.</p>',
                    modelAnswer: 'Monday, Tuesday, and Wednesday.',
                    keywords: [
                        ['monday', 1],
                        ['tuesday', 1],
                        ['wednesday', 1],
                    ],
                    minRatio: 1.0,
                ),
                $this->essay(
                    body: '<p>Terjemahkan kalimat ini ke dalam bahasa Indonesia: <em>"We eat lunch in the canteen at twelve o\'clock."</em></p>',
                    explanation: '<p>We = kami/kita, eat lunch = makan siang, in the canteen = di kantin, at twelve o\'clock = pada pukul dua belas.</p>',
                    modelAnswer: 'Kami makan siang di kantin pada pukul dua belas.',
                    keywords: [
                        ['makan siang', 1],
                        ['kantin', 1],
                        ['dua belas', 1],
                        ['12', 1],
                    ],
                    minRatio: 0.5,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 4,
            slug: 'bahasa-inggris-kelas-4-present-continuous-routines',
            title: 'Present Continuous, Numbers 50-100, and Daily Routines',
            description: 'Latihan Bahasa Inggris Kelas 4 SD (My Next Words) tentang kalimat Present Continuous (sedang berlangsung), angka 50-100, dan kegiatan harian.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p><em>"Look! Made ... a book in the library right now."</em> (Made sedang membaca buku)</p>',
                    explanation: '<p>Kegiatan yang sedang berlangsung sekarang memakai pola <strong>is/am/are + Verb-ing</strong>. Karena subjeknya Made (tunggal), kita pakai <strong>is reading</strong>.</p>',
                    options: [
                        ['A', 'read', false],
                        ['B', 'reads', false],
                        ['C', 'is reading', true],
                        ['D', 'are reading', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Bilangan <strong>85</strong> dalam bahasa Inggris ditulis ...</p>',
                    explanation: '<p>80 = eighty dan 5 = five, sehingga 85 adalah <strong>eighty-five</strong>.</p>',
                    options: [
                        ['A', 'fifty-eight', false],
                        ['B', 'eighty-five', true],
                        ['C', 'eighteen-five', false],
                        ['D', 'seventy-five', false],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"The students ... football in the schoolyard."</em> Kata kerja yang tepat untuk kalimat Present Continuous adalah ...</p>',
                    explanation: '<p>"The students" adalah subjek jamak (lebih dari satu orang), jadi kata bantunya adalah <strong>are</strong> diikuti <strong>playing</strong>.</p>',
                    options: [
                        ['A', 'is playing', false],
                        ['B', 'am playing', false],
                        ['C', 'are playing', true],
                        ['D', 'plays', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Kegiatan sehari-hari di pagi hari <strong>"mandi"</strong> dalam bahasa Inggris adalah ...</p>',
                    explanation: '<p>Wake up = bangun tidur, <strong>take a bath</strong> = mandi, brush teeth = menggosok gigi, have breakfast = sarapan.</p>',
                    options: [
                        ['A', 'wake up', false],
                        ['B', 'take a bath', true],
                        ['C', 'go to sleep', false],
                        ['D', 'watch television', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Hasil dari <strong>fifty + twenty-five</strong> adalah ...</p>',
                    explanation: '<p>Fifty (50) + twenty-five (25) = 75, yaitu <strong>seventy-five</strong>.</p>',
                    options: [
                        ['A', 'sixty-five', false],
                        ['B', 'seventy', false],
                        ['C', 'seventy-five', true],
                        ['D', 'ninety-five', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Ubahlah kalimat ini menjadi bentuk <strong>Present Continuous</strong> (sedang berlangsung): <em>"Mother cooks rice in the kitchen."</em></p>',
                    explanation: '<p>Subjek Mother tunggal memakai is + cooking: Mother is cooking rice in the kitchen.</p>',
                    modelAnswer: 'Mother is cooking rice in the kitchen.',
                    keywords: [
                        ['mother', 1],
                        ['is cooking', 2],
                        ['kitchen', 1],
                    ],
                    minRatio: 0.75,
                ),
                $this->essay(
                    body: '<p>Tuliskan dua kegiatan rutin pagi hari (daily routines) dalam bahasa Inggris beserta artinya!</p>',
                    explanation: '<p>Contoh kegiatan pagi hari: wake up (bangun tidur), take a bath (mandi), have breakfast (sarapan), dan go to school (pergi ke sekolah).</p>',
                    modelAnswer: 'wake up (bangun tidur) dan have breakfast (sarapan).',
                    keywords: [
                        ['wake up', 1],
                        ['bath', 1],
                        ['breakfast', 1],
                        ['school', 1],
                    ],
                    minRatio: 0.5,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 5,
            slug: 'bahasa-inggris-kelas-5-tastes-prices-comparative',
            title: 'Tastes, Prices, Clothes, and Comparative Adjectives',
            description: 'Latihan Bahasa Inggris Kelas 5 SD (My Next Words) tentang rasa makanan, harga barang, pakaian, dan kata sifat perbandingan.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p><em>"Lemon juice tastes ... because it has no sugar."</em> Rasa asam pada lemon dalam bahasa Inggris adalah ...</p>',
                    explanation: '<p>Sweet = manis, salty = asin, spicy = pedas, dan <strong>sour</strong> = asam.</p>',
                    options: [
                        ['A', 'sweet', false],
                        ['B', 'salty', false],
                        ['C', 'sour', true],
                        ['D', 'spicy', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Jika ingin menanyakan harga sepasang sepatu di toko, kalimat yang tepat adalah ...</p>',
                    explanation: '<p>Ungkapan untuk menanyakan harga adalah <strong>How much is/are ...?</strong>. Karena sepatu berpasangan (shoes), dipakai "How much are these shoes?".</p>',
                    options: [
                        ['A', 'How many are these shoes?', false],
                        ['B', 'How much are these shoes?', true],
                        ['C', 'What color are these shoes?', false],
                        ['D', 'Where are these shoes?', false],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"A ruler is Rp3.000 and a pencil case is Rp15.000. So, the ruler is ... than the pencil case."</em></p>',
                    explanation: '<p>Penggaris lebih murah daripada tempat pensil. Kata sifat "murah" (cheap) dalam bentuk perbandingan menjadi <strong>cheaper</strong>.</p>',
                    options: [
                        ['A', 'cheaper', true],
                        ['B', 'more cheap', false],
                        ['C', 'expensive', false],
                        ['D', 'tallest', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Bima memakai <strong>"uniform"</strong> setiap hari Senin. Arti kata uniform adalah ...</p>',
                    explanation: '<p><strong>Uniform</strong> artinya seragam. Hat = topi, jacket = jaket, trousers = celana panjang.</p>',
                    options: [
                        ['A', 'Jaket', false],
                        ['B', 'Topi', false],
                        ['C', 'Seragam', true],
                        ['D', 'Kaus kaki', false],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"A giraffe is ... than a goat."</em> Kata perbandingan yang tepat untuk "lebih tinggi" adalah ...</p>',
                    explanation: '<p>Tall (1 suku kata) ditambah akhiran -er menjadi <strong>taller</strong> (lebih tinggi).</p>',
                    options: [
                        ['A', 'tall', false],
                        ['B', 'taller', true],
                        ['C', 'more tall', false],
                        ['D', 'tallest', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Tuliskan harga <strong>Rp25.000</strong> menggunakan kata-kata bahasa Inggris yang tepat!</p>',
                    explanation: '<p>25.000 adalah twenty-five thousand, jadi Rp25.000 ditulis twenty-five thousand rupiahs.</p>',
                    modelAnswer: 'twenty-five thousand rupiahs',
                    keywords: [
                        ['twenty', 1],
                        ['five', 1],
                        ['thousand', 1],
                    ],
                    minRatio: 1.0,
                ),
                $this->essay(
                    body: '<p>Buatlah satu kalimat perbandingan (comparative sentence) menggunakan kata <strong>"bigger"</strong> atau <strong>"faster"</strong>!</p>',
                    explanation: '<p>Pola kalimat perbandingan adalah A + is + adjective-er + than + B, misalnya: An elephant is bigger than a cat.</p>',
                    modelAnswer: 'An elephant is bigger than a cat.',
                    keywords: [
                        ['than', 1],
                        ['is', 1],
                    ],
                    minRatio: 1.0,
                ),
            ],
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-inggris',
            gradeNumber: 6,
            slug: 'bahasa-inggris-kelas-6-simple-past-holiday',
            title: 'Simple Past Tense and Holiday Stories',
            description: 'Latihan Bahasa Inggris Kelas 6 SD (My Next Words) tentang Simple Past Tense, kata kerja bentuk lampau, dan menceritakan pengalaman liburan.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    body: '<p><em>"Last Sunday, my family and I ... to the beach together."</em> Kata kerja lampau untuk "pergi" adalah ...</p>',
                    explanation: '<p>Bentuk lampau (Verb 2) dari kata "go" adalah <strong>went</strong>. Tanda waktunya adalah "Last Sunday" (Minggu lalu).</p>',
                    options: [
                        ['A', 'go', false],
                        ['B', 'goes', false],
                        ['C', 'went', true],
                        ['D', 'going', false],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"Dina ... her grandmother in Yogyakarta two days ago."</em></p>',
                    explanation: '<p>Visit adalah kata kerja beraturan (regular verb), sehingga bentuk lampaunya ditambah -ed menjadi <strong>visited</strong>.</p>',
                    options: [
                        ['A', 'visit', false],
                        ['B', 'visited', true],
                        ['C', 'visiting', false],
                        ['D', 'visits', false],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"... you watch the football match on television last night?"</em></p>',
                    explanation: '<p>Untuk kalimat tanya bentuk lampau (Simple Past Tense) dengan kata kerja utama "watch", digunakan kata bantu <strong>Did</strong>.</p>',
                    options: [
                        ['A', 'Do', false],
                        ['B', 'Does', false],
                        ['C', 'Are', false],
                        ['D', 'Did', true],
                    ],
                ),
                $this->mc(
                    body: '<p><em>"I ... very happy during the school holiday last month."</em></p>',
                    explanation: '<p>Subjek "I" dalam bentuk lampau tanpa kata kerja aksi (diikuti kata sifat "happy") memakai to be lampau <strong>was</strong>.</p>',
                    options: [
                        ['A', 'am', false],
                        ['B', 'was', true],
                        ['C', 'were', false],
                        ['D', 'are', false],
                    ],
                ),
                $this->mc(
                    body: '<p>Bentuk lampau (Verb 2) dari kata kerja <strong>"eat"</strong> (makan) dan <strong>"drink"</strong> (minum) secara berurutan adalah ...</p>',
                    explanation: '<p>Eat dan drink adalah kata kerja tidak beraturan: eat menjadi <strong>ate</strong>, sedangkan drink menjadi <strong>drank</strong>.</p>',
                    options: [
                        ['A', 'eated and drinked', false],
                        ['B', 'ate and drank', true],
                        ['C', 'eaten and drunk', false],
                        ['D', 'eating and drinking', false],
                    ],
                ),
                $this->essay(
                    body: '<p>Ubahlah kalimat berikut ke dalam bentuk <strong>Simple Past Tense</strong> menggunakan keterangan waktu <strong>"yesterday"</strong>: <em>"Budi plays badminton with his friends."</em></p>',
                    explanation: '<p>Kata kerja "plays" diubah menjadi Verb 2 "played", lalu tambahkan "yesterday": Budi played badminton with his friends yesterday.</p>',
                    modelAnswer: 'Budi played badminton with his friends yesterday.',
                    keywords: [
                        ['budi', 1],
                        ['played', 2],
                        ['yesterday', 1],
                    ],
                    minRatio: 0.75,
                ),
                $this->essay(
                    body: '<p>Tuliskan dua kalimat pendek dalam bahasa Inggris tentang kegiatanmu saat liburan lalu menggunakan <strong>Simple Past Tense</strong>!</p>',
                    explanation: '<p>Gunakan kata kerja bentuk kedua (Verb 2) seperti went, visited, ate, saw, atau was/were untuk menceritakan kejadian yang sudah berlalu.</p>',
                    modelAnswer: 'Last holiday I went to Bali. I visited the beach and swam in the sea.',
                    keywords: [
                        ['went', 1],
                        ['visited', 1],
                        ['ate', 1],
                        ['played', 1],
                        ['was', 1],
                        ['swam', 1],
                    ],
                    minRatio: 0.15,
                ),
            ],
        );
    }

    /**
     * @param  array<int, array{0: string, 1: string, 2: bool}>  $options
     * @return array<string, mixed>
     */
    private function mc(string $body, string $explanation, array $options, int $points = 10): array
    {
        return [
            'type' => QuestionType::MultipleChoice,
            'body' => $body,
            'points' => $points,
            'explanation' => $explanation,
            'options' => array_map(
                static fn (array $option): array => [
                    'label' => $option[0],
                    'body' => $option[1],
                    'is_correct' => $option[2],
                ],
                $options,
            ),
        ];
    }

    /**
     * @param  array<int, array{0: string, 1?: int}>  $keywords
     * @return array<string, mixed>
     */
    private function essay(
        string $body,
        string $explanation,
        string $modelAnswer,
        array $keywords,
        float $minRatio = 0.5,
        int $points = 25,
    ): array {
        return [
            'type' => QuestionType::Essay,
            'body' => $body,
            'points' => $points,
            'explanation' => $explanation,
            'essay_key' => [
                'model_answer' => $modelAnswer,
                'keywords' => array_map(
                    static fn (array $item): array => [
                        'keyword' => $item[0],
                        'weight' => $item[1] ?? 1,
                    ],
                    $keywords,
                ),
                'min_keyword_ratio' => $minRatio,
            ],
        ];
    }
}
