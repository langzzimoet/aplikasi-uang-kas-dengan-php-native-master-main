
# Aplikasi Uang Kas (PHP Native)

Sebuah aplikasi sederhana berbasis PHP Native untuk mengelola uang kas dan pengeluarannya. Aplikasi ini dirancang untuk meng-handle satu kelas, namun dapat menyimpan data kas beberapa tahun dan menyediakan fitur penting seperti riwayat pembayaran, manajemen pengeluaran, dan laporan bulanan.

## Fitur utama

- Hak akses multi-level (Administrator, Bendahara, Guru)
- Mengelola uang kas per bulan
- Riwayat pembayaran siswa
- Mengelola & mencatat pengeluaran
- Riwayat pengeluaran
- Laporan per bulan
- Ganti password dan manajemen user

## Persyaratan
# 💰 Aplikasi Uang Kas dengan PHP Native

Aplikasi sederhana untuk mengelola uang kas kelas beserta pengeluaran dan laporan keuangannya.  
Dibangun menggunakan **PHP Native** dan **MySQL** tanpa framework tambahan — ringan, mudah digunakan, dan cocok untuk lingkungan sekolah.

---

## 🚀 Fitur Utama
- 🔐 **Hak Akses Login (Role-Based)**
  - Administrator
  - Bendahara
  - Guru
- 💵 **Manajemen Uang Kas Perbulan**
- 📆 **Riwayat Pembayaran Siswa**
- 💸 **Manajemen Pengeluaran & Riwayat Pengeluaran**
- 📊 **Laporan Keuangan Perbulan / Pertahun**
- 🔑 **Ganti Password**
- 📚 **Multi Tahun Pengelolaan Uang Kas**
- ⚡ **Mudah digunakan, ringan, dan cepat**

---

## 🧠 Struktur Database (`uang_kas.sql`)

### Tabel Utama
| Nama Tabel | Deskripsi |
|-------------|------------|
| `user` | Menyimpan akun pengguna aplikasi (administrator, bendahara, guru) |
| `jabatan` | Menyimpan jenis jabatan / hak akses |
| `siswa` | Menyimpan data siswa |
| `bulan_pembayaran` | Menyimpan data bulan dan tahun pembayaran kas |
| `uang_kas` | Menyimpan data pembayaran kas mingguan siswa |
| `pengeluaran` | Menyimpan data pengeluaran kas |
| `riwayat` | Mencatat aktivitas perubahan pembayaran kas |
| `riwayat_pengeluaran` | Mencatat aktivitas perubahan pengeluaran |

---

### Contoh Struktur Tabel `user`
| Kolom | Tipe | Keterangan |
|--------|------|------------|
| id_user | INT | Primary Key |
| nama_lengkap | VARCHAR(100) | Nama pengguna |
| username | VARCHAR(100) | Username login |
| password | VARCHAR(255) | Password terenkripsi |
| id_jabatan | INT | Relasi ke tabel `jabatan` |

---

## ⚙️ Cara Instalasi

1. **Download atau clone repository ini**
   ```bash
   git clone https://github.com/username/aplikasi-uang-kas-dengan-php-native.git
   ```

2. **Pindahkan folder hasil ekstrak ke dalam `htdocs/`**
   ```
   C:\xampp\htdocs\uang_kas
   ```

3. **Buat database di phpMyAdmin**
   - Buka: [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Buat database baru bernama **`uang_kas`**
   - Import file **`uang_kas.sql`** dari folder project

4. **Jalankan aplikasi di browser**
   ```
   http://localhost/uang_kas
   ```

---

## 🔑 Akun Default

### 👑 Administrator
- Username: **andri123**
- Password: **123456**

### 💼 Bendahara
- Username: **andre123**
- Password: **123456**

### 🎓 Guru
- Username: **annisa321**
- Password: **123456**

---

## 🧩 Teknologi yang Digunakan
- **PHP 8.1+**
- **MySQL / MariaDB**
- **HTML5, CSS3, JavaScript**
- **Bootstrap 4+**
- **phpMyAdmin**

---

## 📂 Struktur Direktori (Umum)
```
uang_kas/
│
├── assets/              # File CSS, JS, dan gambar
├── config/              # Koneksi database
├── pages/               # Halaman utama aplikasi
├── proses/              # File PHP untuk aksi CRUD
├── uang_kas.sql         # File database
├── index.php            # Halaman login utama
└── README.md
```

---

## 🧑‍💻 Kontributor
Proyek ini dibuat oleh **Andri Firman Saputra**  
📧 Email: [andri.firman.saputra.56@gmail.com](mailto:andri.firman.saputra.56@gmail.com)

---

## 📝 Lisensi
Proyek ini bersifat **Open Source** dan dapat digunakan untuk keperluan belajar atau pengembangan pribadi.

---

> Jika kamu menyukai proyek ini, silakan beri ⭐ di GitHub untuk mendukung pengembangan selanjutnya!

- PHP (versi 7.0+ direkomendasikan)
- MySQL / MariaDB
- Web server (mis. Apache, XAMPP)

Catatan: Aplikasi dibuat dengan arsitektur PHP native tanpa framework.

## Instalasi (lokal dengan XAMPP)

1. Salin atau clone repository ini ke folder `htdocs` pada instalasi XAMPP Anda.
2. Jalankan XAMPP (Apache + MySQL/MariaDB).
3. Buka phpMyAdmin: http://localhost/phpmyadmin
4. Buat database baru dengan nama: `uang_kas`.
5. Import file SQL: `uang_kas.sql` yang ada di root project.
6. Akses aplikasi di browser: http://localhost/aplikasi-uang-kas-dengan-php-native-master (atau sesuaikan path tempat Anda menaruh folder).

## Akun default

Gunakan salah satu akun berikut untuk login pertama kali:

- Administrator
  - Username: `andri123`
  - Password: `123456`

- Bendahara
  - Username: `andre123`
  - Password: `123456`

- Guru
  - Username: `annisa321`
  - Password: `123456`

Pastikan mengganti password default setelah login pertama.

## Struktur file utama

- `connection.php` — konfigurasi koneksi database
- `index.php` — halaman utama / dashboard
- `login.php` / `logout.php` — autentikasi
- `user.php`, `siswa.php`, `jabatan.php` — manajemen user dan entitas terkait
- `uang_kas.php`, `pengeluaran.php` — fitur utama kas & pengeluaran
- `assets/` — CSS, JS, gambar, dan vendor libraries (Bootstrap, jQuery, DataTables, dll.)
- `include/` — partial UI seperti `navbar.php`, `sidebar.php`, `css.php`, `js.php`
- `uang_kas.sql` — file dump database untuk import

## Cara pakai singkat

1. Login dengan akun default.
2. Untuk menambah pembayaran: buka menu `Uang Kas` -> pilih bulan -> input pembayaran siswa.
3. Untuk menambah pengeluaran: buka menu `Pengeluaran` -> isi detail pengeluaran.
4. Untuk melihat laporan: buka `Laporan` -> pilih bulan dan tahun.

## Tips & Troubleshooting

- Error koneksi database: periksa `connection.php` dan kredensial MySQL Anda.
- Tampilan rusak: pastikan folder `assets/` lengkap dan file CSS/JS vendor dapat diakses.
- Jika memindahkan folder, perbarui URL akses sesuai lokasi baru.

## Kontribusi

Perbaikan bug atau penambahan fitur dipersilakan. Untuk perubahan besar, silakan buka issue terlebih dahulu.

## Lisensi

Proyek ini dibagikan tanpa lisensi khusus pada repo awal. Gunakan untuk pembelajaran dan adaptasi lokal. Jika ingin distribusi publik atau komersial, pertimbangkan menambahkan lisensi yang sesuai.

---

Jika Anda ingin saya menambahkan screenshot, instruksi untuk versi PHP tertentu, atau contoh konfigurasi (mis. .htaccess), beri tahu saya dan saya akan tambahkan.
