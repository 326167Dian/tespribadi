<?php

namespace Database\Seeders;

use App\Models\ModulTes;
use Illuminate\Database\Seeder;

class ModulTesSeeder extends Seeder
{
    /**
     * Isi modul tes dan butir pertanyaannya.
     * Aman dijalankan ulang: pertanyaan lama pada modul yang sama diganti.
     */
    public function run(): void
    {
        foreach ($this->modul() as $data) {
            $butir = $data['butir'];
            unset($data['butir']);

            $modul = ModulTes::updateOrCreate(['kode' => $data['kode']], $data);
            $modul->pertanyaan()->delete();

            foreach ($butir as $i => $b) {
                $modul->pertanyaan()->create([
                    'urutan' => $i + 1,
                    'teks' => $b[0],
                    'dimensi' => $b[1],
                    'kutub' => $b[2] ?? null,
                    'terbalik' => $b[3] ?? false,
                ]);
            }
        }
    }

    private function modul(): array
    {
        return [
            [
                'kode' => 'kepribadian',
                'slug' => 'kepribadian',
                'nama' => 'Tes Kepribadian 16 Tipe',
                'tagline' => 'Kenali karakter dan kecenderungan alamimu.',
                'deskripsi' => 'Mengukur empat kecenderungan: sumber energi, cara menangkap informasi, cara memutuskan, dan gaya menjalani hidup. Hasilnya berupa satu dari 16 tipe kepribadian lengkap dengan persentase tiap dimensi.',
                'durasi_menit' => 7,
                'harga' => 49000,
                'urutan' => 1,
                'butir' => $this->butirKepribadian(),
            ],
            [
                'kode' => 'kekuatan',
                'slug' => 'kekuatan-karakter',
                'nama' => 'Tes Kekuatan Karakter',
                'tagline' => 'Temukan kekuatan dan potensi terbaikmu.',
                'deskripsi' => 'Memetakan 10 kekuatan karakter, lalu menunjukkan tiga kekuatan utama yang paling menonjol dan area yang masih bisa dikembangkan.',
                'durasi_menit' => 5,
                'harga' => 29000,
                'urutan' => 2,
                'butir' => $this->butirKekuatan(),
            ],
            [
                'kode' => 'purpose',
                'slug' => 'purpose-growth',
                'nama' => 'Tes Purpose & Growth',
                'tagline' => 'Apa yang memberi makna, dan bagaimana kamu bertumbuh?',
                'deskripsi' => 'Menilai empat area: makna hidup, kejelasan tujuan, pola pikir bertumbuh, dan keseimbangan hidup. Dilengkapi rencana pengembangan diri 30 hari.',
                'durasi_menit' => 4,
                'harga' => 29000,
                'urutan' => 3,
                'butir' => $this->butirPurpose(),
            ],
            [
                'kode' => 'muslim',
                'slug' => 'pengembangan-diri-muslim',
                'nama' => 'Muhasabah Pengembangan Diri Muslim',
                'tagline' => 'Refleksi diri untuk bertumbuh sebagai Muslim.',
                'deskripsi' => 'Alat muhasabah (introspeksi) pada lima area: ibadah, akhlak, ilmu, kepedulian sosial, serta amanah dan pengelolaan waktu. Bukan penilaian kadar iman, melainkan peta untuk memilih langkah perbaikan.',
                'durasi_menit' => 5,
                'harga' => 29000,
                'urutan' => 4,
                'butir' => $this->butirMuslim(),
            ],
        ];
    }

    /** [teks, dimensi, kutub] — kutub = huruf yang didukung bila responden setuju */
    private function butirKepribadian(): array
    {
        $ei = [
            ['Saya lebih bersemangat saat bersama banyak orang.', 'EI', 'E'],
            ['Setelah seharian bertemu banyak orang, saya butuh waktu sendiri untuk mengisi tenaga.', 'EI', 'I'],
            ['Saya suka ngobrol santai dengan banyak orang.', 'EI', 'E'],
            ['Saya lebih nyaman ngobrol mendalam dengan satu-dua orang daripada di keramaian.', 'EI', 'I'],
            ['Saya mudah memulai percakapan dengan orang baru.', 'EI', 'E'],
            ['Saya suka memikirkan sesuatu matang-matang sebelum menyampaikannya.', 'EI', 'I'],
            ['Saya menikmati aktivitas yang ramai dan sosial.', 'EI', 'E'],
            ['Akhir pekan yang tenang di rumah terasa menyenangkan bagi saya.', 'EI', 'I'],
            ['Saya cepat akrab di lingkungan baru.', 'EI', 'E'],
            ['Di acara yang ramai, saya cenderung menunggu orang lain menyapa lebih dulu.', 'EI', 'I'],
            ['Ide saya justru makin jelas setelah saya bicarakan dengan orang lain.', 'EI', 'E'],
            ['Saya lebih suka bekerja dengan tenang tanpa banyak interupsi.', 'EI', 'I'],
        ];
        $sn = [
            ['Saya lebih percaya pada fakta dan pengalaman nyata daripada firasat.', 'SN', 'S'],
            ['Saya sering membayangkan berbagai kemungkinan dan ide baru.', 'SN', 'N'],
            ['Saya suka petunjuk yang jelas dan langkah demi langkah.', 'SN', 'S'],
            ['Saya senang membahas konsep, makna, dan gambaran besar.', 'SN', 'N'],
            ['Saya memperhatikan detail kecil yang sering terlewat orang lain.', 'SN', 'S'],
            ['Saya sering melihat pola atau hubungan antarhal yang tidak dilihat orang lain.', 'SN', 'N'],
            ['Saya lebih tertarik pada hal praktis yang bisa langsung dipakai.', 'SN', 'S'],
            ['Saya cepat bosan dengan pekerjaan yang rutin dan berulang.', 'SN', 'N'],
            ['Saya cenderung memakai cara yang sudah terbukti berhasil.', 'SN', 'S'],
            ['Saya lebih tertarik pada "mengapa" sesuatu terjadi daripada "bagaimana" mengerjakannya.', 'SN', 'N'],
            ['Saya lebih fokus pada apa yang terjadi sekarang daripada kemungkinan di masa depan.', 'SN', 'S'],
            ['Saya sering memikirkan masa depan dan apa yang bisa terjadi.', 'SN', 'N'],
        ];
        $tf = [
            ['Saat memutuskan, saya mengutamakan logika dan data.', 'TF', 'T'],
            ['Saat memutuskan, saya mempertimbangkan perasaan orang yang terdampak.', 'TF', 'F'],
            ['Saya bisa memberi kritik secara langsung jika memang diperlukan.', 'TF', 'T'],
            ['Saya mudah merasakan suasana hati orang di sekitar saya.', 'TF', 'F'],
            ['Aturan yang adil harus berlaku sama untuk semua orang, tanpa pengecualian.', 'TF', 'T'],
            ['Menjaga keharmonisan hubungan lebih penting bagi saya daripada menang berdebat.', 'TF', 'F'],
            ['Dalam diskusi, saya lebih fokus mencari jawaban yang benar daripada menjaga suasana.', 'TF', 'T'],
            ['Saya sulit menolak permintaan orang lain walaupun sedang sibuk.', 'TF', 'F'],
            ['Saya menilai sebuah ide dari seberapa masuk akal, bukan dari siapa yang menyampaikannya.', 'TF', 'T'],
            ['Saya lebih tergerak oleh cerita pribadi daripada oleh angka statistik.', 'TF', 'F'],
            ['Saya tetap tenang dan objektif ketika orang lain sedang emosional.', 'TF', 'T'],
            ['Saya berusaha menyampaikan kritik sehalus mungkin agar tidak menyakiti.', 'TF', 'F'],
        ];
        $jp = [
            ['Saya suka membuat rencana dan jadwal sebelum mengerjakan sesuatu.', 'JP', 'J'],
            ['Saya lebih suka mengikuti arus dan menyesuaikan diri dengan keadaan.', 'JP', 'P'],
            ['Saya merasa lega ketika pekerjaan selesai jauh sebelum tenggat.', 'JP', 'J'],
            ['Saya sering mengerjakan tugas mendekati tenggat waktu.', 'JP', 'P'],
            ['Saya suka segala sesuatu tertata rapi dan teratur.', 'JP', 'J'],
            ['Saya senang membiarkan pilihan tetap terbuka selama mungkin.', 'JP', 'P'],
            ['Saya lebih nyaman jika keputusan sudah diambil daripada dibiarkan menggantung.', 'JP', 'J'],
            ['Saya mudah beralih ke hal baru yang lebih menarik di tengah jalan.', 'JP', 'P'],
            ['Saya terbiasa membuat daftar tugas dan mencentangnya satu per satu.', 'JP', 'J'],
            ['Jadwal yang terlalu kaku membuat saya merasa terkekang.', 'JP', 'P'],
            ['Perubahan rencana yang mendadak membuat saya kurang nyaman.', 'JP', 'J'],
            ['Saya menikmati spontanitas, misalnya pergi tanpa rencana.', 'JP', 'P'],
        ];

        // Selang-seling antar dimensi supaya tidak monoton.
        $hasil = [];
        for ($i = 0; $i < 12; $i++) {
            $hasil[] = $ei[$i];
            $hasil[] = $sn[$i];
            $hasil[] = $tf[$i];
            $hasil[] = $jp[$i];
        }

        return $hasil;
    }

    private function butirKekuatan(): array
    {
        $daftar = [
            'rasa_ingin_tahu' => [
                'Saya senang mempelajari hal baru walaupun tidak diwajibkan.',
                'Saya sering bertanya untuk memahami sesuatu lebih dalam.',
                'Saya senang membaca atau menonton hal-hal yang menambah wawasan.',
            ],
            'kreativitas' => [
                'Saya sering menemukan cara baru untuk menyelesaikan masalah.',
                'Orang lain sering meminta ide dari saya.',
                'Saya senang membuat sesuatu yang orisinal.',
            ],
            'keberanian' => [
                'Saya berani menyampaikan pendapat walaupun berbeda dengan mayoritas.',
                'Saya tetap melakukan hal yang benar walaupun berisiko tidak disukai.',
                'Saya berani mencoba tantangan baru meski belum pasti berhasil.',
            ],
            'ketekunan' => [
                'Saya menyelesaikan apa yang sudah saya mulai.',
                'Saya tetap berusaha walaupun hasilnya belum terlihat.',
                'Saya tidak mudah menyerah ketika menemui kesulitan.',
            ],
            'kejujuran' => [
                'Saya mengatakan yang sebenarnya walaupun tidak menguntungkan saya.',
                'Saya menepati janji yang sudah saya buat.',
                'Orang lain menganggap saya bisa dipercaya.',
            ],
            'kasih_sayang' => [
                'Saya senang membantu orang lain tanpa mengharapkan balasan.',
                'Saya peka ketika ada orang di sekitar saya yang sedang kesulitan.',
                'Saya meluangkan waktu untuk orang yang membutuhkan.',
            ],
            'kepemimpinan' => [
                'Saya bisa mengarahkan kelompok untuk mencapai tujuan bersama.',
                'Saya senang mengambil tanggung jawab ketika tidak ada yang memulai.',
                'Orang lain merasa terbantu saat saya memimpin.',
            ],
            'kerja_sama' => [
                'Saya mendahulukan kepentingan tim di atas kepentingan pribadi.',
                'Saya mudah bekerja sama dengan orang yang berbeda karakter.',
                'Saya mengerjakan bagian saya dengan baik dalam kerja kelompok.',
            ],
            'pengendalian_diri' => [
                'Saya bisa menahan diri saat sedang marah.',
                'Saya mampu menunda kesenangan demi tujuan yang lebih penting.',
                'Saya tetap menjaga kebiasaan baik walaupun sedang malas.',
            ],
            'syukur' => [
                'Saya sering menyadari hal-hal baik dalam hidup saya.',
                'Saya terbiasa berterima kasih kepada orang yang membantu saya.',
                'Saat mengalami kesulitan, saya tetap bisa melihat sisi baiknya.',
            ],
        ];

        return $this->selangSeling($daftar);
    }

    private function butirPurpose(): array
    {
        $daftar = [
            'makna' => [
                'Saya merasa hidup saya memiliki makna.',
                'Saya tahu apa yang benar-benar penting bagi saya.',
                'Kegiatan sehari-hari saya terasa berharga.',
                ['Saya sering merasa hidup saya hampa dan tanpa arah.', true],
                'Saya merasa keberadaan saya bermanfaat bagi orang lain.',
            ],
            'tujuan' => [
                'Saya punya tujuan yang jelas untuk satu tahun ke depan.',
                'Saya sudah menuliskan atau merencanakan langkah menuju tujuan saya.',
                'Saya tahu apa yang ingin saya capai dalam karier atau pendidikan.',
                ['Saya sering bingung harus fokus pada apa.', true],
                'Keputusan sehari-hari saya selaras dengan tujuan jangka panjang saya.',
            ],
            'pertumbuhan' => [
                'Saya percaya kemampuan saya bisa berkembang dengan latihan.',
                'Saya melihat kegagalan sebagai bahan belajar.',
                'Saya rutin meluangkan waktu untuk belajar keterampilan baru.',
                ['Saya menghindari tantangan karena takut gagal.', true],
                'Saya terbuka menerima masukan untuk memperbaiki diri.',
            ],
            'keseimbangan' => [
                'Saya punya cukup waktu untuk istirahat dan memulihkan tenaga.',
                'Saya mampu mengelola stres dengan cara yang sehat.',
                'Hubungan saya dengan keluarga dan teman dekat terjaga dengan baik.',
                ['Saya sering merasa kewalahan oleh tuntutan sehari-hari.', true],
                'Saya menjaga kesehatan tubuh melalui tidur, makan, dan gerak yang cukup.',
            ],
        ];

        return $this->selangSeling($daftar);
    }

    private function butirMuslim(): array
    {
        $daftar = [
            'ibadah' => [
                'Saya berusaha menjaga salat lima waktu tepat pada waktunya.',
                'Saya meluangkan waktu untuk membaca Al-Qur\'an secara rutin.',
                'Saya membiasakan zikir dan doa dalam aktivitas sehari-hari.',
                ['Saya sering menunda ibadah karena sibuk dengan urusan lain.', true],
                'Saya berusaha menambah ibadah sunah sesuai kemampuan.',
            ],
            'akhlak' => [
                'Saya berusaha menjaga lisan dari ghibah dan kata-kata yang menyakiti.',
                'Saya mudah memaafkan kesalahan orang lain.',
                'Saya berusaha bersikap rendah hati dalam pergaulan.',
                ['Saya sulit mengendalikan amarah saat tersinggung.', true],
                'Saya berusaha jujur dalam perkataan dan perbuatan.',
            ],
            'ilmu' => [
                'Saya rutin mempelajari ilmu agama, misalnya melalui kajian atau bacaan.',
                'Saya berusaha memahami makna ayat Al-Qur\'an yang saya baca.',
                'Saya terus mengembangkan ilmu yang bermanfaat untuk pekerjaan atau keluarga.',
                ['Saya jarang meluangkan waktu untuk menambah ilmu.', true],
                'Saya berusaha mengamalkan ilmu yang sudah saya ketahui.',
            ],
            'sosial' => [
                'Saya berusaha berbakti dan menjaga hubungan baik dengan orang tua dan keluarga.',
                'Saya peduli pada tetangga dan lingkungan sekitar.',
                'Saya menyisihkan sebagian rezeki untuk sedekah atau membantu sesama.',
                ['Saya kurang peduli pada keadaan orang-orang di sekitar saya.', true],
                'Saya menjaga silaturahmi dengan kerabat dan teman.',
            ],
            'amanah' => [
                'Saya mengelola waktu dengan baik untuk hal-hal yang bermanfaat.',
                'Saya menunaikan tanggung jawab pekerjaan dengan sungguh-sungguh.',
                'Saya mengelola keuangan dengan bijak dan menghindari pemborosan.',
                ['Saya sering membuang waktu untuk hal yang kurang bermanfaat.', true],
                'Saya berusaha menepati janji dan amanah yang diberikan kepada saya.',
            ],
        ];

        return $this->selangSeling($daftar);
    }

    /** Ubah [dimensi => [butir...]] menjadi daftar butir yang diselang-seling antardimensi. */
    private function selangSeling(array $daftar): array
    {
        $hasil = [];
        $maks = max(array_map('count', $daftar));
        for ($i = 0; $i < $maks; $i++) {
            foreach ($daftar as $dimensi => $butir) {
                if (! isset($butir[$i])) {
                    continue;
                }
                $b = $butir[$i];
                $hasil[] = is_array($b) ? [$b[0], $dimensi, null, $b[1]] : [$b, $dimensi, null, false];
            }
        }

        return $hasil;
    }
}
