# Requirements & System Checklist

This file lists exact versions and tools needed to run the multi-site cart project locally.

## Minimum supported versions
- PHP: 8.1 or later
- Composer: 2.x
- Node.js: 18.x or later (LTS recommended)
- npm: 9.x or later (comes with Node.js)
- Git: latest stable
- npx / nuxi: nuxi is included via `npx nuxi` or installed as devDependency

## PHP extensions (typical Laravel requirements)
- OpenSSL
- PDO
- Mbstring
- Tokenizer
- XML
- Ctype
- JSON
- Fileinfo
- BCMath (recommended)

## Recommended global tools (optional)
- gh GitHub CLI (optional for creating repos)
- pnpm or yarn (optional package managers)

## Ports used by the app (local dev)
- Backend: http://localhost:8000
- Frontend: http://localhost:3000

## Install links
- PHP: https://www.php.net/downloads
- Composer: https://getcomposer.org/download/
- Node.js (LTS): https://nodejs.org/
- Git: https://git-scm.com/downloads
- Nuxt CLI: no global install necessary — use `npx nuxi init` or `npm i -D nuxt` inside the project.

## Quick validation commands
```
php -v
composer -V
node -v
npm -v
git --version
```

## Notes
- If running into CORS or session cookie problems, prefer the frontend cart (localStorage) approach included in this project.
- For deployment, use a modern PHP host that supports PHP 8.1+, or containerize using Docker.
