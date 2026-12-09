# Розробка та середовище

## Залежності

[`../../../composer.json`](../../../composer.json) вимагає PHP `^8.2`, Laravel `^12`, Laravel UI та AdminLTE; [`../../../composer.lock`](../../../composer.lock) фіксує Laravel `v12.46.0`, PHPUnit `11.5.46`. [`../../../package.json`](../../../package.json) використовує Vite 7, Laravel Vite plugin, Tailwind CSS 4, Bootstrap і Sass. Для Vite у [`../../../package-lock.json`](../../../package-lock.json) потрібен Node `^20.19.0` або `>=22.12.0`. Команди нижче описують наявні скрипти, а не підтверджують їх виконання в поточному середовищі.

## Локальний запуск

За погодженням і після налаштування безпечного локального середовища:

```bash
composer run setup
composer run dev
```

`setup` встановлює Composer-залежності, за відсутності копіює `../../../.env.example` у `.env`, генерує ключ, запускає міграції, `npm install` та build. Він змінює середовище і базу: не запускайте без дозволу та перевірки цільової БД. `dev` паралельно запускає HTTP-сервер, queue worker, Pail і Vite. Окремо доступні `npm ci`, `npm run dev`, `npm run build`; визначення — у `composer.json`, `package.json` і [`vite.config.js`](../../../vite.config.js). Не записуйте секрети в документацію.

## Docker

[`../../../docker-compose.yml`](../../../docker-compose.yml) визначає PHP-FPM, MySQL 8.0, Redis, Mailpit і Node; [`../../../docker-compose.override.yml`](../../../docker-compose.override.yml) додає Nginx і Vite. За стандартного завантаження обох файлів:

```bash
docker compose up -d --build
docker compose ps
```

Локальні порти: web `8080`, Vite `5173`, Mailpit UI `8025`, MySQL `33060`, Redis `63790`. Compose не встановлює PHP-залежності, не генерує ключ і не запускає міграції автоматично. Налаштуйте з'єднання Laravel окремо: змінні контейнера MySQL самі не налаштовують Laravel; стандартний драйвер у `../../../config/database.php` — SQLite. `depends_on` не гарантує готовність БД. Відповідні команди `artisan`, зокрема `php artisan migrate`, виконувати лише з дозволом після перевірки цільового середовища. Production Nginx-конфіг не підключений стандартним override.

## Перевірки

Тестові команди й обмеження — у [TESTING](TESTING.md). Перед запуском quality tools перевіряйте фактичні скрипти та доступні залежності; окремого узгодженого quality pipeline у наведених скриптах не встановлено. Не встановлюйте нові залежності без погодження.
