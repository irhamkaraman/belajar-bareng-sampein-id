<?php

namespace Database\Seeders\BankSoal;

use App\Enums\QuestionType;
use Illuminate\Database\Seeder;

class IpasTechKaryaBankSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedIpas();
        $this->seedInformatika();
        $this->seedKodingAi();
        $this->seedPjok();
        $this->seedSeniBudaya();
        $this->seedPrakarya();
    }

    /**
     * @param  array<int, array<string, mixed>>  $questions
     */
    private function seedSet(
        string $subjectSlug,
        int $gradeNumber,
        string $slug,
        string $title,
        string $description,
        ?int $durationMinutes,
        int $sortOrder,
        array $questions,
    ): void {
        ExamSetSeederHelper::seed(
            $subjectSlug,
            $gradeNumber,
            $slug,
            $title,
            $description,
            $durationMinutes,
            $sortOrder,
            $questions,
        );
    }

    /**
     * @param  array<int, string>  $choices
     * @return array<string, mixed>
     */
    private function mc(
        string $body,
        array $choices,
        int $correctIndex,
        string $explanation,
        int $points = 10,
    ): array {
        $labels = ['A', 'B', 'C', 'D'];
        $options = [];

        foreach ($choices as $index => $text) {
            $options[] = [
                'label' => $labels[$index],
                'body' => $text,
                'is_correct' => $index === $correctIndex,
            ];
        }

        return [
            'type' => QuestionType::MultipleChoice,
            'body' => $this->wrapParagraph($body),
            'points' => $points,
            'explanation' => $this->wrapParagraph($explanation),
            'options' => $options,
        ];
    }

    /**
     * @param  array<int, array{keyword: string, weight?: int}>  $keywords
     * @return array<string, mixed>
     */
    private function essay(
        string $body,
        string $modelAnswer,
        array $keywords,
        float $minKeywordRatio,
        string $explanation,
        int $points = 25,
    ): array {
        $normalizedKeywords = [];

        foreach ($keywords as $item) {
            $normalizedKeywords[] = [
                'keyword' => $item['keyword'],
                'weight' => $item['weight'] ?? 1,
            ];
        }

        return [
            'type' => QuestionType::Essay,
            'body' => $this->wrapParagraph($body),
            'points' => $points,
            'explanation' => $this->wrapParagraph($explanation),
            'essay_key' => [
                'model_answer' => $modelAnswer,
                'keywords' => $normalizedKeywords,
                'min_keyword_ratio' => $minKeywordRatio,
            ],
        ];
    }

    private function wrapParagraph(string $text): string
    {
        if (str_starts_with($text, '<')) {
            return $text;
        }

        return '<p>'.$text.'</p>';
    }

    private function seedIpas(): void
    {
        $this->seedSet(
            'ipas',
            3,
            'ipas-kelas-3-hewan-energi-tradisi',
            'Hewan, Siklus Hidup, Energi, dan Tradisi Sekitar',
            'Latihan IPAS Kelas 3 SD tentang pengelompokan hewan, siklus hidup, perubahan energi, bentang alam, dan tradisi masyarakat sekitar.',
            20,
            1,
            [
                $this->mc(
                    'Manakah di antara hewan berikut yang termasuk hewan bertulang belakang (vertebrata)?',
                    ['Cacing tanah', 'Kupu-kupu', 'Katak', 'Ubur-ubur'],
                    2,
                    'Katak memiliki rangka dan tulang belakang di dalam tubuhnya, sedangkan cacing tanah, kupu-kupu, dan ubur-ubur tidak bertulang belakang.',
                ),
                $this->mc(
                    'Belalang mengalami metamorfosis tidak sempurna karena dalam siklus hidupnya tidak melalui tahap ...',
                    ['Telur', 'Nimfa', 'Kepompong', 'Dewasa'],
                    2,
                    'Pada metamorfosis tidak sempurna, hewan menetas menjadi nimfa yang bentuknya mirip induknya tanpa melewati tahap kepompong (pupa).',
                ),
                $this->mc(
                    'Saat kipas angin dicolokkan ke stopkontak lalu dinyalakan, perubahan energi yang terjadi adalah energi listrik menjadi energi ...',
                    ['Cahaya', 'Gerak', 'Kimia', 'Panas'],
                    1,
                    'Motor di dalam kipas angin mengubah energi listrik menjadi energi gerak sehingga baling-baling berputar.',
                ),
                $this->mc(
                    'Penduduk yang tinggal di daerah dataran tinggi berhawa sejuk umumnya banyak bekerja di bidang ...',
                    ['Perkebunan teh dan sayuran', 'Penangkapan ikan laut', 'Pembuatan garam laut', 'Pelayaran kapal kargo'],
                    0,
                    'Suhu sejuk dan tanah subur di dataran tinggi sangat cocok untuk menanam teh, kopi, dan beragam sayuran.',
                ),
                $this->mc(
                    'Tradisi kerja bakti membersihkan selokan dan jalan desa bersama warga merupakan contoh nilai ...',
                    ['Persaingan bebas', 'Gotong royong', 'Hidup sendiri', 'Sikap acuh'],
                    1,
                    'Gotong royong berarti bekerja bersama-sama secara sukarela agar pekerjaan terasa ringan dan lingkungan terjaga.',
                ),
                $this->essay(
                    'Tuliskan urutan siklus hidup kupu-kupu dari awal hingga menjadi kupu-kupu dewasa!',
                    'Urutan siklus hidup kupu-kupu adalah telur, lalu menetas menjadi ulat (larva), berubah menjadi kepompong (pupa), dan akhirnya keluar menjadi kupu-kupu dewasa.',
                    [
                        ['keyword' => 'telur', 'weight' => 1],
                        ['keyword' => 'ulat', 'weight' => 1],
                        ['keyword' => 'kepompong', 'weight' => 1],
                        ['keyword' => 'kupu-kupu', 'weight' => 1],
                    ],
                    0.5,
                    'Kupu-kupu mengalami metamorfosis sempurna dengan empat tahap: telur, ulat (larva), kepompong (pupa), dan kupu-kupu dewasa.',
                ),
                $this->essay(
                    'Sebutkan dua contoh alat listrik di rumahmu dan jelaskan perubahan bentuk energi yang terjadi saat alat tersebut dipakai!',
                    'Contoh pertama adalah setrika yang mengubah energi listrik menjadi energi panas untuk merapikan pakaian. Contoh kedua adalah kipas angin yang mengubah energi listrik menjadi energi gerak, serta lampu menjadi energi cahaya.',
                    [
                        ['keyword' => 'listrik', 'weight' => 1],
                        ['keyword' => 'panas', 'weight' => 1],
                        ['keyword' => 'cahaya', 'weight' => 1],
                        ['keyword' => 'gerak', 'weight' => 1],
                    ],
                    0.5,
                    'Alat rumah tangga seperti setrika (listrik menjadi panas), lampu (listrik menjadi cahaya), atau blender (listrik menjadi gerak) mengubah energi listrik sesuai fungsinya.',
                ),
            ],
        );

        $this->seedSet(
            'ipas',
            4,
            'ipas-kelas-4-fotosintesis-wujud-zat-gaya',
            'Fotosintesis, Wujud Zat, Gaya, dan Kebutuhan Ekonomi',
            'Latihan IPAS Kelas 4 SD mengenai bagian tumbuhan dan fotosintesis, perubahan wujud zat, macam gaya, serta kebutuhan hidup.',
            20,
            2,
            [
                $this->mc(
                    'Bagian tumbuhan yang berfungsi menyerap air dan zat hara dari dalam tanah adalah ...',
                    ['Akar', 'Batang', 'Bunga', 'Biji'],
                    0,
                    'Akar menancap di tanah untuk menyerap air dan mineral sekaligus menopang berdirinya tumbuhan.',
                ),
                $this->mc(
                    'Kapur barus yang diletakkan di dalam lemari lama-kelamaan mengecil dan habis. Perubahan wujud yang terjadi disebut ...',
                    ['Membeku', 'Mencair', 'Mengembun', 'Menyublim'],
                    3,
                    'Menyublim adalah perubahan wujud benda padat (kapur barus) langsung menjadi gas tanpa mencair lebih dahulu.',
                ),
                $this->mc(
                    'Ban sepeda dibuat beralur agar tidak mudah tergelincir saat melewati jalan basah. Alur ban tersebut memanfaatkan gaya ...',
                    ['Magnet', 'Pegas', 'Gesek', 'Listrik'],
                    2,
                    'Permukaan ban yang beralur memperbesar gaya gesek terhadap aspal sehingga sepeda tidak mudah selip.',
                ),
                $this->mc(
                    'Makanan pokok, pakaian yang layak, dan tempat tinggal termasuk dalam kebutuhan ...',
                    ['Primer', 'Sekunder', 'Tersier', 'Mewah'],
                    0,
                    'Kebutuhan primer adalah kebutuhan pokok yang wajib dipenuhi agar manusia dapat bertahan hidup dengan sehat.',
                ),
                $this->mc(
                    'Saat menanam biji kacang hijau di tempat gelap, batangnya tumbuh sangat cepat namun berwarna pucat dan lemah. Hal ini menunjukkan pertumbuhan tumbuhan sangat dipengaruhi oleh ...',
                    ['Suara angin', 'Cahaya matahari', 'Warna pot', 'Bentuk batu'],
                    1,
                    'Tumbuhan membutuhkan cahaya matahari untuk berfotosintesis dan membentuk klorofil agar batang serta daunnya kuat dan hijau.',
                ),
                $this->essay(
                    'Mengapa bagian luar gelas yang diisi es batu lama-kelamaan menjadi basah oleh titik-titik air? Jelaskan prosesnya!',
                    'Udara di sekitar gelas mengandung uap air. Ketika uap air menyentuh dinding gelas yang dingin, uap air tersebut mengembun dan berubah wujud dari gas menjadi zat cair berupa titik-titik air.',
                    [
                        ['keyword' => 'uap', 'weight' => 1],
                        ['keyword' => 'dingin', 'weight' => 1],
                        ['keyword' => 'mengembun', 'weight' => 2],
                        ['keyword' => 'cair', 'weight' => 1],
                    ],
                    0.4,
                    'Titik air di luar gelas bukan berasal dari air es yang merembes, melainkan uap air di udara yang mengalami pengembunan karena suhu dingin gelas.',
                ),
                $this->essay(
                    'Jelaskan perbedaan antara kebutuhan primer dan kebutuhan sekunder, lalu berikan masing-masing satu contohnya!',
                    'Kebutuhan primer adalah kebutuhan pokok yang harus dipenuhi untuk bertahan hidup, contohnya makanan. Kebutuhan sekunder adalah kebutuhan pelengkap setelah kebutuhan pokok terpenuhi, contohnya sepeda atau tas sekolah.',
                    [
                        ['keyword' => 'primer', 'weight' => 1],
                        ['keyword' => 'pokok', 'weight' => 1],
                        ['keyword' => 'sekunder', 'weight' => 1],
                        ['keyword' => 'pelengkap', 'weight' => 1],
                    ],
                    0.5,
                    'Kebutuhan primer bersifat wajib (makan, minum, pakaian, rumah), sedangkan kebutuhan sekunder menjadi pelengkap kenyamanan hidup.',
                ),
            ],
        );

        $this->seedSet(
            'ipas',
            5,
            'ipas-kelas-5-cahaya-ekosistem-pernapasan',
            'Cahaya-Bunyi, Rantai Makanan, Magnet-Listrik, dan Pernapasan',
            'Latihan IPAS Kelas 5 SD tentang sifat cahaya dan bunyi, rantai makanan, magnet dan listrik, serta sistem pernapasan manusia.',
            25,
            3,
            [
                $this->mc(
                    'Pensil yang dicelupkan ke dalam gelas berisi air bening tampak seperti patah. Peristiwa ini membuktikan bahwa cahaya dapat ...',
                    ['Dibiaskan', 'Diserap', 'Diuraikan', 'Dihambat'],
                    0,
                    'Cahaya mengalami pembiasan (pembelokan arah rambat) ketika melewati dua zat perantara berbeda kerapatan, yaitu udara dan air.',
                ),
                $this->mc(
                    'Pada rantai makanan di sawah: padi dimakan tikus, tikus dimakan ular, dan ular dimakan elang. Peran elang dalam rantai makanan tersebut adalah ...',
                    ['Produsen', 'Konsumen tingkat I', 'Konsumen tingkat II', 'Konsumen puncak'],
                    3,
                    'Elang menempati posisi konsumen tingkat III sekaligus konsumen puncak karena tidak ada hewan lain yang memangsanya dalam rantai makanan itu.',
                ),
                $this->mc(
                    'Jika dua buah magnet didekatkan pada kutub yang sejenis, misalnya kutub utara dengan kutub utara, maka kedua magnet akan ...',
                    ['Tarik-menarik kuat', 'Tolak-menolak', 'Menempel permanen', 'Kehilangan sifat magnet'],
                    1,
                    'Sifat dasar magnet adalah kutub sejenis akan tolak-menolak, sedangkan kutub yang berbeda jenis akan tarik-menarik.',
                ),
                $this->mc(
                    'Pertukaran gas oksigen dan karbon dioksida di dalam paru-paru manusia berlangsung di bagian ...',
                    ['Hidung', 'Trakea', 'Bronkus', 'Alveolus'],
                    3,
                    'Alveolus adalah gelembung halus di ujung bronkiolus yang dikelilingi pembuluh darah kapiler untuk pertukaran oksigen dan karbon dioksida.',
                ),
                $this->mc(
                    'Indonesia dijuluki sebagai negara maritim karena ...',
                    ['Sebagian besar wilayahnya berupa perairan laut', 'Memiliki banyak gunung berapi aktif', 'Berada di daerah beriklim dingin', 'Penduduknya hanya bekerja di perkantoran'],
                    0,
                    'Dua pertiga wilayah Indonesia berupa lautan yang menghubungkan ribuan pulau sehingga disebut negara maritim.',
                ),
                $this->essay(
                    'Dalam ekosistem sawah terdapat padi, belalang, katak, dan ular. Apa yang akan terjadi pada jumlah belalang dan padi jika populasi katak berkurang drastis?',
                    'Jika populasi katak berkurang drastis, pemangsa belalang berkurang sehingga jumlah belalang meningkat pesat. Akibatnya, tanaman padi banyak dimakan belalang dan jumlahnya menurun.',
                    [
                        ['keyword' => 'belalang', 'weight' => 1],
                        ['keyword' => 'meningkat', 'weight' => 1],
                        ['keyword' => 'padi', 'weight' => 1],
                        ['keyword' => 'berkurang', 'weight' => 1],
                    ],
                    0.5,
                    'Berkurangnya pemangsa (katak) membuat populasi mangsa (belalang) melonjak, yang berdampak pada rusaknya tanaman padi sebagai produsen.',
                ),
                $this->essay(
                    'Jelaskan peran trakea dan otot diafragma saat manusia menarik napas!',
                    'Trakea berperan menyalurkan udara dari tenggorokan menuju paru-paru. Saat menarik napas, otot diafragma berkontraksi dan mendatar sehingga rongga dada membesar dan udara masuk ke paru-paru.',
                    [
                        ['keyword' => 'trakea', 'weight' => 1],
                        ['keyword' => 'udara', 'weight' => 1],
                        ['keyword' => 'diafragma', 'weight' => 1],
                        ['keyword' => 'membesar', 'weight' => 1],
                    ],
                    0.5,
                    'Trakea menyaring serta mengalirkan udara, sedangkan kontraksi diafragma memperluas rongga dada agar tekanan udara turun dan oksigen masuk.',
                ),
            ],
        );

        $this->seedSet(
            'ipas',
            6,
            'ipas-kelas-6-sistem-gerak-tata-surya',
            'Sistem Gerak Manusia, Kemerdekaan RI, dan Tata Surya',
            'Latihan IPAS Kelas 6 SD tentang rangka dan sendi manusia, peristiwa sekitar Proklamasi 1945, energi terbarukan, dan tata surya.',
            25,
            4,
            [
                $this->mc(
                    'Sendi yang memungkinkan gerakan ke satu arah seperti pada siku dan lutut disebut sendi ...',
                    ['Peluru', 'Engsel', 'Putar', 'Pelana'],
                    1,
                    'Sendi engsel bekerja seperti engsel pintu sehingga hanya bisa digerakkan ke satu arah, misalnya melipat siku dan lutut.',
                ),
                $this->mc(
                    'Tujuan golongan muda membawa Ir. Soekarno dan Drs. Moh. Hatta ke Rengasdengklok pada 16 Agustus 1945 adalah agar keduanya ...',
                    ['Beristirahat dari kelelahan perjalanan', 'Menjauh dari pengaruh dan tekanan Jepang', 'Bertemu langsung dengan pasukan Sekutu', 'Membahas rencana pembangunan istana'],
                    1,
                    'Golongan muda ingin Soekarno dan Hatta segera memproklamasikan kemerdekaan tanpa dipengaruhi atau dikekang oleh pemerintah pendudukan Jepang.',
                ),
                $this->mc(
                    'Peristiwa siang dan malam yang terjadi setiap hari di Bumi disebabkan oleh ...',
                    ['Revolusi Bumi mengelilingi Matahari', 'Rotasi Bumi pada porosnya', 'Revolusi Bulan mengelilingi Bumi', 'Perubahan suhu di kutub'],
                    1,
                    'Bumi berputar pada porosnya (rotasi) selama sekitar 24 jam sehingga bagian yang menghadap Matahari mengalami siang dan sisi sebaliknya mengalami malam.',
                ),
                $this->mc(
                    'Pembangkit listrik yang memanfaatkan aliran air bendungan untuk memutar turbin termasuk pemanfaatan sumber energi ...',
                    ['Fosil', 'Nuklir', 'Terbarukan', 'Tidak terbarukan'],
                    2,
                    'Air, angin, dan sinar matahari merupakan sumber energi terbarukan karena tersedia terus-menerus di alam dan ramah lingkungan.',
                ),
                $this->mc(
                    'Planet terbesar dalam sistem tata surya kita yang memiliki ciri garis-garis awan dan Bintik Merah Raksasa adalah ...',
                    ['Mars', 'Jupiter', 'Saturnus', 'Uranus'],
                    1,
                    'Jupiter merupakan planet paling besar di tata surya dan terkenal dengan badai raksasa bernama Bintik Merah Raksasa.',
                ),
                $this->essay(
                    'Jelaskan perbedaan antara alat gerak pasif dan alat gerak aktif pada tubuh manusia!',
                    'Alat gerak pasif adalah tulang (rangka) karena tidak bisa bergerak sendiri tanpa bantuan otot. Alat gerak aktif adalah otot karena mampu berkontraksi dan berelaksasi untuk menggerakkan tulang.',
                    [
                        ['keyword' => 'tulang', 'weight' => 1],
                        ['keyword' => 'pasif', 'weight' => 1],
                        ['keyword' => 'otot', 'weight' => 1],
                        ['keyword' => 'aktif', 'weight' => 1],
                    ],
                    0.5,
                    'Tulang menopang tubuh sebagai alat gerak pasif, sementara otot menempel pada tulang dan berkontraksi sebagai alat gerak aktif.',
                ),
                $this->essay(
                    'Sebutkan masing-masing satu akibat dari rotasi Bumi dan revolusi Bumi bagi kehidupan di Bumi!',
                    'Akibat rotasi Bumi antara lain terjadinya pergantian siang dan malam serta perbedaan waktu antarwilayah. Akibat revolusi Bumi antara lain terjadinya pergantian musim dan perbedaan lama waktu siang dan malam.',
                    [
                        ['keyword' => 'rotasi', 'weight' => 1],
                        ['keyword' => 'siang', 'weight' => 1],
                        ['keyword' => 'revolusi', 'weight' => 1],
                        ['keyword' => 'musim', 'weight' => 1],
                    ],
                    0.5,
                    'Rotasi (putaran pada poros) memicu siklus harian siang-malam, sedangkan revolusi (mengelilingi Matahari) memicu siklus tahunan dan pergantian musim.',
                ),
            ],
        );
    }

    private function seedInformatika(): void
    {
        $this->seedSet(
            'informatika',
            7,
            'informatika-kelas-7-berpikir-komputasional',
            'Berpikir Komputasional, Hardware-Software, Internet, dan Spreadsheet',
            'Latihan Informatika Kelas 7 SMP mengenai pilar berpikir komputasional, komponen komputer, jaringan internet, dan rumus spreadsheet.',
            25,
            1,
            [
                $this->mc(
                    'Memecah masalah besar yang rumit menjadi bagian-bagian kecil agar lebih mudah diselesaikan dalam berpikir komputasional disebut ...',
                    ['Abstraksi', 'Dekomposisi', 'Pengenalan pola', 'Algoritma'],
                    1,
                    'Dekomposisi adalah langkah memecah persoalan kompleks menjadi submasalah kecil yang lebih mudah dikelola.',
                ),
                $this->mc(
                    'Manakah di antara komponen komputer berikut yang termasuk perangkat keras masukan (input device)?',
                    ['Monitor', 'Printer', 'Papan ketik (keyboard)', 'Speaker'],
                    2,
                    'Keyboard berfungsi memasukkan data teks dan perintah dari pengguna ke dalam komputer, sedangkan monitor, printer, dan speaker adalah perangkat keluaran.',
                ),
                $this->mc(
                    'Memori sementara pada komputer yang menyimpan data dari aplikasi yang sedang aktif berjalan dan isinya hilang saat komputer dimatikan adalah ...',
                    ['Hard disk', 'RAM', 'Flash drive', 'SSD'],
                    1,
                    'RAM (Random Access Memory) bersifat sementara (volatil) untuk menyimpan data kerja program yang sedang dibuka.',
                ),
                $this->mc(
                    'Pada aplikasi pengolah lembar kerja (spreadsheet), rumus yang benar untuk menghitung rata-rata nilai pada sel B2 sampai B10 adalah ...',
                    ['=SUM(B2:B10)', '=COUNT(B2:B10)', '=AVERAGE(B2:B10)', '=MAX(B2:B10)'],
                    2,
                    'Fungsi AVERAGE menghitung nilai rata-rata dari rentang sel yang dipilih, sedangkan SUM untuk menjumlahkan dan MAX mencari nilai tertinggi.',
                ),
                $this->mc(
                    'Perangkat jaringan yang bertugas meneruskan paket data antarjaringan lokal dengan jaringan internet adalah ...',
                    ['Scanner', 'Router', 'Proyektor', 'Plotter'],
                    1,
                    'Router mengatur lalu lintas paket data dan menghubungkan jaringan lokal (LAN) ke jaringan internet yang lebih luas.',
                ),
                $this->essay(
                    'Jelaskan pengertian dekomposisi dalam berpikir komputasional dan berikan satu contoh penerapannya saat menyiapkan acara kelas!',
                    'Dekomposisi adalah memecah masalah besar menjadi bagian-bagian kecil yang lebih mudah dikerjakan. Contohnya saat menyiapkan acara kelas, tugas dibagi menjadi seksi acara, konsumsi, perlengkapan, dan dokumentasi.',
                    [
                        ['keyword' => 'memecah', 'weight' => 1],
                        ['keyword' => 'kecil', 'weight' => 1],
                        ['keyword' => 'masalah', 'weight' => 1],
                        ['keyword' => 'bagian', 'weight' => 1],
                    ],
                    0.5,
                    'Dengan dekomposisi, rencana kegiatan besar tidak dikerjakan sekaligus secara acak, melainkan dibagi per tugas kecil yang jelas penanggung jawabnya.',
                ),
                $this->essay(
                    'Nilai ulangan siswa berada pada sel C2 hingga C8 di spreadsheet. Tuliskan rumus untuk menghitung total nilai dan rumus untuk mencari nilai tertinggi!',
                    'Rumus untuk menghitung total nilai adalah =SUM(C2:C8) dan rumus untuk mencari nilai tertinggi adalah =MAX(C2:C8).',
                    [
                        ['keyword' => 'sum', 'weight' => 1],
                        ['keyword' => 'max', 'weight' => 1],
                        ['keyword' => 'c2:c8', 'weight' => 2],
                    ],
                    0.5,
                    'Setiap rumus di spreadsheet diawali tanda sama dengan (=), diikuti nama fungsi SUM untuk penjumlahan dan MAX untuk nilai maksimum pada rentang C2:C8.',
                ),
            ],
        );

        $this->seedSet(
            'informatika',
            8,
            'informatika-kelas-8-biner-keamanan-siber',
            'Sistem Bilangan Biner, Keamanan Siber, dan Dampak Sosial',
            'Latihan Informatika Kelas 8 SMP tentang konversi bilangan biner, representasi data, keamanan siber, dan etika bermedia sosial.',
            25,
            2,
            [
                $this->mc(
                    'Komputer memproses seluruh data menggunakan sistem bilangan biner yang hanya mengenal dua angka, yaitu ...',
                    ['1 dan 2', '0 dan 1', '0 dan 9', 'A dan B'],
                    1,
                    'Sistem bilangan biner (basis 2) hanya memakai digit 0 dan 1 yang mewakili kondisi mati atau menyala pada rangkaian elektronik.',
                ),
                $this->mc(
                    'Bilangan desimal 13 jika diubah menjadi bilangan biner adalah ...',
                    ['1011', '1100', '1101', '1110'],
                    2,
                    '13 = (1 x 8) + (1 x 4) + (0 x 2) + (1 x 1), sehingga dalam sistem biner ditulis 1101.',
                ),
                $this->mc(
                    'Tindakan penipuan dengan menyamar sebagai lembaga resmi melalui pesan atau tautan palsu untuk mencuri kata sandi korban disebut ...',
                    ['Phishing', 'Enkripsi', 'Backup', 'Kompresi'],
                    0,
                    'Phishing memancing korban agar memasukkan data rahasia ke situs tiruan atau memberikan kode OTP kepada pelaku.',
                ),
                $this->mc(
                    'Mengaktifkan verifikasi dua langkah (two-factor authentication) pada akun email bertujuan untuk ...',
                    ['Mempercepat koneksi Wi-Fi', 'Menambah lapisan keamanan saat masuk akun', 'Menghapus pesan spam secara otomatis', 'Memperkecil ukuran lampiran file'],
                    1,
                    'Verifikasi dua langkah meminta bukti tambahan selain kata sandi, misalnya kode OTP, sehingga peretas tidak mudah masuk meski tahu kata sandi.',
                ),
                $this->mc(
                    'Catatan aktivitas yang tertinggal saat seseorang mengakses situs web, mengunggah foto, atau memberi komentar di internet disebut ...',
                    ['Jejak digital', 'Perangkat lunak', 'Basis data lokal', 'Sistem operasi'],
                    0,
                    'Setiap unggahan dan interaksi di internet meninggalkan jejak digital yang sulit dihapus sepenuhnya dan dapat memengaruhi reputasi seseorang.',
                ),
                $this->essay(
                    'Ubahlah bilangan desimal 19 menjadi bilangan biner dan tuliskan langkah perhitungannya!',
                    'Bagi 19 dengan 2 terus-menerus dan catat sisanya: 19 / 2 = 9 sisa 1, 9 / 2 = 4 sisa 1, 4 / 2 = 2 sisa 0, 2 / 2 = 1 sisa 0, 1 / 2 = 0 sisa 1. Dibaca dari bawah ke atas menjadi 10011.',
                    [
                        ['keyword' => '10011', 'weight' => 2],
                        ['keyword' => 'sisa', 'weight' => 1],
                        ['keyword' => 'bagi', 'weight' => 1],
                    ],
                    0.5,
                    'Konversi desimal ke biner dilakukan dengan membagi bilangan secara berulang dengan 2, lalu menyusun sisa pembagian dari hasil terakhir ke pertama.',
                ),
                $this->essay(
                    'Sebutkan dua langkah pencegahan yang harus kamu lakukan agar terhindar dari serangan phishing saat menerima pesan berisi tautan hadiah!',
                    'Pertama, jangan langsung mengeklik tautan mencurigakan dan periksa keaslian alamat situs pengirim. Kedua, jangan pernah membagikan kata sandi, PIN, atau kode OTP kepada siapa pun.',
                    [
                        ['keyword' => 'tautan', 'weight' => 1],
                        ['keyword' => 'alamat', 'weight' => 1],
                        ['keyword' => 'sandi', 'weight' => 1],
                        ['keyword' => 'otp', 'weight' => 1],
                    ],
                    0.5,
                    'Selalu verifikasi sumber pesan resmi, hindari tautan asing, dan jaga kerahasiaan kata sandi serta kode OTP.',
                ),
            ],
        );

        $this->seedSet(
            'informatika',
            9,
            'informatika-kelas-9-algoritma-iot-data',
            'Optimasi Algoritma, IoT, Analisis Data, dan Etika Digital',
            'Latihan Informatika Kelas 9 SMP mengenai struktur data dasar, sistem Internet of Things, visualisasi data, dan literasi informasi digital.',
            30,
            3,
            [
                $this->mc(
                    'Struktur data antrean (queue) memiliki prinsip kerja FIFO (First In, First Out), artinya data yang ...',
                    ['Masuk terakhir akan keluar pertama', 'Masuk pertama akan keluar pertama', 'Paling besar selalu diurutkan di depan', 'Berisi angka selalu diproses lebih dulu'],
                    1,
                    'Seperti antrean di kasir, elemen yang paling awal masuk ke dalam queue akan menjadi elemen pertama yang dilayani dan keluar.',
                ),
                $this->mc(
                    'Dalam sistem Internet of Things (IoT) untuk lampu jalan otomatis, komponen yang mendeteksi gelap atau terangnya lingkungan sekitar adalah ...',
                    ['Sensor cahaya', 'Aktuator motor', 'Baterai cadangan', 'Speaker aktif'],
                    0,
                    'Sensor cahaya (seperti LDR) membaca intensitas cahaya sekitar dan mengirim sinyal ke mikrokontroler agar lampu menyala saat gelap.',
                ),
                $this->mc(
                    'Jenis grafik yang paling tepat digunakan untuk menampilkan perubahan suhu rata-rata harian selama satu bulan adalah ...',
                    ['Diagram lingkaran', 'Diagram garis', 'Peta wilayah', 'Diagram Venn'],
                    1,
                    'Diagram garis sangat efektif memperlihatkan tren kenaikan atau penurunan data dari waktu ke waktu secara berurutan.',
                ),
                $this->mc(
                    'Lisensi Creative Commons (CC) pada foto atau musik digital digunakan oleh pembuat karya untuk ...',
                    ['Menghapus hak cipta karya secara permanen', 'Mengatur izin penggunaan karya oleh orang lain secara legal', 'Melarang semua orang melihat karya di internet', 'Menjual perangkat keras komputer'],
                    1,
                    'Creative Commons membantu pencipta menetapkan syarat penggunaan ulang karyanya, misalnya boleh dipakai selama mencantumkan nama pembuatnya.',
                ),
                $this->mc(
                    'Ketika menemukan berita mengejutkan di grup pesan tanpa sumber media yang jelas, tindakan etis pertama yang sebaiknya dilakukan adalah ...',
                    ['Langsung meneruskan ke semua kontak', 'Memeriksa kebenaran berita melalui sumber resmi terlebih dahulu', 'Mengubah judul berita agar lebih menarik', 'Menyalahkan pembuat aplikasi pesan'],
                    1,
                    'Memeriksa fakta (cek silang) ke situs berita tepercaya atau lembaga resmi mencegah penyebaran informasi palsu atau hoaks.',
                ),
                $this->essay(
                    'Jelaskan perbedaan prinsip kerja struktur data tumpukan (stack) dan antrean (queue) beserta satu contohnya masing-masing!',
                    'Stack menggunakan prinsip LIFO (Last In, First Out), yaitu data terakhir masuk keluar lebih dulu, contohnya tumpukan piring. Queue menggunakan prinsip FIFO (First In, First Out), yaitu data pertama masuk keluar lebih dulu, contohnya antrean loket tiket.',
                    [
                        ['keyword' => 'stack', 'weight' => 1],
                        ['keyword' => 'lifo', 'weight' => 1],
                        ['keyword' => 'queue', 'weight' => 1],
                        ['keyword' => 'fifo', 'weight' => 1],
                    ],
                    0.5,
                    'Stack menambah dan mengambil data dari satu ujung teratas (LIFO), sedangkan queue memasukkan data dari belakang dan mengeluarkan dari depan (FIFO).',
                ),
                $this->essay(
                    'Sebuah sistem penyiraman tanaman otomatis berbasis IoT menyiram tanaman saat tanah kering. Sebutkan komponen sensor dan aktuator pada sistem tersebut beserta fungsinya!',
                    'Komponen sensornya adalah sensor kelembapan tanah yang berfungsi mengukur kadar air di tanah. Komponen aktuatornya adalah pompa air atau katup otomatis yang berfungsi mengalirkan air saat menerima perintah.',
                    [
                        ['keyword' => 'sensor', 'weight' => 1],
                        ['keyword' => 'kelembapan', 'weight' => 1],
                        ['keyword' => 'aktuator', 'weight' => 1],
                        ['keyword' => 'pompa', 'weight' => 1],
                    ],
                    0.5,
                    'Dalam sistem IoT, sensor bertugas mengambil data kondisi fisik lingkungan, sedangkan aktuator melakukan tindakan nyata seperti menggerakkan pompa air.',
                ),
            ],
        );
    }

    private function seedKodingAi(): void
    {
        $this->seedSet(
            'koding-ai',
            5,
            'koding-ai-kelas-5-instruksi-runtut',
            'Berpikir Komputasional dan Instruksi Runtut',
            'Latihan Koding dan Kecerdasan Artifisial Kelas 5 SD tentang instruksi runtut, perulangan sederhana, perbaikan kesalahan urutan, dan perangkat pintar.',
            20,
            1,
            [
                $this->mc(
                    'Urutan langkah yang disusun secara jelas dan teratur untuk menyelesaikan suatu tugas dalam pemrograman disebut ...',
                    ['Algoritma', 'Monitor', 'Ikon', 'Baterai'],
                    0,
                    'Algoritma adalah serangkaian langkah terurut dan logis yang harus diikuti komputer atau manusia untuk menyelesaikan masalah.',
                ),
                $this->mc(
                    'Raka ingin membuat karakter kucing berjalan membentuk persegi pada aplikasi koding blok. Blok perintah mana yang paling ringkas untuk menggantikan perintah "Maju 10 langkah lalu Belok 90 derajat" yang ditulis empat kali?',
                    ['Blok Tunggu 10 detik', 'Blok Ulangi 4 kali', 'Blok Hentikan semua', 'Blok Ubah warna'],
                    1,
                    'Blok perulangan (Ulangi 4 kali) membuat perintah yang sama tidak perlu ditulis berulang sehingga kode lebih rapi dan singkat.',
                ),
                $this->mc(
                    'Perhatikan urutan resep teh manis berikut: (1) Tuang air panas, (2) Masukkan kantong teh, (3) Sajikan, (4) Aduk dengan gula. Agar teh terasa manis saat diminum, langkah mana yang urutannya tertukar?',
                    ['Langkah 1 dan 2', 'Langkah 3 dan 4', 'Langkah 2 dan 1', 'Semua langkah sudah benar'],
                    1,
                    'Langkah mengaduk dengan gula (4) harus dilakukan sebelum menyajikan teh (3) agar teh sudah manis ketika disajikan.',
                ),
                $this->mc(
                    'Proses mencari dan memperbaiki kesalahan pada urutan perintah program komputer disebut ...',
                    ['Downloading', 'Debugging', 'Uploading', 'Streaming'],
                    1,
                    'Debugging berarti menemukan bug (kesalahan logika atau urutan perintah) lalu memperbaikinya agar program berjalan sesuai tujuan.',
                ),
                $this->mc(
                    'Manakah benda di rumah berikut yang menggunakan sensor pintar untuk bekerja secara otomatis?',
                    ['Sapu lidi kayu', 'Lampu taman yang menyala otomatis saat hari gelap', 'Gelas kaca bening', 'Buku tulis bergaris'],
                    1,
                    'Lampu taman otomatis memiliki sensor cahaya yang membaca kondisi terang atau gelap tanpa perlu ditekan sakelarnya secara manual.',
                ),
                $this->essay(
                    'Sebuah robot mainan menghadap ke arah utara. Robot diberi perintah: maju 2 langkah, belok kanan 90 derajat, lalu maju 1 langkah. Ke arah mana robot menghadap di akhir, dan apa akibatnya jika perintah belok kanan diletakkan di awal sebelum maju 2 langkah?',
                    'Di akhir perintah, robot menghadap ke arah timur. Jika urutan perintah belok kanan diletakkan di awal, robot akan langsung menghadap ke timur sejak awal sehingga posisi berhentinya berpindah ke tempat yang salah.',
                    [
                        ['keyword' => 'timur', 'weight' => 2],
                        ['keyword' => 'urutan', 'weight' => 1],
                        ['keyword' => 'posisi', 'weight' => 1],
                        ['keyword' => 'salah', 'weight' => 1],
                    ],
                    0.4,
                    'Urutan instruksi sangat menentukan hasil akhir posisi robot. Menghadap utara lalu belok kanan 90 derajat mengarahkan robot ke timur.',
                ),
                $this->essay(
                    'Mengapa sebelum menulis perintah koding, kita sebaiknya memecah tugas besar menjadi langkah-langkah kecil yang runtut?',
                    'Memecah tugas menjadi langkah kecil membuat masalah lebih mudah dipahami, urutan perintah menjadi rapi serta runtut, dan kesalahan lebih cepat ditemukan.',
                    [
                        ['keyword' => 'mudah', 'weight' => 1],
                        ['keyword' => 'rapi', 'weight' => 1],
                        ['keyword' => 'kesalahan', 'weight' => 1],
                        ['keyword' => 'runtut', 'weight' => 1],
                    ],
                    0.5,
                    'Dekomposisi langkah membantu siswa dan pemrogram menyusun instruksi yang tepat tanpa ada langkah penting yang terlewat.',
                ),
            ],
        );

        $this->seedSet(
            'koding-ai',
            6,
            'koding-ai-kelas-6-percabangan-mesin-cerdas',
            'Logika Percabangan Jika-Maka dan Pengenalan Mesin Cerdas',
            'Latihan Koding dan Kecerdasan Artifisial Kelas 6 SD mengenai logika percabangan jika-maka, variabel skor, cara kerja mesin cerdas, dan penggunaan AI yang aman.',
            20,
            2,
            [
                $this->mc(
                    'Perhatikan aturan berikut: "Jika lampu lalu lintas berwarna merah, maka kendaraan berhenti. Jika tidak, kendaraan boleh berjalan." Jika saat ini lampu berwarna merah, tindakan yang dilakukan adalah ...',
                    ['Berjalan terus', 'Berhenti', 'Mempercepat laju', 'Membunyikan klakson'],
                    1,
                    'Karena syarat pada bagian "Jika" terpenuhi (lampu berwarna merah), maka perintah pada bagian "Maka" dijalankan, yaitu berhenti.',
                ),
                $this->mc(
                    'Dalam sebuah gim sederhana, nilai "Skor" awalnya 0. Setiap kali karakter mengambil bintang, skor bertambah 5. Jika karakter berhasil mengambil 3 bintang, nilai variabel Skor menjadi ...',
                    ['5', '8', '15', '35'],
                    2,
                    'Nilai awal 0 ditambah 3 kali 5 sama dengan 15. Variabel berfungsi menyimpan angka yang dapat berubah selama gim berlangsung.',
                ),
                $this->mc(
                    'Bagaimana cara utama mesin kecerdasan artifisial (AI) belajar mengenali gambar kucing dan anjing?',
                    ['Membaca buku dongeng tentang hewan', 'Dilatih menggunakan ribuan contoh gambar kucing dan anjing yang sudah diberi label', 'Menebak secara acak tanpa melihat gambar', 'Menghitung jumlah huruf pada kata kucing'],
                    1,
                    'Mesin cerdas belajar mengenali pola ciri fisik (seperti bentuk telinga, hidung, dan kumis) dari banyak contoh data berlabel.',
                ),
                $this->mc(
                    'Manakah di antara aplikasi berikut yang memanfaatkan kecerdasan artifisial dalam kehidupan sehari-hari?',
                    ['Penggaris plastik di kotak pensil', 'Aplikasi penerjemah suara yang langsung mengubah ucapan menjadi teks bahasa lain', 'Papan tulis kapur di ruang kelas', 'Jam dinding dengan baterai biasa'],
                    1,
                    'Aplikasi penerjemah suara menggunakan model AI untuk mengenali bunyi ucapan manusia lalu menerjemahkan artinya ke bahasa lain.',
                ),
                $this->mc(
                    'Ketika memakai aplikasi AI untuk membantu memahami pelajaran IPA, sikap belajar yang tepat adalah ...',
                    ['Menyalin seluruh jawaban AI tanpa membacanya lagi', 'Membaca penjelasan AI, memahami konsepnya, lalu mengecek kembali dengan buku pelajaran', 'Memasukkan alamat rumah dan nomor telepon pribadi ke kolom chat', 'Membiarkan AI mengerjakan seluruh tugas kelompok'],
                    1,
                    'AI berfungsi sebagai alat bantu belajar; siswa tetap harus memahami materi dan memeriksa kebenaran jawaban dari sumber buku resmi.',
                ),
                $this->essay(
                    'Buatlah satu contoh aturan logika "Jika ... Maka ... Jika Tidak ..." untuk mengatur penyiraman tanaman atau menyalakan lampu di rumah!',
                    'Jika hari sudah gelap, maka lampu teras menyala otomatis. Jika tidak gelap, maka lampu teras tetap mati.',
                    [
                        ['keyword' => 'jika', 'weight' => 1],
                        ['keyword' => 'maka', 'weight' => 1],
                        ['keyword' => 'jika tidak', 'weight' => 1],
                        ['keyword' => 'otomatis', 'weight' => 1],
                    ],
                    0.5,
                    'Pernyataan percabangan memiliki syarat yang diperiksa dan dua kemungkinan tindakan: satu saat syarat terpenuhi dan satu saat syarat tidak terpenuhi.',
                ),
                $this->essay(
                    'Jelaskan perbedaan cara kerja kalkulator biasa dengan aplikasi kecerdasan artifisial yang bisa mengenali tulisan tangan!',
                    'Kalkulator biasa hanya mengikuti rumus hitung yang tetap dan tidak belajar dari pengalaman. Aplikasi AI mengenali pola tulisan tangan karena sudah dilatih dari banyak contoh data tulisan manusia yang berbeda-beda.',
                    [
                        ['keyword' => 'kalkulator', 'weight' => 1],
                        ['keyword' => 'tetap', 'weight' => 1],
                        ['keyword' => 'belajar', 'weight' => 1],
                        ['keyword' => 'data', 'weight' => 1],
                        ['keyword' => 'pola', 'weight' => 1],
                    ],
                    0.4,
                    'Program konvensional menjalankan aturan pasti yang ditulis pembuatnya, sedangkan AI membangun kemampuan pengenalan pola dari kumpulan data latih.',
                ),
            ],
        );

        $this->seedSet(
            'koding-ai',
            7,
            'koding-ai-kelas-7-algoritma-data-ai',
            'Algoritma Pemrograman Dasar dan Cara Kerja Data AI',
            'Latihan Koding dan Kecerdasan Artifisial Kelas 7 SMP tentang struktur kontrol pemrograman, penelusuran kode sederhana, dan alur pelatihan data AI.',
            25,
            3,
            [
                $this->mc(
                    'Dalam pemrograman dasar, tiga struktur kontrol utama yang digunakan untuk menyusun alur program adalah ...',
                    ['Sekuens, seleksi, dan perulangan', 'Gambar, suara, dan video', 'Font, warna, dan ukuran', 'Judul, paragraf, dan penutup'],
                    0,
                    'Hampir semua program dibangun dari kombinasi urutan langkah (sekuens), percabangan kondisi (seleksi), dan pengulangan instruksi (iterasi/looping).',
                ),
                $this->mc(
                    'Perhatikan potongan logika berikut: nilai = 75. Jika nilai >= 70 maka cetak "Lulus", jika tidak cetak "Remedial". Keluaran yang muncul di layar adalah ...',
                    ['75', 'Lulus', 'Remedial', 'Tidak ada keluaran'],
                    1,
                    'Karena 75 lebih besar atau sama dengan 70, kondisi bernilai benar sehingga program mencetak kata "Lulus".',
                ),
                $this->mc(
                    'Tahapan pertama yang harus dilakukan sebelum melatih model AI pengenal sampah organik dan anorganik adalah ...',
                    ['Langsung menjual aplikasi ke pengguna', 'Mengumpulkan dan memberi label pada kumpulan foto sampah organik serta anorganik', 'Menghapus seluruh foto dari komputer', 'Mengganti monitor dengan layar yang lebih besar'],
                    1,
                    'Model AI membutuhkan data latih (training data) yang sudah dikumpulkan dan diberi label yang tepat agar mampu mempelajari ciri tiap kategori.',
                ),
                $this->mc(
                    'Jika kita ingin melatih AI agar bisa membedakan suara tepuk tangan dengan suara ketukan pintu, jenis data latih yang dibutuhkan adalah data ...',
                    ['Teks cerita', 'Tabel angka suhu', 'Rekaman audio (suara)', 'Foto pemandangan'],
                    2,
                    'Untuk mengenali bunyi, sistem AI harus dilatih menggunakan sampel rekaman audio dari masing-masing jenis suara.',
                ),
                $this->mc(
                    'Setelah model AI selesai dilatih dengan data latih, mengapa pengembang tetap perlu mengujinya menggunakan data uji (test data) yang belum pernah dilihat model?',
                    ['Untuk memastikan AI benar-benar mengenali pola, bukan sekadar menghafal data latih', 'Agar ukuran file program menjadi lebih besar', 'Untuk menghapus hasil pelatihan sebelumnya', 'Supaya komputer berjalan lebih lambat'],
                    0,
                    'Pengujian dengan data baru membuktikan apakah model AI mampu menebak dengan akurat pada situasi nyata di luar data latihnya.',
                ),
                $this->essay(
                    'Perhatikan alur program berikut: mula-mula x = 4. Jika x > 5, maka x diubah menjadi x + 3. Jika tidak, maka x diubah menjadi x * 2. Berapakah nilai akhir x dan jelaskan langkahnya!',
                    'Nilai akhir x adalah 8. Karena nilai awal x adalah 4 dan 4 tidak lebih besar dari 5, maka program menjalankan cabang "jika tidak", yaitu 4 dikali 2 menghasilkan 8.',
                    [
                        ['keyword' => '8', 'weight' => 2],
                        ['keyword' => 'tidak', 'weight' => 1],
                        ['keyword' => 'kali', 'weight' => 1],
                    ],
                    0.5,
                    'Pada struktur percabangan if-else, hanya satu blok perintah yang dijalankan sesuai hasil pemeriksaan kondisi x > 5.',
                ),
                $this->essay(
                    'Jelaskan tiga tahapan utama kerja sistem AI mulai dari penyiapan bahan belajar hingga bisa menebak gambar buah apel dan jeruk!',
                    'Pertama, tahap pengumpulan dan pelabelan data latih berupa banyak foto apel dan jeruk. Kedua, tahap pelatihan model agar AI menemukan pola perbedaan bentuk dan warna buah. Ketiga, tahap pengujian atau prediksi menggunakan foto buah baru.',
                    [
                        ['keyword' => 'data', 'weight' => 1],
                        ['keyword' => 'label', 'weight' => 1],
                        ['keyword' => 'latih', 'weight' => 1],
                        ['keyword' => 'pola', 'weight' => 1],
                        ['keyword' => 'uji', 'weight' => 1],
                    ],
                    0.4,
                    'Alur supervised learning pada AI terdiri dari persiapan data berlabel, pelatihan model (training), dan pengujian prediksi (testing/inference).',
                ),
            ],
        );

        $this->seedSet(
            'koding-ai',
            8,
            'koding-ai-kelas-8-kualitas-data-etika-ai',
            'Kualitas Data AI, Bias, dan Etika Privasi',
            'Latihan Koding dan Kecerdasan Artifisial Kelas 8 SMP tentang kualitas data latih, dampak bias algoritma, keamanan privasi data, dan etika penggunaan AI.',
            25,
            4,
            [
                $this->mc(
                    'Dalam ilmu data dan AI terdapat istilah "Garbage In, Garbage Out". Maksud dari istilah tersebut adalah ...',
                    ['Komputer hanya bisa membersihkan sampah elektronik', 'Jika data latih yang dimasukkan buruk atau salah label, hasil prediksi AI juga akan buruk', 'AI dapat mengubah data rusak menjadi data sempurna secara otomatis', 'Semakin sedikit data yang dipakai, AI semakin pintar'],
                    1,
                    'Kualitas keputusan AI sangat bergantung pada kebersihan, ketepatan label, dan kelengkapan data yang dipakai saat pelatihan.',
                ),
                $this->mc(
                    'Sebuah aplikasi AI pengenal wajah hanya dilatih menggunakan foto orang dewasa. Saat dicoba pada wajah anak-anak SD, hasilnya sering gagal mengenali. Masalah ini disebut ...',
                    ['Kelebihan memori', 'Bias data', 'Kecepatan tinggi', 'Koneksi terputus'],
                    1,
                    'Bias data muncul karena data latih tidak mewakili keragaman kelompok pengguna yang sebenarnya akan memakai aplikasi tersebut.',
                ),
                $this->mc(
                    'Seseorang melatih AI pengenal angka tulisan tangan memakai 1.000 gambar angka 0, tetapi hanya 15 gambar angka 7. Dampak yang paling mungkin terjadi saat pengujian adalah ...',
                    ['AI mengenali angka 7 jauh lebih akurat daripada angka 0', 'AI sering keliru menebak angka 7 karena contoh latihnya terlalu sedikit', 'AI berhenti bekerja sama sekali pada angka 0', 'Ukuran layar komputer otomatis mengecil'],
                    1,
                    'Ketidakseimbangan jumlah data latih membuat model AI kurang terlatih mengenali kelas yang sampelnya sangat sedikit.',
                ),
                $this->mc(
                    'Manakah informasi berikut yang TIDAK BOLEH dimasukkan ke dalam layanan chatbot AI publik demi menjaga privasi dan keamanan diri?',
                    ['Pertanyaan tentang rumus luas segitiga', 'Foto kartu identitas keluarga, alamat lengkap rumah, dan nomor rekening', 'Permintaan contoh kalimat bahasa Inggris', 'Rangkuman sejarah kemerdekaan Indonesia'],
                    1,
                    'Data pribadi sensitif seperti NIK, alamat lengkap, nomor telepon, dan info keuangan berisiko tersimpan atau disalahgunakan jika diunggah ke layanan publik.',
                ),
                $this->mc(
                    'Saat memakai gambar atau teks bantuan AI untuk tugas presentasi sekolah, sikap yang sesuai etika digital adalah ...',
                    ['Mengaku sebagai hasil lukisan tangan sendiri', 'Menyatakan bagian mana yang dibantu AI serta memeriksa kebenaran isinya', 'Mengubah nama penulis buku menjadi nama sendiri', 'Menyalin semua angka statistik tanpa verifikasi'],
                    1,
                    'Kejujuran akademik menuntut pengguna bersikap terbuka mengenai penggunaan alat bantu AI serta memverifikasi akurasi informasinya.',
                ),
                $this->essay(
                    'Sebuah sistem AI untuk menyaring pendaftar beasiswa dilatih memakai data penerima beasiswa masa lalu yang mayoritas berasal dari kota besar. Apa masalah etika yang bisa muncul dan bagaimana cara mengatasinya?',
                    'Masalah yang muncul adalah bias sehingga pendaftar dari daerah atau desa berisiko tidak dinilai adil oleh AI. Cara mengatasinya adalah melengkapi data latih dengan contoh yang beragam dan seimbang dari berbagai daerah serta tetap melibatkan penilaian manusia.',
                    [
                        ['keyword' => 'bias', 'weight' => 2],
                        ['keyword' => 'adil', 'weight' => 1],
                        ['keyword' => 'beragam', 'weight' => 1],
                        ['keyword' => 'seimbang', 'weight' => 1],
                    ],
                    0.4,
                    'Mengurangi bias AI dilakukan dengan menyeimbangkan keterwakilan data latih dan melakukan audit manusia atas keputusan penting.',
                ),
                $this->essay(
                    'Sebutkan dua jenis data pribadi yang tidak boleh dibagikan ke aplikasi AI umum dan jelaskan risikonya!',
                    'Dua jenis data yang tidak boleh dibagikan adalah alamat rumah lengkap dan kata sandi atau nomor identitas resmi (KTP/kartu pelajar). Risikonya, data tersebut bisa tersimpan di server pihak ketiga, bocor, dan dipakai untuk penipuan atau pencurian identitas.',
                    [
                        ['keyword' => 'alamat', 'weight' => 1],
                        ['keyword' => 'identitas', 'weight' => 1],
                        ['keyword' => 'sandi', 'weight' => 1],
                        ['keyword' => 'bocor', 'weight' => 1],
                        ['keyword' => 'penipuan', 'weight' => 1],
                    ],
                    0.4,
                    'Data sensitif yang masuk ke sistem publik dapat tercatat di log pelatihan atau terekspos apabila terjadi kebocoran keamanan.',
                ),
            ],
        );

        $this->seedSet(
            'koding-ai',
            9,
            'koding-ai-kelas-9-prompt-disinformasi',
            'Membuat Prompt Efektif dan Deteksi Disinformasi AI',
            'Latihan Koding dan Kecerdasan Artifisial Kelas 9 SMP tentang teknik menyusun prompt efektif, mengenali halusinasi AI, serta mendeteksi deepfake dan disinformasi.',
            30,
            5,
            [
                $this->mc(
                    'Manakah perintah (prompt) berikut yang paling efektif untuk meminta AI membantu belajar materi fotosintesis bagi siswa SMP?',
                    ['Fotosintesis.', 'Jelaskan fotosintesis.', 'Berperanlah sebagai guru IPA SMP. Jelaskan proses fotosintesis dalam 4 poin singkat beserta rumus sederhananya agar mudah dipahami.', 'Tuliskan semua tentang tumbuhan di dunia.'],
                    2,
                    'Prompt yang efektif menyebutkan peran atau konteks, target audiens (SMP), tugas spesifik, serta format keluaran yang diinginkan (4 poin singkat).',
                ),
                $this->mc(
                    'Kondisi ketika model AI generatif memberikan jawaban yang bahasanya terdengar sangat meyakinkan, tetapi faktanya salah atau mengarang sumber buku yang tidak pernah ada disebut ...',
                    ['Halusinasi AI', 'Kompilasi kode', 'Sinkronisasi awan', 'Enkripsi data'],
                    0,
                    'Halusinasi AI terjadi karena model memprediksi rangkaian kata yang terlihat wajar tanpa selalu memverifikasi kebenaran fakta di dunia nyata.',
                ),
                $this->mc(
                    'Video atau rekaman suara tiruan yang dibuat menggunakan AI sehingga seolah-olah seorang tokoh mengucapkan sesuatu yang tidak pernah ia katakan disebut ...',
                    ['Spreadsheet', 'Deepfake', 'Firewall', 'Antivirus'],
                    1,
                    'Teknologi deepfake mampu memanipulasi wajah dan suara seseorang secara realistis dan kerap disalahgunakan untuk menyebar hoaks atau penipuan.',
                ),
                $this->mc(
                    'Kamu melihat gambar berita di media sosial yang menampilkan jembatan terkenal roboh, padahal tidak ada berita resmi dari TV atau situs berita tepercaya. Langkah verifikasi paling tepat adalah ...',
                    ['Langsung membagikan gambar agar teman ikut panik', 'Memeriksa situs berita kredibel, mengecek akun resmi instansi terkait, dan mengamati kejanggalan detail gambar', 'Memotong gambar lalu mengunggah ulang', 'Menulis komentar marah tanpa mengecek'],
                    1,
                    'Gambar buatan AI sering menyebar tanpa sumber resmi dan memiliki kejanggalan detail (seperti teks kacau atau bentuk benda tidak wajar).',
                ),
                $this->mc(
                    'Cara terbaik siswa SMP menggunakan AI generatif dalam mengerjakan proyek penelitian sekolah adalah ...',
                    ['Meminta AI menyusun ide pertanyaan penelitian dan kerangka awal, lalu mencari serta memverifikasi data dari buku atau jurnal resmi', 'Menyuruh AI mengarang seluruh hasil wawancara narasumber', 'Mengumpulkan teks AI mentah-mentah tanpa dibaca', 'Menghindari semua buku pelajaran'],
                    0,
                    'AI tepat dipakai sebagai teman bertukar ide (brainstorming) dan penyusun kerangka, sementara data fakta dan tanggung jawab isi tetap di tangan siswa.',
                ),
                $this->essay(
                    'Ubahlah prompt yang terlalu singkat "Jelaskan pemanasan global" menjadi prompt yang lebih efektif agar hasilnya sesuai untuk bahan belajar siswa kelas 9 SMP!',
                    'Contoh prompt efektif: "Kamu adalah guru IPA SMP. Jelaskan pengertian pemanasan global, 3 penyebab utamanya, dan 3 cara pencegahannya bagi siswa kelas 9 dalam bentuk poin yang mudah diingat."',
                    [
                        ['keyword' => 'smp', 'weight' => 1],
                        ['keyword' => 'poin', 'weight' => 1],
                        ['keyword' => 'penyebab', 'weight' => 1],
                        ['keyword' => 'pencegahan', 'weight' => 1],
                    ],
                    0.5,
                    'Prompt yang baik menyertakan konteks pembaca, batasan jumlah poin, dan struktur jawaban yang jelas sehingga keluaran AI tepat sasaran.',
                ),
                $this->essay(
                    'Sebuah video di media sosial memperlihatkan tokoh publik menawarkan hadiah uang tunai dengan syarat mengklik tautan. Sebutkan tiga tanda atau cara memeriksa apakah video tersebut adalah deepfake AI!',
                    'Pertama, perhatikan kejanggalan gerak bibir, kedipan mata, atau suara yang terdengar datar seperti robot. Kedua, periksa apakah video berasal dari akun resmi terverifikasi. Ketiga, cari konfirmasi di media berita tepercaya atau situs resmi tokoh tersebut.',
                    [
                        ['keyword' => 'bibir', 'weight' => 1],
                        ['keyword' => 'suara', 'weight' => 1],
                        ['keyword' => 'akun', 'weight' => 1],
                        ['keyword' => 'resmi', 'weight' => 1],
                        ['keyword' => 'berita', 'weight' => 1],
                    ],
                    0.4,
                    'Deteksi deepfake dilakukan dengan mengamati kejanggalan visual-audio dan memverifikasi keaslian informasi lewat sumber resmi.',
                ),
            ],
        );
    }

    private function seedPjok(): void
    {
        $this->seedSet(
            'pjok',
            1,
            'pjok-kelas-1-gerak-dasar-kebersihan',
            'Gerak Lokomotor dan Kebersihan Tubuh',
            'Latihan PJOK Kelas 1 SD tentang gerak berjalan, berlari, melompat, sikap tubuh tegak, dan kebiasaan menjaga kebersihan diri.',
            15,
            1,
            [
                $this->mc(
                    'Gerakan berpindah tempat dari satu titik ke titik lain seperti berjalan dan berlari disebut gerak ...',
                    ['Lokomotor', 'Nonlokomotor', 'Statis', 'Diam'],
                    0,
                    'Gerak lokomotor adalah gerak tubuh yang membuat badan berpindah tempat, seperti berjalan, berlari, dan melompat.',
                ),
                $this->mc(
                    'Saat berjalan dengan sikap tubuh yang benar, pandangan mata sebaiknya diarahkan ke ...',
                    ['Bawah tanah', 'Depan', 'Samping kiri', 'Belakang'],
                    1,
                    'Memandang lurus ke depan membantu menjaga keseimbangan badan dan melihat rintangan di jalan.',
                ),
                $this->mc(
                    'Benda yang kita gunakan untuk membersihkan gigi setelah makan dan sebelum tidur adalah ...',
                    ['Sisir rambut', 'Sikat dan pasta gigi', 'Handuk mandi', 'Gunting kuku'],
                    1,
                    'Menggosok gigi dengan sikat dan pasta gigi membersihkan sisa makanan dan mencegah gigi berlubang.',
                ),
                $this->mc(
                    'Sebelum masuk ke kolam renang yang dangkal, hal pertama yang wajib dilakukan anak kelas 1 adalah ...',
                    ['Berlari kencang di tepi kolam', 'Makan banyak makanan pedas', 'Melakukan pemanasan dan didampingi guru atau orang tua', 'Melompat ke bagian air yang dalam'],
                    2,
                    'Pemanasan membuat otot siap bergerak dan pendampingan orang dewasa menjaga keselamatan selama di air.',
                ),
                $this->mc(
                    'Contoh gerak melompat menirukan hewan di halaman sekolah adalah menirukan lompatan ...',
                    ['Cacing', 'Katak', 'Siput', 'Ular'],
                    1,
                    'Katak bergerak dengan melompat menggunakan kedua kaki belakang sehingga sering dijadikan permainan gerak dasar.',
                ),
                $this->essay(
                    'Sebutkan tiga contoh gerak lokomotor (gerak berpindah tempat) yang sering kamu lakukan saat bermain!',
                    'Tiga contoh gerak lokomotor adalah berjalan, berlari, dan melompat.',
                    [
                        ['keyword' => 'berjalan', 'weight' => 1],
                        ['keyword' => 'berlari', 'weight' => 1],
                        ['keyword' => 'melompat', 'weight' => 1],
                    ],
                    0.5,
                    'Berjalan, berlari, melompat, dan meloncat merupakan gerak lokomotor dasar yang melatih kekuatan kaki.',
                ),
                $this->essay(
                    'Kapan saja kita harus mencuci tangan memakai sabun dan air mengalir? Sebutkan dua waktu yang tepat!',
                    'Kita harus mencuci tangan memakai sabun sebelum makan, setelah buang air di toilet, dan setelah bermain di luar rumah.',
                    [
                        ['keyword' => 'makan', 'weight' => 1],
                        ['keyword' => 'toilet', 'weight' => 1],
                        ['keyword' => 'bermain', 'weight' => 1],
                        ['keyword' => 'sabun', 'weight' => 1],
                    ],
                    0.5,
                    'Mencuci tangan dengan sabun membunuh kuman penyebab sakit perut dan penyakit menular.',
                ),
            ],
        );

        $this->seedSet(
            'pjok',
            2,
            'pjok-kelas-2-keseimbangan-kebugaran-dasar',
            'Gerak Nonlokomotor, Keseimbangan, dan Lingkungan Sehat',
            'Latihan PJOK Kelas 2 SD tentang gerak di tempat, keseimbangan tubuh, melempar-menangkap bola, pemanasan, dan kebersihan lingkungan.',
            15,
            2,
            [
                $this->mc(
                    'Gerakan membungkuk, menekuk lutut, dan memutar lengan tanpa berpindah tempat termasuk gerak ...',
                    ['Lokomotor', 'Nonlokomotor', 'Lari cepat', 'Renang'],
                    1,
                    'Gerak nonlokomotor dilakukan di tempat tanpa memindahkan posisi kaki ke tempat lain.',
                ),
                $this->mc(
                    'Gerakan berdiri dengan satu kaki sambil merentangkan kedua tangan ke samping melatih ...',
                    ['Keseimbangan', 'Kecepatan lari', 'Kekuatan suara', 'Tinggi badan'],
                    0,
                    'Menumpu pada satu kaki dan merentangkan tangan melatih keseimbangan tubuh agar tidak mudah jatuh.',
                ),
                $this->mc(
                    'Saat menangkap bola yang dilempar teman, kedua tangan sebaiknya ...',
                    ['Disembunyikan di belakang punggung', 'Dibuka menghadap arah datangnya bola', 'Ditutup rapat menjadi kepalan', 'Diangkat tinggi di atas kepala terus'],
                    1,
                    'Membuka kedua telapak tangan ke arah datangnya bola memudahkan bola tertangkap dengan aman.',
                ),
                $this->mc(
                    'Ruang kelas yang sehat memiliki jendela yang dibuka pada pagi hari agar ...',
                    ['Debu jalanan berkumpul di meja', 'Udara segar dan cahaya matahari bisa masuk', 'Suara bising terdengar lebih keras', 'Ruangan menjadi gelap'],
                    1,
                    'Pertukaran udara dan cahaya matahari membuat kelas terasa segar, terang, dan tidak lembap.',
                ),
                $this->mc(
                    'Gerakan menggantung di palang tunggal rendah dengan tangan lurus membantu melatih kekuatan otot ...',
                    ['Leher dan telinga', 'Lengan dan bahu', 'Pipi dan dagu', 'Kaki dan tumit'],
                    1,
                    'Menahan berat badan saat menggantung melatih kekuatan genggaman tangan, lengan, dan bahu.',
                ),
                $this->essay(
                    'Mengapa kita harus melakukan gerakan pemanasan sebelum mulai berolahraga?',
                    'Pemanasan membuat otot dan sendi menjadi lebih lentur serta siap bergerak sehingga tubuh tidak mudah cedera atau kram saat berolahraga.',
                    [
                        ['keyword' => 'otot', 'weight' => 1],
                        ['keyword' => 'lentur', 'weight' => 1],
                        ['keyword' => 'cedera', 'weight' => 2],
                        ['keyword' => 'siap', 'weight' => 1],
                    ],
                    0.4,
                    'Pemanasan menaikkan suhu tubuh secara perlahan dan mengurangi risiko keseleo atau otot tertarik.',
                ),
                $this->essay(
                    'Jelaskan cara melakukan sikap keseimbangan berdiri satu kaki (sikap kapal terbang) dengan benar!',
                    'Berdiri tegak lalu angkat satu kaki lurus ke belakang, condongkan badan ke depan, rentangkan kedua tangan ke samping untuk menjaga keseimbangan, dan arahkan pandangan ke depan.',
                    [
                        ['keyword' => 'satu kaki', 'weight' => 1],
                        ['keyword' => 'belakang', 'weight' => 1],
                        ['keyword' => 'tangan', 'weight' => 1],
                        ['keyword' => 'rentang', 'weight' => 1],
                    ],
                    0.5,
                    'Merentangkan lengan membantu menjaga titik keseimbangan badan saat bertumpu pada satu kaki.',
                ),
            ],
        );

        $this->seedSet(
            'pjok',
            3,
            'pjok-kelas-3-manipulatif-kelincahan',
            'Gerak Manipulatif, Senam Lantai Dasar, dan Istirahat Sehat',
            'Latihan PJOK Kelas 3 SD mengenai gerak manipulatif dengan bola, senam lantai dasar memakai matras, latihan kelincahan, dan pentingnya istirahat.',
            20,
            3,
            [
                $this->mc(
                    'Gerakan menendang bola, memukul bola kasti, dan memantulkan bola termasuk gerak dasar ...',
                    ['Lokomotor', 'Nonlokomotor', 'Manipulatif', 'Statis'],
                    2,
                    'Gerak manipulatif adalah keterampilan menggerakkan tubuh sambil memainkan atau mengendalikan suatu benda seperti bola.',
                ),
                $this->mc(
                    'Latihan berlari melewati rintangan kun secara berkelok-kelok (zig-zag) bertujuan melatih ...',
                    ['Kelincahan', 'Daya ingat', 'Kelenturan jari', 'Suara napas'],
                    0,
                    'Lari zig-zag melatih tubuh mengubah arah gerak dengan cepat dan tepat tanpa kehilangan keseimbangan.',
                ),
                $this->mc(
                    'Ketika melakukan gerakan guling ke depan pada senam lantai, bagian tubuh yang pertama menyentuh matras setelah kedua tangan adalah ...',
                    ['Ubun-ubun kepala', 'Tengkuk atau pundak belakang', 'Lutut kaki', 'Dagu depan'],
                    1,
                    'Dagu ditempelkan ke dada sehingga tengkuk menyentuh matras terlebih dahulu dan leher terhindar dari cedera.',
                ),
                $this->mc(
                    'Waktu tidur malam yang baik untuk siswa kelas 3 SD agar tubuh bugar saat belajar adalah sekitar ...',
                    ['3 sampai 4 jam', '5 jam', '9 sampai 10 jam', '15 jam'],
                    2,
                    'Anak usia sekolah dasar membutuhkan tidur malam sekitar 9 hingga 10 jam untuk pemulihan tenaga dan pertumbuhan.',
                ),
                $this->mc(
                    'Setelah selesai berolahraga, kita melakukan gerakan pendinginan agar ...',
                    ['Detak jantung dan suhu tubuh kembali normal perlahan', 'Otot menjadi kaku mendadak', 'Napasku semakin terengah-engah', 'Tubuh langsung berkeringat lebih deras'],
                    0,
                    'Pendinginan menurunkan frekuensi napas dan detak jantung secara bertahap serta melemaskan otot setelah bekerja keras.',
                ),
                $this->essay(
                    'Apa fungsi matras saat melakukan latihan senam lantai seperti berguling ke depan?',
                    'Matras berfungsi sebagai alas empuk untuk menahan benturan tubuh ke lantai sehingga punggung dan kepala aman dari cedera.',
                    [
                        ['keyword' => 'empuk', 'weight' => 1],
                        ['keyword' => 'benturan', 'weight' => 1],
                        ['keyword' => 'aman', 'weight' => 1],
                        ['keyword' => 'cedera', 'weight' => 1],
                    ],
                    0.5,
                    'Senam lantai selalu membutuhkan matras rata dan bersih demi keselamatan persendian dan tulang belakang.',
                ),
                $this->essay(
                    'Sebutkan dua manfaat tidur dan istirahat yang cukup bagi kesehatan anak sekolah dasar!',
                    'Tidur yang cukup membuat tubuh kembali segar dan berenergi di pagi hari, membantu proses pertumbuhan tubuh, serta menjaga fokus dan konsentrasi saat belajar di kelas.',
                    [
                        ['keyword' => 'segar', 'weight' => 1],
                        ['keyword' => 'pertumbuhan', 'weight' => 1],
                        ['keyword' => 'konsentrasi', 'weight' => 1],
                        ['keyword' => 'energi', 'weight' => 1],
                    ],
                    0.5,
                    'Istirahat berkualitas mendukung pemulihan otot, daya tahan tubuh, dan kesiapan belajar siswa.',
                ),
            ],
        );

        $this->seedSet(
            'pjok',
            4,
            'pjok-kelas-4-permainan-bola-kebugaran',
            'Permainan Bola, Bela Diri Dasar, dan Daya Tahan Tubuh',
            'Latihan PJOK Kelas 4 SD tentang teknik dasar permainan bola kecil dan besar, kuda-kuda pencak silat, daya tahan fisik, serta penanganan cedera ringan.',
            20,
            4,
            [
                $this->mc(
                    'Pada permainan bola kasti, teknik melempar bola agar melambung tinggi ke arah teman yang jauh disebut lemparan ...',
                    ['Mendatar', 'Melambung', 'Menyusur tanah', 'Memantul'],
                    1,
                    'Lemparan melambung membentuk lintasan lengkung ke atas sehingga bola dapat menjangkau jarak yang lebih jauh.',
                ),
                $this->mc(
                    'Untuk mengoper bola ke teman yang berjarak dekat dalam permainan sepak bola dengan arah yang akurat, bagian kaki yang biasa digunakan adalah ...',
                    ['Tumit belakang', 'Kaki bagian dalam', 'Ujung jari kaki', 'Lutut'],
                    1,
                    'Permukaan kaki bagian dalam cukup lebar dan rata sehingga memudahkan mengarahkan bola tepat ke sasaran.',
                ),
                $this->mc(
                    'Sikap dasar dalam pencak silat yang berfungsi memperkokoh posisi berdiri agar tidak mudah dijatuhkan lawan adalah ...',
                    ['Sikap duduk', 'Sikap kuda-kuda', 'Sikap berbaring', 'Sikap meloncat'],
                    1,
                    'Kuda-kuda dilakukan dengan menekuk lutut dan menempatkan kaki secara kokoh sebagai tumpuan gerak menyerang atau bertahan.',
                ),
                $this->mc(
                    'Olahraga ringan seperti joging atau bersepeda santai selama 20 menit sangat baik untuk melatih daya tahan ...',
                    ['Jantung dan paru-paru', 'Kuku jari', 'Mata dan telinga', 'Gigi geraham'],
                    0,
                    'Aktivitas aerobik seperti joging memperkuat kerja jantung dan kapasitas paru-paru dalam menyalurkan oksigen ke seluruh tubuh.',
                ),
                $this->mc(
                    'Jika seorang teman terjatuh saat bermain dan lututnya mengalami luka lecet ringan, tindakan pertama yang benar adalah ...',
                    ['Menggosok luka dengan tanah bersih', 'Membersihkan luka dengan air bersih mengalir lalu mengoleskan antiseptik', 'Menutup luka kotor langsung dengan selotip hitam', 'Membiarkan luka tanpa dicuci'],
                    1,
                    'Membersihkan luka dengan air mengalir menghilangkan kotoran, lalu antiseptik mencegah infeksi kuman.',
                ),
                $this->essay(
                    'Sebutkan tiga teknik dasar yang harus dikuasai dalam permainan bola kasti!',
                    'Tiga teknik dasar dalam permainan bola kasti adalah melempar bola, menangkap bola, dan memukul bola menggunakan tongkat pemukul.',
                    [
                        ['keyword' => 'melempar', 'weight' => 1],
                        ['keyword' => 'menangkap', 'weight' => 1],
                        ['keyword' => 'memukul', 'weight' => 1],
                    ],
                    0.5,
                    'Penguasaan lempar, tangkap, pukul, serta berlari menuju tiang hinggap menentukan keberhasilan tim kasti.',
                ),
                $this->essay(
                    'Jika kaki temanmu mengalami memar akibat terbentur bola saat bermain, pertolongan pertama apa yang sebaiknya diberikan?',
                    'Segera hentikan permainan dan istirahatkan kaki yang sakit, lalu tempelkan kompres dingin atau es yang dibungkus kain pada bagian memar untuk mengurangi bengkak dan nyeri.',
                    [
                        ['keyword' => 'istirahat', 'weight' => 1],
                        ['keyword' => 'kompres', 'weight' => 1],
                        ['keyword' => 'dingin', 'weight' => 1],
                        ['keyword' => 'bengkak', 'weight' => 1],
                    ],
                    0.5,
                    'Kompres dingin mempersempit pembuluh darah di area memar sehingga pembengkakan dan rasa sakit berkurang.',
                ),
            ],
        );

        $this->seedSet(
            'pjok',
            5,
            'pjok-kelas-5-atletik-senam-kesehatan',
            'Atletik Dasar, Senam Ketangkasan, dan Bahaya Rokok',
            'Latihan PJOK Kelas 5 SD tentang lompat jauh, passing bawah bola voli, gerak berirama, renang gaya dada, dan bahaya merokok.',
            25,
            5,
            [
                $this->mc(
                    'Dalam melakukan lompat jauh, kaki yang digunakan untuk menolak pada papan tumpuan adalah ...',
                    ['Kedua kaki bersama-sama sambil duduk', 'Salah satu kaki yang paling kuat', 'Kedua tangan di atas papan', 'Lutut kaki kiri dan kanan'],
                    1,
                    'Tolakan lompat jauh dilakukan dengan satu kaki terkuat agar dorongan tubuh ke depan dan ke atas berlangsung maksimal.',
                ),
                $this->mc(
                    'Gerakan menerima bola dari servis lawan dalam permainan bola voli dengan merapatkan kedua lengan lurus ke depan disebut ...',
                    ['Passing bawah', 'Servis atas', 'Smash keras', 'Dribble bola'],
                    0,
                    'Passing bawah dilakukan dengan perkenaan bola pada lengan bawah yang rapat dan lurus untuk mengoper bola ke rekan setim.',
                ),
                $this->mc(
                    'Unsur utama yang harus diperhatikan agar gerak berirama terlihat kompak saat dilakukan berkelompok adalah ...',
                    ['Kesesuaian gerakan dengan ketukan musik atau hitungan', 'Suara teriakan paling keras', 'Warna sepatu yang berbeda-beda', 'Kecepatan berlari keluar barisan'],
                    0,
                    'Senam atau gerak berirama mengutamakan keselarasan langkah kaki dan ayunan lengan mengikuti irama musik.',
                ),
                $this->mc(
                    'Gerakan kaki pada renang gaya dada sering disamakan dengan gerakan kaki hewan ...',
                    ['Kuda', 'Katak', 'Burung elang', 'Ular'],
                    1,
                    'Pada renang gaya dada, kedua lutut ditekuk, dibuka ke samping, lalu didorong ke belakang dan dirapatkan kembali seperti renang katak.',
                ),
                $this->mc(
                    'Zat beracun di dalam asap rokok yang membuat seseorang menjadi kecanduan dan merusak pembuluh darah adalah ...',
                    ['Oksigen', 'Nikotin', 'Vitamin C', 'Kalsium'],
                    1,
                    'Nikotin memicu kecanduan, sedangkan tar dan karbon monoksida merusak jaringan paru-paru serta menghambat aliran oksigen.',
                ),
                $this->essay(
                    'Sebutkan empat tahapan gerak dalam melakukan lompat jauh secara berurutan!',
                    'Empat tahapan gerak lompat jauh secara berurutan adalah awalan (berlari), tolakan pada papan tumpuan, melayang di udara, dan mendarat dengan kedua kaki di bak pasir.',
                    [
                        ['keyword' => 'awalan', 'weight' => 1],
                        ['keyword' => 'tolakan', 'weight' => 1],
                        ['keyword' => 'melayang', 'weight' => 1],
                        ['keyword' => 'mendarat', 'weight' => 1],
                    ],
                    0.5,
                    'Keempat fase lompat jauh harus menyatu dengan mulus untuk menghasilkan jarak lompatan terjauh dan pendaratan aman.',
                ),
                $this->essay(
                    'Sebutkan dua bahaya rokok dan asap rokok bagi kesehatan organ pernapasan manusia!',
                    'Asap rokok dapat menyebabkan radang saluran napas (bronkitis) dengan gejala batuk kronis dan sesak napas, serta meningkatkan risiko kerusakan paru-paru dan kanker paru.',
                    [
                        ['keyword' => 'paru', 'weight' => 1],
                        ['keyword' => 'batuk', 'weight' => 1],
                        ['keyword' => 'sesak', 'weight' => 1],
                        ['keyword' => 'kanker', 'weight' => 1],
                    ],
                    0.5,
                    'Menghindari rokok dan asap rokok melindungi diri sendiri serta orang di sekitar sebagai perokok pasif.',
                ),
            ],
        );

        $this->seedSet(
            'pjok',
            6,
            'pjok-kelas-6-permainan-renang-p3k',
            'Kombinasi Gerak Permainan, Renang, dan Kesehatan Pubertas',
            'Latihan PJOK Kelas 6 SD mengenai teknik dasar bola basket, start jongkok lari jarak pendek, keselamatan di kolam renang, serta kebersihan diri masa pubertas.',
            25,
            6,
            [
                $this->mc(
                    'Dalam permainan bola basket, teknik mengoper bola lurus setinggi dada dengan kedua tangan ke arah teman disebut ...',
                    ['Bounce pass', 'Chest pass', 'Overhead pass', 'Lay-up'],
                    1,
                    'Chest pass adalah umpan datar setinggi dada yang cepat dan akurat untuk jarak dekat hingga menengah.',
                ),
                $this->mc(
                    'Jenis start yang digunakan oleh pelari jarak pendek (sprint 60 meter atau 100 meter) adalah ...',
                    ['Start melayang', 'Start berdiri', 'Start jongkok', 'Start duduk'],
                    2,
                    'Start jongkok memberi tolakan kaki awal yang kuat agar pelari segera mencapai kecepatan tinggi sejak garis start.',
                ),
                $this->mc(
                    'Saat melakukan guling belakang pada senam lantai, posisi kedua telapak tangan diletakkan di samping telinga menghadap ke atas untuk ...',
                    ['Menutup kedua mata agar tidak silau', 'Menolakkan badan saat punggung berguling ke belakang', 'Menjaga agar sepatu tidak lepas', 'Mengukur lebar matras'],
                    1,
                    'Tolakan kedua tangan di samping kepala membantu mengangkat bahu sehingga leher tidak terbebani berat tubuh.',
                ),
                $this->mc(
                    'Salah satu aturan keselamatan penting di area kolam renang adalah tidak berlari di pinggir kolam karena ...',
                    ['Lantai kolam yang basah licin dapat menyebabkan terpeleset dan cedera kepala', 'Air kolam bisa langsung menguap habis', 'Baju renang menjadi terlalu berat', 'Peluit penjaga kolam tidak terdengar'],
                    0,
                    'Area pinggir kolam selalu basah sehingga berlari sangat berisiko membuat kaki tergelincir dan membentur lantai keras.',
                ),
                $this->mc(
                    'Memasuki masa pubertas, kelenjar keringat menjadi lebih aktif. Kebiasaan menjaga kebersihan tubuh yang tepat setiap hari adalah ...',
                    ['Mengenakan pakaian yang basah oleh keringat seharian', 'Mandi dua kali sehari dengan sabun dan mengganti pakaian dalam yang bersih', 'Tidak pernah mencuci rambut setelah olahraga', 'Menyemprotkan parfum tanpa mandi'],
                    1,
                    'Mandi teratur dan mengganti pakaian bersih berbahan menyerap keringat mencegah bau badan serta gangguan kulit.',
                ),
                $this->essay(
                    'Tuliskan urutan aba-aba pada start jongkok lari jarak pendek dan gerakan yang dilakukan pelari pada tiap aba-aba!',
                    'Pertama aba-aba "Bersedia", pelari menempatkan kaki di blok start dan berlutut dengan tangan di belakang garis start. Kedua aba-aba "Siap", pelari mengangkat pinggul lebih tinggi dari bahu. Ketiga aba-aba "Ya" atau bunyi pistol, pelari menolak kuat dan berlari secepatnya.',
                    [
                        ['keyword' => 'bersedia', 'weight' => 1],
                        ['keyword' => 'siap', 'weight' => 1],
                        ['keyword' => 'ya', 'weight' => 1],
                        ['keyword' => 'pinggul', 'weight' => 1],
                        ['keyword' => 'lari', 'weight' => 1],
                    ],
                    0.4,
                    'Ketepatan mendengar dan merespons tiga aba-aba start jongkok memberi keuntungan waktu pada awal perlombaan sprint.',
                ),
                $this->essay(
                    'Mengapa siswa dilarang bercanda dengan saling mendorong teman ke kolam renang yang dalam?',
                    'Mendorong teman secara tiba-tiba sangat berbahaya karena korban bisa terpeleset membentur tepi kolam, panik saat masuk air, kemasukan air, hingga berisiko tenggelam jika belum mahir berenang.',
                    [
                        ['keyword' => 'terpeleset', 'weight' => 1],
                        ['keyword' => 'membentur', 'weight' => 1],
                        ['keyword' => 'panik', 'weight' => 1],
                        ['keyword' => 'tenggelam', 'weight' => 2],
                    ],
                    0.4,
                    'Keselamatan di kolam renang menuntut sikap tertib, saling menjaga, dan tidak melakukan gurauan fisik di dekat air.',
                ),
            ],
        );

        $this->seedSet(
            'pjok',
            7,
            'pjok-kelas-7-permainan-bola-atletik-gizi',
            'Permainan Bola Besar-Kecil, Atletik, dan Pola Makan Sehat',
            'Latihan PJOK Kelas 7 SMP mengenai teknik permainan bola, bulu tangkis, lari estafet, kebugaran jasmani, dan gizi seimbang remaja.',
            25,
            7,
            [
                $this->mc(
                    'Dalam permainan bulu tangkis, cara memegang raket yang paling umum digunakan untuk memukul kok dari sisi kanan (bagi pemain tangan kanan) seperti berjabat tangan adalah pegangan ...',
                    ['Backhand grip', 'Forehand grip', 'American grip', 'Penhold grip'],
                    1,
                    'Pegangan forehand (seperti berjabat tangan) menghasilkan ayunan pergelangan tangan yang luwes dan kuat untuk pukulan sisi dominan.',
                ),
                $this->mc(
                    'Pada perlombaan lari sambung (estafet) 4 x 100 meter, kesalahan yang paling sering menyebabkan tim didiskualifikasi adalah ...',
                    ['Pelari memakai sepatu olahraga', 'Tongkat estafet jatuh atau diserahkan di luar zona pergantian', 'Pelari menatap garis finis di depan', 'Keempat pelari mengenakan seragam sama'],
                    1,
                    'Penyerahan tongkat estafet wajib dilakukan di dalam zona pergantian (change-over zone) sepanjang 20 meter dan tongkat tidak boleh menghalangi pelari lain.',
                ),
                $this->mc(
                    'Gerakan latihan kebugaran jasmani dengan posisi telungkup lalu mendorong tubuh naik turun menggunakan kedua lengan melatih kekuatan otot ...',
                    ['Betis dan pergelangan kaki', 'Lengan, bahu, dan dada', 'Otot wajah', 'Leher samping'],
                    1,
                    'Latihan push-up menumpukan beban tubuh bagian atas pada otot trisep lengan, bahu depan, dan otot dada.',
                ),
                $this->mc(
                    'Zat gizi yang berperan utama sebagai sumber tenaga cepat untuk aktivitas gerak dan olahraga siswa SMP adalah ...',
                    ['Karbohidrat', 'Vitamin D', 'Kalsium', 'Air putih'],
                    0,
                    'Karbohidrat dari nasi, roti gandum, jagung, atau umbi diolah tubuh menjadi glukosa sebagai bahan bakar utama otot.',
                ),
                $this->mc(
                    'Saat menerima bola lambung tinggi dari kiper dalam permainan sepak bola, bagian tubuh yang paling aman dan mudah digunakan untuk mengontrol bola agar jatuh di depan kaki adalah ...',
                    ['Kedua telapak tangan', 'Paha atau kaki bagian dalam', 'Punggung bawah', 'Siku lengan'],
                    1,
                    'Pemain selain kiper dilarang menyentuh bola dengan tangan atau lengan; paha dan kaki bagian dalam efektif meredam pantulan bola.',
                ),
                $this->essay(
                    'Jelaskan perbedaan otot yang dilatih oleh gerakan push-up dan sit-up dalam latihan kebugaran jasmani!',
                    'Gerakan push-up melatih kekuatan otot lengan, bahu, dan dada. Sementara itu, gerakan sit-up melatih kekuatan serta daya tahan otot perut.',
                    [
                        ['keyword' => 'push-up', 'weight' => 1],
                        ['keyword' => 'lengan', 'weight' => 1],
                        ['keyword' => 'dada', 'weight' => 1],
                        ['keyword' => 'sit-up', 'weight' => 1],
                        ['keyword' => 'perut', 'weight' => 1],
                    ],
                    0.5,
                    'Setiap jenis latihan kekuatan menargetkan kelompok otot berbeda agar kebugaran tubuh berkembang seimbang.',
                ),
                $this->essay(
                    'Sebutkan minimal empat kelompok zat gizi utama yang dibutuhkan dalam menu makanan bergizi seimbang setiap hari beserta satu contoh bahan makanannya!',
                    'Empat zat gizi utama tersebut adalah karbohidrat (contoh: nasi atau kentang), protein (contoh: ikan, telur, atau tempe), vitamin dan mineral (contoh: sayuran hijau dan buah), serta lemak sehat (contoh: alpukat atau minyak zaitun).',
                    [
                        ['keyword' => 'karbohidrat', 'weight' => 1],
                        ['keyword' => 'protein', 'weight' => 1],
                        ['keyword' => 'vitamin', 'weight' => 1],
                        ['keyword' => 'lemak', 'weight' => 1],
                    ],
                    0.5,
                    'Pola makan bergizi seimbang memastikan tubuh memiliki energi cukup, sel tubuh beregenerasi, dan daya tahan terjaga.',
                ),
            ],
        );

        $this->seedSet(
            'pjok',
            8,
            'pjok-kelas-8-kebugaran-senam-pergaulan',
            'Latihan Kebugaran Jasmani, Senam Irama, dan Pergaulan Sehat',
            'Latihan PJOK Kelas 8 SMP tentang peran posisi pemain bola voli, komponen kelincahan kebugaran jasmani, pernapasan renang gaya dada, dan pergaulan sehat remaja.',
            25,
            8,
            [
                $this->mc(
                    'Dalam permainan bola voli, pemain yang bertugas khusus mengatur arah serangan dengan memberikan umpan lambung matang kepada pemukul (smasher) disebut ...',
                    ['Libero', 'Tosser atau setter', 'Blocker', 'Server'],
                    1,
                    'Tosser (setter) biasanya menyentuh bola kedua untuk mengarahkan umpan akurat dengan teknik passing atas ke spiker.',
                ),
                $this->mc(
                    'Kemampuan seseorang menempuh jarak tertentu dalam waktu sesingkat-singkatnya pada komponen kebugaran jasmani disebut ...',
                    ['Kelentukan', 'Kecepatan', 'Keseimbangan', 'Koordinasi'],
                    1,
                    'Kecepatan (speed) diukur dari kemampuan berpindah tempat atau menggerakkan anggota tubuh secara cepat dalam waktu minimal.',
                ),
                $this->mc(
                    'Pada latihan senam irama, gerakan mengayun lengan ke depan dan belakang secara bergantian sambil melangkah beriringan melatih ...',
                    ['Koordinasi gerak dan kelenturan', 'Kekakuan sendi lutut', 'Daya tahan menahan napas', 'Kekuatan pukulan tangan'],
                    0,
                    'Senam irama memadukan langkah kaki, ayunan lengan, dan ketukan musik untuk melatih kelenturan serta koordinasi gerak.',
                ),
                $this->mc(
                    'Dalam renang gaya dada, gerakan mengambil napas dilakukan pada saat ...',
                    ['Kepala terangkat keluar dari permukaan air setelah tarikan lengan', 'Kedua kaki menendang ke belakang di dasar kolam', 'Wajah menunduk menghadap dasar kolam', 'Tubuh meluncur lurus sebelum kayuhan tangan'],
                    0,
                    'Saat kedua tangan menarik air ke arah dada, bahu dan kepala terangkat ke permukaan sehingga perenang dapat menghirup udara lewat mulut.',
                ),
                $this->mc(
                    'Manakah di antara perilaku berikut yang mencerminkan pergaulan sehat bagi pelajar SMP?',
                    ['Mengikuti kegiatan ekstrakurikuler olahraga atau pramuka bersama teman sebaya', 'Ikut nongkrong hingga larut malam tanpa izin orang tua', 'Mencoba merokok karena diajak teman satu kelas', 'Menyebarkan foto aib teman di grup obrolan'],
                    0,
                    'Bergabung dalam kegiatan positif dan saling menghormati menjaga remaja dari risiko pergaulan bebas serta kenakalan remaja.',
                ),
                $this->essay(
                    'Jelaskan kapan perenang gaya dada menghirup napas dan kapan membuang napas selama berenang!',
                    'Perenang gaya dada menghirup napas melalui mulut ketika kepala dan bahu terangkat ke permukaan air saat tarikan lengan. Setelah itu, kepala kembali masuk ke air saat meluncur dan perenang membuang napas perlahan melalui hidung atau mulut di dalam air.',
                    [
                        ['keyword' => 'mulut', 'weight' => 1],
                        ['keyword' => 'permukaan', 'weight' => 1],
                        ['keyword' => 'air', 'weight' => 1],
                        ['keyword' => 'membuang', 'weight' => 1],
                    ],
                    0.5,
                    'Mengatur ritme tarikan dan buangan napas menjaga perenang tidak cepat lelah dan tubuh tetap meluncur seimbang.',
                ),
                $this->essay(
                    'Sebutkan dua cara menjaga pergaulan yang sehat di lingkungan sekolah dan tempat tinggal bagi remaja SMP!',
                    'Pertama, memilih teman dan lingkungan kegiatan yang positif seperti klub olahraga, seni, atau belajar kelompok. Kedua, berani menolak ajakan teman yang melanggar aturan atau merugikan kesehatan seperti merokok dan membolos.',
                    [
                        ['keyword' => 'positif', 'weight' => 1],
                        ['keyword' => 'menolak', 'weight' => 1],
                        ['keyword' => 'kegiatan', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                    ],
                    0.5,
                    'Ketegasan sikap dan pemilihan aktivitas bermanfaat merupakan benteng utama dalam membangun pergaulan sehat.',
                ),
            ],
        );

        $this->seedSet(
            'pjok',
            9,
            'pjok-kelas-9-strategi-permainan-p3k-narkoba',
            'Taktik Permainan, Pengukuran Kebugaran, dan Pencegahan NAPZA',
            'Latihan PJOK Kelas 9 SMP mengenai strategi bertahan dan menyerang dalam olahraga beregu, bela diri, perhitungan denyut nadi latihan, P3K, dan bahaya NAPZA.',
            30,
            9,
            [
                $this->mc(
                    'Pola pertahanan dalam permainan bola basket atau sepak bola di mana setiap pemain bertahan menjaga satu pemain lawan secara khusus disebut ...',
                    ['Zone defense', 'Man-to-man defense', 'Fast break', 'Counter attack'],
                    1,
                    'Man-to-man defense menugaskan setiap pemain bertahan untuk mengawal pergerakan satu pemain lawan tertentu di lapangan.',
                ),
                $this->mc(
                    'Dalam bela diri pencak silat, usaha membela diri dengan memindahkan posisi tubuh atau anggota badan dari lintasan serangan lawan tanpa menyentuh anggota tubuh lawan disebut ...',
                    ['Tangkisan', 'Elakan', 'Tendangan', 'Pukulan'],
                    1,
                    'Elakan menghindari serangan dengan memindahkan sasaran (geser, mundur, atau merendah), sedangkan tangkisan menahan serangan dengan kontak langsung.',
                ),
                $this->mc(
                    'Setelah melakukan lari kebugaran, seorang siswa SMP meraba denyut nadi di pergelangan tangannya selama 15 detik dan menghitung 35 denyutan. Berapakah denyut nadi siswa tersebut per menit (BPM)?',
                    ['70 denyut/menit', '105 denyut/menit', '140 denyut/menit', '175 denyut/menit'],
                    2,
                    'Denyut nadi per menit (60 detik) dihitung dengan mengalikan hasil hitungan 15 detik dengan 4: 35 x 4 = 140 denyut per menit.',
                ),
                $this->mc(
                    'Jika ada teman yang tiba-tiba pusing lalu pingsan saat upacara bendera di lapangan panas, langkah pertolongan pertama yang paling tepat adalah ...',
                    ['Mengerumuni korban rapat-rapat agar tidak terlihat', 'Memindahkan korban ke tempat teduh, melonggarkan kerah baju, dan meninggikan kaki sedikit', 'Langsung memberi minum saat korban masih tidak sadar penuh', 'Menarik tubuh korban berdiri paksa'],
                    1,
                    'Tempat teduh, pakaian longgar, dan posisi kaki sedikit lebih tinggi membantu memperlancar aliran darah menuju otak.',
                ),
                $this->mc(
                    'Berikut ini yang merupakan dampak hukum dan sosial dari penyalahgunaan narkotika dan zat adiktif (NAPZA) bagi pelajar adalah ...',
                    ['Mendapat beasiswa prestasi olahraga nasional', 'Menghancurkan masa depan pendidikan serta berisiko terkena sanksi pidana berat', 'Meningkatkan kecerdasan logika secara permanen', 'Menjadikan tubuh kebal terhadap semua penyakit'],
                    1,
                    'Penyalahgunaan NAPZA merusak fungsi saraf, memicu kecanduan, meruntuhkan prestasi sekolah, dan melanggar undang-undang narkotika.',
                ),
                $this->essay(
                    'Jelaskan langkah cara mengukur denyut nadi sendiri setelah berolahraga menggunakan metode 15 detik!',
                    'Tempelkan ujung jari telunjuk dan jari tengah pada bagian dalam pergelangan tangan atau sisi leher untuk merasakan detak nadi. Hitung jumlah denyutan selama 15 detik menggunakan stopwatch, lalu kalikan hasilnya dengan angka 4 untuk memperoleh denyut nadi per menit.',
                    [
                        ['keyword' => 'pergelangan', 'weight' => 1],
                        ['keyword' => '15 detik', 'weight' => 1],
                        ['keyword' => '4', 'weight' => 1],
                        ['keyword' => 'menit', 'weight' => 1],
                    ],
                    0.5,
                    'Pengukuran denyut nadi membantu mengetahui apakah intensitas latihan sudah berada di zona aman atau berlebihan.',
                ),
                $this->essay(
                    'Sebutkan dua dampak buruk penyalahgunaan NAPZA terhadap kesehatan tubuh dan masa depan seorang remaja!',
                    'Pertama, NAPZA merusak sistem saraf pusat dan otak serta menimbulkan kecanduan berat dan gangguan organ seperti hati dan jantung. Kedua, penyalahgunaan NAPZA merusak konsentrasi belajar, menghancurkan prestasi sekolah, dan berisiko terjerat masalah hukum.',
                    [
                        ['keyword' => 'saraf', 'weight' => 1],
                        ['keyword' => 'otak', 'weight' => 1],
                        ['keyword' => 'kecanduan', 'weight' => 1],
                        ['keyword' => 'prestasi', 'weight' => 1],
                        ['keyword' => 'hukum', 'weight' => 1],
                    ],
                    0.4,
                    'Menjauhi NAPZA adalah langkah wajib menjaga kesehatan fisik, kejernihan berpikir, dan cita-cita masa depan.',
                ),
            ],
        );
    }

    private function seedSeniBudaya(): void
    {
        $this->seedSet(
            'seni-budaya',
            1,
            'seni-budaya-kelas-1-garis-warna-lagu-anak',
            'Mengenal Garis, Warna Dasar, dan Lagu Anak',
            'Latihan Seni Budaya Kelas 1 SD tentang garis dan warna dasar dalam seni rupa, menyanyikan lagu anak, serta meniru gerak alam dan ekspresi peran.',
            15,
            1,
            [
                $this->mc(
                    'Manakah yang termasuk tiga warna dasar (warna primer) dalam seni rupa?',
                    ['Merah, kuning, dan biru', 'Hijau, ungu, dan hitam', 'Cokelat, abu-abu, dan putih', 'Merah muda, perak, dan emas'],
                    0,
                    'Merah, kuning, dan biru disebut warna primer karena tidak dihasilkan dari pencampuran warna lain.',
                ),
                $this->mc(
                    'Garis yang bentuknya berbelok-belok tajam seperti gambar puncak gunung atau petir disebut garis ...',
                    ['Lurus datar', 'Lengkung', 'Zig-zag', 'Lingkaran'],
                    2,
                    'Garis zig-zag tersusun dari sambungan garis miring yang berbelok tajam ke kanan dan kiri.',
                ),
                $this->mc(
                    'Lagu anak berjudul "Pelangi-Pelangi" sebaiknya dinyanyikan dengan perasaan yang ...',
                    ['Sedih dan murung', 'Marah dan berteriak', 'Senang dan ceria', 'Mengantuk'],
                    2,
                    'Syair lagu Pelangi-Pelangi memuji keindahan warna pelangi sehingga cocok dinyanyikan dengan ekspresi gembira.',
                ),
                $this->mc(
                    'Saat menari menirukan gerakan pohon kelapa yang tertiup angin sepoi-sepoi, kedua tangan diangkat ke atas lalu digerakkan ...',
                    ['Kaku seperti patung batu', 'Melambai pelan ke kiri dan ke kanan', 'Menepuk lantai dengan keras', 'Melipat di dalam saku baju'],
                    1,
                    'Gerakan melambai lembut menggambarkan daun dan batang pohon yang bergerak mengikuti tiupan angin.',
                ),
                $this->mc(
                    'Ketika berperan menjadi tokoh yang sedang gembira dalam bermain peran di depan kelas, ekspresi wajah yang ditunjukkan adalah ...',
                    ['Cemberut dan menunduk', 'Tersenyum ramah dan mata berbinar', 'Menutup muka dengan kedua tangan', 'Mengerutkan dahi seperti marah'],
                    1,
                    'Ekspresi wajah atau mimik yang tepat membantu penonton memahami perasaan tokoh yang sedang diperankan.',
                ),
                $this->essay(
                    'Sebutkan tiga warna dasar (primer) dalam pelajaran seni rupa!',
                    'Tiga warna dasar (primer) adalah merah, kuning, dan biru.',
                    [
                        ['keyword' => 'merah', 'weight' => 1],
                        ['keyword' => 'kuning', 'weight' => 1],
                        ['keyword' => 'biru', 'weight' => 1],
                    ],
                    0.5,
                    'Dari campuran merah, kuning, dan biru kita dapat menghasilkan berbagai warna baru.',
                ),
                $this->essay(
                    'Berikan dua contoh gerakan tarian sederhana yang meniru gerakan hewan atau tumbuhan di sekitar rumahmu!',
                    'Contoh pertama adalah mengepakkan kedua tangan seperti burung terbang. Contoh kedua adalah melambai-lambaikan tangan di atas kepala seperti pohon tertiup angin.',
                    [
                        ['keyword' => 'burung', 'weight' => 1],
                        ['keyword' => 'terbang', 'weight' => 1],
                        ['keyword' => 'pohon', 'weight' => 1],
                        ['keyword' => 'angin', 'weight' => 1],
                    ],
                    0.5,
                    'Meniru gerak alam membantu siswa kelas 1 melatih kelenturan tubuh dan daya imajinasi.',
                ),
            ],
        );

        $this->seedSet(
            'seni-budaya',
            2,
            'seni-budaya-kelas-2-bentuk-pola-irama-gerak',
            'Bentuk Geometris, Pola Irama, dan Gerak Tari Sederhana',
            'Latihan Seni Budaya Kelas 2 SD tentang bentuk geometris, pencampuran warna sekunder, alat musik ritmis, tempo gerak tari, dan bermain peran.',
            15,
            2,
            [
                $this->mc(
                    'Jika cat warna merah dan cat warna kuning dicampur secara merata, warna baru yang terbentuk adalah ...',
                    ['Hijau', 'Ungu', 'Jingga (oranye)', 'Hitam'],
                    2,
                    'Pencampuran warna primer merah dan kuning menghasilkan warna sekunder jingga atau oranye.',
                ),
                $this->mc(
                    'Bentuk gambar seperti lingkaran, segitiga, dan persegi yang memiliki ukuran beraturan disebut bentuk ...',
                    ['Geometris', 'Acak', 'Tak beraturan', 'Cair'],
                    0,
                    'Bentuk geometris memiliki sisi, sudut, atau lengkungan teratur yang mudah digambar dengan penggaris maupun jangka.',
                ),
                $this->mc(
                    'Alat musik sederhana yang tidak memiliki nada do-re-mi tetapi berfungsi menjaga ketukan lagu seperti marakas dan tamborin disebut alat musik ...',
                    ['Melodis', 'Ritmis', 'Harmonis', 'Tiup'],
                    1,
                    'Alat musik ritmis menghasilkan bunyi ketukan untuk mengatur tempo dan irama musik.',
                ),
                $this->mc(
                    'Ketika musik pengiring tarian bertempo cepat dan bersemangat, gerakan penari sebaiknya menyesuaikan dengan ...',
                    ['Berhenti diam di tempat', 'Bergerak lebih cepat dan lincah', 'Berjalan sangat lambat sambil tidur', 'Membelakangi suara musik'],
                    1,
                    'Tempo tari selalu mengikuti ketukan musik pengiring agar gerak terlihat serasi.',
                ),
                $this->mc(
                    'Dalam latihan teater anak menirukan tokoh binatang fabel seperti kancil dan kura-kura, hal yang perlu dilatih selain gerakan adalah ...',
                    ['Suara dan dialog yang jelas agar terdengar penonton', 'Berbisik pelan menghadap tembok', 'Membaca dalam hati tanpa suara', 'Bersembunyi di balik tirai terus'],
                    0,
                    'Pelafalan suara yang jelas membantu penonton mengikuti jalan cerita saat pementasan.',
                ),
                $this->essay(
                    'Warna apa yang dihasilkan jika kita mencampurkan warna biru dengan kuning, dan apa hasil campuran warna merah dengan biru?',
                    'Campuran warna biru dan kuning menghasilkan warna hijau. Campuran warna merah dan biru menghasilkan warna ungu.',
                    [
                        ['keyword' => 'hijau', 'weight' => 1],
                        ['keyword' => 'ungu', 'weight' => 1],
                    ],
                    0.5,
                    'Hijau, jingga, dan ungu merupakan tiga warna sekunder yang berasal dari campuran dua warna primer.',
                ),
                $this->essay(
                    'Sebutkan dua contoh alat musik ritmis dan jelaskan cara memainkannya!',
                    'Contoh pertama adalah gendang atau rebana yang dimainkan dengan cara dipukul. Contoh kedua adalah marakas atau tamborin yang dimainkan dengan cara digoyangkan.',
                    [
                        ['keyword' => 'gendang', 'weight' => 1],
                        ['keyword' => 'pukul', 'weight' => 1],
                        ['keyword' => 'marakas', 'weight' => 1],
                        ['keyword' => 'goyang', 'weight' => 1],
                    ],
                    0.5,
                    'Alat musik ritmis sangat mudah ditemui dan sering dipakai mengiringi lagu anak maupun tarian daerah.',
                ),
            ],
        );

        $this->seedSet(
            'seni-budaya',
            3,
            'seni-budaya-kelas-3-karya-dekoratif-tari-daerah',
            'Gambar Dekoratif, Alat Musik Melodis, dan Tari Daerah',
            'Latihan Seni Budaya Kelas 3 SD mengenai gambar dekoratif, perbedaan alat musik ritmis dan melodis, unsur tari Nusantara, dan lagu daerah.',
            20,
            3,
            [
                $this->mc(
                    'Karya gambar yang menonjolkan keindahan hiasan pola garis, bidang, dan warna pada permukaan benda atau kain batik disebut gambar ...',
                    ['Dekoratif', 'Peta jalan', 'Denah ruang', 'Grafik angka'],
                    0,
                    'Gambar dekoratif dibuat untuk memperindah suatu permukaan atau benda dengan motif hiasan yang menarik.',
                ),
                $this->mc(
                    'Manakah di antara alat musik berikut yang termasuk alat musik melodis karena dapat memainkan susunan nada lagu?',
                    ['Kendang', 'Pianika', 'Kastanyet', 'Triangel'],
                    1,
                    'Pianika memiliki bilah nada lengkap (do-re-mi-fa-sol-la-si) sehingga dapat memainkan melodi lagu.',
                ),
                $this->mc(
                    'Lagu daerah berjudul "Ampar-Ampar Pisang" berasal dari provinsi ...',
                    ['Kalimantan Selatan', 'Bali', 'Papua', 'Sumatera Utara'],
                    0,
                    'Ampar-Ampar Pisang adalah lagu rakyat terkenal dari Kalimantan Selatan yang menceritakan olahan pisang rimpi.',
                ),
                $this->mc(
                    'Unsur utama yang paling mendasar dalam seni tari adalah ...',
                    ['Suara nyanyian', 'Gerak tubuh yang berirama', 'Pakaian mahal', 'Lampu panggung'],
                    1,
                    'Meskipun didukung musik dan kostum, inti utama seni tari adalah gerak tubuh manusia yang diolah secara estetis.',
                ),
                $this->mc(
                    'Saat menampilkan drama pendek cerita rakyat di kelas, latihan mengucapkan kata secara jelas dan tidak terburu-buru melatih ...',
                    ['Artikulasi', 'Keseimbangan kaki', 'Melukis wajah', 'Memukul gendang'],
                    0,
                    'Artikulasi adalah kejelasan pengucapan huruf dan kata oleh pemain peran agar pesan cerita sampai ke penonton.',
                ),
                $this->essay(
                    'Jelaskan perbedaan antara alat musik ritmis dan alat musik melodis, lalu berikan masing-masing satu contohnya!',
                    'Alat musik ritmis tidak memiliki nada dan berfungsi mengatur irama atau ketukan, contohnya gendang. Alat musik melodis memiliki susunan nada sehingga bisa memainkan melodi lagu, contohnya pianika atau rekorder.',
                    [
                        ['keyword' => 'ritmis', 'weight' => 1],
                        ['keyword' => 'ketukan', 'weight' => 1],
                        ['keyword' => 'melodis', 'weight' => 1],
                        ['keyword' => 'nada', 'weight' => 1],
                    ],
                    0.5,
                    'Mengenal fungsi ritmis dan melodis membantu siswa memahami peran setiap instrumen dalam permainan musik bersama.',
                ),
                $this->essay(
                    'Sebutkan salah satu lagu daerah Indonesia yang kamu kenal beserta daerah asalnya dan suasana lagu tersebut!',
                    'Contohnya lagu daerah Gundul-Gundul Pacul berasal dari Jawa Tengah yang memiliki suasana riang dan jenaka untuk permainan anak-anak, atau Yamko Rambe Yamko dari Papua yang bersemangat.',
                    [
                        ['keyword' => 'daerah', 'weight' => 1],
                        ['keyword' => 'jawa', 'weight' => 1],
                        ['keyword' => 'papua', 'weight' => 1],
                        ['keyword' => 'riang', 'weight' => 1],
                    ],
                    0.4,
                    'Lagu daerah mencerminkan bahasa, budaya, dan nilai kebersamaan masyarakat setempat.',
                ),
            ],
        );

        $this->seedSet(
            'seni-budaya',
            4,
            'seni-budaya-kelas-4-kolase-alat-musik-tari',
            'Kolase Bahan Alam, Alat Musik Nusantara, dan Gerak Tari',
            'Latihan Seni Budaya Kelas 4 SD tentang karya seni tempel (kolase dan mozaik), alat musik tradisional Nusantara, properti tari, dan olah vokal teater.',
            20,
            4,
            [
                $this->mc(
                    'Karya seni rupa dua dimensi yang dibuat dengan menempelkan berbagai bahan berbeda seperti daun kering, ranting kecil, dan biji-bijian pada satu gambar disebut ...',
                    ['Kolase', 'Patung pahat', 'Lukisan cat air', 'Keramik putar'],
                    0,
                    'Kolase memadukan aneka jenis bahan yang ditempel pada permukaan gambar untuk membentuk satu komposisi utuh.',
                ),
                $this->mc(
                    'Alat musik tradisional asal Jawa Barat yang terbuat dari tabung bambu dan dimainkan dengan cara digoyangkan adalah ...',
                    ['Sasando', 'Angklung', 'Tifa', 'Kolintang'],
                    1,
                    'Angklung dimainkan dengan menggoyangkan bingkai bambu agar tabung bergetar dan menghasilkan nada harmonis.',
                ),
                $this->mc(
                    'Tarian tradisional dari Sumatera Barat yang penarinya memegang piring di kedua telapak tangan sambil bergerak lincah adalah ...',
                    ['Tari Pendet', 'Tari Piring', 'Tari Tor-Tor', 'Tari Jaipong'],
                    1,
                    'Tari Piring dari Minangkabau, Sumatera Barat, menggunakan properti piring sebagai ciri utama gerakannya.',
                ),
                $this->mc(
                    'Alat musik tradisional Sasando yang dimainkan dengan cara dipetik dan memiliki wadah resonansi dari daun lontar berasal dari daerah ...',
                    ['Nusa Tenggara Timur', 'Kalimantan Timur', 'Aceh', 'Sulawesi Utara'],
                    0,
                    'Sasando berasal dari Pulau Rote, Nusa Tenggara Timur, dan terkenal karena bunyinya yang merdu seperti harpa.',
                ),
                $this->mc(
                    'Saat menyentuh permukaan kulit batang pohon dan dibandingkan dengan permukaan kaca jendela, perbedaan yang kita rasakan disebut unsur ...',
                    ['Tekstur', 'Bunyi nada', 'Tempo lagu', 'Dialog tokoh'],
                    0,
                    'Tekstur adalah nilai raba suatu permukaan benda, yang dapat terasa kasar, halus, licin, atau bergelombang.',
                ),
                $this->essay(
                    'Jelaskan perbedaan antara karya seni tempel kolase dan mozaik!',
                    'Kolase dibuat dengan menempelkan berbagai macam bahan yang berbeda jenis, misalnya gabungan daun kering, kertas, dan biji-bijian. Mozaik dibuat dengan menempelkan kepingan-kepingan kecil dari satu jenis bahan yang sejenis, misalnya pecahan keramik atau potongan kertas warna.',
                    [
                        ['keyword' => 'kolase', 'weight' => 1],
                        ['keyword' => 'berbeda', 'weight' => 1],
                        ['keyword' => 'mozaik', 'weight' => 1],
                        ['keyword' => 'kepingan', 'weight' => 1],
                    ],
                    0.5,
                    'Meskipun sama-sama menggunakan teknik menempel, kolase memadukan aneka bahan sedangkan mozaik menyusun kepingan sejenis.',
                ),
                $this->essay(
                    'Sebutkan dua tarian daerah di Indonesia beserta properti tari yang digunakan oleh penarinya!',
                    'Pertama, Tari Piring dari Sumatera Barat menggunakan properti piring. Kedua, Tari Kipas Pakarena dari Sulawesi Selatan menggunakan properti kipas.',
                    [
                        ['keyword' => 'piring', 'weight' => 1],
                        ['keyword' => 'kipas', 'weight' => 1],
                        ['keyword' => 'sumatera', 'weight' => 1],
                        ['keyword' => 'sulawesi', 'weight' => 1],
                    ],
                    0.5,
                    'Properti tari memperjelas tema tarian dan menambah keindahan gerak saat pementasan.',
                ),
            ],
        );

        $this->seedSet(
            'seni-budaya',
            5,
            'seni-budaya-kelas-5-gambar-cerita-tangga-nada',
            'Gambar Cerita, Tangga Nada, dan Pola Lantai Tari',
            'Latihan Seni Budaya Kelas 5 SD tentang gambar cerita, tangga nada diatonis mayor dan minor, pola lantai tari daerah, dan ragam batik Nusantara.',
            25,
            5,
            [
                $this->mc(
                    'Lagu nasional yang bersifat riang gembira dan bersemangat seperti "Maju Tak Gentar" umumnya menggunakan tangga nada diatonis ...',
                    ['Minor', 'Mayor', 'Pentatonis slendro', 'Bebas tanpa nada'],
                    1,
                    'Tangga nada diatonis mayor memiliki jarak interval 1-1-1/2-1-1-1-1/2 dan memberi kesan riang, cerah, serta penuh semangat.',
                ),
                $this->mc(
                    'Garis lintasan yang dilalui atau dibentuk oleh formasi para penari saat berpindah posisi di atas panggung disebut ...',
                    ['Pola lantai', 'Nada dasar', 'Sketsa pensil', 'Layar latar'],
                    0,
                    'Pola lantai (garis lurus, diagonal, melengkung, atau lingkaran) mengatur perpindahan penari agar tarian tampak rapi dan indah.',
                ),
                $this->mc(
                    'Tari Kecak dari Bali yang para penarinya duduk berbaris melingkar mengelilingi api unggun menggunakan pola lantai ...',
                    ['Garis vertikal lurus', 'Garis lengkung membentuk lingkaran', 'Garis zig-zag tunggal', 'Baris menyamping dua kolom'],
                    1,
                    'Penari Tari Kecak duduk membentuk formasi lingkaran konsentris yang melambangkan kebersamaan dan kekuatan ritual.',
                ),
                $this->mc(
                    'Dalam pembuatan batik tradisional, alat khusus berujung corong kecil yang digunakan untuk menuliskan malam (lilin) cair di atas kain mori adalah ...',
                    ['Kuas cat tembok', 'Canting', 'Pahat kayu', 'Pisau palet'],
                    1,
                    'Canting dipakai pada teknik batik tulis untuk menorehkan cairan lilin malam mengikuti pola gambar di kain.',
                ),
                $this->mc(
                    'Karya gambar berseri yang dilengkapi balon kata atau teks singkat untuk menceritakan suatu kejadian disebut ...',
                    ['Peta buta', 'Gambar cerita atau komik', 'Kaligrafi tunggal', 'Poster angka'],
                    1,
                    'Gambar cerita memadukan ilustrasi visual dan teks narasi atau percakapan tokoh secara berurutan.',
                ),
                $this->essay(
                    'Jelaskan perbedaan suasana lagu yang menggunakan tangga nada diatonis mayor dengan tangga nada diatonis minor!',
                    'Lagu bertangga nada mayor umumnya bernuansa riang gembira, cerah, dan bersemangat, serta biasanya diawali dan diakhiri nada do. Lagu bertangga nada minor bernuansa sedih, haru, atau khidmat, dan biasanya diawali serta diakhiri nada la.',
                    [
                        ['keyword' => 'mayor', 'weight' => 1],
                        ['keyword' => 'gembira', 'weight' => 1],
                        ['keyword' => 'minor', 'weight' => 1],
                        ['keyword' => 'sedih', 'weight' => 1],
                    ],
                    0.5,
                    'Susunan jarak nada pada mayor dan minor menciptakan karakter emosi lagu yang berbeda.',
                ),
                $this->essay(
                    'Mengapa sebuah kelompok penari perlu menggunakan variasi pola lantai saat menari di panggung?',
                    'Variasi pola lantai membuat penampilan tarian terlihat lebih indah, rapi, dan kompak, sekaligus menjaga agar penonton tidak merasa bosan dan ruang panggung terisi seimbang.',
                    [
                        ['keyword' => 'indah', 'weight' => 1],
                        ['keyword' => 'rapi', 'weight' => 1],
                        ['keyword' => 'bosan', 'weight' => 1],
                        ['keyword' => 'panggung', 'weight' => 1],
                    ],
                    0.5,
                    'Perubahan pola lantai secara teratur menghidupkan dinamika pertunjukan tari kelompok.',
                ),
            ],
        );

        $this->seedSet(
            'seni-budaya',
            6,
            'seni-budaya-kelas-6-reklame-patung-tari-kreasi',
            'Reklame, Seni Patung, dan Tari Kreasi Nusantara',
            'Latihan Seni Budaya Kelas 6 SD mengenai jenis dan syarat reklame, teknik membuat patung, tari kreasi daerah, dan persiapan pementasan teater.',
            25,
            6,
            [
                $this->mc(
                    'Media reklame berupa lembaran kertas berukuran besar berisi gambar dan ajakan singkat yang dipasang di tempat umum agar mudah dibaca masyarakat disebut ...',
                    ['Poster', 'Buku harian', 'Surat resmi', 'Kwitansi'],
                    0,
                    'Poster memadukan kalimat persuasif singkat dengan ilustrasi mencolok untuk menyampaikan pesan atau ajakan kepada khalayak.',
                ),
                $this->mc(
                    'Membuat patung dari bahan lunak seperti tanah liat atau plastisin dengan cara memijat, menambah, dan mengurangi bagian bahan disebut teknik ...',
                    ['Memahat', 'Membutsir', 'Mengelas', 'Mencetak saring'],
                    1,
                    'Teknik membutsir cocok untuk bahan lunak yang mudah dibentuk dengan tangan maupun alat sudip butsir.',
                ),
                $this->mc(
                    'Jarak antara satu nada dengan nada lainnya dalam sebuah susunan tangga nada musik disebut ...',
                    ['Birama', 'Interval nada', 'Tempo', 'Dinamika'],
                    1,
                    'Interval nada menunjukkan jarak tinggi rendah antara dua nada, misalnya jarak nada do ke re bernilai satu nada.',
                ),
                $this->mc(
                    'Tari kreasi daerah adalah tarian yang gerakannya berasal dari ...',
                    ['Gerakan olahraga senam pagi semata', 'Pengembangan dan pembaruan gerak tari tradisional yang disesuaikan perkembangan zaman', 'Tiruan suara mesin pabrik tanpa gerak', 'Aturan baris-berbaris tentara'],
                    1,
                    'Tari kreasi tidak meninggalkan akar tradisi daerah, tetapi dikemas ulang secara kreatif pada gerak, pola lantai, atau iringannya.',
                ),
                $this->mc(
                    'Dalam persiapan pementasan drama anak di sekolah, orang yang bertugas mengarahkan akting para pemain dan jalannya pertunjukan adalah ...',
                    ['Sutradara', 'Penonton', 'Penjaga parkir', 'Pembawa acara olahraga'],
                    0,
                    'Sutradara memimpin latihan, menafsirkan naskah, dan memastikan seluruh pemain serta penata panggung tampil selaras.',
                ),
                $this->essay(
                    'Sebutkan tiga syarat agar sebuah poster ajakan menghemat air terlihat menarik dan pesannya mudah dipahami!',
                    'Poster yang baik harus menggunakan kalimat yang singkat, jelas, dan mudah dibaca, memiliki gambar pendukung yang sesuai tema, serta memakai perpaduan warna yang kontras dan menarik perhatian.',
                    [
                        ['keyword' => 'singkat', 'weight' => 1],
                        ['keyword' => 'jelas', 'weight' => 1],
                        ['keyword' => 'gambar', 'weight' => 1],
                        ['keyword' => 'warna', 'weight' => 1],
                    ],
                    0.5,
                    'Desain poster harus langsung terbaca dalam beberapa detik oleh orang yang melintas.',
                ),
                $this->essay(
                    'Jelaskan perbedaan teknik membutsir dan teknik memahat dalam membuat karya seni patung!',
                    'Teknik membutsir menggunakan bahan lunak seperti tanah liat atau plastisin dengan cara memijat, menambah, dan membentuk bahan. Teknik memahat menggunakan bahan keras seperti kayu atau batu dengan cara membuang bagian yang tidak diperlukan memakai pahat dan palu.',
                    [
                        ['keyword' => 'membutsir', 'weight' => 1],
                        ['keyword' => 'lunak', 'weight' => 1],
                        ['keyword' => 'memahat', 'weight' => 1],
                        ['keyword' => 'keras', 'weight' => 1],
                    ],
                    0.5,
                    'Jenis teknik pembuatan patung selalu ditentukan oleh sifat lunak atau kerasnya bahan baku yang dipilih.',
                ),
            ],
        );

        $this->seedSet(
            'seni-budaya',
            7,
            'seni-budaya-kelas-7-menggambar-ragam-hias-vokal',
            'Menggambar Flora-Fauna, Ragam Hias, dan Teknik Vokal',
            'Latihan Seni Budaya Kelas 7 SMP mengenai prinsip menggambar objek, ragam hias Nusantara, teknik vokal unisono, unsur ruang-waktu-tenaga tari, dan dasar pemeranan teater.',
            25,
            7,
            [
                $this->mc(
                    'Perbandingan ukuran yang serasi antara bagian satu dengan bagian lain pada benda yang digambar, misalnya ukuran kepala dan badan burung, disebut ...',
                    ['Proporsi', 'Tekstur', 'Gelap terang', 'Siluet'],
                    0,
                    'Proporsi menjaga agar bagian-bagian objek gambar tampak wajar dan sesuai dengan bentuk aslinya.',
                ),
                $this->mc(
                    'Motif ragam hias yang disusun dari bentuk lingkaran, segitiga, garis pilin, atau meander berulang disebut ragam hias ...',
                    ['Flora', 'Fauna', 'Geometris', 'Figuratif'],
                    2,
                    'Ragam hias geometris memanfaatkan unsur-unsur ilmu ukur seperti garis lurus, zig-zag, lingkaran, dan bidang beraturan.',
                ),
                $this->mc(
                    'Kegiatan bernyanyi bersama-sama dalam satu suara tanpa pembagian suara alto, tenor, maupun bas disebut bernyanyi secara ...',
                    ['Solo', 'Kanon', 'Unisono', 'Akapela bersahutan'],
                    2,
                    'Unisono berarti seluruh penyanyi menyanyikan melodi utama lagu secara bersama-sama pada satu jalur suara.',
                ),
                $this->mc(
                    'Pemenggalan kalimat lagu saat bernyanyi agar napas tetap terjaga dan makna syair tidak terpotong di tengah kata disebut ...',
                    ['Intonasi', 'Phrasering', 'Resonansi', 'Vibrato'],
                    1,
                    'Phrasering mengatur di mana penyanyi mengambil napas agar kalimat musik terdengar utuh dan jelas maknanya.',
                ),
                $this->mc(
                    'Tiga unsur pokok tenaga dalam seni tari yang membentuk kualitas gerak lemah gemulai atau gagah adalah ...',
                    ['Ruang, waktu, dan tenaga', 'Warna, garis, dan cat', 'Panggung, tiket, dan kursi', 'Kertas, pensil, dan penggaris'],
                    0,
                    'Setiap gerak tari selalu membutuhkan ruang untuk bergerak, waktu (tempo/durasi), dan tenaga (intensitas kuat atau lembut).',
                ),
                $this->essay(
                    'Mengapa teknik pernapasan diafragma lebih dianjurkan dalam bernyanyi dibandingkan pernapasan dada?',
                    'Pernapasan diafragma memungkinkan paru-paru menampung udara lebih banyak dan aliran napas dapat dikontrol lebih stabil, sehingga suara terdengar bulat, kuat, dan tidak mudah kehabisan napas pada nada panjang.',
                    [
                        ['keyword' => 'diafragma', 'weight' => 1],
                        ['keyword' => 'banyak', 'weight' => 1],
                        ['keyword' => 'stabil', 'weight' => 1],
                        ['keyword' => 'suara', 'weight' => 1],
                    ],
                    0.5,
                    'Pernapasan diafragma tidak membebani otot leher dan bahu sehingga pita suara bekerja lebih rileks.',
                ),
                $this->essay(
                    'Jelaskan bagaimana pengaturan unsur ruang, waktu, dan tenaga membedakan tari bertema lemah gemulai dengan tari bertema perang atau gagah!',
                    'Tari lemah gemulai menggunakan tenaga yang lembut, ruang gerak yang mengalir sedang atau kecil, dan waktu atau tempo yang cenderung lambat. Sebaliknya, tari gagah menggunakan tenaga yang kuat dan tegas, ruang gerak yang luas atau melebar, serta tempo waktu yang cepat dan dinamis.',
                    [
                        ['keyword' => 'tenaga', 'weight' => 1],
                        ['keyword' => 'lembut', 'weight' => 1],
                        ['keyword' => 'kuat', 'weight' => 1],
                        ['keyword' => 'ruang', 'weight' => 1],
                        ['keyword' => 'waktu', 'weight' => 1],
                    ],
                    0.4,
                    'Pengolahan ruang, waktu, dan tenaga menentukan karakter serta pesan suasana yang ingin disampaikan koreografer.',
                ),
            ],
        );

        $this->seedSet(
            'seni-budaya',
            8,
            'seni-budaya-kelas-8-ilustrasi-musik-tradisional-tari',
            'Gambar Ilustrasi, Musik Tradisional, dan Tari Tradisi',
            'Latihan Seni Budaya Kelas 8 SMP tentang ragam gambar ilustrasi, fungsi musik tradisional Nusantara, iringan musik tari, dan seni peran pantomim.',
            25,
            8,
            [
                $this->mc(
                    'Gambar ilustrasi tokoh manusia yang wajah atau ciri fisiknya sengaja dilebih-lebihkan secara lucu untuk menyampaikan kritik atau sindiran disebut ...',
                    ['Vignette', 'Karikatur', 'Sketsa arsitektur', 'Still life'],
                    1,
                    'Karikatur menonjolkan ciri khas objek secara berlebihan sehingga mudah dikenali namun berkesan jenaka atau menyindir.',
                ),
                $this->mc(
                    'Seperangkat instrumen musik tradisional Jawa dan Bali yang terdiri atas saron, bonang, kenong, dan gong disebut ...',
                    ['Gamelan', 'Talempong', 'Kolintang', 'Orkes melayu'],
                    0,
                    'Gamelan adalah ansambel musik tradisional berlaras slendro dan pelog yang berfungsi mengiringi tari, wayang, serta upacara adat.',
                ),
                $this->mc(
                    'Tari Saman dari Aceh diiringi oleh tepukan tangan, tepukan dada, dan nyanyian syair yang dilakukan langsung oleh para penarinya sendiri. Jenis iringan ini disebut musik ...',
                    ['Eksternal', 'Internal', 'Elektronik', 'Rekaman pita'],
                    1,
                    'Musik internal berasal dari anggota tubuh dan suara penari itu sendiri tanpa mengandalkan alat musik pengiring dari luar.',
                ),
                $this->mc(
                    'Pertunjukan teater yang seluruh alur ceritanya disampaikan hanya melalui gerak tubuh dan mimik wajah tanpa mengucapkan dialog kata sedikit pun adalah ...',
                    ['Pantomim', 'Sandiwara radio', 'Opera vokal', 'Monolog puisi'],
                    0,
                    'Pantomim mengandalkan imajinasi gerak tubuh (seperti seolah menyentuh dinding kaca) dan ekspresi wajah yang kuat.',
                ),
                $this->mc(
                    'Berikut ini yang merupakan fungsi musik tradisional dalam kehidupan masyarakat Indonesia adalah ...',
                    ['Pengiring tarian daerah, sarana upacara adat, dan media hiburan', 'Pengganti buku cetak pelajaran matematika', 'Alat pemotong kayu hutan', 'Penentu batas wilayah provinsi'],
                    0,
                    'Musik tradisi Nusantara hidup menyatu dengan ritual adat, pertunjukan tari-teater, serta hiburan rakyat.',
                ),
                $this->essay(
                    'Jelaskan perbedaan antara gambar kartun dan gambar karikatur dalam seni ilustrasi!',
                    'Gambar kartun dibuat dengan bentuk lucu atau imajinatif untuk menghibur pembaca dan sering berbentuk cerita atau komik. Gambar karikatur menggambarkan tokoh nyata yang ciri wajah atau tubuhnya dilebih-lebihkan sebagai humor atau sindiran sosial.',
                    [
                        ['keyword' => 'kartun', 'weight' => 1],
                        ['keyword' => 'lucu', 'weight' => 1],
                        ['keyword' => 'karikatur', 'weight' => 1],
                        ['keyword' => 'dilebih-lebihkan', 'weight' => 1],
                    ],
                    0.5,
                    'Keduanya termasuk ilustrasi bergaya humor, namun karikatur memiliki ciri deformasi figur tokoh nyata untuk kritik atau sindiran.',
                ),
                $this->essay(
                    'Apa yang dimaksud dengan musik internal sebagai pengiring tari? Berikan satu contoh tarian Nusantara yang menggunakannya!',
                    'Musik internal adalah iringan tari yang bunyinya dihasilkan langsung oleh tubuh para penari itu sendiri, misalnya lewat tepukan tangan, hentakan kaki, atau nyanyian suara. Contohnya adalah Tari Saman dari Aceh atau Tari Kecak dari Bali.',
                    [
                        ['keyword' => 'tubuh', 'weight' => 1],
                        ['keyword' => 'penari', 'weight' => 1],
                        ['keyword' => 'tepuk', 'weight' => 1],
                        ['keyword' => 'saman', 'weight' => 1],
                    ],
                    0.5,
                    'Selain musik internal, tari tradisi juga sering memakai musik eksternal dari seperangkat instrumen gamelan atau gendang.',
                ),
            ],
        );

        $this->seedSet(
            'seni-budaya',
            9,
            'seni-budaya-kelas-9-seni-lukis-pameran-teater',
            'Seni Lukis, Pameran Seni Rupa, dan Teater Modern',
            'Latihan Seni Budaya Kelas 9 SMP tentang aliran seni lukis, teknik seni grafis, penyelenggaraan pameran sekolah, ansambel musik, dan pementasan teater modern.',
            30,
            9,
            [
                $this->mc(
                    'Aliran seni lukis yang melukiskan objek sesuai kenyataan sehari-hari di masyarakat secara apa adanya tanpa dibuat-buat atau diperindah secara berlebihan adalah ...',
                    ['Realisme', 'Kubisme', 'Abstraksionisme', 'Surealisme'],
                    0,
                    'Realisme memotret kehidupan dan wujud nyata masyarakat sebagaimana adanya, sedangkan naturalisme lebih menonjolkan keindahan alam.',
                ),
                $this->mc(
                    'Teknik seni grafis yang menggunakan cetakan berlubang dari kain kasa (screen) dan rakel untuk menyapukan tinta ke atas kaos atau kertas disebut ...',
                    ['Cetak dalam (intaglio)', 'Cetak tinggi (relief)', 'Cetak saring (sablon)', 'Cetak datar (litografi)'],
                    2,
                    'Cetak saring atau sablon menyaring tinta melewati pori-pori kain screen yang terbuka membentuk motif desain.',
                ),
                $this->mc(
                    'Tujuan utama penyelenggaraan pameran seni rupa di sekolah bagi siswa adalah ...',
                    ['Menyembunyikan karya siswa dari masyarakat', 'Melatih kemampuan berkarya, berorganisasi, dan mengapresiasi karya seni bersama', 'Menghabiskan anggaran sekolah tanpa laporan', 'Meniru persis hasil lukisan orang lain'],
                    1,
                    'Pameran menjadi ruang apresiasi sekaligus pembelajaran manajemen acara, kurasi karya, dan kerja sama tim.',
                ),
                $this->mc(
                    'Permainan musik secara bersama-sama menggunakan beberapa jenis alat musik yang berbeda-beda, misalnya gabungan gitar, pianika, rekorder, dan cajon, disebut ansambel ...',
                    ['Sejenis', 'Campuran', 'Tunggal', 'Vokal solo'],
                    1,
                    'Ansambel campuran memadukan beragam instrumen ritmis, melodis, dan harmonis dalam satu sajian lagu.',
                ),
                $this->mc(
                    'Bagian pembuka dalam naskah pementasan teater modern yang disampaikan untuk mengantar penonton memasuki suasana cerita disebut ...',
                    ['Epilog', 'Prolog', 'Klimaks', 'Konflik'],
                    1,
                    'Prolog menjadi pengantar awal pertunjukan, sedangkan epilog merupakan bagian penutup yang berisi kesimpulan atau pesan akhir cerita.',
                ),
                $this->essay(
                    'Jelaskan perbedaan teknik cetak tinggi dan cetak saring (sablon) dalam seni grafis!',
                    'Pada cetak tinggi, bagian cetakan yang memindahkan tinta adalah permukaan yang menonjol setelah bagian lain dicukil atau diukir, contohnya stempel atau cukil kayu. Pada cetak saring (sablon), tinta disapukan menggunakan rakel melewati pori-pori kain screen yang tidak tertutup emulsi.',
                    [
                        ['keyword' => 'tinggi', 'weight' => 1],
                        ['keyword' => 'menonjol', 'weight' => 1],
                        ['keyword' => 'saring', 'weight' => 1],
                        ['keyword' => 'screen', 'weight' => 1],
                    ],
                    0.5,
                    'Setiap cabang seni grafis dibedakan dari cara kerja bidang acuannya dalam menahan dan memindahkan tinta.',
                ),
                $this->essay(
                    'Sebutkan empat tugas utama panitia sebelum pameran seni rupa sekolah resmi dibuka!',
                    'Empat tugas utama panitia adalah menentukan tema dan waktu pameran, mengumpulkan serta menyeleksi (kurasi) karya yang akan dipajang, menata ruang pamer beserta pencahayaan dan meja pajang, serta menyebarkan publikasi atau undangan kepada pengunjung.',
                    [
                        ['keyword' => 'tema', 'weight' => 1],
                        ['keyword' => 'karya', 'weight' => 1],
                        ['keyword' => 'ruang', 'weight' => 1],
                        ['keyword' => 'publikasi', 'weight' => 1],
                    ],
                    0.5,
                    'Perencanaan yang terstruktur membuat pameran tertib, nyaman dikunjungi, dan karya siswa tampil maksimal.',
                ),
            ],
        );
    }

    private function seedPrakarya(): void
    {
        $this->seedSet(
            'prakarya',
            7,
            'prakarya-kelas-7-kerajinan-serat-pengolahan-buah',
            'Kerajinan Serat Alam, Konstruksi Miniatur, dan Pengolahan Buah',
            'Latihan Prakarya Kelas 7 SMP mengenai bahan serat alam, prinsip 3R, rekayasa konstruksi miniatur, budi daya sayuran, dan pengolahan buah segar.',
            25,
            1,
            [
                $this->mc(
                    'Manakah pasangan bahan serat alam berikut yang sama-sama berasal dari tumbuhan?',
                    ['Wol dan sutra', 'Sabut kelapa dan eceng gondok', 'Bulu domba dan kapuk', 'Kulit sapi dan serat kapas'],
                    1,
                    'Sabut kelapa, eceng gondok, kapas, dan pandan berasal dari bagian tumbuhan, sedangkan wol dan sutra berasal dari hewan.',
                ),
                $this->mc(
                    'Menggunakan kembali botol air minum isi ulang daripada terus membeli botol plastik sekali pakai merupakan penerapan prinsip ...',
                    ['Recycle', 'Reduce', 'Replace', 'Repair'],
                    1,
                    'Reduce berarti mengurangi penggunaan barang sekali pakai yang berpotensi menambah timbulan sampah.',
                ),
                $this->mc(
                    'Pada pembuatan miniatur jembatan dari stik es krim, bentuk rangka yang paling sering dipilih karena kokoh menahan beban adalah bentuk ...',
                    ['Lingkaran penuh', 'Segitiga', 'Garis lurus tunggal', 'Segi delapan tanpa penyangga'],
                    1,
                    'Bentuk segitiga (truss) menyebarkan tekanan beban secara merata ke ketiga sisinya sehingga struktur tidak mudah melengkung.',
                ),
                $this->mc(
                    'Dalam budi daya tanaman sayuran daun seperti kangkung atau bayam, langkah pertama sebelum menanam benih di pot atau bedengan adalah ...',
                    ['Langsung memanen daun', 'Menyiapkan dan menggemburkan media tanam', 'Memotong akar tanaman', 'Menyimpan pot di lemari tertutup'],
                    1,
                    'Media tanam yang gembur dan subur (campuran tanah, kompos, dan sekam) membantu akar menyerap air dan unsur hara dengan baik.',
                ),
                $this->mc(
                    'Teknik pengolahan bahan pangan buah segar dengan cara memasaknya di dalam uap air mendidih tanpa merendam buah langsung ke air disebut ...',
                    ['Menggoreng', 'Mengukus', 'Membakar', 'Menumis'],
                    1,
                    'Mengukus (steaming) memanfaatkan uap air panas sehingga vitamin pada buah atau sayuran tidak banyak larut ke dalam air.',
                ),
                $this->essay(
                    'Jelaskan perbedaan antara serat alam dari tumbuhan dan serat alam dari hewan, lalu berikan masing-masing dua contohnya!',
                    'Serat alam tumbuhan berasal dari bagian tanaman seperti batang, daun, atau buah, contohnya kapas dan eceng gondok. Serat alam hewan berasal dari bulu atau kepompong hewan, contohnya wol dari domba dan sutra dari ulat sutra.',
                    [
                        ['keyword' => 'tumbuhan', 'weight' => 1],
                        ['keyword' => 'hewan', 'weight' => 1],
                        ['keyword' => 'kapas', 'weight' => 1],
                        ['keyword' => 'wol', 'weight' => 1],
                        ['keyword' => 'sutra', 'weight' => 1],
                    ],
                    0.4,
                    'Klasifikasi serat alam dibedakan menurut sumber asalnya, yakni selulosa tumbuhan dan protein hewan.',
                ),
                $this->essay(
                    'Sebutkan dan jelaskan arti prinsip 3R (Reduce, Reuse, Recycle) dalam mengolah limbah plastik di sekolah!',
                    'Reduce berarti mengurangi pemakaian plastik sekali pakai. Reuse berarti menggunakan kembali wadah plastik yang masih layak pakai. Recycle berarti mendaur ulang sampah plastik menjadi barang kerajinan atau produk baru.',
                    [
                        ['keyword' => 'reduce', 'weight' => 1],
                        ['keyword' => 'mengurangi', 'weight' => 1],
                        ['keyword' => 'reuse', 'weight' => 1],
                        ['keyword' => 'kembali', 'weight' => 1],
                        ['keyword' => 'recycle', 'weight' => 1],
                    ],
                    0.4,
                    'Prinsip 3R membantu mengurangi timbulan sampah sekaligus memanfaatkan barang bekas menjadi karya bernilai guna.',
                ),
            ],
        );

        $this->seedSet(
            'prakarya',
            8,
            'prakarya-kelas-8-limbah-keras-penjernihan-air',
            'Kerajinan Limbah Keras, Penjernihan Air, dan Pengolahan Serealia',
            'Latihan Prakarya Kelas 8 SMP tentang pengolahan limbah keras, alat penjernih air sederhana, budi daya ternak/ikan, dan pengolahan serealia serta umbi.',
            25,
            2,
            [
                $this->mc(
                    'Cangkang kerang, tempurung kelapa, dan tulang ikan yang dapat diolah menjadi karya kerajinan termasuk jenis limbah ...',
                    ['Limbah lunak organik', 'Limbah keras organik', 'Limbah keras anorganik', 'Limbah cair rumah tangga'],
                    1,
                    'Bahan tersebut berasal dari makhluk hidup (organik) dan memiliki sifat fisik yang keras serta padat sehingga membutuhkan alat khusus untuk memotongnya.',
                ),
                $this->mc(
                    'Pada alat penjernih air sederhana, lapisan bahan yang paling efektif menyerap bau tidak sedap, warna keruh, dan zat kimia terlarut adalah ...',
                    ['Batu kerikil besar', 'Arang aktif dari tempurung kelapa', 'Potongan kayu kering', 'Plastik bening'],
                    1,
                    'Arang aktif memiliki pori-pori sangat banyak yang mampu mengikat partikel penyebab bau dan warna pada air.',
                ),
                $this->mc(
                    'Mengolah singkong menjadi tepung tapioka atau jagung menjadi tepung maizena bertujuan utama agar bahan pangan tersebut ...',
                    ['Berubah rasa menjadi pahit', 'Lebih tahan lama disimpan dan mudah diolah lagi', 'Cepat membusuk dalam dua hari', 'Tidak bisa dimasak menjadi kue'],
                    1,
                    'Pengolahan menjadi produk setengah jadi berwujud tepung atau butiran kering menurunkan kadar air sehingga masa simpannya jauh lebih panjang.',
                ),
                $this->mc(
                    'Dalam budi daya ikan konsumsi di kolam terpal, pergantian sebagian air kolam secara berkala penting dilakukan untuk ...',
                    ['Menjaga kadar oksigen dan mengurangi sisa kotoran amonia', 'Membuat ikan tidak mau makan', 'Menurunkan suhu air hingga membeku', 'Menghilangkan warna sisik ikan'],
                    0,
                    'Sisa pakan dan kotoran ikan menghasilkan amonia beracun; sirkulasi air menjaga kualitas air dan oksigen terlarut tetap sehat bagi ikan.',
                ),
                $this->mc(
                    'Selain melindungi produk keripik singkong agar tidak remuk dan melempem, kemasan pangan yang baik wajib mencantumkan ...',
                    ['Nama produk, komposisi bahan, dan tanggal kedaluwarsa', 'Nomor rumah tetangga sekitar', 'Daftar lagu kesukaan pembuat', 'Jadwal pelajaran sekolah'],
                    0,
                    'Informasi label kemasan memberikan kepastian keamanan pangan, kandungan bahan, dan batas aman konsumsi kepada pembeli.',
                ),
                $this->essay(
                    'Dalam pembuatan alat penjernih air sederhana, jelaskan fungsi masing-masing dari lapisan kerikil, pasir halus, dan arang aktif!',
                    'Kerikil berfungsi menyaring kotoran berukuran besar dan memberi celah aliran air. Pasir halus berfungsi menahan endapan lumpur atau kotoran kecil. Arang aktif berfungsi menyerap bau tidak sedap dan menjernihkan warna air.',
                    [
                        ['keyword' => 'kerikil', 'weight' => 1],
                        ['keyword' => 'besar', 'weight' => 1],
                        ['keyword' => 'pasir', 'weight' => 1],
                        ['keyword' => 'arang', 'weight' => 1],
                        ['keyword' => 'bau', 'weight' => 1],
                    ],
                    0.4,
                    'Susunan berlapis pada saringan air bekerja bertahap dari menyaring kotoran kasar, kotoran halus, hingga menyerap bau dan warna.',
                ),
                $this->essay(
                    'Mengapa bahan pangan umbi-umbian dan serealia seperti singkong dan jagung sering diolah terlebih dahulu menjadi produk setengah jadi?',
                    'Umbi-umbian segar mudah rusak dan busuk karena kadar airnya tinggi. Dengan diolah menjadi produk setengah jadi seperti tepung atau kerupuk mentah, kadar air berkurang sehingga lebih awet, praktis disimpan, dan mudah dibuat menjadi beragam makanan.',
                    [
                        ['keyword' => 'awet', 'weight' => 1],
                        ['keyword' => 'busuk', 'weight' => 1],
                        ['keyword' => 'tepung', 'weight' => 1],
                        ['keyword' => 'simpan', 'weight' => 1],
                    ],
                    0.5,
                    'Pengolahan setengah jadi memperpanjang umur simpan hasil panen sekaligus meningkatkan nilai jual produk pangan.',
                ),
            ],
        );

        $this->seedSet(
            'prakarya',
            9,
            'prakarya-kelas-9-kerajinan-campuran-listrik-budidaya',
            'Kerajinan Media Campuran, Kelistrikan, dan Pengolahan Pangan',
            'Latihan Prakarya Kelas 9 SMP mengenai kerajinan media campuran, instalasi listrik dasar, budi daya ikan hias, dan pengawetan hasil peternakan serta perikanan.',
            30,
            3,
            [
                $this->mc(
                    'Alasan utama perajin menggabungkan dua bahan berbeda seperti kayu jati dan kuningan dalam kerajinan berbasis media campuran adalah ...',
                    ['Agar berat benda berlipat ganda tanpa fungsi', 'Menghindari sifat monoton dan meningkatkan nilai estetika serta jual karya', 'Mengurangi kekuatan sambungan karya', 'Membuat bahan mudah berkarat'],
                    1,
                    'Perpaduan dua karakter bahan (misalnya hangatnya kayu dan kilaunya logam) menghasilkan tampilan unik dan nilai ekonomi yang lebih tinggi.',
                ),
                $this->mc(
                    'Komponen pengaman instalasi listrik rumah tangga yang otomatis memutus aliran listrik ketika terjadi korsleting atau beban berlebih adalah ...',
                    ['Sakelar lampu', 'Stopkontak', 'MCB (Miniature Circuit Breaker)', 'Steker dua kaki'],
                    2,
                    'MCB berfungsi memutus arus secara otomatis bila terjadi hubungan arus pendek (korsleting) atau daya melampaui batas aman.',
                ),
                $this->mc(
                    'Dalam budi daya ikan hias seperti cupang atau koi, pemberian pakan harus sesuai takaran karena pakan berlebih yang tidak termakan akan ...',
                    ['Mempercepat pertumbuhan tanaman di luar kolam', 'Membusuk di dasar wadah dan menurunkan kualitas air', 'Mengubah ikan air tawar menjadi ikan laut', 'Membuat air menjadi semakin jernih'],
                    1,
                    'Sisa pakan yang membusuk meningkatkan kadar amonia dan memicu munculnya penyakit jamur maupun bakteri pada ikan hias.',
                ),
                $this->mc(
                    'Metode pengawetan ikan segar dengan cara melumuri ikan memakai garam lalu menjemurnya di bawah sinar matahari disebut ...',
                    ['Pasteurisasi', 'Pengasinan dan pengeringan', 'Fermentasi asam', 'Pendinginan vakum'],
                    1,
                    'Garam menarik cairan keluar dari sel daging ikan dan menghambat pertumbuhan bakteri pembusuk, lalu pengeringan menguapkan sisa airnya.',
                ),
                $this->mc(
                    'Sebuah usaha pengolahan abon ikan mengeluarkan biaya bahan dan kemasan sebesar Rp150.000 untuk menghasilkan 10 bungkus abon. Jika ingin memperoleh keuntungan Rp5.000 per bungkus, harga jual per bungkus adalah ...',
                    ['Rp15.000', 'Rp20.000', 'Rp25.000', 'Rp30.000'],
                    1,
                    'Biaya modal (HPP) per bungkus = Rp150.000 / 10 = Rp15.000. Ditambah laba Rp5.000, maka harga jualnya Rp20.000 per bungkus.',
                ),
                $this->essay(
                    'Jelaskan mengapa rangkaian lampu di rumah tinggal dipasang menggunakan rangkaian paralel, bukan rangkaian seri!',
                    'Pada rangkaian paralel, setiap lampu memiliki jalur arus sendiri sehingga jika satu lampu padam atau dimatikan, lampu lainnya tetap menyala. Selain itu, tegangan yang diterima tiap lampu sama sehingga nyalanya sama terang.',
                    [
                        ['keyword' => 'paralel', 'weight' => 1],
                        ['keyword' => 'mati', 'weight' => 1],
                        ['keyword' => 'menyala', 'weight' => 1],
                        ['keyword' => 'tegangan', 'weight' => 1],
                    ],
                    0.5,
                    'Rangkaian paralel memberi kendali sakelar terpisah untuk tiap ruangan dan menjaga kestabilan nyala lampu.',
                ),
                $this->essay(
                    'Sebutkan dua metode pengawetan alami untuk hasil perikanan atau peternakan agar tidak cepat membusuk dan jelaskan prinsip kerjanya!',
                    'Pertama, pembekuan atau pendinginan pada suhu rendah untuk memperlambat aktivitas bakteri pembusuk. Kedua, pengasinan menggunakan garam untuk menyerap kandungan air pada daging sehingga bakteri tidak mudah berkembang.',
                    [
                        ['keyword' => 'dingin', 'weight' => 1],
                        ['keyword' => 'beku', 'weight' => 1],
                        ['keyword' => 'garam', 'weight' => 1],
                        ['keyword' => 'bakteri', 'weight' => 2],
                    ],
                    0.4,
                    'Pengawetan pangan bekerja dengan menghentikan atau memperlambat pertumbuhan mikroorganisme pembusuk melalui suhu ekstrem, pengurangan kadar air, atau garam.',
                ),
            ],
        );
    }
}
