<?php

namespace Database\Seeders\BankSoal;

use App\Enums\QuestionType;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class HinduBuddhaFillSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedHindu();
        $this->seedBuddha();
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

    private function seedHindu(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 1,
            slug: 'pendidikan-agama-hindu-kelas-1-ciptaan-sang-hyang-widhi',
            title: 'Mengenal Ciptaan Sang Hyang Widhi Wasa',
            description: 'Latihan Pendidikan Agama Hindu Kelas 1 SD tentang makhluk ciptaan Sang Hyang Widhi, perbedaan dengan benda buatan manusia, dan doa syukur.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Semua makhluk hidup dan alam semesta ini adalah ciptaan dari ...</p>',
                    ['Manusia', 'Ida Sang Hyang Widhi Wasa', 'Tukang kayu', 'Hewan laut'],
                    1,
                    '<p>Umat Hindu meyakini bahwa seluruh makhluk hidup dan alam semesta diciptakan oleh <strong>Ida Sang Hyang Widhi Wasa</strong>.</p>'
                ),
                $this->mc(
                    '<p>Di bawah ini yang termasuk ciptaan Sang Hyang Widhi Wasa adalah ...</p>',
                    ['Meja belajar dan kursi', 'Sepeda dan tas sekolah', 'Pohon mangga dan burung merpati', 'Buku tulis dan penggaris'],
                    2,
                    '<p><strong>Pohon mangga dan burung merpati</strong> adalah makhluk hidup ciptaan Tuhan, sedangkan meja, sepeda, dan buku adalah benda buatan manusia.</p>'
                ),
                $this->mc(
                    '<p>Benda berikut yang dibuat oleh tangan manusia adalah ...</p>',
                    ['Matahari', 'Gunung', 'Rumah', 'Sungai'],
                    2,
                    '<p><strong>Rumah</strong> dibuat oleh manusia untuk tempat tinggal, sedangkan matahari, gunung, dan sungai adalah ciptaan Sang Hyang Widhi.</p>'
                ),
                $this->mc(
                    '<p>Salah satu cara menunjukkan rasa sayang kepada tanaman ciptaan Tuhan di rumah adalah ...</p>',
                    ['Mematahkan rantingnya setiap hari', 'Menyiram tanaman secara teratur', 'Mencabut daunnya untuk mainan', 'Membuang sampah di pot bunga'],
                    1,
                    '<p>Menyiram dan merawat tanaman dengan baik merupakan tanda syukur kita kepada Sang Hyang Widhi Wasa.</p>'
                ),
                $this->mc(
                    '<p>Doa suci umat Hindu yang dibaca tiga kali sehari pada pagi, siang, dan sore hari disebut ...</p>',
                    ['Tri Sandhya', 'Tri Kaya', 'Tri Parartha', 'Tri Murti'],
                    0,
                    '<p><strong>Tri Sandhya</strong> artinya tiga waktu sembahyang dalam sehari, yaitu pagi, siang, dan sore hari.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan dua contoh makhluk hidup ciptaan Sang Hyang Widhi Wasa yang ada di sekitar rumahmu!</p>',
                    'Kucing dan pohon bunga melati adalah contoh makhluk hidup ciptaan Sang Hyang Widhi Wasa yang ada di sekitar rumah.',
                    [
                        ['keyword' => 'kucing', 'weight' => 1],
                        ['keyword' => 'pohon', 'weight' => 1],
                        ['keyword' => 'hewan', 'weight' => 1],
                        ['keyword' => 'tumbuhan', 'weight' => 1],
                    ],
                    0.25,
                    '<p>Siswa dapat menyebutkan hewan dan tumbuhan di sekitar rumah seperti kucing, burung, ayam, bunga, atau pohon buah.</p>'
                ),
                $this->essay(
                    '<p>Bagaimana sikapmu jika melihat anak kucing yang kehausan di halaman rumah?</p>',
                    'Saya akan menyayanginya dengan memberi air minum dan makanan, serta tidak menyakitinya karena kucing adalah ciptaan Sang Hyang Widhi.',
                    [
                        ['keyword' => 'minum', 'weight' => 1],
                        ['keyword' => 'makan', 'weight' => 1],
                        ['keyword' => 'sayang', 'weight' => 1],
                        ['keyword' => 'tolong', 'weight' => 1],
                    ],
                    0.25,
                    '<p>Menyayangi dan menolong hewan yang lemah adalah cara kita berterima kasih atas ciptaan Tuhan.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 2,
            slug: 'pendidikan-agama-hindu-kelas-2-tri-kaya-parisudha',
            title: 'Ajaran Tri Kaya Parisudha dalam Hidup Sehari-hari',
            description: 'Latihan Pendidikan Agama Hindu Kelas 2 SD tentang berpikir baik, berkata jujur, dan berbuat baik sesuai Tri Kaya Parisudha.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Arti dari ajaran <strong>Tri Kaya Parisudha</strong> adalah tiga ...</p>',
                    ['Tempat suci umat Hindu', 'Perbuatan yang baik dan suci', 'Waktu sembahyang setiap hari', 'Hari raya umat Hindu'],
                    1,
                    '<p><strong>Tri Kaya Parisudha</strong> berarti tiga perilaku atau perbuatan yang harus dijaga kesuciannya, yaitu pikiran, perkataan, dan perbuatan.</p>'
                ),
                $this->mc(
                    '<p>Bagian Tri Kaya Parisudha yang mengajarkan kita untuk selalu berpikir yang baik dan tidak iri hati adalah ...</p>',
                    ['Manacika', 'Wacika', 'Kayika', 'Punia'],
                    0,
                    '<p><strong>Manacika</strong> berarti berpikir yang baik dan bersih, seperti tidak dendam dan tidak menginginkan barang milik teman.</p>'
                ),
                $this->mc(
                    '<p>Made berkata jujur kepada ibu guru bahwa ia tidak sengaja menjatuhkan penggaris teman. Sikap Made sesuai dengan ajaran ...</p>',
                    ['Manacika', 'Wacika', 'Kayika', 'Bhakti'],
                    1,
                    '<p>Berkata jujur, sopan, dan tidak menyakiti hati orang lain adalah contoh nyata dari <strong>Wacika</strong>.</p>'
                ),
                $this->mc(
                    '<p>Contoh perbuatan <strong>Kayika</strong> yang baik saat berada di sekolah adalah ...</p>',
                    ['Mencoret meja kelas saat istirahat', 'Membantu teman yang jatuh saat bermain', 'Mengejek teman yang salah menjawab', 'Iri melihat tas baru milik teman'],
                    1,
                    '<p><strong>Kayika</strong> berarti berbuat baik menggunakan tubuh, seperti menolong teman yang sedang kesulitan.</p>'
                ),
                $this->mc(
                    '<p>Jika mendengar teman berbicara kasar, sikap yang sesuai dengan Wacika Parisudha adalah ...</p>',
                    ['Ikut membalas dengan kata kasar', 'Menegurnya dengan sopan dan tetap berkata santun', 'Menertawakan teman tersebut di depan kelas', 'Memukul bahunya agar ia diam'],
                    1,
                    '<p>Wacika Parisudha melatih kita menjaga ucapan agar selalu lembut, jujur, dan sopan kepada siapa saja.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga bagian dari ajaran <strong>Tri Kaya Parisudha</strong> beserta artinya!</p>',
                    'Manacika adalah berpikir yang baik, Wacika adalah berkata yang baik dan jujur, dan Kayika adalah berbuat yang baik.',
                    [
                        ['keyword' => 'manacika', 'weight' => 1],
                        ['keyword' => 'wacika', 'weight' => 1],
                        ['keyword' => 'kayika', 'weight' => 1],
                        ['keyword' => 'baik', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Tri Kaya Parisudha terdiri atas Manacika (pikiran baik), Wacika (ucapan baik), dan Kayika (perbuatan baik).</p>'
                ),
                $this->essay(
                    '<p>Tuliskan satu contoh perbuatan baik (Kayika) yang biasa kamu lakukan untuk membantu orang tua di rumah!</p>',
                    'Saya membantu ibu menyapu lantai rumah, merapikan tempat tidur sendiri, dan mencuci piring setelah makan.',
                    [
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'menyapu', 'weight' => 1],
                        ['keyword' => 'merapikan', 'weight' => 1],
                        ['keyword' => 'rumah', 'weight' => 1],
                    ],
                    0.25,
                    '<p>Membantu orang tua di rumah seperti menyapu, merapikan kamar, dan membereskan mainan termasuk perbuatan Kayika yang terpuji.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 3,
            slug: 'pendidikan-agama-hindu-kelas-3-tri-parartha-sembahyang',
            title: 'Ajaran Tri Parartha dan Sarana Sembahyang',
            description: 'Latihan Pendidikan Agama Hindu Kelas 3 SD tentang nilai Asih, Punia, Bhakti dalam Tri Parartha serta tata cara dan sarana sembahyang.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Tiga perilaku mulia untuk mewujudkan kebahagiaan dan kerukunan bersama dalam agama Hindu disebut ...</p>',
                    ['Tri Parartha', 'Tri Sandhya', 'Tri Murti', 'Tri Sakti'],
                    0,
                    '<p><strong>Tri Parartha</strong> berarti tiga perbuatan yang mendatangkan kebahagiaan, yaitu Asih, Punia, dan Bhakti.</p>'
                ),
                $this->mc(
                    '<p>Komang menyisihkan uang sakunya untuk membantu korban banjir dengan hati yang tulus. Perbuatan Komang mencerminkan ajaran ...</p>',
                    ['Asih', 'Punia', 'Bhakti', 'Wacika'],
                    1,
                    '<p><strong>Punia</strong> berarti berdana atau berbagi kepada orang yang membutuhkan dengan rasa tulus dan ikhlas.</p>'
                ),
                $this->mc(
                    '<p>Menghormati orang tua di rumah, mendengarkan nasihat guru di sekolah, dan sujud kepada Sang Hyang Widhi merupakan wujud ajaran ...</p>',
                    ['Punia', 'Bhakti', 'Palemahan', 'Laghima'],
                    1,
                    '<p><strong>Bhakti</strong> adalah rasa hormat, patuh, dan sujud tulus kepada Tuhan, orang tua, guru, dan sesama yang patut dihormati.</p>'
                ),
                $this->mc(
                    '<p>Sarana sembahyang berupa air suci yang dipercikkan setelah selesai muspa disebut ...</p>',
                    ['Dupa', 'Bija', 'Tirta', 'Canang'],
                    2,
                    '<p><strong>Tirta</strong> adalah air suci yang digunakan untuk penyucian dan anugerah setelah sembahyang, sedangkan bija adalah beras suci yang ditempel di dahi.</p>'
                ),
                $this->mc(
                    '<p>Dalam sarana sembahyang umat Hindu, bunga yang segar dan harum melambangkan ...</p>',
                    ['Kekayaan harta benda', 'Kesucian dan ketulusan hati', 'Kekuatan tubuh', 'Keinginan untuk menang'],
                    1,
                    '<p>Bunga (puspa) menjadi lambang ketulusan hati, kebersihan pikiran, dan persembahan yang suci saat sembahyang.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga bagian dari <strong>Tri Parartha</strong> dan jelaskan artinya secara singkat!</p>',
                    'Asih adalah rasa cinta kasih kepada sesama makhluk, Punia adalah suka berdana atau menolong dengan ikhlas, dan Bhakti adalah rasa hormat serta sujud kepada Tuhan, orang tua, dan guru.',
                    [
                        ['keyword' => 'asih', 'weight' => 1],
                        ['keyword' => 'punia', 'weight' => 1],
                        ['keyword' => 'bhakti', 'weight' => 1],
                        ['keyword' => 'kasih', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Tri Parartha terdiri atas Asih (cinta kasih), Punia (berdana tulus), dan Bhakti (hormat dan sujud).</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga sarana yang biasa disiapkan saat umat Hindu melaksanakan sembahyang di Pura!</p>',
                    'Tiga sarana sembahyang umat Hindu adalah bunga, dupa, dan air suci atau tirta.',
                    [
                        ['keyword' => 'bunga', 'weight' => 1],
                        ['keyword' => 'dupa', 'weight' => 1],
                        ['keyword' => 'tirta', 'weight' => 1],
                        ['keyword' => 'canang', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Sarana pokok dalam sembahyang antara lain canang sari, bunga, dupa, tirta, dan bija.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 5,
            slug: 'pendidikan-agama-hindu-kelas-5-catur-paramita-yadnya',
            title: 'Catur Paramita dan Lima Korban Suci Panca Yadnya',
            description: 'Latihan Pendidikan Agama Hindu Kelas 5 SD tentang empat sifat luhur Catur Paramita dan pengamalan Panca Yadnya.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Empat sifat luhur dalam ajaran Hindu yang menuntun kita bersikap ramah dan bijak dalam pergaulan disebut ...</p>',
                    ['Catur Weda', 'Catur Paramita', 'Catur Marga', 'Catur Guru'],
                    1,
                    '<p><strong>Catur Paramita</strong> adalah empat sifat luhur dalam berteman dan bermasyarakat, yaitu Maitri, Karuna, Mudita, dan Upeksa.</p>'
                ),
                $this->mc(
                    '<p>Dalam Catur Paramita, sikap ikut merasa senang ketika teman berhasil meraih juara lomba tanpa ada rasa iri disebut ...</p>',
                    ['Maitri', 'Karuna', 'Mudita', 'Upeksa'],
                    2,
                    '<p><strong>Mudita</strong> berarti turut berbahagia atas keberhasilan atau kebahagiaan orang lain.</p>'
                ),
                $this->mc(
                    '<p>Korban suci yang dilakukan dengan tulus ikhlas kepada Ida Sang Hyang Widhi Wasa tanpa mengharap imbalan disebut ...</p>',
                    ['Dewa Yadnya', 'Pitra Yadnya', 'Rsi Yadnya', 'Bhuta Yadnya'],
                    0,
                    '<p><strong>Dewa Yadnya</strong> adalah persembahan dan pemujaan suci yang ditujukan kepada Ida Sang Hyang Widhi Wasa beserta manifestasi-Nya.</p>'
                ),
                $this->mc(
                    '<p>Upacara penghormatan kepada para leluhur serta wujud bakti anak merawat orang tua yang sudah lanjut usia termasuk dalam ...</p>',
                    ['Manusa Yadnya', 'Pitra Yadnya', 'Dewa Yadnya', 'Rsi Yadnya'],
                    1,
                    '<p><strong>Pitra Yadnya</strong> adalah korban suci kepada orang tua dan para leluhur, baik melalui bakti saat masih hidup maupun upacara setelah wafat.</p>'
                ),
                $this->mc(
                    '<p>Kegiatan gotong royong membersihkan lingkungan desa dan merawat hewan peliharaan dengan baik merupakan wujud sederhana dari ...</p>',
                    ['Bhuta Yadnya', 'Rsi Yadnya', 'Dewa Yadnya', 'Pitra Yadnya'],
                    0,
                    '<p><strong>Bhuta Yadnya</strong> bertujuan menjaga keseimbangan alam dan keharmonisan dengan tumbuh-tumbuhan, hewan, serta lingkungan sekitar.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan empat bagian dalam <strong>Catur Paramita</strong> beserta artinya masing-masing!</p>',
                    'Maitri artinya sikap bersahabat yang tulus, Karuna artinya belas kasihan kepada yang menderita, Mudita artinya ikut berbahagia atas kebahagiaan orang lain, dan Upeksa artinya tenggang rasa dan tidak membeda-bedakan.',
                    [
                        ['keyword' => 'maitri', 'weight' => 1],
                        ['keyword' => 'karuna', 'weight' => 1],
                        ['keyword' => 'mudita', 'weight' => 1],
                        ['keyword' => 'upeksa', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Catur Paramita terdiri atas Maitri (persahabatan), Karuna (belas kasihan), Mudita (simpati), dan Upeksa (tenggang rasa).</p>'
                ),
                $this->essay(
                    '<p>Tuliskan lima bagian dari <strong>Panca Yadnya</strong> yang kamu ketahui!</p>',
                    'Lima bagian Panca Yadnya adalah Dewa Yadnya, Rsi Yadnya, Pitra Yadnya, Manusa Yadnya, dan Bhuta Yadnya.',
                    [
                        ['keyword' => 'dewa yadnya', 'weight' => 1],
                        ['keyword' => 'rsi yadnya', 'weight' => 1],
                        ['keyword' => 'pitra yadnya', 'weight' => 1],
                        ['keyword' => 'manusa yadnya', 'weight' => 1],
                        ['keyword' => 'bhuta yadnya', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Panca Yadnya meliputi persembahan tulus kepada Tuhan (Dewa), orang suci (Rsi), leluhur (Pitra), sesama manusia (Manusa), dan alam semesta (Bhuta).</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 6,
            slug: 'pendidikan-agama-hindu-kelas-6-bhagawadgita-moksha',
            title: 'Ajaran Bhagawadgita dan Jalan Menuju Moksa',
            description: 'Latihan Pendidikan Agama Hindu Kelas 6 SD tentang kitab suci Bhagawadgita, konsep Moksa, dan empat jalan Catur Marga Yoga.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Kitab suci <strong>Bhagawadgita</strong> berisi percakapan suci yang terjadi di medan Kurusetra antara ...</p>',
                    ['Rama dan Rahwana', 'Sri Kresna dan Arjuna', 'Bima dan Duryodana', 'Yudistira dan Karna'],
                    1,
                    '<p><strong>Bhagawadgita</strong> memuat wejangan Sri Kresna kepada Arjuna sebelum perang Bharatayuddha dimulai di Kurusetra.</p>'
                ),
                $this->mc(
                    '<p>Arti harfiah dari kata <strong>Bhagawadgita</strong> adalah ...</p>',
                    ['Hukum alam semesta', 'Nyanyian suci Tuhan', 'Kisah para raja', 'Aturan tempat suci'],
                    1,
                    '<p><em>Bhagawan</em> berarti Tuhan dan <em>Gita</em> berarti nyanyian, sehingga Bhagawadgita berarti <strong>Nyanyian Suci Tuhan</strong>.</p>'
                ),
                $this->mc(
                    '<p>Kitab Bhagawadgita merupakan bagian dari kitab ke-6 dalam epos Mahabharata yang disebut ...</p>',
                    ['Adiparwa', 'Bhismaparwa', 'Wanaparwa', 'Sabhaparwa'],
                    1,
                    '<p>Ajaran Bhagawadgita terdapat dalam bagian <strong>Bhismaparwa</strong> pada kitab Itihasa Mahabharata.</p>'
                ),
                $this->mc(
                    '<p>Dalam Catur Marga Yoga, jalan menuju Sang Hyang Widhi dan Moksa melalui bekerja serta berkarya dengan tulus tanpa pamrih adalah ...</p>',
                    ['Bhakti Marga Yoga', 'Karma Marga Yoga', 'Jnana Marga Yoga', 'Raja Marga Yoga'],
                    1,
                    '<p><strong>Karma Marga Yoga</strong> mengajarkan umat berbuat dan bekerja dengan ikhlas tanpa terikat pada pamrih pribadi.</p>'
                ),
                $this->mc(
                    '<p>Tujuan tertinggi kehidupan umat Hindu dalam Catur Purusartha berupa terbebasnya Atman dari ikatan kelahiran kembali disebut ...</p>',
                    ['Artha', 'Kama', 'Punarbhawa', 'Moksa'],
                    3,
                    '<p><strong>Moksa</strong> adalah kebebasan abadi dan kebahagiaan sejati saat Atman menyatu kembali dengan Brahman.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan empat jalan dalam <strong>Catur Marga Yoga</strong> untuk mendekatkan diri kepada Sang Hyang Widhi Wasa!</p>',
                    'Empat jalan Catur Marga Yoga adalah Bhakti Marga Yoga (jalan kasih dan bakti), Karma Marga Yoga (jalan kerja tanpa pamrih), Jnana Marga Yoga (jalan ilmu pengetahuan suci), dan Raja Marga Yoga (jalan meditasi dan pengendalian diri).',
                    [
                        ['keyword' => 'bhakti', 'weight' => 1],
                        ['keyword' => 'karma', 'weight' => 1],
                        ['keyword' => 'jnana', 'weight' => 1],
                        ['keyword' => 'raja', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Catur Marga Yoga meliputi Bhakti Marga, Karma Marga, Jnana Marga, dan Raja Marga.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan pelajaran utama yang disampaikan Sri Kresna kepada Arjuna dalam kitab Bhagawadgita tentang menjalankan kewajiban (dharma)!</p>',
                    'Sri Kresna mengajarkan bahwa setiap orang harus berani menjalankan tugas dan kewajibannya dengan tulus ikhlas, tanpa takut dan tanpa mengharap pamrih pribadi.',
                    [
                        ['keyword' => 'kewajiban', 'weight' => 1],
                        ['keyword' => 'tulus', 'weight' => 1],
                        ['keyword' => 'dharma', 'weight' => 1],
                        ['keyword' => 'pamrih', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Bhagawadgita menekankan pelaksanaan swadharma (kewajiban diri) secara tulus dan penuh kesadaran kepada Tuhan.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 8,
            slug: 'pendidikan-agama-hindu-kelas-8-asta-aiswarya-dharma',
            title: 'Kemahakuasaan Asta Aiswarya dan Penerapan Dharma',
            description: 'Latihan Pendidikan Agama Hindu Kelas 8 SMP tentang delapan kemahakuasaan Tuhan (Asta Aiswarya) serta makna dan wujud Dharma.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Delapan sifat kemahakuasaan Ida Sang Hyang Widhi Wasa yang tidak terbatas disebut ...</p>',
                    ['Asta Brata', 'Asta Aiswarya', 'Asta Dala', 'Astadasaparwa'],
                    1,
                    '<p><strong>Asta Aiswarya</strong> berasal dari kata <em>Asta</em> (delapan) dan <em>Aiswarya</em> (kemahakuasaan), yaitu delapan kemahakuasaan Tuhan.</p>'
                ),
                $this->mc(
                    '<p>Sifat kemahakuasaan Sang Hyang Widhi yang sangat halus bahkan lebih kecil daripada atom sehingga mampu berada di mana saja disebut ...</p>',
                    ['Mahima', 'Anima', 'Laghima', 'Prapti'],
                    1,
                    '<p><strong>Anima</strong> berarti maha kecil atau maha halus (dari kata <em>anu</em>), sehingga Sang Hyang Widhi meresapi seluruh benda di alam semesta.</p>'
                ),
                $this->mc(
                    '<p>Kemahakuasaan Tuhan bahwa segala kehendak-Nya selalu terwujud tanpa ada yang mampu menghalangi dalam Asta Aiswarya disebut ...</p>',
                    ['Prakamya', 'Laghima', 'Mahima', 'Wasitwa'],
                    0,
                    '<p><strong>Prakamya</strong> adalah sifat kemahakuasaan Tuhan di mana segala kehendak atau cita-cita-Nya pasti terlaksana.</p>'
                ),
                $this->mc(
                    '<p>Kata <strong>Dharma</strong> berasal dari akar kata bahasa Sanskerta <em>"dhr"</em> yang memiliki arti ...</p>',
                    ['Menyerang dan menguasai', 'Memelihara, menyangga, atau menegakkan kebenaran', 'Beristirahat dari pekerjaan', 'Mencari kekayaan dunia'],
                    1,
                    '<p><strong>Dharma</strong> berasal dari kata <em>dhr</em> yang berarti memelihara, menopang, serta menegakkan kebenaran dan kewajiban mulia.</p>'
                ),
                $this->mc(
                    '<p>Sifat Asta Aiswarya yang menunjukkan bahwa Sang Hyang Widhi maha ringan bagaikan udara atau eter adalah ...</p>',
                    ['Isitwa', 'Laghima', 'Mahima', 'Yatrakamawasayitwa'],
                    1,
                    '<p><strong>Laghima</strong> berarti maha ringan (dari kata <em>laghu</em>), sementara Mahima berarti maha besar.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan delapan sifat kemahakuasaan Tuhan dalam ajaran <strong>Asta Aiswarya</strong>!</p>',
                    'Delapan sifat Asta Aiswarya adalah Anima, Laghima, Mahima, Prapti, Prakamya, Isitwa, Wasitwa, dan Yatrakamawasayitwa.',
                    [
                        ['keyword' => 'anima', 'weight' => 1],
                        ['keyword' => 'laghima', 'weight' => 1],
                        ['keyword' => 'mahima', 'weight' => 1],
                        ['keyword' => 'prapti', 'weight' => 1],
                        ['keyword' => 'isitwa', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Kedelapan sifat Asta Aiswarya meliputi Anima, Laghima, Mahima, Prapti, Prakamya, Isitwa, Wasitwa, dan Yatrakamawasayitwa.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan dua contoh penerapan ajaran <strong>Dharma</strong> yang dapat dilakukan oleh pelajar SMP dalam kehidupan sekolah!</p>',
                    'Pelajar dapat menerapkan Dharma dengan belajar tekun dan jujur saat mengerjakan ujian, serta menghormati guru dan menaati tata tertib sekolah.',
                    [
                        ['keyword' => 'jujur', 'weight' => 1],
                        ['keyword' => 'belajar', 'weight' => 1],
                        ['keyword' => 'tata tertib', 'weight' => 1],
                        ['keyword' => 'menghormati', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Swadharma seorang siswa (Brahmacari) adalah menuntut ilmu dengan tekun, berdisiplin, dan bersikap jujur.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-hindu',
            gradeNumber: 9,
            slug: 'pendidikan-agama-hindu-kelas-9-mahabharata-nitisastra',
            title: 'Nilai Kepemimpinan dalam Mahabharata dan Nitisastra',
            description: 'Latihan Pendidikan Agama Hindu Kelas 9 SMP tentang struktur kitab Itihasa Mahabharata, tokoh Pandawa, dan etika kepemimpinan Nitisastra.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Kitab Itihasa <strong>Mahabharata</strong> yang terdiri atas delapan belas parwa dihimpun dan disusun oleh ...</p>',
                    ['Maha Rsi Walmiki', 'Maha Rsi Wyasa', 'Maha Rsi Manu', 'Maha Rsi Patanjali'],
                    1,
                    '<p><strong>Maha Rsi Wyasa</strong> (Kresna Dwaipayana Wyasa) menyusun Mahabharata, sedangkan Maha Rsi Walmiki menyusun Ramayana.</p>'
                ),
                $this->mc(
                    '<p>Delapan belas bagian kitab yang menyusun keseluruhan cerita Mahabharata dikenal dengan sebutan ...</p>',
                    ['Sapta Kanda', 'Astadasaparwa', 'Catur Weda', 'Panca Sradha'],
                    1,
                    '<p><strong>Astadasaparwa</strong> berasal dari kata <em>astadasa</em> (delapan belas) dan <em>parwa</em> (bagian), mulai dari Adiparwa hingga Swargarohanaparwa.</p>'
                ),
                $this->mc(
                    '<p>Di antara lima bersaudara Pandawa, tokoh yang dikenal paling jujur, sabar, dan teguh memegang kebenaran Dharma adalah ...</p>',
                    ['Bima', 'Arjuna', 'Yudistira', 'Nakula'],
                    2,
                    '<p><strong>Yudistira</strong> (Dharmaputra) menjadi teladan dalam kejujuran, kesabaran, dan ketaatan pada Dharma.</p>'
                ),
                $this->mc(
                    '<p>Ajaran <strong>Nitisastra</strong> dalam tradisi Hindu terutama membahas tentang ...</p>',
                    ['Tata cara membuat sesaji harian', 'Etika, kebijaksanaan, dan ilmu kepemimpinan yang benar', 'Urutan hari baik menanam padi', 'Jenis musik tradisional di pura'],
                    1,
                    '<p><strong>Nitisastra</strong> berisi ajaran moral, kebijaksanaan hidup, serta pedoman etika bagi pemimpin dan masyarakat.</p>'
                ),
                $this->mc(
                    '<p>Salah satu sifat kepemimpinan dalam <strong>Asta Brata</strong> yang meniru sifat matahari (Surya Brata) adalah seorang pemimpin harus ...</p>',
                    ['Selalu marah kepada bawahan yang lambat', 'Memberi semangat dan energi kebaikan secara adil dan merata', 'Menyembunyikan kesalahan kelompok sendiri', 'Mengutamakan kepentingan pribadi terlebih dahulu'],
                    1,
                    '<p><strong>Surya Brata</strong> mengajarkan pemimpin memberi penerangan dan semangat kehidupan secara merata dan tidak tergesa-gesa.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan nama lima bersaudara <strong>Pandawa</strong> dalam kisah Mahabharata secara berurutan dari yang tertua!</p>',
                    'Lima bersaudara Pandawa secara berurutan adalah Yudistira, Bima, Arjuna, Nakula, dan Sadewa.',
                    [
                        ['keyword' => 'yudistira', 'weight' => 1],
                        ['keyword' => 'bima', 'weight' => 1],
                        ['keyword' => 'arjuna', 'weight' => 1],
                        ['keyword' => 'nakula', 'weight' => 1],
                        ['keyword' => 'sadewa', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Panca Pandawa terdiri atas Yudistira, Bima, Arjuna (putra Dewi Kunti), serta si kembar Nakula dan Sadewa (putra Dewi Madri).</p>'
                ),
                $this->essay(
                    '<p>Menurut ajaran Nitisastra, mengapa seorang pemimpin atau ketua kelas perlu mengendalikan hawa nafsu dan bersikap jujur?</p>',
                    'Karena pemimpin menjadi teladan bagi anggotanya. Pengendalian diri dan kejujuran membuat keputusan tetap adil dan menumbuhkan kepercayaan semua orang.',
                    [
                        ['keyword' => 'teladan', 'weight' => 1],
                        ['keyword' => 'adil', 'weight' => 1],
                        ['keyword' => 'kepercayaan', 'weight' => 1],
                        ['keyword' => 'jujur', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Nitisastra menegaskan bahwa pemimpin yang jujur dan mampu mengendalikan diri (Sad Ripu) akan membawa keharmonisan dan keadilan.</p>'
                ),
            ]
        );
    }

    private function seedBuddha(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 1,
            slug: 'pendidikan-agama-buddha-kelas-1-siddharta-kasih-sayang',
            title: 'Kasih Sayang Pangeran Siddharta Gautama',
            description: 'Latihan Pendidikan Agama Buddha Kelas 1 SD tentang kisah masa kecil Pangeran Siddharta dan sifat kasih sayang kepada semua makhluk.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Nama kecil Guru Agung umat Buddha sebelum mencapai Penerangan Sempurna adalah ...</p>',
                    ['Pangeran Siddharta Gautama', 'Raja Suddhodana', 'Pangeran Devadatta', 'Bhikkhu Ananda'],
                    0,
                    '<p>Guru Agung umat Buddha memiliki nama kecil <strong>Pangeran Siddharta Gautama</strong> dari suku Sakya.</p>'
                ),
                $this->mc(
                    '<p>Pangeran Siddharta dilahirkan di sebuah taman yang indah bernama ...</p>',
                    ['Taman Rusa Isipatana', 'Taman Lumbini', 'Taman Veluvana', 'Taman Kusinara'],
                    1,
                    '<p>Pangeran Siddharta lahir di <strong>Taman Lumbini</strong> pada hari bulan purnama di bulan Waisak.</p>'
                ),
                $this->mc(
                    '<p>Ayah dan ibu dari Pangeran Siddharta Gautama adalah ...</p>',
                    ['Raja Asoka dan Ratu Devi', 'Raja Suddhodana dan Ratu Mahamaya', 'Raja Bimbisara dan Ratu Khema', 'Raja Pasenadi dan Ratu Mallika'],
                    1,
                    '<p>Pangeran Siddharta adalah putra dari <strong>Raja Suddhodana</strong> dan <strong>Ratu Mahamaya</strong> di Kerajaan Kapilavastu.</p>'
                ),
                $this->mc(
                    '<p>Ketika melihat seekor angsa jatuh karena terkena panah Devadatta, Pangeran Siddharta segera ...</p>',
                    ['Membiarkan angsa itu di rumput', 'Menolong dan merawat luka angsa dengan penuh kasih', 'Menyuruh orang lain mengusir angsa tersebut', 'Menyimpan panahnya untuk bermain'],
                    1,
                    '<p>Pangeran Siddharta mencabut panah dengan hati-hati dan mengobati angsa tersebut karena rasa kasih sayangnya kepada semua makhluk.</p>'
                ),
                $this->mc(
                    '<p>Pelajaran penting dari kisah Pangeran Siddharta dan angsa adalah kita harus ...</p>',
                    ['Menyakiti hewan yang masuk ke halaman', 'Menyayangi dan melindungi makhluk hidup', 'Berebut mainan bersama teman', 'Berburu burung di taman kota'],
                    1,
                    '<p>Kisah angsa mengajarkan agar kita selalu memiliki kasih sayang dan tidak menyakiti hewan atau makhluk hidup lainnya.</p>'
                ),
                $this->essay(
                    '<p>Siapakah orang yang menolong angsa terluka dalam kisah masa kecil di istana Kapilavastu, dan apa yang dilakukannya?</p>',
                    'Pangeran Siddharta yang menolong angsa itu. Ia mencabut anak panah dengan pelan lalu mengobati luka angsa tersebut.',
                    [
                        ['keyword' => 'siddharta', 'weight' => 1],
                        ['keyword' => 'menolong', 'weight' => 1],
                        ['keyword' => 'mengobati', 'weight' => 1],
                        ['keyword' => 'merawat', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Pangeran Siddharta menunjukkan welas asih dengan mencabut panah dan merawat angsa hingga sembuh.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan dua contoh sikap kasih sayang yang dapat kamu lakukan kepada teman di sekolah!</p>',
                    'Membantu teman yang terjatuh dan berbagi bekal atau alat tulis kepada teman yang lupa membawa.',
                    [
                        ['keyword' => 'membantu', 'weight' => 1],
                        ['keyword' => 'berbagi', 'weight' => 1],
                        ['keyword' => 'teman', 'weight' => 1],
                        ['keyword' => 'menghibur', 'weight' => 1],
                    ],
                    0.25,
                    '<p>Kasih sayang di sekolah dapat ditunjukkan dengan menolong, berbagi, dan berbicara ramah kepada teman.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 2,
            slug: 'pendidikan-agama-buddha-kelas-2-jataka-kejujuran',
            title: 'Teladan Kejujuran dari Kisah Jataka',
            description: 'Latihan Pendidikan Agama Buddha Kelas 2 SD tentang cerita Jataka mengenai kehidupan lampau Bodhisatta dan sikap jujur dalam keseharian.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Kumpulan cerita tentang kehidupan lampau Bodhisatta sebelum menjadi Buddha Gautama disebut kitab ...</p>',
                    ['Jataka', 'Vinaya', 'Abhidhamma', 'Sutta'],
                    0,
                    '<p><strong>Jataka</strong> berisi kisah-kisah kebajikan dari kehidupan lampau calon Buddha (Bodhisatta) yang penuh teladan moral.</p>'
                ),
                $this->mc(
                    '<p>Dalam kisah Jataka, tokoh utama yang selalu menolong, berkata jujur, dan menepati janji adalah ...</p>',
                    ['Bodhisatta', 'Pemburu serakah', 'Orang yang iri hati', 'Pencuri hutan'],
                    0,
                    '<p><strong>Bodhisatta</strong> selalu memberi teladan sifat luhur seperti kejujuran, keberanian, dan pengorbanan untuk kebaikan.</p>'
                ),
                $this->mc(
                    '<p>Rina menemukan pensil berwarna biru milik temannya tergeletak di lantai kelas. Sikap jujur yang harus Rina lakukan adalah ...</p>',
                    ['Memasukkan pensil itu ke dalam tas sendiri', 'Mengembalikan pensil itu kepada pemiliknya atau ibu guru', 'Menyembunyikan pensil di bawah meja', 'Menukar pensil itu dengan penghapus'],
                    1,
                    '<p>Mengembalikan barang temuan kepada pemilik atau guru adalah contoh sikap jujur dan tidak mengambil barang orang lain.</p>'
                ),
                $this->mc(
                    '<p>Manfaat yang kita rasakan jika selalu membiasakan diri berbicara dan bersikap jujur adalah ...</p>',
                    ['Dijauhi oleh teman bermain', 'Dipercaya oleh teman, guru, dan orang tua', 'Hati selalu merasa takut ketahuan', 'Sering mendapat teguran'],
                    1,
                    '<p>Orang yang jujur memiliki hati yang tenang dan selalu dipercaya oleh orang di sekitarnya.</p>'
                ),
                $this->mc(
                    '<p>Jika kita sudah berjanji untuk belajar bersama teman pada sore hari, sikap yang benar sesuai ajaran Buddha adalah ...</p>',
                    ['Menepati janji dan datang tepat waktu', 'Berpura-pura lupa agar bisa bermain gim', 'Menyalahkan teman jika terlambat', 'Membatalkan janji tanpa memberi kabar'],
                    0,
                    '<p>Menepati janji merupakan wujud kejujuran dalam ucapan dan perbuatan.</p>'
                ),
                $this->essay(
                    '<p>Apa yang dimaksud dengan cerita <strong>Jataka</strong> dalam ajaran agama Buddha?</p>',
                    'Cerita Jataka adalah kisah tentang kehidupan-kehidupan lampau Bodhisatta sebelum terlahir sebagai Buddha Gautama yang mengajarkan kebaikan dan kejujuran.',
                    [
                        ['keyword' => 'kehidupan', 'weight' => 1],
                        ['keyword' => 'lampau', 'weight' => 1],
                        ['keyword' => 'bodhisatta', 'weight' => 1],
                        ['keyword' => 'kebaikan', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kisah Jataka menceritakan keteladanan Bodhisatta dalam melatih sifat-sifat mulia pada kehidupan terdahulu.</p>'
                ),
                $this->essay(
                    '<p>Mengapa kita tidak boleh berbohong kepada orang tua maupun guru di sekolah?</p>',
                    'Karena berbohong membuat orang lain tidak percaya kepada kita, melanggar sila keempat, dan membuat hati kita menjadi tidak tenang.',
                    [
                        ['keyword' => 'percaya', 'weight' => 1],
                        ['keyword' => 'tenang', 'weight' => 1],
                        ['keyword' => 'sila', 'weight' => 1],
                        ['keyword' => 'merugikan', 'weight' => 1],
                    ],
                    0.25,
                    '<p>Kejujuran menjaga kepercayaan dan sesuai dengan latihan moral untuk menghindari ucapan tidak benar.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 3,
            slug: 'pendidikan-agama-buddha-kelas-3-tiratana-paritta',
            title: 'Berlindung kepada Tiratana dan Membaca Paritta',
            description: 'Latihan Pendidikan Agama Buddha Kelas 3 SD tentang tiga permata Tiratana, paritta Tisarana, dan sikap hormat di vihara.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Tiga permata perlindungan bagi umat Buddha yang disebut <strong>Tiratana</strong> terdiri atas ...</p>',
                    ['Buddha, Dhamma, dan Sangha', 'Metta, Karuna, dan Mudita', 'Dukkha, Samudaya, dan Nirodha', 'Waisak, Asadha, dan Kathina'],
                    0,
                    '<p><strong>Tiratana</strong> atau Triratna adalah Buddha (Guru Agung), Dhamma (ajaran kebenaran), dan Sangha (persaudaraan suci para siswa Buddha).</p>'
                ),
                $this->mc(
                    '<p>Dalam Tiratana, yang dimaksud dengan <strong>Dhamma</strong> adalah ...</p>',
                    ['Tempat ibadah umat Buddha', 'Ajaran kebenaran yang dibabarkan oleh Buddha', 'Patung atau rupang Buddha di altar', 'Hari besar keagamaan Buddha'],
                    1,
                    '<p><strong>Dhamma</strong> adalah ajaran kebenaran sejati yang diajarkan oleh Buddha Gautama untuk menuntun makhluk menuju kebahagiaan.</p>'
                ),
                $this->mc(
                    '<p>Syair atau bacaan suci dalam bahasa Pali yang dibaca umat Buddha saat puja bakti untuk memohon perlindungan dan ketenangan batin disebut ...</p>',
                    ['Paritta', 'Jataka', 'Vihara', 'Stupa'],
                    0,
                    '<p><strong>Paritta</strong> adalah bacaan suci perlindungan yang diulang saat puja bakti untuk menumbuhkan keyakinan dan kedamaian pikiran.</p>'
                ),
                $this->mc(
                    '<p>Sikap merangkapkan kedua telapak tangan di depan dada sebagai tanda hormat dalam tradisi Buddhis disebut ...</p>',
                    ['Namaskara', 'Anjali', 'Samadhi', 'Pindapata'],
                    1,
                    '<p><strong>Anjali</strong> adalah sikap tangan merangkap di depan dada, sedangkan <strong>Namaskara</strong> adalah bersujud dengan lima titik menyentuh lantai.</p>'
                ),
                $this->mc(
                    '<p>Saat membaca paritta <em>Buddham saranam gacchami</em> dalam Tisarana, artinya kita menyatakan ...</p>',
                    ['Aku berlindung kepada Buddha', 'Aku pergi bermain ke taman', 'Aku memetik bunga di halaman', 'Aku mencari teman baru'],
                    0,
                    '<p><em>Buddham saranam gacchami</em> berarti <strong>Aku berlindung kepada Buddha</strong>, diikuti berlindung kepada Dhamma dan Sangha.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan arti dari tiga unsur dalam <strong>Tiratana</strong> (Buddha, Dhamma, dan Sangha) dengan bahasamu sendiri!</p>',
                    'Buddha adalah Guru Agung yang telah mencapai Penerangan Sempurna, Dhamma adalah ajaran kebenaran yang diajarkan Buddha, dan Sangha adalah persaudaraan para bhikkhu atau siswa suci Buddha.',
                    [
                        ['keyword' => 'buddha', 'weight' => 1],
                        ['keyword' => 'dhamma', 'weight' => 1],
                        ['keyword' => 'sangha', 'weight' => 1],
                        ['keyword' => 'ajaran', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Memahami makna Tiratana menumbuhkan keyakinan (saddha) yang benar kepada tiga permata perlindungan.</p>'
                ),
                $this->essay(
                    '<p>Bagaimana sikap yang sopan saat kamu memasuki ruang Dhammasala di vihara untuk mengikuti puja bakti?</p>',
                    'Melepas alas kaki dengan rapi, menjaga suara tetap pelan, memberi hormat dengan sikap Anjali atau Namaskara, serta duduk dengan tenang.',
                    [
                        ['keyword' => 'tenang', 'weight' => 1],
                        ['keyword' => 'sopan', 'weight' => 1],
                        ['keyword' => 'anjali', 'weight' => 1],
                        ['keyword' => 'namaskara', 'weight' => 1],
                    ],
                    0.25,
                    '<p>Menjaga ketenangan, kebersihan, dan memberi hormat dengan Anjali atau Namaskara menunjukkan bakti saat beribadah di vihara.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 5,
            slug: 'pendidikan-agama-buddha-kelas-5-dana-sila-hari-raya',
            title: 'Praktik Dana, Sila, dan Hari Raya Umat Buddha',
            description: 'Latihan Pendidikan Agama Buddha Kelas 5 SD tentang makna berdana, menjaga Sila, dan empat hari raya besar umat Buddha.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Buddha, praktik <strong>Dana</strong> (berderma) sangat dianjurkan karena melatih kita untuk mengurangi sifat ...</p>',
                    ['Kesabaran', 'Keserakahan dan kekikiran', 'Semangat belajar', 'Rasa belas kasihan'],
                    1,
                    '<p>Berdana dengan hati tulus melatih pelepasan dan mengikis sifat kikir serta serakah (<em>Lobha</em>).</p>'
                ),
                $this->mc(
                    '<p>Hari Raya umat Buddha yang memperingati penyampaian khotbah pertama Buddha Gautama di Taman Rusa Isipatana kepada lima pertapa adalah ...</p>',
                    ['Waisak', 'Asadha', 'Kathina', 'Magha Puja'],
                    1,
                    '<p>Hari Raya <strong>Asadha</strong> memperingati pemutaran Roda Dhamma pertama kali (<em>Dhammacakkappavattana Sutta</em>) dan lahirnya Sangha pertama.</p>'
                ),
                $this->mc(
                    '<p>Hari Raya <strong>Kathina</strong> dirayakan umat Buddha setelah para bhikkhu menyelesaikan masa Vassa dengan cara ...</p>',
                    ['Menyalakan seribu pelita di bukit', 'Mempersembahkan jubah dan kebutuhan pokok kepada para bhikkhu', 'Melepas lampion di tepi sungai', 'Berkumpul tanpa berdana'],
                    1,
                    '<p>Pada Hari Raya <strong>Kathina</strong>, umat berdana jubah (civara) serta perlengkapan penunjang hidup bagi para bhikkhu setelah masa Vassa berakhir.</p>'
                ),
                $this->mc(
                    '<p>Memperingati berkumpulnya 1.250 bhikkhu Arahat secara spontan di Vihara Veluvana dan pembabaran Ovada Patimokkha terjadi pada hari raya ...</p>',
                    ['Magha Puja', 'Asadha', 'Waisak', 'Kathina'],
                    0,
                    '<p>Peristiwa agung berkumpulnya 1.250 bhikkhu suci tanpa undangan sebelumnya diperingati pada Hari Raya <strong>Magha Puja</strong>.</p>'
                ),
                $this->mc(
                    '<p>Menjaga ucapan tetap jujur, tidak menyakiti makhluk lain, dan tidak mengambil barang orang lain adalah wujud pelaksanaan ...</p>',
                    ['Samadhi', 'Sila', 'Lobha', 'Moha'],
                    1,
                    '<p><strong>Sila</strong> adalah latihan pengendalian ucapan dan perbuatan jasmani agar hidup selaras dengan nilai moral.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan empat hari raya besar umat Buddha beserta peristiwa utama yang diperingatinya!</p>',
                    'Waisak memperingati tiga peristiwa suci Buddha Gautama, Asadha memperingati khotbah pertama Buddha, Kathina adalah masa berdana jubah kepada bhikkhu setelah Vassa, dan Magha Puja memperingati berkumpulnya 1.250 bhikkhu Arahat.',
                    [
                        ['keyword' => 'waisak', 'weight' => 1],
                        ['keyword' => 'asadha', 'weight' => 1],
                        ['keyword' => 'kathina', 'weight' => 1],
                        ['keyword' => 'magha puja', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Empat hari raya utama umat Buddha adalah Trisuci Waisak, Asadha Puja, Kathina, dan Magha Puja.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan mengapa berdana harus dilakukan dengan perasaan senang dan tanpa mengharap pujian dari orang lain!</p>',
                    'Karena keikhlasan dan ketulusan hati membuat perbuatan baik memberi buah kebahagiaan batin yang murni serta melatih diri melepas keegoisan.',
                    [
                        ['keyword' => 'ikhlas', 'weight' => 1],
                        ['keyword' => 'tulus', 'weight' => 1],
                        ['keyword' => 'senang', 'weight' => 1],
                        ['keyword' => 'kebahagiaan', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Nilai utama berdana terletak pada niat baik (cetana) sebelum, saat, dan sesudah memberi tanpa pamrih atau kesombongan.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 6,
            slug: 'pendidikan-agama-buddha-kelas-6-kamma-meditasi',
            title: 'Hukum Kamma dan Dasar-Dasar Meditasi Buddhis',
            description: 'Latihan Pendidikan Agama Buddha Kelas 6 SD tentang hukum sebab akibat Kamma serta latihan meditasi Samatha dan Vipassana.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Buddha, pengertian dari <strong>Kamma</strong> yang paling tepat adalah ...</p>',
                    ['Nasib buruk yang tidak dapat diubah', 'Perbuatan yang dilakukan dengan kesengajaan atau kehendak', 'Hadiah yang selalu diberikan orang tua', 'Doa yang dibaca sebelum tidur'],
                    1,
                    '<p>Buddha menjelaskan bahwa <strong>Kamma</strong> adalah kehendak (<em>cetana</em>) yang diwujudkan melalui pikiran, ucapan, dan perbuatan badan.</p>'
                ),
                $this->mc(
                    '<p>Hasil atau akibat yang timbul dari perbuatan baik maupun perbuatan buruk seseorang disebut ...</p>',
                    ['Kammavipaka', 'Brahmavihara', 'Anapanasati', 'Tisarana'],
                    0,
                    '<p><strong>Kammavipaka</strong> adalah buah atau akibat dari perbuatan (kamma) yang telah dilakukan sebelumnya.</p>'
                ),
                $this->mc(
                    '<p>Perbuatan yang didasari niat tulus, cinta kasih, dan kebijaksanaan termasuk kelompok ...</p>',
                    ['Akusala Kamma', 'Kusala Kamma', 'Lobha Kamma', 'Moha Kamma'],
                    1,
                    '<p><strong>Kusala Kamma</strong> adalah perbuatan baik yang membawa kebahagiaan, sedangkan Akusala Kamma adalah perbuatan tidak baik.</p>'
                ),
                $this->mc(
                    '<p>Latihan meditasi untuk menenangkan pikiran dengan cara menyadari keluar dan masuknya napas disebut ...</p>',
                    ['Anapanasati', 'Pindapata', 'Dhammayatra', 'Parinibbana'],
                    0,
                    '<p><strong>Anapanasati</strong> adalah salah satu metode meditasi ketenangan (Samatha Bhavana) dengan objek napas masuk dan napas keluar.</p>'
                ),
                $this->mc(
                    '<p>Dua jenis pengembangan batin (Bhavana) atau meditasi dalam agama Buddha adalah ...</p>',
                    ['Dana dan Punia', 'Samatha Bhavana dan Vipassana Bhavana', 'Vinaya dan Abhidhamma', 'Sila dan Asadha'],
                    1,
                    '<p>Meditasi Buddhis terdiri atas <strong>Samatha Bhavana</strong> (pengembangan ketenangan batin) dan <strong>Vipassana Bhavana</strong> (pengembangan pandangan terang).</p>'
                ),
                $this->essay(
                    '<p>Jelaskan perbedaan antara <strong>Kusala Kamma</strong> dan <strong>Akusala Kamma</strong> beserta contohnya masing-masing!</p>',
                    'Kusala Kamma adalah perbuatan baik yang mendatangkan akibat baik, contohnya menolong teman dan berkata jujur. Akusala Kamma adalah perbuatan buruk yang mendatangkan penderitaan, contohnya berbohong dan menyakiti makhluk lain.',
                    [
                        ['keyword' => 'kusala', 'weight' => 1],
                        ['keyword' => 'akusala', 'weight' => 1],
                        ['keyword' => 'baik', 'weight' => 1],
                        ['keyword' => 'buruk', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kusala Kamma berasal dari pikiran bersih, sedangkan Akusala Kamma berasal dari keserakahan, kebencian, dan kebodohan batin.</p>'
                ),
                $this->essay(
                    '<p>Apa manfaat berlatih meditasi (seperti Anapanasati) bagi seorang siswa sebelum mulai belajar?</p>',
                    'Meditasi membantu menenangkan pikiran, mengurangi rasa gelisah, dan melatih konsentrasi agar lebih fokus saat menerima pelajaran.',
                    [
                        ['keyword' => 'tenang', 'weight' => 1],
                        ['keyword' => 'konsentrasi', 'weight' => 1],
                        ['keyword' => 'fokus', 'weight' => 1],
                        ['keyword' => 'pikiran', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Melatih kesadaran napas membuat batin lebih jernih, tenang, dan siap belajar dengan penuh perhatian.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 8,
            slug: 'pendidikan-agama-buddha-kelas-8-jalan-mulia-delapan',
            title: 'Mengenal Jalan Mulia Berunsur Delapan',
            description: 'Latihan Pendidikan Agama Buddha Kelas 8 SMP tentang unsur-unsur Ariya Atthangika Magga dan pengelompokannya dalam Sila, Samadhi, Panna.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam Empat Kebenaran Mulia, <strong>Jalan Mulia Berunsur Delapan</strong> (Ariya Atthangika Magga) juga dikenal sebagai Jalan Tengah atau ...</p>',
                    ['Majjhima Patipada', 'Cattari Ariyasaccani', 'Brahmavihara', 'Paticcasamuppada'],
                    0,
                    '<p><strong>Majjhima Patipada</strong> (Jalan Tengah) menghindari dua ekstrem, yaitu pemanjaan kenikmatan indra dan penyiksaan diri yang berlebihan.</p>'
                ),
                $this->mc(
                    '<p>Dua unsur dalam Jalan Mulia Berunsur Delapan yang termasuk ke dalam kelompok <strong>Panna</strong> (Kebijaksanaan) adalah ...</p>',
                    ['Ucapan Benar dan Perbuatan Benar', 'Pandangan Benar dan Pikiran Benar', 'Usaha Benar dan Perhatian Benar', 'Konsentrasi Benar dan Mata Pencaharian Benar'],
                    1,
                    '<p>Kelompok <strong>Panna</strong> terdiri atas Pandangan Benar (<em>Samma Ditthi</em>) dan Pikiran Benar (<em>Samma Sankappa</em>).</p>'
                ),
                $this->mc(
                    '<p>Menghindari pekerjaan yang merugikan makhluk lain seperti menjual senjata pemusnah atau menipu termasuk pelaksanaan unsur ...</p>',
                    ['Mata Pencaharian Benar (Samma Ajiva)', 'Perhatian Benar (Samma Sati)', 'Pikiran Benar (Samma Sankappa)', 'Konsentrasi Benar (Samma Samadhi)'],
                    0,
                    '<p><strong>Samma Ajiva</strong> mengajarkan umat untuk mencari nafkah dengan cara yang jujur dan tidak menyakiti makhluk lain.</p>'
                ),
                $this->mc(
                    '<p>Unsur <strong>Usaha Benar</strong> (Samma Vayama), <strong>Perhatian Benar</strong> (Samma Sati), dan <strong>Konsentrasi Benar</strong> (Samma Samadhi) tergabung dalam kelompok latihan ...</p>',
                    ['Dana', 'Sila', 'Samadhi', 'Panna'],
                    2,
                    '<p>Tiga unsur tersebut membentuk kelompok latihan mental <strong>Samadhi</strong> (konsentrasi dan pengendalian pikiran).</p>'
                ),
                $this->mc(
                    '<p>Berikut ini yang merupakan wujud nyata pelaksanaan <strong>Ucapan Benar</strong> (Samma Vaca) di media sosial bagi pelajar adalah ...</p>',
                    ['Menulis komentar yang menghina teman agar lucu', 'Menyebarkan berita yang belum jelas kebenarannya', 'Memeriksa kebenaran informasi dan menulis komentar yang sopan', 'Membuat akun palsu untuk menjahili orang lain'],
                    2,
                    '<p><strong>Samma Vaca</strong> menghindari kebohongan, fitnah, ucapan kasar, dan omong kosong, termasuk saat berkomunikasi di ruang digital.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan seluruh delapan unsur dalam <strong>Jalan Mulia Berunsur Delapan</strong>!</p>',
                    'Delapan unsur tersebut adalah Pandangan Benar, Pikiran Benar, Ucapan Benar, Perbuatan Benar, Mata Pencaharian Benar, Usaha Benar, Perhatian Benar, dan Konsentrasi Benar.',
                    [
                        ['keyword' => 'pandangan benar', 'weight' => 1],
                        ['keyword' => 'pikiran benar', 'weight' => 1],
                        ['keyword' => 'ucapan benar', 'weight' => 1],
                        ['keyword' => 'perbuatan benar', 'weight' => 1],
                        ['keyword' => 'konsentrasi benar', 'weight' => 1],
                    ],
                    0.6,
                    '<p>Ariya Atthangika Magga mencakup Pandangan Benar, Pikiran Benar, Ucapan Benar, Perbuatan Benar, Penghidupan Benar, Usaha Benar, Perhatian Benar, dan Konsentrasi Benar.</p>'
                ),
                $this->essay(
                    '<p>Bagaimana cara seorang siswa mempraktikkan unsur <strong>Usaha Benar</strong> (Samma Vayama) dalam kegiatan belajar sehari-hari?</p>',
                    'Siswa dapat berusaha mencegah kemalasan muncul, mengatasi kebiasaan menunda tugas, rajin mengulang pelajaran, serta mempertahankan semangat belajar yang baik.',
                    [
                        ['keyword' => 'malas', 'weight' => 1],
                        ['keyword' => 'rajin', 'weight' => 1],
                        ['keyword' => 'semangat', 'weight' => 1],
                        ['keyword' => 'belajar', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Samma Vayama meliputi usaha mencegah munculnya hal buruk, meninggalkan kebiasaan buruk yang sudah ada, menumbuhkan kebaikan, dan menjaga kebaikan yang sudah ada.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-buddha',
            gradeNumber: 9,
            slug: 'pendidikan-agama-buddha-kelas-9-dhamma-lingkungan-masyarakat',
            title: 'Penerapan Dhamma dalam Lingkungan dan Masyarakat',
            description: 'Latihan Pendidikan Agama Buddha Kelas 9 SMP tentang etika sosial Sigalovada Sutta, pelestarian alam, dan kerukunan masyarakat.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Khotbah Buddha yang secara khusus mengajarkan kewajiban timbal balik antaranggota keluarga dan masyarakat dalam enam arah disebut ...</p>',
                    ['Dhammacakkappavattana Sutta', 'Sigalovada Sutta', 'Mangala Sutta', 'Metta Sutta'],
                    1,
                    '<p><strong>Sigalovada Sutta</strong> memuat pedoman etika sosial umat perumah tangga terhadap orang tua, guru, sahabat, pekerja, pasangan, dan rohaniwan.</p>'
                ),
                $this->mc(
                    '<p>Dalam ajaran Buddha, kerusakan alam akibat penebangan hutan secara liar dan pembuangan limbah sembarangan berakar pada kekotoran batin berupa ...</p>',
                    ['Metta dan Karuna', 'Lobha (keserakahan) dan Moha (kebodohan batin)', 'Saddha dan Mudita', 'Sila dan Samadhi'],
                    1,
                    '<p>Keserakahan (<strong>Lobha</strong>) dan ketidaktahuan akan keterkaitan alam (<strong>Moha</strong>) mendorong manusia mengeksploitasi lingkungan tanpa peduli dampaknya.</p>'
                ),
                $this->mc(
                    '<p>Dalam Sigalovada Sutta, kewajiban seorang murid terhadap gurunya antara lain ...</p>',
                    ['Menentang aturan kelas jika merasa lelah', 'Menghormati guru, mendengarkan nasihatnya, dan tekun mempelajari pelajaran', 'Membanggakan diri di hadapan teman sekelas', 'Menyembunyikan tugas kelompok dari anggota lain'],
                    1,
                    '<p>Murid berkewajiban menghormati guru, memperhatikan pelajaran dengan sungguh-sungguh, dan melaksanakan tugas yang diberikan.</p>'
                ),
                $this->mc(
                    '<p>Teladan toleransi antarumat beragama dalam sejarah Buddhis tampak pada prasasti batu yang dibuat oleh Raja Asoka, yaitu agar umat ...</p>',
                    ['Memuji agama sendiri dan merendahkan agama lain', 'Menghormati ajaran agama lain dan menghindari perkataan yang menyakiti', 'Menutup dialog dengan masyarakat berbeda keyakinan', 'Mengabaikan nilai kebaikan di luar kelompoknya'],
                    1,
                    '<p>Raja Asoka berpesan dalam Prasasti Batu XII agar setiap orang menjaga ucapan, tidak mencela keyakinan lain, dan saling menghormati demi kerukunan.</p>'
                ),
                $this->mc(
                    '<p>Prinsip Buddha bahwa segala sesuatu muncul saling bergantung (<em>Paticcasamuppada</em>) mengajarkan kita tentang lingkungan hidup bahwa ...</p>',
                    ['Manusia dapat hidup sendiri tanpa tumbuhan dan air bersih', 'Kerusakan satu unsur alam akan berdampak pada kehidupan manusia dan makhluk lain', 'Hewan liar tidak memiliki peran di ekosistem', 'Sampah plastik akan hilang sendiri tanpa dikelola'],
                    1,
                    '<p>Hukum sebab-akibat yang saling bergantung menyadarkan kita bahwa manusia, hewan, tumbuhan, dan alam saling terhubung sehingga harus dijaga bersama.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan hubungan antara sikap hidup sederhana (tidak serakah) dengan pelestarian lingkungan menurut pandangan Buddhis!</p>',
                    'Sikap hidup sederhana membantu mengurangi konsumsi berlebihan dan sampah. Dengan mengendalikan keserakahan (Lobha), manusia mengambil sumber daya alam secukupnya sehingga kelestarian alam tetap terjaga.',
                    [
                        ['keyword' => 'sederhana', 'weight' => 1],
                        ['keyword' => 'serakah', 'weight' => 1],
                        ['keyword' => 'konsumsi', 'weight' => 1],
                        ['keyword' => 'lingkungan', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Pengendalian nafsu keserakahan mendorong gaya hidup hemat energi, minim sampah, dan ramah lingkungan.</p>'
                ),
                $this->essay(
                    '<p>Berikan dua contoh penerapan ajaran Dhamma untuk menjaga kerukunan di lingkungan masyarakat yang beragam!</p>',
                    'Ikut serta dalam kerja bakti lingkungan bersama warga yang berbeda latar belakang serta bersikap ramah dan menghormati tetangga yang sedang merayakan hari raya agamanya.',
                    [
                        ['keyword' => 'kerja bakti', 'weight' => 1],
                        ['keyword' => 'menghormati', 'weight' => 1],
                        ['keyword' => 'kerukunan', 'weight' => 1],
                        ['keyword' => 'tetangga', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Sikap Metta, Karuna, dan penghormatan terhadap keberagaman menjadi kunci terwujudnya masyarakat yang damai dan rukun.</p>'
                ),
            ]
        );
    }
}
