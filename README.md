# Smart Recipe & Food Recommender

Website katalog dan rekomendasi resep menggunakan PHP, MySQL/MariaDB, HTML, CSS, dan JavaScript.

## Tampilan dan halaman
- Beranda: banner utama, pencarian bahan, resep pilihan, dan ringkasan kategori.
- Cari Resep: masukkan bahan sebagai chip, hapus bahan, lihat persentase kecocokan dan bahan yang masih kurang.
- Kategori: daftar kategori yang diambil dari tabel `kategori`.
- Detail resep: foto/ilustrasi, waktu memasak, bahan, takaran, langkah, dan perkiraan nutrisi.
- Tentang: tujuan Smart Recipe dan penjelasan kalori, karbohidrat, protein, serta lemak.
- Tampilan responsif untuk layar komputer dan ponsel.

## Menjalankan di XAMPP
1. Letakkan isi folder proyek di `C:\xampp\htdocs\smart-recipe`.
2. Jangan menghapus file `config/database.php` lokal yang sudah pernah dibuat.
3. Pastikan Apache dan MySQL aktif di XAMPP Control Panel.
4. Pastikan database `smart_recipe_db` sudah tersedia di phpMyAdmin dengan tabel `kategori`, `resep`, `bahan`, `resep_bahan`, dan `langkah_memasak`.
5. Buka `http://localhost/smart-recipe/`.

Jika file koneksi lokal belum ada, salin `config/database.example.php` menjadi `config/database.php` dan sesuaikan host, port, database, username, dan password.

## Gambar resep
Website akan menggunakan file gambar lokal apabila nama pada kolom `resep.gambar` tersedia di `assets/images/`. Jika belum ada, website menggunakan ilustrasi SVG lokal agar tidak muncul gambar rusak. Kamu dapat mengganti ilustrasi dengan foto resep sendiri menggunakan nama file yang sesuai dengan kolom database.

## Struktur database
Source code menggunakan lima tabel yang telah ada pada database:
- `kategori`
- `resep`
- `bahan`
- `resep_bahan`
- `langkah_memasak`

Contoh ekspor struktur dan data awal tersedia di `database/smart_recipe_db.sql`. Jangan impor ulang jika database lokal sudah berisi data yang sama.

## Catatan GitHub
`config/database.php` sengaja masuk `.gitignore`, karena berisi pengaturan lokal. Jangan menghapus pengecualian tersebut saat mengunggah source code ke repositori publik.
