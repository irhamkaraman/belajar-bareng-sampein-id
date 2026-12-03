<?php

namespace Database\Seeders\BankSoal;

use App\Enums\QuestionType;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class AgamaMulokAkmBankSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPai();
        $this->seedAgamaLain();
        $this->seedBahasaDaerah();
        $this->seedAkmTka();
    }

    /**
     * @param  array{0: string, 1: string, 2: string, 3: string}  $choices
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
        if (count($choices) !== 4 || ! isset($labels[$correctIndex])) {
            throw new InvalidArgumentException('Soal pilihan ganda harus memiliki tepat 4 opsi dan indeks benar 0-3.');
        }

        $options = [];
        foreach ($labels as $index => $label) {
            $options[] = [
                'label' => $label,
                'body' => $choices[$index],
                'is_correct' => $index === $correctIndex,
            ];
        }

        return [
            'type' => QuestionType::MultipleChoice,
            'body' => $body,
            'points' => $points,
            'explanation' => $explanation,
            'options' => $options,
        ];
    }

    /**
     * @param  array<int, array{keyword: string, weight: int}>  $keywords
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
        return [
            'type' => QuestionType::Essay,
            'body' => $body,
            'points' => $points,
            'explanation' => $explanation,
            'essay_key' => [
                'model_answer' => $modelAnswer,
                'keywords' => $keywords,
                'min_keyword_ratio' => $minKeywordRatio,
            ],
        ];
    }

    private function seedPai(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 1,
            slug: 'pai-kelas-1-hijaiah-rukun-iman',
            title: 'Huruf Hijaiah, Rukun Iman, dan Kasih Sayang',
            description: 'Latihan PAI Kelas 1 SD tentang huruf hijaiah dasar, harakat, rukun iman, dan akhlak terpuji.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Tanda baca harakat yang berbunyi vokal <strong>"a"</strong> dan terletak di atas huruf hijaiah disebut ...</p>',
                    ['Kasrah', 'Fathah', 'Dammah', 'Sukun'],
                    1,
                    '<p><strong>Fathah</strong> adalah garis miring kecil di atas huruf hijaiah yang menghasilkan bunyi vokal "a".</p>'
                ),
                $this->mc(
                    '<p>Urutan tiga huruf hijaiah pertama yang benar adalah ...</p>',
                    ['Alif, Ba, Ta', 'Ba, Ta, Alif', 'Alif, Ta, Jim', 'Jim, Ha, Kha'],
                    0,
                    '<p>Tiga huruf hijaiah pertama secara berurutan adalah <strong>Alif, Ba, dan Ta</strong>.</p>'
                ),
                $this->mc(
                    '<p>Rukun Iman dalam ajaran Islam berjumlah ...</p>',
                    ['4 perkara', '5 perkara', '6 perkara', '7 perkara'],
                    2,
                    '<p>Rukun Iman ada <strong>6 perkara</strong>, dimulai dari iman kepada Allah Swt. hingga iman kepada qada dan qadar.</p>'
                ),
                $this->mc(
                    '<p>Sebelum makan atau mulai belajar, anak muslim sebaiknya membaca ...</p>',
                    ['Hamdalah', 'Istigfar', 'Takbir', 'Basmalah'],
                    3,
                    '<p>Kita dianjurkan membaca <strong>basmalah</strong> (Bismillahirrahmanirrahim) sebelum melakukan kebaikan agar mendapat berkah dari Allah Swt.</p>'
                ),
                $this->mc(
                    '<p>Surah pertama dalam Al-Qur\'an yang selalu dibaca saat salat adalah ...</p>',
                    ['Al-Ikhlas', 'An-Nas', 'Al-Fatihah', 'Al-Falaq'],
                    2,
                    '<p>Surah <strong>Al-Fatihah</strong> merupakan surah pembuka dalam Al-Qur\'an dan wajib dibaca pada setiap rakaat salat.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan arti dari bacaan basmalah <em>(Bismillahirrahmanirrahim)</em> dengan singkat!</p>',
                    'Dengan menyebut nama Allah Yang Maha Pengasih lagi Maha Penyayang.',
                    [
                        ['keyword' => 'nama allah', 'weight' => 1],
                        ['keyword' => 'pengasih', 'weight' => 1],
                        ['keyword' => 'penyayang', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Arti basmalah adalah: Dengan menyebut nama Allah Yang Maha Pengasih lagi Maha Penyayang.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua contoh perbuatan baik yang menunjukkan kasih sayang kepada orang tua di rumah!</p>',
                    'Membantu orang tua merapikan tempat tidur dan berbicara dengan sopan serta menaati nasihat mereka.',
                    [
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'sopan', 'weight' => 1],
                        ['keyword' => 'patuh', 'weight' => 1],
                        ['keyword' => 'nasihat', 'weight' => 1],
                        ['keyword' => 'merapikan', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Contoh kasih sayang kepada orang tua antara lain membantu pekerjaan rumah, berbicara sopan, dan mendengarkan nasihat mereka.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 2,
            slug: 'pai-kelas-2-asmaul-husna-salat-wudu',
            title: 'Asmaul Husna, Wudu, dan Salat Fardu',
            description: 'Latihan PAI Kelas 2 SD mengenai Asmaul Husna, tata cara wudu, salat lima waktu, dan sifat jujur.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Asmaul Husna <strong>Al-Alim</strong> memiliki arti bahwa Allah Swt. Maha ...</p>',
                    ['Melihat', 'Mendengar', 'Mengetahui', 'Melindungi'],
                    2,
                    '<p><strong>Al-Alim</strong> artinya Allah Maha Mengetahui segala sesuatu yang tampak maupun yang tersembunyi.</p>'
                ),
                $this->mc(
                    '<p>Bagian tubuh pertama yang dibasuh setelah membaca niat saat melakukan rukun wudu adalah ...</p>',
                    ['Kedua kaki', 'Wajah', 'Kepala', 'Telinga'],
                    1,
                    '<p>Dalam rukun wudu, bagian yang pertama kali dibasuh setelah niat adalah <strong>wajah</strong> secara merata.</p>'
                ),
                $this->mc(
                    '<p>Jumlah rakaat salat fardu Magrib adalah ...</p>',
                    ['2 rakaat', '3 rakaat', '4 rakaat', '5 rakaat'],
                    1,
                    '<p>Salat Subuh 2 rakaat, Zuhur 4 rakaat, Asar 4 rakaat, <strong>Magrib 3 rakaat</strong>, dan Isya 4 rakaat.</p>'
                ),
                $this->mc(
                    '<p>Nabi yang terkenal sangat sabar dalam membuat kapal besar atas perintah Allah Swt. adalah ...</p>',
                    ['Nabi Nuh a.s.', 'Nabi Musa a.s.', 'Nabi Daud a.s.', 'Nabi Yusuf a.s.'],
                    0,
                    '<p><strong>Nabi Nuh a.s.</strong> tetap sabar berdakwah dan membuat perahu besar meskipun diejek oleh kaumnya.</p>'
                ),
                $this->mc(
                    '<p>Saat teman lupa membawa pensil ke kelas, sikap terpuji yang sebaiknya kita lakukan adalah ...</p>',
                    ['Menertawakannya', 'Membiarkannya saja', 'Meminjamkan pensil jika punya lebih', 'Menyembunyikan pensilnya'],
                    2,
                    '<p>Membantu teman yang kesulitan dengan meminjamkan alat tulis termasuk sikap saling tolong-menolong dalam kebaikan.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan empat bagian tubuh yang wajib dibasuh atau diusap dalam rukun wudu secara berurutan!</p>',
                    'Membasuh wajah, membasuh kedua tangan sampai siku, mengusap sebagian kepala, dan membasuh kedua kaki sampai mata kaki.',
                    [
                        ['keyword' => 'wajah', 'weight' => 1],
                        ['keyword' => 'tangan', 'weight' => 1],
                        ['keyword' => 'kepala', 'weight' => 1],
                        ['keyword' => 'kaki', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Rukun wudu meliputi niat, membasuh wajah, membasuh tangan sampai siku, mengusap kepala, membasuh kaki sampai mata kaki, dan tertib.</p>'
                ),
                $this->essay(
                    '<p>Mengapa seorang anak muslim harus membiasakan diri bersikap jujur di rumah dan di sekolah?</p>',
                    'Karena jujur membuat kita dipercaya orang lain, disayang Allah dan teman, serta hati menjadi tenang.',
                    [
                        ['keyword' => 'dipercaya', 'weight' => 1],
                        ['keyword' => 'disayang', 'weight' => 1],
                        ['keyword' => 'allah', 'weight' => 1],
                        ['keyword' => 'tenang', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Bersikap jujur adalah perintah Allah Swt. yang mendatangkan kepercayaan dari orang tua, guru, dan teman.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 3,
            slug: 'pai-kelas-3-sifat-allah-salat-rawatib',
            title: 'Sifat Wajib Allah, Salat Rawatib, dan Nabi Ibrahim',
            description: 'Latihan PAI Kelas 3 SD tentang sifat wajib Allah, salat sunah rawatib, bakti kepada orang tua, dan kisah Nabi Ibrahim a.s.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Sifat wajib Allah Swt. yang berarti Allah itu <strong>Ada</strong> adalah ...</p>',
                    ['Qidam', 'Baqa', 'Wujud', 'Wahdaniyah'],
                    2,
                    '<p><strong>Wujud</strong> berarti ada. Adanya alam semesta menjadi bukti bahwa Allah Swt. itu ada.</p>'
                ),
                $this->mc(
                    '<p>Salat sunah yang dikerjakan mengiringi salat fardu lima waktu, baik sebelum maupun sesudahnya, disebut salat ...</p>',
                    ['Duha', 'Tahajud', 'Tarawih', 'Rawatib'],
                    3,
                    '<p>Salat sunah <strong>rawatib</strong> terdiri atas qabliyah (sebelum salat fardu) dan ba\'diyah (sesudah salat fardu).</p>'
                ),
                $this->mc(
                    '<p>Wahyu pertama yang diturunkan kepada Nabi Muhammad saw. adalah Surah Al-Alaq ayat 1 sampai 5 yang berisi perintah untuk ...</p>',
                    ['Berdagang', 'Membaca', 'Berperang', 'Bepergian'],
                    1,
                    '<p>Kata pertama yang turun dalam Surah Al-Alaq adalah <em>Iqra</em> yang berarti <strong>bacalah</strong>.</p>'
                ),
                $this->mc(
                    '<p>Sikap Nabi Ismail a.s. ketika mendengar perintah Allah Swt. melalui ayahnya Nabi Ibrahim a.s. adalah ...</p>',
                    ['Menolak dengan marah', 'Ikhlas dan patuh', 'Bersembunyi di rumah', 'Mengeluh kepada teman'],
                    1,
                    '<p>Nabi Ismail a.s. menunjukkan ketaatan dan keikhlasan luar biasa terhadap perintah Allah Swt.</p>'
                ),
                $this->mc(
                    '<p>Salah satu contoh perilaku hormat dan patuh kepada guru di sekolah adalah ...</p>',
                    ['Berbicara keras saat guru menjelaskan', 'Mengerjakan tugas sekolah tepat waktu', 'Keluar kelas tanpa izin', 'Mengabaikan nasihat guru'],
                    1,
                    '<p>Menghormati guru dapat dilakukan dengan menyimak pelajaran dengan tertib dan mengerjakan tugas dengan sungguh-sungguh.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan perbedaan antara salat sunah rawatib <strong>qabliyah</strong> dan <strong>ba\'diyah</strong>!</p>',
                    'Salat rawatib qabliyah dikerjakan sebelum salat fardu, sedangkan salat rawatib ba\'diyah dikerjakan sesudah salat fardu.',
                    [
                        ['keyword' => 'sebelum', 'weight' => 1],
                        ['keyword' => 'sesudah', 'weight' => 1],
                        ['keyword' => 'fardu', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Qabliyah berarti sebelum salat fardu, sedangkan ba\'diyah dilaksanakan setelah selesai salat fardu.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua sifat terpuji yang dapat kita teladani dari kisah Nabi Ibrahim a.s. dan Nabi Ismail a.s.!</p>',
                    'Taat kepada perintah Allah Swt., sabar menghadapi ujian, dan ikhlas berkorban.',
                    [
                        ['keyword' => 'taat', 'weight' => 1],
                        ['keyword' => 'sabar', 'weight' => 1],
                        ['keyword' => 'ikhlas', 'weight' => 1],
                        ['keyword' => 'allah', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Nabi Ibrahim a.s. dan Nabi Ismail a.s. menjadi teladan dalam ketaatan, kesabaran, dan keikhlasan menjalankan perintah Allah Swt.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 4,
            slug: 'pai-kelas-4-al-hujurat-balig',
            title: 'Surah Al-Hujurat Ayat 13, Asmaul Husna, dan Usia Balig',
            description: 'Latihan PAI Kelas 4 SD tentang pesan pokok Q.S. Al-Hujurat ayat 13, lima Asmaul Husna, dan tanda-tanda balig.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Menurut Q.S. Al-Hujurat ayat 13, Allah Swt. menciptakan manusia berbangsa-bangsa dan bersuku-suku dengan tujuan agar mereka ...</p>',
                    ['Saling bersaing', 'Saling mengenal', 'Saling bermusuhan', 'Saling menyombongkan diri'],
                    1,
                    '<p>Dalam Q.S. Al-Hujurat ayat 13 dijelaskan tujuan keragaman manusia adalah <em>lita\'arafu</em>, yaitu untuk <strong>saling mengenal</strong>.</p>'
                ),
                $this->mc(
                    '<p>Menurut Q.S. Al-Hujurat ayat 13, ukuran kemuliaan seseorang di hadapan Allah Swt. adalah ...</p>',
                    ['Kekayaan harta', 'Jabatan tinggi', 'Ketakwaan', 'Ketampanan wajah'],
                    2,
                    '<p>Sesungguhnya orang yang paling mulia di antara manusia di sisi Allah adalah orang yang paling <strong>bertakwa</strong>.</p>'
                ),
                $this->mc(
                    '<p>Asmaul Husna <strong>As-Salam</strong> mengandung arti bahwa Allah Swt. Maha ...</p>',
                    ['Suci', 'Merajai', 'Memberi Keselamatan', 'Perkasa'],
                    2,
                    '<p><strong>As-Salam</strong> berarti Allah Maha Sejahtera dan Maha Memberi Keselamatan kepada makhluk-Nya.</p>'
                ),
                $this->mc(
                    '<p>Salah satu tanda seseorang telah memasuki usia <strong>balig</strong> menurut ilmu fikih bagi anak perempuan adalah ...</p>',
                    ['Suara menjadi lebih berat', 'Mengalami haid', 'Tinggi badan bertambah', 'Gigi susu tanggal'],
                    1,
                    '<p>Tanda balig menurut fikih untuk perempuan adalah keluarnya darah haid atau mencapai usia 15 tahun hijriah jika belum mengalaminya.</p>'
                ),
                $this->mc(
                    '<p>Kota tujuan hijrah Nabi Muhammad saw. bersama para sahabat dari Kota Makkah adalah ...</p>',
                    ['Taif', 'Baghdad', 'Madinah', 'Damaskus'],
                    2,
                    '<p>Nabi Muhammad saw. berhijrah dari Makkah ke Yasrib yang kemudian dikenal sebagai Kota <strong>Madinah</strong>.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan dua contoh sikap menghargai perbedaan suku dan budaya teman di sekolah sesuai pesan Q.S. Al-Hujurat ayat 13!</p>',
                    'Berteman dengan siapa saja tanpa membeda-bedakan suku dan tidak mengejek bahasa atau adat daerah teman.',
                    [
                        ['keyword' => 'berteman', 'weight' => 1],
                        ['keyword' => 'tidak mengejek', 'weight' => 1],
                        ['keyword' => 'menghormati', 'weight' => 1],
                        ['keyword' => 'perbedaan', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Menghargai perbedaan diwujudkan dengan mau berteman, bekerja sama, dan tidak mengolok-olok budaya atau logat teman.</p>'
                ),
                $this->essay(
                    '<p>Apa saja kewajiban utama seorang muslim setelah memasuki usia balig?</p>',
                    'Wajib melaksanakan salat lima waktu, berpuasa Ramadan, menutup aurat, dan bertanggung jawab atas semua amal perbuatannya.',
                    [
                        ['keyword' => 'salat', 'weight' => 1],
                        ['keyword' => 'puasa', 'weight' => 1],
                        ['keyword' => 'aurat', 'weight' => 1],
                        ['keyword' => 'tanggung jawab', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Setelah balig, seseorang berstatus mukalaf sehingga wajib menjalankan syariat Islam seperti salat, puasa, dan menjaga aurat.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 5,
            slug: 'pai-kelas-5-al-maun-zakat',
            title: 'Surah Al-Maun, Zakat Fitrah, dan Fathu Makkah',
            description: 'Latihan PAI Kelas 5 SD tentang makna Q.S. Al-Maun, ketentuan zakat fitrah, dan peristiwa Fathu Makkah.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam Q.S. Al-Maun, salah satu ciri orang yang mendustakan agama adalah ...</p>',
                    ['Suka bersedekah di pagi hari', 'Menghardik anak yatim', 'Membaca Al-Qur\'an setiap malam', 'Menjaga kebersihan masjid'],
                    1,
                    '<p>Q.S. Al-Maun ayat 2 menyebutkan bahwa orang yang mendustakan agama adalah orang yang <strong>menghardik anak yatim</strong>.</p>'
                ),
                $this->mc(
                    '<p>Besarnya zakat fitrah yang wajib dikeluarkan setiap jiwa dalam bentuk makanan pokok (beras) umumnya adalah ...</p>',
                    ['1 kg', '2,5 kg', '5 kg', '10 kg'],
                    1,
                    '<p>Takaran zakat fitrah adalah 1 sha\' atau setara dengan <strong>2,5 kg</strong> (atau 3,5 liter) beras per orang.</p>'
                ),
                $this->mc(
                    '<p>Waktu yang paling utama untuk menunaikan zakat fitrah adalah ...</p>',
                    ['Pada awal bulan Syawal setelah Idulfitri', 'Sejak terbenam matahari akhir Ramadan hingga sebelum salat Idulfitri', 'Pada bulan Muharam', 'Pada hari raya Iduladha'],
                    1,
                    '<p>Zakat fitrah wajib dibayarkan sebelum pelaksanaan salat Idulfitri agar dapat segera dinikmati oleh fakir miskin pada hari raya.</p>'
                ),
                $this->mc(
                    '<p>Peristiwa pembebasan Kota Makkah oleh Nabi Muhammad saw. bersama kaum muslimin secara damai pada tahun 8 Hijriah disebut ...</p>',
                    ['Perang Badar', 'Perjanjian Hudaibiyah', 'Fathu Makkah', 'Isra Mikraj'],
                    2,
                    '<p><strong>Fathu Makkah</strong> adalah peristiwa penaklukan dan pembebasan Kota Makkah tanpa pertumpahan darah.</p>'
                ),
                $this->mc(
                    '<p>Saat Fathu Makkah terjadi, sikap Nabi Muhammad saw. terhadap penduduk Makkah yang dahulu memusuhinya adalah ...</p>',
                    ['Mengusir seluruh penduduk keluar kota', 'Memberikan pengampunan dan memperlakukan mereka dengan damai', 'Merampas semua harta penduduk', 'Menghukum mereka di lapangan terbuka'],
                    1,
                    '<p>Rasulullah saw. memberikan amnesti umum dan memaafkan penduduk Makkah, menunjukkan akhlak mulia dalam Islam.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga ciri orang yang disebut mendustakan agama atau celaka dalam Surah Al-Maun!</p>',
                    'Menghardik anak yatim, tidak menganjurkan memberi makan orang miskin, lalai dalam salatnya, dan berbuat ria (pamer).',
                    [
                        ['keyword' => 'anak yatim', 'weight' => 1],
                        ['keyword' => 'orang miskin', 'weight' => 1],
                        ['keyword' => 'lalai', 'weight' => 1],
                        ['keyword' => 'ria', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Q.S. Al-Maun mengingatkan kita agar menyayangi anak yatim, peduli pada fakir miskin, khusyuk salat, dan ikhlas beramal.</p>'
                ),
                $this->essay(
                    '<p>Mengapa dalam Islam kita diwajibkan mengeluarkan zakat fitrah sebelum Hari Raya Idulfitri?</p>',
                    'Untuk menyucikan diri orang yang berpuasa dan membantu fakir miskin agar ikut berbahagia saat hari raya.',
                    [
                        ['keyword' => 'menyucikan', 'weight' => 1],
                        ['keyword' => 'fakir miskin', 'weight' => 1],
                        ['keyword' => 'hari raya', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Zakat fitrah berfungsi sebagai pembersih jiwa setelah berpuasa Ramadan dan wujud kepedulian sosial kepada fakir miskin.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 6,
            slug: 'pai-kelas-6-ad-duha-halal-haram',
            title: 'Surah Ad-Duha, Hukum Halal-Haram, dan Khulafaurasyidin',
            description: 'Latihan PAI Kelas 6 SD mengenai Q.S. Ad-Duha, pengertian halal dan haram, serta keteladanan Khulafaurasyidin.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Pada bagian akhir Q.S. Ad-Duha, Allah Swt. melarang kita berlaku sewenang-wenang terhadap anak yatim dan melarang kita ...</p>',
                    ['Membantu orang sakit', 'Membentak orang yang meminta-minta', 'Menuntut ilmu ke tempat jauh', 'Bekerja mencari nafkah'],
                    1,
                    '<p>Q.S. Ad-Duha ayat 9 dan 10 berpesan agar kita tidak berlaku sewenang-wenang terhadap anak yatim dan tidak menghardik peminta-minta.</p>'
                ),
                $this->mc(
                    '<p>Asmaul Husna <strong>Al-Ghaffar</strong> berarti Allah Swt. Maha ...</p>',
                    ['Pengampun', 'Pemberi Rezeki', 'Tunggal', 'Tempat Bergantung'],
                    0,
                    '<p><strong>Al-Ghaffar</strong> artinya Allah Maha Pengampun yang senantiasa mengampuni dosa hamba-Nya yang bertobat.</p>'
                ),
                $this->mc(
                    '<p>Segala sesuatu berupa makanan, minuman, atau perbuatan yang diperbolehkan oleh syariat Islam disebut ...</p>',
                    ['Makruh', 'Syubhat', 'Halal', 'Haram'],
                    2,
                    '<p><strong>Halal</strong> berarti sesuatu yang diizinkan atau diperbolehkan menurut hukum Islam.</p>'
                ),
                $this->mc(
                    '<p>Khalifah pertama setelah wafatnya Nabi Muhammad saw. yang terkenal tegas memerangi nabi palsu dan membukukan mushaf Al-Qur\'an adalah ...</p>',
                    ['Umar bin Khattab', 'Utsman bin Affan', 'Ali bin Abi Thalib', 'Abu Bakar Ash-Shiddiq'],
                    3,
                    '<p><strong>Abu Bakar Ash-Shiddiq</strong> adalah khalifah pertama dalam jajaran Khulafaurasyidin.</p>'
                ),
                $this->mc(
                    '<p>Khalifah kedua dalam Khulafaurasyidin yang mendapat gelar Al-Faruq dan menetapkan kalender Hijriah adalah ...</p>',
                    ['Abu Bakar Ash-Shiddiq', 'Umar bin Khattab', 'Utsman bin Affan', 'Ali bin Abi Thalib'],
                    1,
                    '<p><strong>Umar bin Khattab</strong> dikenal sebagai pemimpin yang adil, tegas, dan berjasa menetapkan penanggalan Hijriah.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan perbedaan antara makanan yang <strong>halal</strong> dan makanan yang <strong>haram</strong> beserta masing-masing satu contohnya!</p>',
                    'Makanan halal adalah makanan yang dibolehkan syariat Islam seperti nasi dan buah-buahan, sedangkan makanan haram adalah makanan yang dilarang seperti daging babi atau minuman keras.',
                    [
                        ['keyword' => 'dibolehkan', 'weight' => 1],
                        ['keyword' => 'dilarang', 'weight' => 1],
                        ['keyword' => 'contoh', 'weight' => 1],
                        ['keyword' => 'babi', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Halal berarti boleh dikonsumsi sesuai aturan agama (misalnya roti, ikan, buah), sementara haram dilarang untuk dimakan atau diminum (misalnya bangkai, darah, daging babi, khamar).</p>'
                ),
                $this->essay(
                    '<p>Tuliskan nama keempat Khulafaurasyidin secara berurutan dari yang pertama hingga keempat!</p>',
                    'Abu Bakar Ash-Shiddiq, Umar bin Khattab, Utsman bin Affan, dan Ali bin Abi Thalib.',
                    [
                        ['keyword' => 'abu bakar', 'weight' => 1],
                        ['keyword' => 'umar', 'weight' => 1],
                        ['keyword' => 'utsman', 'weight' => 1],
                        ['keyword' => 'ali', 'weight' => 1],
                    ],
                    0.75,
                    '<p>Urutan Khulafaurasyidin adalah Abu Bakar Ash-Shiddiq, Umar bin Khattab, Utsman bin Affan, dan Ali bin Abi Thalib.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 7,
            slug: 'pai-kelas-7-tajwid-bani-umayyah',
            title: 'Tajwid Alif Lam, Iman kepada Malaikat, dan Bani Umayyah',
            description: 'Latihan PAI Kelas 7 SMP tentang hukum bacaan Alif Lam, tugas malaikat Allah, dan peradaban Dinasti Bani Umayyah.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Hukum bacaan apabila Alif Lam bertemu huruf yang membuat bunyi huruf "lam" melebur dan masuk ke huruf berikutnya disebut ...</p>',
                    ['Alif Lam Qamariah', 'Alif Lam Syamsiah', 'Idgam Bigunnah', 'Izhar Halqi'],
                    1,
                    '<p><strong>Alif Lam Syamsiah</strong> terjadi saat alif lam bertemu 14 huruf syamsiah sehingga bunyi lam tidak terbaca jelas dan melebur ke huruf berikutnya (ditandai tasydid).</p>'
                ),
                $this->mc(
                    '<p>Pada lafaz <strong>"Al-Hamdu"</strong>, hukum bacaan Alif Lam yang berlaku adalah Alif Lam Qamariah karena huruf lam bertemu huruf ...</p>',
                    ['Alif', 'Ha', 'Mim', 'Dal'],
                    1,
                    '<p>Huruf <strong>Ha (ح)</strong> termasuk dalam 14 huruf qamariah sehingga bunyi "Al" dibaca jelas.</p>'
                ),
                $this->mc(
                    '<p>Malaikat Allah Swt. yang bertugas mencatat segala amal kebaikan manusia selama hidup adalah ...</p>',
                    ['Malaikat Mikail', 'Malaikat Israfil', 'Malaikat Raqib', 'Malaikat Atid'],
                    2,
                    '<p><strong>Malaikat Raqib</strong> mencatat amal kebaikan, sedangkan Malaikat Atid mencatat amal keburukan manusia.</p>'
                ),
                $this->mc(
                    '<p>Dinasti Bani Umayyah di Damaskus didirikan pada tahun 41 H / 661 M oleh ...</p>',
                    ['Abdul Malik bin Marwan', 'Muawiyah bin Abu Sufyan', 'Umar bin Abdul Aziz', 'Abdurrahman ad-Dakhil'],
                    1,
                    '<p><strong>Muawiyah bin Abu Sufyan</strong> adalah pendiri sekaligus khalifah pertama Dinasti Bani Umayyah di Damaskus.</p>'
                ),
                $this->mc(
                    '<p>Salah satu bukti kemajuan peradaban Islam masa Bani Umayyah di Andalusia (Spanyol) yang terkenal sebagai pusat ilmu pengetahuan dunia adalah kota ...</p>',
                    ['Cordoba', 'Kufah', 'Basrah', 'Samarkand'],
                    0,
                    '<p>Kota <strong>Cordoba</strong> di Andalusia menjadi pusat ilmu pengetahuan, perpustakaan, dan arsitektur Islam yang maju di Eropa pada masa Bani Umayyah.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan perbedaan cara membaca Alif Lam Syamsiah dan Alif Lam Qamariah!</p>',
                    'Pada Alif Lam Syamsiah, bunyi huruf lam melebur ke huruf berikutnya dan ditandai tasydid, sedangkan pada Alif Lam Qamariah bunyi huruf lam dibaca jelas dengan tanda sukun.',
                    [
                        ['keyword' => 'melebur', 'weight' => 1],
                        ['keyword' => 'tasydid', 'weight' => 1],
                        ['keyword' => 'jelas', 'weight' => 1],
                        ['keyword' => 'sukun', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Alif Lam Qamariah dibaca jelas bunyi "Al"-nya (izhar), sedangkan Alif Lam Syamsiah dibaca melebur ke huruf sesudahnya (idgam).</p>'
                ),
                $this->essay(
                    '<p>Bagaimana sikap yang tepat dalam kehidupan sehari-hari sebagai wujud iman kepada malaikat Raqib dan Atid?</p>',
                    'Selalu berhati-hati dalam berbicara dan bertindak, menjauhi perbuatan dosa meskipun sendirian, dan rajin berbuat kebaikan.',
                    [
                        ['keyword' => 'hati', 'weight' => 1],
                        ['keyword' => 'kebaikan', 'weight' => 1],
                        ['keyword' => 'menjauhi', 'weight' => 1],
                        ['keyword' => 'dosa', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Keyakinan bahwa setiap amal dicatat membuat seorang muslim berhati-hati dalam ucapan dan perbuatan baik di tempat ramai maupun sepi.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 8,
            slug: 'pai-kelas-8-qalqalah-abbasiyah',
            title: 'Hukum Qalqalah, Kitab Allah, dan Masa Bani Abbasiyah',
            description: 'Latihan PAI Kelas 8 SMP tentang bacaan qalqalah, iman kepada kitab-kitab Allah, salat sunah, dan kejayaan Bani Abbasiyah.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Berikut ini yang termasuk lima huruf qalqalah adalah ...</p>',
                    ['Ba, Jim, Dal, Tha, Qaf', 'Alif, Ba, Ta, Tsa, Jim', 'Lam, Mim, Nun, Wawu, Ya', 'Sin, Syin, Shad, Dhad, Tha'],
                    0,
                    '<p>Huruf qalqalah ada lima, yaitu <strong>Ba, Jim, Dal, Tha, dan Qaf</strong> (sering disingkat "baju di toko").</p>'
                ),
                $this->mc(
                    '<p>Hukum bacaan qalqalah yang terjadi apabila huruf qalqalah berharakat sukun asli di tengah kata disebut ...</p>',
                    ['Qalqalah Kubra', 'Qalqalah Sugra', 'Mad Thabi\'i', 'Iqlab'],
                    1,
                    '<p><strong>Qalqalah Sugra</strong> terjadi di tengah kalimat karena huruf qalqalah berharakat sukun asli sehingga pantulannya terdengar ringan.</p>'
                ),
                $this->mc(
                    '<p>Kitab suci yang diturunkan Allah Swt. kepada Nabi Daud a.s. adalah ...</p>',
                    ['Taurat', 'Zabur', 'Injil', 'Al-Qur\'an'],
                    1,
                    '<p>Kitab <strong>Zabur</strong> diturunkan kepada Nabi Daud a.s., Taurat kepada Nabi Musa a.s., Injil kepada Nabi Isa a.s., dan Al-Qur\'an kepada Nabi Muhammad saw.</p>'
                ),
                $this->mc(
                    '<p>Lembaga pusat penerjemahan, perpustakaan, dan penelitian ilmu pengetahuan yang didirikan pada masa kejayaan Bani Abbasiyah di Baghdad bernama ...</p>',
                    ['Baitul Mal', 'Baitul Hikmah', 'Darul Arqam', 'Masjid Quba'],
                    1,
                    '<p><strong>Baitul Hikmah</strong> di Baghdad menjadi pusat keilmuan terbesar dunia pada masa Khalifah Harun ar-Rasyid dan Al-Ma\'mun.</p>'
                ),
                $this->mc(
                    '<p>Sujud yang dilakukan seseorang ketika mendapatkan nikmat besar atau terhindar dari musibah disebut sujud ...</p>',
                    ['Sahwi', 'Tilawah', 'Syukur', 'Rukun'],
                    2,
                    '<p><strong>Sujud syukur</strong> dilakukan sebagai ungkapan terima kasih kepada Allah Swt. atas nikmat atau keselamatan yang diterima.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan perbedaan antara <strong>Qalqalah Sugra</strong> dan <strong>Qalqalah Kubra</strong>!</p>',
                    'Qalqalah Sugra terjadi ketika huruf qalqalah mati di tengah kata dan dibaca memantul ringan, sedangkan Qalqalah Kubra terjadi ketika huruf qalqalah berada di akhir kalimat atau waqaf sehingga dibaca memantul lebih kuat.',
                    [
                        ['keyword' => 'tengah', 'weight' => 1],
                        ['keyword' => 'akhir', 'weight' => 1],
                        ['keyword' => 'waqaf', 'weight' => 1],
                        ['keyword' => 'memantul', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Qalqalah Sugra berada di tengah kata (pantulan ringan), sementara Qalqalah Kubra berada di akhir bacaan/waqaf (pantulan lebih jelas dan kuat).</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua tokoh ilmuwan muslim pada masa Bani Abbasiyah beserta bidang keilmuannya!</p>',
                    'Al-Khawarizmi di bidang matematika (aljabar) dan Ibnu Sina di bidang kedokteran.',
                    [
                        ['keyword' => 'khawarizmi', 'weight' => 1],
                        ['keyword' => 'matematika', 'weight' => 1],
                        ['keyword' => 'ibnu sina', 'weight' => 1],
                        ['keyword' => 'kedokteran', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Pada masa Bani Abbasiyah lahir banyak ilmuwan seperti Al-Khawarizmi (matematika), Ibnu Sina (kedokteran), Al-Biruni (astronomi), dan Ibnu al-Haitsam (optik).</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pai',
            gradeNumber: 9,
            slug: 'pai-kelas-9-hari-akhir-walisongo',
            title: 'Hari Akhir, Ibadah Kurban, dan Sejarah Wali Songo',
            description: 'Latihan PAI Kelas 9 SMP mengenai iman kepada hari akhir, ketentuan kurban dan akikah, serta dakwah Wali Songo di Nusantara.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Peristiwa dibangkitkannya kembali seluruh manusia dari alam kubur setelah tiupan sangkakala kedua disebut ...</p>',
                    ['Yaumul Barzakh', 'Yaumul Ba\'ats', 'Yaumul Mizan', 'Yaumul Jaza'],
                    1,
                    '<p><strong>Yaumul Ba\'ats</strong> berarti hari kebangkitan manusia dari alam kubur menuju Padang Mahsyar.</p>'
                ),
                $this->mc(
                    '<p>Penyembelihan hewan kurban dilaksanakan pada Hari Raya Iduladha tanggal 10 Zulhijah dan hari tasyrik, yaitu tanggal ...</p>',
                    ['1, 2, dan 3 Syawal', '11, 12, dan 13 Zulhijah', '14, 15, dan 16 Ramadan', '8, 9, dan 10 Muharam'],
                    1,
                    '<p>Waktu penyembelihan hewan kurban adalah sejak selesai salat Iduladha 10 Zulhijah hingga terbenam matahari pada <strong>13 Zulhijah</strong>.</p>'
                ),
                $this->mc(
                    '<p>Untuk akikah anak laki-laki yang baru lahir, jumlah kambing atau domba yang disunahkan adalah ...</p>',
                    ['1 ekor', '2 ekor', '3 ekor', '4 ekor'],
                    1,
                    '<p>Menurut sunah Nabi Muhammad saw., akikah untuk anak laki-laki adalah <strong>2 ekor kambing</strong> dan untuk anak perempuan 1 ekor kambing.</p>'
                ),
                $this->mc(
                    '<p>Wali Songo yang dikenal berdakwah secara damai melalui pendekatan budaya seperti pertunjukan wayang kulit dan tembang Jawa adalah ...</p>',
                    ['Sunan Gresik', 'Sunan Bonang', 'Sunan Kalijaga', 'Sunan Kudus'],
                    2,
                    '<p><strong>Sunan Kalijaga</strong> memadukan nilai-nilai ajaran Islam ke dalam seni wayang, gamelan, dan tembang agar mudah diterima masyarakat Jawa.</p>'
                ),
                $this->mc(
                    '<p>Sikap optimis dan pantang menyerah karena meyakini setiap usaha yang baik akan mendapat pertolongan Allah Swt. berkaitan dengan iman kepada ...</p>',
                    ['Qada dan Qadar disertai ikhtiar', 'Kitab terdahulu', 'Jin dan setan', 'Benda pusaka'],
                    0,
                    '<p>Iman kepada <strong>Qada dan Qadar</strong> mendorong seorang muslim untuk selalu berikhtiar maksimal, berdoa, dan bertawakal kepada Allah Swt.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga syarat sah hewan yang boleh dijadikan hewan kurban!</p>',
                    'Hewan harus berupa hewan ternak (unta, sapi, kerbau, atau kambing/domba), sudah cukup umur, serta sehat dan tidak cacat.',
                    [
                        ['keyword' => 'ternak', 'weight' => 1],
                        ['keyword' => 'cukup umur', 'weight' => 1],
                        ['keyword' => 'sehat', 'weight' => 1],
                        ['keyword' => 'tidak cacat', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Syarat hewan kurban meliputi jenis hewan ternak yang ditentukan syariat, memenuhi batas umur minimal, serta sehat dan bebas cacat berat.</p>'
                ),
                $this->essay(
                    '<p>Mengapa dakwah Islam yang dilakukan oleh para Wali Songo dapat diterima dengan damai oleh masyarakat Nusantara?</p>',
                    'Karena Wali Songo berdakwah dengan cara santun, tanpa paksaan, serta menghargai dan memanfaatkan budaya lokal seperti wayang, tembang, dan adat setempat.',
                    [
                        ['keyword' => 'damai', 'weight' => 1],
                        ['keyword' => 'santun', 'weight' => 1],
                        ['keyword' => 'budaya', 'weight' => 1],
                        ['keyword' => 'wayang', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Pendekatan kultural dan akhlak mulia para Wali Songo membuat masyarakat tertarik memeluk Islam tanpa konflik.</p>'
                ),
            ]
        );
    }

    private function seedAgamaLain(): void
    {
        $this->seedPak();
        $this->seedKatolik();
        $this->seedHindu();
        $this->seedBuddha();
        $this->seedKhonghucu();
    }

    private function seedPak(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 3,
            slug: 'pak-kelas-3-allah-mencipta-sesama',
            title: 'Allah Pencipta dan Mengasihi Sesama',
            description: 'Latihan Pendidikan Agama Kristen Kelas 3 SD tentang rasa syukur atas ciptaan Tuhan dan mengasihi sesama.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Menurut Kitab Kejadian, Allah menciptakan manusia pada hari ke ...</p>',
                    ['Keempat', 'Kelima', 'Keenam', 'Ketujuh'],
                    2,
                    '<p>Allah menciptakan manusia dan hewan darat pada hari <strong>keenam</strong>, lalu melihat segala ciptaan-Nya itu sungguh amat baik.</p>'
                ),
                $this->mc(
                    '<p>Cara bersyukur atas tubuh dan anggota badan yang Tuhan berikan kepada kita adalah ...</p>',
                    ['Merawat kebersihan dan kesehatan tubuh', 'Mengejek kekurangan fisik teman', 'Malas makan makanan bergizi', 'Tidur terlalu larut malam'],
                    0,
                    '<p>Menjaga kebersihan, makan teratur, dan memakai anggota tubuh untuk kebaikan adalah wujud syukur kepada Tuhan.</p>'
                ),
                $this->mc(
                    '<p>Dalam perumpamaan tentang Orang Samaria yang Murah Hati, orang yang menolong korban perampokan di jalan adalah ...</p>',
                    ['Seorang imam', 'Seorang Lewi', 'Seorang Samaria', 'Seorang pedagang kaya'],
                    2,
                    '<p><strong>Orang Samaria</strong> menolong korban yang terluka dengan tulus tanpa memandang perbedaan suku atau latar belakang.</p>'
                ),
                $this->mc(
                    '<p>Ketika ada teman baru di kelas yang berbeda suku dan logat bicara, sikap anak Kristen yang tepat adalah ...</p>',
                    ['Menjauhinya karena berbeda', 'Menyambut dan mengajaknya bermain bersama', 'Menertawakan cara bicaranya', 'Membiarkannya duduk sendirian'],
                    1,
                    '<p>Yesus mengajarkan kita untuk mengasihi semua orang dan menerima sesama sebagai teman.</p>'
                ),
                $this->mc(
                    '<p>Doa yang diajarkan langsung oleh Tuhan Yesus kepada murid-murid-Nya adalah doa ...</p>',
                    ['Doa Syukur Panen', 'Doa Bapa Kami', 'Doa Sebelum Tidur', 'Doa Pengakuan Dosa'],
                    1,
                    '<p><strong>Doa Bapa Kami</strong> diajarkan Tuhan Yesus sebagai contoh doa yang tulus dan sederhana kepada Allah Bapa.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua cara sederhana mengasihi anggota keluarga di rumah sesuai ajaran Tuhan Yesus!</p>',
                    'Membantu orang tua membersihkan rumah dan rukun serta mau berbagi mainan dengan saudara.',
                    [
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'orang tua', 'weight' => 1],
                        ['keyword' => 'rukun', 'weight' => 1],
                        ['keyword' => 'berbagi', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Mengasihi keluarga dapat dilakukan lewat ketaatan, membantu pekerjaan rumah, saling menghormati, dan hidup rukun.</p>'
                ),
                $this->essay(
                    '<p>Apa pesan utama yang dapat kita pelajari dari kisah Orang Samaria yang Murah Hati?</p>',
                    'Kita harus menolong siapa saja yang membutuhkan bantuan dengan tulus tanpa membeda-bedakan suku, agama, atau latar belakangnya.',
                    [
                        ['keyword' => 'menolong', 'weight' => 1],
                        ['keyword' => 'tulus', 'weight' => 1],
                        ['keyword' => 'membeda', 'weight' => 1],
                        ['keyword' => 'sesama', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Sesama manusia adalah siapa pun yang membutuhkan pertolongan kita, bukan hanya orang yang dekat atau sama dengan kita.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 6,
            slug: 'pak-kelas-6-kasih-ibadah-sesama',
            title: 'Ibadah yang Sejati dan Buah Roh dalam Kasih',
            description: 'Latihan Pendidikan Agama Kristen Kelas 6 SD tentang ibadah sejati, buah Roh, dan pelayanan kepada sesama.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Ibadah yang sejati menurut ajaran Alkitab (Roma 12:1) berarti mempersembahkan seluruh hidup yang berkenan kepada Allah melalui ...</p>',
                    ['Pujian di gereja pada hari Minggu saja', 'Perkataan dan perbuatan baik setiap hari', 'Pakaian baru saat perayaan Natal', 'Mengumpulkan harta sebanyak mungkin'],
                    1,
                    '<p>Ibadah sejati tidak hanya dilakukan di gedung gereja, melainkan juga lewat perbuatan kasih dan ketaatan sehari-hari.</p>'
                ),
                $this->mc(
                    '<p>Dalam surat Galatia 5:22-23, yang termasuk bagian dari <strong>buah Roh</strong> adalah ...</p>',
                    ['Iri hati dan perselisihan', 'Kasih, sukacita, damai sejahtera, dan kesabaran', 'Kesombongan dan amarah', 'Kemalasan dan ketakutan'],
                    1,
                    '<p>Buah Roh dalam Galatia 5:22-23 adalah kasih, sukacita, damai sejahtera, kesabaran, kemurahan, kebaikan, kesetiaan, kelemahlembutan, dan penguasaan diri.</p>'
                ),
                $this->mc(
                    '<p>Ketika seorang teman tidak sengaja merusak barang milik kita lalu meminta maaf dengan tulus, sikap yang sesuai teladan Kristus adalah ...</p>',
                    ['Membalas merusak barang miliknya', 'Memaafkannya dengan tulus', 'Memarahinya di depan seluruh kelas', 'Memusuhinya sampai lulus sekolah'],
                    1,
                    '<p>Tuhan Yesus mengajar murid-Nya untuk mengampuni orang yang bersalah sebagaimana Allah mengampuni kita.</p>'
                ),
                $this->mc(
                    '<p>Menjaga kebersihan sungai dan menanam pohon di lingkungan sekitar merupakan bentuk ketaatan terhadap tugas manusia sebagai ...</p>',
                    ['Penguasa yang bebas merusak alam', 'Pemelihara ciptaan Tuhan', 'Penonton perubahan lingkungan', 'Pemilik tunggal bumi'],
                    1,
                    '<p>Dalam Kejadian 2:15, Tuhan menempatkan manusia di taman Eden untuk mengusahakan dan memelihara ciptaan-Nya.</p>'
                ),
                $this->mc(
                    '<p>Menolong korban bencana alam tanpa mengharapkan pujian termasuk perbuatan ...</p>',
                    ['Diakonia (pelayanan kasih)', 'Persaingan sosial', 'Kesombongan rohani', 'Kewajiban terpaksa'],
                    0,
                    '<p><strong>Diakonia</strong> adalah pelayanan kasih kepada sesama yang membutuhkan bantuan.</p>'
                ),
                $this->essay(
                    '<p>Mengapa ibadah di hari Minggu harus disertai dengan perbuatan baik dalam kehidupan sehari-hari?</p>',
                    'Karena iman dan ibadah yang sejati harus terbukti lewat kasih, kejujuran, dan kepedulian kepada sesama setiap hari.',
                    [
                        ['keyword' => 'kasih', 'weight' => 1],
                        ['keyword' => 'perbuatan', 'weight' => 1],
                        ['keyword' => 'sesama', 'weight' => 1],
                        ['keyword' => 'sehari', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Ibadah tanpa perbuatan kasih belum mencerminkan ketaatan penuh kepada firman Tuhan.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga contoh buah Roh menurut Galatia 5:22-23 beserta penerapannya di sekolah!</p>',
                    'Kasih dengan menolong teman, kesabaran saat antre atau berdiskusi, dan penguasaan diri agar tidak mudah marah.',
                    [
                        ['keyword' => 'kasih', 'weight' => 1],
                        ['keyword' => 'kesabaran', 'weight' => 1],
                        ['keyword' => 'penguasaan diri', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Buah Roh tampak nyata ketika pelajar hidup rukun, sabar, jujur, dan mampu mengendalikan emosi di lingkungan sekolah.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 7,
            slug: 'pak-kelas-7-pengampunan-bertobat',
            title: 'Pengampunan, Pertobatan, dan Memelihara Alam',
            description: 'Latihan Pendidikan Agama Kristen Kelas 7 SMP tentang makna pertobatan, pengampunan, dan tanggung jawab terhadap alam.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam Perjanjian Baru, kata pertobatan <em>(metanoia)</em> memiliki arti perubahan ...</p>',
                    ['Tempat tinggal dan pekerjaan', 'Cara berpikir, hati, dan arah hidup kembali kepada Tuhan', 'Nama panggilan seseorang', 'Pakaian ibadah setiap minggu'],
                    1,
                    '<p><strong>Bertobat</strong> berarti berbalik dari perbuatan dosa serta mengubah pola pikir dan perilaku sesuai kehendak Allah.</p>'
                ),
                $this->mc(
                    '<p>Dalam kisah Zakheus si pemungut cukai (Lukas 19:1-10), bukti nyata pertobatannya setelah bertemu Yesus adalah ...</p>',
                    ['Membeli rumah lebih besar di Yerikho', 'Membagikan setengah hartanya kepada orang miskin dan mengembalikan empat kali lipat jika memeras', 'Bersembunyi dari masyarakat', 'Berhenti berdoa di rumah ibadat'],
                    1,
                    '<p>Zakheus menunjukkan pertobatan nyata lewat tindakan pemulihan bagi orang miskin dan orang yang pernah dirugikannya.</p>'
                ),
                $this->mc(
                    '<p>Ketika Petrus bertanya berapa kali harus mengampuni saudara yang bersalah, Tuhan Yesus menjawab ...</p>',
                    ['Tiga kali saja', 'Tujuh kali saja', 'Tujuh puluh kali tujuh kali', 'Satu kali dalam setahun'],
                    2,
                    '<p>Jawaban "tujuh puluh kali tujuh kali" (Matius 18:22) mengajarkan bahwa pengampunan tidak boleh dibatasi jumlahnya.</p>'
                ),
                $this->mc(
                    '<p>Sikap remaja Kristen yang bertanggung jawab terhadap kelestarian lingkungan di sekolah adalah ...</p>',
                    ['Membuang sampah plastik di laci meja', 'Menghemat air dan listrik serta memilah sampah', 'Menebang tanaman hias di taman sekolah', 'Membiarkan keran air terus mengalir'],
                    1,
                    '<p>Menghemat sumber daya dan menjaga kebersihan adalah langkah nyata memelihara alam ciptaan Allah.</p>'
                ),
                $this->mc(
                    '<p>Pengampunan Allah kepada manusia berdosa diwujudkan secara nyata melalui ...</p>',
                    ['Kekayaan materi bagi orang tertentu', 'Karya penyelamatan Yesus Kristus', 'Hukum adat istiadat manusia', 'Kekuatan fisik manusia'],
                    1,
                    '<p>Dalam iman Kristen, pengorbanan Yesus Kristus menjadi bukti kasih dan pengampunan Allah bagi umat manusia.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan mengapa pertobatan sejati tidak cukup hanya diucapkan dengan kata-kata!</p>',
                    'Karena pertobatan sejati harus disertai perubahan perilaku nyata, meninggalkan kesalahan lama, dan memperbaiki hubungan dengan Tuhan serta sesama.',
                    [
                        ['keyword' => 'perubahan', 'weight' => 1],
                        ['keyword' => 'perilaku', 'weight' => 1],
                        ['keyword' => 'nyata', 'weight' => 1],
                        ['keyword' => 'sesama', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Seperti teladan Zakheus, pertobatan sejati menghasilkan tindakan nyata yang membawa pemulihan.</p>'
                ),
                $this->essay(
                    '<p>Mengapa kita perlu belajar mengampuni orang lain walaupun kesalahan yang ia buat terasa menyakitkan?</p>',
                    'Karena Allah telah lebih dahulu mengampuni kita, dan mengampuni membebaskan hati dari dendam sehingga tercipta damai.',
                    [
                        ['keyword' => 'allah', 'weight' => 1],
                        ['keyword' => 'mengampuni', 'weight' => 1],
                        ['keyword' => 'dendam', 'weight' => 1],
                        ['keyword' => 'damai', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Pengampunan memutus rantai dendam dan memelihara kedamaian batin maupun hubungan antarmanusia.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 9,
            slug: 'pak-kelas-9-gereja-pelayanan-masyarakat',
            title: 'Panggilan Gereja dan Menjadi Garam serta Terang Dunia',
            description: 'Latihan Pendidikan Agama Kristen Kelas 9 SMP mengenai tri tugas gereja, toleransi, dan peran remaja di masyarakat majemuk.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Tiga tugas panggilan gereja di tengah dunia dikenal dengan istilah koinonia, marturia, dan diakonia. Arti dari <strong>koinonia</strong> adalah ...</p>',
                    ['Bersaksi tentang kebenaran', 'Bersekutu dalam kasih', 'Membangun gedung megah', 'Mengumpulkan dana'],
                    1,
                    '<p><strong>Koinonia</strong> berarti persekutuan, <strong>marturia</strong> berarti kesaksian, dan <strong>diakonia</strong> berarti pelayanan.</p>'
                ),
                $this->mc(
                    '<p>Dalam Matius 5:13-16, Tuhan Yesus menyebut para pengikut-Nya sebagai <strong>garam dan terang dunia</strong>. Makna menjadi garam dunia adalah ...</p>',
                    ['Menyombongkan iman di depan umum', 'Memberi pengaruh baik dan mencegah kerusakan moral di masyarakat', 'Menjauhi pergaulan dengan tetangga berbeda agama', 'Mencari keuntungan pribadi di gereja'],
                    1,
                    '<p>Seperti garam memberi rasa dan mencegah pembusukan, orang percaya dipanggil membawa kebaikan dan kejujuran di lingkungannya.</p>'
                ),
                $this->mc(
                    '<p>Sikap remaja Kristen dalam menjaga kerukunan di Indonesia yang memiliki keberagaman agama dan budaya adalah ...</p>',
                    ['Menganggap kelompok lain sebagai musuh', 'Menghormati keyakinan orang lain dan bekerja sama dalam kegiatan sosial', 'Menolak berteman dengan warga berbeda suku', 'Memaksakan pendapat sendiri saat rapat OSIS'],
                    1,
                    '<p>Menghormati perbedaan dan bekerja sama demi kebaikan bersama mencerminkan kasih Kristus di masyarakat majemuk.</p>'
                ),
                $this->mc(
                    '<p>Pelayanan gereja berupa aksi donor darah, bantuan pendidikan anak kurang mampu, dan bakti sosial termasuk panggilan ...</p>',
                    ['Marturia', 'Diakonia', 'Liturgia', 'Koinonia'],
                    1,
                    '<p>Pelayanan sosial untuk menolong sesama tanpa memandang latar belakang disebut <strong>diakonia</strong>.</p>'
                ),
                $this->mc(
                    '<p>Contoh nyata menjadi <strong>terang dunia</strong> bagi pelajar SMP di era digital adalah ...</p>',
                    ['Menyebarkan berita bohong di grup kelas', 'Menggunakan media sosial untuk menyebarkan kata-kata positif dan jujur', 'Mengejek penampilan teman di kolom komentar', 'Menyalin tugas teman tanpa izin'],
                    1,
                    '<p>Menjadi terang di dunia digital berarti berkata jujur, santun, dan tidak melakukan perundungan siber.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan secara singkat arti dari tiga tugas panggilan gereja: koinonia, marturia, dan diakonia!</p>',
                    'Koinonia adalah persekutuan antarjemaat, marturia adalah kesaksian iman melalui kata dan perbuatan, dan diakonia adalah pelayanan kasih kepada sesama yang membutuhkan.',
                    [
                        ['keyword' => 'persekutuan', 'weight' => 1],
                        ['keyword' => 'kesaksian', 'weight' => 1],
                        ['keyword' => 'pelayanan', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Ketiga panggilan gereja tersebut saling melengkapi agar gereja bertumbuh ke dalam dan berdampak bagi masyarakat sekitar.</p>'
                ),
                $this->essay(
                    '<p>Berikan dua contoh konkret bagaimana seorang siswa kelas 9 dapat menjadi garam dan terang di sekolah!</p>',
                    'Menolak mencontek saat ujian untuk menjaga kejujuran dan merangkul teman yang kesulitan belajar atau dikucilkan.',
                    [
                        ['keyword' => 'jujur', 'weight' => 1],
                        ['keyword' => 'mencontek', 'weight' => 1],
                        ['keyword' => 'menolong', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kejujuran akademik dan kepedulian terhadap teman sebaya adalah kesaksian iman yang nyata di lingkungan sekolah.</p>'
                ),
            ]
        );
    }

    private function seedKatolik(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 3,
            slug: 'pendidikan-agama-katolik-kelas-3-tuhan-mengasihi',
            title: 'Tuhan Mengasihi dan Mengembangkan Talenta',
            description: 'Latihan Pendidikan Agama Katolik Kelas 3 SD tentang kasih Tuhan, talenta, dan hormat kepada orang tua.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Kemampuan atau bakat istimewa yang dianugerahkan Tuhan kepada setiap orang disebut ...</p>',
                    ['Harta', 'Talenta', 'Jabatan', 'Hadiah ulang tahun'],
                    1,
                    '<p><strong>Talenta</strong> adalah karunia kemampuan dari Tuhan yang perlu dilatih dan digunakan untuk kebaikan bersama.</p>'
                ),
                $this->mc(
                    '<p>Dalam Injil, ketika murid-murid mencoba menghalangi anak-anak datang kepada-Nya, sikap Tuhan Yesus adalah ...</p>',
                    ['Menyuruh anak-anak pulang', 'Membiarkan anak-anak datang dan memberkati mereka', 'Memarahi anak-anak karena berisik', 'Menutup pintu rumah'],
                    1,
                    '<p>Yesus sangat mengasihi anak-anak dan bersabda, "Biarkanlah anak-anak itu datang kepada-Ku."</p>'
                ),
                $this->mc(
                    '<p>Jika Tuhan memberi kita talenta suara yang merdu atau pintar menggambar, cara yang baik untuk mengembangkannya adalah ...</p>',
                    ['Menyimpannya sendiri dan tidak mau ikut lomba', 'Rajin berlatih dan memakainya untuk melayani atau menghibur sesama', 'Menggunakannya untuk menyombongkan diri', 'Berhenti berlatih karena sudah merasa hebat'],
                    1,
                    '<p>Talenta akan bertumbuh bila kita rajin berlatih dengan rendah hati dan memanfaatkannya bagi orang lain.</p>'
                ),
                $this->mc(
                    '<p>Pemimpin tertinggi umat Katolik sedunia yang berkedudukan di Vatikan disebut ...</p>',
                    ['Pastor paroki', 'Katekis', 'Paus', 'Diakon'],
                    2,
                    '<p><strong>Paus</strong> adalah Uskup Roma sekaligus pemimpin tertinggi Gereja Katolik sedunia.</p>'
                ),
                $this->mc(
                    '<p>Sikap hormat kepada orang tua sesuai perintah keempat dalam Sepuluh Perintah Allah adalah ...</p>',
                    ['Membantah nasihat ibu saat dinasihati', 'Mendengarkan nasihat dan membantu pekerjaan rumah', 'Meminta uang jajan dengan memaksa', 'Mengabaikan panggilan ayah'],
                    1,
                    '<p>Perintah keempat mengajarkan kita untuk menghormati ibu dan bapak dengan ketaatan dan kasih.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan satu talenta atau kemampuan yang kamu miliki dan tuliskan cara mengembangkannya untuk kebaikan bersama!</p>',
                    'Saya memiliki bakat menggambar atau bernyanyi, dan saya mengembangkannya dengan rajin berlatih serta ikut kegiatan paduan suara atau lomba poster kebersihan sekolah.',
                    [
                        ['keyword' => 'berlatih', 'weight' => 1],
                        ['keyword' => 'bakat', 'weight' => 1],
                        ['keyword' => 'kebaikan', 'weight' => 1],
                        ['keyword' => 'membantu', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Setiap anak memiliki talenta berbeda seperti bernyanyi, berhitung, olahraga, atau menggambar yang berkembang melalui latihan dan pelayanan.</p>'
                ),
                $this->essay(
                    '<p>Mengapa kita perlu berdoa kepada Tuhan sebelum dan sesudah melakukan kegiatan belajar?</p>',
                    'Untuk memohon bimbingan Tuhan agar dapat belajar dengan baik dan mengucapkan syukur atas ilmu yang diterima.',
                    [
                        ['keyword' => 'syukur', 'weight' => 1],
                        ['keyword' => 'bimbingan', 'weight' => 1],
                        ['keyword' => 'tuhan', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Doa adalah cara berbicara dengan Tuhan untuk memohon pertolongan dan mengucap terima kasih.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 6,
            slug: 'pendidikan-agama-katolik-kelas-6-roh-kudus-gereja',
            title: 'Karya Roh Kudus dan Sakramen dalam Gereja Katolik',
            description: 'Latihan Pendidikan Agama Katolik Kelas 6 SD tentang peristiwa Pentakosta, Sakramen Inisiasi, dan hidup menggereja.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Peristiwa turunnya Roh Kudus ke atas para rasul yang dirayakan 50 hari setelah Paskah disebut hari raya ...</p>',
                    ['Natal', 'Epifani', 'Pentakosta', 'Kenaikan Tuhan'],
                    2,
                    '<p><strong>Pentakosta</strong> memperingati turunnya Roh Kudus atas para rasul yang memberi keberanian untuk mewartakan Injil.</p>'
                ),
                $this->mc(
                    '<p>Dalam Gereja Katolik, jumlah seluruh sakramen adalah ...</p>',
                    ['3 sakramen', '5 sakramen', '7 sakramen', '10 sakramen'],
                    2,
                    '<p>Gereja Katolik mengakui <strong>7 sakramen</strong>, yaitu Baptis, Ekaristi, Krisma, Tobat, Pengurapan Orang Sakit, Imamat, dan Perkawinan.</p>'
                ),
                $this->mc(
                    '<p>Tiga sakramen yang termasuk dalam kelompok <strong>Sakramen Inisiasi</strong> adalah ...</p>',
                    ['Baptis, Tobat, dan Imamat', 'Baptis, Ekaristi, dan Penguatan (Krisma)', 'Ekaristi, Perkawinan, dan Tobat', 'Krisma, Imamat, dan Pengurapan Orang Sakit'],
                    1,
                    '<p>Sakramen Inisiasi menerima seseorang menjadi anggota penuh Gereja, terdiri atas <strong>Baptis, Ekaristi, dan Penguatan (Krisma)</strong>.</p>'
                ),
                $this->mc(
                    '<p>Sakramen yang diterima umat Katolik ketika menyesali dosa dan mengaku dosa di hadapan imam disebut sakramen ...</p>',
                    ['Tobat', 'Baptis', 'Perkawinan', 'Krisma'],
                    0,
                    '<p>Melalui <strong>Sakramen Tobat</strong> (Rekonsiliasi), umat menerima pengampunan Tuhan atas dosa-dosanya.</p>'
                ),
                $this->mc(
                    '<p>Sikap murid Yesus yang digerakkan oleh Roh Kudus saat melihat teman berbeda agama sedang beribadah adalah ...</p>',
                    ['Mengganggu suasana ibadahnya', 'Menghormati dan menjaga ketenangan lingkungan', 'Mengejek tata cara doanya', 'Melarangnya berdoa'],
                    1,
                    '<p>Roh Kudus menumbuhkan damai dan cinta kasih sehingga umat Katolik menghargai kebebasan beragama sesamanya.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga sakramen yang termasuk Sakramen Inisiasi dalam Gereja Katolik!</p>',
                    'Sakramen Baptis, Sakramen Ekaristi, dan Sakramen Penguatan atau Krisma.',
                    [
                        ['keyword' => 'baptis', 'weight' => 1],
                        ['keyword' => 'ekaristi', 'weight' => 1],
                        ['keyword' => 'krisma', 'weight' => 1],
                        ['keyword' => 'penguatan', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Ketiga Sakramen Inisiasi adalah Baptis, Ekaristi, dan Penguatan (Krisma).</p>'
                ),
                $this->essay(
                    '<p>Apa peran Roh Kudus bagi para rasul pada peristiwa Pentakosta?</p>',
                    'Roh Kudus memberi keberanian, kekuatan, dan kebijaksanaan kepada para rasul untuk bersaksi tentang Yesus Kristus tanpa rasa takut.',
                    [
                        ['keyword' => 'keberanian', 'weight' => 1],
                        ['keyword' => 'kekuatan', 'weight' => 1],
                        ['keyword' => 'bersaksi', 'weight' => 1],
                        ['keyword' => 'yesus', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Sebelum Pentakosta para rasul bersembunyi karena takut, lalu sesudah menerima Roh Kudus mereka berani mewartakan Kabar Gembira.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 7,
            slug: 'pendidikan-agama-katolik-kelas-7-citra-allah-yesus',
            title: 'Manusia Citra Allah dan Teladan Bela Rasa Yesus',
            description: 'Latihan Pendidikan Agama Katolik Kelas 7 SMP tentang martabat manusia sebagai citra Allah, kesetaraan gender, dan belarasa Yesus.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Makna bahwa manusia diciptakan sebagai <strong>citra Allah</strong> dalam Kejadian 1:26-27 adalah manusia memiliki ...</p>',
                    ['Wajah fisik yang persis seperti patung', 'Akal budi, kehendak bebas, dan kemampuan mengasihi', 'Kekuasaan mutlak untuk merusak alam', 'Kemampuan hidup tanpa bantuan orang lain'],
                    1,
                    '<p>Sebagai citra Allah, manusia dianugerahi akal budi, hati nurani, dan kebebasan untuk mencerminkan kasih Allah.</p>'
                ),
                $this->mc(
                    '<p>Sebagai ciptaan yang sama-sama merupakan citra Allah, kedudukan laki-laki dan perempuan di hadapan Tuhan adalah ...</p>',
                    ['Laki-laki lebih mulia daripada perempuan', 'Perempuan hanya bertugas di dapur', 'Sederajat dan saling melengkapi dalam martabat yang sama', 'Tidak perlu bekerja sama'],
                    2,
                    '<p>Allah menciptakan laki-laki dan perempuan dengan martabat yang sama dan setara agar saling melengkapi.</p>'
                ),
                $this->mc(
                    '<p>Sikap Tuhan Yesus ketika bertemu orang kusta, orang miskin, dan orang yang dikucilkan masyarakat menunjukkan ...</p>',
                    ['Bela rasa dan keberpihakan kepada yang lemah', 'Keinginan untuk menjauh dari orang susah', 'Sikap memilih teman yang kaya saja', 'Ketakutan terhadap penyakit'],
                    0,
                    '<p>Yesus menyembuhkan, menyapa, dan memulihkan martabat orang-orang yang tersisih dengan penuh bela rasa.</p>'
                ),
                $this->mc(
                    '<p>Contoh sikap menghormati martabat sesama di kelas SMP adalah ...</p>',
                    ['Memberi julukan buruk kepada teman yang pendek', 'Menghargai pendapat teman saat kerja kelompok', 'Menyebarkan foto memalukan teman di media sosial', 'Menolak bekerja sama dengan teman perempuan'],
                    1,
                    '<p>Menghargai pendapat dan tidak melakukan perundungan adalah bentuk penghormatan terhadap martabat manusia sebagai citra Allah.</p>'
                ),
                $this->mc(
                    '<p>Kebebasan yang dianugerahkan Allah kepada manusia harus dijalankan secara ...</p>',
                    ['Bebas tanpa aturan apa pun', 'Bertanggung jawab atas akibatnya bagi diri dan sesama', 'Sesuka hati meskipun merugikan teman', 'Mengikuti tekanan teman yang salah'],
                    1,
                    '<p>Kebebasan sejati selalu berjalan bersama tanggung jawab moral demi kebaikan bersama.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan apa artinya manusia diciptakan sebagai <strong>citra Allah</strong> dan sebutkan dua konsekuensinya dalam pergaulan!</p>',
                    'Artinya manusia mencerminkan kebaikan Allah melalui akal budi, hati nurani, dan kasih. Konsekuensinya kita harus menghormati diri sendiri serta tidak merendahkan atau merundung orang lain.',
                    [
                        ['keyword' => 'akal budi', 'weight' => 1],
                        ['keyword' => 'kasih', 'weight' => 1],
                        ['keyword' => 'menghormati', 'weight' => 1],
                        ['keyword' => 'martabat', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kesadaran sebagai citra Allah menumbuhkan rasa syukur atas diri sendiri dan penghargaan tulus terhadap sesama.</p>'
                ),
                $this->essay(
                    '<p>Bagaimana cara pelajar meneladani sikap bela rasa Tuhan Yesus di lingkungan sekolah?</p>',
                    'Menemani teman yang kesepian atau dikucilkan, membantu teman yang kesulitan belajar, serta peduli pada teman yang sedang sakit atau terkena musibah.',
                    [
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                        ['keyword' => 'peduli', 'weight' => 1],
                        ['keyword' => 'sakit', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Bela rasa berarti ikut merasakan kesulitan orang lain dan tergerak melakukan tindakan nyata untuk membantu.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 9,
            slug: 'pendidikan-agama-katolik-kelas-9-hati-nurani-masyarakat',
            title: 'Hati Nurani, Kejujuran, dan Tanggung Jawab Sosial',
            description: 'Latihan Pendidikan Agama Katolik Kelas 9 SMP mengenai pembinaan hati nurani, kejujuran, keadilan, dan peran di masyarakat.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Gereja Katolik, suara batin terdalam dalam diri manusia yang membimbing untuk memilih yang baik dan menolak yang jahat disebut ...</p>',
                    ['Emosi sesaat', 'Hati nurani', 'Kebiasaan masyarakat', 'Keinginan pribadi'],
                    1,
                    '<p><strong>Hati nurani</strong> membantu manusia menimbang benar dan salahnya suatu tindakan secara moral.</p>'
                ),
                $this->mc(
                    '<p>Agar hati nurani kita tidak tumpul dan selalu peka terhadap kebenaran, hal yang perlu dilakukan adalah ...</p>',
                    ['Selalu mencari pembenaran saat berbuat salah', 'Membina diri melalui doa, sabda Tuhan, dan refleksi atas tindakan', 'Mengikuti perbuatan salah karena banyak teman melakukannya', 'Mengabaikan nasihat orang tua'],
                    1,
                    '<p>Hati nurani perlu terus dibina melalui doa, ajaran iman, dan kebiasaan jujur mengevaluasi diri.</p>'
                ),
                $this->mc(
                    '<p>Seorang bendahara kelas mencatat pemasukan dan pengeluaran uang kas apa adanya sesuai nota pembelian. Perilaku ini menunjukkan nilai ...</p>',
                    ['Keserakahan', 'Kejujuran dan keadilan', 'Kecurigaan', 'Ketakutan'],
                    1,
                    '<p>Transparansi dan tanggung jawab atas uang bersama mencerminkan nilai kejujuran dalam hidup bermasyarakat.</p>'
                ),
                $this->mc(
                    '<p>Prinsip Ajaran Sosial Gereja yang menekankan perhatian pada kesejahteraan bersama seluruh warga masyarakat disebut ...</p>',
                    ['Bonum commune (kebaikan bersama)', 'Individualisme', 'Eksklusivisme', 'Konsumerisme'],
                    0,
                    '<p><strong>Bonum commune</strong> berarti kebaikan bersama yang melampaui kepentingan kelompok atau pribadi semata.</p>'
                ),
                $this->mc(
                    '<p>Sikap umat Katolik yang sesuai dengan semangat persaudaraan sejati saat tetangga merayakan hari besar agamanya adalah ...</p>',
                    ['Mengunci rumah dan menghindar', 'Mengucapkan selamat dengan tulus dan menjaga ketenangan lingkungan', 'Memasang musik terlalu keras di dekat tempat ibadah mereka', 'Menolak ikut kerja bakti bersama'],
                    1,
                    '<p>Menjaga toleransi dan persaudaraan sejati memperkuat kerukunan antarumat beragama di Indonesia.</p>'
                ),
                $this->essay(
                    '<p>Mengapa seseorang tidak boleh selalu menjadikan alasan "banyak orang juga melakukannya" untuk membenarkan perbuatan yang salah?</p>',
                    'Karena kebenaran moral tidak ditentukan oleh banyaknya orang yang berbuat salah, melainkan oleh hati nurani yang lurus dan perintah Tuhan.',
                    [
                        ['keyword' => 'kebenaran', 'weight' => 1],
                        ['keyword' => 'hati nurani', 'weight' => 1],
                        ['keyword' => 'salah', 'weight' => 1],
                        ['keyword' => 'tuhan', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Mengikuti kesalahan bersama justru menumpulkan hati nurani; pelajar harus berani memilih jalan yang benar meskipun tidak populer.</p>'
                ),
                $this->essay(
                    '<p>Berikan dua contoh cara membina hati nurani bagi siswa SMP dalam kehidupan sehari-hari!</p>',
                    'Rajin membaca Kitab Suci dan berdoa, melakukan pemeriksaan batin setiap malam, serta berani mengakui kesalahan jika berbuat salah.',
                    [
                        ['keyword' => 'doa', 'weight' => 1],
                        ['keyword' => 'kitab suci', 'weight' => 1],
                        ['keyword' => 'refleksi', 'weight' => 1],
                        ['keyword' => 'mengakui', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Pembinaan hati nurani berjalan melalui refleksi harian, doa, pembelajaran nilai iman, dan keterbukaan terhadap nasihat yang benar.</p>'
                ),
            ]
        );
    }

    private function seedHindu(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 4,
            slug: 'pendidikan-agama-hindu-kelas-4-punarbhawa-tri-hita-karana',
            title: 'Punarbhawa dan Ajaran Tri Hita Karana',
            description: 'Latihan Pendidikan Agama Hindu Kelas 4 SD tentang ajaran Punarbhawa dalam Panca Sraddha dan keharmonisan Tri Hita Karana.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Panca Sraddha, keyakinan tentang adanya kelahiran kembali Atman ke dunia disebut ...</p>',
                    ['Brahman', 'Karmaphala', 'Punarbhawa', 'Moksa'],
                    2,
                    '<p><strong>Punarbhawa</strong> (Samsara) berarti kelahiran kembali yang dialami Atman sebelum mencapai Moksa.</p>'
                ),
                $this->mc(
                    '<p>Ajaran <strong>Tri Hita Karana</strong> mengajarkan tiga hubungan harmonis sebagai penyebab kebahagiaan. Hubungan harmonis antara manusia dengan Ida Sang Hyang Widhi Wasa disebut ...</p>',
                    ['Pawongan', 'Palemahan', 'Parahyangan', 'Parasparos'],
                    2,
                    '<p><strong>Parahyangan</strong> adalah hubungan harmonis manusia dengan Tuhan (Ida Sang Hyang Widhi Wasa), Pawongan dengan sesama manusia, dan Palemahan dengan lingkungan alam.</p>'
                ),
                $this->mc(
                    '<p>Kegiatan menanam pohon di halaman sekolah dan membersihkan sampah di selokan merupakan penerapan bagian Tri Hita Karana yang disebut ...</p>',
                    ['Parahyangan', 'Pawongan', 'Palemahan', 'Tri Kaya Parisudha'],
                    2,
                    '<p>Menjaga kelestarian lingkungan dan kebersihan alam termasuk wujud nyata ajaran <strong>Palemahan</strong>.</p>'
                ),
                $this->mc(
                    '<p>Dalam ajaran Tri Kaya Parisudha, tiga perbuatan yang harus disucikan meliputi pikiran, perkataan, dan perbuatan. Berpikir yang baik dan bersih disebut ...</p>',
                    ['Manacika', 'Wacika', 'Kayika', 'Ahimsa'],
                    0,
                    '<p><strong>Manacika</strong> adalah berpikir yang suci, <strong>Wacika</strong> adalah berkata yang baik, dan <strong>Kayika</strong> adalah berbuat yang benar.</p>'
                ),
                $this->mc(
                    '<p>Salam suci umat Hindu yang berarti "Semoga damai selalu atas kehendak Tuhan" adalah ...</p>',
                    ['Om Swastyastu', 'Om Shanti Shanti Shanti Om', 'Tri Sandhya', 'Gayatri Mantram'],
                    0,
                    '<p>Umat Hindu saling menyapa dengan <strong>Om Swastyastu</strong> saat bertemu dan menutup pertemuan dengan <em>Om Shanti Shanti Shanti Om</em>.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga bagian dari ajaran <strong>Tri Hita Karana</strong> beserta artinya masing-masing!</p>',
                    'Parahyangan adalah hubungan harmonis manusia dengan Tuhan, Pawongan adalah hubungan harmonis manusia dengan sesama, dan Palemahan adalah hubungan harmonis manusia dengan alam lingkungan.',
                    [
                        ['keyword' => 'parahyangan', 'weight' => 1],
                        ['keyword' => 'pawongan', 'weight' => 1],
                        ['keyword' => 'palemahan', 'weight' => 1],
                        ['keyword' => 'harmonis', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Tri Hita Karana terdiri atas Parahyangan (dengan Tuhan), Pawongan (dengan sesama), dan Palemahan (dengan lingkungan alam).</p>'
                ),
                $this->essay(
                    '<p>Berikan dua contoh penerapan ajaran <strong>Pawongan</strong> di lingkungan sekolah!</p>',
                    'Membantu teman yang kesulitan belajar dan menghormati guru serta teman tanpa membeda-bedakan latar belakangnya.',
                    [
                        ['keyword' => 'teman', 'weight' => 1],
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'menghormati', 'weight' => 1],
                        ['keyword' => 'guru', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Pawongan menekankan kerukunan, saling menghargai, dan kerja sama yang baik antarwarga sekolah.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 7,
            slug: 'pendidikan-agama-hindu-kelas-7-weda-sraddha-karma',
            title: 'Kitab Suci Weda, Panca Sraddha, dan Hukum Karmaphala',
            description: 'Latihan Pendidikan Agama Hindu Kelas 7 SMP mengenai kodifikasi Catur Weda, lima keyakinan Panca Sraddha, dan jenis Karmaphala.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Empat himpunan utama kitab suci Weda Sruti yang dikenal sebagai <strong>Catur Weda</strong> terdiri atas ...</p>',
                    ['Reg Weda, Sama Weda, Yajur Weda, dan Atharwa Weda', 'Mahabharata, Ramayana, Purana, dan Itihasa', 'Sarasamuccaya, Slokantara, Nitishastra, dan Wrhaspati Tattwa', 'Manawa Dharmasastra, Gautama, Apastamba, dan Wasistha'],
                    0,
                    '<p>Catur Weda adalah empat kitab Weda utama: <strong>Reg Weda, Sama Weda, Yajur Weda, dan Atharwa Weda</strong>.</p>'
                ),
                $this->mc(
                    '<p>Maha Rsi yang berjasa besar menghimpun dan menyusun kitab suci Weda menjadi empat bagian (Catur Weda) adalah ...</p>',
                    ['Maha Rsi Manu', 'Maha Rsi Wyasa', 'Maha Rsi Walmiki', 'Maha Rsi Agastya'],
                    1,
                    '<p><strong>Maha Rsi Wyasa</strong> (Byasa) menghimpun wahyu suci Weda menjadi empat bagian agar mudah dipelajari umat.</p>'
                ),
                $this->mc(
                    '<p>Dalam Panca Sraddha, tujuan akhir kehidupan umat Hindu berupa bersatunya Atman dengan Brahman dan terbebas dari kelahiran kembali disebut ...</p>',
                    ['Samsara', 'Karmaphala', 'Moksa', 'Dharma'],
                    2,
                    '<p><strong>Moksa</strong> adalah kebebasan abadi dan kebahagiaan tertinggi saat Atman menyatu kembali dengan Brahman.</p>'
                ),
                $this->mc(
                    '<p>Hasil perbuatan dari kehidupan terdahulu yang baru dinikmati atau dirasakan pada kehidupan sekarang dalam ajaran Tri Kaya/Karmaphala disebut ...</p>',
                    ['Sancita Karmaphala', 'Prarabda Karmaphala', 'Kriyamana Karmaphala', 'Subha Karma'],
                    0,
                    '<p><strong>Sancita Karmaphala</strong> adalah buah perbuatan masa lampau yang dinikmati pada kehidupan saat ini; Prarabda dinikmati langsung di hidup sekarang; Kriyamana akan dinikmati pada kehidupan mendatang.</p>'
                ),
                $this->mc(
                    '<p>Berikut ini yang merupakan wujud pengamalan ajaran <strong>Ahimsa</strong> (tidak menyakiti makhluk hidup) bagi seorang pelajar adalah ...</p>',
                    ['Merusak sarang burung di halaman sekolah', 'Menyayangi hewan peliharaan dan menghindari perundungan teman', 'Memetik bunga taman hingga rusak', 'Berkata kasar saat kalah bermain'],
                    1,
                    '<p>Ahimsa berarti menjauhi kekerasan baik dalam pikiran, perkataan, maupun perbuatan terhadap sesama dan alam.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan lima pokok keyakinan dalam <strong>Panca Sraddha</strong> secara lengkap!</p>',
                    'Percaya kepada Brahman (Tuhan Yang Maha Esa), percaya kepada Atman, percaya kepada Karmaphala, percaya kepada Punarbhawa, dan percaya kepada Moksa.',
                    [
                        ['keyword' => 'brahman', 'weight' => 1],
                        ['keyword' => 'atman', 'weight' => 1],
                        ['keyword' => 'karmaphala', 'weight' => 1],
                        ['keyword' => 'punarbhawa', 'weight' => 1],
                        ['keyword' => 'moksa', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Panca Sraddha adalah lima dasar keyakinan umat Hindu: Brahman, Atman, Karmaphala, Punarbhawa, dan Moksa.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan pengertian hukum <strong>Karmaphala</strong> dan bagaimana ajaran ini mendorong siswa berbuat jujur!</p>',
                    'Karmaphala adalah hukum sebab akibat bahwa setiap perbuatan baik menghasilkan akibat baik dan perbuatan buruk menghasilkan akibat buruk. Hal ini mendorong siswa selalu berbuat jujur dan bertanggung jawab.',
                    [
                        ['keyword' => 'sebab akibat', 'weight' => 1],
                        ['keyword' => 'perbuatan', 'weight' => 1],
                        ['keyword' => 'baik', 'weight' => 1],
                        ['keyword' => 'jujur', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kesadaran terhadap hukum Karmaphala membuat seseorang berhati-hati dalam bertindak karena setiap perbuatan pasti membuahkan hasil.</p>'
                ),
            ]
        );
    }

    private function seedBuddha(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 4,
            slug: 'pendidikan-agama-buddha-kelas-4-pancasila-brahma-vihara',
            title: 'Pancasila Buddhis dan Empat Sifat Luhur Brahmavihara',
            description: 'Latihan Pendidikan Agama Buddha Kelas 4 SD tentang lima latihan moral Pancasila Buddhis dan sifat luhur Brahmavihara.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam Pancasila Buddhis, latihan moral pertama <em>(Panatipata Veramani Sikkhapadam Samadiyami)</em> adalah bertekad melatih diri untuk tidak ...</p>',
                    ['Mencuri barang orang lain', 'Membunuh makhluk hidup', 'Berkata bohong', 'Minum minuman memabukkan'],
                    1,
                    '<p>Sila pertama dalam Pancasila Buddhis mengajarkan kasih sayang dengan melatih diri menghindari pembunuhan makhluk hidup.</p>'
                ),
                $this->mc(
                    '<p>Perbuatan mengambil barang milik teman di kelas tanpa izin melanggar sila ke berapa dalam Pancasila Buddhis?</p>',
                    ['Sila pertama', 'Sila kedua', 'Sila keempat', 'Sila kelima'],
                    1,
                    '<p>Sila kedua <em>(Adinnadana)</em> mengajarkan untuk tidak mengambil barang yang tidak diberikan (tidak mencuri).</p>'
                ),
                $this->mc(
                    '<p>Empat sifat luhur dalam ajaran Buddha disebut <strong>Brahmavihara</strong>. Sifat cinta kasih universal yang mengharapkan semua makhluk berbahagia adalah ...</p>',
                    ['Metta', 'Karuna', 'Mudita', 'Upekkha'],
                    0,
                    '<p><strong>Metta</strong> adalah cinta kasih tanpa syarat, Karuna adalah welas asih, Mudita adalah turut berbahagia, dan Upekkha adalah keseimbangan batin.</p>'
                ),
                $this->mc(
                    '<p>Ketika teman mendapat nilai ujian terbaik dan kita ikut merasa senang tanpa rasa iri, sikap tersebut mencerminkan sifat luhur ...</p>',
                    ['Karuna', 'Mudita', 'Panatipata', 'Lobha'],
                    1,
                    '<p><strong>Mudita</strong> adalah perasaan simpati atau ikut berbahagia melihat keberhasilan dan kebahagiaan orang lain.</p>'
                ),
                $this->mc(
                    '<p>Hari raya umat Buddha yang memperingati tiga peristiwa suci dalam kehidupan Pangeran Siddhartha Gautama adalah ...</p>',
                    ['Asadha', 'Kathina', 'Waisak', 'Magha Puja'],
                    2,
                    '<p>Hari Raya <strong>Trisuci Waisak</strong> memperingati kelahiran, pencapaian Penerangan Sempurna, dan Parinibbana Buddha Gotama.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan empat sifat luhur dalam <strong>Brahmavihara</strong> beserta artinya secara singkat!</p>',
                    'Metta (cinta kasih), Karuna (welas asih kepada yang menderita), Mudita (turut berbahagia atas kebahagiaan orang lain), dan Upekkha (keseimbangan batin).',
                    [
                        ['keyword' => 'metta', 'weight' => 1],
                        ['keyword' => 'karuna', 'weight' => 1],
                        ['keyword' => 'mudita', 'weight' => 1],
                        ['keyword' => 'upekkha', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Brahmavihara terdiri atas Metta, Karuna, Mudita, dan Upekkha yang menjadi landasan akhlak luhur umat Buddha.</p>'
                ),
                $this->essay(
                    '<p>Berikan dua contoh penerapan sila keempat Pancasila Buddhis (tidak berbohong) di lingkungan sekolah!</p>',
                    'Berbicara jujur kepada guru dan teman serta tidak menyebarkan gosip atau fitnah tentang teman sekelas.',
                    [
                        ['keyword' => 'jujur', 'weight' => 1],
                        ['keyword' => 'guru', 'weight' => 1],
                        ['keyword' => 'bohong', 'weight' => 1],
                        ['keyword' => 'fitnah', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Sila keempat melatih ucapan benar: jujur, sopan, bermanfaat, dan tidak memfitnah.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 7,
            slug: 'pendidikan-agama-buddha-kelas-7-cattari-ariyasaccani-tripitaka',
            title: 'Empat Kebenaran Mulia dan Kitab Suci Tripitaka',
            description: 'Latihan Pendidikan Agama Buddha Kelas 7 SMP mengenai Cattari Ariyasaccani, Jalan Mulia Berunsur Delapan, dan Tripitaka.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Kitab suci umat Buddha disebut <strong>Tipitaka (Tripitaka)</strong> yang berarti tiga keranjang. Bagian yang berisi peraturan disiplin bagi para bhikkhu dan bhikkhuni adalah ...</p>',
                    ['Sutta Pitaka', 'Vinaya Pitaka', 'Abhidhamma Pitaka', 'Dhammapada'],
                    1,
                    '<p><strong>Vinaya Pitaka</strong> memuat aturan tata tertib kebhikkhuan, Sutta Pitaka berisi khotbah Buddha, dan Abhidhamma Pitaka berisi ajaran filsafat dan psikologi Buddhis.</p>'
                ),
                $this->mc(
                    '<p>Dalam Empat Kebenaran Mulia <em>(Cattari Ariyasaccani)</em>, sebab utama munculnya penderitaan <em>(Samudaya)</em> adalah ...</p>',
                    ['Kerajinan belajar', 'Keinginan atau nafsu serakah (Tanha)', 'Cinta kasih kepada sesama', 'Sikap dermawan'],
                    1,
                    '<p>Kebenaran Mulia kedua menjelaskan bahwa sebab penderitaan adalah <strong>Tanha</strong> (keinginan yang tiada henti dan kemelekatan).</p>'
                ),
                $this->mc(
                    '<p>Jalan menuju lenyapnya penderitaan yang diajarkan Buddha Gotama dalam khotbah pertama di Taman Rusa Isipatana adalah ...</p>',
                    ['Jalan Mulia Berunsur Delapan', 'Sepuluh Kesempurnaan', 'Empat Unsur Alam', 'Lima Kekuatan Batin'],
                    0,
                    '<p>Kebenaran Mulia keempat <em>(Magga)</em> adalah <strong>Jalan Mulia Berunsur Delapan</strong> (Ariya Atthangika Magga).</p>'
                ),
                $this->mc(
                    '<p>Tiga permata perlindungan umat Buddha yang dikenal sebagai <strong>Tiratana (Triratna)</strong> adalah ...</p>',
                    ['Sila, Samadhi, Panna', 'Buddha, Dhamma, Sangha', 'Metta, Karuna, Mudita', 'Dukkha, Samudaya, Nirodha'],
                    1,
                    '<p><strong>Tiratana</strong> terdiri atas Buddha (Sang Guru Agung), Dhamma (Ajaran Kebenaran), dan Sangha (Persaudaraan Suci para siswa Buddha).</p>'
                ),
                $this->mc(
                    '<p>Dalam pengelompokan Jalan Mulia Berunsur Delapan, unsur Ucapan Benar, Perbuatan Benar, dan Mata Pencaharian Benar termasuk kelompok latihan ...</p>',
                    ['Panna (Kebijaksanaan)', 'Sila (Kemoralan)', 'Samadhi (Konsentrasi)', 'Dana (Kedermawanan)'],
                    1,
                    '<p>Ucapan Benar, Perbuatan Benar, dan Penghidupan Benar merupakan bagian dari kelompok <strong>Sila</strong> (etika/moral).</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga bagian utama Kitab Suci <strong>Tripitaka</strong> beserta isi pokoknya masing-masing!</p>',
                    'Vinaya Pitaka berisi peraturan disiplin para bhikkhu, Sutta Pitaka berisi khotbah dan dialog Buddha, dan Abhidhamma Pitaka berisi uraian mendalam tentang batin dan realitas ajaran.',
                    [
                        ['keyword' => 'vinaya', 'weight' => 1],
                        ['keyword' => 'sutta', 'weight' => 1],
                        ['keyword' => 'abhidhamma', 'weight' => 1],
                        ['keyword' => 'khotbah', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Tiga keranjang Tripitaka meliputi Vinaya Pitaka (disiplin), Sutta Pitaka (khotbah), dan Abhidhamma Pitaka (ajaran filosofis mendalam).</p>'
                ),
                $this->essay(
                    '<p>Tuliskan empat poin dalam <strong>Empat Kebenaran Mulia</strong> <em>(Cattari Ariyasaccani)</em> secara berurutan!</p>',
                    'Kebenaran tentang adanya penderitaan (Dukkha), sebab penderitaan (Samudaya), lenyapnya penderitaan (Nirodha), dan jalan menuju lenyapnya penderitaan (Magga).',
                    [
                        ['keyword' => 'dukkha', 'weight' => 1],
                        ['keyword' => 'samudaya', 'weight' => 1],
                        ['keyword' => 'nirodha', 'weight' => 1],
                        ['keyword' => 'magga', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Empat Kebenaran Mulia adalah Dukkha, Samudaya, Nirodha, dan Magga.</p>'
                ),
            ]
        );
    }

    private function seedKhonghucu(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 4,
            slug: 'pendidikan-agama-khonghucu-kelas-4-wu-chang-bakti',
            title: 'Lima Kebajikan (Wu Chang) dan Sikap Bakti (Xiao)',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 4 SD tentang ajaran Wu Chang, sikap berbakti kepada orang tua, dan tata krama.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Khonghucu, Lima Kebajikan Utama disebut <strong>Wu Chang</strong>. Kebajikan <strong>Ren</strong> memiliki arti ...</p>',
                    ['Kesusilaan', 'Cinta kasih atau kemanusiaan', 'Kebijaksanaan', 'Keberanian'],
                    1,
                    '<p>Lima Kebajikan (Wu Chang) adalah <strong>Ren</strong> (cinta kasih), Yi (kebenaran/keadilan), Li (kesusilaan), Zhi (kebijaksanaan), dan Xin (dapat dipercaya).</p>'
                ),
                $this->mc(
                    '<p>Sikap menepati janji yang telah diucapkan kepada teman sesuai dengan nilai kebajikan <strong>Xin</strong> berarti ...</p>',
                    ['Dapat dipercaya', 'Suka bersaing', 'Menghindari tugas', 'Mencari pujian'],
                    0,
                    '<p><strong>Xin</strong> berarti kejujuran dan dapat dipercaya sehingga perkataan selaras dengan perbuatan.</p>'
                ),
                $this->mc(
                    '<p>Sikap berbakti, menghormati, dan merawat orang tua dengan penuh kasih dalam ajaran Khonghucu dikenal dengan istilah ...</p>',
                    ['Xiao', 'Zhong', 'Shu', 'Dao'],
                    0,
                    '<p><strong>Xiao</strong> (laku bakti) adalah pokok dari segala kebajikan, dimulai dengan berbakti kepada ayah dan ibu.</p>'
                ),
                $this->mc(
                    '<p>Salam keimanan umat Khonghucu yang berbunyi <strong>"Wei De Dong Tian"</strong> memiliki makna ...</p>',
                    ['Hanya kebajikan yang berkenan kepada Tian', 'Kekayaan membawa keberuntungan', 'Belajar hanya untuk orang dewasa', 'Menghormati guru di kelas saja'],
                    0,
                    '<p><strong>Wei De Dong Tian</strong> berarti sesungguhnya hanya kebajikanlah yang dapat menggerakkan Tian (Tuhan Yang Maha Esa).</p>'
                ),
                $this->mc(
                    '<p>Tempat ibadah umat Khonghucu yang digunakan untuk bersembahyang kepada Tian dan memuliakan Nabi Kongzi adalah ...</p>',
                    ['Vihara', 'Kelenteng / Lithang', 'Pura', 'Sinagoga'],
                    1,
                    '<p>Umat Khonghucu melaksanakan kebaktian dan pembinaan iman di <strong>Lithang</strong> maupun kelenteng.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan lima nilai kebajikan dalam <strong>Wu Chang</strong> beserta artinya!</p>',
                    'Ren (cinta kasih), Yi (kebenaran dan keadilan), Li (kesusilaan dan tata krama), Zhi (kebijaksanaan), dan Xin (dapat dipercaya).',
                    [
                        ['keyword' => 'cinta kasih', 'weight' => 1],
                        ['keyword' => 'kebenaran', 'weight' => 1],
                        ['keyword' => 'kesusilaan', 'weight' => 1],
                        ['keyword' => 'kebijaksanaan', 'weight' => 1],
                        ['keyword' => 'dipercaya', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Wu Chang merupakan lima pilar moral Khonghucu: Ren, Yi, Li, Zhi, dan Xin.</p>'
                ),
                $this->essay(
                    '<p>Berikan dua contoh sikap laku bakti <strong>(Xiao)</strong> yang dapat dilakukan anak kelas 4 SD di rumah!</p>',
                    'Mendengarkan nasihat ayah dan ibu, membantu membereskan rumah, serta menjaga nama baik keluarga melalui perbuatan baik.',
                    [
                        ['keyword' => 'orang tua', 'weight' => 1],
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'nasihat', 'weight' => 1],
                        ['keyword' => 'hormat', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Laku bakti dimulai dari ketaatan, ucapan sopan, dan kesediaan membantu orang tua setiap hari.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 7,
            slug: 'pendidikan-agama-khonghucu-kelas-7-tian-sishu-junzi',
            title: 'Keimanan kepada Tian, Kitab Sishu, dan Pribadi Junzi',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 7 SMP tentang keimanan kepada Tian, kitab suci Si Shu, dan karakter Junzi.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Khonghucu, sumber segala sesuatu dan Tuhan Yang Maha Esa disebut ...</p>',
                    ['Tian', 'Junzi', 'Laozi', 'Wu Xing'],
                    0,
                    '<p><strong>Tian</strong> adalah sebutan Tuhan Yang Maha Esa dalam agama Khonghucu yang Maha Menciptakan dan Maha Mengatur alam semesta.</p>'
                ),
                $this->mc(
                    '<p>Kitab suci pokok agama Khonghucu yang dikenal sebagai <strong>Si Shu</strong> (Empat Kitab) terdiri atas Da Xue, Zhong Yong, Lun Yu, dan ...</p>',
                    ['Yi Jing', 'Shi Jing', 'Meng Zi', 'Li Ji'],
                    2,
                    '<p><strong>Si Shu</strong> terdiri atas empat kitab: Da Xue (Ajaran Besar), Zhong Yong (Tengah Sempurna), Lun Yu (Sabda Suci), dan Meng Zi.</p>'
                ),
                $this->mc(
                    '<p>Manusia berbudi luhur yang selalu membina diri, menjunjung kebenaran, dan menjadi teladan bagi masyarakat dalam ajaran Khonghucu disebut ...</p>',
                    ['Xiao Ren', 'Junzi', 'Sheng Ren', 'Si Shu'],
                    1,
                    '<p><strong>Junzi</strong> adalah pribadi susilawan atau insan berbudi luhur yang mengutamakan kebenaran di atas keuntungan pribadi.</p>'
                ),
                $this->mc(
                    '<p>Ajaran Nabi Kongzi yang berbunyi <em>"Apa yang tidak engkau inginkan menimpa dirimu, janganlah engkau lakukan kepada orang lain"</em> merupakan inti dari sikap ...</p>',
                    ['Shu (tepa salira / tenggang rasa)', 'Kesombongan diri', 'Persaingan bebas', 'Ketidakpedulian'],
                    0,
                    '<p>Prinsip emas <strong>Shu</strong> mengajarkan empati dan tenggang rasa dalam memperlakukan sesama manusia.</p>'
                ),
                $this->mc(
                    '<p>Sikap siswa kelas 7 yang mencerminkan karakter seorang <strong>Junzi</strong> ketika melihat teman kesulitan memahami materi pelajaran adalah ...</p>',
                    ['Menyembunyikan catatan agar tidak tersaingi', 'Dengan tulus membantu menjelaskan materi yang dipahami', 'Menertawakan nilai teman yang rendah', 'Membiarkannya menyalin saat ulangan'],
                    1,
                    '<p>Seorang Junzi mengutamakan kerja sama dalam kebaikan dan membantu orang lain bertumbuh bersama.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan empat kitab suci yang terhimpun dalam <strong>Si Shu</strong>!</p>',
                    'Da Xue (Ajaran Besar), Zhong Yong (Tengah Sempurna), Lun Yu (Sabda Suci), dan Meng Zi.',
                    [
                        ['keyword' => 'da xue', 'weight' => 1],
                        ['keyword' => 'zhong yong', 'weight' => 1],
                        ['keyword' => 'lun yu', 'weight' => 1],
                        ['keyword' => 'meng zi', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Si Shu mencakup empat kitab utama: Da Xue, Zhong Yong, Lun Yu, dan Meng Zi.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan arti prinsip <strong>Shu</strong> dari Nabi Kongzi dan berikan satu contoh penerapannya di sekolah!</p>',
                    'Shu berarti tenggang rasa atau tidak melakukan kepada orang lain apa yang tidak ingin kita alami sendiri. Contohnya tidak mengejek teman karena kita sendiri tidak suka diejek.',
                    [
                        ['keyword' => 'tenggang rasa', 'weight' => 1],
                        ['keyword' => 'orang lain', 'weight' => 1],
                        ['keyword' => 'tidak suka', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Prinsip Shu menumbuhkan empati sehingga siswa menjaga ucapan dan sikap agar tidak menyakiti teman.</p>'
                ),
            ]
        );
    }

    private function seedBahasaDaerah(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 3,
            slug: 'bahasa-daerah-kelas-3-jawa-dasar',
            title: 'Unggah-Ungguh Basa Jawa dan Tembang Dolanan',
            description: 'Latihan Bahasa Daerah (Basa Jawa) Kelas 3 SD tentang unggah-ungguh basa ngoko-krama dan pesan moral tembang dolanan.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam bahasa Jawa, ragam bahasa halus yang digunakan saat berbicara dengan orang tua atau guru disebut basa ...</p>',
                    ['Ngoko lugu', 'Krama', 'Kasar', 'Cangkriman'],
                    1,
                    '<p>Basa <strong>Krama</strong> dipakai untuk menghormati orang yang lebih tua atau orang yang dihormati seperti orang tua dan guru.</p>'
                ),
                $this->mc(
                    '<p>Kata krama inggil untuk kata <strong>"turu"</strong> (tidur) yang digunakan untuk ayah atau ibu adalah ...</p>',
                    ['Dhahar', 'Tindak', 'Sare', 'Rawuh'],
                    2,
                    '<p>Kata krama inggil dari <em>turu</em> adalah <strong>sare</strong>. <em>Dhahar</em> artinya makan, <em>tindak</em> pergi, dan <em>rawuh</em> datang.</p>'
                ),
                $this->mc(
                    '<p>Manakah kalimat bahasa Jawa berikut yang paling sopan saat berpamitan kepada ibu untuk berangkat ke sekolah?</p>',
                    ['Bu, aku arep mangkat sekolah saiki.', 'Bu, kula badhe tindak sekolah rumiyin.', 'Bu, kula nyuwun pamit badhe mangkat sekolah.', 'Bu, sampeyan arep ning endi?'],
                    2,
                    '<p>Untuk diri sendiri kepada orang tua digunakan krama lugu/madya seperti <em>nyuwun pamit</em>, sedangkan kata <em>tindak</em> (krama inggil) tidak dipakai untuk diri sendiri.</p>'
                ),
                $this->mc(
                    '<p>Tembang dolanan Jawa <strong>"Gundhul-Gundhul Pacul"</strong> memberi pesan agar seorang pemimpin tidak bersikap ...</p>',
                    ['Jujur dan sabar', 'Sombong dan sembrana (ceroboh)', 'Rajin bekerja', 'Suka menolong sesama'],
                    1,
                    '<p>Tembang "Gundhul-Gundhul Pacul" mengingatkan agar siapa pun yang mendapat amanah tidak bersikap sombong dan lalai dalam tugasnya.</p>'
                ),
                $this->mc(
                    '<p>Lagu anak tradisional Jawa seperti "Cublak-Cublak Suweng" dan "Jaranan" termasuk jenis ...</p>',
                    ['Tembang dolanan', 'Geguritan bebas', 'Wayang kulit', 'Dongeng fabel'],
                    0,
                    '<p>Lagu permainan anak-anak berbahasa Jawa yang ceria dan penuh nasihat disebut <strong>tembang dolanan</strong>.</p>'
                ),
                $this->essay(
                    '<p>Ubahlah kalimat ngoko berikut menjadi kalimat krama yang sopan kepada orang tua: <em>"Bapak lagi mangan sega."</em></p>',
                    'Bapak saweg dhahar sekul.',
                    [
                        ['keyword' => 'bapak', 'weight' => 1],
                        ['keyword' => 'dhahar', 'weight' => 2],
                        ['keyword' => 'sekul', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Dalam unggah-ungguh basa Jawa, untuk Bapak digunakan krama inggil <em>dhahar</em> (makan) dan kata <em>sekul</em> (nasi).</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua contoh tembang dolanan Jawa yang kamu ketahui dan jelaskan secara singkat pesan baik yang ada di dalamnya!</p>',
                    'Gundhul-Gundhul Pacul yang mengajarkan tanggung jawab dan tidak sombong, serta Cublak-Cublak Suweng yang mengajarkan mencari kebahagiaan dengan hati bersih.',
                    [
                        ['keyword' => 'gundhul', 'weight' => 1],
                        ['keyword' => 'cublak', 'weight' => 1],
                        ['keyword' => 'sombong', 'weight' => 1],
                        ['keyword' => 'tanggung jawab', 'weight' => 1],
                        ['keyword' => 'bersih', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Tembang dolanan seperti Gundhul-Gundhul Pacul, Cublak-Cublak Suweng, dan Lir-Ilir berisi nasihat budi pekerti bagi anak-anak.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 5,
            slug: 'bahasa-daerah-kelas-5-aksara-jawa',
            title: 'Aksara Jawa Dasar dan Dongeng Rakyat',
            description: 'Latihan Bahasa Daerah (Basa Jawa) Kelas 5 SD tentang 20 aksara nglegena, sandhangan dasar, dan amanat dongeng rakyat.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Jumlah aksara Jawa dasar (<em>aksara nglegena / carakan</em>) dari Ha sampai Nga adalah ...</p>',
                    ['18 aksara', '20 aksara', '24 aksara', '26 aksara'],
                    1,
                    '<p>Aksara Jawa nglegena berjumlah <strong>20 huruf</strong> yang tersusun dalam empat baris: Ha Na Ca Ra Ka, Da Ta Sa Wa La, Pa Dha Ja Ya Nya, Ma Ga Ba Tha Nga.</p>'
                ),
                $this->mc(
                    '<p>Untuk mengubah bunyi aksara Jawa dasar dari vokal "a" menjadi vokal <strong>"i"</strong>, digunakan sandhangan swara bernama ...</p>',
                    ['Suku', 'Wulu', 'Taling', 'Pepet'],
                    1,
                    '<p><strong>Wulu</strong> memberi bunyi vokal "i", sedangkan <em>suku</em> memberi bunyi "u", <em>taling</em> bunyi "e", dan <em>pepet</em> bunyi "e" pepet.</p>'
                ),
                $this->mc(
                    '<p>Sandhangan panyigeg wanda yang berfungsi menambahkan bunyi konsonan akhir <strong>"-ng"</strong> adalah ...</p>',
                    ['Layar', 'Wignyan', 'Cecak', 'Pangkon'],
                    2,
                    '<p><strong>Cecak</strong> berbunyi akhir "-ng", <em>layar</em> berbunyi akhir "-r", <em>wignyan</em> berbunyi akhir "-h", dan <em>pangkon</em> mematikan vokal aksara di akhir kata/kalimat.</p>'
                ),
                $this->mc(
                    '<p>Dalam cerita rakyat Jawa <strong>"Timun Mas"</strong>, benda-benda ajaib yang dibawa Timun Mas (biji mentimun, jarum, garam, dan terasi) melambangkan ...</p>',
                    ['Kekayaan harta benda', 'Kecerdikan, doa, dan keberanian melawan kejahatan', 'Kemalasan anak muda', 'Keinginan untuk menyombongkan diri'],
                    1,
                    '<p>Kisah Timun Mas mengajarkan keberanian, kecerdikan, dan keteguhan berusaha menghadapi ancaman raksasa Buto Ijo.</p>'
                ),
                $this->mc(
                    '<p>Urutan lima aksara Jawa pada baris ketiga setelah <em>Ha Na Ca Ra Ka</em> dan <em>Da Ta Sa Wa La</em> adalah ...</p>',
                    ['Ma Ga Ba Tha Nga', 'Pa Dha Ja Ya Nya', 'Da Ta Sa Wa La', 'Ha Na Ca Ra Ka'],
                    1,
                    '<p>Urutan empat baris aksara carakan adalah Ha Na Ca Ra Ka, Da Ta Sa Wa La, <strong>Pa Dha Ja Ya Nya</strong>, dan Ma Ga Ba Tha Nga.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan fungsi dari empat sandhangan swara berikut dalam penulisan aksara Jawa: <strong>wulu, suku, pepet,</strong> dan <strong>taling tarung</strong>!</p>',
                    'Wulu untuk memberi bunyi vokal i, suku untuk bunyi vokal u, pepet untuk bunyi vokal e pepet (seperti pada kata sega), dan taling tarung untuk bunyi vokal o.',
                    [
                        ['keyword' => 'wulu', 'weight' => 1],
                        ['keyword' => 'suku', 'weight' => 1],
                        ['keyword' => 'pepet', 'weight' => 1],
                        ['keyword' => 'taling tarung', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Keempat sandhangan swara tersebut mengubah vokal bawaan "a" pada aksara nglegena menjadi i, u, e pepet, dan o.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan satu dongeng rakyat dari daerah Jawa yang kamu ketahui dan tuliskan pesan moral yang dapat dipetik darinya!</p>',
                    'Dongeng Timun Mas atau Ande-Ande Lumut mengajarkan bahwa kebaikan, keberanian, dan ketulusan hati pada akhirnya akan mengalahkan kejahatan dan kesombongan.',
                    [
                        ['keyword' => 'kebaikan', 'weight' => 1],
                        ['keyword' => 'keberanian', 'weight' => 1],
                        ['keyword' => 'kejahatan', 'weight' => 1],
                        ['keyword' => 'jujur', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Dongeng rakyat Nusantara selalu mengandung nilai moral tentang kejujuran, keberanian, bakti kepada orang tua, dan keadilan.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 7,
            slug: 'bahasa-daerah-kelas-7-sunda-pupuh',
            title: 'Basa Sunda Loma-Lemes dan Aturan Pupuh',
            description: 'Latihan Bahasa Daerah (Basa Sunda) Kelas 7 SMP tentang undak-usuk basa loma-lemes dan patokan pupuh Sunda.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam undak-usuk basa Sunda, ragam bahasa akrab yang dipakai saat berbicara dengan teman sebaya disebut basa ...</p>',
                    ['Lemes pisan', 'Loma', 'Kasar pisan', 'Sisindiran'],
                    1,
                    '<p>Basa <strong>loma</strong> adalah ragam bahasa Sunda akrab yang digunakan antar teman sebaya atau orang yang sudah sangat akrab.</p>'
                ),
                $this->mc(
                    '<p>Pasangan kata basa Sunda lemes untuk arti <strong>"makan"</strong> yang tepat bagi diri sendiri dan bagi orang lain (yang dihormati) adalah ...</p>',
                    ['Tuang untuk diri sendiri, neda untuk orang lain', 'Neda untuk diri sendiri, tuang untuk orang lain', 'Dahar untuk diri sendiri, nyatu untuk orang lain', 'Tuang untuk keduanya'],
                    1,
                    '<p>Dalam undak-usuk basa Sunda, <strong>neda</strong> adalah basa lemes untuk diri sendiri, sedangkan <strong>tuang</strong> adalah basa lemes untuk orang lain/orang tua.</p>'
                ),
                $this->mc(
                    '<p>Dalam aturan tembang <strong>Pupuh Sunda</strong>, jumlah suku kata <em>(engang)</em> pada setiap baris disebut ...</p>',
                    ['Guru lagu', 'Guru wilangan', 'Padalisan', 'Pada'],
                    1,
                    '<p><strong>Guru wilangan</strong> adalah jumlah suku kata tiap baris, sedangkan <strong>guru lagu</strong> adalah bunyi vokal akhir tiap baris.</p>'
                ),
                $this->mc(
                    '<p>Perhatikan larik pupuh berikut: <em>"Budak leutik bisa ngapung"</em>. Guru wilangan dan guru lagu larik tersebut adalah ...</p>',
                    ['7-u', '8-u', '8-i', '9-a'],
                    1,
                    '<p>Pemenggalan suku katanya: Bu-dak leu-tik bi-sa nga-pung (8 suku kata) dan berakhir huruf vokal u, jadi <strong>8-u</strong> (Pupuh Kinanti).</p>'
                ),
                $this->mc(
                    '<p>Kalimat basa Sunda lemes yang sopan saat bertanya kepada guru yang baru datang di kelas adalah ...</p>',
                    ['Pa, iraha dongkap ka kelas?', 'Pa, iraha sumping ka kelas?', 'Pa, iraha datang ka kelas?', 'Pa, iraha mulih ka imah?'],
                    1,
                    '<p>Untuk menanyakan kedatangan guru digunakan kata lemes <strong>sumping</strong>, sedangkan <em>dongkap</em> dipakai untuk diri sendiri.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan perbedaan penggunaan kata <strong>"wangsul"</strong> dan <strong>"mulih"</strong> dalam undak-usuk basa Sunda beserta contoh kalimatnya!</p>',
                    'Wangsul adalah basa lemes untuk diri sendiri (contoh: Abdi bade wangsul ka rorompok), sedangkan mulih adalah basa lemes untuk orang lain yang dihormati (contoh: Pun bapa nembe mulih ti kantor).',
                    [
                        ['keyword' => 'wangsul', 'weight' => 1],
                        ['keyword' => 'mulih', 'weight' => 1],
                        ['keyword' => 'diri sendiri', 'weight' => 1],
                        ['keyword' => 'orang lain', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Membedakan lemes keur sorangan (wangsul) dan lemes keur batur (mulih) merupakan inti sopan santun berbahasa Sunda.</p>'
                ),
                $this->essay(
                    '<p>Apa yang dimaksud dengan <strong>guru wilangan</strong> dan <strong>guru lagu</strong> dalam karya sastra Pupuh Sunda?</p>',
                    'Guru wilangan adalah aturan jumlah suku kata dalam setiap baris pupuh, sedangkan guru lagu adalah bunyi huruf vokal pada akhir setiap baris.',
                    [
                        ['keyword' => 'suku kata', 'weight' => 1],
                        ['keyword' => 'baris', 'weight' => 1],
                        ['keyword' => 'vokal', 'weight' => 1],
                        ['keyword' => 'akhir', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Setiap jenis pupuh (seperti Kinanti, Asmarandana, Sinom, Maskumambang) memiliki patokan guru wilangan dan guru lagu masing-masing.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 8,
            slug: 'bahasa-daerah-kelas-8-macapat-geguritan',
            title: 'Tembang Macapat dan Geguritan Jawa',
            description: 'Latihan Bahasa Daerah (Basa Jawa) Kelas 8 SMP mengenai paugeran tembang macapat dan apresiasi geguritan.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam aturan (<em>paugeran</em>) tembang macapat Jawa, banyaknya baris kalimat dalam satu bait disebut ...</p>',
                    ['Guru lagu', 'Guru wilangan', 'Guru gatra', 'Pupuh'],
                    2,
                    '<p><strong>Guru gatra</strong> adalah jumlah baris (gatra) dalam satu bait (pada) tembang macapat.</p>'
                ),
                $this->mc(
                    '<p>Tembang macapat yang terdiri atas 4 gatra dengan patokan 12u, 6a, 8i, 12a dan sering digunakan untuk teka-teki atau nasihat santai adalah ...</p>',
                    ['Kinanthi', 'Pocung', 'Dhandhanggula', 'Sinom'],
                    1,
                    '<p><strong>Tembang Pocung</strong> memiliki watak santai/sembrana dan berpatokan 4 gatra: 12u, 6a, 8i, 12a.</p>'
                ),
                $this->mc(
                    '<p>Perbedaan utama antara <strong>geguritan gagrag anyar</strong> (puisi Jawa modern) dengan tembang macapat adalah geguritan ...</p>',
                    ['Harus dinyanyikan dengan iringan gamelan lengkap', 'Tidak terikat oleh aturan guru gatra, guru wilangan, dan guru lagu', 'Selalu terdiri atas empat baris setiap bait', 'Wajib menggunakan bahasa Indonesia'],
                    1,
                    '<p>Geguritan gagrag anyar berbentuk puisi bebas berbahasa Jawa yang mementingkan pilihan kata indah dan kedalaman makna.</p>'
                ),
                $this->mc(
                    '<p>Unsur pembacaan geguritan yang berkaitan dengan penghayatan isi dan perasaan sedih, gembira, atau semangat disebut ...</p>',
                    ['Wiraga', 'Wirama', 'Wirasa', 'Wicara'],
                    2,
                    '<p><strong>Wirasa</strong> adalah penghayatan rasa, <em>wirama</em> adalah intonasi/irama suara, <em>wiraga</em> adalah gerak tubuh, dan <em>wicara</em> adalah kejelasan pelafalan.</p>'
                ),
                $this->mc(
                    '<p>Perhatikan satu larik tembang macapat berikut: <em>"Ngelmu iku kalakone kanthi laku"</em>. Jumlah wanda (guru wilangan) dan guru lagu pada larik tersebut adalah ...</p>',
                    ['10u', '12u', '12a', '8i'],
                    1,
                    '<p>Hitung suku katanya: Ngel-mu i-ku ka-la-ko-ne kan-thi la-ku = 12 suku kata, diakhiri vokal u (<strong>12u</strong>), yang merupakan gatra pertama Tembang Pocung.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan arti dari tiga paugeran tembang macapat: <strong>guru gatra, guru wilangan,</strong> dan <strong>guru lagu</strong>!</p>',
                    'Guru gatra adalah jumlah baris tiap bait, guru wilangan adalah jumlah suku kata tiap baris, dan guru lagu adalah bunyi vokal di akhir setiap baris.',
                    [
                        ['keyword' => 'baris', 'weight' => 1],
                        ['keyword' => 'suku kata', 'weight' => 1],
                        ['keyword' => 'vokal', 'weight' => 1],
                        ['keyword' => 'akhir', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Ketiga paugeran ini menjadi ciri khas yang membedakan sebelas jenis tembang macapat Jawa.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga hal yang harus diperhatikan saat membacakan geguritan di depan kelas agar pendengar dapat memahami maknanya!</p>',
                    'Pelafalan kata yang jelas (wicara), intonasi dan jeda yang tepat (wirama), penghayatan isi puisi (wirasa), serta mimik dan gerak tubuh yang wajar (wiraga).',
                    [
                        ['keyword' => 'wicara', 'weight' => 1],
                        ['keyword' => 'wirama', 'weight' => 1],
                        ['keyword' => 'wirasa', 'weight' => 1],
                        ['keyword' => 'wiraga', 'weight' => 1],
                        ['keyword' => 'pelafalan', 'weight' => 1],
                        ['keyword' => 'intonasi', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Kejelasan pengucapan, irama membaca, penghayatan, dan ekspresi membantu menyampaikan pesan geguritan dengan baik.</p>'
                ),
            ]
        );
    }

    private function seedAkmTka(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'akm-tka',
            gradeNumber: 5,
            slug: 'akm-tka-kelas-5-akm-sd',
            title: 'Latihan AKM Literasi dan Numerasi SD',
            description: 'Latihan AKM Kelas 5 SD berbasis stimulus bacaan, cerita, dan tabel data untuk mengasah literasi membaca dan numerasi.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p><strong>Bacalah teks berikut dengan cermat!</strong></p>'
                    .'<p>Sejak awal semester, SD Nusantara menjalankan program Bank Sampah Sekolah setiap hari Jumat. Siswa membawa sampah kering yang sudah bersih dan terpilah dari rumah, seperti botol plastik, kardus bekas, dan kaleng minuman. Petugas kelas menimbang sampah tersebut lalu mencatat beratnya di buku tabungan siswa. Setiap akhir semester, hasil penjualan sampah daur ulang dipakai untuk membeli buku bacaan baru bagi pojok baca kelas.</p>'
                    .'<p>Berdasarkan bacaan di atas, mengapa sampah yang dibawa siswa ke Bank Sampah Sekolah harus dalam keadaan bersih dan terpilah?</p>',
                    [
                        'Agar siswa cepat pulang pada hari Jumat',
                        'Agar sampah kering mudah ditimbang dan siap didaur ulang',
                        'Karena sekolah melarang siswa membawa tas sekolah',
                        'Supaya sampah bisa langsung dibakar di halaman sekolah',
                    ],
                    1,
                    '<p>Teks menjelaskan bahwa siswa membawa sampah kering (botol plastik, kardus, kaleng) yang bersih dan terpilah agar mudah ditimbang, dicatat, dan dijual untuk daur ulang.</p>'
                ),
                $this->mc(
                    '<p><strong>Bacalah kutipan cerita berikut!</strong></p>'
                    .'<p>Hari itu hujan turun deras saat jam pulang sekolah. Raka melihat Lani berdiri gelisah di teras kelas karena tidak membawa payung, sementara rumahnya cukup jauh dari halte bus. Meskipun hanya membawa satu jas hujan ponco, Raka meminjamkan jas hujannya kepada Lani agar Lani bisa berjalan ke halte terlebih dahulu. Raka sendiri memilih menunggu hujan reda bersama Pak Penjaga Sekolah sambil membaca buku di selasar.</p>'
                    .'<p>Sifat tokoh Raka yang paling menonjol dalam cerita tersebut adalah ...</p>',
                    [
                        'Ceroboh dan tergesa-gesa',
                        'Peduli dan rela membantu teman',
                        'Suka pamer barang baru',
                        'Pemalu dan mudah menyerah',
                    ],
                    1,
                    '<p>Raka rela meminjamkan jas hujan miliknya kepada Lani yang lebih membutuhkan agar bisa segera menuju halte bus.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan tabel jumlah pengunjung Perpustakaan SD Harapan berikut!</strong></p>'
                    .'<ul>'
                    .'<li>Senin: 32 siswa</li>'
                    .'<li>Selasa: 45 siswa</li>'
                    .'<li>Rabu: 38 siswa</li>'
                    .'<li>Kamis: 50 siswa</li>'
                    .'<li>Jumat: 35 siswa</li>'
                    .'</ul>'
                    .'<p>Berapa rata-rata jumlah pengunjung perpustakaan SD Harapan setiap hari dari Senin hingga Jumat?</p>',
                    ['38 siswa', '40 siswa', '42 siswa', '45 siswa'],
                    1,
                    '<p>Total pengunjung = 32 + 45 + 38 + 50 + 35 = 200 siswa. Rata-rata per hari = 200 / 5 = <strong>40 siswa</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan catatan resep berikut!</strong></p>'
                    .'<p>Untuk membuat <strong>4 gelas</strong> jus mangga segar, Ibu membutuhkan <strong>600 gram</strong> daging buah mangga dan <strong>200 ml</strong> air matang.</p>'
                    .'<p>Jika Siti ingin membuat <strong>10 gelas</strong> jus mangga dengan rasa yang sama untuk teman-temannya, berapa gram daging buah mangga yang ia butuhkan?</p>',
                    ['1.000 gram', '1.200 gram', '1.500 gram', '1.800 gram'],
                    2,
                    '<p>Kebutuhan mangga per gelas = 600 / 4 = 150 gram. Untuk 10 gelas = 10 x 150 gram = <strong>1.500 gram</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan data denah taman sekolah berikut!</strong></p>'
                    .'<p>Taman baca SD Merdeka berbentuk persegi panjang dengan panjang <strong>12 meter</strong> dan lebar <strong>8 meter</strong>. Pihak sekolah akan memasang pagar bambu mengelilingi tepi luar taman dengan biaya <strong>Rp25.000 per meter</strong>.</p>'
                    .'<p>Berapakah total biaya pemasangan pagar bambu untuk seluruh keliling taman tersebut?</p>',
                    ['Rp500.000', 'Rp800.000', 'Rp1.000.000', 'Rp2.400.000'],
                    2,
                    '<p>Keliling taman = 2 x (12 + 8) = 40 meter. Total biaya = 40 x Rp25.000 = <strong>Rp1.000.000</strong>.</p>'
                ),
                $this->essay(
                    '<p><strong>Bacalah teks informasi singkat berikut!</strong></p>'
                    .'<p>Setiap siswa kelas 5 dianjurkan membawa botol minum isi ulang <em>(tumbler)</em> dari rumah dan mengisi ulang air di galon sekolah. Kebiasaan ini berhasil mengurangi sampah gelas plastik sekali pakai di kantin hingga 80% dalam satu bulan, sekaligus menghemat uang jajan siswa karena tidak perlu membeli minuman kemasan setiap hari.</p>'
                    .'<p>Berdasarkan teks tersebut, tuliskan dua manfaat nyata dari kebiasaan membawa botol minum isi ulang ke sekolah!</p>',
                    'Pertama, mengurangi sampah gelas plastik sekali pakai di sekolah secara drastis. Kedua, menghemat uang jajan siswa karena tidak perlu terus membeli minuman kemasan.',
                    [
                        ['keyword' => 'sampah', 'weight' => 1],
                        ['keyword' => 'plastik', 'weight' => 1],
                        ['keyword' => 'hemat', 'weight' => 1],
                        ['keyword' => 'uang jajan', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Teks menyebutkan dua manfaat langsung: pengurangan sampah plastik hingga 80% dan penghematan uang jajan siswa.</p>'
                ),
                $this->essay(
                    '<p><strong>Perhatikan daftar harga alat tulis di Koperasi Siswa berikut!</strong></p>'
                    .'<ul>'
                    .'<li>Buku tulis: Rp4.500 per buah</li>'
                    .'<li>Pensil: Rp2.500 per batang</li>'
                    .'<li>Penghapus: Rp1.500 per buah</li>'
                    .'<li>Penggaris: Rp3.000 per buah</li>'
                    .'</ul>'
                    .'<p>Dimas membawa uang Rp30.000. Ia membeli 3 buku tulis, 2 pensil, dan 1 penggaris. Hitunglah total belanja Dimas dan sisa uang kembaliannya!</p>',
                    'Total belanja = (3 x 4.500) + (2 x 2.500) + 3.000 = 13.500 + 5.000 + 3.000 = Rp21.500. Sisa uang kembalian = 30.000 - 21.500 = Rp8.500.',
                    [
                        ['keyword' => '21500', 'weight' => 1],
                        ['keyword' => '21.500', 'weight' => 1],
                        ['keyword' => '8500', 'weight' => 1],
                        ['keyword' => '8.500', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Rincian belanja: 3 buku (Rp13.500) + 2 pensil (Rp5.000) + 1 penggaris (Rp3.000) = Rp21.500, sehingga kembaliannya Rp8.500.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'akm-tka',
            gradeNumber: 6,
            slug: 'akm-tka-kelas-6-simulasi-tka-sd',
            title: 'Simulasi TKA Matematika dan Bahasa Indonesia SD',
            description: 'Simulasi TKA Kelas 6 SD (Bahasa Indonesia dan Matematika) lengkap dengan stimulus teks, pengumuman, dan data numerik.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p><strong>Bacalah paragraf berikut!</strong></p>'
                    .'<p>Pembangkit Listrik Tenaga Surya (PLTS) menjadi solusi ramah lingkungan bagi desa-desa di pulau terpencil yang sulit dijangkau kabel listrik dari daratan utama. Panel surya menangkap cahaya matahari pada siang hari dan mengubahnya menjadi energi listrik. Sebagian energi tersebut disimpan dalam baterai besar agar lampu rumah dan fasilitas puskesmas tetap menyala pada malam hari.</p>'
                    .'<p>Gagasan utama paragraf di atas adalah ...</p>',
                    [
                        'Cara merawat baterai panel surya agar tahan lama',
                        'PLTS sebagai solusi listrik ramah lingkungan bagi desa terpencil',
                        'Puskesmas di pulau terpencil membutuhkan banyak dokter',
                        'Harga kabel listrik lebih murah daripada panel surya',
                    ],
                    1,
                    '<p>Kalimat pertama menyampaikan gagasan utama paragraf, sedangkan kalimat berikutnya menjelaskan cara kerja dan penyimpanan energinya.</p>'
                ),
                $this->mc(
                    '<p><strong>Cermatilah kutipan pengumuman sekolah berikut!</strong></p>'
                    .'<p>"Diberitahukan kepada seluruh siswa-siswa kelas VI agar mengumpulkan tugas proyek di hari Senin depan. Harap memperhatikan kerapian dan ketepatan waktu."</p>'
                    .'<p>Perbaikan kalimat pertama agar menjadi kalimat efektif yang baku adalah ...</p>',
                    [
                        'Diberitahukan kepada semua siswa-siswa kelas VI untuk mengumpulkan tugas proyek pada hari Senin depan.',
                        'Diberitahukan kepada seluruh siswa kelas VI agar mengumpulkan tugas proyek pada hari Senin depan.',
                        'Diberitahu pada seluruh siswa kelas VI supaya mengumpulkan tugas proyek di Senin depan.',
                        'Kepada seluruh para siswa kelas VI harap mengumpulkan tugas proyek di hari Senin depan.',
                    ],
                    1,
                    '<p>Kata "seluruh" sudah bermakna jamak sehingga tidak perlu diikuti kata ulang "siswa-siswa", dan kata depan waktu yang tepat adalah "pada" (bukan "di").</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan data perbandingan harga tas sekolah di dua toko berikut!</strong></p>'
                    .'<ul>'
                    .'<li>Toko Maju: Harga awal Rp120.000, mendapat diskon 25%.</li>'
                    .'<li>Toko Jaya: Harga awal Rp110.000, mendapat diskon 10%.</li>'
                    .'</ul>'
                    .'<p>Jika Sari ingin membeli tas yang sama dengan harga paling murah, pernyataan manakah yang benar?</p>',
                    [
                        'Toko Jaya lebih murah Rp9.000 daripada Toko Maju',
                        'Toko Maju lebih murah Rp9.000 daripada Toko Jaya',
                        'Harga akhir di kedua toko sama persis yaitu Rp95.000',
                        'Toko Maju lebih mahal Rp10.000 karena harga awalnya lebih tinggi',
                    ],
                    1,
                    '<p>Toko Maju: 120.000 - (25% x 120.000) = Rp90.000. Toko Jaya: 110.000 - (10% x 110.000) = Rp99.000. Jadi Toko Maju lebih murah <strong>Rp9.000</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan catatan perjalanan berikut!</strong></p>'
                    .'<p>Jarak rumah Budi ke rumah nenek adalah <strong>90 km</strong>. Ayah mengendarai mobil berangkat tepat pukul <strong>07.15</strong> dengan kecepatan rata-rata <strong>60 km/jam</strong> tanpa berhenti di jalan.</p>'
                    .'<p>Pada pukul berapakah mobil ayah tiba di rumah nenek?</p>',
                    ['08.15', '08.30', '08.45', '09.00'],
                    2,
                    '<p>Waktu tempuh = jarak / kecepatan = 90 / 60 = 1,5 jam (1 jam 30 menit). Tiba pukul 07.15 + 1 jam 30 menit = <strong>08.45</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan data ukuran bak air dan debit keran berikut!</strong></p>'
                    .'<p>Sebuah bak mandi berbentuk balok berukuran panjang <strong>80 cm</strong>, lebar <strong>50 cm</strong>, dan tinggi <strong>60 cm</strong> dalam keadaan kosong. Bak tersebut diisi air melalui keran dengan debit <strong>12 liter per menit</strong>. (Ingat: 1 liter = 1.000 cm kubik).</p>'
                    .'<p>Berapa menit waktu yang diperlukan untuk mengisi bak mandi tersebut hingga penuh?</p>',
                    ['15 menit', '20 menit', '24 menit', '30 menit'],
                    1,
                    '<p>Volume bak = 80 x 50 x 60 = 240.000 cm kubik = 240 liter. Waktu pengisian = 240 / 12 = <strong>20 menit</strong>.</p>'
                ),
                $this->essay(
                    '<p><strong>Bacalah teks laporan hasil pengamatan singkat berikut!</strong></p>'
                    .'<p>Siswa kelas 6 melakukan pengamatan di kawasan pesisir hutan mangrove selama dua jam. Di lokasi tersebut tumbuh rapat pohon bakau yang memiliki akar tunjang kuat. Akar bakau tersebut berfungsi menahan gelombang laut agar pantai tidak mengalami abrasi, sekaligus menjadi tempat berlindung bagi ikan kecil dan kepiting bakau.</p>'
                    .'<p>Tuliskan ringkasan singkat isi laporan pengamatan tersebut dalam satu atau dua kalimat menggunakan bahasamu sendiri!</p>',
                    'Siswa kelas 6 mengamati hutan mangrove yang memiliki akar tunjang kuat untuk mencegah abrasi pantai serta menjadi tempat hidup ikan kecil dan kepiting.',
                    [
                        ['keyword' => 'mangrove', 'weight' => 1],
                        ['keyword' => 'bakau', 'weight' => 1],
                        ['keyword' => 'abrasi', 'weight' => 1],
                        ['keyword' => 'ikan', 'weight' => 1],
                        ['keyword' => 'akar', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Ringkasan yang baik memuat inti informasi: lokasi/objek pengamatan (hutan mangrove/bakau) dan dua fungsinya (mencegah abrasi serta habitat ikan/kepiting).</p>'
                ),
                $this->essay(
                    '<p><strong>Perhatikan tabel penjualan buah Koperasi Desa selama satu hari berikut!</strong></p>'
                    .'<ul>'
                    .'<li>Jeruk: terjual 18 kg, harga Rp15.000 per kg</li>'
                    .'<li>Apel: terjual 12 kg, harga Rp25.000 per kg</li>'
                    .'<li>Pisang: terjual 20 kg, harga Rp12.000 per kg</li>'
                    .'<li>Semangka: terjual 15 kg, harga Rp10.000 per kg</li>'
                    .'</ul>'
                    .'<p>Hitunglah total hasil penjualan keempat jenis buah tersebut dan tentukan buah mana yang menghasilkan uang paling banyak!</p>',
                    'Jeruk = Rp270.000, Apel = Rp300.000, Pisang = Rp240.000, Semangka = Rp150.000. Total penjualan adalah Rp960.000, dan buah dengan hasil penjualan paling banyak adalah Apel.',
                    [
                        ['keyword' => '960000', 'weight' => 1],
                        ['keyword' => '960.000', 'weight' => 1],
                        ['keyword' => 'apel', 'weight' => 2],
                        ['keyword' => '300000', 'weight' => 1],
                        ['keyword' => '300.000', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Penjualan masing-masing: Jeruk Rp270.000, Apel Rp300.000, Pisang Rp240.000, Semangka Rp150.000. Total Rp960.000 dengan pendapatan tertinggi dari buah Apel.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'akm-tka',
            gradeNumber: 8,
            slug: 'akm-tka-kelas-8-akm-smp',
            title: 'Latihan AKM Literasi dan Numerasi SMP',
            description: 'Latihan AKM Kelas 8 SMP mencakup literasi informasi, teks sastra, aljabar kontekstual, statistika, dan geometri ruang.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p><strong>Bacalah kutipan artikel literasi digital berikut!</strong></p>'
                    .'<p>Sebelum membagikan pesan berantai atau berita mengejutkan di grup percakapan, pembaca perlu melakukan tiga langkah pemeriksaan sederhana. Pertama, periksa alamat situs dan penulis beritanya. Kedua, cek tanggal terbit agar tidak tertipu berita lama yang didaur ulang. Ketiga, bandingkan isi informasi tersebut dengan minimal dua media arus utama yang kredibel.</p>'
                    .'<p>Tujuan utama penulis menyampaikan teks di atas adalah ...</p>',
                    [
                        'Melarang remaja menggunakan grup percakapan di ponsel',
                        'Mengajak pembaca memverifikasi kebenaran berita sebelum menyebarkannya',
                        'Mempromosikan situs berita tertentu agar banyak pengunjung',
                        'Menjelaskan cara menulis artikel berita yang menarik perhatian',
                    ],
                    1,
                    '<p>Ketiga langkah pada teks bertujuan membantu pembaca memeriksa kebenaran informasi sebelum ikut menyebarkan berita palsu.</p>'
                ),
                $this->mc(
                    '<p><strong>Bacalah bait puisi berikut!</strong></p>'
                    .'<p><em>Di meja kayu yang mulai pudar warnanya<br>'
                    .'Lampu belajar tetap menyala menembus sunyi malam<br>'
                    .'Lembar demi lembar catatan kau susun perlahan<br>'
                    .'Meniti tangga mimpi dari kampung halaman</em></p>'
                    .'<p>Makna ungkapan <strong>"meniti tangga mimpi"</strong> dalam kutipan puisi tersebut adalah ...</p>',
                    [
                        'Berjalan menaiki tangga rumah kayu pada malam hari',
                        'Berusaha tekun langkah demi langkah meraih cita-cita',
                        'Bekerja sebagai tukang bangunan di kota besar',
                        'Tidur larut malam sambil bermimpi indah',
                    ],
                    1,
                    '<p>Ungkapan "meniti tangga mimpi" melambangkan ketekunan belajar secara bertahap untuk mewujudkan cita-cita.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan informasi tarif layanan sepeda listrik berikut!</strong></p>'
                    .'<p>Sebuah penyedia layanan sepeda listrik di kawasan kota menetapkan tarif <strong>buka kunci Rp3.000</strong> ditambah biaya perjalanan sebesar <strong>Rp1.500 untuk setiap kilometer</strong>.</p>'
                    .'<p>Jika Rani menyewa sepeda listrik tersebut dan menempuh jarak <strong>6 km</strong>, berapakah total biaya yang harus ia bayar?</p>',
                    ['Rp9.000', 'Rp10.500', 'Rp12.000', 'Rp15.000'],
                    2,
                    '<p>Total biaya = 3.000 + (6 x 1.500) = 3.000 + 9.000 = <strong>Rp12.000</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan data survei kegemaran 120 siswa SMP Karya berikut!</strong></p>'
                    .'<ul>'
                    .'<li>Olahraga: 42 siswa</li>'
                    .'<li>Membaca: 24 siswa</li>'
                    .'<li>Musik: 30 siswa</li>'
                    .'<li>Menggambar: 24 siswa</li>'
                    .'</ul>'
                    .'<p>Berapa persentase siswa yang gemar bidang <strong>Musik</strong> dari seluruh peserta survei?</p>',
                    ['20%', '25%', '30%', '35%'],
                    1,
                    '<p>Persentase siswa gemar Musik = (30 / 120) x 100% = (1 / 4) x 100% = <strong>25%</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan ukuran akuarium kaca berikut!</strong></p>'
                    .'<p>Seorang siswa membuat akuarium kaca berbentuk balok <strong>tanpa tutup atas</strong> dengan ukuran panjang <strong>60 cm</strong>, lebar <strong>40 cm</strong>, dan tinggi <strong>50 cm</strong>.</p>'
                    .'<p>Berapakah luas seluruh kaca yang dibutuhkan untuk membuat akuarium tersebut?</p>',
                    ['10.000 cm persegi', '12.400 cm persegi', '14.800 cm persegi', '16.000 cm persegi'],
                    1,
                    '<p>Luas kaca tanpa tutup = (60 x 40) + 2 x (60 x 50) + 2 x (40 x 50) = 2.400 + 6.000 + 4.000 = <strong>12.400 cm persegi</strong>.</p>'
                ),
                $this->essay(
                    '<p><strong>Bacalah dua pendapat siswa dalam rapat OSIS berikut!</strong></p>'
                    .'<p><strong>Pendapat A:</strong> Penggunaan ponsel sebaiknya dilarang sepenuhnya selama jam sekolah, termasuk jam istirahat, agar siswa lebih banyak berinteraksi langsung dengan teman dan tidak sibuk bermain gim.</p>'
                    .'<p><strong>Pendapat B:</strong> Ponsel tetap perlu diizinkan saat istirahat atau pembelajaran tertentu karena siswa membutuhkannya untuk menghubungi orang tua soal penjemputan dan mencari referensi tugas kelompok.</p>'
                    .'<p>Tuliskan satu usulan aturan jalan tengah yang adil berdasarkan kedua pendapat di atas!</p>',
                    'Ponsel boleh dibawa ke sekolah untuk komunikasi darurat dengan orang tua dan dipakai saat pembelajaran seizin guru, tetapi disimpan di loker atau tas selama jam istirahat agar siswa tetap bersosialisasi langsung.',
                    [
                        ['keyword' => 'izin', 'weight' => 1],
                        ['keyword' => 'guru', 'weight' => 1],
                        ['keyword' => 'orang tua', 'weight' => 1],
                        ['keyword' => 'istirahat', 'weight' => 1],
                        ['keyword' => 'simpan', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Jalan tengah yang baik mengakomodasi kebutuhan komunikasi/belajar sambil mencegah gangguan gim dan menjaga interaksi sosial di sekolah.</p>'
                ),
                $this->essay(
                    '<p><strong>Perhatikan data perbandingan dua paket kuota internet berikut!</strong></p>'
                    .'<ul>'
                    .'<li><strong>Paket Hemat:</strong> Harga Rp36.000 untuk kuota 12 GB.</li>'
                    .'<li><strong>Paket Mantap:</strong> Harga Rp50.000 untuk kuota 20 GB.</li>'
                    .'</ul>'
                    .'<p>Hitunglah harga per GB dari masing-masing paket, lalu tentukan paket mana yang lebih murah per GB beserta selisih harga per GB-nya!</p>',
                    'Paket Hemat = 36.000 / 12 = Rp3.000 per GB. Paket Mantap = 50.000 / 20 = Rp2.500 per GB. Jadi Paket Mantap lebih murah dengan selisih Rp500 per GB.',
                    [
                        ['keyword' => '3000', 'weight' => 1],
                        ['keyword' => '2500', 'weight' => 1],
                        ['keyword' => 'mantap', 'weight' => 1],
                        ['keyword' => '500', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Paket Hemat bernilai Rp3.000/GB sedangkan Paket Mantap Rp2.500/GB, sehingga Paket Mantap lebih hemat Rp500 per GB.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'akm-tka',
            gradeNumber: 9,
            slug: 'akm-tka-kelas-9-simulasi-tka-smp',
            title: 'Simulasi TKA Matematika dan Bahasa Indonesia SMP',
            description: 'Simulasi TKA Kelas 9 SMP (Bahasa Indonesia dan Matematika) mengacu asesmen terstandar dengan stimulus teks dan soal terapan.',
            durationMinutes: 30,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p><strong>Bacalah kutipan teks tanggapan berikut!</strong></p>'
                    .'<p>Penerapan kantin bebas plastik sekali pakai di sekolah memang menuntut siswa membawa wadah makan sendiri pada awalnya. Namun, setelah tiga bulan berjalan, volume sampah harian sekolah turun hingga separuhnya. Pengelola kantin juga tidak lagi terbebani biaya pembelian kantong plastik harian yang sebelumnya cukup besar.</p>'
                    .'<p>Pernyataan yang paling sesuai dengan isi teks tersebut adalah ...</p>',
                    [
                        'Siswa menolak membawa wadah makan sendiri selama tiga bulan penuh',
                        'Kebijakan kantin bebas plastik mengurangi sampah sekolah dan biaya operasional kantin',
                        'Pengelola kantin mengalami kerugian karena tidak menjual plastik',
                        'Volume sampah sekolah tetap sama sebelum dan sesudah kebijakan berjalan',
                    ],
                    1,
                    '<p>Teks menyatakan bahwa setelah tiga bulan, volume sampah turun separuhnya dan pengelola kantin menghemat biaya pembelian plastik.</p>'
                ),
                $this->mc(
                    '<p><strong>Bacalah paragraf rumpang berikut!</strong></p>'
                    .'<p>"Banyak pelajar mengira membaca ringkasan sudah cukup untuk menguasai seluruh materi ujian. [ ... ], memahami konsep utama dan berlatih mengerjakan soal terapan jauh lebih penting agar tidak bingung saat bentuk soal diubah."</p>'
                    .'<p>Konjungsi antarkalimat yang paling tepat untuk melengkapi bagian rumpang tersebut adalah ...</p>',
                    ['Oleh karena itu', 'Akan tetapi', 'Selain itu', 'Dengan demikian'],
                    1,
                    '<p>Kalimat kedua menyatakan pertentangan terhadap anggapan pada kalimat pertama, sehingga konjungsi yang tepat adalah <strong>Akan tetapi</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan catatan belanja di toko buku berikut!</strong></p>'
                    .'<p>Tari membeli <strong>2 buku catatan</strong> dan <strong>3 pulpen</strong> seharga total <strong>Rp29.000</strong>. Di toko yang sama, Beni membeli <strong>1 buku catatan</strong> dan <strong>2 pulpen</strong> seharga total <strong>Rp16.000</strong>.</p>'
                    .'<p>Jika Adi membeli 1 buku catatan dan 1 pulpen di toko tersebut, berapakah uang yang harus ia bayar?</p>',
                    ['Rp11.000', 'Rp12.000', 'Rp13.000', 'Rp14.000'],
                    2,
                    '<p>Dari 2b + 3p = 29.000 dan b + 2p = 16.000 diperoleh p = Rp3.000 dan b = Rp10.000. Maka harga 1 buku + 1 pulpen = 10.000 + 3.000 = <strong>Rp13.000</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan data pengukuran bayangan pada pagi hari berikut!</strong></p>'
                    .'<p>Sebuah tongkat pramuka berdiri tegak setinggi <strong>1,5 meter</strong> menghasilkan bayangan sepanjang <strong>2 meter</strong>. Pada waktu dan tempat yang sama, panjang bayangan tiang bendera sekolah adalah <strong>12 meter</strong>.</p>'
                    .'<p>Berapakah tinggi tiang bendera sekolah tersebut?</p>',
                    ['7,5 meter', '8 meter', '9 meter', '10 meter'],
                    2,
                    '<p>Dengan perbandingan kesebangunan: tinggi tiang / 1,5 = 12 / 2, sehingga tinggi tiang = 6 x 1,5 = <strong>9 meter</strong>.</p>'
                ),
                $this->mc(
                    '<p><strong>Perhatikan tabel nilai ulangan Matematika 10 siswa kelas 9 berikut!</strong></p>'
                    .'<ul>'
                    .'<li>Nilai 70: 2 siswa</li>'
                    .'<li>Nilai 80: 4 siswa</li>'
                    .'<li>Nilai 90: 3 siswa</li>'
                    .'<li>Nilai 100: 1 siswa</li>'
                    .'</ul>'
                    .'<p>Berapakah nilai rata-rata (mean) ulangan Matematika kesepuluh siswa tersebut?</p>',
                    ['81', '82', '83', '85'],
                    2,
                    '<p>Jumlah seluruh nilai = (70 x 2) + (80 x 4) + (90 x 3) + (100 x 1) = 140 + 320 + 270 + 100 = 830. Mean = 830 / 10 = <strong>83</strong>.</p>'
                ),
                $this->essay(
                    '<p><strong>Bacalah kutipan editorial singkat berikut!</strong></p>'
                    .'<p>Buku cetak maupun buku digital sama-sama memiliki keunggulan bagi pelajar masa kini. Buku cetak membantu mata tetap nyaman saat membaca panjang serta memudahkan mencatat di tepi halaman. Sementara itu, buku digital unggul dari sisi kepraktisan karena ratusan judul bacaan dapat dibawa dalam satu perangkat ringan dan mudah dicari kata kuncinya.</p>'
                    .'<p>Tuliskan gagasan utama paragraf di atas serta sebutkan masing-masing satu keunggulan buku cetak dan buku digital berdasarkan teks!</p>',
                    'Gagasan utamanya adalah buku cetak dan buku digital sama-sama memiliki keunggulan bagi pelajar. Keunggulan buku cetak adalah nyaman bagi mata dan mudah dicatat, sedangkan keunggulan buku digital adalah praktis dibawa dan mudah mencari kata kunci.',
                    [
                        ['keyword' => 'keunggulan', 'weight' => 1],
                        ['keyword' => 'nyaman', 'weight' => 1],
                        ['keyword' => 'praktis', 'weight' => 1],
                        ['keyword' => 'kata kunci', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Jawaban merangkum kalimat topik (keduanya punya keunggulan) disertai perbandingan kelebihan masing-masing media baca.</p>'
                ),
                $this->essay(
                    '<p><strong>Perhatikan data ukuran denah taman kota berikut!</strong></p>'
                    .'<p>Sebuah taman bermain terdiri atas lapangan berbentuk persegi panjang berukuran panjang <strong>20 meter</strong> dan lebar <strong>14 meter</strong>, serta kolam berbentuk <strong>setengah lingkaran</strong> yang menempel tepat pada salah satu sisi selebar 14 meter (diameter kolam = 14 meter, gunakan pi = 22/7).</p>'
                    .'<p>Hitunglah luas seluruh area taman tersebut beserta langkah pengerjaannya!</p>',
                    'Luas persegi panjang = 20 x 14 = 280 meter persegi. Jari-jari kolam = 14 / 2 = 7 meter, sehingga luas setengah lingkaran = 1/2 x 22/7 x 7 x 7 = 77 meter persegi. Luas seluruh taman = 280 + 77 = 357 meter persegi.',
                    [
                        ['keyword' => '280', 'weight' => 1],
                        ['keyword' => '77', 'weight' => 1],
                        ['keyword' => '357', 'weight' => 2],
                    ],
                    0.5,
                    '<p>Luas persegi panjang (280 m persegi) ditambah luas setengah lingkaran berjari-jari 7 m (77 m persegi) menghasilkan luas gabungan 357 meter persegi.</p>'
                ),
            ]
        );
    }
}
