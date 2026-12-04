<?php

namespace Database\Seeders\BankSoal;

use App\Enums\QuestionType;
use Illuminate\Database\Seeder;
use InvalidArgumentException;

class KhonghucuMulokFillSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedKhonghucu();
        $this->seedBahasaDaerah();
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

    private function seedKhonghucu(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 1,
            slug: 'pendidikan-agama-khonghucu-kelas-1-hormat-orang-tua',
            title: 'Hormat dan Sayang kepada Orang Tua',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 1 SD tentang berbakti kepada ayah dan ibu, menyapa dengan sopan, dan bersyukur kepada Tian.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Sebelum berangkat ke sekolah, sikap anak yang hormat kepada ayah dan ibu adalah ...</p>',
                    ['Langsung lari keluar rumah', 'Berpamitan dan mencium tangan orang tua', 'Berteriak di depan pintu', 'Menunggu di halaman tanpa bicara'],
                    1,
                    '<p>Anak yang hormat selalu <strong>berpamitan</strong> kepada orang tua dengan sopan sebelum berangkat ke sekolah.</p>'
                ),
                $this->mc(
                    '<p>Ketika ibu memanggil untuk membantu merapikan mainan, kita sebaiknya ...</p>',
                    ['Pura-pura tidak mendengar', 'Segera datang dan membantu dengan senang hati', 'Menyuruh adik yang melakukannya', 'Menangis agar tidak disuruh'],
                    1,
                    '<p>Membantu orang tua di rumah dengan senang hati adalah tanda anak yang berbakti.</p>'
                ),
                $this->mc(
                    '<p>Sebelum makan makanan yang sudah disiapkan ibu, kita sebaiknya berdoa sebagai tanda syukur kepada ...</p>',
                    ['Teman sebangku', 'Tian (Tuhan Yang Maha Esa)', 'Mainan baru', 'Tetangga sebelah'],
                    1,
                    '<p>Umat Khonghucu bersyukur kepada <strong>Tian</strong> atas rezeki makanan dan kasih sayang orang tua.</p>'
                ),
                $this->mc(
                    '<p>Cara berbicara yang baik kepada ayah dan ibu adalah menggunakan kata-kata yang ...</p>',
                    ['Keras dan membentak', 'Lembut dan sopan', 'Cepat dan tidak jelas', 'Kasar saat sedang kesal'],
                    1,
                    '<p>Berbicara dengan nada <strong>lembut dan sopan</strong> membuat orang tua merasa dihormati.</p>'
                ),
                $this->mc(
                    '<p>Jika ayah atau ibu memberi hadiah atau makanan, kata yang sebaiknya kita ucapkan adalah ...</p>',
                    ['Terima kasih', 'Sudah biasa', 'Kurang banyak', 'Biarkan saja'],
                    0,
                    '<p>Mengucapkan <strong>terima kasih</strong> menunjukkan rasa syukur dan hormat kepada orang yang memberi.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua perbuatan baik yang bisa kamu lakukan di rumah untuk membahagiakan ayah dan ibu!</p>',
                    'Membantu ibu di rumah, merapikan mainan sendiri, dan mendengarkan nasihat ayah dan ibu dengan baik.',
                    [
                        ['keyword' => 'merapikan', 'weight' => 1],
                        ['keyword' => 'mendengarkan', 'weight' => 1],
                        ['keyword' => 'nasihat', 'weight' => 1],
                        ['keyword' => 'membantu', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Merapikan barang sendiri, membantu pekerjaan ringan, dan patuh pada nasihat membuat orang tua bahagia.</p>'
                ),
                $this->essay(
                    '<p>Apa yang harus kamu lakukan jika tidak sengaja berbuat salah kepada orang tua atau kakak di rumah?</p>',
                    'Segera mengakui kesalahan, meminta maaf dengan tulus, dan berusaha tidak mengulangi lagi.',
                    [
                        ['keyword' => 'mengakui', 'weight' => 1],
                        ['keyword' => 'maaf', 'weight' => 1],
                        ['keyword' => 'tulus', 'weight' => 1],
                        ['keyword' => 'tidak mengulangi', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Anak yang baik berani mengakui kesalahan dan segera meminta maaf dengan hati yang tulus.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 2,
            slug: 'pendidikan-agama-khonghucu-kelas-2-jujur-sopan-santun',
            title: 'Sikap Jujur dan Sopan Santun',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 2 SD tentang berkata jujur, menepati janji, dan tata krama di rumah serta sekolah.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Saat bermain di kelas, Dani tidak sengaja menjatuhkan penggaris milik Sinta hingga patah. Sikap jujur yang harus dilakukan Dani adalah ...</p>',
                    ['Menyembunyikan penggaris di kolong meja', 'Menuduh teman lain yang menjatuhkan', 'Mengakui perbuatannya dan meminta maaf kepada Sinta', 'Diam saja lalu pulang lebih cepat'],
                    2,
                    '<p>Bersikap <strong>jujur</strong> berarti berani berkata apa adanya dan bertanggung jawab atas perbuatan sendiri.</p>'
                ),
                $this->mc(
                    '<p>Jika sudah berjanji akan mengembalikan buku cerita milik teman pada hari Senin, maka kita harus ...</p>',
                    ['Mengembalikannya tepat waktu pada hari Senin', 'Menyimpannya sampai diminta kembali', 'Meminjamkannya lagi ke orang lain', 'Melupakannya karena sudah selesai dibaca'],
                    0,
                    '<p>Menepati janji membuat teman percaya kepada kita. Ini adalah bagian dari sifat jujur.</p>'
                ),
                $this->mc(
                    '<p>Ketika melewati ruang guru atau berjalan di depan orang yang lebih tua, sikap sopan yang benar adalah ...</p>',
                    ['Berlari kencang sambil berteriak', 'Membungkukkan badan sedikit dan mengucapkan permisi', 'Berjalan sambil mendorong teman', 'Memandang ke arah lain tanpa menyapa'],
                    1,
                    '<p>Menundukkan badan sedikit dan mengucapkan permisi merupakan tata krama baik saat melewati orang yang lebih tua.</p>'
                ),
                $this->mc(
                    '<p>Saat teman-teman sedang berbaris antre di kantin sekolah, perilaku yang tertib adalah ...</p>',
                    ['Menyerobot barisan paling depan', 'Berdiri rapi di barisan belakang dan menunggu giliran', 'Mendorong teman agar cepat maju', 'Berteriak memanggil penjual dari jauh'],
                    1,
                    '<p>Mau <strong>antre dengan tertib</strong> menunjukkan sikap sopan dan menghormati hak teman lain.</p>'
                ),
                $this->mc(
                    '<p>Ketika guru sedang menjelaskan pelajaran di depan kelas, murid yang sopan akan ...</p>',
                    ['Mengobrol dengan teman sebangku', 'Mendengarkan dengan tenang dan penuh perhatian', 'Bermain pensil dan penghapus di meja', 'Menggambar di buku tanpa izin'],
                    1,
                    '<p>Mendengarkan guru dengan tenang adalah wujud rasa hormat kepada orang yang mengajarkan kebaikan dan ilmu.</p>'
                ),
                $this->essay(
                    '<p>Mengapa kita harus membiasakan diri berkata jujur kepada orang tua, guru, dan teman?</p>',
                    'Karena berkata jujur membuat kita dipercaya orang lain, disayang Tuhan dan teman, serta hati terasa tenang.',
                    [
                        ['keyword' => 'dipercaya', 'weight' => 1],
                        ['keyword' => 'tenang', 'weight' => 1],
                        ['keyword' => 'disayang', 'weight' => 1],
                        ['keyword' => 'jujur', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kejujuran mendatangkan kepercayaan dari orang sekitar dan membuat hati kita tenang karena tidak menyembunyikan kebohongan.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan dua contoh sikap sopan santun yang dapat kamu tunjukkan kepada guru di sekolah!</p>',
                    'Memberi salam dengan sopan saat bertemu guru, hormat, dan mendengarkan dengan tenang ketika guru mengajar di kelas.',
                    [
                        ['keyword' => 'salam', 'weight' => 1],
                        ['keyword' => 'mendengarkan', 'weight' => 1],
                        ['keyword' => 'sopan', 'weight' => 1],
                        ['keyword' => 'hormat', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Menyapa dengan salam, mendengarkan saat diajar, dan mengerjakan tugas dengan rapi merupakan sikap hormat kepada guru.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 3,
            slug: 'pendidikan-agama-khonghucu-kelas-3-nabi-kongzi-sembahyang',
            title: 'Mengenal Nabi Kongzi dan Tata Cara Sembahyang',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 3 SD tentang keteladanan Nabi Kongzi sejak kecil, salam hormat, dan sikap saat bersembahyang.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam agama Khonghucu, nabi agung yang menjadi teladan utama dalam belajar dan berbudi pekerti adalah ...</p>',
                    ['Nabi Kongzi', 'Zengzi', 'Yan Hui', 'Mengzi'],
                    0,
                    '<p><strong>Nabi Kongzi</strong> adalah nabi besar dalam agama Khonghucu yang sejak kecil gemar belajar dan rajin bertanya.</p>'
                ),
                $this->mc(
                    '<p>Sejak masih anak-anak, Nabi Kongzi sering bermain sambil menirukan kegiatan yang rapi dan penuh hormat, yaitu ...</p>',
                    ['Bertengkar di jalanan', 'Menata alat upacara sembahyang', 'Berburu hewan di hutan', 'Mengganggu anak lain'],
                    1,
                    '<p>Nabi Kongzi sejak kecil menyukai tata krama dan senang menirukan tata cara menata peralatan upacara sembahyang dengan rapi.</p>'
                ),
                $this->mc(
                    '<p>Saat bertemu sesama umat Khonghucu, salam hormat yang dilakukan dengan merangkapkan tangan di depan dada disebut ...</p>',
                    ['Baoquan atau Gongshou', 'Lari cepat', 'Tepuk tangan', 'Berjabat kaki'],
                    0,
                    '<p>Sikap tangan merangkap di depan dada disebut <strong>Baoquan</strong> (atau Gongshou) yang melambangkan persaudaraan dan rasa hormat.</p>'
                ),
                $this->mc(
                    '<p>Sikap tubuh dan hati yang benar ketika sedang bersembahyang kepada Tian di Lithang atau di altar rumah adalah ...</p>',
                    ['Bercanda dan menoleh ke sana kemari', 'Tenang, rapi, dan memusatkan pikiran dengan tulus', 'Berlari mengelilingi ruangan', 'Makan camilan sambil duduk'],
                    1,
                    '<p>Saat bersembahyang kita harus bersikap <strong>tenang, rapi, dan tulus</strong> sebagai tanda hormat kepada Tian.</p>'
                ),
                $this->mc(
                    '<p>Ketika teman bertanya tentang pelajaran atau ajaran kebaikan, teladan Nabi Kongzi mengajarkan kita untuk ...</p>',
                    ['Menyimpan ilmu untuk diri sendiri saja', 'Rajin belajar dan mau berbagi pengetahuan dengan ramah', 'Mengejek teman yang belum mengerti', 'Menolak belajar jika sudah bisa membaca'],
                    1,
                    '<p>Nabi Kongzi tidak pernah bosan belajar dan selalu sabar membimbing siapa saja yang ingin mengetahui kebaikan.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua sifat baik dari Nabi Kongzi yang dapat ditiru oleh siswa kelas 3 SD!</p>',
                    'Rajin belajar sejak kecil, gemar bertanya tentang hal baik, serta selalu bersikap sopan dan menghormati orang tua.',
                    [
                        ['keyword' => 'belajar', 'weight' => 1],
                        ['keyword' => 'bertanya', 'weight' => 1],
                        ['keyword' => 'sopan', 'weight' => 1],
                        ['keyword' => 'hormat', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Keteladanan Nabi Kongzi meliputi semangat belajar sepanjang waktu, rendah hati mau bertanya, dan menjaga sopan santun.</p>'
                ),
                $this->essay(
                    '<p>Apa saja persiapan yang perlu kita lakukan sebelum bersembahyang kepada Tian?</p>',
                    'Membersihkan diri agar rapi, memakai pakaian yang sopan, dan menenangkan hati serta pikiran agar khusyuk.',
                    [
                        ['keyword' => 'bersih', 'weight' => 1],
                        ['keyword' => 'rapi', 'weight' => 1],
                        ['keyword' => 'tenang', 'weight' => 1],
                        ['keyword' => 'tulus', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kebersihan badan, kerapian pakaian, dan ketenangan hati membantu kita bersembahyang dengan penuh hormat kepada Tian.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 5,
            slug: 'pendidikan-agama-khonghucu-kelas-5-delapan-kebajikan-ba-de',
            title: 'Delapan Kebajikan (Ba De) dalam Kehidupan',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 5 SD tentang delapan nilai moral Ba De dan penerapannya di keluarga maupun sekolah.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Khonghucu, Delapan Kebajikan yang menjadi pedoman moral umat disebut ...</p>',
                    ['Wu Chang', 'Ba De', 'Si Shu', 'Wu Jing'],
                    1,
                    '<p><strong>Ba De</strong> artinya Delapan Kebajikan: Xiao, Ti, Zhong, Xin, Li, Yi, Lian, dan Chi.</p>'
                ),
                $this->mc(
                    '<p>Sikap rendah hati dan menghormati kakak, saudara yang lebih tua, maupun sesama dalam Delapan Kebajikan disebut ...</p>',
                    ['Ti', 'Lian', 'Chi', 'Yi'],
                    0,
                    '<p><strong>Ti</strong> adalah kasih sayang dan rasa hormat kepada kakak serta saudara atau orang yang lebih tua.</p>'
                ),
                $this->mc(
                    '<p>Nilai kebajikan <strong>Lian</strong> (suci hati dan tidak serakah) ditunjukkan oleh siswa kelas 5 melalui tindakan ...</p>',
                    ['Mengambil uang kembalian jajan yang bukan haknya', 'Mengembalikan barang temuan di sekolah kepada pemiliknya', 'Meminta bagian kue paling besar dengan memaksa', 'Menyembunyikan alat tulis teman'],
                    1,
                    '<p><strong>Lian</strong> mengajarkan kebersihan hati sehingga kita tidak tamak dan tidak mengambil sesuatu yang bukan milik kita.</p>'
                ),
                $this->mc(
                    '<p>Salah satu nilai dalam Ba De adalah <strong>Chi</strong>, yang berarti ...</p>',
                    ['Senang menumpuk harta benda', 'Tahu malu apabila berbuat salah atau melanggar kebaikan', 'Selalu ingin menang sendiri', 'Berani melanggar aturan kelas'],
                    1,
                    '<p><strong>Chi</strong> (rasa malu berbuat salah) menjaga seseorang agar menjauhi perbuatan tercela dan segera memperbaiki diri bila keliru.</p>'
                ),
                $this->mc(
                    '<p>Menjalankan tugas piket kelas dengan sungguh-sungguh meski tidak diawasi guru mencerminkan nilai kebajikan ...</p>',
                    ['Zhong (kesetiaan dan kesungguhan hati)', 'Iri hati', 'Bermalas-malasan', 'Mencari pujian'],
                    0,
                    '<p><strong>Zhong</strong> berarti setia, tulus, dan bersungguh-sungguh menjalankan tugas atau tanggung jawab yang diberikan.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan empat dari delapan nilai kebajikan dalam <strong>Ba De</strong> beserta artinya secara singkat!</p>',
                    'Xiao artinya berbakti kepada orang tua, Ti artinya menghormati saudara yang lebih tua, Zhong artinya setia dan tulus, dan Xin artinya dapat dipercaya.',
                    [
                        ['keyword' => 'xiao', 'weight' => 1],
                        ['keyword' => 'ti', 'weight' => 1],
                        ['keyword' => 'zhong', 'weight' => 1],
                        ['keyword' => 'xin', 'weight' => 1],
                        ['keyword' => 'bakti', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Delapan nilai Ba De adalah Xiao (bakti), Ti (rendah hati/hormat saudara), Zhong (setia), Xin (dapat dipercaya), Li (susila), Yi (kebenaran), Lian (suci hati), dan Chi (tahu malu).</p>'
                ),
                $this->essay(
                    '<p>Berikan satu contoh penerapan sifat <strong>Lian</strong> dan satu contoh sifat <strong>Chi</strong> bagi anak sekolah dasar!</p>',
                    'Penerapan Lian adalah jujur mengembalikan uang lebih saat membeli jajan atau barang yang ditemukan, sedangkan penerapan Chi adalah merasa malu jika menyontek saat ulangan.',
                    [
                        ['keyword' => 'mengembalikan', 'weight' => 1],
                        ['keyword' => 'malu', 'weight' => 1],
                        ['keyword' => 'menyontek', 'weight' => 1],
                        ['keyword' => 'jujur', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Lian menjaga kita dari sikap serakah, sementara Chi mencegah kita melakukan hal curang seperti menyontek.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 6,
            slug: 'pendidikan-agama-khonghucu-kelas-6-zhong-shu-harmoni',
            title: 'Prinsip Zhong-Shu dan Harmoni dalam Keberagaman',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 6 SD mengenai prinsip kesetiaan (Zhong), tenggang rasa (Shu), dan hidup rukun (He).',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Ajaran inti Nabi Kongzi yang dirangkum oleh muridnya Zengzi sebagai satu benang merah kebajikan adalah ...</p>',
                    ['Zhong dan Shu', 'Kaya dan terkenal', 'Cepat dan menang', 'Diam dan pasrah'],
                    0,
                    '<p>Zengzi menjelaskan bahwa ajaran Guru Kongzi terangkum dalam <strong>Zhong</strong> (ketulusan dan kesetiaan hati) serta <strong>Shu</strong> (tenggang rasa).</p>'
                ),
                $this->mc(
                    '<p>Dalam ajaran Khonghucu, hidup rukun dan harmonis di tengah perbedaan pendapat tanpa ikut melakukan hal buruk dikenal dengan istilah ...</p>',
                    ['He (harmoni)', 'Pertengkaran', 'Persaingan', 'Kesombongan'],
                    0,
                    '<p><strong>He</strong> berarti keharmonisan. Nabi Kongzi mengajarkan bahwa orang berbudi hidup rukun dengan sesama meskipun memiliki perbedaan.</p>'
                ),
                $this->mc(
                    '<p>Contoh penerapan sikap <strong>Shu</strong> (tenggang rasa) ketika melihat teman sekelas yang berbeda suku atau agama sedang berdoa adalah ...</p>',
                    ['Menertawakan cara berdoanya', 'Menjaga ketenangan dan menghormati ibadahnya', 'Mengajak mengobrol dengan suara keras', 'Memaksanya mengikuti cara kita'],
                    1,
                    '<p>Menghormati teman yang sedang beribadah menunjukkan tenggang rasa karena kita juga ingin dihormati saat bersembahyang.</p>'
                ),
                $this->mc(
                    '<p>Saat kelompok belajar berdiskusi menentukan tema tugas, sikap harmonis yang tepat adalah ...</p>',
                    ['Memaksa semua teman setuju pada pendapat kita', 'Mendengarkan pendapat teman lalu bermusyawarah mencari kesepakatan', 'Keluar dari kelompok jika usul ditolak', 'Membiarkan satu orang saja yang bekerja'],
                    1,
                    '<p>Bermusyawarah dengan kepala dingin membantu menjaga keharmonisan sekaligus menghasilkan keputusan terbaik bagi bersama.</p>'
                ),
                $this->mc(
                    '<p>Makna ungkapan kebijaksanaan <em>"Rukun meski berbeda, tidak sekadar ikut-ikutan"</em> bagi siswa kelas 6 adalah ...</p>',
                    ['Tetap berteman baik dengan semua orang tetapi berani menolak ajakan berbuat curang', 'Harus selalu mengikuti semua kemauan teman meski salah', 'Hanya mau berteman dengan orang yang sifatnya persis sama', 'Menjauhi teman yang punya hobi berbeda'],
                    0,
                    '<p>Seorang siswa berbudi luhur menjalin persahabatan yang rukun dengan siapa saja, tetapi tetap berpegang teguh pada kebenaran.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan perbedaan antara sikap <strong>Zhong</strong> dan <strong>Shu</strong> menurut ajaran Khonghucu!</p>',
                    'Zhong berarti kesetiaan dan ketulusan hati melakukan yang terbaik dengan penuh tanggung jawab, sedangkan Shu berarti tenggang rasa atau menempatkan diri pada posisi orang lain.',
                    [
                        ['keyword' => 'setia', 'weight' => 1],
                        ['keyword' => 'tulus', 'weight' => 1],
                        ['keyword' => 'tenggang rasa', 'weight' => 1],
                        ['keyword' => 'orang lain', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Zhong berfokus pada ketulusan hati dan tanggung jawab diri, sedangkan Shu berfokus pada empati terhadap perasaan orang lain.</p>'
                ),
                $this->essay(
                    '<p>Bagaimana cara menjaga kerukunan dengan teman di sekolah yang memiliki agama dan kebiasaan berbeda?</p>',
                    'Dengan saling menghormati, tidak mengejek perbedaan, mau mendengarkan saat berdiskusi, serta bekerja sama dalam piket kelas agar tetap rukun.',
                    [
                        ['keyword' => 'menghormati', 'weight' => 1],
                        ['keyword' => 'tidak mengejek', 'weight' => 1],
                        ['keyword' => 'kerja sama', 'weight' => 1],
                        ['keyword' => 'rukun', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Rasa saling hormat, empati, dan kerja sama menjadi kunci keharmonisan di sekolah yang beragam.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 8,
            slug: 'pendidikan-agama-khonghucu-kelas-8-kitab-lunyu-daxue',
            title: 'Ajaran Kitab Lun Yu dan Da Xue',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 8 SMP tentang pesan pembelajaran dalam Kitab Lun Yu dan delapan tahap pembinaan diri dalam Kitab Da Xue.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Kitab suci dalam kelompok Si Shu yang berisi catatan percakapan Nabi Kongzi bersama para muridnya mengenai kebajikan dan tata cara belajar adalah ...</p>',
                    ['Lun Yu (Sabda Suci)', 'Zhong Yong', 'Meng Zi', 'Shi Jing'],
                    0,
                    '<p><strong>Lun Yu</strong> (Sabda Suci) menghimpun dialog dan nasihat Nabi Kongzi dengan para murid tentang moral, belajar, dan kepemimpinan.</p>'
                ),
                $this->mc(
                    '<p>Pada bagian awal Kitab <strong>Da Xue</strong> (Ajaran Besar), dijelaskan bahwa dasar utama dari ketertiban keluarga, masyarakat, dan dunia adalah ...</p>',
                    ['Kekayaan harta benda', 'Pembinaan diri (Xiu Shen)', 'Kekuatan pasukan perang', 'Jabatan yang tinggi'],
                    1,
                    '<p>Kitab Da Xue menegaskan bahwa dari pemimpin hingga rakyat biasa, semuanya harus menjadikan <strong>pembinaan diri (Xiu Shen)</strong> sebagai pokok utama.</p>'
                ),
                $this->mc(
                    '<p>Murid Nabi Kongzi bernama Zengzi memiliki kebiasaan memeriksa diri sendiri setiap hari dalam tiga hal, yaitu kesungguhan membantu orang lain, kejujuran dalam bersahabat, dan ...</p>',
                    ['Apakah ilmu yang diajarkan guru sudah dilatih dan diamalkan', 'Berapa banyak uang saku yang tersisa', 'Seberapa tinggi nilai teman sekelas', 'Berapa kali menang dalam permainan'],
                    0,
                    '<p>Dalam Lun Yu I.4, Zengzi memeriksa diri apakah sudah tulus berbuat untuk orang lain, jujur kepada sahabat, dan apakah pelajaran guru sudah dilatih dalam tindakan.</p>'
                ),
                $this->mc(
                    '<p>Dalam delapan tahap pembinaan diri (<em>Ba Tiao Mu</em>) pada Kitab Da Xue, tahap pertama yang dilakukan sebelum menyempurnakan pengetahuan adalah ...</p>',
                    ['Mengatur negara (Zhi Guo)', 'Menyelidiki hakikat sesuatu (Ge Wu)', 'Mendamaikan dunia (Ping Tian Xia)', 'Membanggakan diri'],
                    1,
                    '<p>Delapan tahap Da Xue berawal dari menyelidiki hakikat sesuatu (<strong>Ge Wu</strong>) agar pengetahuan menjadi benar dan niat menjadi lurus.</p>'
                ),
                $this->mc(
                    '<p>Pesan Nabi Kongzi dalam Lun Yu <em>"Belajar tanpa berpikir adalah sia-sia, sedangkan berpikir tanpa belajar adalah berbahaya"</em> mengajarkan siswa kelas 8 untuk ...</p>',
                    ['Menghafal catatan tanpa memahami artinya', 'Memadukan rajin membaca ilmu dengan merenungkan maknanya secara kritis', 'Berhenti membaca buku karena cukup berpikir saja', 'Menyalin tugas teman agar cepat selesai'],
                    1,
                    '<p>Belajar yang baik menuntut keseimbangan antara mencari pengetahuan dan mengolahnya dengan pemikiran yang jernih.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan makna kutipan dari Kitab Lun Yu berikut: <em>"Belajar dan selalu melatihnya, bukankah itu suatu kegembiraan?"</em> bagi pelajar SMP!</p>',
                    'Belajar bukan sekadar membaca teori, melainkan mempraktikkan ilmu dan kebajikan berulang kali dalam kehidupan sehari-hari sehingga menjadi kebiasaan baik yang menggembirakan.',
                    [
                        ['keyword' => 'melatih', 'weight' => 1],
                        ['keyword' => 'mempraktikkan', 'weight' => 1],
                        ['keyword' => 'kebiasaan', 'weight' => 1],
                        ['keyword' => 'sehari-hari', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Ilmu akan memberi manfaat dan kegembiraan sejati ketika terus dilatih serta diterapkan dalam perilaku sehari-hari.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan urutan tahap pembinaan diri dalam Kitab <strong>Da Xue</strong> mulai dari membina diri hingga mendamaikan dunia, lalu jelaskan mengapa membina diri menjadi dasarnya!</p>',
                    'Urutannya adalah membina diri (Xiu Shen), membereskan rumah tangga (Qi Jia), menertibkan negara (Zhi Guo), dan membawa damai dunia (Ping Tian Xia). Membina diri menjadi dasar karena kebaikan masyarakat bermula dari karakter pribadi yang lurus.',
                    [
                        ['keyword' => 'membina diri', 'weight' => 1],
                        ['keyword' => 'rumah tangga', 'weight' => 1],
                        ['keyword' => 'negara', 'weight' => 1],
                        ['keyword' => 'dunia', 'weight' => 1],
                        ['keyword' => 'dasar', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Da Xue mengajarkan bahwa ketertiban keluarga, negara, dan dunia tidak mungkin terwujud tanpa perbaikan moral pribadi terlebih dahulu.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'pendidikan-agama-khonghucu',
            gradeNumber: 9,
            slug: 'pendidikan-agama-khonghucu-kelas-9-etika-junzi-masyarakat',
            title: 'Etika Junzi dalam Kehidupan Bermasyarakat',
            description: 'Latihan Pendidikan Agama Khonghucu Kelas 9 SMP tentang karakter Junzi versus Xiao Ren, empat pantangan (Si Wu), dan tanggung jawab sosial.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam ajaran Nabi Kongzi, perbedaan mendasar antara seorang <strong>Junzi</strong> (pribadi berbudi luhur) dan <strong>Xiao Ren</strong> (pribadi picik) terletak pada ...</p>',
                    ['Junzi mengutamakan kebenaran (Yi), sedangkan Xiao Ren hanya mengejar keuntungan pribadi (Li)', 'Junzi selalu kaya raya, sedangkan Xiao Ren selalu miskin', 'Junzi tidak pernah belajar, sedangkan Xiao Ren banyak bicara', 'Junzi hanya tinggal di rumah, sedangkan Xiao Ren suka bekerja'],
                    0,
                    '<p>Dalam Lun Yu IV.16 disebutkan bahwa seorang <strong>Junzi</strong> memahami perkara kebenaran dan keadilan (Yi), sedangkan <strong>Xiao Ren</strong> hanya memikirkan keuntungan diri sendiri.</p>'
                ),
                $this->mc(
                    '<p>Empat pantangan pengendalian diri (<strong>Si Wu</strong>) yang diajarkan Nabi Kongzi kepada muridnya Yan Hui meliputi jangan melihat, jangan mendengar, jangan berbicara, dan jangan berbuat sesuatu yang ...</p>',
                    ['Menyusahkan teman dekat saja', 'Tidak sesuai dengan kesusilaan (Li)', 'Berbeda dengan hobi pribadi', 'Tidak mendatangkan uang'],
                    1,
                    '<p>Prinsip <strong>Si Wu</strong> mengajak manusia mengendalikan pancaindra dan perbuatan agar selalu selaras dengan kesusilaan (Li).</p>'
                ),
                $this->mc(
                    '<p>Di era media sosial, penerapan pantangan <em>"jangan berbicara yang tidak susila"</em> bagi remaja kelas 9 adalah ...</p>',
                    ['Menyebarkan gosip agar grup ramai', 'Memeriksa kebenaran informasi dan tidak menulis komentar kasar atau hoaks', 'Membuat akun anonim untuk mengejek orang lain', 'Membagikan rahasia teman di kolom komentar'],
                    1,
                    '<p>Menjaga ucapan baik secara lisan maupun di media digital merupakan wujud nyata penerapan kesusilaan (Li) dan kejujuran (Xin).</p>'
                ),
                $this->mc(
                    '<p>Ketika terjadi perbedaan pandangan dalam organisasi OSIS atau kegiatan masyarakat, sikap seorang Junzi adalah ...</p>',
                    ['Menghasut teman agar menolak hasil rapat', 'Mengutamakan kepentingan bersama, bersikap adil, dan mencari solusi damai', 'Meninggalkan tanggung jawab karena berbeda pendapat', 'Menyalahkan panitia lain di depan umum'],
                    1,
                    '<p>Seorang Junzi bersikap adil, terbuka pada musyawarah, dan menempatkan kepentingan bersama di atas ego pribadi.</p>'
                ),
                $this->mc(
                    '<p>Ajaran Khonghucu memandang hubungan manusia dengan alam semesta sebagai satu kesatuan yang serasi bersama Tian dan Bumi. Tanggung jawab sosial pelajar terhadap lingkungan adalah ...</p>',
                    ['Membuang sampah plastik ke sungai karena cepat hanyut', 'Menghemat air, mengurangi sampah, dan ikut menjaga kebersihan lingkungan', 'Memetik tanaman sekolah sesuka hati', 'Menyalakan lampu kelas sepanjang hari meski kosong'],
                    1,
                    '<p>Menjaga kelestarian lingkungan menunjukkan rasa syukur kepada Tian serta kepedulian terhadap kehidupan sesama.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan empat pantangan pengendalian diri (<strong>Si Wu</strong>) dalam ajaran Khonghucu dan berikan satu contoh penerapannya bagi pelajar saat menggunakan internet!</p>',
                    'Empat pantangan Si Wu adalah tidak melihat yang tidak susila, tidak mendengar yang tidak susila, tidak berbicara yang tidak susila, dan tidak berbuat yang tidak susila. Contohnya tidak menonton konten negatif serta tidak menyebar hoaks atau ujaran kebencian di media sosial.',
                    [
                        ['keyword' => 'melihat', 'weight' => 1],
                        ['keyword' => 'mendengar', 'weight' => 1],
                        ['keyword' => 'berbicara', 'weight' => 1],
                        ['keyword' => 'berbuat', 'weight' => 1],
                        ['keyword' => 'susila', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Pengendalian mata, telinga, lisan, dan tindakan dalam Si Wu sangat relevan untuk menjaga etika remaja di dunia nyata maupun digital.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan mengapa seorang pemimpin atau warga masyarakat perlu meneladani sikap <strong>Junzi</strong> yang mengutamakan kebenaran di atas keuntungan pribadi!</p>',
                    'Karena mengutamakan kebenaran menjaga keadilan, mencegah perbuatan curang atau korupsi, menumbuhkan kepercayaan masyarakat, dan menciptakan kehidupan sosial yang damai.',
                    [
                        ['keyword' => 'kebenaran', 'weight' => 1],
                        ['keyword' => 'keadilan', 'weight' => 1],
                        ['keyword' => 'kepercayaan', 'weight' => 1],
                        ['keyword' => 'damai', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Ketika masyarakat berpegang pada kebenaran dan keadilan, rasa saling percaya dan kedamaian bersama dapat terjaga dengan baik.</p>'
                ),
            ]
        );
    }

    private function seedBahasaDaerah(): void
    {
        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 1,
            slug: 'bahasa-daerah-kelas-1-sapaan-keluarga-jawa',
            title: 'Sapaan Keluarga dan Sopan Santun Basa Jawa',
            description: 'Latihan Bahasa Daerah (Basa Jawa) Kelas 1 SD tentang panggilan anggota keluarga dan kata sapaan sopan sehari-hari.',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam bahasa Jawa, sebutan untuk <strong>kakek atau nenek</strong> yang biasa digunakan anak-anak adalah ...</p>',
                    ['Simbah / Eyang', 'Adhi', 'Pakdhe', 'Kanca'],
                    0,
                    '<p><strong>Simbah</strong> atau <strong>Eyang</strong> adalah panggilan hormat dan akrab untuk kakek dan nenek dalam bahasa Jawa.</p>'
                ),
                $this->mc(
                    '<p>Ketika bertemu ibu guru pada pagi hari di halaman sekolah, sapaan bahasa Jawa yang sopan adalah ...</p>',
                    ['Sugeng dalu, Bu', 'Sugeng enjang, Bu', 'Matur nuwun, Bu', 'Sampun rampung, Bu'],
                    1,
                    '<p><strong>Sugeng enjang</strong> artinya selamat pagi. <em>Sugeng dalu</em> berarti selamat malam, dan <em>matur nuwun</em> berarti terima kasih.</p>'
                ),
                $this->mc(
                    '<p>Kata bahasa Jawa yang diucapkan untuk menyatakan <strong>terima kasih</strong> kepada ayah atau teman adalah ...</p>',
                    ['Nyuwun sewu', 'Matur nuwun', 'Sugeng sonten', 'Mangga'],
                    1,
                    '<p><strong>Matur nuwun</strong> adalah ungkapan terima kasih dalam bahasa Jawa.</p>'
                ),
                $this->mc(
                    '<p>Dalam keluarga Jawa, panggilan untuk <strong>kakak perempuan</strong> adalah ...</p>',
                    ['Mbak / Mbakyu', 'Mas / Kangmas', 'Simbah', 'Adhi'],
                    0,
                    '<p>Kakak perempuan dipanggil <strong>Mbak</strong> atau Mbakyu, sedangkan kakak laki-laki dipanggil <strong>Mas</strong> atau Kangmas.</p>'
                ),
                $this->mc(
                    '<p>Jika berjalan melewati orang tua yang sedang duduk di teras rumah, kalimat permisi yang sopan dalam bahasa Jawa adalah ...</p>',
                    ['Awas minggir!', 'Ndherek langkung, Pak, Bu', 'Kula arep turu', 'Aja ngalang-alangi'],
                    1,
                    '<p><strong>Ndherek langkung</strong> berarti permisi numpang lewat, diucapkan dengan sopan sambil sedikit menunduk.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan arti dari dua ungkapan bahasa Jawa berikut: <strong>"Sugeng enjang"</strong> dan <strong>"Matur nuwun"</strong>!</p>',
                    'Sugeng enjang artinya selamat pagi, dan Matur nuwun artinya terima kasih.',
                    [
                        ['keyword' => 'selamat pagi', 'weight' => 1],
                        ['keyword' => 'terima kasih', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Sugeng enjang digunakan untuk menyapa pada pagi hari, sedangkan matur nuwun untuk berterima kasih.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan panggilan bahasa Jawa untuk anggota keluarga berikut: <strong>kakak laki-laki</strong>, <strong>kakak perempuan</strong>, dan <strong>kakek/nenek</strong>!</p>',
                    'Kakak laki-laki dipanggil Mas, kakak perempuan dipanggil Mbak, dan kakek atau nenek dipanggil Simbah atau Eyang.',
                    [
                        ['keyword' => 'mas', 'weight' => 1],
                        ['keyword' => 'mbak', 'weight' => 1],
                        ['keyword' => 'simbah', 'weight' => 1],
                        ['keyword' => 'eyang', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Dalam keluarga Jawa, anak memanggil kakak laki-laki Mas, kakak perempuan Mbak, serta kakek dan nenek dengan Simbah atau Eyang.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 2,
            slug: 'bahasa-daerah-kelas-2-permainan-hewan-sunda',
            title: 'Kaulinan Barudak dan Nama Hewan Basa Sunda',
            description: 'Latihan Bahasa Daerah (Basa Sunda) Kelas 2 SD tentang permainan tradisional anak Sunda dan mengenal nama hewan (sasatoan).',
            durationMinutes: 15,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Permainan tradisional Sunda yang dimainkan secara berbaris memanjang sambil bernyanyi lagu <em>"Oray-orayan luar-leor mapay sawah"</em> adalah ...</p>',
                    ['Congklak', 'Oray-orayan', 'Sondah', 'Gasing'],
                    1,
                    '<p><strong>Oray-orayan</strong> adalah permainan anak Sunda menyerupai ular panjang yang berjalan berkelok-kelok sambil bernyanyi bersama.</p>'
                ),
                $this->mc(
                    '<p>Dalam bahasa Sunda, nama hewan untuk <strong>burung</strong> adalah ...</p>',
                    ['Lauk', 'Manuk', 'Ucing', 'Munding'],
                    1,
                    '<p>Dalam basa Sunda, <strong>manuk</strong> artinya burung, <em>lauk</em> artinya ikan, <em>ucing</em> artinya kucing, dan <em>munding</em> artinya kerbau.</p>'
                ),
                $this->mc(
                    '<p>Kata bahasa Sunda <strong>"lauk"</strong> memiliki arti hewan yang hidup di air, yaitu ...</p>',
                    ['Kucing', 'Ayam', 'Ikan', 'Kambing'],
                    2,
                    '<p><strong>Lauk</strong> dalam bahasa Sunda berarti ikan, seperti <em>lauk emas</em> (ikan mas) atau <em>lauk lele</em>.</p>'
                ),
                $this->mc(
                    '<p>Permainan petak umpet di daerah Sunda di mana satu anak berjaga dan teman-teman lain bersembunyi disebut ...</p>',
                    ['Ucing sumput', 'Bebentengan', 'Engklek', 'Gatrik'],
                    0,
                    '<p><strong>Ucing sumput</strong> adalah permainan petak umpet dalam tradisi anak-anak Sunda.</p>'
                ),
                $this->mc(
                    '<p>Jika ingin meminta izin lewat atau bertanya dengan sopan kepada orang tua dalam bahasa Sunda, kata pembuka yang diucapkan adalah ...</p>',
                    ['Punten', 'Hatur nuhun', 'Mangga', 'Sami-sami'],
                    0,
                    '<p><strong>Punten</strong> berarti permisi atau maaf dalam bahasa Sunda, dan biasa dijawab dengan kata <em>Mangga</em> (silakan).</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua contoh permainan tradisional anak Sunda (<em>kaulinan barudak</em>) yang dimainkan bersama teman!</p>',
                    'Oray-orayan dan ucing sumput (atau bebentengan dan congklak).',
                    [
                        ['keyword' => 'oray', 'weight' => 1],
                        ['keyword' => 'ucing sumput', 'weight' => 1],
                        ['keyword' => 'bebentengan', 'weight' => 1],
                        ['keyword' => 'congklak', 'weight' => 1],
                    ],
                    0.4,
                    '<p>Kaulinan barudak seperti oray-orayan, ucing sumput, bebentengan, sondah, dan congklak melatih kekompakan dan keceriaan anak.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan arti bahasa Indonesia dari empat nama hewan bahasa Sunda berikut: <strong>ucing, manuk, lauk,</strong> dan <strong>munding</strong>!</p>',
                    'Ucing artinya kucing, manuk artinya burung, lauk artinya ikan, dan munding artinya kerbau.',
                    [
                        ['keyword' => 'kucing', 'weight' => 1],
                        ['keyword' => 'burung', 'weight' => 1],
                        ['keyword' => 'ikan', 'weight' => 1],
                        ['keyword' => 'kerbau', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Kosakata hewan dalam bahasa Sunda mudah diingat lewat lagu dan cerita anak sehari-hari.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 4,
            slug: 'bahasa-daerah-kelas-4-cerita-rakyat-krama',
            title: 'Cerita Rakyat Daerah dan Kosakata Krama',
            description: 'Latihan Bahasa Daerah Kelas 4 SD tentang pesan moral cerita rakyat Jawa-Sunda serta penggunaan kosakata krama untuk orang tua.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam cerita rakyat Sunda <strong>"Situ Bagendit"</strong>, tokoh Nyai Bagendit akhirnya tenggelam bersama hartanya karena memiliki sifat ...</p>',
                    ['Rajin menabung dan dermawan', 'Kikir, sombong, dan tidak mau menolong pengemis tua', 'Sabar menghadapi kesulitan', 'Rendah hati kepada semua warga'],
                    1,
                    '<p>Kisah Situ Bagendit mengajarkan bahwa sifat <strong>kikir dan sombong</strong> hanya membawa kerugian, sedangkan sikap suka berbagi membawa berkah.</p>'
                ),
                $this->mc(
                    '<p>Dalam legenda Jawa <strong>"Rawa Pening"</strong>, sosok anak kecil bernama Baru Klinting diusir oleh warga desa karena berpenampilan kumuh, kecuali oleh seorang nenek bernama Mbok Randa yang bersikap ...</p>',
                    ['Iri hati dan marah', 'Ramah dan mau memberi makan dengan tulus', 'Takut lalu menutup pintu', 'Ikut mengejek bersama warga'],
                    1,
                    '<p>Mbok Randa selamat dari banjir karena memperlakukan sesama dengan baik tanpa memandang penampilan luarnya.</p>'
                ),
                $this->mc(
                    '<p>Dalam kosakata krama inggil bahasa Jawa, kata untuk bagian tubuh <strong>"tangan"</strong> milik orang tua atau kakek adalah ...</p>',
                    ['Suku', 'Asta', 'Rikma', 'Paningal'],
                    1,
                    '<p><strong>Asta</strong> adalah krama inggil dari tangan. <em>Suku</em> (atau ampeyan) untuk kaki, <em>rikma</em> untuk rambut, dan <em>paningal</em> untuk mata.</p>'
                ),
                $this->mc(
                    '<p>Jika ingin bertanya dengan sopan kepada ibu guru dalam bahasa Jawa, ungkapan yang tepat untuk kata <strong>"bertanya"</strong> adalah ...</p>',
                    ['Nyuwun pirsa', 'Njaluk ngerti', 'Arep takon', 'Kepingin weruh'],
                    0,
                    '<p><strong>Nyuwun pirsa</strong> adalah ungkapan krama yang halus saat kita hendak meminta penjelasan atau bertanya kepada orang yang dihormati.</p>'
                ),
                $this->mc(
                    '<p>Manakah kalimat bahasa Jawa krama yang tepat ketika berbicara kepada ayah bahwa rambut ayah sudah memutih?</p>',
                    ['Rambute Bapak wis putih.', 'Rikmanipun Bapak sampun pethak.', 'Sirahmu wis putih kabeh, Pak.', 'Kupinge Bapak sampun pethak.'],
                    1,
                    '<p>Untuk bagian tubuh orang tua digunakan kata krama inggil <strong>rikma</strong> (rambut), imbuhan <em>-ipun</em>, kata <em>sampun</em> (sudah), dan <em>pethak</em> (putih).</p>'
                ),
                $this->essay(
                    '<p>Sebutkan dua pesan moral yang dapat kita ambil dari cerita rakyat <strong>Situ Bagendit</strong> atau <strong>Rawa Pening</strong>!</p>',
                    'Kita tidak boleh bersikap kikir atau sombong kepada orang yang membutuhkan, serta harus menghormati dan menolong sesama tanpa memandang penampilan.',
                    [
                        ['keyword' => 'kikir', 'weight' => 1],
                        ['keyword' => 'sombong', 'weight' => 1],
                        ['keyword' => 'menolong', 'weight' => 1],
                        ['keyword' => 'menghormati', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Baik Situ Bagendit maupun Rawa Pening mengingatkan pentingnya kemurahan hati, kerendahan hati, dan sikap peduli terhadap sesama.</p>'
                ),
                $this->essay(
                    '<p>Tuliskan padanan kata krama inggil bahasa Jawa untuk kata: <strong>tangan</strong>, <strong>rambut</strong>, dan <strong>mata</strong>!</p>',
                    'Tangan adalah asta, rambut adalah rikma, dan mata adalah paningal (atau soca).',
                    [
                        ['keyword' => 'asta', 'weight' => 1],
                        ['keyword' => 'rikma', 'weight' => 1],
                        ['keyword' => 'paningal', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Mengenal kosakata krama inggil untuk anggota tubuh membantu anak berbicara sopan kepada orang tua dan guru.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 6,
            slug: 'bahasa-daerah-kelas-6-paribasan-pidato-dasar',
            title: 'Paribasan Jawa dan Struktur Pidato Dasar (Sesorah)',
            description: 'Latihan Bahasa Daerah (Basa Jawa) Kelas 6 SD tentang makna paribasan Jawa serta bagian-bagian pidato dasar atau sesorah.',
            durationMinutes: 20,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Arti dari paribasan Jawa <strong>"Rukun agawe santosa, crah agawe bubrah"</strong> adalah ...</p>',
                    ['Hidup rukun membuat kuat, sedangkan pertengkaran menyebabkan kehancuran', 'Bekerja sendiri lebih cepat daripada bersama teman', 'Orang kaya selalu disukai banyak tetangga', 'Berbicara keras lebih didengar oleh orang lain'],
                    0,
                    '<p>Paribasan ini mengingatkan pentingnya persatuan: <strong>rukun</strong> menjadikan kelompok kuat (<em>santosa</em>), sedangkan perselisihan (<em>crah</em>) menimbulkan perpecahan (<em>bubrah</em>).</p>'
                ),
                $this->mc(
                    '<p>Paribasan Jawa <strong>"Becik ketitik ala ketara"</strong> mengandung nasihat bahwa ...</p>',
                    ['Keburukan bisa disembunyikan selamanya', 'Perbuatan baik maupun perbuatan buruk pada akhirnya akan tampak jelas', 'Hanya orang tua yang tahu rahasia anak', 'Kerja cepat pasti menghasilkan nilai sempurna'],
                    1,
                    '<p><em>Becik ketitik</em> (yang baik akan tampak) dan <em>ala ketara</em> (yang buruk akan ketahuan) mendorong kita selalu berbuat jujur dan benar.</p>'
                ),
                $this->mc(
                    '<p>Dalam pidato bahasa Jawa (<strong>sesorah</strong>), bagian awal yang berisi ucapan salam seperti <em>"Sugeng enjang"</em> atau salam pembuka kepada hadirin disebut ...</p>',
                    ['Surasa basa', 'Salam pambuka', 'Wasana basa', 'Panutup'],
                    1,
                    '<p><strong>Salam pambuka</strong> mengawali pidato untuk menyapa dan menghormati seluruh pendengar yang hadir.</p>'
                ),
                $this->mc(
                    '<p>Bagian inti pidato bahasa Jawa yang menyampaikan pesan utama atau tujuan acara disebut ...</p>',
                    ['Salam pambuka', 'Purwaka basa', 'Surasa basa (isi)', 'Wasana basa'],
                    2,
                    '<p><strong>Surasa basa</strong> merupakan bagian isi pokok yang menjelaskan maksud dan pesan utama pidato.</p>'
                ),
                $this->mc(
                    '<p>Pada bagian akhir sesorah sebelum salam penutup, pembicara biasanya menyampaikan ucapan terima kasih atas perhatian hadirin dan permohonan maaf atas kekurangan ucapan. Bagian ini disebut ...</p>',
                    ['Wasana basa (panutup)', 'Purwaka basa', 'Pambuka', 'Paribasan'],
                    0,
                    '<p><strong>Wasana basa</strong> adalah bagian penutup pidato yang berisi simpulan singkat, ucapan terima kasih, dan permohonan maaf yang santun.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan arti paribasan Jawa <strong>"Alon-alon waton kelakon"</strong> dan berikan satu contoh penerapannya saat belajar!</p>',
                    'Artinya mengerjakan sesuatu dengan pelan, hati-hati, dan teliti asalkan terlaksana dengan baik. Contohnya membaca soal ujian dengan cermat sebelum menjawab agar tidak keliru.',
                    [
                        ['keyword' => 'hati-hati', 'weight' => 1],
                        ['keyword' => 'teliti', 'weight' => 1],
                        ['keyword' => 'terlaksana', 'weight' => 1],
                        ['keyword' => 'cermat', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Alon-alon waton kelakon bukan berarti malas, melainkan menekankan ketelitian dan kesabaran agar hasilnya tepat.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan empat bagian urutan struktur pidato bahasa Jawa (<strong>sesorah</strong>) dari awal hingga akhir!</p>',
                    'Salam pambuka, purwaka basa (ucapan syukur dan penghormatan), surasa basa (isi pidato), dan wasana basa (penutup serta salam penutup).',
                    [
                        ['keyword' => 'salam pambuka', 'weight' => 1],
                        ['keyword' => 'purwaka', 'weight' => 1],
                        ['keyword' => 'surasa', 'weight' => 1],
                        ['keyword' => 'wasana', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Susunan sesorah yang runtut memudahkan pendengar mengikuti ucapan pembicara dengan jelas dan tertib.</p>'
                ),
            ]
        );

        ExamSetSeederHelper::seed(
            subjectSlug: 'bahasa-daerah',
            gradeNumber: 9,
            slug: 'bahasa-daerah-kelas-9-biantara-aksara-daerah',
            title: 'Biantara Basa Sunda dan Aksara Sunda Baku',
            description: 'Latihan Bahasa Daerah (Basa Sunda) Kelas 9 SMP mengenai teknik biantara, struktur pidato Sunda, serta kaidah penulisan Aksara Sunda Baku.',
            durationMinutes: 25,
            sortOrder: 1,
            questions: [
                $this->mc(
                    '<p>Dalam tradisi berbicara di depan umum masyarakat Sunda, pidato berbahasa Sunda disebut <strong>biantara</strong>. Metode biantara yang dilakukan dengan menyiapkan catatan kecil berisi garis besar pokok pembicaraan disebut ...</p>',
                    ['Metode naskah', 'Metode apalan', 'Metode ekstemporan', 'Metode dadakan (impromptu)'],
                    2,
                    '<p><strong>Metode ekstemporan</strong> memakai catatan poin-poin penting sehingga pembicara tetap terarah namun luwes berkomunikasi dengan pendengar.</p>'
                ),
                $this->mc(
                    '<p>Ketika pembicara membuka biantara dengan salam khas Sunda <strong>"Sampurasun"</strong>, hadirin menjawab dengan ungkapan ...</p>',
                    ['Hatur nuhun', 'Rampes', 'Wilujeng', 'Mangga'],
                    1,
                    '<p>Salam <strong>Sampurasun</strong> yang berarti mohon izin atau doa kebaikan lazim dijawab dengan kata <strong>Rampes</strong> yang bermakna sama-sama atau selamat.</p>'
                ),
                $this->mc(
                    '<p>Dalam penyampaian biantara, tinggi rendah nada, jeda, serta irama pengucapan kalimat agar isi pidato terasa hidup disebut ...</p>',
                    ['Lentong (intonasi)', 'Pasang peta (ekspresi)', 'Tata busana', 'Eusi biantara'],
                    0,
                    '<p><strong>Lentong</strong> atau intonasi yang tepat membantu menegaskan pesan penting dalam biantara.</p>'
                ),
                $this->mc(
                    '<p>Dalam sistem penulisan <strong>Aksara Sunda Baku</strong>, jumlah huruf vokal mandiri (<em>aksara swara</em>) yaitu a, e, i, o, u, e taling, dan eu adalah ...</p>',
                    ['5 aksara', '7 aksara', '18 aksara', '23 aksara'],
                    1,
                    '<p>Aksara Sunda Baku memiliki <strong>7 aksara swara</strong> (a, é, i, o, u, e, eu) dan 23 aksara ngalagena.</p>'
                ),
                $this->mc(
                    '<p>Penanda bunyi (<em>rarangken</em>) dalam Aksara Sunda Baku yang berfungsi menghilangkan vokal /a/ pada aksara ngalagena sehingga menjadi konsonan mati adalah ...</p>',
                    ['Panghulu', 'Panyuku', 'Pamaeh', 'Paneuleung'],
                    2,
                    '<p><strong>Pamaeh</strong> (paten) mematikan vokal bawaan /a/ pada huruf konsonan, sedangkan <em>panghulu</em> mengubah bunyi menjadi /i/ dan <em>panyuku</em> menjadi /u/.</p>'
                ),
                $this->essay(
                    '<p>Sebutkan tiga bagian struktur <strong>biantara</strong> dalam bahasa Sunda beserta isi singkat masing-masing bagian!</p>',
                    'Bubuka berisi salam pembuka, puji syukur, dan sapaan kepada hadirin; Eusi berisi uraian pokok pesan atau tema biantara; Panutup berisi kesimpulan, permohonan maaf, ucapan terima kasih, dan salam penutup.',
                    [
                        ['keyword' => 'bubuka', 'weight' => 1],
                        ['keyword' => 'eusi', 'weight' => 1],
                        ['keyword' => 'panutup', 'weight' => 1],
                        ['keyword' => 'salam', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Struktur bubuka, eusi, dan panutup menjaga alur biantara tetap teratur, sopan, dan mudah dipahami pendengar.</p>'
                ),
                $this->essay(
                    '<p>Jelaskan fungsi tiga jenis tanda bunyi (<em>rarangken</em>) dalam Aksara Sunda Baku: <strong>panghulu</strong>, <strong>panyuku</strong>, dan <strong>pamaeh</strong>!</p>',
                    'Panghulu mengubah bunyi vokal dasar a menjadi i, panyuku mengubah bunyi vokal a menjadi u, dan pamaeh menghilangkan bunyi vokal pada aksara ngalagena agar menjadi konsonan akhir.',
                    [
                        ['keyword' => 'panghulu', 'weight' => 1],
                        ['keyword' => 'panyuku', 'weight' => 1],
                        ['keyword' => 'pamaeh', 'weight' => 1],
                        ['keyword' => 'vokal', 'weight' => 1],
                    ],
                    0.5,
                    '<p>Memahami rarangken sangat penting karena setiap aksara ngalagena pada dasarnya bervokal /a/ sebelum diberi penanda bunyi.</p>'
                ),
            ]
        );
    }
}
