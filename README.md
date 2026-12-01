# Sistem Pendaftaran Kegiatan

Aplikasi web berbasis PHP dan MySQL untuk mengelola pendaftaran peserta pada berbagai kegiatan/acara, dilengkapi sistem persetujuan kegiatan dan pemisahan hak akses antara **Publik/Peserta**, **Panitia**, dan **Admin**.

---

## Akun Login Default

Gunakan kredensial berikut pada halaman `login.php` (data awal dari [`db_pendaftaran.sql`](db_pendaftaran.sql)):

| Role | Username | Password | Hak Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `Admin` | `admin123` | Kelola penuh kegiatan (tambah, edit, hapus, setujui/tolak), edit/hapus peserta, lihat laporan |
| **Panitia** | `Panitia` | `panitia123` | Ajukan kegiatan baru (status awal `menunggu`), lihat daftar kegiatan, peserta, dan laporan |

> **Catatan:** Password disimpan dalam bentuk hash menggunakan `password_hash()` dan diverifikasi dengan `password_verify()` pada tabel `user`.

---

## Alur Web Aplikasi

### Diagram Alur Utama

```mermaid
flowchart TD
    A["index.php (Portal Publik)"] -->|Pilih kegiatan tersedia & klik Daftar| B["daftar.php (Form Pendaftaran)"]
    B -->|Validasi & Simpan ke tabel peserta| A

    A -->|Klik Login Admin| C["login.php"]
    C -->|Username & Password valid| D["dashboard.php"]
    C -->|Klik Kembali| A

    D --> E["kegiatan.php"]
    D --> F["peserta.php"]
    D --> G["laporan.php"]
    D --> H["logout.php"] -->|Hancurkan session| C

    E -->|Role: Panitia| E1["Ajukan Kegiatan via kegiatan_form.php\n(status: menunggu)"]
    E -->|Role: Admin| E2["Tambah Kegiatan (status: disetujui)\nSetujui / Tolak pengajuan\nEdit / Hapus kegiatan"]

    F -->|Role: Panitia| F1["Lihat, Cari & Filter Peserta"]
    F -->|Role: Admin| F2["Edit via peserta_edit.php / Hapus Peserta"]

    G --> G1["Rekap Kuota & Keterisian + Cetak Laporan"]
```

### 1. Alur Publik / Peserta (`index.php` → `daftar.php`)
1. Pengunjung membuka `index.php` untuk melihat daftar kegiatan yang berstatus **`disetujui`**, lengkap dengan tanggal, tempat, dan sisa kuota (`kuota - jumlah peserta terdaftar`).
2. Jika sisa kuota masih tersedia (`> 0`), tombol **Daftar** akan mengarahkan ke `daftar.php?id=<id_kegiatan>`. Jika kuota habis, badge menampilkan status **Penuh**.
3. Di `daftar.php`, peserta memilih kegiatan dan mengisi **Nama**, **Email**, serta **No HP**.
4. Sistem menjalankan validasi pada `validasi_peserta()` di [`function.php`](function.php):
   - Semua field wajib diisi.
   - Kegiatan harus valid dan berstatus `disetujui`.
   - Format email valid (`FILTER_VALIDATE_EMAIL`).
   - No HP berupa angka `10–13` digit.
   - Email belum terdaftar pada kegiatan yang dipilih.
   - Kuota kegiatan belum penuh.
5. Jika validasi lolos, data disimpan ke tabel `peserta` dan pesan sukses ditampilkan.

### 2. Alur Autentikasi (`login.php` & `logout.php`)
1. Pengguna masuk melalui `login.php` dengan mengisi `username` dan `password`.
2. Sistem memverifikasi kredensial terhadap tabel `user` menggunakan `cek_login()`.
3. Jika berhasil, `$_SESSION['user']` dan `$_SESSION['role']` disimpan, lalu pengguna diarahkan ke `dashboard.php`.
4. Seluruh halaman internal (`dashboard.php`, `kegiatan.php`, `kegiatan_form.php`, `peserta.php`, `peserta_edit.php`, `laporan.php`) dilindungi oleh `cek_user()`, yang akan mengarahkan kembali ke `login.php` jika belum login.
5. Mengakses `logout.php` akan menghapus session (`session_destroy()`) dan mengembalikan pengguna ke `login.php`.

### 3. Alur Panitia (`role = panitia`)
- **Dashboard (`dashboard.php`)**: Melihat ringkasan statistik (Jumlah Kegiatan, Kegiatan Disetujui, Belum Divalidasi, Kegiatan Ditolak, Jumlah Peserta) serta tautan akses cepat.
- **Pengajuan Kegiatan (`kegiatan.php` & `kegiatan_form.php`)**:
  - Melihat daftar seluruh kegiatan beserta fitur pencarian (nama/tempat) dan filter status (`menunggu`, `disetujui`, `ditolak`).
  - Mengajukan kegiatan baru melalui tombol **Ajukan Kegiatan**. Kegiatan yang diajukan oleh Panitia otomatis mendapatkan status awal **`menunggu`** dan belum tampil di portal publik sebelum disetujui Admin.
  - Tidak dapat menyetujui/menolak, mengedit, atau menghapus kegiatan.
- **Data Peserta (`peserta.php`)**: Melihat, mencari (nama/email), dan memfilter peserta berdasarkan kegiatan (hanya baca).
- **Laporan (`laporan.php`)**: Melihat rekapitulasi kuota, peserta terdaftar, sisa kuota, serta persentase keterisian untuk kegiatan berstatus `disetujui`, dan mencetak laporan (`window.print()`).

### 4. Alur Admin (`role = admin`)
Admin memiliki semua akses tampilan seperti Panitia, ditambah hak penuh pengelolaan (dilindungi oleh `cek_role_admin()`):
- **Kelola Kegiatan (`kegiatan.php` & `kegiatan_form.php`)**:
  - **Tambah Kegiatan**: Kegiatan yang dibuat Admin langsung berstatus **`disetujui`** dan tampil di portal publik.
  - **Validasi Pengajuan**: Menyetujui (`aksi=setujui`) atau menolak (`aksi=tolak`) kegiatan berstatus `menunggu`.
  - **Edit Kegiatan (`kegiatan_form.php?id=...`)**: Mengubah detail kegiatan. Kuota baru tidak boleh lebih kecil dari jumlah peserta yang sudah terdaftar.
  - **Hapus Kegiatan (`kegiatan.php?hapus=...`)**: Menghapus kegiatan (hanya diizinkan jika belum ada peserta yang terdaftar pada kegiatan tersebut).
- **Kelola Peserta (`peserta.php` & `peserta_edit.php`)**:
  - **Edit Peserta (`peserta_edit.php?id=...`)**: Memperbarui nama, email, no HP, atau memindahkan peserta ke kegiatan lain yang disetujui (tetap melewati validasi kuota & duplikasi email).
  - **Hapus Peserta (`peserta.php?hapus=...`)**: Menghapus data peserta terdaftar.

---

## Struktur File

```text
Sistem_Pendaftaran_Kegiatan/
├── index.php           # Halaman publik daftar kegiatan disetujui & sisa kuota
├── daftar.php          # Form pendaftaran peserta kegiatan
├── login.php           # Halaman login Admin & Panitia
├── logout.php          # Proses keluar / hapus session
├── dashboard.php       # Ringkasan statistik & akses cepat setelah login
├── kegiatan.php        # Daftar, filter, persetujuan, & hapus kegiatan
├── kegiatan_form.php   # Form tambah/ajukan dan ubah kegiatan
├── peserta.php         # Daftar, pencarian, filter, & hapus peserta
├── peserta_edit.php    # Form edit data peserta (khusus Admin)
├── laporan.php         # Laporan rekapitulasi keterisian kuota & cetak
├── function.php        # Kumpulan fungsi autentikasi, validasi, & query DB
├── koneksi.php         # Konfigurasi koneksi database MySQL & timezone
├── style.css           # Stylesheet kustom aplikasi
└── db_pendaftaran.sql  # Dump struktur & data awal database MySQL
```

---

## Struktur Database (`db_pendaftaran`)

- **`kegiatan`**: `id_kegiatan` (PK), `nama_kegiatan`, `tanggal`, `tempat`, `kuota`, `status` (`menunggu` | `disetujui` | `ditolak`).
- **`peserta`**: `id_peserta` (PK), `id_kegiatan` (FK → `kegiatan.id_kegiatan`), `nama`, `email`, `no_hp`, `tanggal_daftar`.
- **`user`**: `id_user` (PK), `username`, `password` (bcrypt hash), `role` (`admin` | `panitia`).

---

## Cara Menjalankan Secara Lokal

1. Pastikan web server dan MySQL berjalan (misalnya **Laragon** atau **XAMPP**).
2. Letakkan folder proyek di direktori web server (contoh Laragon: `C:\laragon\www\Sistem_Pendaftaran_Kegiatan`).
3. Buat database baru bernama `db_pendaftaran` di phpMyAdmin / MySQL, lalu import file [`db_pendaftaran.sql`](db_pendaftaran.sql).
4. Sesuaikan konfigurasi koneksi di [`koneksi.php`](koneksi.php) jika username/password MySQL Anda berbeda (bawaan: host `localhost`, user `root`, password kosong `""`, database `db_pendaftaran`).
5. Buka browser dan akses:
   - Portal Peserta: `http://localhost/Sistem_Pendaftaran_Kegiatan/` (atau `http://sistem_pendaftaran_kegiatan.test/` jika memakai virtual host Laragon)
   - Halaman Login Admin/Panitia: `http://localhost/Sistem_Pendaftaran_Kegiatan/login.php`
