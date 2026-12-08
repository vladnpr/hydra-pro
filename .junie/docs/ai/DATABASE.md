# База даних

## Фактична модель

Схему визначають timestamped Laravel-міграції у [`../../../database/migrations`](../../../database/migrations); конфігурація з'єднань — у [`../../../config/database.php`](../../../config/database.php). Основні сутності: позиції, бойові зміни, екіпажі, дрони, боєприпаси й FPV-польоти; зв'язки зміни з дронами та боєприпасами зберігають кількість у pivot. Recon, Vampire, UGV та Air Defence мають окремі таблиці операцій і частково власні pivot. Приклади: [`create_combat_shifts_table`](../../../database/migrations/2026_01_20_191000_create_combat_shifts_table.php), [`create_recon_flights_table`](../../../database/migrations/2026_03_13_125830_create_recon_flights_table.php), [`create_air_defence_flights_table`](../../../database/migrations/2026_03_23_171200_create_air_defence_flights_table.php).

Eloquent-моделі описують relationships. Деякі зміни, польоти й дрони використовують `SoftDeletes`; окремі історичні зв'язки застосовують `withTrashed()`, наприклад [`CombatShiftFlight`](../../../app/Models/CombatShiftFlight.php). Політика FK відрізняється між сутностями; перевіряйте всі наступні міграції, а не тільки початкову. Фізичне видалення та soft delete мають різні наслідки.

Дані читаються й змінюються через моделі, Eloquent repositories та звітні Query Builder repositories; не всі запити автоматично отримують Eloquent global scopes. `CombatShiftFlight` підтримує залишки через `created`, `updating`, `deleted` model events. Масові `update`/`delete` не викликають ці події для кожної моделі. `CombatShiftsAdminService` використовує `DB::transaction` для створення зміни; атомарність інших потоків потрібно перевіряти на рівні повного call chain.

## Правила змін

Створюйте нові міграції замість переписування вже застосованої історії; перевіряйте `up` і `down`, FK, індекси, nullable, зв'язки та сумісність з наявними записами. Для багатокрокових змін визначайте транзакційну межу; для звітів явно перевіряйте soft-deleted записи, nullable joins і правила агрегування. Не запускайте міграції чи seeders на непогодженому середовищі. Конкретні виявлені суперечності — у [KNOWN_ISSUES](KNOWN_ISSUES.md).
