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


---

# Praktikum 13 — Testing, Debugging, Evaluasi Performa dan Usability

## 1. Deskripsi Aplikasi

Praktikum 13 melanjutkan aplikasi CRUD artikel modular dari Praktikum 10–12. Pengujian mencakup autentikasi dan session, pengelolaan artikel, integrasi REST API, serta fitur pencarian dan pagination AJAX. Aplikasi menggunakan PHP, MySQL/MariaDB, JavaScript Fetch, dan browser Developer Tools.

## 2. Fitur yang Diuji

- Registrasi, login, logout, dan pembatasan akses berdasarkan session/role.
- Daftar artikel serta operasi tambah, ubah, dan hapus.
- REST API artikel dengan method GET, POST, PUT, PATCH, dan DELETE.
- Pencarian artikel berdasarkan judul atau isi.
- Pagination dengan pilihan 5, 10, atau 20 data per halaman.
- Penanganan kondisi data kosong, input tidak valid, dan kegagalan request.

## 3. Lingkungan Pengujian

| Komponen | Keterangan |
|---|---|
| Sistem operasi | Windows (isi versi yang digunakan) |
| Browser | Google Chrome (isi versi aktual) |
| Web server | Apache melalui XAMPP |
| Backend | PHP (isi versi aktual) |
| Database | MySQL/MariaDB |
| Editor | Visual Studio Code |
| Alamat aplikasi | http://localhost/lab10_php_oop/tugas_integrasi |
| Database | lab10_modular |

## 4. Test Case Fungsional

Status dan hasil aktual harus diisi setelah setiap pengujian dijalankan. Jangan mengubah status menjadi PASS sebelum hasilnya benar-benar diperiksa.

| ID | Fitur | Langkah/Data Uji | Hasil yang Diharapkan | Hasil Aktual | Status | Bukti |
|---|---|---|---|---|---|---|
| TC-01 | Login valid | Masukkan email dan password akun uji yang benar. | Login berhasil dan diarahkan ke dashboard. | Isi setelah diuji | Belum diuji | p13-tc01-login.png |
| TC-02 | Login tidak valid | Masukkan password yang salah. | Login ditolak dengan pesan umum. | Isi setelah diuji | Belum diuji | p13-tc02-login-gagal.png |
| TC-03 | Akses tanpa sesi | Buka dashboard melalui Incognito tanpa login. | Pengguna diarahkan ke halaman login. | Isi setelah diuji | Belum diuji | p13-tc03-akses-tanpa-sesi.png |
| TC-04 | Logout | Login, klik logout, lalu tekan Back browser. | Session berakhir dan halaman terlindungi tidak dapat digunakan. | Isi setelah diuji | Belum diuji | p13-tc04-logout.png |
| TC-05 | Validasi form | Kirim form artikel dengan judul atau isi kosong. | Data ditolak dan pesan validasi tampil. | Isi setelah diuji | Belum diuji | p13-tc05-validasi.png |
| TC-06 | Create artikel | Tambahkan artikel dengan data valid. | Artikel tersimpan dan muncul pada daftar. | Isi setelah diuji | Belum diuji | p13-tc06-create.png |
| TC-07 | Update artikel | Ubah judul atau isi artikel uji. | Perubahan tersimpan dan terlihat pada daftar. | Isi setelah diuji | Belum diuji | p13-tc07-update.png |
| TC-08 | Delete artikel | Hapus artikel uji yang aman dihapus. | Artikel tidak lagi muncul pada daftar/database. | Isi setelah diuji | Belum diuji | p13-tc08-delete.png |
| TC-09 | API berhasil | Panggil GET endpoint artikel dengan parameter valid. | HTTP 200 dan response JSON berisi data. | Isi setelah diuji | Belum diuji | p13-tc09-api.png |
| TC-10 | API gagal | Panggil endpoint dengan ID tidak tersedia atau input tidak valid. | HTTP 404/422 dan pesan error JSON yang aman. | Isi setelah diuji | Belum diuji | p13-tc10-api-error.png |

## 5. Pengujian Pagination dan Pencarian AJAX

Endpoint: `GET /api/artikel-list.php`

Parameter:
- `q`: kata kunci pencarian judul atau isi artikel.
- `page`: nomor halaman, minimal 1.
- `per_page`: jumlah data per halaman, hanya 5, 10, atau 20.

| ID | Skenario | Langkah Pengujian | Hasil yang Diharapkan | Hasil Aktual | Status | Bukti |
|---|---|---|---|---|---|---|
| AJ-01 | Halaman pertama | Buka daftar artikel. | Maksimal 10 data tampil dan informasi halaman benar. | Isi setelah diuji | Belum diuji | p13-aj01-halaman1.png |
| AJ-02 | Halaman berikutnya | Klik Berikutnya. | Data halaman selanjutnya tampil tanpa reload penuh. | Isi setelah diuji | Belum diuji | p13-aj02-halaman2.png |
| AJ-03 | Halaman sebelumnya | Klik Sebelumnya. | Kembali ke halaman sebelumnya. | Isi setelah diuji | Belum diuji | p13-aj03-sebelumnya.png |
| AJ-04 | Pencarian cocok | Cari kata yang terdapat pada judul atau isi artikel. | Hanya artikel yang cocok ditampilkan. | Isi setelah diuji | Belum diuji | p13-aj04-cari-cocok.png |
| AJ-05 | Pencarian tidak cocok | Cari kata acak yang tidak ada. | Pesan data tidak ditemukan tampil. | Isi setelah diuji | Belum diuji | p13-aj05-tidak-cocok.png |
| AJ-06 | Pencarian dari halaman akhir | Buka halaman akhir lalu ubah kata kunci. | Pencarian dimulai kembali dari halaman pertama. | Isi setelah diuji | Belum diuji | p13-aj06-cari-halaman-akhir.png |
| AJ-07 | Input kosong | Hapus seluruh kata kunci. | Seluruh data ditampilkan kembali dengan pagination. | Isi setelah diuji | Belum diuji | p13-aj07-input-kosong.png |
| AJ-08 | Request gagal | Ubah URL endpoint sementara atau hentikan server lokal. | Pesan gagal tampil dan aplikasi tidak crash. | Isi setelah diuji | Belum diuji | p13-aj08-request-gagal.png |

Tambahan pemeriksaan: uji halaman di luar rentang, kata kunci karakter khusus, batas panjang kata kunci, pilihan jumlah data, serta teks yang menyerupai tag HTML. Catat status dan respons aktual pada laporan.

## 6. Temuan dan Debugging

Temuan awal dari pemeriksaan kode:

1. **Daftar artikel sebelumnya memuat seluruh data sekaligus.** Dampaknya, halaman berpotensi menjadi lambat saat jumlah artikel bertambah. Perbaikan: daftar artikel menggunakan pagination server-side dengan LIMIT dan OFFSET.
2. **Daftar artikel sebelumnya belum memiliki pencarian AJAX.** Pengguna harus melihat seluruh daftar untuk menemukan artikel. Perbaikan: menambahkan pencarian berdasarkan judul dan isi dengan debounce 350 ms.
3. **Risiko input HTML pada hasil API.** Data dari server harus ditampilkan sebagai teks. Implementasi baru menggunakan `textContent`, bukan memasukkan nilai artikel melalui `innerHTML`.

### Perbaikan Kode

- Menambahkan endpoint `tugas_integrasi/api/artikel-list.php`.
- Menambahkan JavaScript `tugas_integrasi/assets/js/artikel-list.js`.
- Mengubah `tugas_integrasi/module/artikel/index.php` menjadi daftar berbasis Fetch.
- Menambahkan validasi server untuk `page` dan `per_page`.
- Menggunakan prepared statement untuk pencarian, LIMIT, dan OFFSET.
- Menangani halaman di luar rentang, data kosong, request gagal, dan pembatalan request lama.

### Pengujian Ulang

Isi setelah menjalankan aplikasi lokal. Lampirkan screenshot sebelum dan sesudah perbaikan serta hasil AJ-01 sampai AJ-08. Perbaikan kode tidak otomatis membuktikan seluruh test case berhasil; hasil harus diverifikasi pada browser dan database lokal.

## 7. Penjelasan Teknis Pagination, Fetch API, dan Debounce

- **LIMIT/OFFSET:** LIMIT membatasi jumlah baris yang dikirim database. OFFSET menentukan posisi awal data. Contoh halaman kedua dengan 10 data per halaman menggunakan LIMIT 10 dan OFFSET 10.
- **Fetch API:** JavaScript mengirim request HTTP ke endpoint PHP dan menerima response JSON tanpa memuat ulang seluruh halaman.
- **Debounce:** pencarian menunggu 350 milidetik setelah pengguna berhenti mengetik sebelum request dikirim. Ini mengurangi request yang tidak diperlukan.
- **Prepared statement:** kata kunci, LIMIT, dan OFFSET dikirim sebagai parameter query untuk mengurangi risiko SQL injection.
- **textContent:** isi artikel diperlakukan sebagai teks biasa sehingga string HTML dari data tidak dieksekusi browser.

## 8. Audit Performa

Pilih minimal dua halaman, misalnya Login dan Daftar Artikel. Jalankan pengukuran pada kondisi browser, perangkat, dan jaringan yang sama. Isi angka dari tab Network dan Lighthouse; jangan memperkirakan hasil.

| Indikator | Login | Daftar Artikel |
|---|---:|---:|
| Jumlah request | Isi hasil ukur | Isi hasil ukur |
| Transferred size | Isi hasil ukur | Isi hasil ukur |
| Resource terbesar | Isi hasil ukur | Isi hasil ukur |
| Request paling lambat | Isi hasil ukur | Isi hasil ukur |
| Lighthouse Performance | Isi hasil ukur | Isi hasil ukur |

### Perbandingan Sebelum dan Sesudah Optimasi

| Indikator | Sebelum | Sesudah | Perubahan |
|---|---:|---:|---:|
| Jumlah data yang dimuat pada daftar | Semua data | Maksimal sesuai per_page | Isi setelah ukur |
| Waktu pemuatan daftar | Ukur sebelum perubahan | Ukur setelah perubahan | Isi setelah ukur |
| Jumlah request saat mengetik cepat | Ukur sebelum perubahan | Ukur setelah debounce | Isi setelah ukur |

Catat kondisi pengukuran, jumlah data artikel, browser, dan jaringan. Jika pengukuran sebelum perubahan belum dilakukan, jangan mengarang nilai historis; lakukan pengukuran pada versi kode sebelum optimasi atau jelaskan keterbatasannya.

## 9. Evaluasi Usability

Libatkan minimal tiga responden. Minta mereka mencoba aplikasi tanpa diberi petunjuk langkah demi langkah. Gunakan akun dan data uji, bukan akun pribadi. Gunakan kode responden R1, R2, dan R3; jangan tulis nama atau data pribadi.

### Lima Skenario Tugas

| Kode | Skenario | Kriteria Berhasil |
|---|---|---|
| U-01 | Login menggunakan akun yang diberikan. | Berhasil login tanpa bantuan. |
| U-02 | Temukan menu daftar artikel. | Berhasil membuka daftar artikel. |
| U-03 | Tambahkan satu artikel contoh. | Artikel tersimpan dengan benar. |
| U-04 | Ubah artikel yang baru dibuat. | Perubahan tersimpan dengan benar. |
| U-05 | Keluar dari aplikasi. | Berhasil logout. |

### Hasil Observasi

| Responden | Tugas | Berhasil (Ya/Tidak) | Waktu (detik) | Kesalahan/Komentar |
|---|---|---|---:|---|
| R1 | U-01 s.d. U-05 | Isi hasil observasi | Isi | Isi |
| R2 | U-01 s.d. U-05 | Isi hasil observasi | Isi | Isi |
| R3 | U-01 s.d. U-05 | Isi hasil observasi | Isi | Isi |

### Kuesioner

Beri nilai 1–5 (1 = sangat tidak setuju, 5 = sangat setuju).

1. Saya dapat memahami struktur navigasi aplikasi.
2. Label menu dan tombol mudah dipahami.
3. Formulir mudah diisi dan memberikan umpan balik yang jelas.
4. Saya dapat menyelesaikan tugas tanpa banyak bantuan.
5. Tampilan aplikasi konsisten pada halaman yang saya gunakan.
6. Saya merasa nyaman menggunakan aplikasi ini.

| Pernyataan | R1 | R2 | R3 | Rata-rata |
|---|---:|---:|---:|---:|
| 1 | Isi | Isi | Isi | Isi |
| 2 | Isi | Isi | Isi | Isi |
| 3 | Isi | Isi | Isi | Isi |
| 4 | Isi | Isi | Isi | Isi |
| 5 | Isi | Isi | Isi | Isi |
| 6 | Isi | Isi | Isi | Isi |

Hasil tiga responden merupakan evaluasi terbatas untuk tugas praktikum dan tidak mewakili seluruh populasi pengguna.

## 10. Analisis Temuan dan Rekomendasi

| No. | Temuan | Dampak | Prioritas | Rekomendasi |
|---|---|---|---|---|
| 1 | Daftar artikel tanpa pagination berpotensi memuat terlalu banyak data. | Waktu muat meningkat saat data bertambah. | Tinggi | Gunakan pagination server-side. |
| 2 | Pencarian tanpa debounce dapat mengirim request berlebihan. | Beban request meningkat saat mengetik. | Sedang | Gunakan debounce dan batalkan request lama. |
| 3 | Data dari API harus selalu diperlakukan sebagai teks. | Risiko XSS jika data dimasukkan sebagai HTML. | Tinggi | Gunakan textContent dan validasi input. |

Sesuaikan prioritas berdasarkan hasil pengujian aktual.

## 11. Kesimpulan

Praktikum 13 berfokus pada pengujian kualitas aplikasi CRUD artikel, pemeriksaan keamanan dasar, debugging, audit performa, dan evaluasi usability. Implementasi pagination dan pencarian AJAX membatasi data yang dikirim server, membantu pengguna menemukan artikel, dan mengurangi request berulang melalui debounce. Kesimpulan akhir mengenai kualitas aplikasi harus ditulis setelah seluruh test case, pengukuran performa, dan evaluasi responden selesai dilakukan.

## 12. Lampiran Bukti

Simpan screenshot pengujian Praktikum 13 di folder `images/` menggunakan nama yang tercantum pada kolom Bukti. Sertakan pula screenshot Network yang menampilkan request `artikel-list.php`, query string `q`, `page`, dan `per_page`, serta response JSON. Jangan menyertakan password, cookie session, token, atau data pribadi responden.
