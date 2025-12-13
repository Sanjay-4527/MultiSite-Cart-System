# Multi-Site Cart — README

## Project overview

This repository contains a small full-stack demo application called **Multi-Site Cart**.
It includes:
- `backend/` — Laravel (PHP) backend that serves product APIs (no database required).
- `frontend/` — Nuxt 3 + Nuxt UI frontend with pages: Home, Site1, Site2, Cart Center.
- The frontend uses a shared cart stored in Nuxt state + `localStorage` (no SQL required).

This README explains how to set up both parts locally and how to push the project to GitHub.

---

## Contents of this README
1. Prerequisites (system requirements) — see `REQUIREMENTS.md` for a concise list
2. Backend (Laravel) setup
3. Frontend (Nuxt) setup
4. Running the app locally
5. Environment variables & configuration notes
6. Troubleshooting
7. Project structure & files to commit
8. License & next steps

---

## 1. Prerequisites (summary)
See `REQUIREMENTS.md` for exact versions and installation links. In short:

- PHP 8.1 or later, Composer
- Node.js 18+ and npm (or pnpm/yarn), nuxi (Nuxt CLI)
- Git
- A code editor (VS Code recommended)

---

## 2. Backend (Laravel) setup

This project expects a standard Laravel project in the `backend/` folder. If you don't yet have the Laravel skeleton, create one and copy the supplied files into it.

### Create a fresh Laravel project (if needed)
```
# from repo root
composer create-project laravel/laravel backend
```

### Copy provided backend files
Copy the files from `backend/` in this repo into the Laravel project paths. Important files you should have in the Laravel project:
- `routes/api.php` (contains product routes and optional cart routes)
- `app/Http/Controllers/ProductController.php`
- `app/Http/Controllers/CartController.php` (optional if you use frontend-only cart)
- `config/cors.php` (update allowed_origins to include `http://localhost:3000`)
- `bootstrap/app.php` (only needed if bootstrap routing hasn't been configured to load `api.php` — caution when editing)

> If you followed the starter template created by the setup scripts, the files will already be in `backend/` and you can skip manual copying.

### Install PHP dependencies
```
cd backend
composer install
```
### Generate APP_KEY
```
php artisan key:generate
```
### Important: Session & CORS
- Ensure `config/cors.php` allows the frontend origin: `http://localhost:3000` and `supports_credentials` is `true` if you rely on server-side sessions.
- For local development we recommend using frontend state/localStorage for cart persistence to avoid cookie cross-origin issues; the backend remains the product API provider.

---

## 3. Frontend (Nuxt 3) setup

The frontend expects a Nuxt 3 project in `frontend/`.

### Create project (if missing)
```
npx nuxi init frontend
cd frontend
npm install
npm install -D @nuxt/ui
```

### Copy provided frontend files
Files to be present in the Nuxt project:
- `nuxt.config.ts` (sets API base to backend)
- `package.json` (scripts: dev/build/preview)
- `layouts/default.vue`
- `composables/useApi.ts`
- `composables/useCart.ts`
- `pages/index.vue`, `pages/site1.vue`, `pages/site2.vue`, `pages/cart-center.vue`

### Install dependencies and prepare
```
npm install
npx nuxi prepare
```

---

## 4. Running the app locally

Start backend (Laravel):
```
cd backend
php artisan serve --host=localhost --port=8000
# Backend API base: http://localhost:8000/api
```

Start frontend (Nuxt):
```
cd frontend
npm run dev
# Frontend: http://localhost:3000
```

Visit these pages:
- Home: http://localhost:3000/
- Site 1: http://localhost:3000/site1
- Site 2: http://localhost:3000/site2
- Cart Center: http://localhost:3000/cart-center

---

## 5. Environment variables & configuration notes

Backend (.env):
- APP_URL=http://localhost:8000
- SESSION_DRIVER=file (default) — sessions used only if you use server-side cart storage
- No database settings are required for this demo if you use the frontend cart

Frontend (.env or runtime config in nuxt.config.ts):
- public.apiBase is set to http://localhost:8000/api in nuxt.config.ts by default
- If you change backend host/port, update nuxt.config.ts accordingly

CORS (important):
- backend/config/cors.php should include 'allowed_origins' => ['http://localhost:3000'] and 'supports_credentials' => true only if you rely on server sessions/cookies. For frontend-only cart you can keep CORS permissive for development.

---

## 6. Troubleshooting

- 404 at /api/products/site1:
  - Ensure Laravel server is running and route is registered. Run php artisan route:list.
  - Check routes/api.php and bootstrap/app.php (Laravel 11) to ensure api.php is loaded by the app.

- Cart items don't persist between pages:
  - If you used server-side sessions, cross-origin cookies may be blocked. Use 'localhost' for both frontend and backend (not '127.0.0.1') and ensure 'credentials: include' on fetch requests.
  - The recommended approach: use the supplied useCart composable which persists the cart to localStorage.

- Nuxt defineNuxtConfig/TypeScript errors in VS Code:
  - Ensure nuxt.config.ts has import { defineNuxtConfig } from 'nuxt/config'.
  - Run npx nuxi prepare and restart the TS server in VS Code.

- Missing dev script error:
  - Ensure frontend package.json contains the "dev": "nuxt dev" script and run npm install again.

---

## 7. Project structure & files to commit (suggested)

Top-level repo layout we recommend to push to GitHub:
```
multi-site-cart/
  backend/                 # Laravel project (created by composer create-project)
  frontend/                # Nuxt project (created by nuxi init)
  README.md                # This file
  REQUIREMENTS.md          # System requirements and quick install commands
  .gitignore
  scripts/                 # Optional helper scripts (setup/copy)
```

### What to include in Git
- Include only source files, not vendor/, node_modules/, .env or other local artifacts.
- Use .gitignore to exclude vendor/, node_modules/, and sensitive files.

---

## 8. License & next steps

You can add an open-source license (MIT) or keep the repo private. If you'd like, I can produce a MIT LICENSE file and a polished README for your portfolio.
