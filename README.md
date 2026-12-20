# Digital Wedding Invitation Platform

Platform target ini mengelola banyak undangan pernikahan dari satu aplikasi Laravel dan satu dashboard admin. Setiap undangan memiliki slug publik, data, status terbit, pilihan tema, dan bagian opsional masing-masing.

## Status saat ini

Repository menggunakan Laravel 13, PHP 8.3, dan Blade. Fitur yang sudah ada mencakup login admin, dashboard, CRUD undangan, publikasi dan pratinjau, halaman publik berbasis slug, serta pemisahan data undangan. Registry memuat 25 arah tema; tiga tema siap dipakai adalah Modern Minimalist (`starter`), Modern Editorial (`modern-editorial`), dan Botanical Garden (`botanical-garden`). Media, galeri, kisah terpisah, hadiah digital, dan 22 tema lain belum diimplementasikan. Lihat [`docs/prompt-progress.md`](docs/prompt-progress.md) untuk status bertahap.

Aturan bisnis penting: hanya admin mengelola undangan. Platform tidak mengelola akun tamu, daftar tamu, undangan personal, RSVP, atau pelacakan kehadiran. Semua pengerjaan pada fase ini lokal; tidak ada deployment.

## Stack

- Laravel 13 dan PHP 8.3+
- Blade untuk halaman server-rendered
- MySQL untuk database lokal
- Composer; Vite/NPM tersedia untuk aset frontend
- Aset admin mengikuti stylesheet lokal; jangan menambah dependency frontend tanpa kebutuhan terdokumentasi

## Menjalankan aplikasi lokal

```powershell
composer install
php artisan serve
```

Siapkan `.env`, koneksi MySQL lokal, dan akun admin mengikuti [`docs/11-local-development.md`](docs/11-local-development.md). Jangan menyalin `.env` ke source control atau menjalankan operasi database destruktif.

## Perintah berguna

```powershell
php artisan route:list
php artisan test
vendor/bin/pint --format agent
```

Jalankan test setelah fitur terkait tersedia; laporkan hasil aktual dan jangan mengklaim test lulus jika tidak dijalankan. Semua pemeriksaan aplikasi harus lokal.

## Dokumentasi

Mulai dari [`docs/00-index.md`](docs/00-index.md). Spesifikasi utama:

- [Kebutuhan proyek](docs/01-project-requirements.md)
- [Spesifikasi fungsional](docs/02-functional-specification.md)
- [Desain database](docs/03-database-design.md)
- [Dashboard admin](docs/04-admin-dashboard.md)
- [Undangan publik](docs/05-public-invitation.md)
- [Theme Engine dan katalog](docs/06-theme-engine.md), [katalog tema](docs/07-theme-catalog.md)
- [Media](docs/08-media-management.md), [UI/UX](docs/09-ui-ux-guidelines.md), [keamanan](docs/10-security-requirements.md)
- [Panduan agen](docs/agents/README.md)

`AGENTS.md` adalah entry point agen di root repository dan merujuk ke aturan detail pada `docs/agents/`.
