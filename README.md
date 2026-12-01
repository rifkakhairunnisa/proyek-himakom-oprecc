# Sistem Informasi Open Recruitment HIMAKOM

Sistem backend berbasis REST API untuk mengelola proses pendaftaran (*open recruitment*) kepanitiaan maupun pengurus Himpunan Mahasiswa Ilmu Komputer (HIMAKOM). Aplikasi ini mencakup manajemen kegiatan, pengaturan divisi dan kuota, pendataan profil mahasiswa, pengajuan lamaran, hingga verifikasi berkas dan penjadwalan wawancara oleh panitia.

---

## Pembagian Tugas & Ringkasan Kontribusi Tim

| Anggota | Peran / Tanggung Jawab Utama | Ringkasan Fitur / Tugas yang Dikerjakan |
| :--- | :--- | :--- |
| **Rifka** | Perancangan Database, *Migration*, & *Seeder* | Menyusun skema 5 tabel utama, relasi, *migration*, dan *seeder* awal termasuk data akun uji *dummy* |
| **Rusmiani** | Pengembangan Fitur CRUD & *Routing* API | Mengimplementasikan *route* dan *controller* CRUD untuk kegiatan, divisi, profil, dan lamaran |
| **Naira** | Autentikasi, Otorisasi Peran (*Role*), & Validasi Data | Menangani login/registrasi, pembatasan akses peran (`admin`, `panitia`, `mahasiswa`), dan validasi input |
| **Asifa** | Pengujian (*Testing*) Endpoint API & Skenario Fungsional | Menyusun dan menjalankan pengujian *endpoint* (skenario sukses/gagal, *status code*, respons JSON) |
| **Elsa** | Dokumentasi Teknis (`README.md`, ERD) & Antarmuka | Menyusun `README.md`, diagram ERD di `draw.io`, logbook/catatan dokumentasi, dan kelengkapan repositori |

---

## Aktor & Hak Akses Pengguna

1. **Admin**: Mengelola data pengguna, kegiatan *open recruitment*, dan pengawasan keseluruhan sistem.
2. **Panitia**: Mengelola divisi, memverifikasi berkas lamaran, memperbarui status seleksi, memberikan catatan evaluasi, serta mengatur jadwal wawancara.
3. **Mahasiswa**: Melengkapi profil mahasiswa (`student_profiles`) dan mengajukan lamaran ke divisi yang tersedia.

---

## Entity Relationship Diagram (ERD)

Diagram berikut menggambarkan relasi antar 5 tabel bisnis utama yang telah disesuaikan dengan *migration* database:

![ERD HIMAKOM Oprec](docs/erd.png)

> *Catatan: File sumber diagram disimpan di `docs/opreck-himakom.drawio` (jika ada) dan gambar ekspornya di `docs/erd.png`.*

### Ringkasan Struktur Tabel & Relasi

* **`users`**: Menyimpan data akun pengguna (`id`, `name`, `email`, `password`, `role` dengan pilihan `admin`, `panitia`, `mahasiswa`).
* **`student_profiles`** (`1:1` dengan `users`): Menyimpan detail biodata mahasiswa (`id`, `user_id`, `nim`, `prodi`, `angkatan`, `no_wa`, `pengalaman_organisasi`).
* **`activities`**: Menyimpan data kegiatan *open recruitment* (`id`, `nama_kegiatan`, `jenis` [`kepanitiaan` / `pengurus`], `deskripsi`, `tanggal_buka`, `tanggal_tutup`, `status` [`buka` / `tutup`]).
* **`divisions`** (`1:N` dari `activities`): Menyimpan data divisi pada setiap kegiatan (`id`, `activity_id`, `nama_divisi`, `deskripsi_tugas`, `syarat`, `kuota`, `kuota_terisi`).
* **`applications`** (`N:M` penghubung `users` dan `divisions`): Menyimpan riwayat pendaftaran dan hasil seleksi (`id`, `user_id`, `division_id`, `motivasi`, `berkas_path`, `status_seleksi`, `catatan_panitia`, `jadwal_wawancara`), dilengkapi validasi unik pada pasangan `(user_id, division_id)` agar mahasiswa tidak mendaftar dua kali pada divisi yang sama.

---

## Fitur Utama

* **Autentikasi & Manajemen Profil**: Registrasi, login berbasis token, serta pengisian dan pembaruan profil mahasiswa.
* **Manajemen Kegiatan & Divisi**: Pembuatan jadwal kegiatan *open recruitment*, pengaturan kuota divisi, serta syarat pendaftaran.
* **Pendaftaran & Unggah Berkas**: Pengajuan lamaran oleh mahasiswa ke divisi yang masih membuka kuota beserta motivasi dan berkas pendukung.
* **Seleksi & Wawancara**: Pembaruan status seleksi oleh panitia (`menunggu_verifikasi`, `lolos_berkas`, dll.), penambahan catatan panitia, serta penetapan jadwal wawancara.

---

## Cara Menjalankan Proyek Secara Lokal

1. **Clone repositori ini**
   ```bash
   git clone <url-repositori-github-kalian>
   cd <nama-folder-proyek>
   ```

2. **Install dependensi Composer**
   ```bash
   composer install
   ```

3. **Salin file konfigurasi `.env` dan generate application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Atur koneksi database pada file `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_oprec_himakom
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   *(Catatan: hapus tanda `#` pada baris di atas saat menyesuaikan konfigurasi database lokal kalian).*

5. **Jalankan migrasi database dan seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Jalankan server lokal**
   ```bash
   php artisan serve
   ```
   Aplikasi dapat diakses melalui `[http://127.0.0.1:8000](http://127.0.0.1:8000)`.

---

## Akun Uji Dummy (Hasil Seeder)

| Role | Email | Password Uji | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@himakom.ac.id` | `password123` | Akses pengelolaan pengguna & kegiatan |
| **Panitia** | `panitia@himakom.ac.id` | `password123` | Akses pengelolaan divisi & verifikasi/seleksi lamaran |
| **Mahasiswa** | `mahasiswa@himakom.ac.id` | `password123` | Akses pengisian profil & pengajuan lamaran |

---

## Pengujian API & Postman Collection

* Sertakan file Postman Collection (`docs/postman_collection.json`) dan skrip pengujian *endpoint* (`test.http`) di repositori.
* Seluruh skenario utama (autentikasi, CRUD kegiatan/divisi/profil, pengajuan lamaran, verifikasi status seleksi & catatan panitia) telah diuji untuk kasus **berhasil** maupun **gagal/ditolak**.

---

## Logbook Kontribusi Tim

| Tanggal | Anggota | Tugas / Hasil | Bukti Commit / PR / Issue | Status |
| :--- | :--- | :--- | :--- | :--- |
| - | Rifka | *Migration* 5 tabel & *seeder* data awal | `<hash-commit / #issue>` | Selesai |
| - | Rusmiani | *Route* & *controller* CRUD utama | `<hash-commit / #issue>` | Selesai |
| - | Naira | Autentikasi, middleware *role*, & *request validation* | `<hash-commit / #issue>` | Selesai |
| - | Asifa | Pengujian *endpoint* & skenario sukses/gagal | `<hash-commit / #issue>` | Selesai |
| - | Elsa | `README.md`, ERD (`draw.io`), & kelengkapan dokumentasi | `<hash-commit / #issue>` | Selesai |

---

## Catatan Penggunaan AI

| Anggota / Tanggal | Alat dan Tujuan | Bagian yang Digunakan | Verifikasi / Hasil |
| :--- | :--- | :--- | :--- |
| Tim / 29-11-2026 | Asisten AI — membantu menyusun seluruh bagian draf dokumentasi, struktur ERD/logbook, dan panduan langkah kerja | Seluruh bagian dokumentasi (`README.md`, catatan ERD, dan panduan persiapan) | Diperiksa dan disesuaikan langsung oleh tim terhadap struktur proyek, *migration*, dan kebutuhan UTS |

---

## Tag Rilis UTS & Pengumpulan

* **Tag / Commit Penilaian UTS**: `v1.0-uts`
* **Format Pengumpulan LMS Edlink**: `PW_Kelas_KelompokXX_UTS`
*