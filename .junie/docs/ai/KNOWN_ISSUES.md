# Відомі невідповідності та питання

Статичний аналіз; наведені наслідки варто підтверджувати регресійними тестами. Цей перелік не є дозволом на самостійне виправлення поза задачею.

## Підтверджені кодом невідповідності

- **Доступ до відео:** маршрут download у [`../../../routes/web.php`](../../../routes/web.php) не має `can:manage-combat`, а `access-combat` у [`AppServiceProvider`](../../../app/Providers/AppServiceProvider.php) повертає `true`. [`FpvFlightOperationsController`](../../../app/Http/Controllers/FPV/FpvFlightOperationsController.php) отримує запис за ID без перевірки належності до зміни. Доступний автентифікованому користувачу, який проходить зовнішні middleware; необхідну політику доступу слід уточнити.
- **Чужа зміна:** [`CombatShiftFlightStoreRequest`](../../../app/Http/Requests/CombatShiftFlightStoreRequest.php) перевіряє існування `combat_shift_id`, але не участь користувача; контролер створює виліт за цими даними. Model events змінюють залишки зазначеної зміни. Уточнити очікувану модель доступу.
- **Відео після soft delete:** контролер видаляє файл тільки при `isForceDeleting()`, але викликає звичайний `delete()` на моделі з `SoftDeletes`; файл залишається. Уточнити політику зберігання та відновлення.
- **Облік залишків:** [`EloquentCombatShiftRepository::syncFlights`](../../../app/Repositories/Eloquent/EloquentCombatShiftRepository.php) застосовує масові update/delete, що обходять model events [`CombatShiftFlight`](../../../app/Models/CombatShiftFlight.php); залишки можуть не оновитися.
- **Звіти FPV:** [`FPVShiftDataRepository`](../../../app/Repositories/FPVShiftDataRepository.php) використовує inner join боєприпасів, хоча [`ammunition_id` став nullable](../../../database/migrations/2026_03_24_145543_make_ammunition_id_and_detonation_nullable_in_combat_shift_flights_table.php); такі польоти випадають зі звіту. [`CombatShiftFlightsRepository`](../../../app/Repositories/CombatShiftFlightsRepository.php) читає таблицю напряму без фільтра `deleted_at`, тому включає soft-deleted польоти у відповідний звіт витрат.
- **Rollback індексів:** [`add_performance_indexes`](../../../database/migrations/2026_03_22_210000_add_performance_indexes.php) передає сформовані назви індексів як масиви в `dropIndex`; Laravel трактує масив як колонки, тому rollback може шукати іншу назву.
- **Подвійні джерела зв'язків:** `combat_shifts.user_id` співіснує з pivot користувачів; модель використовує pivot, тоді як [`CombatShiftsRepository`](../../../app/Repositories/CombatShiftsRepository.php) читає `cs.user_id`. У Recon залишилися `recon_ammunition_id` і pivot для боєприпасів; [`ReconFlight`](../../../app/Models/ReconFlight.php) використовує pivot-зв'язок. Джерело істини потребує рішення.
- **Air Defence:** таблиця польотів містить позицію, але не ID зміни; [`ADShiftDataRepository`](../../../app/Repositories/ADShiftDataRepository.php) визначає польоти часовим інтервалом, у коді є TODO. Однозначний зв'язок зі зміною на рівні схеми відсутній.
- **Інфраструктура:** Compose не чекає готовності MySQL через healthcheck, а тестам потрібен SQLite driver, явно не встановлений у PHP Dockerfile. [`../../../README.md`](../../../README.md) є загальним Laravel README, не проєктною інструкцією.

## Рекомендації та питання розробнику

- Узгодити політики доступу до чужих змін і відео, строки зберігання файлів після soft delete та очікувану поведінку відновлення.
- Визначити джерело істини для користувачів зміни та Recon-боєприпасів, правила прив'язки Air Defence до зміни й включення видалених або неповних польотів у звіти.
- Перевірити транзакційність повного call chain для `syncCrew`/`syncFlights`: самі методи виконують кілька запитів без локальної транзакції. Розглянути захист pivot від дублікатів і узгодити відмінні FK-правила фізичного видалення.
- Додати цільові регресійні тести й перевірити rollback на підтримуваних СУБД; погодити та задокументувати production deployment і контроль якості.
