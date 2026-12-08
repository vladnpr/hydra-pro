# Архітектура

## Фактичний стан

Це Laravel-моноліт із серверним рендерингом Blade: облік змін, польотів/заїздів, екіпажів і ресурсів та формування звітів. Функціональні напрямки: FPV, Recon, Vampire, UGV, Air Defence. Межі модулів простежуються у маршрутах, контролерах, моделях і views, але окремих незалежних пакетів немає.

Запит проходить через [`../../../bootstrap/app.php`](../../../bootstrap/app.php), [`../../../routes/web.php`](../../../routes/web.php), middleware (`auth`, `verified`, `can`), контролер, за потреби FormRequest, сервіс і/або репозиторій, Eloquent/Query Builder, після чого повертається Blade view, redirect або файл. Не всі контролери використовують однакову кількість шарів; прямий доступ до моделей також існує.

| Компонент | Фактична відповідальність |
| --- | --- |
| `../../../app/Http/Controllers` | HTTP-дії, відповіді, частина перевірок доступу й оркестрації. |
| `../../../app/Http/Requests` | Правила валідації; деякі `authorize()` повертають `true`, покладаючись на зовнішню авторизацію. |
| `../../../app/Services` | Операції та звітна логіка; [`CombatShiftsAdminService`](../../../app/Services/CombatShiftsAdminService.php) використовує репозиторії і транзакцію для створення зміни. |
| `../../../app/Repositories` | Як контракти з Eloquent-реалізаціями, так і конкретні репозиторії звітних SQL-запитів. |
| `../../../app/Models` | Eloquent-зв'язки і стан; [`CombatShiftFlight`](../../../app/Models/CombatShiftFlight.php) також змінює залишки через model events. |
| `../../../app/DTOs`, `app/Collections/`, `app/Enums/` | Типізовані структури, спеціалізовані колекції та переліки там, де вони вже застосовані. |
| `../../../app/Services/DutyReports/DutyReportsStrategy` | Варіанти формування даних звіту за типом підрозділу (Strategy). |

Constructor injection використовується в контролерах і сервісах; [`AppServiceProvider`](../../../app/Providers/AppServiceProvider.php) зв'язує repository interfaces з Eloquent-реалізаціями та визначає Gates. Контейнери Laravel також можуть створювати конкретні класи автоматично. Це не означає, що кожен доступ до даних проходить через interface.

`User` реалізує `MustVerifyEmail`, ролі представлені рядковим полем і helper-методами; реєстрація призначає `guest`. Маршрути та окремі контролери застосовують Gates. Валідація виконується FormRequest або `$request->validate()`; помилки доступу можуть повертатися через `abort(403)`, відсутні моделі — стандартними винятками Laravel. Власні централізовані callbacks винятків у `../../../bootstrap/app.php` не налаштовані.

У перевіреному `../../../app` не знайдено application Jobs, `ShouldQueue`/dispatch або явного використання cache facade. Це не вимикає інфраструктурні драйвери Laravel: dev-скрипт запускає queue worker. Model events — не те саме, що окремі application Events/Listeners; загального event-driven шару тут не встановлено. Обмеження й конкретні ризики див. у [KNOWN_ISSUES](KNOWN_ISSUES.md).
