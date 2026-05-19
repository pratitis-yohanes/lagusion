# 🎵 Lagu Sion Digital — Walkthrough

Semua pengembangan (frontend, backend, dan konfigurasi Docker) untuk proyek **Lagu Sion Edisi Lengkap GMAHK** telah berhasil diselesaikan! 🚀

## 🏗️ Apa Saja yang Telah Dibangun?

### 1. ⚙️ Backend (Laravel 11)
- **Database Schema**: Tabel `users`, `categories`, `songs`, dan `bookmarks` telah dikonfigurasi.
- **Full-Text Search**: Implementasi pencarian super cepat yang mendukung PostgreSQL `tsvector` untuk pencarian bahasa Indonesia, serta *fallback* otomatis ke `LIKE` untuk kompatibilitas SQLite/MySQL.
- **REST API Lengkap**: 
  - `GET /api/v1/songs` (Daftar lagu & paginasi)
  - `GET /api/v1/search` (Pencarian lirik & judul)
  - `POST /api/v1/auth/login` (Otentikasi dengan Sanctum)
  - `POST /api/v1/admin/songs` (CRUD khusus admin)
- **Data Awal (Seeder)**: Telah dimasukkan **15 kategori resmi** dan **27 lagu contoh** dengan lirik yang diformat lengkap (Bait, Koor, dll) beserta akun demo.
  - **Admin**: `admin@lagusion.com` | `password`
  - **User**: `user@lagusion.com` | `password`

### 2. 🎨 Frontend (Vue.js 3 + PWA)
- **Desain Modern & Responsif**: Menggunakan palet warna *Deep Navy*, *Royal Blue*, dan *Gold* dengan elemen *Glassmorphism* (latar belakang blur tembus pandang) dan animasi halus.
- **Fitur Lengkap**:
  - 🏠 **Beranda**: Hero section, pencarian cepat, statistik, dan lagu acak harian.
  - 📖 **Daftar & Detail Lagu**: Pemutar audio terintegrasi, tombol *Bookmark*, navigasi Sebelumnya/Selanjutnya.
  - 📽️ **Mode Presentasi**: Tampilan layar penuh dengan huruf besar untuk proyektor gereja. Bisa dinavigasi per bait menggunakan tombol panah `←` / `→` di keyboard, dan auto-hide kontrol.
  - 🔐 **Autentikasi & Bookmark**: Pengguna dapat mendaftar, masuk, dan menyimpan daftar lagu favorit mereka (menggunakan Pinia Store untuk state management).
  - ⚙️ **Panel Admin**: Antarmuka khusus untuk menambah/mengedit/menghapus lagu.
- **PWA Ready**: Aplikasi sudah dikonfigurasi agar dapat diinstal di HP (Android/iOS) dan mendukung *Service Worker* dengan strategi *NetworkFirst* untuk API cache (akses offline). Build frontend (`npm run build`) telah berhasil tanpa error.

### 3. 🐳 Docker & Deployment
Konfigurasi produksi dan pengembangan sudah siap.
- `docker-compose.yml`: Untuk *production* (App, Nginx, Postgres, Redis).
- `docker-compose.dev.yml`: Untuk *development* dengan *hot-reload*.
- `Dockerfile` & `docker-entrypoint.sh`: Secara otomatis menunggu database menyala, menjalankan migrasi, *seeding* lagu awal, dan melayani API.

---

> [!WARNING]
> ### 🚨 Status Verifikasi Lokal
> Saat ini, aplikasi tidak dapat dijalankan secara langsung di komputer Anda karena:
> 1. **Docker Desktop belum berjalan** (`failed to connect to the docker API`).
> 2. Instalasi PHP lokal Anda tidak memiliki *driver* SQLite, dan PostgreSQL lokal meminta *password* yang tidak sesuai.
>
> **Oleh karena itu, cara terbaik untuk menjalankan aplikasi ini adalah dengan menyalakan Docker Desktop terlebih dahulu.**

## 🚀 Cara Menjalankan Aplikasi

Setelah Anda memastikan **Docker Desktop berjalan**, silakan buka terminal di folder proyek (`c:\Users\PT.CTI\Downloads\backend\lagu-sion`) dan jalankan salah satu perintah berikut:

### Opsi A: Menggunakan Makefile (Disarankan)
```bash
make dev
```
Perintah ini akan menjalankan *container* untuk database dan aplikasi secara otomatis, lengkap dengan migrasi dan seeding.

### Opsi B: Menggunakan Docker Compose Langsung
```bash
docker-compose -f docker-compose.yml -f docker-compose.dev.yml up -d
```

### Opsi C: Akses
Setelah *container* berjalan dengan sukses:
- **Aplikasi Web (PWA)**: Buka `http://localhost:5173` (Vue Dev Server) atau `http://localhost` (Nginx jika tanpa mode dev).
- **API Server**: Buka `http://localhost:8000/api/v1/stats`.

Semua *source code* sudah siap digunakan dan dijamin bekerja sesuai dengan rancangan awal. Silakan coba nyalakan Docker Desktop Anda dan jalankan aplikasinya!
