<?php

namespace App\Data;

/**
 * Area penilaian untuk modul Purpose & Growth dan Muhasabah Muslim.
 */
class Area
{
    public const PURPOSE = [
        'makna' => [
            'nama' => 'Makna Hidup',
            'ikon' => '🌱',
            'deskripsi' => 'Sejauh mana kamu merasakan hidupmu berarti dan bermanfaat.',
            'kuat' => 'Kamu merasakan hidupmu bermakna. Jaga sumber makna itu: hubungan, ibadah, dan kontribusi kepada orang lain.',
            'cukup' => 'Kamu cukup merasakan makna, tetapi kadang terasa datar. Catat momen-momen kecil yang membuatmu merasa berarti.',
            'rendah' => 'Saat ini hidup mungkin terasa hampa. Mulailah dari hal kecil yang memberi manfaat bagi orang lain, dan bicarakan perasaanmu dengan orang yang kamu percaya.',
            'langkah' => 'Tuliskan tiga momen dalam sebulan terakhir saat kamu merasa paling berarti, lalu cari pola di baliknya.',
        ],
        'tujuan' => [
            'nama' => 'Kejelasan Tujuan',
            'ikon' => '🎯',
            'deskripsi' => 'Sejauh mana kamu tahu ke mana melangkah dan punya rencana untuk sampai ke sana.',
            'kuat' => 'Tujuanmu jelas dan terencana. Pastikan tujuan itu tetap selaras dengan nilai dan kemampuanmu.',
            'cukup' => 'Kamu punya gambaran tujuan, tetapi langkahnya belum rinci. Pecah tujuanmu menjadi target bulanan.',
            'rendah' => 'Tujuanmu belum jelas. Itu wajar. Mulailah dengan pertanyaan: "Apa yang ingin aku capai dalam satu tahun ke depan?"',
            'langkah' => 'Tulis satu tujuan untuk 12 bulan ke depan, lalu tiga langkah pertama yang bisa dimulai minggu ini.',
        ],
        'pertumbuhan' => [
            'nama' => 'Pola Pikir Bertumbuh',
            'ikon' => '📈',
            'deskripsi' => 'Sejauh mana kamu percaya diri bisa berkembang dan belajar dari kegagalan.',
            'kuat' => 'Kamu memandang tantangan sebagai kesempatan belajar. Bagikan semangat ini kepada orang lain.',
            'cukup' => 'Kamu terbuka untuk belajar, tetapi kadang ragu menghadapi tantangan besar. Mulailah dengan tantangan yang sedikit di atas kemampuanmu.',
            'rendah' => 'Ketakutan gagal mungkin menahanmu. Ingat bahwa kemampuan tumbuh lewat latihan, bukan bawaan lahir semata.',
            'langkah' => 'Pilih satu keterampilan baru dan latih 20 menit setiap hari selama 30 hari.',
        ],
        'keseimbangan' => [
            'nama' => 'Keseimbangan Hidup',
            'ikon' => '⚖️',
            'deskripsi' => 'Sejauh mana kamu menjaga istirahat, kesehatan, hubungan, dan pengelolaan stres.',
            'kuat' => 'Hidupmu cukup seimbang. Pertahankan ritme istirahat, ibadah, dan waktu bersama orang terdekat.',
            'cukup' => 'Keseimbanganmu kadang goyah saat sibuk. Tetapkan batas waktu kerja dan jam tidur yang konsisten.',
            'rendah' => 'Kamu mungkin sedang kewalahan. Kurangi beban yang bisa ditunda, minta bantuan, dan prioritaskan tidur serta kesehatan. Jika rasa kewalahan berlangsung lama, berkonsultasilah dengan psikolog.',
            'langkah' => 'Tetapkan jam tidur tetap dan satu waktu tanpa gawai setiap hari.',
        ],
    ];

    public const MUSLIM = [
        'ibadah' => [
            'nama' => 'Ibadah',
            'ikon' => '🕌',
            'deskripsi' => 'Kedekatan dengan Allah melalui salat, tilawah, zikir, dan doa.',
            'kuat' => 'Ibadahmu terjaga dengan baik. Tingkatkan kualitasnya: kekhusyukan, pemahaman bacaan, dan keikhlasan.',
            'cukup' => 'Ibadahmu sudah berjalan, tetapi belum konsisten. Pilih satu ibadah untuk dijaga rutin, misalnya salat tepat waktu.',
            'rendah' => 'Ibadahmu sedang perlu perhatian. Mulailah dari yang paling dasar: salat lima waktu. Allah menyambut hamba yang mendekat walau sejengkal (makna hadis qudsi riwayat Bukhari).',
            'langkah' => 'Pasang pengingat waktu salat dan tambahkan satu halaman tilawah setiap hari.',
        ],
        'akhlak' => [
            'nama' => 'Akhlak',
            'ikon' => '🤲',
            'deskripsi' => 'Kualitas sikap: menjaga lisan, memaafkan, rendah hati, jujur, dan mengendalikan amarah.',
            'kuat' => 'Akhlakmu menjadi teladan. Rasulullah ﷺ diutus untuk menyempurnakan akhlak mulia. Teruslah menjaga lisan dan hati.',
            'cukup' => 'Akhlakmu baik, tetapi ada sisi yang masih perlu dilatih, seperti kesabaran atau menjaga lisan.',
            'rendah' => 'Mungkin ada kebiasaan yang ingin kamu perbaiki, seperti amarah atau lisan. Mulailah dengan satu kebiasaan dan minta bantuan orang terdekat untuk mengingatkan.',
            'langkah' => 'Setiap malam, muhasabah satu ucapan atau sikap hari itu yang ingin diperbaiki besok.',
        ],
        'ilmu' => [
            'nama' => 'Ilmu',
            'ikon' => '📖',
            'deskripsi' => 'Semangat menuntut ilmu agama dan ilmu yang bermanfaat, serta mengamalkannya.',
            'kuat' => 'Semangat belajarmu tinggi. Bagikan ilmu yang kamu miliki agar menjadi amal jariyah.',
            'cukup' => 'Kamu belajar sesekali. Buat jadwal tetap, misalnya satu kajian per pekan.',
            'rendah' => 'Waktu belajarmu masih sedikit. Mulailah dengan 10 menit sehari membaca tafsir atau buku yang bermanfaat.',
            'langkah' => 'Ikuti satu kajian rutin dan catat satu pelajaran yang langsung diamalkan.',
        ],
        'sosial' => [
            'nama' => 'Kepedulian Sosial',
            'ikon' => '🤝',
            'deskripsi' => 'Bakti kepada orang tua, silaturahmi, kepedulian pada tetangga, dan sedekah.',
            'kuat' => 'Kepedulianmu tinggi. Teruslah menjadi orang yang paling bermanfaat bagi sesama.',
            'cukup' => 'Kamu peduli, tetapi belum rutin. Tetapkan sedekah dan silaturahmi terjadwal.',
            'rendah' => 'Hubungan sosialmu sedang perlu dirawat. Mulailah dengan menghubungi orang tua atau kerabat dan bersedekah walau sedikit.',
            'langkah' => 'Hubungi satu kerabat setiap pekan dan sisihkan sedekah rutin, sekecil apa pun.',
        ],
        'amanah' => [
            'nama' => 'Amanah & Pengelolaan Waktu',
            'ikon' => '⏳',
            'deskripsi' => 'Tanggung jawab dalam pekerjaan, janji, keuangan, dan pemanfaatan waktu.',
            'kuat' => 'Kamu amanah dan pandai mengelola waktu. Jaga keseimbangan agar tidak kelelahan.',
            'cukup' => 'Kamu cukup bertanggung jawab, tetapi waktu dan keuangan kadang bocor. Buat jadwal dan anggaran sederhana.',
            'rendah' => 'Pengelolaan waktumu sedang perlu dibenahi. Ingat bahwa waktu adalah nikmat yang sering dilalaikan (makna HR. Bukhari). Mulailah dengan mengurangi satu kebiasaan yang membuang waktu.',
            'langkah' => 'Catat penggunaan waktumu selama 3 hari, lalu kurangi satu aktivitas yang paling tidak bermanfaat.',
        ],
    ];

    public static function level(int $persen): string
    {
        return $persen >= 75 ? 'kuat' : ($persen >= 50 ? 'cukup' : 'rendah');
    }

    public static function labelLevel(string $level): string
    {
        return ['kuat' => 'Kuat', 'cukup' => 'Cukup', 'rendah' => 'Perlu perhatian'][$level];
    }

    public static function untukModul(string $kodeModul): array
    {
        return $kodeModul === 'muslim' ? self::MUSLIM : self::PURPOSE;
    }
}
