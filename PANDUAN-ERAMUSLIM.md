# eramuslim — Panduan Menjalankan

Aplikasi tes kepribadian & pengembangan diri Muslim (Laravel 12).

## Fitur
- Halaman depan, profil 16 tipe (`/tipe/intj`, dst.), FAQ, privasi, syarat.
- 4 modul tes (soal di `database/seeders/ModulTesSeeder.php`):
  1. Kepribadian 16 Tipe — 48 pernyataan, 4 dimensi (E/I, S/N, T/F, J/P)
  2. Kekuatan Karakter — 30 pernyataan, 10 kekuatan
  3. Purpose & Growth — 20 pernyataan, 4 area
  4. Muhasabah Pengembangan Diri Muslim — 25 pernyataan, 5 area
- Skala jawaban 1–5, progres tersimpan di perangkat (localStorage).
- Hasil singkat gratis; laporan lengkap berbayar via GDC Pay lewat hub mysifacenter.my.id (QRIS dinamis otomatis) dan/atau QRIS manual (unggah bukti, verifikasi admin).
- Laporan bisa dicetak / disimpan sebagai PDF dari browser.
- Email tautan laporan setelah lunas.
- Akun pelanggan: setelah lunas, pembeli wajib membuat akun (username, email, no. HP, password)
  sebelum laporan dibuka. Halaman `/masuk`, `/akun` (semua hasil & laporan), dan `/lupa-password`.
  Lupa password butuh pengaturan email (SMTP) agar tautan reset terkirim.
- Panel admin `/admin`: dashboard, hasil tes, order (lihat bukti bayar, tandai lunas), modul & harga, pengaturan pembayaran.
- Isi laporan ada di `app/Data` (Tipe.php, Huruf.php, Kekuatan.php, Area.php).

## Instalasi (lokal, XAMPP)
1. Buat database MySQL `tespribadi` (sesuai `DB_DATABASE` di `.env`).
2. Isi di `.env`:
   ```
   ADMIN_EMAIL=email-admin-anda
   ADMIN_PASSWORD=password-kuat-anda
   ```
3. Jalankan:
   ```
   php artisan migrate
   php artisan db:seed
   php artisan serve
   ```
4. Buka http://127.0.0.1:8000 dan http://127.0.0.1:8000/admin

## Pembayaran
Atur di menu admin **Pembayaran**: Nonaktif / GDC Pay saja / QRIS manual saja / keduanya.

### GDC Pay (QRIS otomatis, lewat hub mysifacenter.my.id)
GDC hanya mengizinkan satu URL callback per partner, jadi aplikasi ini terhubung ke GDC
lewat hub (project `D:\projectLaravel\jasa`), sama seperti Apotek Berlian.

1. Di admin hub (mysifacenter.my.id) > Cabang, tambahkan cabang baru:
   - Kode: `ERM` (harus sama dengan `HUBQRIS_BRANCH_CODE`)
   - Callback URL: `https://domain-eramuslim/webhooks/hub-qris/notification`
   - Simpan API key cabangnya.
2. Di `.env` aplikasi ini isi `HUBQRIS_API_KEY` dengan API key tadi, lalu `php artisan config:clear`.
3. Harga laporan minimal Rp 10.000 (batas GDC), atau 0 untuk gratis.

Alur: aplikasi meminta QR ke hub (`/api/branch/qris/generate`), halaman bayar mengecek status
tiap 4 detik (`/api/branch/qris/{ref}/status`), dan hub meneruskan notifikasi GDC ke callback URL.
Notifikasi diperiksa dengan header `X-Branch-Key` dan statusnya dikonfirmasi ulang ke hub.

### QRIS manual
1. Admin > Pembayaran: unggah gambar QRIS statis, isi nama merchant & nomor WhatsApp.
2. Pembeli scan, lalu unggah bukti bayar.
3. Admin > Order > "Hanya yang perlu verifikasi" > Lihat bukti bayar > Tandai lunas.

## Email
Default `MAIL_MAILER=log` (email ditulis ke `storage/logs/laravel.log`).
Untuk mengirim email sungguhan, isi pengaturan SMTP (`MAIL_MAILER=smtp`, `MAIL_HOST`, dll.).

## Pengujian
```
php artisan test
```

## Catatan
- Hasil tes adalah alat refleksi, bukan diagnosis psikologis.
- Jangan menyebut produk sebagai "tes MBTI": MBTI® adalah merek dagang pihak lain.
- Ubah harga dan status modul lewat menu admin "Modul & Harga".
