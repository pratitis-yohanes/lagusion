# Lagu Sion Digital — Makefile

.PHONY: up down dev seed migrate fresh logs build-frontend install

# ─── Docker Production ──────────────────────────
up:
	docker-compose up -d

down:
	docker-compose down

logs:
	docker-compose logs -f

# ─── Docker Development ─────────────────────────
dev:
	docker-compose -f docker-compose.yml -f docker-compose.dev.yml up

# ─── Laravel Commands (via Docker) ──────────────
seed:
	docker exec lagu-sion-app php artisan db:seed

migrate:
	docker exec lagu-sion-app php artisan migrate

fresh:
	docker exec lagu-sion-app php artisan migrate:fresh --seed

# ─── Frontend ───────────────────────────────────
install:
	cd frontend && npm install

build-frontend:
	cd frontend && npm run build

# ─── Local Development (without Docker) ────────
local-backend:
	cd backend && php artisan serve

local-frontend:
	cd frontend && npm run dev
