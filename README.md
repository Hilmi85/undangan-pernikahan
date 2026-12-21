# Undangan Pernikahan

### Satu dashboard. Banyak cerita. Setiap undangan punya gayanya sendiri.

Undangan Pernikahan adalah platform berbasis Laravel untuk mengelola banyak undangan digital dari satu dashboard admin. Setiap undangan memiliki data, tema, foto, status publikasi, dan URL publik sendiri.

## Cara kerja website

Website ini memiliki dua sisi: **halaman publik** untuk melihat katalog tema dan membaca undangan, serta **dashboard admin** untuk menyiapkan dan menerbitkan undangan. Pengunjung undangan tidak perlu membuat akun; tidak ada pendaftaran tamu, buku tamu, atau RSVP.

### 1. Halaman publik dan katalog tema

- Alamat utama `/` diarahkan ke `/tema`, yaitu storefront katalog tema.
- Katalog menampilkan **31 tema** yang dikelompokkan ke dalam **7 kategori**: Minimalist & Modern, Romantic & Botanical, Luxury & Classic, Creative & Artistic, Destination & Cultural, Playful & Pop, dan Atmospheric & Cozy.
- Setiap kartu tema menampilkan pratinjau langsung di dalam iframe, jenis tema (Reguler atau Animasi), harga, deskripsi, tombol **Coba tema**, dan tombol **Order via WhatsApp** bila nomor admin sudah dikonfigurasi.
- Filter kategori dapat dibagikan lewat URL `?kategori=<slug>`, misalnya `/tema?kategori=luxury-classic`. Tanpa JavaScript, server hanya menampilkan kategori yang dipilih. Dengan JavaScript, `public/js/theme-storefront.js` menyaring daftar secara instan, memperbarui URL, dan mendukung tombol kembali/maju browser.
- Tombol **Coba tema** membuka halaman demo tema di `/tema/{themeKey}/demo`. Demo memakai data contoh dan empat foto contoh di `public/images/demo/` tanpa membuat data di database. Baris penanda di atas demo menampilkan tombol **Kembali** yang mengarah ke halaman sebelumnya (atau ke katalog bila demo dibuka langsung).
- Mode embed `?embed=1` dipakai untuk iframe pratinjau di kartu katalog: tampil ringkas tanpa baris penanda demo.

### 2. Undangan publik

- Undangan yang sudah diterbitkan dapat dibuka di `/{slug}`, misalnya `/andi-siti`.
- Hanya undangan berstatus `published` yang dapat diakses publik. Undangan berstatus `draft` atau slug yang tidak ada akan menghasilkan halaman 404.
- Halaman undangan dirender oleh Blade sesuai tema yang dipilih. Bagian yang tampil mengikuti pengaturan undangan: **Pesan dan cerita**, **Informasi acara**, dan **Galeri foto**.
- Isi undangan meliputi nama mempelai, nama orang tua, pesan pembuka dan penutup, tanggal pernikahan, detail akad/resepsi beserta alamat dan tautan peta/navigasi, galeri foto responsif, serta metadata SEO.
- Tema undangan memakai CSS dan JavaScript vanilla tanpa framework frontend atau font/aset eksternal. Animasi ringan menghormati preferensi `prefers-reduced-motion`, dan seluruh konten tetap tersedia tanpa JavaScript.

### 3. Dashboard admin

Dashboard berada di `/admin` dan hanya dapat diakses oleh akun dengan `is_admin = true`. Login dibatasi 5 percobaan per menit.

Alur kerja admin:

1. **Masuk** melalui `/admin/login`.
2. **Melihat ringkasan** di dashboard: jumlah total undangan, draft, terbit, dan undangan yang terakhir diperbarui.
3. **Mengelola undangan** di `/admin/invitations`: cari, filter status/draft/terbit, urutkan, dan buka editor.
4. **Menyusun konten undangan** di form buat/edit:
   - nama klien/order (catatan internal, tidak tampil di halaman publik);
   - slug URL yang unik;
   - nama mempelai wanita dan pria, nama orang tua;
   - tanggal pernikahan dan tema yang dipilih;
   - pesan pembuka, pesan penutup, dan ucapan terima kasih;
   - detail acara akad dan resepsi (judul, waktu mulai/selesai, tempat, alamat, URL Google Maps, URL navigasi);
   - bagian yang ditampilkan: cerita, acara, dan galeri;
   - judul dan deskripsi SEO.
5. **Mengelola foto** di `/admin/invitations/{invitation}/media`: unggah hingga 20 foto per undangan (JPG, PNG, atau WebP, maksimal 5 MB, dimensi maksimal 6000 × 6000 piksel), wajib mengisi teks alternatif, ganti foto, ubah urutan, dan hapus foto. Saat diunggah, aplikasi membuat varian WebP responsif untuk halaman publik.
6. **Melihat pratinjau** di `/admin/invitations/{invitation}/preview`. Pratinjau memakai data tersimpan dan mengisi bagian kosong dengan teks contoh tanpa menyimpan perubahan. Pratinjau juga bisa dibuka dari katalog tema admin dengan data undangan yang dipilih.
7. **Menerbitkan undangan**. Jika bagian acara aktif, undangan harus memiliki minimal satu acara sebelum bisa diterbitkan. Setelah terbit, admin dapat membatalkan publikasi untuk mengembalikannya menjadi draft.
8. **Mengatur harga tema** di `/admin/themes/pricing`: pilih jenis Reguler/Animasi dan harga tiap tema. Nilai default adalah Rp 30.000 untuk Reguler dan Rp 50.000 untuk Animasi; perubahan tersimpan di tabel `invitation_theme_prices` dan langsung tampil di katalog publik.

Setiap undangan terisolasi: data, acara, dan foto milik satu undangan tidak memengaruhi undangan lain. Penghapusan undangan juga membersihkan file foto terkait.

### 4. Tema undangan

- Daftar 31 tema, kategori, harga awal, dan pemetaan view/CSS berada di `config/invitation-themes.php` dan `config/invitation-theme-pricing.php`.
- Sepuluh tema memiliki view Blade khusus di `resources/views/invitations/themes/`; 21 tema lainnya memakai view katalog bersama dengan stylesheet per tema di `public/css/themes/`.
- Komponen undangan bersama (galeri, orang tua, lokasi acara) berada di `resources/views/invitations/shared/`.
- Harga dan tipe tema diatur oleh `App\Support\InvitationThemePricing` dan model `InvitationThemePrice`.

### 5. Struktur data

| Tabel | Isi |
| --- | --- |
| `users` | Akun admin dashboard (penanda `is_admin`). |
| `invitations` | Data utama undangan: pasangan, keluarga, pesan, tanggal, tema, bagian aktif, SEO, status, dan waktu terbit. |
| `wedding_events` | Detail acara akad/resepsi milik undangan. |
| `invitation_media` | Metadata foto: path, varian responsif, teks alternatif, dimensi, ukuran, dan urutan. File disimpan di disk `public` (`storage/app/public`). |
| `invitation_theme_prices` | Override jenis dan harga per tema. |

## Dibangun dengan

- **Backend:** Laravel 13, PHP 8.3
- **Tampilan:** Blade server-rendered, CSS, dan JavaScript vanilla
- **Database:** MySQL
- **Pengujian:** PHPUnit

## Instalasi lokal

Prasyarat: PHP 8.3, Composer, dan MySQL.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env`, lalu jalankan:

```bash
php artisan migrate
php artisan storage:link
php artisan admin:create
php artisan serve
```

- `php artisan admin:create` membuat akun administrator pertama dan hanya dapat dijalankan di environment lokal.
- Isi `ADMIN_WHATSAPP_NUMBER` pada `.env` (format `08...` atau `628...`) agar tombol **Order via WhatsApp** aktif di katalog publik. Jika kosong, katalog menampilkan keterangan bahwa WhatsApp admin belum dikonfigurasi.
- `php artisan storage:link` diperlukan agar foto yang diunggah admin dapat diakses dari halaman publik.

## Pengujian

```bash
php artisan test
```

## Fokus produk

Pengelolaan undangan dilakukan oleh admin melalui satu dashboard. Setiap undangan memiliki halaman publik sendiri yang dapat dibagikan kepada keluarga dan tamu.
