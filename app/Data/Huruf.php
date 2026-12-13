<?php

namespace App\Data;

/**
 * Penjelasan tiap kutub dari empat dimensi kepribadian.
 * Dipakai untuk menyusun bab-bab laporan lengkap.
 */
class Huruf
{
    public const DIMENSI = [
        'EI' => ['judul' => 'Sumber Energi', 'kiri' => 'E', 'kanan' => 'I'],
        'SN' => ['judul' => 'Cara Menangkap Informasi', 'kiri' => 'S', 'kanan' => 'N'],
        'TF' => ['judul' => 'Cara Mengambil Keputusan', 'kiri' => 'T', 'kanan' => 'F'],
        'JP' => ['judul' => 'Gaya Menjalani Hidup', 'kiri' => 'J', 'kanan' => 'P'],
    ];

    public const DATA = [
        'E' => [
            'nama' => 'Ekstrovert',
            'singkat' => 'Mengisi tenaga lewat interaksi',
            'arti' => 'Energimu tumbuh saat berinteraksi. Kamu cenderung berpikir sambil berbicara, cepat bereaksi, dan merasa hidup ketika berada di tengah aktivitas bersama orang lain.',
            'pemulihan' => 'Saat lelah atau stres, kamu biasanya pulih dengan bercerita, keluar rumah, atau melakukan kegiatan bersama teman. Terlalu lama sendirian justru bisa membuatmu murung dan overthinking.',
            'komunikasi' => 'Kamu ekspresif dan spontan. Orang mudah tahu isi pikiranmu. Tantangannya: memberi ruang bagi orang yang butuh waktu berpikir sebelum menjawab, dan tidak langsung mengisi setiap jeda percakapan.',
            'pertemanan' => 'Lingkar pertemananmu cenderung luas dan beragam. Kamu sering menjadi penghubung yang mengenalkan satu orang dengan yang lain. Pastikan ada beberapa sahabat dekat yang benar-benar kamu rawat secara mendalam.',
        ],
        'I' => [
            'nama' => 'Introvert',
            'singkat' => 'Mengisi tenaga lewat waktu sendiri',
            'arti' => 'Energimu terisi saat menyendiri dan merenung. Kamu lebih suka memproses sesuatu di dalam kepala dulu sebelum berbicara, dan menikmati percakapan yang mendalam daripada basa-basi.',
            'pemulihan' => 'Saat lelah atau stres, kamu butuh waktu tenang untuk mengurai pikiran: membaca, berjalan sendiri, beribadah dengan khusyuk, atau sekadar diam. Ini bukan menghindar, tapi caramu mengisi ulang baterai.',
            'komunikasi' => 'Kamu cenderung mendengar dulu, lalu berbicara dengan kalimat yang sudah dipikirkan. Tantangannya: menyampaikan isi hati lebih cepat, supaya orang lain tidak salah mengira diammu sebagai tidak peduli.',
            'pertemanan' => 'Kamu memilih sedikit teman, tetapi sangat setia dan dalam. Kamu lebih nyaman bertemu satu-dua orang daripada berkumpul ramai. Beri tahu teman-temanmu bahwa butuh waktu sendiri bukan berarti menjauh.',
        ],
        'S' => [
            'nama' => 'Sensing',
            'singkat' => 'Fokus pada fakta dan pengalaman nyata',
            'arti' => 'Kamu menangkap informasi lewat pancaindra dan pengalaman langsung. Kamu realistis, teliti terhadap detail, dan lebih percaya pada apa yang sudah terbukti daripada teori.',
            'berpikir' => 'Kamu berpikir runtut dari fakta ke kesimpulan. Kamu cepat melihat apa yang perlu dikerjakan sekarang dan bagaimana caranya. Ide yang terlalu abstrak tanpa contoh nyata bisa terasa membingungkan bagimu.',
            'belajar' => 'Kamu belajar paling efektif lewat contoh konkret, praktik langsung, dan langkah yang berurutan. Catatan rapi, simulasi, dan latihan soal sangat membantumu.',
            'uang' => 'Kamu cenderung realistis soal uang: memperhatikan harga, membandingkan, dan menghindari risiko yang tidak jelas. Waspadai sikap terlalu hati-hati sampai melewatkan peluang yang sebenarnya masuk akal.',
        ],
        'N' => [
            'nama' => 'Intuition',
            'singkat' => 'Fokus pada pola dan kemungkinan',
            'arti' => 'Kamu menangkap informasi lewat pola, makna, dan kemungkinan. Kamu senang membayangkan masa depan, menghubungkan ide-ide, dan bertanya "bagaimana kalau...?"',
            'berpikir' => 'Kamu cepat melompat ke gambaran besar dan melihat hubungan yang tidak terlihat orang lain. Tantangannya: detail dan langkah eksekusi kadang terlewat karena pikiranmu sudah pindah ke ide berikutnya.',
            'belajar' => 'Kamu belajar paling efektif saat memahami konsep dan alasan di baliknya. Peta pikiran, diskusi, dan mengaitkan materi dengan hal yang kamu minati membuat belajarmu lebih bertenaga.',
            'uang' => 'Kamu tertarik pada peluang dan ide besar, termasuk dalam keuangan. Pastikan ide investasi atau usaha diuji dengan angka nyata, dan sisihkan dana darurat sebelum mengejar peluang baru.',
        ],
        'T' => [
            'nama' => 'Thinking',
            'singkat' => 'Memutuskan dengan logika dan keadilan',
            'arti' => 'Kamu mengambil keputusan berdasarkan logika, konsistensi, dan sebab-akibat. Kamu menghargai kejujuran yang lugas dan keadilan yang berlaku sama untuk semua.',
            'berpikir' => 'Saat memutuskan, kamu menimbang untung-rugi secara objektif. Kamu mampu tetap tenang dan menganalisis masalah ketika orang lain terbawa emosi.',
            'komunikasi' => 'Gaya bicaramu langsung ke inti dan berbasis fakta. Ini efisien, tetapi bisa terdengar dingin. Awali masukan dengan penghargaan, lalu sampaikan poin perbaikan.',
            'konflik' => 'Dalam konflik, kamu fokus mencari siapa yang benar dan solusi yang logis. Ingat bahwa orang lain sering butuh merasa didengar dulu sebelum siap membahas solusi.',
            'relasi' => 'Kamu menunjukkan sayang lewat tindakan nyata: membantu menyelesaikan masalah, memberi saran, dan bisa diandalkan. Pasanganmu mungkin juga butuh ungkapan perasaan yang diucapkan.',
        ],
        'F' => [
            'nama' => 'Feeling',
            'singkat' => 'Memutuskan dengan nilai dan empati',
            'arti' => 'Kamu mengambil keputusan dengan mempertimbangkan nilai-nilai dan dampaknya pada orang lain. Kamu peka, hangat, dan peduli pada keharmonisan.',
            'berpikir' => 'Saat memutuskan, kamu bertanya, "Apa dampaknya bagi orang-orang yang terlibat?" Kamu pandai membaca suasana dan kebutuhan orang lain.',
            'komunikasi' => 'Gaya bicaramu hangat dan menjaga perasaan. Tantangannya: tetap jujur dan jelas ketika harus menyampaikan hal yang tidak enak, supaya pesan pentingnya tidak hilang.',
            'konflik' => 'Kamu cenderung menghindari konflik demi menjaga hubungan. Ingat bahwa konflik yang disampaikan dengan baik justru bisa menyehatkan hubungan. Menunda terlalu lama membuat masalah menumpuk.',
            'relasi' => 'Kamu menunjukkan sayang lewat perhatian, kata-kata, dan kepekaan pada perasaan pasangan. Kamu mudah terluka oleh sikap dingin, jadi sampaikan kebutuhanmu secara terbuka, jangan hanya berharap dimengerti.',
        ],
        'J' => [
            'nama' => 'Judging',
            'singkat' => 'Hidup terencana dan teratur',
            'arti' => 'Kamu suka hidup yang terencana dan teratur. Kamu merasa tenang ketika keputusan sudah diambil, jadwal jelas, dan pekerjaan selesai tepat waktu.',
            'konflik' => 'Saat konflik, kamu ingin segera tuntas dan ada keputusan. Beri waktu bagi orang yang butuh memproses lebih lama, dan bedakan antara "harus selesai sekarang" dan "bisa dibahas lagi".',
            'keluarga' => 'Di rumah, kamu cenderung menjadi pengatur: jadwal, aturan, dan pembagian tugas. Ini memberi rasa aman, asal tetap ada ruang untuk kejutan dan kelonggaran bagi anggota keluarga.',
            'uang' => 'Kamu cocok dengan anggaran bulanan dan target menabung yang jelas. Kekuatan ini perlu dijaga dari sikap terlalu kaku hingga sulit menikmati rezeki yang sudah diusahakan.',
            'kerja' => 'Kamu bekerja paling baik dengan target, tenggat, dan rencana yang jelas. Kamu sering menjadi orang yang memastikan pekerjaan benar-benar selesai.',
        ],
        'P' => [
            'nama' => 'Perceiving',
            'singkat' => 'Hidup luwes dan spontan',
            'arti' => 'Kamu suka hidup yang luwes dan terbuka pada kemungkinan. Kamu mudah beradaptasi, menikmati spontanitas, dan tidak suka terkekang jadwal yang terlalu kaku.',
            'konflik' => 'Saat konflik, kamu cenderung luwes dan mencari jalan tengah. Hati-hati agar masalah penting tidak terus ditunda dengan alasan "nanti juga beres".',
            'keluarga' => 'Di rumah, kamu membawa suasana santai dan menyenangkan. Bekerja sama dengan pasangan atau anggota keluarga dalam membuat rutinitas sederhana akan membantu semua orang merasa aman.',
            'uang' => 'Kamu cenderung spontan dalam membelanjakan uang. Buat sistem otomatis, misalnya tabungan yang langsung terpotong di awal bulan, supaya fleksibilitasmu tidak menggerus rencana keuangan.',
            'kerja' => 'Kamu bekerja paling baik dengan ruang gerak, variasi, dan kebebasan menentukan cara. Tenggat yang dipecah menjadi target-target kecil membantumu tetap konsisten.',
        ],
    ];

    public static function get(string $huruf): array
    {
        return self::DATA[$huruf];
    }
}
