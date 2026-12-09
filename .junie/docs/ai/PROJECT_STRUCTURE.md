# Структура проєкту

## Backend та інфраструктура

| Шлях | Призначення |
| --- | --- |
| [`../../../app`](../../../app) | Контролери, FormRequest, сервіси, репозиторії, моделі, DTO, collections, enums і provider. |
| [`../../../routes`](../../../routes) | HTTP-маршрути в `web.php`, консольні маршрути. |
| [`../../../bootstrap`](../../../bootstrap) | Створення Laravel application та реєстрація маршрутів. |
| [`../../../config`](../../../config) | Конфігурація Laravel і пакетів; секрети мають залишатися поза документацією. |
| [`../../../database`](../../../database) | Міграції, фабрики та seeders; див. [DATABASE](DATABASE.md). |
| [`../../../tests`](../../../tests) | Feature- та Unit-тести; див. [TESTING](TESTING.md). |
| [`../../../docker`](../../../docker) і Compose-файли в корені | PHP-образ, Nginx-конфігурації та локальні сервіси; див. [DEVELOPMENT](DEVELOPMENT.md). |
| [`../../../storage`](../../../storage) | Runtime-файли Laravel; не вважайте їх вихідним кодом. |
| `../../../vendor`, `node_modules/` | Встановлені залежності, не редагувати вручну. |

## Frontend

[`../../../resources/views`](../../../resources/views) містить Blade-шаблони, розподілені між `admin/`, `recon/`, `ugv/`, `vampire/`, `auth/`, `layouts/`; Air Defence — у `admin/air_defence/`. Більшість адмінських сторінок наслідують `adminlte::page`, наприклад [`dashboard.blade.php`](../../../resources/views/admin/dashboard.blade.php). Окремий [`layouts/app.blade.php`](../../../resources/views/layouts/app.blade.php) використовує Bootstrap navbar і Vite. Є локальні CSS/JS у Blade та inline-стилі.

Vite підключає [`../../../resources/sass/app.scss`](../../../resources/sass/app.scss) і [`../../../resources/js/app.js`](../../../resources/js/app.js); JS bootstrap підключає Bootstrap та Axios. Окремий [`../../../resources/css/app.css`](../../../resources/css/app.css) містить Tailwind directives для welcome view. [`../../../public`](../../../public) містить точку входу й статичні assets, зокрема `../../../public/vendor` та [`dark-mode-handler.js`](../../../public/js/dark-mode-handler.js). [`lang/vendor/adminlte/`](../../../lang/vendor/adminlte/) містить переклади пакета; прикладні шаблони часто містять українські рядки безпосередньо.
