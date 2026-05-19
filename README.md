# 🎵 Lagu Sion Digital — Edisi Lengkap GMAHK

Aplikasi web PWA untuk mengakses koleksi **525 lagu** dari buku himne resmi **Gereja Masehi Advent Hari Ketujuh**.

## Tech Stack
- **Backend**: Laravel 11 (PHP 8.3) + PostgreSQL 16 + Redis 7
- **Frontend**: Vue.js 3 + Vite + Pinia + PWA
- **Deploy**: Docker + Docker Compose

## Quick Start (Docker)

```bash
# Production
docker-compose up -d

# Development (hot-reload)
docker-compose -f docker-compose.yml -f docker-compose.dev.yml up
```

## Quick Start (Local)

```bash
# Backend
cd backend
composer install
cp .env.example .env  # Edit DB credentials
php artisan migrate --seed
php artisan serve

# Frontend (new terminal)
cd frontend
npm install
npm run dev
```

## Default Accounts
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@lagusion.com | password |
| User | user@lagusion.com | password |

## API Documentation

Base URL: `/api/v1`

### Public Endpoints
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /songs | List songs (paginated) |
| GET | /songs/{number} | Song detail |
| GET | /songs/random | Random song |
| GET | /categories | All categories |
| GET | /categories/{slug} | Category with songs |
| GET | /search?q=keyword | Full-text search |
| GET | /stats | App statistics |

### Auth Endpoints
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /auth/register | Register |
| POST | /auth/login | Login |
| POST | /auth/logout | Logout (auth required) |

### User Endpoints (Auth Required)
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | /bookmarks | List bookmarks |
| POST | /bookmarks | Add bookmark |
| DELETE | /bookmarks/{id} | Remove bookmark |

### Admin Endpoints (Admin Only)
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | /admin/songs | Create song |
| PUT | /admin/songs/{id} | Update song |
| DELETE | /admin/songs/{id} | Delete song |
| POST | /admin/songs/{id}/audio | Upload audio |

## Features
- 🔍 Full-text search (PostgreSQL tsvector)
- 📽️ Presentation mode (projector)
- 📱 PWA (installable on Android/iOS)
- 🔖 Bookmark / save favorites
- 🎵 Audio player
- 🔐 Admin panel (CRUD)
- 🐳 Docker deployment
