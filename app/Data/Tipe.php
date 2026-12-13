<?php

namespace App\Data;

/**
 * Profil 16 tipe kepribadian (penamaan dan isi milik eramuslim).
 */
class Tipe
{
    public const KELOMPOK = [
        'NT' => ['nama' => 'Pemikir Strategis', 'warna' => '#2f5d8a', 'deskripsi' => 'Rasional, haus pemahaman, dan suka merancang solusi.'],
        'NF' => ['nama' => 'Penggerak Nilai', 'warna' => '#2f7a55', 'deskripsi' => 'Idealis, empatik, dan digerakkan oleh makna.'],
        'SJ' => ['nama' => 'Penjaga Amanah', 'warna' => '#b0832b', 'deskripsi' => 'Bertanggung jawab, teratur, dan bisa diandalkan.'],
        'SP' => ['nama' => 'Penjelajah Aksi', 'warna' => '#c2573f', 'deskripsi' => 'Praktis, spontan, dan cekatan menghadapi keadaan.'],
    ];

    public const DATA = [
        'INTJ' => [
            'nama' => 'Sang Perancang Strategi',
            'tagline' => 'Melihat jauh ke depan dan menyusun jalan untuk sampai ke sana.',
            'ringkasan' => 'Kamu pemikir mandiri yang menyukai rencana jangka panjang. Kamu cepat melihat kelemahan sebuah sistem dan punya dorongan kuat untuk memperbaikinya. Standarmu tinggi, untuk dirimu sendiri maupun orang lain.',
            'kekuatan' => ['Berpikir strategis dan jangka panjang', 'Mandiri dan berinisiatif tinggi', 'Tegas dalam mengambil keputusan', 'Cepat memahami sistem yang rumit', 'Berkomitmen pada perbaikan terus-menerus'],
            'titik_buta' => ['Terlihat dingin atau sulit didekati', 'Kurang sabar terhadap orang yang lebih lambat', 'Meremehkan pentingnya perasaan dalam keputusan', 'Sulit menerima ide yang belum "masuk akal" baginya'],
            'stres' => 'Stres muncul saat kamu harus bekerja dengan orang yang tidak kompeten atau aturan yang tidak masuk akal. Saat tertekan, kamu bisa menarik diri dan terlalu kritis. Pulihkan diri dengan waktu sendiri, merapikan rencana, lalu bicarakan bebanmu dengan satu orang yang kamu percaya.',
            'relasi' => 'Dalam hubungan, kamu setia dan serius. Kamu menunjukkan cinta dengan merencanakan masa depan bersama dan menyelesaikan masalah. Belajarlah mengungkapkan apresiasi secara verbal, karena pasangan tidak selalu bisa membaca niat baik di balik sikapmu yang tenang.',
            'karier' => ['Perencana strategis', 'Analis data atau bisnis', 'Arsitek sistem atau software', 'Peneliti', 'Konsultan manajemen', 'Apoteker atau tenaga ahli spesialis'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang menghargai kompetensi, memberi otonomi, dan punya tujuan jelas. Rapat yang bertele-tele dan politik kantor akan cepat menguras tenagamu.',
            'memimpin' => 'Sebagai pemimpin, kamu visioner dan tegas. Timmu akan terbantu jika kamu menjelaskan "mengapa" di balik keputusan dan memberi ruang bagi mereka untuk berpendapat.',
            'pengembangan' => ['Latih kebiasaan memberi apresiasi sebelum kritik', 'Libatkan orang lain lebih awal dalam rencanamu', 'Terima bahwa rencana terbaik pun perlu fleksibel', 'Sisihkan waktu untuk hubungan, bukan hanya pekerjaan'],
            'refleksi' => 'Kecerdasan dan visi adalah amanah. Rasulullah ﷺ dikenal sebagai perencana yang matang, misalnya dalam peristiwa hijrah, namun tetap lembut kepada para sahabatnya. Padukan strategi dengan kelembutan hati dan tawakal setelah berikhtiar.',
            'rencana' => ['Tuliskan satu tujuan besar dan pecah menjadi target mingguan', 'Setiap hari, ucapkan satu apresiasi tulus kepada orang lain', 'Minta masukan jujur dari dua orang tentang cara kamu berkomunikasi', 'Evaluasi kemajuan, lalu syukuri hal-hal kecil yang sudah tercapai'],
        ],
        'INTP' => [
            'nama' => 'Sang Penelaah',
            'tagline' => 'Selalu bertanya "mengapa" sampai menemukan jawabannya.',
            'ringkasan' => 'Kamu pemikir yang ingin memahami cara kerja segala sesuatu. Kamu menikmati ide, teori, dan teka-teki. Pikiranmu tajam dan orisinal, meski kadang terlalu sibuk menganalisis hingga lupa mengeksekusi.',
            'kekuatan' => ['Analitis dan logis', 'Kreatif dalam memecahkan masalah rumit', 'Objektif dan terbuka pada ide baru', 'Cepat belajar konsep abstrak', 'Jujur secara intelektual'],
            'titik_buta' => ['Sering menunda eksekusi', 'Bisa terlihat acuh terhadap perasaan orang lain', 'Mudah bosan pada pekerjaan rutin', 'Terlalu lama menimbang hingga keputusan tertunda'],
            'stres' => 'Stres muncul saat kamu dipaksa mengikuti aturan tanpa penjelasan atau dibanjiri tuntutan emosional. Saat tertekan, kamu bisa menutup diri atau justru meledak tiba-tiba. Beri dirimu waktu berpikir, lalu ubah analisis menjadi satu langkah kecil yang nyata.',
            'relasi' => 'Kamu setia dan menghargai pasangan yang bisa diajak berdiskusi. Kamu mungkin jarang mengungkapkan perasaan, padahal pasanganmu butuh mendengarnya. Tunjukkan perhatian lewat waktu berkualitas dan percakapan yang bermakna.',
            'karier' => ['Programmer atau software engineer', 'Peneliti atau ilmuwan', 'Analis sistem', 'Penulis teknis', 'Dosen', 'Desainer produk'],
            'lingkungan' => 'Kamu cocok di lingkungan yang memberi kebebasan berpikir, tantangan intelektual, dan tidak terlalu banyak birokrasi.',
            'memimpin' => 'Kamu memimpin lewat keahlian dan ide. Agar tim bergerak, terjemahkan gagasanmu menjadi langkah dan tenggat yang jelas.',
            'pengembangan' => ['Tetapkan tenggat untuk setiap ide yang ingin dijalankan', 'Latih menyampaikan perasaan secara sederhana', 'Selesaikan satu proyek sebelum memulai yang baru', 'Jaga rutinitas dasar: tidur, makan, dan ibadah'],
            'refleksi' => 'Al-Qur\'an berulang kali mengajak manusia untuk berpikir dan merenung (tafakkur). Rasa ingin tahumu adalah karunia. Arahkan ia pada ilmu yang bermanfaat, lalu amalkan, karena ilmu yang paling berkah adalah yang diamalkan.',
            'rencana' => ['Pilih satu ide dan buat langkah eksekusi 7 hari', 'Tutup setiap hari dengan menulis satu hal yang sudah selesai', 'Ajak bicara orang terdekat tentang perasaanmu minggu ini', 'Bagikan hasil belajarmu kepada orang lain'],
        ],
        'ENTJ' => [
            'nama' => 'Sang Pemimpin Visioner',
            'tagline' => 'Menggerakkan orang dan sumber daya menuju tujuan besar.',
            'ringkasan' => 'Kamu pemimpin alami yang tegas, percaya diri, dan berorientasi pada hasil. Kamu cepat melihat apa yang perlu dibenahi dan tidak ragu mengambil kendali. Energimu besar untuk mewujudkan target ambisius.',
            'kekuatan' => ['Kepemimpinan yang kuat', 'Tegas dan efisien', 'Berpikir strategis', 'Percaya diri dalam situasi sulit', 'Mampu mengorganisasi orang dan sumber daya'],
            'titik_buta' => ['Terlalu dominan dan kurang sabar', 'Mengabaikan kebutuhan emosional tim', 'Sulit mengakui kelemahan', 'Terlalu fokus kerja hingga melupakan keluarga'],
            'stres' => 'Stres muncul saat segala sesuatu berjalan tidak efisien atau di luar kendalimu. Saat tertekan, kamu bisa menjadi keras dan menuntut. Ambil jeda, bedakan mana yang bisa kamu kendalikan dan mana yang perlu kamu serahkan kepada Allah setelah berikhtiar.',
            'relasi' => 'Kamu pasangan yang bertanggung jawab dan ingin membangun masa depan yang mapan. Ingat bahwa rumah bukan kantor. Dengarkan pasanganmu tanpa langsung memberi solusi, dan luangkan waktu santai tanpa agenda.',
            'karier' => ['Manajer atau direktur', 'Pengusaha', 'Konsultan bisnis', 'Manajer operasional', 'Pengacara', 'Pemimpin organisasi'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang menantang, berorientasi target, dan memberi ruang untuk memimpin serta mengambil keputusan.',
            'memimpin' => 'Kamu pemimpin yang mendorong hasil. Kepemimpinanmu akan lebih kuat jika diiringi kemampuan mendengar, mendelegasikan dengan percaya, dan menghargai proses.',
            'pengembangan' => ['Latih mendengar tanpa memotong', 'Minta pendapat tim sebelum memutuskan', 'Jadwalkan waktu keluarga seperti jadwal rapat', 'Akui kesalahan secara terbuka'],
            'refleksi' => 'Kepemimpinan dalam Islam adalah amanah yang akan dimintai pertanggungjawaban. Setiap kalian adalah pemimpin dan akan ditanya tentang yang dipimpinnya. Pimpinlah dengan adil, musyawarah, dan kasih sayang.',
            'rencana' => ['Adakan satu sesi mendengar dengan tiap anggota tim atau keluarga', 'Delegasikan satu tugas penting dan percayakan sepenuhnya', 'Sediakan satu hari tanpa membahas pekerjaan', 'Evaluasi gaya kepemimpinanmu dengan meminta masukan jujur'],
        ],
        'ENTP' => [
            'nama' => 'Sang Pencetus Ide',
            'tagline' => 'Penuh gagasan dan senang menantang cara lama.',
            'ringkasan' => 'Kamu cerdas, cepat berpikir, dan senang berdebat tentang ide. Kamu melihat peluang di mana orang lain melihat masalah. Energimu besar di awal proyek, tetapi tantangannya adalah menuntaskan.',
            'kekuatan' => ['Kreatif dan inovatif', 'Pandai berargumen dan meyakinkan', 'Cepat beradaptasi', 'Berani mencoba hal baru', 'Melihat peluang dari berbagai sudut'],
            'titik_buta' => ['Sulit menuntaskan proyek', 'Senang berdebat hingga menyinggung', 'Mudah bosan dengan detail', 'Kadang meremehkan aturan dan komitmen'],
            'stres' => 'Stres muncul saat kamu terjebak rutinitas atau ide-idemu tidak didengar. Saat tertekan, kamu bisa menjadi sinis atau terlalu banyak memulai hal baru. Pilih satu fokus, selesaikan, lalu rayakan.',
            'relasi' => 'Kamu pasangan yang seru dan penuh kejutan. Pastikan semangatmu juga hadir pada hal-hal kecil sehari-hari: janji yang ditepati, rutinitas bersama, dan mendengarkan tanpa ingin menang.',
            'karier' => ['Pengusaha atau founder', 'Pemasar kreatif', 'Konsultan', 'Product manager', 'Jurnalis', 'Trainer atau pembicara'],
            'lingkungan' => 'Kamu berkembang di lingkungan dinamis yang menghargai inovasi, memberi kebebasan bereksperimen, dan tidak terlalu birokratis.',
            'memimpin' => 'Kamu pemimpin yang menginspirasi lewat visi dan ide. Pasangkan dirimu dengan orang yang kuat dalam eksekusi dan detail.',
            'pengembangan' => ['Terapkan aturan "selesaikan satu, baru mulai satu"', 'Bedakan diskusi untuk mencari kebenaran dan berdebat untuk menang', 'Gunakan daftar tugas harian', 'Tepati janji kecil secara konsisten'],
            'refleksi' => 'Islam menghargai akal dan inovasi yang membawa manfaat. Namun Rasulullah ﷺ juga menjamin rumah di surga bagi orang yang meninggalkan perdebatan walaupun ia benar. Gunakan kepandaian berargumenmu untuk menebar kebaikan, bukan sekadar menang.',
            'rencana' => ['Tulis semua idemu, pilih satu yang paling bermanfaat', 'Kerjakan ide itu 30 menit setiap hari', 'Latih menahan diri dari debat yang tidak perlu', 'Tuntaskan dan bagikan hasilnya'],
        ],
        'INFJ' => [
            'nama' => 'Sang Penasihat Bijak',
            'tagline' => 'Memahami orang lebih dalam dan menuntun mereka bertumbuh.',
            'ringkasan' => 'Kamu pribadi yang tenang namun punya keyakinan kuat. Kamu peka terhadap perasaan dan motif orang lain, serta punya dorongan untuk membuat perubahan yang bermakna. Banyak orang merasa nyaman bercerita kepadamu.',
            'kekuatan' => ['Empatik dan mendalam', 'Visioner dan idealis', 'Pendengar yang sangat baik', 'Berprinsip dan berintegritas', 'Mampu memotivasi orang lain'],
            'titik_buta' => ['Perfeksionis', 'Mudah kelelahan emosional', 'Sulit menerima kritik', 'Menyimpan masalah terlalu lama'],
            'stres' => 'Stres muncul saat nilai-nilaimu dilanggar atau kamu terlalu banyak menyerap masalah orang lain. Saat tertekan, kamu bisa menarik diri sepenuhnya. Pulihkan diri dengan menyendiri, menulis, dan memperbanyak doa.',
            'relasi' => 'Kamu mencari hubungan yang dalam dan bermakna. Kamu sangat setia dan berusaha memahami pasangan. Jangan berharap pasangan selalu bisa membaca pikiranmu. Ungkapkan kebutuhanmu dengan jelas.',
            'karier' => ['Konselor atau psikolog', 'Guru atau dosen', 'Penulis', 'Pegiat sosial', 'HR atau pengembangan SDM', 'Tenaga kesehatan'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang bermakna, menghargai nilai, dan memberi ruang untuk bekerja dengan tenang.',
            'memimpin' => 'Kamu memimpin dengan visi dan keteladanan. Kamu memahami kebutuhan tiap orang. Latih ketegasan ketika harus mengambil keputusan yang tidak populer.',
            'pengembangan' => ['Belajar berkata "tidak" tanpa merasa bersalah', 'Turunkan standar kesempurnaan untuk hal-hal kecil', 'Sampaikan masalah sebelum menumpuk', 'Jaga batas energi emosional'],
            'refleksi' => 'Kepekaanmu adalah anugerah untuk menebar rahmat. Ingatlah bahwa Allah tidak membebani seseorang melebihi kesanggupannya (makna QS. Al-Baqarah: 286). Menolong orang lain tidak berarti mengabaikan hak dirimu sendiri.',
            'rencana' => ['Buat batas waktu harian untuk membantu orang lain', 'Tulis jurnal syukur dan perasaan setiap malam', 'Sampaikan satu hal yang selama ini kamu pendam, dengan cara yang baik', 'Rancang satu proyek kecil yang bermakna bagi orang lain'],
        ],
        'INFP' => [
            'nama' => 'Sang Penjaga Nurani',
            'tagline' => 'Hidup selaras dengan nilai dan isi hati.',
            'ringkasan' => 'Kamu pribadi yang lembut, idealis, dan kaya imajinasi. Kamu memegang teguh nilai-nilai pribadi dan ingin hidupmu bermakna. Kamu mudah tersentuh oleh penderitaan orang lain dan ingin membantu.',
            'kekuatan' => ['Empatik dan penuh kasih', 'Kreatif dan imajinatif', 'Setia pada nilai', 'Terbuka dan menerima perbedaan', 'Pandai mengekspresikan diri lewat tulisan atau karya'],
            'titik_buta' => ['Terlalu idealis hingga mudah kecewa', 'Sulit menghadapi konflik', 'Kurang terorganisasi', 'Terlalu keras pada diri sendiri'],
            'stres' => 'Stres muncul saat kamu dipaksa bertindak bertentangan dengan nilaimu atau dikritik dengan kasar. Saat tertekan, kamu bisa tenggelam dalam pikiran negatif. Pulihkan diri dengan berkarya, menulis, dan berbicara dengan orang yang memahamimu.',
            'relasi' => 'Kamu romantis dan tulus. Kamu mencari pasangan yang memahami dunia batinmu. Ingat bahwa tidak ada pasangan yang sempurna, dan cinta tumbuh lewat penerimaan.',
            'karier' => ['Penulis atau editor', 'Desainer atau seniman', 'Konselor', 'Guru', 'Pegiat sosial atau NGO', 'Content creator edukatif'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang menghargai kreativitas, kejujuran, dan memberi kebebasan untuk bekerja sesuai nilai.',
            'memimpin' => 'Kamu memimpin dengan keteladanan dan dengan memahami tiap orang. Latih kemampuan membuat struktur dan menetapkan target yang jelas.',
            'pengembangan' => ['Ubah idealisme menjadi langkah kecil yang konkret', 'Latih menyampaikan ketidaksetujuan dengan tenang', 'Gunakan sistem sederhana untuk mengatur tugas', 'Bersikap lembut pada diri sendiri saat gagal'],
            'refleksi' => 'Hati yang lembut adalah kekuatan. Allah memuji kelembutan Rasulullah ﷺ yang membuat orang-orang mendekat (makna QS. Ali Imran: 159). Jaga kelembutan itu dan kuatkan dengan keteguhan dalam bertindak.',
            'rencana' => ['Tuliskan tiga nilai hidup utamamu', 'Pilih satu karya kecil dan selesaikan minggu ini', 'Latih satu percakapan jujur yang selama ini kamu hindari', 'Bantu satu orang secara nyata sesuai kemampuanmu'],
        ],
        'ENFJ' => [
            'nama' => 'Sang Pembimbing',
            'tagline' => 'Menginspirasi dan menumbuhkan potensi orang lain.',
            'ringkasan' => 'Kamu hangat, karismatik, dan peduli pada perkembangan orang-orang di sekitarmu. Kamu pandai membaca kebutuhan orang dan menyatukan mereka untuk tujuan bersama. Orang merasa dihargai saat berada di dekatmu.',
            'kekuatan' => ['Inspiratif dan persuasif', 'Peduli dan suportif', 'Pandai membangun tim', 'Komunikator yang hangat', 'Bertanggung jawab'],
            'titik_buta' => ['Terlalu memikirkan pendapat orang', 'Mengorbankan diri berlebihan', 'Sulit menerima penolakan', 'Cenderung mengatur kehidupan orang lain'],
            'stres' => 'Stres muncul saat terjadi konflik dalam hubungan atau saat bantuanmu tidak dihargai. Saat tertekan, kamu bisa merasa tidak berarti. Ingat bahwa nilaimu tidak ditentukan oleh penilaian orang lain.',
            'relasi' => 'Kamu pasangan yang penuh perhatian dan berkomitmen membangun hubungan yang sehat. Pastikan kamu juga menerima perhatian, bukan hanya memberi.',
            'karier' => ['Guru atau dosen', 'Trainer atau coach', 'HR', 'Konselor', 'Public relations', 'Pemimpin komunitas atau dai'],
            'lingkungan' => 'Kamu berkembang di lingkungan kolaboratif yang punya misi jelas untuk membantu orang lain.',
            'memimpin' => 'Kamu pemimpin yang membimbing dan memotivasi. Latih ketegasan dalam memberi umpan balik dan keputusan sulit.',
            'pengembangan' => ['Sisihkan waktu untuk kebutuhanmu sendiri', 'Latih berkata "tidak" dengan sopan', 'Biarkan orang lain belajar dari kesalahannya', 'Bedakan peduli dengan mengatur'],
            'refleksi' => 'Sebaik-baik manusia adalah yang paling bermanfaat bagi manusia lain (HR. Ahmad dan Ath-Thabrani). Luruskan niat agar bantuanmu karena Allah, sehingga hatimu tetap tenang walaupun tidak dihargai manusia.',
            'rencana' => ['Jadwalkan satu waktu khusus untuk dirimu setiap pekan', 'Bimbing satu orang secara rutin', 'Latih menerima bantuan dari orang lain', 'Luruskan niat dalam setiap kebaikan yang kamu lakukan'],
        ],
        'ENFP' => [
            'nama' => 'Sang Penyemangat',
            'tagline' => 'Antusias, hangat, dan melihat potensi dalam setiap orang.',
            'ringkasan' => 'Kamu penuh semangat, kreatif, dan mudah bergaul. Kamu melihat kemungkinan di mana-mana dan pandai menyemangati orang lain. Hidup bagimu adalah petualangan penuh makna.',
            'kekuatan' => ['Antusias dan menular semangatnya', 'Kreatif dan penuh ide', 'Hangat dan mudah bergaul', 'Mudah beradaptasi', 'Peka terhadap potensi orang lain'],
            'titik_buta' => ['Mudah teralihkan', 'Sulit mengatur waktu dan keuangan', 'Terlalu banyak komitmen', 'Mudah merasa kosong saat rutinitas'],
            'stres' => 'Stres muncul saat terkekang rutinitas atau merasa tidak didukung. Saat tertekan, kamu bisa kehilangan semangat drastis. Kembalikan energimu dengan bertemu orang yang positif dan mengingat alasan besarmu.',
            'relasi' => 'Kamu pasangan yang hangat, romantis, dan penuh kejutan. Jaga komitmen pada hal-hal rutin seperti janji, keuangan bersama, dan pembagian tugas rumah.',
            'karier' => ['Content creator', 'Pemasar atau brand strategist', 'Trainer atau pembicara', 'Konselor', 'Event organizer', 'Pengusaha kreatif'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang dinamis, kreatif, penuh interaksi, dan memberi kebebasan.',
            'memimpin' => 'Kamu memimpin dengan semangat dan inspirasi. Tim akan lebih solid jika kamu konsisten dengan sistem dan tindak lanjut.',
            'pengembangan' => ['Batasi jumlah proyek yang berjalan bersamaan', 'Buat anggaran bulanan sederhana', 'Gunakan pengingat untuk komitmen penting', 'Jaga rutinitas ibadah sebagai jangkar harian'],
            'refleksi' => 'Amal yang paling dicintai Allah adalah yang rutin walaupun sedikit (HR. Bukhari dan Muslim). Semangatmu yang besar akan menjadi berkah jika dijaga dengan konsistensi.',
            'rencana' => ['Pilih tiga prioritas bulan ini, tunda yang lain', 'Buat satu kebiasaan kecil harian dan jaga 30 hari', 'Rapikan keuangan pribadi', 'Rayakan kemajuan bersama orang terdekat'],
        ],
        'ISTJ' => [
            'nama' => 'Sang Pemegang Amanah',
            'tagline' => 'Teguh, teliti, dan selalu menepati tanggung jawab.',
            'ringkasan' => 'Kamu pribadi yang bertanggung jawab, jujur, dan dapat diandalkan. Kamu menghargai aturan, tradisi, dan cara kerja yang sudah terbukti. Saat kamu berjanji, orang tahu janji itu akan ditepati.',
            'kekuatan' => ['Sangat bertanggung jawab', 'Teliti dan akurat', 'Jujur dan lugas', 'Konsisten dan disiplin', 'Tenang dalam bekerja'],
            'titik_buta' => ['Kaku terhadap perubahan', 'Kurang mengekspresikan perasaan', 'Terlalu menuntut orang lain mengikuti aturan', 'Sulit menerima cara yang berbeda'],
            'stres' => 'Stres muncul saat terjadi kekacauan, perubahan mendadak, atau orang tidak menepati tanggung jawab. Saat tertekan, kamu bisa menjadi kaku dan cemas. Susun ulang rencana dan fokus pada apa yang bisa kamu kendalikan.',
            'relasi' => 'Kamu pasangan yang setia dan bisa diandalkan. Kamu menunjukkan cinta lewat tanggung jawab. Luangkan waktu untuk mengungkapkan perasaan dan menikmati momen spontan bersama.',
            'karier' => ['Akuntan atau auditor', 'Apoteker', 'Administrator', 'Manajer operasional', 'Analis keuangan', 'Petugas quality control'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang terstruktur, jelas aturannya, dan menghargai ketelitian.',
            'memimpin' => 'Kamu pemimpin yang memberi contoh lewat disiplin dan konsistensi. Buka ruang bagi ide-ide baru dari tim.',
            'pengembangan' => ['Coba satu cara baru setiap pekan', 'Ungkapkan apresiasi secara verbal', 'Beri kelonggaran pada kesalahan kecil', 'Nikmati waktu santai tanpa rasa bersalah'],
            'refleksi' => 'Amanah adalah sifat Rasulullah ﷺ yang dikenal sebagai Al-Amin. Kamu mewarisi sifat ini. Lengkapi dengan kelapangan hati: memudahkan, tidak mempersulit.',
            'rencana' => ['Pilih satu kebiasaan baru yang berbeda dari biasanya', 'Ucapkan terima kasih dan apresiasi setiap hari', 'Ajak keluarga melakukan satu kegiatan spontan', 'Evaluasi aturan mana yang bisa dibuat lebih fleksibel'],
        ],
        'ISFJ' => [
            'nama' => 'Sang Pelindung',
            'tagline' => 'Merawat dan menjaga orang-orang yang disayangi.',
            'ringkasan' => 'Kamu pribadi yang hangat, teliti, dan penuh perhatian. Kamu ingat detail kecil tentang orang lain dan senang membantu secara nyata. Kehadiranmu membuat orang merasa aman dan dirawat.',
            'kekuatan' => ['Penuh perhatian dan suportif', 'Teliti dan rajin', 'Setia dan bisa diandalkan', 'Sabar', 'Praktis dalam membantu'],
            'titik_buta' => ['Sulit berkata "tidak"', 'Memendam perasaan', 'Kurang menghargai diri sendiri', 'Menghindari perubahan'],
            'stres' => 'Stres muncul saat bantuanmu tidak dihargai atau terjadi konflik. Saat tertekan, kamu bisa memendam hingga kelelahan. Ceritakan perasaanmu dan izinkan dirimu beristirahat.',
            'relasi' => 'Kamu pasangan yang sangat perhatian dan setia. Kamu menunjukkan cinta lewat pelayanan. Sampaikan juga kebutuhanmu agar hubungan tetap seimbang.',
            'karier' => ['Perawat atau tenaga kesehatan', 'Apoteker', 'Guru', 'Administrasi', 'Customer service', 'Pekerja sosial'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang stabil, harmonis, dan menghargai kontribusi nyata.',
            'memimpin' => 'Kamu memimpin dengan melayani dan memperhatikan kebutuhan tim. Latih ketegasan dalam menyampaikan ekspektasi.',
            'pengembangan' => ['Latih berkata "tidak" tanpa rasa bersalah', 'Ungkapkan perasaan sebelum menumpuk', 'Akui pencapaianmu sendiri', 'Buka diri pada pengalaman baru'],
            'refleksi' => 'Merawat orang lain adalah ibadah yang mulia. Ingat juga bahwa dirimu punya hak atasmu, termasuk hak untuk beristirahat (makna hadis riwayat Bukhari tentang hak diri, keluarga, dan Rabb).',
            'rencana' => ['Sisihkan satu jam setiap pekan untuk dirimu', 'Tolak dengan sopan satu permintaan yang memberatkan', 'Tulis tiga hal yang kamu syukuri dari dirimu sendiri', 'Coba satu aktivitas baru'],
        ],
        'ESTJ' => [
            'nama' => 'Sang Pengatur',
            'tagline' => 'Membuat segala sesuatu berjalan tertib dan tuntas.',
            'ringkasan' => 'Kamu praktis, tegas, dan pandai mengatur. Kamu suka kejelasan, aturan, dan hasil yang terukur. Di bawah arahanmu, pekerjaan berjalan tertib dan selesai tepat waktu.',
            'kekuatan' => ['Terorganisasi dan efisien', 'Tegas dan jelas', 'Bertanggung jawab', 'Jujur dan lugas', 'Pandai mengelola orang dan proses'],
            'titik_buta' => ['Kaku dan kurang fleksibel', 'Terlalu menuntut', 'Kurang peka pada perasaan', 'Sulit menerima cara berbeda'],
            'stres' => 'Stres muncul saat orang tidak bertanggung jawab atau situasi kacau. Saat tertekan, kamu bisa menjadi keras. Tarik napas, dengarkan dulu, lalu atur ulang.',
            'relasi' => 'Kamu pasangan yang bertanggung jawab dan protektif. Hubunganmu akan lebih hangat jika kamu memberi ruang bagi perasaan dan pendapat pasangan.',
            'karier' => ['Manajer', 'Supervisor operasional', 'Pejabat administrasi', 'Manajer proyek', 'Pengelola apotek atau toko', 'Militer atau kepolisian'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang terstruktur, jelas wewenangnya, dan berorientasi hasil.',
            'memimpin' => 'Kamu pemimpin yang tegas dan efektif. Tambahkan empati dan apresiasi agar tim tidak hanya patuh, tetapi juga termotivasi.',
            'pengembangan' => ['Dengarkan sebelum memberi arahan', 'Hargai usaha, bukan hanya hasil', 'Terbuka pada cara kerja baru', 'Luangkan waktu santai bersama keluarga'],
            'refleksi' => 'Keteraturan adalah bagian dari ajaran Islam, seperti salat yang tepat waktu dan saf yang rapi. Lengkapi ketegasanmu dengan rahmah, sebagaimana Rasulullah ﷺ tegas dalam prinsip namun lembut dalam sikap.',
            'rencana' => ['Adakan satu sesi mendengar tanpa memberi arahan', 'Beri apresiasi khusus kepada satu orang setiap hari', 'Coba satu ide dari anggota tim', 'Rencanakan waktu keluarga tanpa agenda kerja'],
        ],
        'ESFJ' => [
            'nama' => 'Sang Perekat Ukhuwah',
            'tagline' => 'Menyatukan orang dan menjaga kebersamaan.',
            'ringkasan' => 'Kamu ramah, peduli, dan senang membuat orang lain merasa diterima. Kamu menjaga hubungan baik, mengingat momen penting orang lain, dan aktif dalam kegiatan bersama.',
            'kekuatan' => ['Ramah dan mudah bergaul', 'Peduli dan perhatian', 'Kooperatif', 'Bertanggung jawab', 'Pandai menjaga keharmonisan'],
            'titik_buta' => ['Terlalu memikirkan pendapat orang', 'Sulit menghadapi kritik', 'Kadang ikut campur', 'Mengabaikan kebutuhan diri'],
            'stres' => 'Stres muncul saat terjadi konflik atau merasa tidak dihargai. Saat tertekan, kamu bisa terlalu sensitif. Bicarakan perasaanmu dengan orang yang kamu percaya.',
            'relasi' => 'Kamu pasangan yang hangat dan berkomitmen. Kamu senang merencanakan momen bersama. Jaga keseimbangan antara memberi dan menerima.',
            'karier' => ['Guru', 'Tenaga kesehatan', 'Customer relations', 'HR', 'Event organizer', 'Pengurus komunitas'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang ramah, kolaboratif, dan penuh interaksi.',
            'memimpin' => 'Kamu pemimpin yang membangun kebersamaan. Latih ketegasan dan keberanian mengambil keputusan yang tidak menyenangkan semua orang.',
            'pengembangan' => ['Terima bahwa tidak semua orang harus menyukaimu', 'Latih menerima kritik sebagai masukan', 'Hormati privasi orang lain', 'Rawat dirimu sendiri'],
            'refleksi' => 'Menjaga silaturahmi memanjangkan umur dan melapangkan rezeki (makna HR. Bukhari dan Muslim). Kepedulianmu adalah kebaikan besar. Jaga niatnya tetap karena Allah.',
            'rencana' => ['Sambung kembali silaturahmi dengan satu kerabat', 'Latih menerima satu kritik tanpa defensif', 'Sisihkan waktu untuk dirimu sendiri', 'Ajak keluarga atau teman berbagi kebaikan bersama'],
        ],
        'ISTP' => [
            'nama' => 'Sang Pemecah Masalah',
            'tagline' => 'Tenang, cekatan, dan paham cara kerja segala sesuatu.',
            'ringkasan' => 'Kamu praktis, tenang, dan suka memahami cara kerja sesuatu secara langsung. Kamu cepat bertindak saat krisis dan pandai mencari solusi yang efisien. Kamu menghargai kebebasan dan tidak suka banyak bicara.',
            'kekuatan' => ['Tenang dalam krisis', 'Praktis dan efisien', 'Cekatan secara teknis', 'Mandiri', 'Logis dan objektif'],
            'titik_buta' => ['Kurang ekspresif', 'Mudah bosan dengan komitmen jangka panjang', 'Terkesan cuek', 'Mengambil risiko tanpa perhitungan'],
            'stres' => 'Stres muncul saat terlalu banyak aturan atau tuntutan emosional. Saat tertekan, kamu bisa menjauh. Pulihkan dengan aktivitas fisik atau mengerjakan sesuatu dengan tangan.',
            'relasi' => 'Kamu pasangan yang santai dan menunjukkan cinta lewat tindakan. Belajarlah membuka diri dan berbicara tentang perasaan secara rutin.',
            'karier' => ['Teknisi atau insinyur', 'Mekanik', 'Programmer', 'Analis forensik', 'Pilot atau pengemudi profesional', 'Tenaga darurat medis'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang memberi kebebasan, tantangan praktis, dan sedikit birokrasi.',
            'memimpin' => 'Kamu memimpin dengan contoh dan solusi praktis. Komunikasikan rencanamu agar tim tidak bingung.',
            'pengembangan' => ['Bagikan pikiranmu sebelum orang lain menebak', 'Pertimbangkan dampak jangka panjang sebelum mengambil risiko', 'Jaga komitmen sampai selesai', 'Latih ekspresi perasaan sederhana'],
            'refleksi' => 'Keterampilan tangan dan kecekatan adalah nikmat. Allah mencintai seseorang yang jika bekerja, ia melakukannya dengan itqan (sungguh-sungguh dan rapi) (makna HR. Al-Baihaqi). Gunakan keahlianmu untuk menolong sesama.',
            'rencana' => ['Bantu perbaiki sesuatu untuk orang lain', 'Ceritakan satu perasaanmu kepada orang terdekat', 'Buat rencana sederhana untuk satu tujuan jangka panjang', 'Jaga satu komitmen sampai tuntas'],
        ],
        'ISFP' => [
            'nama' => 'Sang Pencipta Keindahan',
            'tagline' => 'Lembut, peka, dan mengekspresikan diri lewat karya.',
            'ringkasan' => 'Kamu pribadi yang tenang, lembut, dan peka terhadap keindahan. Kamu hidup di saat ini, menghargai kebebasan, dan mengekspresikan diri lewat tindakan atau karya lebih daripada kata-kata.',
            'kekuatan' => ['Peka dan penuh kasih', 'Kreatif dan artistik', 'Rendah hati', 'Fleksibel', 'Setia pada nilai'],
            'titik_buta' => ['Menghindari konflik', 'Kurang merencanakan masa depan', 'Mudah tersinggung', 'Sulit menyampaikan pendapat'],
            'stres' => 'Stres muncul saat dikritik keras atau terkekang. Saat tertekan, kamu bisa menarik diri. Pulihkan diri dengan berkarya, berada di alam, atau aktivitas yang menenangkan.',
            'relasi' => 'Kamu pasangan yang lembut dan penuh perhatian. Kamu menunjukkan cinta lewat tindakan kecil yang bermakna. Sampaikan keinginan dan keberatanmu secara terbuka.',
            'karier' => ['Desainer', 'Fotografer', 'Perawat', 'Terapis', 'Chef', 'Pengrajin'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang tenang, menghargai kreativitas, dan memberi kebebasan.',
            'memimpin' => 'Kamu memimpin dengan teladan dan kepedulian. Latih kemampuan menyampaikan visi dan arahan secara jelas.',
            'pengembangan' => ['Tetapkan tujuan jangka panjang sederhana', 'Latih menyampaikan pendapat', 'Hadapi konflik kecil dengan tenang', 'Rapikan keuangan pribadi'],
            'refleksi' => 'Sesungguhnya Allah Maha Indah dan mencintai keindahan (HR. Muslim). Kepekaanmu terhadap keindahan bisa menjadi jalan syukur dan dakwah lewat karya.',
            'rencana' => ['Buat satu karya yang mengingatkan pada kebaikan', 'Tulis tujuan satu tahun ke depan', 'Sampaikan satu pendapat yang selama ini kamu simpan', 'Habiskan waktu di alam sambil bertafakur'],
        ],
        'ESTP' => [
            'nama' => 'Sang Pelaku Cepat',
            'tagline' => 'Berani, energik, dan cepat bertindak.',
            'ringkasan' => 'Kamu energik, berani, dan senang bertindak. Kamu cepat membaca situasi dan mengambil kesempatan. Kamu menikmati tantangan nyata dan tidak suka berlama-lama dengan teori.',
            'kekuatan' => ['Berani dan percaya diri', 'Cepat bertindak', 'Pandai bernegosiasi', 'Mudah bergaul', 'Realistis dan praktis'],
            'titik_buta' => ['Impulsif', 'Kurang sabar', 'Mengabaikan konsekuensi jangka panjang', 'Kurang peka terhadap perasaan'],
            'stres' => 'Stres muncul saat terlalu banyak teori, aturan, atau situasi membosankan. Saat tertekan, kamu bisa mengambil keputusan terburu-buru. Beri jeda sebelum bertindak.',
            'relasi' => 'Kamu pasangan yang seru dan spontan. Hubunganmu akan lebih kokoh jika kamu juga hadir untuk percakapan serius dan rencana jangka panjang.',
            'karier' => ['Sales atau marketing', 'Pengusaha', 'Negosiator', 'Atlet atau pelatih', 'Pemadam kebakaran atau petugas darurat', 'Manajer lapangan'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang dinamis, penuh aksi, dan memberi hasil yang terlihat cepat.',
            'memimpin' => 'Kamu memimpin dengan aksi dan keberanian. Tim akan lebih kuat jika kamu memikirkan dampak jangka panjang dan mendengarkan masukan.',
            'pengembangan' => ['Biasakan berpikir 10 detik sebelum bertindak', 'Buat rencana keuangan jangka panjang', 'Latih kesabaran dalam mendengar', 'Selesaikan apa yang sudah dimulai'],
            'refleksi' => 'Ketergesaan berasal dari setan, sedangkan ketenangan berasal dari Allah (makna HR. Tirmidzi). Keberanianmu adalah kekuatan, dan akan semakin berkah jika diiringi pertimbangan dan istikharah.',
            'rencana' => ['Biasakan salat istikharah sebelum keputusan penting', 'Buat target tabungan bulanan', 'Dengarkan satu orang sampai selesai tanpa menyela', 'Tuntaskan satu proyek yang tertunda'],
        ],
        'ESFP' => [
            'nama' => 'Sang Penghidup Suasana',
            'tagline' => 'Ceria, spontan, dan membuat hidup lebih hangat.',
            'ringkasan' => 'Kamu ceria, spontan, dan senang membuat orang lain bahagia. Kamu menikmati hidup di saat ini dan mudah mengajak orang lain ikut bersemangat. Kehadiranmu membuat suasana jadi hidup.',
            'kekuatan' => ['Ceria dan menyenangkan', 'Ramah dan mudah bergaul', 'Spontan dan fleksibel', 'Peka terhadap kebutuhan praktis orang lain', 'Pandai menikmati momen'],
            'titik_buta' => ['Kurang merencanakan masa depan', 'Mudah terdistraksi', 'Menghindari masalah serius', 'Spontan dalam belanja'],
            'stres' => 'Stres muncul saat suasana tegang, terlalu banyak rutinitas, atau merasa sendirian. Saat tertekan, kamu bisa mencari pelarian. Hadapi masalah bersama orang yang kamu percaya.',
            'relasi' => 'Kamu pasangan yang hangat dan menyenangkan. Lengkapi keceriaanmu dengan kesiapan membahas hal-hal serius dan rencana masa depan bersama.',
            'karier' => ['Event organizer', 'Public relations', 'Pemandu wisata', 'Sales', 'Content creator', 'Pengajar anak'],
            'lingkungan' => 'Kamu berkembang di lingkungan yang ramah, penuh interaksi, dan tidak monoton.',
            'memimpin' => 'Kamu memimpin dengan menciptakan suasana positif. Tambahkan struktur dan target agar semangat tim terarah.',
            'pengembangan' => ['Buat rencana sederhana untuk masa depan', 'Hadapi masalah lebih awal', 'Atur anggaran bulanan', 'Fokus pada satu hal sampai selesai'],
            'refleksi' => 'Senyummu kepada saudaramu adalah sedekah (HR. Tirmidzi). Keceriaanmu adalah ladang pahala. Imbangi dengan persiapan untuk masa depan, termasuk bekal untuk akhirat.',
            'rencana' => ['Tulis tujuan tiga bulan ke depan', 'Buat anggaran dan catat pengeluaran', 'Hadapi satu masalah yang selama ini kamu hindari', 'Ajak teman dalam kegiatan kebaikan yang menyenangkan'],
        ],
    ];

    public static function get(string $kode): array
    {
        return self::DATA[$kode] + ['kode' => $kode, 'kelompok' => self::kelompokKode($kode)];
    }

    public static function kelompokKode(string $kode): string
    {
        return $kode[1] === 'N' ? 'N'.$kode[2] : 'S'.$kode[3];
    }

    public static function ikon(string $kode): string
    {
        return ['NT' => '🔭', 'NF' => '🌿', 'SJ' => '🛡️', 'SP' => '⚡'][self::kelompokKode($kode)];
    }

    public static function kelompok(string $kode): array
    {
        return self::KELOMPOK[self::kelompokKode($kode)];
    }

    /**
     * Kecocokan sederhana berbasis kesamaan dimensi.
     * Mengembalikan tiga kelompok: mudah nyambung, saling melengkapi, perlu usaha lebih.
     */
    public static function kecocokan(string $kode): array
    {
        $hasil = ['mudah' => [], 'melengkapi' => [], 'usaha' => []];
        foreach (array_keys(self::DATA) as $lain) {
            if ($lain === $kode) {
                continue;
            }
            $sama = 0;
            for ($i = 0; $i < 4; $i++) {
                $sama += $kode[$i] === $lain[$i] ? 1 : 0;
            }
            $samaSN = $kode[1] === $lain[1];
            if ($samaSN && $sama >= 3) {
                $hasil['mudah'][] = $lain;
            } elseif ($samaSN && $sama === 2) {
                $hasil['melengkapi'][] = $lain;
            } elseif ($sama <= 1) {
                $hasil['usaha'][] = $lain;
            } else {
                $hasil['melengkapi'][] = $lain;
            }
        }

        return $hasil;
    }
}
