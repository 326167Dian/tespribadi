// Navigasi tes per halaman + simpan progres di localStorage.
(function () {
  const form = document.getElementById('form-tes');
  if (!form) return;

  const kunci = form.dataset.kunci;
  const halaman = Array.from(form.querySelectorAll('.halaman-tes'));
  const soal = Array.from(form.querySelectorAll('.soal'));
  const nav = document.getElementById('navigasi');
  const tombolLanjut = nav.querySelector('[data-aksi="lanjut"]');
  const tombolKembali = nav.querySelector('[data-aksi="kembali"]');
  const tombolKirim = document.getElementById('tombol-kirim');
  const teksProgres = document.getElementById('teks-progres');
  const batangProgres = document.getElementById('batang-progres');
  const adaGalat = !!form.querySelector('.pesan-galat:not([hidden])');
  let posisi = 0;

  function muat() {
    try { return JSON.parse(localStorage.getItem(kunci) || '{}'); } catch (e) { return {}; }
  }
  function simpan(data) {
    try { localStorage.setItem(kunci, JSON.stringify(data)); } catch (e) { /* penyimpanan tidak tersedia */ }
  }

  // Pulihkan jawaban tersimpan (kecuali yang sudah dikembalikan server lewat old()).
  const tersimpan = muat();
  Object.entries(tersimpan.jawaban || {}).forEach(([id, v]) => {
    const r = form.querySelector(`input[name="jawaban[${id}]"][value="${v}"]`);
    if (r && !form.querySelector(`input[name="jawaban[${id}]"]:checked`)) r.checked = true;
  });
  ['nama', 'email'].forEach((f) => { if (tersimpan[f] && !form[f].value) form[f].value = tersimpan[f]; });

  function kumpulkan() {
    const data = { jawaban: {}, nama: form.nama.value, email: form.email.value };
    soal.forEach((s) => {
      const c = s.querySelector('input:checked');
      if (c) data.jawaban[s.dataset.soal] = c.value;
    });
    return data;
  }

  function perbaruiProgres() {
    const terjawab = soal.filter((s) => s.querySelector('input:checked')).length;
    teksProgres.textContent = `${terjawab} / ${soal.length}`;
    batangProgres.style.width = `${(terjawab / soal.length) * 100}%`;
  }

  function halamanLengkap(el) {
    const belum = Array.from(el.querySelectorAll('.soal')).filter((s) => !s.querySelector('input:checked'));
    soal.forEach((s) => s.classList.remove('belum'));
    belum.forEach((s) => s.classList.add('belum'));
    if (belum.length) belum[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    return belum.length === 0;
  }

  function tampilkan(i) {
    posisi = Math.max(0, Math.min(i, halaman.length - 1));
    halaman.forEach((h, j) => h.classList.toggle('aktif', j === posisi));
    const intro = halaman[posisi].dataset.halaman === 'intro';
    const akhir = posisi === halaman.length - 1;
    nav.hidden = intro;
    tombolLanjut.hidden = akhir;
    tombolKirim.hidden = !akhir;
    tombolKembali.disabled = posisi <= 1;
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  form.addEventListener('change', (e) => {
    if (e.target.type === 'radio') {
      e.target.closest('.soal').classList.remove('belum');
      perbaruiProgres();
      // Gulir otomatis ke soal berikutnya pada halaman yang sama.
      const s = e.target.closest('.soal');
      const berikut = s.nextElementSibling;
      if (berikut && berikut.classList.contains('soal') && !berikut.querySelector('input:checked')) {
        setTimeout(() => berikut.scrollIntoView({ behavior: 'smooth', block: 'center' }), 150);
      }
    }
    simpan(kumpulkan());
  });
  form.addEventListener('input', () => simpan(kumpulkan()));

  form.querySelector('[data-aksi="mulai"]').addEventListener('click', () => {
    // Lanjut ke halaman pertama yang belum lengkap.
    const idx = halaman.findIndex((h, j) => j > 0 && h.querySelector('.soal') && Array.from(h.querySelectorAll('.soal')).some((s) => !s.querySelector('input:checked')));
    tampilkan(idx === -1 ? halaman.length - 1 : idx);
  });
  tombolLanjut.addEventListener('click', () => { if (halamanLengkap(halaman[posisi])) tampilkan(posisi + 1); });
  tombolKembali.addEventListener('click', () => tampilkan(posisi - 1));

  form.addEventListener('submit', (e) => {
    const belum = halaman.findIndex((h) => h.querySelector('.soal') && !Array.from(h.querySelectorAll('.soal')).every((s) => s.querySelector('input:checked')));
    if (belum !== -1) { e.preventDefault(); tampilkan(belum); halamanLengkap(halaman[belum]); return; }
    if (!form.nama.value.trim() || !form.email.value.trim() || !form.setuju.checked) {
      e.preventDefault();
      const g = document.getElementById('galat-akhir');
      g.hidden = false;
      g.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    tombolKirim.disabled = true;
    tombolKirim.textContent = 'Menghitung hasil...';
    try { localStorage.removeItem(kunci); } catch (err) { /* abaikan */ }
  });

  perbaruiProgres();
  if (adaGalat) tampilkan(halaman.length - 1);
})();
