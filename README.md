## Nama : Varel Nico Ramadhan
## NIM : 312510156
## Kelas : I251B
## Mata Kuliah : Pemrograman Web
---

# Praktikum 12 — REST API, Fetch, dan Pengujian CRUD

## 1. Deskripsi

Pada Praktikum 12, aplikasi CRUD artikel dikembangkan menggunakan REST API berbasis PHP dan JavaScript Fetch. Pengembangan ini memungkinkan frontend mengambil dan mengirim data ke server dalam format JSON tanpa perlu memuat ulang halaman.

Endpoint API dilengkapi autentikasi berbasis session. Pengunjung dapat melihat data artikel tanpa login, sedangkan operasi penambahan, perubahan, dan penghapusan data hanya dapat dilakukan oleh pengguna yang sudah login.

## 2. Endpoint API

**URL Endpoint:**

```text
http://localhost/lab10_php_oop/tugas_integrasi/api/artikel.php
```

**Lokasi file:** `tugas_integrasi/api/artikel.php`  
**Format data:** JSON (`application/json`).

### Daftar Method

| Method | Fungsi | Autentikasi |
|---|---|---|
| GET | Mengambil seluruh data artikel atau artikel berdasarkan ID | Tidak wajib |
| POST | Menambahkan artikel baru | Wajib login |
| PUT | Memperbarui data artikel | Wajib login |
| PATCH | Memperbarui sebagian data artikel | Wajib login |
| DELETE | Menghapus artikel berdasarkan ID | Wajib login |

### Contoh Request POST

```json
{
  "judul": "Judul Artikel",
  "isi": "Isi artikel",
  "status": "draft",
  "kategori_id": null,
  "tag": "API, testing"
}
```

### Contoh Request PATCH

```json
{
  "id": 1,
  "judul": "Artikel Diperbarui dengan PATCH"
}
```

### Contoh Response Berhasil

```json
{
  "success": true,
  "message": "Artikel berhasil ditambahkan.",
  "data": {
    "id": 2,
    "judul": "Judul Artikel",
    "status": "draft"
  }
}
```

## 3. HTTP Status dan Validasi

| Status | Keterangan |
|---|---|
| 200 | Request berhasil |
| 201 | Data berhasil dibuat |
| 400 | Format JSON tidak valid |
| 401 | Pengguna belum login |
| 404 | Data tidak ditemukan |
| 422 | Input tidak memenuhi validasi |
| 405 | Method tidak diizinkan |
| 500 | Kesalahan server |

Validasi yang diterapkan:

- Judul dan isi artikel wajib diisi.
- Judul maksimal 180 karakter.
- Status hanya menerima `draft` atau `publikasi`.
- Kategori harus menggunakan ID kategori yang valid.
- Operasi perubahan data memerlukan autentikasi session.

## 4. Implementasi JavaScript Fetch

Frontend menggunakan JavaScript Fetch untuk mengambil data artikel melalui GET dan menambah artikel melalui POST. Halaman juga menangani beberapa kondisi, yaitu:

- **Loading state:** ditampilkan ketika proses pengambilan data sedang berlangsung.
- **Empty state:** ditampilkan ketika belum ada artikel.
- **Error state:** ditampilkan ketika request gagal.
- **Hasil request:** ditampilkan setelah proses pengambilan atau penambahan artikel selesai.

Penambahan artikel dilakukan tanpa reload halaman sehingga data dapat langsung diperbarui pada tampilan.

## 5. Dokumentasi Pengujian dan Screenshot

Seluruh bukti pengujian Praktikum 12 disimpan di folder `images/`.

### 5.1 Tampilan Frontend dan Empty State

![Frontend dan Empty State](images/01-frontend-empty-state.png)

Menampilkan halaman Demo API Artikel yang mengambil daftar artikel menggunakan JavaScript Fetch. Ketika belum terdapat data, halaman menampilkan informasi bahwa daftar artikel masih kosong.

### 5.2 Pengujian GET melalui Network

![Pengujian GET melalui Network](images/02-network-get.png)

Menunjukkan request GET ke endpoint API melalui filter Fetch/XHR pada tab Network di Developer Tools. Bagian ini digunakan untuk memeriksa request, status HTTP, dan response JSON dari server.

### 5.3 Pengujian POST Berhasil

![Pengujian POST Berhasil](images/03-post-berhasil.png)

Menunjukkan proses penambahan artikel menggunakan method POST. Data dikirim dalam format JSON dan berhasil disimpan tanpa reload halaman. Server memberikan response berhasil dengan status HTTP 201 Created.

### 5.4 Pengujian POST Tanpa Login

![Pengujian POST Tanpa Login](images/04-post-tanpa-login.png)

Pengujian dilakukan menggunakan browser Incognito agar request tidak membawa session login. Server menolak operasi POST dan mengembalikan HTTP 401 Unauthorized dengan pesan bahwa pengguna harus login terlebih dahulu.

### 5.5 Pengujian Validasi Input

![Pengujian Validasi Input](images/05-validasi-input-422.png)

Pengujian dilakukan dengan mengirimkan data artikel yang memiliki judul dan isi kosong. Server menolak input tersebut dengan HTTP 422 Unprocessable Entity karena tidak memenuhi validasi.

### 5.6 Bukti Data Tersimpan di Database

![Data Artikel di Database](images/06-data-database.png)

Menampilkan data artikel yang berhasil disimpan pada database `lab10_modular`, tabel `artikel`. Pemeriksaan dilakukan melalui phpMyAdmin pada tab Browse/Jelajahi.

### 5.7 Pengujian PUT

![Pengujian PUT](images/07-pengujian-put.png)

Menunjukkan pengujian method PUT untuk memperbarui data artikel berdasarkan ID. Request yang valid diproses server dan menghasilkan response HTTP 200 OK.

### 5.8 Pengujian PATCH

![Pengujian PATCH](images/08-pengujian-patch.png)

Menunjukkan pengujian method PATCH untuk memperbarui sebagian data artikel tanpa mengirim ulang seluruh field. Pengujian menghasilkan response HTTP 200 OK.

### 5.9 Pengujian DELETE

![Pengujian DELETE](images/09-pengujian-delete.png)

Menunjukkan pengujian method DELETE untuk menghapus artikel berdasarkan ID. Server memberikan response HTTP 200 OK apabila proses penghapusan berhasil.

### 5.10 Verifikasi Data Setelah DELETE

![Verifikasi Data Setelah DELETE](images/10-data-terhapus.png)

Pemeriksaan ulang dilakukan melalui phpMyAdmin pada tabel `artikel`. Artikel dengan ID yang diuji sudah tidak muncul sehingga proses penghapusan berhasil diverifikasi.

## 6. Cara Menjalankan Aplikasi

1. Simpan project di folder `htdocs` XAMPP.
2. Aktifkan Apache dan MySQL.
3. Impor database `lab10_modular` beserta tabel yang dibutuhkan.
4. Periksa konfigurasi koneksi database pada `tugas_integrasi/config.php`.
5. Pastikan Apache mendukung `mod_rewrite`.
6. Buka halaman Demo API melalui:

   ```text
   http://localhost/lab10_php_oop/tugas_integrasi/artikel/api
   ```

7. GET dapat diuji tanpa login.
8. Untuk menguji POST, PUT, PATCH, dan DELETE, lakukan login menggunakan akun Praktikum 11.

## 7. Kendala dan Langkah Debugging

1. **Pengujian POST tanpa login:** Pengujian awal masih menggunakan browser yang memiliki session login. Pengujian diulang menggunakan Incognito agar request tidak membawa session dan server mengembalikan HTTP 401.
2. **Memeriksa request Fetch:** Tab Network dibuka sebelum request dijalankan, kemudian filter Fetch/XHR dipilih untuk melihat request API.
3. **Validasi input:** Pengujian dilakukan dengan mengirim judul dan isi artikel kosong sehingga server memberikan HTTP 422.
4. **Memeriksa penyimpanan data:** Data diperiksa melalui phpMyAdmin pada database `lab10_modular`, tabel `artikel`.
5. **Memastikan DELETE:** Setelah proses penghapusan, tabel artikel diperiksa kembali untuk memastikan data dengan ID terkait sudah tidak tersedia.

## 8. Kesimpulan

Praktikum 12 mengembangkan aplikasi CRUD artikel menggunakan REST API dan JavaScript Fetch. Endpoint mendukung method GET, POST, PUT, PATCH, dan DELETE dengan format pertukaran data JSON.

Penerapan autentikasi session memastikan operasi perubahan data hanya dapat dilakukan oleh pengguna yang sudah login. Validasi input serta pengujian melalui Network dan phpMyAdmin digunakan untuk memeriksa bahwa proses API berjalan sesuai kebutuhan.
