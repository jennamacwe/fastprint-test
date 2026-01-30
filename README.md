# Fastprint Technical Test - Laravel 9

## Deskripsi Proyek
Project ini dibuat sebagai penyelesaian **Tes Programmer Fastprint** menggunakan **Laravel 9** dan **PHP 8.3**.

Requirement yang telah berhasil dilakukan:
- Mengambil data produk dari API Fastprint
- Menyimpan data ke database MySQL
- Menampilkan data produk
- Melakukan filter **produk dengan status “bisa dijual”**
- Menyediakan fitur **CRUD (Create, Read, Update, Delete)**

---

## Teknologi yang Digunakan
- **Framework**: Laravel 9
- **Bahasa**: PHP 8.2.28
- **Database**: MySQL
- **HTTP Client**: Laravel HTTP Client
- **Frontend**: Blade, Bootstrap (Modal + icon), Vanilla JavaScript
- **Database**: MySQL

---

## Catatan API Fastprint

Username dan password API bersifat dinamis dan mengikuti waktu server.

Password dibentuk dengan format:
bisacoding-{tanggal}-{bulan}-{2 digit tahun}

Contoh:
bisacoding-27-1-26

Code lengkap bisa dilihat pada app/Services/FastprintApiService.php

Pada aplikasi ini, pengambilan data API dilakukan satu kali
untuk kemudian disimpan ke database lokal.
Selanjutnya, aplikasi menggunakan data dari database
untuk keperluan CRUD dan tampilan.

## Struktur Database

### Tabel Produk
| Field | Keterangan |
|------|-----------|
| id_produk | Primary key |
| nama_produk | Nama produk |
| harga | Harga produk |
| kategori_id | Relasi ke tabel kategori |
| status_id | Relasi ke tabel status |

### Tabel Kategori
| Field | Keterangan |
|------|-----------|
| id_kategori | Primary key |
| nama_kategori | Nama kategori |

### Tabel Status
| Field | Keterangan |
|------|-----------|
| id_status | Primary key |
| nama_status | Status produk (bisa dijual / tidak) |

---

## Alur Aplikasi
1. Aplikasi melakukan request ke API Fastprint menggunakan username dan password dinamis 
2. Data produk dari API disimpan ke database
3. Data produk ditampilkan di halaman utama yang memiliki status **bisa dijual**
4. User dapat:
   - Melihat produk yang memiliki status **bisa dijual**
   - Menambah produk (Modal)
   - Mengedit produk (Modal)
   - Menghapus produk (dengan konfirmasi)

---

## Fitur Validasi
- Semua form **wajib diisi**
- Validasi dilakukan di sisi backend menggunakan Laravel Validator
- Pesan error ditampilkan di form

---

## Konfirmasi Hapus Data
Untuk mencegah penghapusan data yang tidak disengaja, fitur hapus dilengkapi dengan **alert konfirmasi** menggunakan pake Bootstrap Modal + Vanilla JavaScript.

---

## Cara Menjalankan Aplikasi

1. Clone repository
```bash
git clone https://github.com/jennamacwe/fastprint-test.git
```

2. Masuk ke folder project
```bash
cd fastprint-test
```

3. Install dependency
```bash
composer install
```

4. Copy file environment
```bash
cp .env.example .env
```

5. Atur koneksi database di file `.env`

6. Generate application key
```bash
php artisan key:generate
```

7. Jalankan migration
```bash
php artisan migrate
```

8. Jalankan server
```bash
php artisan serve
```

---

## Dokumentasi Tampilan

Berikut adalah tampilan aplikasi Fastprint Test berbasis Laravel.

### Daftar Produk
![Daftar Produk](screenshots/daftar-produk.png)

### Tambah Produk

#### Modal tambah produk
![Tambah Produk](screenshots/tambah-produk.png)

#### Produk berhasil ditambah
![Tambah Produk](screenshots/produk-berhasil-ditambah.png)

### Edit Produk

#### List produk sebelum diedit
![Edit Produk](screenshots/edit-produk.png)

#### Modal edit produk
![Edit Produk](screenshots/modal-edit-produk.png)

#### Produk berhasil diedit
![Edit Produk](screenshots/produk-berhasil-diedit.png)

### Konfirmasi Hapus Produk
![Edit Produk](screenshots/hapus-produk.png)

---

## Author
**Jennatul Macwe**  
Programer Candidate

---

Project ini dibuat sesuai dengan requirement tes yang diberikan dan siap untuk direview.