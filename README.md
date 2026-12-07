# Buku Tamu Kampus

## Identitas
Nama dan NIM: Allfariz Rajih Galib / A12.2025.07350
<br>Tema: Buku Tamu

## Tujuan dan batas
Membuat form buku tamu (nama, email, pesan) yang dikirim ke PHP
dengan metode POST. Sampai minggu 10, aplikasi baru membuktikan
bahwa PHP berjalan di server lokal dan halaman penerima dapat
dibuka. Data form belum dibaca/ditampilkan. Belum ada database
dan pengiriman email.

## Cara menjalankan
Kebutuhan: XAMPP (Apache), PHP 8.x
Folder: C:\xampp\htdocs\buku-tamu
URL: http://localhost/buku-tamu/index.php

## Berkas
- index.php: form dengan tiga kolom (nama, email, pesan)
- style.css: tampilan responsif
- latihan.php: latihan variabel, echo, dan if
- proses.php: halaman penerima sementara
- cek-lingkungan.php: pemeriksa versi PHP dan mbstring

## Hasil uji aktual

### Minggu 9
| ID | Tindakan | Harapan | Hasil aktual | Status |
|----|----------|---------|--------------|--------|
| W9-01 | Nama kosong, lainnya valid, klik Kirim | Browser menahan submit | Submit tertahan, muncul petunjuk "Please fill out this field" pada kolom nama | L |
| W9-02 | Email "rani" tanpa format | Browser menahan submit | Submit tertahan, muncul pesan format email tidak valid | L |
| W9-03 | Klik label Nama/Email/Pesan | Fokus pindah ke kolom | Kursor berpindah ke kolom nama, email, dan pesan sesuai label yang diklik | L |
| W9-04 | Tab sampai tombol Kirim | Fokus terlihat | Fokus berpindah berurutan dan terlihat garis oranye di tiap kolom dan tombol | L |
| W9-05 | Lebar layar sekitar 360 px | Tidak ada gulir horizontal | Form tetap muat di lebar 360 px, tidak ada gulir horizontal | L |

### Minggu 10
| ID | Tindakan | Harapan | Hasil aktual | Status |
|----|----------|---------|--------------|--------|
| W10-01 | jumlah 1, status aktif | Jumlah pesan: 1; Form siap | Tampil "Jumlah pesan: 1" dan "Form siap." | L |
| W10-02 | jumlah diubah ke 3 | Jumlah pesan: 3; Form siap | Tampil "Jumlah pesan: 3" dan "Form siap." | L |
| W10-03 | jumlah 3, status tutup | Jumlah pesan: 3; Form ditutup | Tampil "Jumlah pesan: 3" dan "Form ditutup." | L |
| W10-04 | Isi form lalu klik Kirim | Pindah ke proses.php, tampil "Halaman penerima sudah terbuka" | Pindah ke proses.php, tampil "Halaman penerima sudah terbuka" dan "Data form belum dibaca pada tahap ini." | L |

Versi PHP: 8.2.12
mbstring: tersedia

## Kendala dan perbaikan
Tidak ada kendala berarti pada minggu 9 dan 10. Semua uji sesuai harapan.

### Minggu 11
| ID | Tindakan | Harapan | Hasil aktual | Status |
|----|----------|---------|--------------|--------|
| W11-01 | Kirim nama Rani, kolom lain valid (versi satu kolom) | Nama: Rani | Tampil "Nama: Rani" | L |
| W11-02 | Kirim nama "  Rani  " (versi satu kolom) | Spasi tepi hilang; Nama: Rani | Tampil "Nama: Rani", nilai $nama setelah trim: Rani | L |
| W11-03 | Buka proses.php dari address bar | GET ditolak; status 405 | Tampil "Gunakan form untuk mengirim data." | L |
| W11-04 | Ubah name nama jadi nama_lengkap lalu kirim | Nilai nama kosong | Nama tampil kosong; name sudah dipulihkan jadi "nama" | L |
| W11-05 | Rani, rani@ex.com, pesan "hello" (versi tiga kolom) | Tiga nilai tampil sesuai isian | Tampil "Data berhasil diterima" dengan Nama, Email, Pesan sesuai isian | L |
| W11-06 | Pesan `<b>Halo</b>` | Tag tampil literal, tidak tebal | Tampil sebagai teks "<b>Halo</b>", tidak menjadi tebal | L |
| W11-07 | Pesan dua baris | Baris baru tetap terlihat | Kedua baris tampil terpisah | L |
| W11-08 | Buka proses.php dari address bar | GET tetap ditolak | Tampil "Gunakan form untuk mengirim data." | L |

## Kendala dan perbaikan
Tidak ada kendala berarti pada minggu 11. Semua uji sesuai harapan.

### Minggu 12
Pengujian server memakai `novalidate` dan pelepasan `maxlength` sementara.
Atribut itu sudah dipulihkan setelah pengujian.

| ID | Input / tindakan | Harapan | Hasil aktual | Status |
|----|------------------|---------|--------------|--------|
| W12-01 | Rani; rani@ex.com; halo kampus | Sukses; 200 | Tampil "Data berhasil diterima" dengan tiga nilai sesuai isian | L |
| W12-02 | Nama hanya spasi; lainnya valid | Nama ditolak; 422 | Muncul "Nama wajib diisi, maksimal 80 karakter."; status 422 (cek) | L |
| W12-03 | Email rani@; lainnya valid | Email ditolak; 422 | Muncul "Email belum valid atau terlalu panjang."; status 422 | L |
| W12-04 | Pesan kosong; lainnya valid | Pesan ditolak; 422 | Muncul "Pesan wajib diisi, maksimal 500 karakter."; status 422 (cek) | L |
| W12-05a | Nama 80 huruf A | Lolos validasi panjang | Data diterima; status 200 (cek) | L |
| W12-05b | Nama 81 huruf A | Ditolak; 422 | Muncul pesan nama; status 422 (cek) | L |
| W12-06a | Pesan 500 huruf A | Lolos validasi panjang | Data diterima; status 200 (cek) | L |
| W12-06b | Pesan 501 huruf A | Ditolak; 422 | Muncul pesan pesan; status 422 (cek) | L |
| W12-07a | Email 120 karakter | Lolos validasi panjang | Data diterima; status 200 (cek) | L |
| W12-07b | Email 121 karakter | Ditolak; 422 | Muncul pesan email; status 422 (cek) | L |
| W12-08 | Pesan `<b>Halo</b>` | Tag tampil literal | Tampil sebagai teks, tidak menjadi tebal (cek) | L |
| W12-09 | Buka proses.php dari address bar | Ditolak; 405 | Tampil "Gunakan form untuk mengirim data."; Network menunjukkan GET 405 | L |
| Gabungan | Nama spasi; email rani@; pesan kosong | Tiga pesan error; 422 | Tampil tiga pesan error sekaligus; status 422 | L |

## Pemulihan setelah pengujian
novalidate dihapus dari pembuka form. maxlength dipulihkan (nama 80, email 120,
pesan 500) dan required tetap ada. Kiriman normal diuji ulang dan berhasil.

## Luaran
Tautan repository: https://github.com/allfariz/Buku-Menu
Tautan video