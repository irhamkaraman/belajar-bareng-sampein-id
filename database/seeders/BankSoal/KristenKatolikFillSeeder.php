<?php

namespace Database\Seeders\BankSoal;

use App\Enums\QuestionType;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class KristenKatolikFillSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedPak();
        $this->seedKatolik();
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

    private function seedPak(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 1,
            slug: 'pak-kelas-1-kasih-allah-keluarga',
            title: 'Aku Diciptakan Tuhan, Mengasihi Orang Tua & Teman',
            description: 'Latihan Pendidikan Agama Kristen Kelas 1 SD tentang diri sebagai ciptaan Tuhan, merawat tubuh, dan mengasihi keluarga serta teman.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Tuhan memberi kita mata, telinga, tangan, dan kaki. Kita memakai mata untuk ...</p>',
                    ['Melihat hal-hal baik dan membaca buku', 'Mencubit teman yang duduk di sebelah', 'Melihat pekerjaan teman saat ulangan', 'Menangis saat tidak diberi mainan'],
                    0,
                    '<p>Tuhan menciptakan mata supaya kita dapat melihat keindahan alam, membaca buku, dan berbuat baik.</p>'
                ),
                $this->mc(
                    '<p>Tanda anak yang merawat tubuh pemberian Tuhan setiap hari adalah ...</p>',
                    ['Malas mandi sebelum berangkat sekolah', 'Mandi, menggosok gigi, dan makan makanan sehat', 'Jajan sembarangan sampai sakit perut', 'Tidur larut malam sambil bermain ponsel'],
                    1,
                    '<p>Menjaga kebersihan badan dan makan makanan bergizi adalah cara berterima kasih kepada Tuhan atas tubuh kita.</p>'
                ),
                $this->mc(
                    '<p>Saat ibu memanggil untuk merapikan mainan di ruang tamu, sikap anak yang mengasihi orang tua adalah ...</p>',
                    ['Pura-pura tidak mendengar suara ibu', 'Segera merapikan mainan dengan senang hati', 'Menyuruh adik yang merapikan semuanya', 'Marah karena masih ingin bermain'],
                    1,
                    '<p>Anak yang mengasihi ayah dan ibu mau mendengarkan nasihat dan membantu pekerjaan ringan di rumah.</p>'
                ),
                $this->mc(
                    '<p>Teman sekelasmu lupa membawa pensil saat pelajaran menggambar. Sikap yang baik sesuai ajaran Tuhan Yesus adalah ...</p>',
                    ['Menertawakannya di depan kelas', 'Menyembunyikan pensil di dalam tas', 'Meminjamkan pensil cadangan kepadanya', 'Membiarkannya duduk diam saja'],
                    2,
                    '<p>Berbagi dan menolong teman yang kesusahan membuat pertemanan menjadi rukun dan penuh kasih.</p>'
                ),
                $this->mc(
                    '<p>Jika kita tidak sengaja menjatuhkan botol minum teman, kata pertama yang sebaiknya kita ucapkan adalah ...</p>',
                    ['Bukan salahku', 'Maaf, aku tidak sengaja', 'Siapa suruh taruh di situ', 'Biar saja'],
                    1,
                    '<p>Mengakui kesalahan dan meminta maaf dengan sopan menunjukkan hati yang baik dan jujur.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua cara mengasihi ayah dan ibu di rumah setiap hari!</p>',
                    'Mendengarkan nasihat orang tua dengan patuh dan membantu pekerjaan rumah seperti merapikan mainan atau tempat tidur.',
                    [
                        ['keyword' => 'nasihat', 'weight' => 1],
                        ['keyword' => 'patuh', 'weight' => 1],
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'rumah', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kita mengasihi orang tua dengan cara menaati pesan mereka, berbicara sopan, dan ikut membantu di rumah.</p>'
                ),
                $this->essay(
                    '<p>Mengapa kita harus bersyukur kepada Tuhan atas tubuh yang kita miliki?</p>',
                    'Karena tubuh kita adalah ciptaan Tuhan yang baik sehingga kita bisa belajar, bermain, dan menolong orang lain.',
                    [
                        ['keyword' => 'ciptaan', 'weight' => 1],
                        ['keyword' => 'tuhan', 'weight' => 1],
                        ['keyword' => 'baik', 'weight' => 1],
                        ['keyword' => 'menolong', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Tubuh kita adalah pemberian Tuhan agar kita dapat hidup sehat, belajar, dan berbuat baik kepada sesama.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 2,
            slug: 'pak-kelas-2-syukur-doa-jujur',
            title: 'Bersyukur, Berdoa Setiap Hari, dan Bersikap Jujur',
            description: 'Latihan Pendidikan Agama Kristen Kelas 2 SD tentang rasa syukur, kebiasaan berdoa harian, dan sikap jujur.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Saat bangun tidur di pagi hari dengan tubuh yang sehat, anak Kristen sebaiknya ...</p>',
                    ['Langsung bermain tanpa berdoa', 'Mengucap syukur dan berdoa kepada Tuhan', 'Mengeluh karena harus pergi ke sekolah', 'Meminta hadiah kepada orang tua'],
                    1,
                    '<p>Berdoa di pagi hari adalah tanda kita berterima kasih kepada Tuhan atas istirahat malam dan hari yang baru.</p>'
                ),
                $this->mc(
                    '<p>Berdoa kepada Tuhan sebaiknya kita lakukan pada waktu ...</p>',
                    ['Saat hari Minggu di gereja saja', 'Hanya ketika ulangan terasa sulit', 'Setiap hari, baik saat senang maupun sedih', 'Hanya sebelum makan siang'],
                    2,
                    '<p>Doa adalah cara kita berbicara dengan Tuhan setiap hari dalam segala keadaan.</p>'
                ),
                $this->mc(
                    '<p>Dina menemukan uang lima ribu rupiah jatuh di dekat meja guru. Sikap jujur yang harus dilakukan Dina adalah ...</p>',
                    ['Mengambil uang itu untuk membeli jajan', 'Menyerahkan uang itu kepada guru agar dikembalikan ke pemiliknya', 'Memasukkannya ke dalam saku baju', 'Membiarkannya terinjak-injak di lantai'],
                    1,
                    '<p>Anak yang jujur tidak mengambil barang yang bukan miliknya dan berusaha mengembalikannya.</p>'
                ),
                $this->mc(
                    '<p>Saat mengerjakan ulangan di kelas, contoh perbuatan jujur adalah ...</p>',
                    ['Mengerjakan soal sendiri tanpa melihat buku catatan', 'Bertanya jawaban kepada teman sebangku', 'Menulis jawaban kecil di telapak tangan', 'Menunggu teman selesai lalu menyalinnya'],
                    0,
                    '<p>Mengerjakan ulangan dengan kemampuan sendiri melatih kejujuran dan rasa percaya diri.</p>'
                ),
                $this->mc(
                    '<p>Jika hujan turun lebat sehingga kita tidak jadi bermain sepeda di luar rumah, sikap bersyukur yang benar adalah ...</p>',
                    ['Marah-marah sepanjang hari', 'Tetap bersukacita dan bermain di dalam rumah bersama keluarga', 'Menyalahkan adik di rumah', 'Menangis keras agar hujan berhenti'],
                    1,
                    '<p>Hati yang bersyukur tetap tenang dan melihat kebaikan Tuhan meski rencana kita berubah.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan dua waktu dalam sehari ketika kamu biasa berdoa kepada Tuhan!</p>',
                    'Saya berdoa sebelum tidur di malam hari dan sebelum makan atau sebelum mulai belajar di sekolah.',
                    [
                        ['keyword' => 'tidur', 'weight' => 1],
                        ['keyword' => 'makan', 'weight' => 1],
                        ['keyword' => 'belajar', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Kita bisa berdoa saat bangun tidur, sebelum makan, sebelum belajar, dan sebelum tidur malam.</p>'
                ),
                $this->essay(
                    '<p>Apa akibat baik jika kita selalu berkata jujur kepada orang tua dan guru?</p>',
                    'Orang tua dan guru akan percaya kepada kita, hati menjadi tenang, dan Tuhan senang melihat perbuatan kita.',
                    [
                        ['keyword' => 'percaya', 'weight' => 1],
                        ['keyword' => 'tenang', 'weight' => 1],
                        ['keyword' => 'tuhan', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Kejujuran membuat kita dipercaya banyak orang, memberi ketenangan hati, dan menyenangkan hati Tuhan.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 4,
            slug: 'pak-kelas-4-peduli-sesama-alam',
            title: 'Hidup Rukun, Tolong-Menolong, dan Merawat Alam Ciptaan Tuhan',
            description: 'Latihan Pendidikan Agama Kristen Kelas 4 SD tentang kerukunan, kepedulian terhadap sesama, dan tanggung jawab merawat alam.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Di lingkungan rumah kita tinggal tetangga dengan suku dan agama yang berbeda-beda. Cara menjaga hidup rukun yang sesuai ajaran Kristen adalah ...</p>',
                    ['Hanya mau bermain dengan teman satu gereja', 'Saling menyapa, menghormati, dan ikut kerja bakti bersama', 'Menghindari tetangga yang berbeda bahasa daerah', 'Berbicara keras saat tetangga sedang beribadah'],
                    1,
                    '<p>Kasih Tuhan nyata saat kita menghormati perbedaan dan bekerja sama menjaga kedamaian lingkungan.</p>'
                ),
                $this->mc(
                    '<p>Dalam Kitab Kejadian 2:15, Tuhan menempatkan manusia di Taman Eden dengan tugas untuk ...</p>',
                    ['Mengambil seluruh hasil hutan tanpa menanam lagi', 'Mengusahakan dan memelihara alam ciptaan Tuhan', 'Menguasai alam sesuka hati sendiri', 'Membiarkan tanaman layu tanpa disiram'],
                    1,
                    '<p>Tuhan memercayakan bumi kepada manusia untuk dirawat dan dijaga kelestariannya.</p>'
                ),
                $this->mc(
                    '<p>Beni melihat temannya terpeleset di halaman sekolah hingga buku-bukunya berjatuhan. Tindakan menolong yang tepat adalah ...</p>',
                    ['Segera membantu teman berdiri dan memungut bukunya', 'Tertawa dulu baru memanggil guru', 'Melewatinya karena sedang terburu-buru ke kantin', 'Merekam kejadian itu memakai ponsel'],
                    0,
                    '<p>Menolong sesama dengan cepat dan tulus menunjukkan kasih Kristus dalam tindakan nyata.</p>'
                ),
                $this->mc(
                    '<p>Salah satu contoh perbuatan siswa kelas 4 SD dalam merawat alam ciptaan Tuhan di sekolah adalah ...</p>',
                    ['Membuang bungkus makanan di pot bunga', 'Menyiram tanaman kelas dan membuang sampah pada tempatnya', 'Memetik bunga di taman sekolah untuk mainan', 'Membiarkan lampu kelas menyala saat siang terik'],
                    1,
                    '<p>Menyiram tanaman dan menjaga kebersihan kelas adalah langkah sederhana menjaga kelestarian alam.</p>'
                ),
                $this->mc(
                    '<p>Saat berdiskusi dalam tugas kelompok, dua orang temanmu berbeda pendapat. Sikap yang menjaga kerukunan kelompok adalah ...</p>',
                    ['Memaksa teman mengikuti pendapat kita saja', 'Mendengarkan kedua pendapat lalu mencari jalan tengah bersama', 'Keluar dari kelompok dan bekerja sendiri', 'Mengejek pendapat teman yang kurang tepat'],
                    1,
                    '<p>Mau mendengar pendapat orang lain dan berdiskusi dengan tenang membantu kelompok tetap rukun.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua cara sederhana merawat air dan tanaman di rumah sebagai bentuk syukur atas ciptaan Tuhan!</p>',
                    'Menutup keran air setelah dipakai agar tidak boros dan menyiram tanaman di halaman secara teratur.',
                    [
                        ['keyword' => 'keran', 'weight' => 1],
                        ['keyword' => 'boros', 'weight' => 1],
                        ['keyword' => 'menyiram', 'weight' => 1],
                        ['keyword' => 'tanaman', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Menghemat air bersih dan rajin merawat tanaman menjaga alam tetap sehat bagi semua makhluk hidup.</p>'
                ),
                $this->essay(
                    '<p>Mengapa kita perlu menolong teman tanpa memilih-milih suku atau agama?</p>',
                    'Karena semua manusia adalah ciptaan Tuhan yang sama-sama dikasihi-Nya, sehingga kita harus mengasihi sesama dengan tulus.',
                    [
                        ['keyword' => 'ciptaan', 'weight' => 1],
                        ['keyword' => 'tuhan', 'weight' => 1],
                        ['keyword' => 'mengasihi', 'weight' => 1],
                        ['keyword' => 'tulus', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Setiap manusia berharga di mata Tuhan, jadi pertolongan harus diberikan kepada siapa saja yang membutuhkan.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 5,
            slug: 'pak-kelas-5-mengampuni-melayani',
            title: 'Mengampuni Sesama, Rendah Hati, dan Melayani dengan Sukacita',
            description: 'Latihan Pendidikan Agama Kristen Kelas 5 SD tentang pengampunan, kerendahan hati, dan pelayanan yang tulus.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam Kitab Kejadian, Yusuf dijual oleh saudara-saudaranya ke Mesir. Ketika menjadi penguasa di Mesir dan bertemu mereka lagi, sikap Yusuf adalah ...</p>',
                    ['Memenjarakan mereka selamanya', 'Mengampuni mereka dan mencukupi kebutuhan keluarganya', 'Mengusir mereka pulang tanpa makanan', 'Membalas perbuatan jahat mereka dengan hukuman berat'],
                    1,
                    '<p>Yusuf memilih mengampuni saudara-saudaranya karena percaya Tuhan mengubah rencana buruk menjadi kebaikan.</p>'
                ),
                $this->mc(
                    '<p>Tuhan Yesus memberi teladan kerendahan hati sebelum Perjamuan Terakhir dengan cara ...</p>',
                    ['Duduk di kursi paling tinggi dan dilayani murid', 'Membasuh kaki murid-murid-Nya', 'Meminta murid memuji kehebatan-Nya', 'Menegur murid karena tidak membawa hadiah'],
                    1,
                    '<p>Dengan membasuh kaki para murid (Yohanes 13:1-17), Tuhan Yesus mengajarkan bahwa pemimpin sejati mau melayani dengan rendah hati.</p>'
                ),
                $this->mc(
                    '<p>Contoh sikap melayani dengan sukacita di lingkungan sekolah adalah ...</p>',
                    ['Menjalankan tugas piket kelas hanya jika dilihat guru', 'Membantu membersihkan kelas dan menolong teman belajar dengan senang hati', 'Meminta imbalan uang setelah membantu teman', 'Menolak tugas kelompok yang dianggap kotor'],
                    1,
                    '<p>Melayani dengan sukacita dilakukan dengan ikhlas tanpa mengharap pujian atau bayaran.</p>'
                ),
                $this->mc(
                    '<p>Mengapa menyimpan rasa dendam terhadap teman justru merugikan diri kita sendiri?</p>',
                    ['Karena dendam membuat hati gelisah, mudah marah, dan merusak pertemanan', 'Karena dendam membuat nilai rapor langsung turun', 'Karena teman lain pasti ikut menjauhi guru', 'Karena dendam hanya terjadi pada orang dewasa'],
                    0,
                    '<p>Hati yang penuh dendam tidak merasakan damai sejahtera, sedangkan mengampuni membebaskan hati kita.</p>'
                ),
                $this->mc(
                    '<p>Saat kamu meraih juara lomba menggambar di sekolah, sikap rendah hati yang tepat adalah ...</p>',
                    ['Mengatakan bahwa teman lain tidak berbakat', 'Mengucap syukur kepada Tuhan dan tetap menghargai karya teman', 'Memamerkan piala di depan teman yang kalah', 'Berhenti berlatih karena merasa sudah paling hebat'],
                    1,
                    '<p>Orang yang rendah hati bersyukur atas prestasi yang diraih sambil tetap menghormati orang lain.</p>'
                ),
                $this->essay(
                    '<p>Apa teladan kerendahan hati yang diajarkan Tuhan Yesus saat membasuh kaki murid-murid-Nya?</p>',
                    'Yesus mengajarkan agar kita tidak sombong, mau merendahkan hati, dan saling melayani sesama dengan kasih.',
                    [
                        ['keyword' => 'sombong', 'weight' => 1],
                        ['keyword' => 'melayani', 'weight' => 1],
                        ['keyword' => 'kasih', 'weight' => 1],
                        ['keyword' => 'sesama', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Membasuh kaki adalah pekerjaan pelayan pada masa itu, sehingga tindakan Yesus menjadi teladan kasih yang rendah hati.</p>'
                ),
                $this->essay(
                    '<p>Ceritakan secara singkat langkah yang dapat kamu lakukan ketika ada teman yang menyakiti perasaanmu!</p>',
                    'Saya berusaha menenangkan hati, berdoa meminta kekuatan Tuhan, berbicara baik-baik dengan teman itu, dan mau mengampuni kesalahannya.',
                    [
                        ['keyword' => 'berdoa', 'weight' => 1],
                        ['keyword' => 'tuhan', 'weight' => 1],
                        ['keyword' => 'mengampuni', 'weight' => 1],
                        ['keyword' => 'baik', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Mengampuni dimulai dari kemauan menenangkan diri, berdoa, dan memulihkan hubungan dengan baik.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pak',
            gradeNumber: 8,
            slug: 'pak-kelas-8-iman-pengharapan-remaja',
            title: 'Iman, Pengharapan, Kasih, dan Tanggung Jawab Remaja Kristen',
            description: 'Latihan Pendidikan Agama Kristen Kelas 8 SMP tentang makna iman, pengharapan, kasih, dan tanggung jawab remaja dalam pergaulan maupun ruang digital.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam surat Ibrani 11:1, <strong>iman</strong> dijelaskan sebagai dasar dari segala sesuatu yang kita harapkan dan bukti dari ...</p>',
                    ['Harta kekayaan yang terlihat di dunia', 'Segala sesuatu yang tidak kita lihat', 'Keberhasilan tanpa perlu berusaha', 'Pujian dari banyak teman'],
                    1,
                    '<p>Iman adalah keyakinan teguh kepada janji dan penyertaan Allah meskipun hasilnya belum tampak secara kasatmata.</p>'
                ),
                $this->mc(
                    '<p>Menurut 1 Korintus 13:13, dari tiga hal yang tinggal tetap yaitu iman, pengharapan, dan kasih, yang paling besar di antaranya adalah ...</p>',
                    ['Iman', 'Pengharapan', 'Kasih', 'Pengetahuan'],
                    2,
                    '<p>Rasul Paulus menegaskan bahwa di antara iman, pengharapan, dan kasih, yang paling besar adalah <strong>kasih</strong>.</p>'
                ),
                $this->mc(
                    '<p>Seorang siswa kelas 8 menghadapi kegagalan saat seleksi lomba sains. Sikap yang mencerminkan <strong>pengharapan Kristen</strong> adalah ...</p>',
                    ['Menyerah dan berhenti belajar karena merasa tidak mampu', 'Tetap berdoa, mengevaluasi kekurangan, dan terus berlatih untuk kesempatan berikutnya', 'Menyalahkan panitia lomba tanpa bukti', 'Mengejek teman yang berhasil lolos seleksi'],
                    1,
                    '<p>Pengharapan Kristen bukan berarti diam saja, tetapi keyakinan kepada Tuhan yang mendorong kita bangkit dan berusaha lebih baik.</p>'
                ),
                $this->mc(
                    '<p>Dalam pergaulan remaja, teman dekat mengajakmu membolos sekolah untuk bermain gim di warnet. Tanggung jawab remaja Kristen yang tepat adalah ...</p>',
                    ['Ikut membolos agar tidak dianggap penakut', 'Menolak ajakan tersebut dengan tegas namun sopan dan tetap masuk kelas', 'Berbohong kepada guru bahwa temanmu sedang sakit', 'Ikut sebentar lalu pulang lebih awal'],
                    1,
                    '<p>Remaja Kristen bertanggung jawab menjaga integritas diri dan berani menolak tekanan teman sebaya yang salah.</p>'
                ),
                $this->mc(
                    '<p>Bentuk penerapan kasih dan tanggung jawab remaja di media sosial adalah ...</p>',
                    ['Membagikan kabar yang belum jelas kebenarannya', 'Menjaga sopan santun, memeriksa kebenaran informasi, dan tidak merundung orang lain', 'Membuat akun anonim untuk mengkritik teman dengan kata kasar', 'Mengunggah masalah pribadi teman tanpa izin'],
                    1,
                    '<p>Kasih dalam ruang digital berarti menghargai martabat orang lain, berkata benar, dan menjauhi perundungan siber.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan hubungan antara iman, pengharapan, dan kasih dalam kehidupan seorang pelajar Kristen!</p>',
                    'Iman membuat pelajar percaya kepada penyertaan Tuhan, pengharapan memberi semangat saat menghadapi kesulitan belajar, dan kasih mendorong pelajar peduli serta berbuat baik kepada sesama.',
                    [
                        ['keyword' => 'iman', 'weight' => 1],
                        ['keyword' => 'pengharapan', 'weight' => 1],
                        ['keyword' => 'kasih', 'weight' => 1],
                        ['keyword' => 'sesama', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Ketiganya saling berkaitan: iman menjadi pegangan hidup, pengharapan menjaga ketekunan, dan kasih terwujud dalam perbuatan nyata.</p>'
                ),
                $this->essay(
                    '<p>Bagaimana cara bijak menghadapi ajakan teman sebaya yang bertentangan dengan nilai iman dan aturan sekolah?</p>',
                    'Tetap teguh pada nilai kebenaran, berani menolak dengan cara yang sopan tanpa menghina teman, serta memilih pergaulan yang membangun hal positif.',
                    [
                        ['keyword' => 'menolak', 'weight' => 1],
                        ['keyword' => 'sopan', 'weight' => 1],
                        ['keyword' => 'kebenaran', 'weight' => 1],
                        ['keyword' => 'positif', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Remaja perlu ketegasan prinsip sekaligus sikap santun agar tetap menjaga kebenaran tanpa memicu permusuhan.</p>'
                ),
            ]
        );
    }

    private function seedKatolik(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 1,
            slug: 'pendidikan-agama-katolik-kelas-1-aku-dikasihi',
            title: 'Aku Pribadi Unik yang Dikasihi Tuhan dan Keluarga',
            description: 'Latihan Pendidikan Agama Katolik Kelas 1 SD tentang keunikan diri ciptaan Tuhan, kasih keluarga, dan doa Tanda Salib.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Setiap anak memiliki wajah, suara, dan kesukaan yang berbeda. Hal itu menunjukkan bahwa kita diciptakan Tuhan sebagai pribadi yang ...</p>',
                    ['Sama persis semua', 'Unik dan istimewa', 'Tidak perlu berteman', 'Boleh mengejek teman'],
                    1,
                    '<p>Tuhan menciptakan setiap manusia unik dan berharga, sehingga kita perlu bersyukur atas diri sendiri.</p>'
                ),
                $this->mc(
                    '<p>Doa pembuka dan penutup yang biasa dilakukan umat Katolik dengan menyentuh dahi, dada, serta bahu kiri dan kanan disebut ...</p>',
                    ['Tanda Salib', 'Doa Makan', 'Lagu Pujian', 'Salam Damai'],
                    0,
                    '<p>Umat Katolik mengawali dan menutup doa dengan <strong>Tanda Salib</strong> sambil mengucap "Dalam nama Bapa, dan Putra, dan Roh Kudus."</p>'
                ),
                $this->mc(
                    '<p>Orang yang merawat, membesarkan, dan menyayangi kita di rumah adalah ...</p>',
                    ['Ayah dan ibu', 'Penjaga toko', 'Supir bus sekolah', 'Orang asing di jalan'],
                    0,
                    '<p>Tuhan mengasihi kita melalui ayah dan ibu yang menjaga serta mendidik kita setiap hari.</p>'
                ),
                $this->mc(
                    '<p>Ketika melihat teman di kelas memiliki rambut keriting sedangkan rambut kita lurus, sikap yang benar adalah ...</p>',
                    ['Menertawakan rambut teman', 'Tetap berteman baik dan menghargai perbedaan', 'Memilih teman yang rambutnya sama saja', 'Memberi nama ejekan'],
                    1,
                    '<p>Tuhan mengasihi semua anak dengan ciri fisik yang berbeda-beda, jadi kita harus saling menghargai.</p>'
                ),
                $this->mc(
                    '<p>Setelah ayah atau ibu membantu menyiapkan sarapan pagi sebelum sekolah, kata yang baik untuk diucapkan adalah ...</p>',
                    ['Cepat sedikit', 'Terima kasih', 'Aku tidak suka', 'Terserah saja'],
                    1,
                    '<p>Mengucapkan terima kasih menunjukkan rasa hormat dan kasih kepada orang tua.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan bunyi kalimat doa saat membuat Tanda Salib dalam Gereja Katolik!</p>',
                    'Dalam nama Bapa, dan Putra, dan Roh Kudus. Amin.',
                    [
                        ['keyword' => 'bapa', 'weight' => 1],
                        ['keyword' => 'putra', 'weight' => 1],
                        ['keyword' => 'roh kudus', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Kalimat Tanda Salib menyebut nama Allah Tritunggal: Bapa, Putra, dan Roh Kudus.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua bukti bahwa ayah dan ibu mengasihi kamu di rumah!</p>',
                    'Ayah dan ibu menyiapkan makanan sehat, merawat saat saya sakit, serta menemani saya belajar di rumah.',
                    [
                        ['keyword' => 'makanan', 'weight' => 1],
                        ['keyword' => 'merawat', 'weight' => 1],
                        ['keyword' => 'belajar', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Perhatian orang tua saat memberi makan, merawat ketika sakit, dan membimbing belajar adalah tanda kasih mereka.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 2,
            slug: 'pendidikan-agama-katolik-kelas-2-keluarga-rukun',
            title: 'Hidup Rukun dalam Keluarga, Sekolah, dan Doa Bapa Kami',
            description: 'Latihan Pendidikan Agama Katolik Kelas 2 SD tentang kerukunan di rumah dan sekolah serta pemahaman dasar Doa Bapa Kami.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam Doa Bapa Kami yang diajarkan Tuhan Yesus, kita memanggil Allah sebagai ...</p>',
                    ['Raja yang jauh', 'Bapa di surga', 'Hakim yang marah', 'Guru di sekolah'],
                    1,
                    '<p>Yesus mengajarkan kita memanggil Allah sebagai Bapa yang penuh kasih dan dekat dengan anak-anak-Nya.</p>'
                ),
                $this->mc(
                    '<p>Kalimat dalam Doa Bapa Kami yang berisi permohonan agar Tuhan mengampuni kesalahan kita berbunyi ...</p>',
                    ['Jadilah kehendak-Mu di atas bumi', 'Ampunilah kesalahan kami seperti kami pun mengampuni yang bersalah kepada kami', 'Datanglah kerajaan-Mu', 'Dimuliakanlah nama-Mu'],
                    1,
                    '<p>Dalam Doa Bapa Kami, kita memohon pengampunan Tuhan sekaligus belajar mengampuni orang lain.</p>'
                ),
                $this->mc(
                    '<p>Adikmu tidak sengaja mencoret buku gambarmu di rumah. Supaya keluarga tetap rukun, sikap yang baik adalah ...</p>',
                    ['Memukul tangan adik sampai menangis', 'Memaafkan adik dan menasihatinya dengan lembut', 'Merobek buku gambar adik sebagai balasan', 'Mengadu sambil berteriak marah'],
                    1,
                    '<p>Hidup rukun di rumah terwujud saat kakak dan adik saling memaafkan dan berbicara lembut.</p>'
                ),
                $this->mc(
                    '<p>Ketika guru sedang menjelaskan pelajaran di depan kelas, sikap siswa yang sopan dan rukun adalah ...</p>',
                    ['Mengobrol keras dengan teman sebelah', 'Mendengarkan dengan tenang dan memperhatikan guru', 'Berjalan keliling kelas tanpa izin', 'Bermain kertas di bawah meja'],
                    1,
                    '<p>Mendengarkan guru dengan tenang menunjukkan rasa hormat dan menjaga suasana belajar yang rukun.</p>'
                ),
                $this->mc(
                    '<p>Pada hari Minggu, umat Katolik bersama keluarga berkumpul di gereja untuk mengikuti perayaan ...</p>',
                    ['Ulang tahun sekolah', 'Misa atau Ekaristi', 'Pertandingan olahraga', 'Rapat kelas'],
                    1,
                    '<p>Keluarga Katolik berkumpul di gereja pada hari Minggu untuk berdoa dan mengikuti Perayaan Ekaristi bersama.</p>'
                ),
                $this->essay(
                    '<p>Mengapa dalam Doa Bapa Kami kita diajak untuk mau mengampuni orang yang bersalah kepada kita?</p>',
                    'Karena Tuhan selalu mengampuni kesalahan kita, sehingga kita juga harus rukun dan mau memaafkan saudara atau teman yang bersalah.',
                    [
                        ['keyword' => 'tuhan', 'weight' => 1],
                        ['keyword' => 'mengampuni', 'weight' => 1],
                        ['keyword' => 'rukun', 'weight' => 1],
                        ['keyword' => 'memaafkan', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Mengampuni sesama adalah bukti bahwa kita sungguh menghayati doa yang diajarkan Tuhan Yesus.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua contoh perbuatan rukun bersama teman di sekolah!</p>',
                    'Bermain bersama tanpa membeda-bedakan teman saat istirahat dan bekerja sama membersihkan kelas saat piket.',
                    [
                        ['keyword' => 'bermain', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                        ['keyword' => 'bekerja sama', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Kerukunan di sekolah tampak saat siswa bermain bersama, saling berbagi, dan kompak menjaga kebersihan kelas.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 4,
            slug: 'pendidikan-agama-katolik-kelas-4-sepuluh-perintah',
            title: 'Sepuluh Perintah Allah dan Kisah Para Nabi',
            description: 'Latihan Pendidikan Agama Katolik Kelas 4 SD tentang Sepuluh Perintah Allah yang diterima Nabi Musa dan keteladanan para nabi.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Nabi yang dipilih Tuhan untuk memimpin bangsa Israel keluar dari perbudakan di Mesir dan menerima dua loh batu Sepuluh Perintah Allah adalah ...</p>',
                    ['Nabi Daud', 'Nabi Musa', 'Nabi Yunus', 'Nabi Nuh'],
                    1,
                    '<p>Tuhan memanggil <strong>Nabi Musa</strong> untuk membebaskan bangsa Israel dan menerima Sepuluh Perintah Allah di Gunung Sinai.</p>'
                ),
                $this->mc(
                    '<p>Gunung tempat Nabi Musa menerima Sepuluh Perintah Allah bernama Gunung ...</p>',
                    ['Sinai', 'Tabor', 'Zaitun', 'Karmel'],
                    0,
                    '<p>Perjanjian antara Allah dan bangsa Israel diikat di <strong>Gunung Sinai</strong> lewat pemberian Sepuluh Perintah Allah.</p>'
                ),
                $this->mc(
                    '<p>Perintah pertama sampai ketiga dalam Sepuluh Perintah Allah mengajarkan kewajiban manusia untuk mengasihi dan menghormati ...</p>',
                    ['Harta benda dunia', 'Allah', 'Raja di negeri lain', 'Diri sendiri saja'],
                    1,
                    '<p>Tiga perintah pertama mengatur hubungan kasih dan kesetiaan manusia kepada Allah, sedangkan perintah keempat hingga kesepuluh mengatur hubungan dengan sesama.</p>'
                ),
                $this->mc(
                    '<p>Dalam Sepuluh Perintah Allah, perintah kedelapan berbunyi "Jangan bersaksi dusta tentang sesamamu." Contoh ketaatan anak terhadap perintah ini adalah ...</p>',
                    ['Menuduh teman mengambil penghapus padahal tidak tahu', 'Berkata jujur dan tidak menyebarkan gosip atau fitnah tentang teman', 'Berbohong kepada orang tua agar tidak dimarahi', 'Menyalin tugas milik teman sekelas'],
                    1,
                    '<p>Perintah kedelapan melarang kebohongan dan fitnah, serta mengajak kita membela kebenaran.</p>'
                ),
                $this->mc(
                    '<p>Tugas utama para nabi seperti Elia, Amos, dan Yesaya dalam Perjanjian Lama adalah ...</p>',
                    ['Mengumpulkan pajak untuk istana', 'Menyampaikan sabda Allah dan mengajak umat bertobat serta berlaku adil', 'Membangun benteng perang bagi raja', 'Mencari kekayaan pribadi di kota'],
                    1,
                    '<p>Para nabi adalah utusan Allah yang mengingatkan umat agar setia kepada Tuhan dan adil terhadap orang kecil.</p>'
                ),
                $this->essay(
                    '<p>Apa perbedaan pokok antara perintah ke-1 sampai ke-3 dengan perintah ke-4 sampai ke-10 dalam Sepuluh Perintah Allah?</p>',
                    'Perintah ke-1 sampai ke-3 mengatur kasih dan penghormatan kepada Allah, sedangkan perintah ke-4 sampai ke-10 mengatur cara mengasihi dan menghormati sesama manusia.',
                    [
                        ['keyword' => 'allah', 'weight' => 1],
                        ['keyword' => 'sesama', 'weight' => 1],
                        ['keyword' => 'mengasihi', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Seluruh Sepuluh Perintah Allah dirangkum oleh Yesus menjadi hukum kasih kepada Allah dan kasih kepada sesama.</p>'
                ),
                $this->essay(
                    '<p>Berikan dua contoh perilaku siswa kelas 4 yang sesuai dengan perintah ketujuh ("Jangan mencuri") di sekolah!</p>',
                    'Tidak mengambil alat tulis atau uang milik teman tanpa izin, serta mengembalikan barang pinjaman seperti buku perpustakaan tepat waktu.',
                    [
                        ['keyword' => 'mengambil', 'weight' => 1],
                        ['keyword' => 'izin', 'weight' => 1],
                        ['keyword' => 'mengembalikan', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Menghormati barang milik orang lain dan menjaga barang pinjaman merupakan bentuk nyata ketaatan pada perintah ketujuh.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 5,
            slug: 'pendidikan-agama-katolik-kelas-5-yesus-teladan',
            title: 'Yesus Mewartakan Kerajaan Allah dan Sakramen Ekaristi',
            description: 'Latihan Pendidikan Agama Katolik Kelas 5 SD tentang pewartaan Kerajaan Allah oleh Yesus melalui sabda serta perbuatan kasih dan makna Sakramen Ekaristi.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Kerajaan Allah yang diwartakan Tuhan Yesus dalam Injil berarti keadaan ketika ...</p>',
                    ['Satu negara menguasai negara lain dengan perang', 'Allah meraja dalam hati manusia sehingga terwujud kasih, damai, dan keadilan', 'Orang kaya hidup terpisah dari orang miskin', 'Semua orang mendapat istana megah'],
                    1,
                    '<p>Kerajaan Allah hadir di mana pun manusia hidup dalam kasih, pengampunan, keadilan, dan damai sesuai kehendak Bapa.</p>'
                ),
                $this->mc(
                    '<p>Tuhan Yesus sering memakai cerita sederhana dari kehidupan sehari-hari, seperti kisah Penabur dan Anak yang Hilang, untuk mewartakan Kerajaan Allah. Cerita tersebut disebut ...</p>',
                    ['Dongeng pengantar tidur', 'Perumpamaan', 'Berita harian', 'Undang-undang kerajaan'],
                    1,
                    '<p>Yesus mengajar dengan <strong>perumpamaan</strong> agar pesan tentang Kerajaan Allah mudah dipahami oleh masyarakat sederhana.</p>'
                ),
                $this->mc(
                    '<p>Peristiwa ketika Tuhan Yesus menggandakan lima roti dan dua ikan untuk memberi makan lima ribu orang menunjukkan bahwa Kerajaan Allah membawa ...</p>',
                    ['Kepedulian dan kecukupan bagi sesama yang lapar', 'Persaingan memperebutkan makanan', 'Kesombongan di depan orang banyak', 'Ketakutan para murid'],
                    0,
                    '<p>Mukjizat penggandaan roti mengajarkan semangat berbagi dan belas kasih Yesus kepada rakyat yang kelaparan.</p>'
                ),
                $this->mc(
                    '<p>Sakramen Ekaristi pertama kali ditetapkan oleh Tuhan Yesus bersama para rasul pada peristiwa ...</p>',
                    ['Kelahiran di Betlehem', 'Pembaptisan di Sungai Yordan', 'Perjamuan Malam Terakhir', 'Kenaikan ke surga'],
                    2,
                    '<p>Pada <strong>Perjamuan Malam Terakhir</strong>, Yesus mengambil roti dan piala anggur lalu bersabda, "Perbuatlah ini menjadi kenangan akan Daku."</p>'
                ),
                $this->mc(
                    '<p>Dalam Perayaan Ekaristi (Misa), roti dan anggur yang dikonsekrasikan oleh imam menjadi tanda kehadiran ...</p>',
                    ['Tubuh dan Darah Kristus', 'Makanan pesta biasa', 'Hadiah untuk anak berprestasi', 'Simbol sejarah bangsa Israel saja'],
                    0,
                    '<p>Umat Katolik mengimani roti dan anggur dalam Ekaristi sungguh menjadi Tubuh dan Darah Kristus yang menguatkan iman.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan makna Sakramen Ekaristi bagi kehidupan iman umat Katolik!</p>',
                    'Sakramen Ekaristi adalah perayaan syukur yang mengenangkan wafat dan kebangkitan Yesus Kristus, tempat umat menerima Tubuh dan Darah-Nya sebagai kekuatan iman.',
                    [
                        ['keyword' => 'syukur', 'weight' => 1],
                        ['keyword' => 'wafat', 'weight' => 1],
                        ['keyword' => 'kebangkitan', 'weight' => 1],
                        ['keyword' => 'yesus', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Ekaristi merupakan sumber dan puncak hidup Kristiani yang mempersatukan umat dengan Kristus dan sesama.</p>'
                ),
                $this->essay(
                    '<p>Berikan dua cara siswa kelas 5 menghadirkan semangat Kerajaan Allah di lingkungan kelas!</p>',
                    'Berani berdamai serta memaafkan teman yang berselisih dan berbagi bekal atau membantu teman yang kesulitan belajar.',
                    [
                        ['keyword' => 'memaafkan', 'weight' => 1],
                        ['keyword' => 'berbagi', 'weight' => 1],
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kerajaan Allah tampak nyata ketika kita membawa damai, pengampunan, dan kepedulian kepada teman di sekitar kita.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-katolik',
            gradeNumber: 8,
            slug: 'pendidikan-agama-katolik-kelas-8-gereja-sakramen-remaja',
            title: 'Gereja sebagai Sakramen Keselamatan dan Panggilan Hidup',
            description: 'Latihan Pendidikan Agama Katolik Kelas 8 SMP tentang hakikat Gereja sebagai sakramen keselamatan, kehidupan sakramental, dan panggilan hidup remaja.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Konsili Vatikan II, Gereja disebut sebagai <strong>Sakramen Keselamatan</strong> bagi dunia. Arti pernyataan ini adalah Gereja hadir sebagai ...</p>',
                    ['Gedung ibadah yang tertutup bagi warga sekitar', 'Tanda dan sarana persatuan manusia dengan Allah serta sesama', 'Organisasi pencari keuntungan ekonomi', 'Kelompok yang hanya mengurus upacara adat'],
                    1,
                    '<p>Gereja menjadi tanda nyata kasih Allah yang menyelamatkan dan mempersatukan seluruh umat manusia melalui kesaksian dan pelayanan.</p>'
                ),
                $this->mc(
                    '<p>Dalam Gereja Katolik, sakramen yang diberikan kepada umat yang sedang sakit keras atau lanjut usia untuk menguatkan iman serta memberi penghiburan rohani disebut Sakramen ...</p>',
                    ['Baptis', 'Pengurapan Orang Sakit', 'Krisma', 'Perkawinan'],
                    1,
                    '<p><strong>Sakramen Pengurapan Orang Sakit</strong> bersama Sakramen Tobat termasuk dalam kelompok Sakramen Penyembuhan.</p>'
                ),
                $this->mc(
                    '<p>Dua sakramen yang disebut sebagai <strong>Sakramen Panggilan</strong> (pengabdian bagi persekutuan) dalam Gereja Katolik adalah ...</p>',
                    ['Baptis dan Ekaristi', 'Tobat dan Pengurapan Orang Sakit', 'Imamat dan Perkawinan', 'Krisma dan Tobat'],
                    2,
                    '<p>Sakramen Imamat menguduskan pelayan tertahbis (diakon, imam, uskup), sedangkan Sakramen Perkawinan menguduskan panggilan hidup berkeluarga.</p>'
                ),
                $this->mc(
                    '<p>Keterlibatan aktif remaja Katolik di paroki atau lingkungan, misalnya menjadi putra-putri altar, lektor, atau anggota Orang Muda Katolik, merupakan wujud ...</p>',
                    ['Paksaan dari orang tua', 'Menghayati panggilan hidup menggereja sesuai talenta diri', 'Cara menghindari tugas rumah', 'Persaingan mencari pujian teman'],
                    1,
                    '<p>Melibatkan diri dalam pelayanan gereja melatih remaja bertanggung jawab mengembangkan talenta demi kebaikan komunitas.</p>'
                ),
                $this->mc(
                    '<p>Bagaimana seorang remaja SMP menghayati panggilan hidupnya di tengah keluarga dan sekolah sebelum memilih jalan hidup dewasa?</p>',
                    ['Menunggu dewasa dulu baru berbuat baik', 'Belajar tekun, jujur, menghormati orang tua, dan peduli terhadap teman', 'Mengabaikan pelajaran karena sudah aktif di gereja', 'Menarik diri dari pergaulan sekolah'],
                    1,
                    '<p>Panggilan hidup di masa remaja dijalani lewat kesetiaan pada tugas belajar, tanggung jawab di rumah, dan kasih kepada sesama.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan mengapa Gereja disebut sebagai Sakramen Keselamatan dan bagaimana umat mewujudkannya dalam masyarakat!</p>',
                    'Gereja disebut Sakramen Keselamatan karena menjadi tanda dan sarana kehadiran kasih Allah di dunia. Umat mewujudkannya lewat pelayanan kasih, kejujuran, toleransi, dan kepedulian kepada orang yang menderita.',
                    [
                        ['keyword' => 'tanda', 'weight' => 1],
                        ['keyword' => 'kasih', 'weight' => 1],
                        ['keyword' => 'pelayanan', 'weight' => 1],
                        ['keyword' => 'peduli', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Gereja bukan sekadar bangunan fisik, tetapi seluruh umat beriman yang menghadirkan kasih dan damai Kristus di tengah masyarakat.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua bentuk keterlibatan konkret yang dapat dilakukan remaja kelas 8 di gereja atau lingkungan tempat tinggalnya!</p>',
                    'Aktif melayani di paroki sebagai misdinar atau anggota paduan suara remaja, serta ikut kerja bakti dan aksi sosial membantu warga yang membutuhkan.',
                    [
                        ['keyword' => 'paroki', 'weight' => 1],
                        ['keyword' => 'melayani', 'weight' => 1],
                        ['keyword' => 'sosial', 'weight' => 1],
                        ['keyword' => 'membantu', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Remaja Katolik dipanggil memberi kontribusi nyata baik dalam liturgi gereja maupun solidaritas sosial di masyarakat.</p>'
                ),
            ]
        );
    }
}
