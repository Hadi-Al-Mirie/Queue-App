# Queue App — Laravel 12

Authentication + Email Verify + 2-Step Code + Posts + **Realtime Messenger (Reverb)**

A simple but complete Laravel 12 app with:

-   Register / Login / Email verification
-   **Two-step login** (6-digit code sent by email)
-   CRUD posts for authenticated & verified users
-   **Realtime** 1-to-1 & group messaging (read receipts ✓/✓✓, presence, in-app toasts)
-   Laravel **Reverb** + **Echo** + **Axios** + Blade UI

---

## Requirements

-   **PHP** 8.2+ (extensions: `bcmath`, `ctype`, `fileinfo`, `json`, `mbstring`, `openssl`, `pdo`, `tokenizer`, `xml`)
-   **Composer** 2.x
-   **Node.js** 18+ (LTS) and **npm**
-   **Database:** MySQL/MariaDB or PostgreSQL
-   **Redis** (optional; you can use the Database queue)
-   Free port for Reverb WebSocket server (default **8080**)

---

## TL;DR (Quick Start)

```bash
git clone <your-repo-url> queue-app
cd queue-app

cp .env.example .env
composer install
php artisan key:generate

# Database + queue tables
php artisan migrate
php artisan queue:table
php artisan migrate

# Reverb (WebSockets)
composer require laravel/reverb
php artisan reverb:install

# Frontend
npm install
npm run dev

# Run
php artisan serve
php artisan reverb:start
php artisan queue:work
```

# Then

copy .env.example .env
and fill all configerations.
