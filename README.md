# Sampein (`sampein.id`)

> *"Belajar bareng, sampai bisa."*

**Sampein** adalah platform latihan soal publik gratis untuk siswa **SD dan SMP** tanpa sistem login siswa. Pengunjung cukup memilih mata pelajaran, tingkatan, kelas, lalu mengerjakan soal pilihan ganda dan esai, melihat skor secara instan, dan membuka pembahasan melalui gerbang rekomendasi link afiliasi (TikTok Shop, Shopee, Tokopedia, Lazada, dan lainnya).

---

## Fitur Utama

- **Publik & Anonim (Tanpa Login Siswa):** Alur berurutan `Pelajaran > Tingkatan (SD/SMP) > Kelas (1-9) > Paket Soal > Kerjakan > Hasil > Gerbang Afiliasi > Pembahasan`.
- **UI Ramah Anak (Tema Ungu & Putih):** Font Nunito / Plus Jakarta Sans berukuran besar (`18px` dasar, `20-22px` soal), tombol besar (`min-h-[56px]`), progress bar, timer sticky, navigasi chip nomor soal, modal konfirmasi, serta penyimpanan sementara di `sessionStorage`.
- **Penilaian Otomatis (`ScoringService`):** Pilihan ganda dinilai penuh/nol, sementara esai dinilai otomatis berbasis kata kunci berbobot dan normalisasi teks.
- **Gerbang Afiliasi & Smart Redirect (`/go/{id}`):**
  - Mendukung mode `after_click` dan `after_countdown` yang dapat diatur dari admin.
  - Pemilihan link otomatis berdasarkan `priority DESC`, kecocokan target paling spesifik (`kelas > tingkatan > mapel > umum`), dan `sort_order ASC`.
  - Deteksi perangkat (desktop vs Android/iOS mobile) dengan halaman perantara deep link + fallback otomatis ke `web_url`.
  - Tracking klik di tabel `affiliate_clicks` lengkap dengan device, OS, IP, dan referrer.
- **Panel Admin Filament (`/admin`):** Manajemen penuh Mata Pelajaran, Tingkatan, Kelas, Paket Soal + Soal (PG & Esai + duplikat/reorder), Link Afiliasi + Penargetan + Reorder, Riwayat Pengerjaan (read-only), Halaman Pengaturan, serta Dashboard Widget analitik.

---

## Persyaratan Sistem

- PHP `^8.3` (dengan ekstensi `pdo_mysql`, `mbstring`, `intl`, `xml`, `gd`)
- Composer `^2.x`
- Node.js `^20+` & npm
- MySQL `8.0+`

---

## Cara Instalasi

1. **Install dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi file `.env`:**
   Salin `.env.example` ke `.env` (jika belum ada), lalu sesuaikan koneksi database dan akun admin:
   ```env
   APP_NAME=Sampein
   APP_LOCALE=id
   APP_FALLBACK_LOCALE=id
   APP_FAKER_LOCALE=id_ID

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=belajar_bareng_sampein_id
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_NAME="Admin Sampein"
   ADMIN_EMAIL=admin@sampein.id
   ADMIN_PASSWORD=sampein-admin-123
   ```

3. **Generate key, storage link, migrasi & seeder:**
   ```bash
   php artisan key:generate
   php artisan storage:link
   php artisan migrate --seed
   ```
   Seeder akan mengisi:
   - Akun admin dari variabel `.env` (`ADMIN_EMAIL` / `ADMIN_PASSWORD`)
   - 9 pengaturan default di tabel `settings`
   - 6 mata pelajaran (Bahasa Indonesia, Matematika, IPA, IPS, Bahasa Inggris, PKN)
   - 2 tingkatan (`SD`, `SMP`) & 9 kelas (`Kelas 1`–`Kelas 9`)
   - 3 paket soal demo (masing-masing 5 soal PG + 2 soal esai lengkap dengan pembahasan)
   - 4 contoh link afiliasi dengan prioritas & penargetan berbeda

4. **Build asset frontend (Vite + Tailwind CSS):**
   ```bash
   npm run build
   ```
   Untuk mode pengembangan:
   ```bash
   npm run dev
   php artisan serve
   ```

---

## Cara Login Admin

1. Buka `http://localhost:8000/admin` (atau domain Anda `/admin`).
2. Masuk menggunakan kredensial yang diatur pada `.env`:
   - **Email:** nilai `ADMIN_EMAIL` (default: `admin@sampein.id`)
   - **Password:** nilai `ADMIN_PASSWORD` (default: `sampein-admin-123`)
3. Segera ubah `ADMIN_PASSWORD` sebelum deploy ke server produksi.

---

## Cara Menambah Paket Soal & Soal

1. Masuk ke `/admin` > menu **Kurikulum & Soal > Paket Soal**.
2. Klik **New Paket Soal**, pilih **Mata Pelajaran** dan **Kelas**, isi judul, durasi (opsional), KKM, lalu aktifkan toggle **Terbitkan (Publik)**.
3. Simpan paket soal. Di bagian bawah halaman edit akan muncul tab **Daftar Soal** (`QuestionsRelationManager`).
4. Klik **Tambah Soal**, pilih tipe:
   - **Pilihan Ganda:** Isi pertanyaan, pembahasan, dan repeater opsi A–E (pastikan menandai tepat 1 jawaban benar).
   - **Esai:** Isi pertanyaan, pembahasan, **Jawaban Ideal**, **Rasio Minimal Kata Kunci**, serta daftar **Kata Kunci & Bobot** untuk penilaian otomatis.
5. Urutan soal bisa diatur dengan drag & drop, dan soal dapat diduplikasi lewat tombol **Duplikat**.

---

## Cara Menambah Link Afiliasi

1. Masuk ke `/admin` > menu **Monetisasi & Afiliasi > Link Afiliasi**.
2. Isi judul produk, platform (`TikTok Shop`, `Shopee`, `Tokopedia`, `Lazada`, `Lainnya`), deskripsi, gambar opsional, teks tombol, serta **Web URL** (wajib).
3. Opsional: isi **Android Deep Link** dan **iOS Deep Link** untuk membuka aplikasi langsung di HP (otomatis fallback ke Web URL jika aplikasi tidak terbuka).
4. Atur **Prioritas** (angka lebih besar tampil lebih dulu), **Urutan Tampil (`sort_order`)**, jadwal tayang (`starts_at` / `ends_at`), dan **Batas Jumlah Tampil**.
5. Pada bagian **Penargetan**, pilih Tingkatan, Kelas, atau Mata Pelajaran tertentu (kosongkan semua jika ingin tampil untuk seluruh soal).
6. Pengaturan perilaku gerbang (`after_click` vs `after_countdown`, jumlah link tampil, durasi hitung mundur, dan timeout fallback) tersedia di menu **Laporan & Pengaturan > Pengaturan**.

---

## Menjalankan Automated Test

Proyek ini menggunakan **Pest**. Pastikan database test pada `phpunit.xml` (`belajar_bareng_sampein_id_test`) tersedia di MySQL, lalu jalankan:

```bash
php artisan test
```
