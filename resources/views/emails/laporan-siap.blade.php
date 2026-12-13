<!DOCTYPE html>
<html lang="id">
<body style="margin:0; background:#f7f3ec; font-family:Arial, sans-serif; color:#22302b">
    <div style="max-width:560px; margin:0 auto; padding:32px 20px">
        <div style="background:#174b3b; color:#fff; border-radius:16px; padding:28px">
            <div style="font-size:13px; letter-spacing:2px; color:#c9a24a; text-transform:uppercase">{{ config('app.name') }}</div>
            <h1 style="margin:8px 0 0; font-size:22px">Laporan lengkapmu sudah siap</h1>
        </div>
        <div style="background:#fffdf9; border-radius:16px; padding:28px; margin-top:12px; line-height:1.6">
            <p>Assalamu'alaikum {{ $sesi->namaDepan() }},</p>
            <p>Terima kasih. Pembayaranmu sudah kami terima dan laporan <strong>{{ $sesi->modul->nama }}</strong> kini terbuka.</p>
            <p style="text-align:center; margin:28px 0">
                <a href="{{ route('laporan.show', $sesi) }}" style="background:#174b3b; color:#fff; padding:14px 26px; border-radius:999px; text-decoration:none; font-weight:bold">Buka laporan lengkap</a>
            </p>
            <p style="font-size:13px; color:#5b6a64">Simpan email ini. Tautan di atas bisa dibuka kapan saja. Jangan bagikan tautan ini kepada orang lain jika kamu ingin hasilmu tetap pribadi.</p>
        </div>
    </div>
</body>
</html>
