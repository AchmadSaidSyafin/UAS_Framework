# GreenStay – Sistem Manajemen Kos

GreenStay adalah aplikasi web berbasis **Laravel 12** untuk membantu pemilik kos mengelola properti, kamar, fasilitas, penghuni, masa sewa, tagihan bulanan, dan pembayaran secara digital. Tampilan memakai tema hijau yang modern, minimalis, dan responsif (desktop, tablet, smartphone).

## Daftar Isi
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Fitur Utama](#fitur-utama)
- [Hak Akses Pengguna](#hak-akses-pengguna)
- [Alur Pembayaran](#alur-pembayaran)
- [Aturan Bisnis](#aturan-bisnis)
- [Struktur Database](#struktur-database)
- [Keamanan](#keamanan)
- [Struktur Folder](#struktur-folder)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Perintah Artisan](#perintah-artisan)
- [Pengembangan Lanjutan](#pengembangan-lanjutan)

---

## Teknologi yang Digunakan

| Kategori | Teknologi |
|---|---|
| Backend | Laravel 12, PHP 8.2+ |
| Arsitektur | MVC, Service class, Policy, Middleware |
| Database | MySQL (`db_manajemen_kos`) |
| ORM | Eloquent |
| Template | Laravel Blade (termasuk anonymous component) |
| Interaktivitas | Livewire 3 |
| Frontend | HTML, CSS, JavaScript |
| CSS Framework | Bootstrap 5.3 |
| Ikon | Bootstrap Icons |
| Grafik | Chart.js |
| Ekspor laporan | Maatwebsite Excel (`.xlsx`) |
| Penjadwalan | Laravel Scheduler |

Bootstrap, Bootstrap Icons, dan Chart.js dimuat lewat CDN, sehingga halaman membutuhkan koneksi internet.

---

## Fitur Utama

### 1. Autentikasi
- Login dan logout, dengan opsi "Ingat saya".
- Registrasi publik khusus untuk akun **Penghuni**.
- Pembatasan percobaan login (throttle).
- Akun dapat dinonaktifkan oleh Admin/Pengelola.

### 2. Dashboard per peran
- **Admin:** total properti, kamar, kamar terisi/kosong, penghuni aktif, tagihan bulan ini, pembayaran diterima, tagihan belum dibayar, pembayaran terbaru, tagihan mendekati jatuh tempo, dan grafik pemasukan bulanan.
- **Pengelola:** total kamar, kamar terisi/kosong, total penghuni, tagihan belum dibayar, pembayaran menunggu verifikasi, dan penghuni terbaru.
- **Penghuni:** informasi kamar, harga sewa, tagihan bulan ini, tanggal jatuh tempo, status pembayaran, dan riwayat pembayaran.

### 3. Manajemen Properti (CRUD)
Nama, alamat, deskripsi, foto, nomor kontak, informasi tambahan, serta pencarian properti.

### 4. Manajemen Kamar (CRUD)
- Nomor, tipe, harga sewa, kapasitas, ukuran, deskripsi, dan foto kamar.
- Pencarian, filter berdasarkan properti, dan filter berdasarkan status (Livewire, tanpa reload halaman).
- Badge status: **hijau** untuk kamar kosong, **merah** untuk kamar terisi.

### 5. Manajemen Fasilitas
- CRUD fasilitas (WiFi, AC, kamar mandi dalam, kasur, lemari, meja belajar, parkir, dapur bersama, dan lainnya).
- Relasi many-to-many dengan kamar lewat tabel pivot `amenity_room`.

### 6. Manajemen Penghuni
- Nama, email, telepon, jenis kelamin, alamat, serta kamar dan masa sewa saat pendaftaran.
- Pencarian dan filter berdasarkan kamar (Livewire).
- Halaman detail dengan riwayat masa sewa.
- Tidak menyimpan foto KTP, nomor KTP, atau data identitas sensitif lainnya.

### 7. Manajemen Masa Sewa
- Status: **Aktif**, **Selesai**, **Dibatalkan**.
- Pengecekan tanggal agar tidak terjadi tumpang tindih sewa.
- Status kamar berubah otomatis mengikuti masa sewa.

### 8. Tagihan Bulanan
- Dibuat otomatis tiap bulan berdasarkan masa sewa aktif, atau manual lewat tombol di menu Tagihan.
- Tidak ada tagihan ganda untuk bulan yang sama pada masa sewa yang sama.
- Status: **Belum Dibayar**, **Menunggu Verifikasi**, **Lunas**, **Terlambat**.
- Pencarian dan filter berdasarkan bulan, tahun, penghuni, dan status (Livewire).

### 9. Pembayaran Manual
- Penghuni mengunggah bukti transfer (JPG, PNG, atau PDF, maksimal 2 MB).
- Pengelola memeriksa bukti, lalu menerima atau menolak dengan alasan.
- Penghuni dapat melihat alasan penolakan dan mengunggah ulang.
- Halaman riwayat pembayaran untuk staf maupun penghuni.

### 10. Laporan Keuangan
- Total pemasukan bulanan, total tagihan lunas, belum dibayar, dan terlambat.
- Riwayat pembayaran penghuni dan rekap pemasukan per bulan dalam satu tahun.
- Filter bulan dan tahun, pencarian, serta **ekspor ke Excel**.

### 11. Pengaturan Akun
- Ubah data diri dan ganti kata sandi.
- Admin dapat mengelola akun Pengelola.

---

## Hak Akses Pengguna

| Fitur | Admin | Pengelola | Penghuni |
|---|:---:|:---:|:---:|
| Akun Pengelola | CRUD | – | – |
| Properti | CRUD | Lihat | – |
| Kamar | CRUD | Lihat | – |
| Fasilitas | CRUD | CRUD | – |
| Penghuni | CRUD | CRUD | – |
| Masa sewa | Kelola | Kelola | – |
| Tagihan | Kelola | Kelola | Hanya miliknya |
| Verifikasi pembayaran | Ya | Ya | – |
| Laporan keuangan | Ya | Ya | – |
| Unggah bukti pembayaran | – | – | Ya |
| Informasi kamar sendiri | – | – | Ya |

---

## Alur Pembayaran

1. Tagihan terbuat dengan status **Belum Dibayar**.
2. Penghuni membuka tagihan, melakukan transfer, lalu mengunggah bukti.
3. Status berubah menjadi **Menunggu Verifikasi**.
4. Pengelola memeriksa bukti transfer.
5. **Diterima:** status tagihan menjadi **Lunas**.
6. **Ditolak:** penghuni melihat alasan dan dapat mengunggah ulang.
7. Tagihan yang melewati jatuh tempo dan belum lunas otomatis menjadi **Terlambat**.

---

## Aturan Bisnis

- Satu kamar hanya boleh memiliki satu masa sewa aktif pada rentang tanggal yang sama.
- Satu penghuni tidak boleh memiliki dua masa sewa aktif yang tanggalnya beririsan.
- Pengecekan tumpang tindih dijalankan di dalam transaksi database dengan penguncian baris kamar (`lockForUpdate`).
- Status kamar menjadi **Terisi** saat ada sewa aktif, dan **Kosong** saat tidak ada.
- Tagihan ganda dicegah di aplikasi (`firstOrCreate`) dan di database (unique key `lease_id + month + year`).
- Jatuh tempo tagihan: **tanggal 10** setiap bulan (konstanta `InvoiceService::DUE_DAY`).
- Penghuni yang sudah punya riwayat tagihan tidak dapat dihapus. Akunnya dinonaktifkan sebagai gantinya.

---

## Struktur Database

Delapan tabel utama:

| Tabel | Keterangan |
|---|---|
| `users` | Akun semua peran (`admin`, `pengelola`, `penghuni`) |
| `properties` | Data properti kos |
| `rooms` | Data kamar, terhubung ke properti |
| `amenities` | Daftar fasilitas |
| `amenity_room` | Pivot many-to-many kamar dan fasilitas |
| `leases` | Masa sewa penghuni di kamar |
| `invoices` | Tagihan bulanan per masa sewa |
| `payments` | Pembayaran dan bukti transfer per tagihan |

Relasi:

```
properties 1 ──< rooms >──< amenities   (lewat amenity_room)
users      1 ──< leases >── 1 rooms
leases     1 ──< invoices
invoices   1 ──< payments
```

Foreign key, indeks, dan constraint dipakai untuk menjaga integritas data.

---

## Keamanan

- Kata sandi di-hash dengan hashing bawaan Laravel.
- Perlindungan CSRF pada semua form.
- Validasi setiap input, termasuk jenis dan ukuran file upload.
- Middleware `role:` membatasi akses per peran.
- Laravel Policy (`InvoicePolicy`, `PaymentPolicy`, `UserPolicy`) melindungi data penghuni.
- Penghuni hanya dapat melihat tagihan dan pembayaran miliknya sendiri.
- Bukti transfer disimpan di disk **privat** (`storage/app/private/proofs`) dan hanya dapat dibuka lewat route yang memeriksa hak akses.
- Hak akses dicek ulang pada komponen Livewire.

---

## Struktur Folder

```
app/
├── Console/Commands/     invoices:generate, kos:maintain
├── Exports/              ReportExport (Excel)
├── Http/
│   ├── Controllers/      Auth, Dashboard, Property, Room, Amenity, Tenant,
│   │                     Staff, Lease, Invoice, Payment, Report, Account, Portal
│   └── Middleware/       EnsureRole
├── Livewire/             RoomTable, TenantTable, InvoiceTable
├── Models/               User, Property, Room, Amenity, Lease, Invoice, Payment
├── Policies/             InvoicePolicy, PaymentPolicy, UserPolicy
├── Providers/            AppServiceProvider
├── Services/             LeaseService, InvoiceService
└── Support/              Format (nama bulan, format rupiah)
database/
├── migrations/           8 tabel utama
└── seeders/              DatabaseSeeder (admin, fasilitas, data contoh)
resources/views/          layouts, auth, dashboard, CRUD, portal penghuni, livewire
public/css/greenstay.css  tema hijau
public/js/greenstay.js    sidebar responsif, konfirmasi hapus, pratinjau gambar
routes/web.php            seluruh route + pembagian hak akses
routes/console.php        jadwal tagihan otomatis
```

---

## Instalasi

**Prasyarat:** PHP 8.2 atau lebih baru (ekstensi `zip`, `gd`, `fileinfo`, `mbstring`, `pdo_mysql` aktif), Composer, dan MySQL.

1. **Buat project Laravel dan pasang paket**
   ```bash
   composer create-project laravel/laravel greenstay-app
   cd greenstay-app
   composer require livewire/livewire maatwebsite/excel
   ```
2. **Salin kode GreenStay** ke project: folder `app`, `bootstrap`, `database`, `public`, `resources`, `routes`, dan file `.env.example` (timpa file bawaan Laravel).
3. **Buat database** `db_manajemen_kos` di MySQL atau phpMyAdmin.
4. **Atur `.env`**
   ```bash
   copy .env.example .env      # Linux/macOS: cp .env.example .env
   php artisan key:generate
   ```
   Pastikan `DB_DATABASE=db_manajemen_kos`, `DB_USERNAME`, dan `DB_PASSWORD` sesuai MySQL Anda.
5. **Jalankan migration dan seeder** (membuat akun Admin pertama)
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
6. **Jalankan aplikasi**
   ```bash
   php artisan serve
   ```
   Buka http://localhost:8000.
7. **Aktifkan scheduler** (produksi). Tambahkan cron:
   ```
   * * * * * cd /path/greenstay-app && php artisan schedule:run >> /dev/null 2>&1
   ```
   Di lokal cukup `php artisan schedule:work`.

Untuk melewati data contoh, set `DEMO_DATA=false` di `.env` sebelum `php artisan migrate --seed`.

---

## Akun Demo

| Peran | Email | Kata sandi |
|---|---|---|
| Admin | admin@greenstay.test | password123 |
| Pengelola | pengelola@greenstay.test | password123 |
| Penghuni | penghuni@greenstay.test | password123 |

> **Penting:** ganti kata sandi Admin setelah login pertama, terutama sebelum aplikasi dipakai di server sungguhan.

---

## Perintah Artisan

| Perintah | Fungsi |
|---|---|
| `php artisan invoices:generate` | Membuat tagihan bulan berjalan untuk semua sewa aktif |
| `php artisan invoices:generate --month=3 --year=2026` | Membuat tagihan untuk periode tertentu |
| `php artisan kos:maintain` | Menyelesaikan sewa yang berakhir dan menandai tagihan terlambat |
| `php artisan schedule:work` | Menjalankan penjadwal di lingkungan lokal |

Jadwal otomatis: tagihan dibuat tiap tanggal 1 pukul 00:05, perawatan harian pukul 00:10.

---

## Pengembangan Lanjutan

- Notifikasi pengingat jatuh tempo lewat WhatsApp atau email.
- Integrasi payment gateway.
- Terjemahan pesan validasi ke bahasa Indonesia (`composer require laravel-lang/lang`, lalu `php artisan lang:add id`).
- Pengujian otomatis (PHPUnit/Pest).
- Aplikasi mobile untuk penghuni.
