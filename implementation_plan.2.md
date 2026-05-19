# 🎵 Lagu Sion Edisi Lengkap — PRD & Implementation Plan (Final)

## 1. Ringkasan Produk

**Lagu Sion Digital** adalah aplikasi web PWA full-stack untuk mengakses seluruh koleksi **525 lagu** dari buku himne resmi **Gereja Masehi Advent Hari Ketujuh (GMAHK)**. Fitur utama:

- 🔍 Pencarian cepat lirik & judul
- 📂 Navigasi per kategori
- 📽️ Mode presentasi untuk proyektor
- 📱 PWA (installable di Android & iPhone)
- 🔖 Bookmark / simpan lagu favorit
- 🎵 Audio player
- 🔐 Admin panel untuk CRUD lagu
- 🐳 Docker deployment + local dev

---

## 2. Sumber Data Lirik

Dari riset internet, ditemukan beberapa sumber data digital:

| Sumber | URL | Format | Status |
|---|---|---|---|
| **djitz/chord-lagu-sion** | [GitHub](https://github.com/djitz/chord-lagu-sion) | Markdown (.md) per lagu | ✅ Tersedia, termasuk lirik + chord |
| **djitz Google Drive** | [Google Docs](https://docs.google.com/document/d/1XyBkaSMdaE7Zs8O4NKZtAr5y8dtwLSyz-U33c1qmAwo/) | Google Docs | ✅ Dokumen lengkap |
| **lagu-gereja.com** | [Lagu Sion](https://www.lagu-gereja.com/index.php?tag=Lagu%20Sion%20Gereja%20Masehi%20Advent%20hari%20ke%207) | HTML per lagu | ✅ Lirik tersedia |
| **GospelSounders/hymnals-data** | [GitHub](https://github.com/GospelSounders/hymnals-data) | JSON | ⚠️ Bahasa Inggris (SDAH) |

> [!TIP]
> **Strategi pengumpulan data:** Saya akan membuat seeder dengan **sample 30 lagu** yang saya ketik manual dari sumber terpercaya. Lagu-lagu sisanya bisa ditambahkan secara bertahap melalui admin panel atau batch import. Repo `djitz/chord-lagu-sion` (edisi-baru) berisi file `.md` per lagu yang bisa di-parse.

---

## 3. Tech Stack (Final)

| Layer | Teknologi | Versi |
|---|---|---|
| **Backend API** | Laravel (PHP) | 11.x |
| **Frontend SPA** | Vue.js + Vite | 3.x |
| **State Management** | Pinia | 2.x |
| **Database** | PostgreSQL | 16 |
| **Cache/Queue** | Redis | 7.x |
| **Auth** | Laravel Sanctum | (SPA token-based) |
| **Web Server** | Nginx | Alpine |
| **Deployment** | Docker + Docker Compose | Latest |
| **PWA** | vite-plugin-pwa | Latest |

---

## 4. Arsitektur Sistem

```mermaid
graph TB
    subgraph "Docker Compose Network"
        subgraph "Nginx :80"
            A[Reverse Proxy] 
            B[Vue.js SPA Static]
        end
        
        subgraph "PHP-FPM :9000"
            C[Laravel 11 API]
            C --> D[Sanctum Auth]
            C --> E[API Controllers]
            C --> F[Eloquent Models]
        end
        
        subgraph "PostgreSQL :5432"
            G[(lagu_sion DB)]
        end
        
        subgraph "Redis :6379"
            H[(Cache + Sessions)]
        end
    end
    
    User([Browser/PWA]) --> A
    A -- "/* static" --> B
    A -- "/api/*" --> C
    B -- "fetch API" --> A
    E --> G
    C --> H
```

---

## 5. Database Schema

```mermaid
erDiagram
    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar password
        enum role "admin | user"
        varchar remember_token
        timestamps created_at
        timestamps updated_at
    }
    
    categories {
        bigint id PK
        varchar name
        varchar slug UK
        text description
        varchar icon "emoji/icon name"
        integer sort_order
        timestamps created_at
        timestamps updated_at
    }
    
    songs {
        bigint id PK
        integer number UK "Nomor LS 1-525"
        varchar title
        text lyrics "Bait + Koor terformat"
        varchar author "nullable"
        varchar bible_reference "nullable"
        varchar key_signature "nullable, e.g. C, G, Am"
        integer verse_count
        bigint category_id FK
        varchar audio_url "nullable, path to audio"
        tsvector search_vector "PG full-text index"
        timestamps created_at
        timestamps updated_at
    }
    
    bookmarks {
        bigint id PK
        bigint user_id FK
        bigint song_id FK
        text notes "nullable, catatan pribadi"
        timestamps created_at
        timestamps updated_at
    }
    
    categories ||--o{ songs : "has many"
    users ||--o{ bookmarks : "has many"
    songs ||--o{ bookmarks : "has many"
```

### Kategori Lagu Sion (15 kategori)

| # | Kategori | Slug | Estimasi LS |
|---|---|---|---|
| 1 | Pujian & Penyembahan | pujian-penyembahan | 1–50 |
| 2 | Allah Bapa | allah-bapa | 51–75 |
| 3 | Yesus Kristus | yesus-kristus | 76–140 |
| 4 | Roh Kudus | roh-kudus | 141–160 |
| 5 | Alkitab & Firman Tuhan | alkitab-firman-tuhan | 161–180 |
| 6 | Gereja & Persekutuan | gereja-persekutuan | 181–220 |
| 7 | Iman & Pengharapan | iman-pengharapan | 221–270 |
| 8 | Doa & Penyerahan | doa-penyerahan | 271–310 |
| 9 | Penginjilan & Misi | penginjilan-misi | 311–350 |
| 10 | Sabat | sabat | 351–380 |
| 11 | Baptisan & Perjamuan | baptisan-perjamuan | 381–400 |
| 12 | Pernikahan & Keluarga | pernikahan-keluarga | 401–420 |
| 13 | Kedatangan Yesus Kedua Kali | kedatangan-yesus | 421–460 |
| 14 | Surga & Tanah Baru | surga-tanah-baru | 461–490 |
| 15 | Penutup & Berkat | penutup-berkat | 491–525 |

---

## 6. API Endpoints

### Public Endpoints (No Auth)

| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` | `/api/v1/songs` | Daftar lagu (paginated, filterable) |
| `GET` | `/api/v1/songs/{number}` | Detail lagu by nomor |
| `GET` | `/api/v1/songs/random` | Lagu acak |
| `GET` | `/api/v1/categories` | Semua kategori |
| `GET` | `/api/v1/categories/{slug}` | Kategori + lagu-lagunya |
| `GET` | `/api/v1/search` | Full-text search `?q=keyword` |
| `GET` | `/api/v1/stats` | Statistik (total lagu, kategori) |

### Auth Endpoints (Sanctum)

| Method | Endpoint | Deskripsi |
|---|---|---|
| `POST` | `/api/v1/auth/register` | Register user baru |
| `POST` | `/api/v1/auth/login` | Login → token |
| `POST` | `/api/v1/auth/logout` | Logout → revoke token |
| `GET` | `/api/v1/auth/user` | Get current user |

### User Endpoints (Auth Required)

| Method | Endpoint | Deskripsi |
|---|---|---|
| `GET` | `/api/v1/bookmarks` | Daftar bookmark user |
| `POST` | `/api/v1/bookmarks` | Tambah bookmark |
| `DELETE` | `/api/v1/bookmarks/{id}` | Hapus bookmark |

### Admin Endpoints (Admin Role)

| Method | Endpoint | Deskripsi |
|---|---|---|
| `POST` | `/api/v1/admin/songs` | Tambah lagu baru |
| `PUT` | `/api/v1/admin/songs/{id}` | Edit lagu |
| `DELETE` | `/api/v1/admin/songs/{id}` | Hapus lagu |
| `POST` | `/api/v1/admin/categories` | Tambah kategori |
| `PUT` | `/api/v1/admin/categories/{id}` | Edit kategori |
| `POST` | `/api/v1/admin/songs/{id}/audio` | Upload audio |

---

## 7. Frontend — Vue.js 3 SPA + PWA

### Halaman & Routes

| View | Route | Fitur |
|---|---|---|
| **Home** | `/` | Hero, search, kategori grid, lagu populer |
| **Daftar Lagu** | `/songs` | List + filter + pagination |
| **Detail Lagu** | `/songs/:number` | Lirik, audio, prev/next, bookmark |
| **Kategori** | `/categories/:slug` | Header + lagu dalam kategori |
| **Pencarian** | `/search?q=` | Results + highlight |
| **Presentasi** | `/present/:number` | Fullscreen lirik untuk proyektor |
| **Bookmark** | `/bookmarks` | Daftar lagu tersimpan (auth) |
| **Login** | `/login` | Form login |
| **Register** | `/register` | Form register |
| **Admin** | `/admin/songs` | CRUD lagu (admin only) |
| **Admin Edit** | `/admin/songs/:id/edit` | Form edit lagu + upload audio |

### Mode Presentasi (Proyektor)

- Fullscreen mode (F11 / button)
- Font besar, kontras tinggi (putih di atas hitam/biru tua)
- Navigasi per bait (keyboard arrow / tap)
- Nomor lagu & judul di header
- Auto-hide UI controls setelah 3 detik
- Shortcut keyboard: `←` `→` navigasi bait, `Esc` keluar

### PWA Features

- **Installable**: Add to Home Screen di Android & iOS
- **Offline**: Cache halaman yang sudah dikunjungi via Service Worker
- **App icon**: Icon khusus Lagu Sion
- **Manifest**: `name`, `short_name`, `theme_color`, `background_color`
- **Strategy**: NetworkFirst untuk API, CacheFirst untuk assets

### Desain Visual

- **Palette**: Deep navy `#0A1628` → Royal blue `#1E40AF` → Gold `#F59E0B` → White `#F8FAFC`
- **Typography**: Inter (body) + Playfair Display (headings)
- **Style**: Glassmorphism, gradients, micro-animations
- **Theme**: Dark mode default (nuansa ibadah)
- **Responsive**: Mobile-first

---

## 8. Struktur Direktori Proyek

```
lagu-sion/
├── backend/                              # Laravel 11
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── SongController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   ├── SearchController.php
│   │   │   │   ├── BookmarkController.php
│   │   │   │   ├── StatsController.php
│   │   │   │   └── Admin/
│   │   │   │       ├── SongController.php
│   │   │   │       └── CategoryController.php
│   │   │   ├── Middleware/
│   │   │   │   └── EnsureIsAdmin.php
│   │   │   └── Resources/
│   │   │       ├── SongResource.php
│   │   │       ├── SongCollection.php
│   │   │       ├── CategoryResource.php
│   │   │       └── BookmarkResource.php
│   │   └── Models/
│   │       ├── User.php
│   │       ├── Song.php
│   │       ├── Category.php
│   │       └── Bookmark.php
│   ├── database/
│   │   ├── migrations/
│   │   │   ├── create_users_table.php
│   │   │   ├── create_categories_table.php
│   │   │   ├── create_songs_table.php
│   │   │   └── create_bookmarks_table.php
│   │   └── seeders/
│   │       ├── DatabaseSeeder.php
│   │       ├── AdminSeeder.php
│   │       ├── CategorySeeder.php
│   │       └── SongSeeder.php
│   ├── routes/
│   │   └── api.php
│   ├── storage/app/public/audio/         # Audio files
│   ├── Dockerfile
│   ├── docker-entrypoint.sh
│   └── .env.example
│
├── frontend/                             # Vue.js 3 + Vite + PWA
│   ├── public/
│   │   ├── favicon.ico
│   │   ├── icon-192x192.png
│   │   └── icon-512x512.png
│   ├── src/
│   │   ├── App.vue
│   │   ├── main.js
│   │   ├── router/index.js
│   │   ├── stores/
│   │   │   ├── authStore.js
│   │   │   ├── songStore.js
│   │   │   └── bookmarkStore.js
│   │   ├── views/
│   │   │   ├── HomeView.vue
│   │   │   ├── SongsView.vue
│   │   │   ├── SongDetailView.vue
│   │   │   ├── CategoryView.vue
│   │   │   ├── SearchView.vue
│   │   │   ├── PresentView.vue           # Mode presentasi
│   │   │   ├── BookmarksView.vue
│   │   │   ├── LoginView.vue
│   │   │   ├── RegisterView.vue
│   │   │   └── admin/
│   │   │       ├── DashboardView.vue
│   │   │       ├── SongsManageView.vue
│   │   │       └── SongEditView.vue
│   │   ├── components/
│   │   │   ├── layout/
│   │   │   │   ├── AppHeader.vue
│   │   │   │   ├── AppFooter.vue
│   │   │   │   └── AppSidebar.vue
│   │   │   ├── song/
│   │   │   │   ├── SongCard.vue
│   │   │   │   ├── LyricDisplay.vue
│   │   │   │   ├── SongNavigation.vue
│   │   │   │   └── AudioPlayer.vue
│   │   │   ├── CategoryCard.vue
│   │   │   ├── SearchBar.vue
│   │   │   ├── PaginationBar.vue
│   │   │   └── BookmarkButton.vue
│   │   ├── composables/
│   │   │   ├── useApi.js
│   │   │   ├── useAuth.js
│   │   │   └── usePresentation.js
│   │   └── assets/
│   │       └── styles/
│   │           ├── main.css
│   │           ├── variables.css
│   │           ├── animations.css
│   │           └── presentation.css      # Styles mode presentasi
│   ├── index.html
│   ├── vite.config.js
│   └── package.json
│
├── docker/
│   └── nginx/
│       └── default.conf
│
├── docker-compose.yml                    # Production (Docker)
├── docker-compose.dev.yml                # Development (local)
├── Makefile
├── .env.example
└── README.md
```

---

## 9. Docker Configuration

### Production: `docker-compose.yml`

```yaml
services:
  app:
    build: ./backend
    volumes:
      - ./backend:/var/www/html
      - audio_storage:/var/www/html/storage/app/public/audio
    depends_on: [postgres, redis]
    environment:
      APP_ENV: production
      DB_CONNECTION: pgsql
      DB_HOST: postgres
      DB_DATABASE: lagu_sion
      DB_USERNAME: lagu_sion
      DB_PASSWORD: secret
      CACHE_DRIVER: redis
      REDIS_HOST: redis

  nginx:
    image: nginx:alpine
    ports: ["80:80"]
    volumes:
      - ./frontend/dist:/usr/share/nginx/html
      - ./docker/nginx/default.conf:/etc/nginx/conf.d/default.conf
      - audio_storage:/var/www/html/storage/app/public/audio:ro
    depends_on: [app]

  postgres:
    image: postgres:16-alpine
    environment:
      POSTGRES_DB: lagu_sion
      POSTGRES_USER: lagu_sion
      POSTGRES_PASSWORD: secret
    volumes:
      - pgdata:/var/lib/postgresql/data
    ports: ["5432:5432"]

  redis:
    image: redis:7-alpine
    ports: ["6379:6379"]

volumes:
  pgdata:
  audio_storage:
```

### Development: `docker-compose.dev.yml`

```yaml
# Extends docker-compose.yml with hot-reload
services:
  app:
    environment:
      APP_ENV: local
      APP_DEBUG: "true"
    command: php artisan serve --host=0.0.0.0 --port=8000
    ports: ["8000:8000"]

  frontend-dev:
    image: node:20-alpine
    working_dir: /app
    volumes:
      - ./frontend:/app
    ports: ["5173:5173"]
    command: sh -c "npm install && npm run dev -- --host"

  postgres:
    ports: ["5432:5432"]
```

### Makefile Shortcuts

```makefile
up:             docker-compose up -d
down:           docker-compose down
dev:            docker-compose -f docker-compose.yml -f docker-compose.dev.yml up
seed:           docker exec app php artisan db:seed
migrate:        docker exec app php artisan migrate
fresh:          docker exec app php artisan migrate:fresh --seed
logs:           docker-compose logs -f
build-frontend: cd frontend && npm run build
```

---

## 10. Proposed Changes

### Backend Component — Laravel 11

#### [NEW] Backend Laravel Project
- `composer create-project laravel/laravel backend` 
- Install: `laravel/sanctum`, `php extensions for pgsql`

#### [NEW] [api.php](file:///c:/Users/PT.CTI/Downloads/backend/lagu-sion/backend/routes/api.php)
- Public routes: songs, categories, search, stats
- Auth routes: login, register, logout, user
- User routes: bookmarks CRUD (sanctum middleware)
- Admin routes: songs CRUD, category CRUD (admin middleware)

#### [NEW] Models & Migrations
- `User.php` — with `role` enum (admin/user)
- `Category.php` — with slug, icon, sort_order
- `Song.php` — with number, title, lyrics, search_vector, audio_url
- `Bookmark.php` — user_id + song_id + notes

#### [NEW] Controllers
- `AuthController` — register, login, logout, user
- `SongController` — index, show, random
- `CategoryController` — index, show
- `SearchController` — full-text search via PostgreSQL tsvector
- `BookmarkController` — CRUD per user
- `StatsController` — counts
- `Admin\SongController` — full CRUD + audio upload
- `Admin\CategoryController` — CRUD

#### [NEW] Seeders
- `AdminSeeder` — admin user (admin@lagusion.com / password)
- `CategorySeeder` — 15 kategori
- `SongSeeder` — 30 sample lagu dengan lirik

#### [NEW] Middleware
- `EnsureIsAdmin` — check user role === 'admin'

---

### Frontend Component — Vue.js 3 + PWA

#### [NEW] Vue.js Project
- `npm create vite@latest frontend -- --template vue`
- Install: `vue-router`, `pinia`, `@vueuse/core`, `vite-plugin-pwa`

#### [NEW] PWA Configuration
- `vite.config.js` — VitePWA plugin config
- `manifest.webmanifest` — app metadata, icons
- Service Worker — cache strategy

#### [NEW] Views (11 views)
- Home, Songs, SongDetail, Category, Search
- Present (presentasi mode)
- Bookmarks, Login, Register
- Admin Dashboard, Admin SongEdit

#### [NEW] Components (12+ components)
- Layout: Header, Footer, Sidebar
- Song: SongCard, LyricDisplay, SongNavigation, AudioPlayer
- Shared: SearchBar, CategoryCard, PaginationBar, BookmarkButton

#### [NEW] Stores (Pinia)
- `authStore` — login/logout state, token management
- `songStore` — songs data, current song, search results
- `bookmarkStore` — user bookmarks

#### [NEW] Styles (CSS Design System)
- `variables.css` — color palette, typography, spacing
- `main.css` — global styles, glassmorphism, cards
- `animations.css` — micro-animations, transitions
- `presentation.css` — fullscreen presentation mode

---

### Docker & Config

#### [NEW] [docker-compose.yml](file:///c:/Users/PT.CTI/Downloads/backend/lagu-sion/docker-compose.yml)
- 4 services: app, nginx, postgres, redis

#### [NEW] [docker-compose.dev.yml](file:///c:/Users/PT.CTI/Downloads/backend/lagu-sion/docker-compose.dev.yml)
- Dev overrides: hot-reload, artisan serve, vite dev server

#### [NEW] [Dockerfile](file:///c:/Users/PT.CTI/Downloads/backend/lagu-sion/backend/Dockerfile)
- PHP 8.3 FPM + pgsql + composer

#### [NEW] [docker-entrypoint.sh](file:///c:/Users/PT.CTI/Downloads/backend/lagu-sion/backend/docker-entrypoint.sh)
- Wait for PostgreSQL → migrate → seed → cache config

#### [NEW] [nginx/default.conf](file:///c:/Users/PT.CTI/Downloads/backend/lagu-sion/docker/nginx/default.conf)
- Serve Vue SPA + proxy /api to PHP-FPM

#### [NEW] [Makefile](file:///c:/Users/PT.CTI/Downloads/backend/lagu-sion/Makefile)
- Shortcuts: up, down, dev, seed, migrate, build-frontend

---

## 11. User Review Required

> [!IMPORTANT]
> ### Konfirmasi Sebelum Implementasi
> 1. **Tech stack final** sudah dikunci: Laravel 11 + Vue.js 3 + PostgreSQL + Redis + Docker
> 2. **Fitur lengkap**: PWA, Presentasi Mode, Bookmark, Audio, Admin CRUD, Auth
> 3. **Sample data**: 30 lagu awal, sisanya via admin panel
> 4. **Dual mode**: Docker production + Docker dev (hot-reload)

> [!WARNING]
> ### Catatan Penting
> - Lirik lagu Lagu Sion adalah milik GMAHK. Gunakan untuk keperluan internal gereja.
> - Audio files harus disediakan sendiri (MP3/OGG). Seed data tidak menyertakan audio.

---

## 12. Verification Plan

### Automated Tests
1. `docker-compose up -d` — 4 containers running
2. `docker exec app php artisan migrate:fresh --seed` — DB terisi
3. `curl http://localhost/api/v1/songs` — JSON response OK
4. `curl http://localhost/api/v1/search?q=kasih` — Search works
5. `curl http://localhost/api/v1/categories` — 15 categories
6. Browser: `http://localhost` — Vue SPA loads, PWA installable

### Manual Verification
- Login as admin → CRUD songs works
- Register user → bookmark songs works
- Open `/present/1` → fullscreen presentation mode
- Install PWA on mobile → app icon on home screen
- Test offline: cached pages load without network
- Responsive: test on mobile/tablet/desktop viewports
- `docker-compose down && docker-compose up` — data persists
