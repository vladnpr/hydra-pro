# Тестування

## Поточний стан

[`../../../phpunit.xml`](../../../phpunit.xml) визначає `Unit` і `Feature`, `APP_ENV=testing`, SQLite `:memory:` та array-драйвери cache, mail, queue і session. У [`../../../tests/Feature/DashboardFilterTest.php`](../../../tests/Feature/DashboardFilterTest.php) перевіряються фільтри dashboard, у [`../../../tests/Feature/DutyReportShiftFlightsTest.php`](../../../tests/Feature/DutyReportShiftFlightsTest.php) — дані звіту; є також приклади feature та unit тестів. Один звітний тест створює SQLite-з'єднання з назвою `mysql`, тому це не перевірка поведінки справжнього MySQL.

За наявності залежностей і безпечного тестового середовища:

```bash
php artisan test
php artisan test tests/Feature/DashboardFilterTest.php
composer run test
```

`composer run test` спочатку очищує config cache. Тести з БД потребують PHP SQLite driver; [`../../../docker/php/Dockerfile`](../../../docker/php/Dockerfile) явно встановлює `pdo_mysql`, але не `pdo_sqlite`, тому наявність SQLite слід перевірити в конкретному runtime. PHPUnit-конфігурація — не гарантія безпеки будь-якої довільної тестової команди або зовнішнього сервісу.

## Нові тести

Орієнтуйтеся на сусідні тести й додавайте регресійні перевірки для помилок; для нових потоків покривайте успіх, валідацію, авторизацію та важливі граничні випадки. Для операцій із залишками перевіряйте model events, rollback і soft deletes; для звітів — nullable та фільтрацію видалених записів. SQLite не замінює перевірку специфіки MySQL. Запускайте найвужчий корисний набір і розширюйте його за ризиком; повідомляйте про невиконані перевірки.
