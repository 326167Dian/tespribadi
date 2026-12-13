<?php

namespace Tests\Feature;

use App\Data\Tipe;
use App\Mail\LaporanSiap;
use App\Models\ModulTes;
use App\Models\Order;
use App\Models\Pengaturan;
use App\Models\Pertanyaan;
use App\Models\SesiTes;
use App\Models\User;
use Database\Seeders\ModulTesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AlurAplikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ModulTesSeeder::class);
        config(['hubqris' => ['base_url' => 'https://mysifacenter.my.id', 'branch_code' => 'ERM', 'api_key' => 'kunci-cabang-uji', 'qr_expiry_minutes' => 15, 'min_amount' => 10000]]);
    }

    private ?string $statusHub = null;

    /** @var list<array> permintaan generate yang diterima hub palsu */
    private array $generateHub = [];

    /** Palsukan API cabang di hub QRIS (generate & status). Status bisa diubah di tengah tes. */
    private function palsukanHub(string $status = 'pending', bool $gagalGenerate = false): void
    {
        $sudahTerpasang = $this->statusHub !== null;
        $this->statusHub = $status;
        if ($sudahTerpasang) {
            return;
        }
        Http::fake(function ($request) use ($gagalGenerate) {
            if (($request->header('X-Branch-Key')[0] ?? null) !== 'kunci-cabang-uji') {
                return Http::response(['message' => 'X-Branch-Key tidak valid.'], 401);
            }
            if (str_ends_with($request->url(), '/api/branch/qris/generate')) {
                if ($gagalGenerate) {
                    return Http::response(['message' => 'Gagal membuat QR GDC Pay'], 502);
                }
                $this->generateHub[] = $request->data();

                return Http::response(['reference_no' => $request->data()['branch_reference_no'], 'qr_content' => '00020101021226...QRISUJI', 'expires_at' => now()->addMinutes(15)->toIso8601String()]);
            }
            if (str_contains($request->url(), '/api/branch/qris/') && str_ends_with($request->url(), '/status')) {
                return Http::response(['status' => $this->statusHub]);
            }

            return Http::response([], 404);
        });
    }

    /** Jawab semua soal: setuju penuh untuk kutub di $pilihan, tidak setuju untuk sisanya. */
    private function jawabKepribadian(string $tipe): array
    {
        $modul = ModulTes::where('kode', 'kepribadian')->first();
        $jawaban = [];
        foreach ($modul->pertanyaan as $p) {
            $jawaban[$p->id] = str_contains($tipe, $p->kutub) ? 5 : 1;
        }

        return $jawaban;
    }

    private ?User $pemilikUji = null;

    private function pemilik(): User
    {
        return $this->pemilikUji ??= User::create(['name' => 'Pemilik', 'username' => 'pemilik', 'email' => 'pemilik@contoh.id', 'no_hp' => '081200000000', 'password' => 'rahasia123']);
    }

    private function buatAkun(SesiTes $sesi, array $timpa = [])
    {
        return $this->post("/akun/buat/{$sesi->uuid}", $timpa + [
            'username' => 'ahmad_uji', 'email' => 'ahmad@contoh.id', 'no_hp' => '081234567890',
            'password' => 'RahasiaKuat1', 'password_confirmation' => 'RahasiaKuat1',
        ]);
    }

    private function kirimTes(string $slug, array $jawaban): SesiTes
    {
        $this->post("/tes/{$slug}", ['nama' => 'Ahmad Uji', 'email' => 'ahmad@contoh.id', 'setuju' => '1', 'jawaban' => $jawaban])
            ->assertRedirect();

        return SesiTes::latest('id')->first();
    }

    public function test_halaman_publik_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('Kenali dirimu')->assertSee('Tes Kepribadian 16 Tipe');
        $this->get('/privasi')->assertOk();
        $this->get('/syarat')->assertOk();
        foreach (array_keys(Tipe::DATA) as $kode) {
            $this->get('/tipe/'.strtolower($kode))->assertOk()->assertSee(Tipe::DATA[$kode]['nama']);
        }
        foreach (ModulTes::all() as $m) {
            $this->get("/tes/{$m->slug}")->assertOk()->assertSee($m->nama);
        }
    }

    public function test_semua_16_tipe_terhitung_benar_dan_laporan_tampil(): void
    {
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
        foreach (array_keys(Tipe::DATA) as $kode) {
            $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian($kode));
            $this->assertSame($kode, $sesi->hasil_kode);
            $this->assertSame(100, $sesi->skor['EI'][$kode[0]]);

            $this->get("/hasil/{$sesi->uuid}")->assertOk()->assertSee($kode)->assertSee(Tipe::DATA[$kode]['nama']);
            $this->get("/laporan/{$sesi->uuid}")->assertRedirect("/hasil/{$sesi->uuid}");

            $sesi->forceFill(['laporan_terbuka_at' => now(), 'user_id' => $this->pemilik()->id])->save();
            $this->get("/laporan/{$sesi->uuid}")->assertOk()->assertSee('Rencana 30 Hari')->assertSee(Tipe::DATA[$kode]['refleksi']);
        }
    }

    public function test_jawaban_netral_dan_campuran(): void
    {
        $modul = ModulTes::where('kode', 'kepribadian')->first();
        $jawaban = $modul->pertanyaan->mapWithKeys(fn ($p) => [$p->id => 3])->all();
        $sesi = $this->kirimTes('kepribadian', $jawaban);
        $this->assertSame(50, $sesi->skor['TF']['T']);
        $this->assertSame('ESTJ', $sesi->hasil_kode); // seri → huruf kiri
    }

    public function test_modul_lain_dihitung_dan_tampil(): void
    {
        foreach (['kekuatan-karakter', 'purpose-growth', 'pengembangan-diri-muslim'] as $slug) {
            $modul = ModulTes::where('slug', $slug)->first();
            $jawaban = [];
            foreach ($modul->pertanyaan as $i => $p) {
                $jawaban[$p->id] = $p->terbalik ? 1 : ($i % 3) + 3; // 3..5
            }
            $sesi = $this->kirimTes($slug, $jawaban);
            $this->assertNotEmpty($sesi->hasil_kode);
            foreach ($sesi->skor as $persen) {
                $this->assertGreaterThanOrEqual(0, $persen);
                $this->assertLessThanOrEqual(100, $persen);
            }
            $this->get("/hasil/{$sesi->uuid}")->assertOk();
            $sesi->forceFill(['laporan_terbuka_at' => now(), 'user_id' => $this->pemilik()->id])->save();
            $this->get("/laporan/{$sesi->uuid}")->assertOk()->assertSee('Rencana 30 Hari');
        }
    }

    public function test_item_terbalik_dihitung_terbalik(): void
    {
        $modul = ModulTes::where('kode', 'purpose')->first();
        // Semua setuju penuh: butir terbalik harus menurunkan skor area.
        $jawaban = $modul->pertanyaan->mapWithKeys(fn ($p) => [$p->id => 5])->all();
        $sesi = $this->kirimTes('purpose-growth', $jawaban);
        $this->assertSame(80, $sesi->skor['makna']); // 4 dari 5 butir positif
    }

    public function test_validasi_jawaban_tidak_lengkap(): void
    {
        $jawaban = $this->jawabKepribadian('INTJ');
        array_pop($jawaban);
        $this->post('/tes/kepribadian', ['nama' => 'A', 'email' => 'a@b.id', 'setuju' => '1', 'jawaban' => $jawaban])
            ->assertSessionHasErrors('jawaban');
        $this->post('/tes/kepribadian', ['nama' => '', 'email' => 'bukan-email', 'jawaban' => $this->jawabKepribadian('INTJ')])
            ->assertSessionHasErrors(['nama', 'email', 'setuju']);
        $this->post('/tes/kepribadian', ['nama' => 'A', 'email' => 'a@b.id', 'setuju' => '1', 'jawaban' => [1 => 9]])
            ->assertSessionHasErrors();
        $this->assertSame(0, SesiTes::count());
    }

    public function test_pembatasan_kiriman_tes(): void
    {
        $jawaban = $this->jawabKepribadian('INTJ');
        for ($i = 0; $i < 20; $i++) {
            $this->post('/tes/kepribadian', ['nama' => 'A', 'email' => 'a@b.id', 'setuju' => '1', 'jawaban' => $jawaban]);
        }
        $this->post('/tes/kepribadian', ['nama' => 'A', 'email' => 'a@b.id', 'setuju' => '1', 'jawaban' => $jawaban])->assertStatus(429);
    }

    public function test_alur_pembayaran_gdc_lewat_hub_sampai_laporan_terbuka(): void
    {
        Mail::fake();
        $this->palsukanHub('pending');

        $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian('ENFP'));
        $this->post("/hasil/{$sesi->uuid}/bayar")->assertRedirect();
        $order = Order::first();
        $this->assertSame('gdc_qris', $order->metode_bayar);
        $this->assertSame(['branch_reference_no' => $order->external_id, 'amount' => 49000], $this->generateHub[0]);

        $this->get("/pembayaran/gdc/{$order->order_id}")->assertOk()->assertSee('QRISUJI')->assertSee('Rp 49.000');

        // Klik bayar lagi memakai QR yang sama.
        $this->post("/hasil/{$sesi->uuid}/bayar");
        $this->assertSame(1, Order::count());

        $this->getJson("/pembayaran/gdc/{$order->order_id}/status")->assertJson(['status' => 'pending']);

        // Hub melaporkan lunas.
        $this->palsukanHub('paid');
        $order->update(['dicek_at' => now()->subMinute()]);
        $this->getJson("/pembayaran/gdc/{$order->order_id}/status")->assertJson(['status' => 'lunas', 'redirect' => route('laporan.show', $sesi)]);

        $this->assertSame(Order::LUNAS, $order->fresh()->status);
        $this->assertTrue($sesi->fresh()->laporanTerbuka());
        Mail::assertSent(LaporanSiap::class, 1);

        // Setelah lunas, laporan meminta pembuatan akun dulu.
        $this->get("/laporan/{$sesi->uuid}")->assertRedirect("/akun/buat/{$sesi->uuid}");
        $this->buatAkun($sesi)->assertRedirect("/laporan/{$sesi->uuid}");
        $this->get("/laporan/{$sesi->uuid}")->assertOk()->assertSee('Rencana 30 Hari');
        $this->get("/pembayaran/gdc/{$order->order_id}")->assertRedirect("/laporan/{$sesi->uuid}");
    }

    public function test_notifikasi_dari_hub(): void
    {
        Mail::fake();
        $this->palsukanHub('pending');
        $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian('ISTJ'));
        $this->post("/hasil/{$sesi->uuid}/bayar");
        $order = Order::first();

        // Tanpa / dengan kunci salah ditolak.
        $this->postJson('/webhooks/hub-qris/notification', ['reference_no' => $order->external_id, 'status' => 'paid'])->assertStatus(401);
        $this->postJson('/webhooks/hub-qris/notification', ['reference_no' => $order->external_id, 'status' => 'paid'], ['X-Branch-Key' => 'salah'])->assertStatus(401);

        // Kunci benar tapi hub masih bilang pending: laporan tetap terkunci.
        $this->postJson('/webhooks/hub-qris/notification', ['reference_no' => $order->external_id, 'status' => 'paid'], ['X-Branch-Key' => 'kunci-cabang-uji'])->assertOk();
        $this->assertSame(Order::PENDING, $order->fresh()->status);

        // Hub mengonfirmasi lunas.
        $this->palsukanHub('paid');
        $this->postJson('/webhooks/hub-qris/notification', ['reference_no' => $order->external_id, 'status' => 'paid'], ['X-Branch-Key' => 'kunci-cabang-uji'])->assertOk()->assertJson(['status' => 'ok']);
        $this->assertTrue($sesi->fresh()->laporanTerbuka());

        $this->postJson('/webhooks/hub-qris/notification', ['reference_no' => 'tidak-ada'], ['X-Branch-Key' => 'kunci-cabang-uji'])->assertStatus(404);
    }

    public function test_status_gagal_dan_kedaluwarsa_dari_hub(): void
    {
        $this->palsukanHub('failed');
        $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian('INFP'));
        $this->post("/hasil/{$sesi->uuid}/bayar");
        $order = Order::first();
        $this->getJson("/pembayaran/gdc/{$order->order_id}/status")->assertJson(['status' => 'gagal']);
        $this->assertFalse($sesi->fresh()->laporanTerbuka());

        $this->palsukanHub('expired');
        $this->post("/hasil/{$sesi->uuid}/bayar");
        $order2 = Order::latest('id')->first();
        $this->getJson("/pembayaran/gdc/{$order2->order_id}/status")->assertJson(['status' => 'kedaluwarsa']);
    }

    public function test_qr_gdc_kedaluwarsa(): void
    {
        $this->palsukanHub('pending');
        $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian('ESTP'));
        $this->post("/hasil/{$sesi->uuid}/bayar");
        $order = Order::first();
        $order->update(['kedaluwarsa_at' => now()->subMinute()]);
        $this->get("/pembayaran/gdc/{$order->order_id}")->assertOk()->assertSee('kedaluwarsa');
        $this->assertSame(Order::KEDALUWARSA, $order->fresh()->status);
        $this->post("/hasil/{$sesi->uuid}/bayar");
        $this->assertSame(2, Order::count());
    }

    public function test_hub_gagal_generate_tampil_pesan(): void
    {
        $this->palsukanHub('pending', gagalGenerate: true);
        $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian('ENTP'));
        $this->from("/hasil/{$sesi->uuid}")->post("/hasil/{$sesi->uuid}/bayar")->assertRedirect("/hasil/{$sesi->uuid}");
        $this->get("/hasil/{$sesi->uuid}")->assertSee('QRIS pembayaran gagal dibuat');
    }

    public function test_tanpa_kunci_hub_tampil_pesan(): void
    {
        config(['hubqris.api_key' => null]);
        $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian('ESFP'));
        $this->from("/hasil/{$sesi->uuid}")->post("/hasil/{$sesi->uuid}/bayar")->assertRedirect("/hasil/{$sesi->uuid}");
        $this->get("/hasil/{$sesi->uuid}")->assertSee('Pembayaran online belum diaktifkan');
    }

    public function test_qris_manual_dan_pilihan_metode(): void
    {
        Mail::fake();
        Storage::fake('local');
        $this->palsukanHub('pending');
        Pengaturan::simpan('qris_gambar', 'uploads/qris-uji.png');
        Pengaturan::simpan('pembayaran_mode', 'keduanya');

        $sesi = $this->kirimTes('kekuatan-karakter', ModulTes::where('kode', 'kekuatan')->first()->pertanyaan->mapWithKeys(fn ($p) => [$p->id => 4])->all());
        $this->post("/hasil/{$sesi->uuid}/bayar")->assertOk()->assertSee('QRIS otomatis')->assertSee('QRIS manual');

        $this->post("/hasil/{$sesi->uuid}/bayar", ['metode' => 'qris'])->assertRedirect();
        $order = Order::where('metode_bayar', 'qris_manual')->first();
        $this->get("/pembayaran/qris/{$order->order_id}")->assertOk()->assertSee('Rp 29.000')->assertSee('uploads/qris-uji.png');

        $this->post("/pembayaran/qris/{$order->order_id}/bukti", ['bukti' => 'bukan-file'])->assertSessionHasErrors('bukti');
        $this->post("/pembayaran/qris/{$order->order_id}/bukti", ['bukti' => UploadedFile::fake()->image('bukti.png')])->assertRedirect();
        $order->refresh();
        $this->assertNotNull($order->bukti_bayar);
        Storage::disk('local')->assertExists($order->bukti_bayar);
        $this->get("/pembayaran/qris/{$order->order_id}")->assertSee('Menunggu verifikasi admin');
        $this->assertFalse($sesi->fresh()->laporanTerbuka());

        // Mode hanya QRIS manual: langsung ke QRIS manual tanpa halaman pilihan.
        Pengaturan::simpan('pembayaran_mode', 'qris');
        $this->post("/hasil/{$sesi->uuid}/bayar")->assertRedirect("/pembayaran/qris/{$order->order_id}");
        // Mode nonaktif.
        Pengaturan::simpan('pembayaran_mode', 'nonaktif');
        $this->from("/hasil/{$sesi->uuid}")->post("/hasil/{$sesi->uuid}/bayar")->assertRedirect("/hasil/{$sesi->uuid}");
        // Metode yang tidak aktif ditolak.
        Pengaturan::simpan('pembayaran_mode', 'gdc');
        $this->from("/hasil/{$sesi->uuid}")->post("/hasil/{$sesi->uuid}/bayar", ['metode' => 'qris'])->assertSessionHas('error');
    }

    public function test_modul_gratis_langsung_terbuka(): void
    {
        ModulTes::where('kode', 'muslim')->update(['harga' => 0]);
        $modul = ModulTes::where('kode', 'muslim')->first();
        $sesi = $this->kirimTes('pengembangan-diri-muslim', $modul->pertanyaan->mapWithKeys(fn ($p) => [$p->id => 4])->all());
        $this->assertTrue($sesi->laporanTerbuka());
        $this->get("/laporan/{$sesi->uuid}")->assertRedirect("/akun/buat/{$sesi->uuid}");
    }

    public function test_akun_pelanggan(): void
    {
        Notification::fake();
        ModulTes::query()->update(['harga' => 0]); // laporan langsung terbuka

        $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian('INFJ'));
        $this->get("/akun/buat/{$sesi->uuid}")->assertOk()->assertSee('ahmad@contoh.id');

        // Validasi.
        $this->buatAkun($sesi, ['username' => 'ada spasi', 'no_hp' => 'abc', 'password_confirmation' => 'beda'])
            ->assertSessionHasErrors(['username', 'no_hp', 'password']);
        $this->pemilik();
        $this->buatAkun($sesi, ['email' => 'pemilik@contoh.id'])->assertSessionHasErrors('email');
        $this->buatAkun($sesi, ['username' => 'pemilik'])->assertSessionHasErrors('username');

        $this->buatAkun($sesi)->assertRedirect("/laporan/{$sesi->uuid}");
        $user = User::where('username', 'ahmad_uji')->first();
        $this->assertSame('081234567890', $user->no_hp);
        $this->assertSame($user->id, $sesi->fresh()->user_id);
        $this->assertAuthenticatedAs($user);
        $this->get('/akun')->assertOk()->assertSee('Tes Kepribadian 16 Tipe')->assertSee('INFJ');
        $this->get("/akun/buat/{$sesi->uuid}")->assertRedirect("/laporan/{$sesi->uuid}");

        // Tes baru saat login langsung tersimpan ke akun.
        $sesi2 = $this->kirimTes('kepribadian', $this->jawabKepribadian('ENTP'));
        $this->assertSame($user->id, $sesi2->user_id);

        // Ganti nomor HP & password.
        $this->put('/akun', ['no_hp' => '089900000000', 'password_lama' => 'salah', 'password' => 'BaruSekali1', 'password_confirmation' => 'BaruSekali1'])->assertSessionHasErrors('password_lama');
        $this->put('/akun', ['no_hp' => '089900000000', 'password_lama' => 'RahasiaKuat1', 'password' => 'BaruSekali1', 'password_confirmation' => 'BaruSekali1'])->assertSessionHasNoErrors();
        $this->assertSame('089900000000', $user->fresh()->no_hp);

        $this->post('/keluar')->assertRedirect('/');
        $this->assertGuest();
        $this->get('/akun')->assertRedirect('/masuk');

        // Masuk dengan username maupun email.
        $this->post('/masuk', ['login' => 'ahmad_uji', 'password' => 'RahasiaKuat1'])->assertSessionHasErrors('login');
        $this->post('/masuk', ['login' => 'ahmad_uji', 'password' => 'BaruSekali1'])->assertRedirect('/akun');
        $this->post('/keluar');
        $this->post('/masuk', ['login' => 'AHMAD@contoh.id', 'password' => 'BaruSekali1'])->assertRedirect('/akun');

        // Simpan hasil dari tautan ke akun.
        $this->post('/keluar');
        $sesi3 = $this->kirimTes('kekuatan-karakter', ModulTes::where('kode', 'kekuatan')->first()->pertanyaan->mapWithKeys(fn ($p) => [$p->id => 4])->all());
        $this->assertNull($sesi3->user_id);
        $this->post('/masuk', ['login' => 'ahmad_uji', 'password' => 'BaruSekali1']);
        $this->get("/hasil/{$sesi3->uuid}")->assertSee('Simpan ke akunku');
        $this->post("/hasil/{$sesi3->uuid}/simpan")->assertRedirect();
        $this->assertSame($user->id, $sesi3->fresh()->user_id);

        // Pelanggan tidak bisa masuk admin.
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/keluar');

        // Lupa password.
        $this->post('/lupa-password', ['email' => 'tidakada@contoh.id'])->assertSessionHas('sukses');
        Notification::assertNothingSent();
        $this->post('/lupa-password', ['email' => 'ahmad@contoh.id'])->assertSessionHas('sukses');
        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function ($n) use (&$token) {
            $token = $n->token;

            return true;
        });
        $this->get("/reset-password/{$token}?email=ahmad@contoh.id")->assertOk();
        $this->post('/reset-password', ['token' => 'salah', 'email' => 'ahmad@contoh.id', 'password' => 'Lagi12345', 'password_confirmation' => 'Lagi12345'])->assertSessionHasErrors('email');
        $this->post('/reset-password', ['token' => $token, 'email' => 'ahmad@contoh.id', 'password' => 'Lagi12345', 'password_confirmation' => 'Lagi12345'])->assertRedirect('/masuk');
        $this->post('/masuk', ['login' => 'ahmad_uji', 'password' => 'Lagi12345'])->assertRedirect('/akun');
        $this->post('/keluar');

        // Admin tidak bisa masuk lewat halaman pelanggan.
        User::create(['name' => 'Adm', 'username' => 'adm', 'email' => 'adm@contoh.id', 'password' => 'rahasia123', 'is_admin' => true]);
        $this->post('/masuk', ['login' => 'adm', 'password' => 'rahasia123'])->assertSessionHasErrors('login');
    }

    public function test_kelola_admin_pemilik_dan_petugas(): void
    {
        $pemilik = User::create(['name' => 'Pak Pemilik', 'username' => 'pemilik1', 'email' => 'pemilik1@uji.id', 'password' => 'rahasia123', 'is_admin' => true, 'peran' => 'pemilik']);

        // Pemilik melihat menu & daftar admin.
        $this->actingAs($pemilik)->get('/admin')->assertSee('Admin &amp; Petugas', false);
        $this->actingAs($pemilik)->get('/admin/pengguna')->assertOk()->assertSee('Pak Pemilik');
        $this->actingAs($pemilik)->get('/admin/pengguna/create')->assertOk();

        // Validasi.
        $this->actingAs($pemilik)->post('/admin/pengguna', ['name' => '', 'username' => 'pemilik1', 'email' => 'pemilik1@uji.id', 'peran' => 'raja', 'password' => 'pendek', 'password_confirmation' => 'beda'])
            ->assertSessionHasErrors(['name', 'username', 'email', 'peran', 'password']);

        // Buat petugas.
        $this->actingAs($pemilik)->post('/admin/pengguna', ['name' => 'Bu Petugas', 'username' => 'Petugas1', 'email' => 'PETUGAS1@uji.id', 'no_hp' => '081211112222', 'peran' => 'petugas', 'aktif' => '1', 'password' => 'Petugas123', 'password_confirmation' => 'Petugas123'])
            ->assertRedirect('/admin/pengguna');
        $petugas = User::where('username', 'petugas1')->first();
        $this->assertTrue($petugas->is_admin);
        $this->assertSame('petugas', $petugas->peran);
        $this->assertSame('petugas1@uji.id', $petugas->email);
        $this->assertFalse($petugas->pemilik());

        // Petugas bisa login admin & operasional, tapi tidak bisa kelola admin.
        auth()->logout();
        $this->post('/admin/login', ['email' => 'petugas1@uji.id', 'password' => 'Petugas123'])->assertRedirect('/admin');
        $this->assertNotNull($petugas->fresh()->terakhir_masuk_at);
        $this->get('/admin')->assertOk()->assertDontSee('Admin &amp; Petugas', false);
        $this->get('/admin/order')->assertOk();
        $this->get('/admin/pengguna')->assertRedirect('/admin');
        $this->post('/admin/pengguna', ['name' => 'X'])->assertRedirect('/admin');
        $this->delete("/admin/pengguna/{$pemilik->id}")->assertRedirect('/admin');
        $this->assertNotNull($pemilik->fresh());
        $this->post('/admin/logout');

        // Pemilik mengubah petugas (tanpa ganti password) lalu menonaktifkannya.
        $this->actingAs($pemilik)->put("/admin/pengguna/{$petugas->id}", ['name' => 'Bu Petugas Baru', 'username' => 'petugas1', 'email' => 'petugas1@uji.id', 'peran' => 'petugas'])
            ->assertRedirect('/admin/pengguna');
        $this->assertSame('Bu Petugas Baru', $petugas->fresh()->name);
        $this->assertFalse($petugas->fresh()->aktif);
        auth()->logout();
        $this->post('/admin/login', ['email' => 'petugas1@uji.id', 'password' => 'Petugas123'])->assertSessionHasErrors('email');

        // Petugas yang sedang login lalu dinonaktifkan langsung dikeluarkan.
        $petugas->forceFill(['aktif' => true])->save();
        $this->post('/admin/login', ['email' => 'petugas1@uji.id', 'password' => 'Petugas123']);
        $petugas->forceFill(['aktif' => false])->save();
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest();

        // Pengaman: tidak bisa menurunkan/nonaktifkan/hapus diri sendiri, dan pemilik aktif terakhir tetap ada.
        $this->actingAs($pemilik)->put("/admin/pengguna/{$pemilik->id}", ['name' => 'Pak Pemilik', 'username' => 'pemilik1', 'email' => 'pemilik1@uji.id', 'peran' => 'petugas', 'aktif' => '1'])
            ->assertSessionHas('error');
        $this->assertSame('pemilik', $pemilik->fresh()->peran);
        $this->actingAs($pemilik)->delete("/admin/pengguna/{$pemilik->id}")->assertSessionHas('error');
        $this->assertNotNull($pemilik->fresh());

        $pemilik2 = User::create(['name' => 'Pemilik Dua', 'username' => 'pemilik2', 'email' => 'p2@uji.id', 'password' => 'rahasia123', 'is_admin' => true, 'peran' => 'pemilik', 'aktif' => true]);
        $this->actingAs($pemilik)->put("/admin/pengguna/{$pemilik2->id}", ['name' => 'Pemilik Dua', 'username' => 'pemilik2', 'email' => 'p2@uji.id', 'peran' => 'petugas', 'aktif' => '1'])->assertSessionHasNoErrors();
        $this->assertSame('petugas', $pemilik2->fresh()->peran);

        // Ganti password lewat form ubah.
        $this->actingAs($pemilik)->put("/admin/pengguna/{$pemilik2->id}", ['name' => 'Pemilik Dua', 'username' => 'pemilik2', 'email' => 'p2@uji.id', 'peran' => 'petugas', 'aktif' => '1', 'password' => 'BaruBanget9', 'password_confirmation' => 'BaruBanget9']);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('BaruBanget9', $pemilik2->fresh()->password));

        // Hapus petugas.
        $this->actingAs($pemilik)->delete("/admin/pengguna/{$petugas->id}")->assertRedirect('/admin/pengguna');
        $this->assertNull($petugas->fresh());

        // Akun pelanggan tidak bisa diakses lewat menu ini.
        $pelanggan = User::create(['name' => 'Pelanggan', 'username' => 'pel', 'email' => 'pel@uji.id', 'password' => 'rahasia123']);
        $this->actingAs($pemilik)->get("/admin/pengguna/{$pelanggan->id}/edit")->assertNotFound();
        $this->actingAs($pemilik)->delete("/admin/pengguna/{$pelanggan->id}")->assertNotFound();
        $this->assertNotNull($pelanggan->fresh());
    }

    public function test_admin(): void
    {
        Mail::fake();
        Storage::fake('local');
        $this->palsukanHub('pending');
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@uji.id', 'password' => 'rahasia123', 'is_admin' => true, 'peran' => 'pemilik']);
        $biasa = User::create(['name' => 'B', 'email' => 'b@uji.id', 'password' => 'rahasia123']);

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/admin/login', ['email' => 'b@uji.id', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'admin@uji.id', 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => 'admin@uji.id', 'password' => 'rahasia123'])->assertRedirect('/admin');

        $sesi = $this->kirimTes('kepribadian', $this->jawabKepribadian('ENTJ'));
        $this->post("/hasil/{$sesi->uuid}/bayar");
        $order = Order::first();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Order lunas')->assertSee('ENTJ');
        $this->actingAs($admin)->get('/admin/hasil?q=ahmad')->assertOk()->assertSee('Ahmad Uji');
        $this->actingAs($admin)->get('/admin/order?status=pending')->assertOk()->assertSee($order->order_id);
        $this->actingAs($admin)->get('/admin/modul')->assertOk();

        $this->actingAs($admin)->post("/admin/order/{$order->id}/lunas")->assertRedirect();
        $this->assertSame(Order::LUNAS, $order->fresh()->status);
        $this->assertTrue($sesi->fresh()->laporanTerbuka());

        $m = ModulTes::where('kode', 'kekuatan')->first();
        $this->actingAs($admin)->put("/admin/modul/{$m->id}", ['nama' => 'Tes Kekuatan', 'harga' => 35000, 'durasi_menit' => 5])->assertRedirect();
        $this->assertSame(35000, $m->fresh()->harga);
        $this->actingAs($admin)->put("/admin/modul/{$m->id}", ['nama' => 'Tes Kekuatan', 'harga' => 5000, 'durasi_menit' => 5])->assertSessionHasErrors('harga');
        $this->assertSame(35000, $m->fresh()->harga);
        $this->assertFalse($m->fresh()->aktif);
        $this->get('/tes/kekuatan-karakter')->assertNotFound();

        // Kelola soal: modul kepribadian (pakai kutub) dan modul area biasa (pakai terbalik).
        $kepribadian = ModulTes::where('kode', 'kepribadian')->first();
        $this->actingAs($admin)->get("/admin/modul/{$kepribadian->slug}/pertanyaan")->assertOk()->assertSee('Saya lebih bersemangat');
        $this->actingAs($admin)->get("/admin/modul/{$kepribadian->slug}/pertanyaan/tambah")->assertOk();
        $this->actingAs($admin)->post("/admin/modul/{$kepribadian->slug}/pertanyaan", ['dimensi' => 'EI', 'kutub' => 'X', 'urutan' => 1, 'teks' => 'uji'])
            ->assertSessionHasErrors('kutub');
        $this->actingAs($admin)->post("/admin/modul/{$kepribadian->slug}/pertanyaan", ['dimensi' => 'EI', 'kutub' => 'E', 'urutan' => 99, 'teks' => 'Saya senang keramaian uji.', 'aktif' => '1'])
            ->assertRedirect("/admin/modul/{$kepribadian->slug}/pertanyaan");
        $baru = Pertanyaan::where('teks', 'Saya senang keramaian uji.')->first();
        $this->assertSame('EI', $baru->dimensi);
        $this->assertSame('E', $baru->kutub);
        $this->assertFalse($baru->terbalik);

        $this->actingAs($admin)->put("/admin/modul/{$kepribadian->slug}/pertanyaan/{$baru->id}", ['dimensi' => 'SN', 'kutub' => 'S', 'urutan' => 99, 'teks' => 'Diubah.'])
            ->assertRedirect();
        $this->assertSame('SN', $baru->fresh()->dimensi);

        // Naik/turun: soal baru (urutan tertinggi) naik seharusnya menukar posisi dengan tetangganya.
        $urutanBaru = $baru->fresh()->urutan;
        $tetangga = $kepribadian->pertanyaan()->where('urutan', '<', $urutanBaru)->orderByDesc('urutan')->first();
        $urutanTetangga = $tetangga->urutan;
        $this->actingAs($admin)->post("/admin/modul/{$kepribadian->slug}/pertanyaan/{$baru->id}/naik")->assertRedirect();
        $this->assertSame($urutanBaru, $tetangga->fresh()->urutan);
        $this->assertSame($urutanTetangga, $baru->fresh()->urutan);

        $this->actingAs($admin)->delete("/admin/modul/{$kepribadian->slug}/pertanyaan/{$baru->id}")->assertRedirect();
        $this->assertNull(Pertanyaan::find($baru->id));

        // Modul tanpa kutub (pakai 'terbalik').
        $purpose = ModulTes::where('kode', 'purpose')->first();
        $this->actingAs($admin)->post("/admin/modul/{$purpose->slug}/pertanyaan", ['dimensi' => 'makna', 'urutan' => 50, 'teks' => 'Soal uji purpose.', 'terbalik' => '1', 'aktif' => '1'])
            ->assertRedirect();
        $barunya = Pertanyaan::where('teks', 'Soal uji purpose.')->first();
        $this->assertTrue($barunya->terbalik);
        $this->assertNull($barunya->kutub);
        $this->actingAs($admin)->post("/admin/modul/{$purpose->slug}/pertanyaan", ['dimensi' => 'bukan-area', 'urutan' => 1, 'teks' => 'x'])
            ->assertSessionHasErrors('dimensi');

        // Pertanyaan tidak bisa diakses lewat modul lain (IDOR guard).
        $this->actingAs($admin)->get("/admin/modul/{$purpose->slug}/pertanyaan/{$barunya->id}/ubah")->assertOk();
        $this->actingAs($admin)->get("/admin/modul/{$kepribadian->slug}/pertanyaan/{$barunya->id}/ubah")->assertNotFound();

        // Pengaturan pembayaran.
        $this->actingAs($admin)->get('/admin/pembayaran')->assertOk()->assertSee('API key cabang terpasang')->assertSee('webhooks/hub-qris/notification');
        $gambar = UploadedFile::fake()->image('qris.png', 300, 300);
        $this->actingAs($admin)->put('/admin/pembayaran', ['pembayaran_mode' => 'keduanya', 'qris_gambar' => $gambar, 'qris_nama' => 'ERAMUSLIM', 'wa_konfirmasi' => '0812 3456 7890'])->assertRedirect();
        $this->assertSame('keduanya', Pengaturan::ambil('pembayaran_mode'));
        $this->assertSame('081234567890', Pengaturan::ambil('wa_konfirmasi'));
        $path = Pengaturan::ambil('qris_gambar');
        $this->assertFileExists(public_path($path));
        $this->actingAs($admin)->put('/admin/pembayaran', ['pembayaran_mode' => 'sembarang'])->assertSessionHasErrors('pembayaran_mode');

        // Verifikasi bukti QRIS manual.
        $sesi2 = $this->kirimTes('purpose-growth', ModulTes::where('kode', 'purpose')->first()->pertanyaan->mapWithKeys(fn ($p) => [$p->id => 3])->all());
        $this->post("/hasil/{$sesi2->uuid}/bayar", ['metode' => 'qris']);
        $o2 = Order::where('metode_bayar', 'qris_manual')->first();
        $this->post("/pembayaran/qris/{$o2->order_id}/bukti", ['bukti' => UploadedFile::fake()->image('b.jpg')]);
        $this->actingAs($admin)->get('/admin')->assertSee('menunggu verifikasi');
        $this->actingAs($admin)->get('/admin/order?verifikasi=1')->assertSee($o2->order_id)->assertSee('Lihat bukti bayar');
        $this->actingAs($admin)->get("/admin/order/{$o2->id}/bukti")->assertOk();
        $this->actingAs($admin)->post("/admin/order/{$o2->id}/lunas")->assertRedirect();
        $this->assertTrue($sesi2->fresh()->laporanTerbuka());
        $this->get("/pembayaran/qris/{$o2->order_id}")->assertSee('Pembayaran terverifikasi');

        File::delete(public_path($path));
        auth()->logout();
        $this->get("/admin/order/{$o2->id}/bukti")->assertRedirect('/admin/login');
        $this->actingAs($biasa)->get('/admin')->assertRedirect('/admin/login');
    }
}
