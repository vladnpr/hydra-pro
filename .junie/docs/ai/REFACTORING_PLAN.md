# План поступової стабілізації та рефакторингу

> Початковий історичний план: актуальні завдання, питання, статуси та залежності ведуться в Backlog Tasks. Наведені нижче статуси й залежності є знімком на момент створення.

## Статус і межі

- Це план майбутніх змін, не дозвіл на їх реалізацію чи виконання тестів, застосунку, seeders або міграцій. Факти про production, реальні дані, виконання тестів і застосовані міграції невідомі.
- `READY` означає лише визначений безпечний обсяг, а не дозвіл розробника. `BLOCKED` прив'язаний до конкретної відповіді, передумови чи дозволу.
- Перед будь-яким тестом/міграцією потрібні підтвердження ізоляції **всіх** connections і окремий дозвіл розробника. Не читати секрети чи реальні дані.
- `P0` — критичний ризик доступу/обліку; `P1` — високий; `P2` — помірний/рекомендаційний. Регресія й складність — попередні оцінки.

## Погоджений напрям і архітектурні межі

- Для FPV обрано локальну явну транзакційну операцію для запису польоту й залишків; усі write paths переводити поступово й усунути подвійне списання model events. Правила нестачі, видалення, відсутнього списку, повернення та restore лишаються відкритими й блокують реалізацію.
- Зберегти Laravel-моноліт, Blade, FormRequest, Gates, Eloquent, корисні repository contracts і report strategies. Не пропонувати повне переписування, механічне видалення CRUD-шарів або абстракції без доведеної потреби.
- Нові міграції — forward-зміни з репетицією на синтетичних даних і підтвердженим backup/restore. Не переписувати застосовану історію та не обіцяти відновлення вже втраченої інформації.

```mermaid
graph LR
A[HTTP і Gate] --> B[Локальна операція FPV]
B --> C[Політ і залишки в транзакції]
D[Звітні стратегії] --> E[Перевірені запити]
E --> C
```

## Реєстр аудиту `ARCH-001`–`ARCH-022`

**Д** — підтверджена кодом невідповідність; **Р** — умовний ризик, не інцидент; **Б** — рішення власника; **А** — рекомендація. Впевненість стосується статичного висновку, а не наявності наслідку в середовищі.

| ID | Оцінка / впевненість | Доказ, причина або спільний кластер |
| --- | --- | --- |
| `ARCH-001` | Д/Б, висока | `app/Http/Requests/CombatShiftFlightStoreRequest.php`, FPV/Vampire/UGV/Recon controllers мають різні checks; матриці record-level доступу немає. |
| `ARCH-002` | Д/Р/Б, висока для маршруту | `app/Providers/AppServiceProvider.php`, `routes/web.php`, `FpvFlightOperationsController.php`, `ReconFlightController.php`; storage visibility залежить від deployment. |
| `ARCH-003` | Д/Р, висока | `app/Http/Controllers/Vampire/VampireFlightController.php`, `app/Http/Controllers/Ugv/UgvRaceController.php` використовують `$request->all()` після validation; вплив залежить від права й model `fillable`. |
| `ARCH-004` | Д/Б, висока | `app/Models/CombatShiftFlight.php`, `app/Repositories/Eloquent/EloquentCombatShiftRepository.php`, `app/DTOs/UpdateCombatShiftDTO.php`, `app/Services/CombatShiftsAdminService.php`; events обійдені bulk write, `restored` відсутній. |
| `ARCH-005` | Д/Р/Б, висока/середня для гонки | `app/Services/CombatShiftsAdminService.php`, Recon/Vampire/UGV controllers перевіряють/змінюють stock несиметрично; конкуренцію не відтворювали. |
| `ARCH-006` | Д/Б, висока | `app/Http/Controllers/AirDefence/AirDefenceFlightsController.php`, `app/Http/Controllers/Recon/ReconFlightController.php`, Recon model/request; old/new result і enum/string не узгоджені. |
| `ARCH-007` | Д/Б, висока | `app/Repositories/ADShiftDataRepository.php`, `app/DTOs/CombatShiftDTO.php`, `app/Models/CombatShift.php`, `resources/views/admin/air_defence/combat_shifts/show.blade.php`; історичний backfill неоднозначний. |
| `ARCH-008` | Д/Б, висока | `FPVShiftDataRepository.php`, `CombatShiftFlightsRepository.php`, `UgvCombatShiftController.php`, `CombatShiftDTO.php`, Air Defence controller/request; nullable, soft-delete, field names і result values розходяться. |
| `ARCH-009` | Д/Б, висока | `app/Repositories/CombatShiftsRepository.php`, `app/Services/CombatShiftsAdminService.php`, `app/Models/CombatShift.php` та дві create/pivot migrations; author vs participants не визначено. |
| `ARCH-010` | Д/Р/Б, висока для схеми | `database/migrations/2026_01_20_191001_create_combat_shift_drone_table.php`, `database/migrations/2026_01_20_191002_create_combat_shift_ammunition_table.php`, join controllers; фактичні дані/правило невідомі. |
| `ARCH-011` | Д/Р/Б, висока для меж | `ReconFlightController.php`, `VampireFlightController.php`, `FpvFlightOperationsController.php` роблять file I/O неузгоджено з DB/soft-delete; retention/restore не визначені. |
| `ARCH-012` | Д/Р, висока для query, низька для впливу | `CombatShiftDTO.php`, `CombatShiftsAdminService.php`, `FPVReportStrategy.php`, report repositories; немає latency/load/`EXPLAIN` вимірів. |
| `ARCH-013` | Д/А, висока для зв'язку | `CombatShiftsAdminService.php`, `CombatShiftDTO.php`, `CombatShiftFlight.php` утворюють приховані I/O та цикл; це не обґрунтовує переписування. |
| `ARCH-014` | А, середня | `app/Services/DronesAdminService.php`, `app/Repositories/Eloquent/EloquentDroneRepository.php` делегують простий CRUD; це не підстава масово видаляти contracts. |
| `ARCH-015` | Д/Р/Б, висока | `app/Repositories/CombatShiftsRepository.php`, `ADShiftDataRepository.php`, `config/database.php`, `tests/Feature/DutyReportShiftFlightsTest.php`; deployment topology невідома. |
| `ARCH-016` | Д/Р, висока для прогалин | `phpunit.xml`, `tests/Feature/DutyReportShiftFlightsTest.php`, решта `tests/Feature`/`tests/Unit`; ізоляція connections не доведена й тести не запускались. |
| `ARCH-017` | Д/Р/Б, висока для коду | `database/migrations/2026_03_19_151500_create_vampire_flight_ammunition_table.php`, `2026_03_22_210000_add_performance_indexes.php`, `2026_03_24_145543_make_ammunition_id_and_detonation_nullable_in_combat_shift_flights_table.php`; історія/backup невідомі. |
| `ARCH-018` | Д/Б, висока | `routes/web.php`, `AirDefenceCombatShiftController.php`, `app/Http/Controllers/Reports/DutyReportController.php`, `FpvCombatShiftController.php`; клієнти та `reopen` не перевірені. |
| `ARCH-019` | Д/А, висока для дублювання | `resources/views/admin/combat_shifts/report.blade.php`, `resources/views/recon/combat_shifts/report.blade.php`, `admin/dashboard.blade.php`; runtime-дефект не доведений. |
| `ARCH-020` | Д/Б, висока | `app/Collections/BaseTypedCollection.php` викликає `get_class()` для `mixed` і неправильно повідомляє очікуваний тип; subclass contract невідомий. |
| `ARCH-021` | Р, середня | `app/Providers/AppServiceProvider.php` має `static` cache без user key; наслідок залежить від runtime і не відтворений. |
| `ARCH-022` | Д/Р, висока для документації | `README.md`, `composer.json`, `database/seeders/DatabaseSeeder.php`, `AirDefenceStatisticsSeeder.php`; фактичне виконання setup/seeders невідоме. |

### Спільні причини, незалежні роботи та додаткові перевірки

- Record-level authorization/whitelist: `001–003`; whitelist Vampire/UGV незалежний від матриці доступу, record access — ні.
- Облік і транзакційні межі: `004–006`, `010–011`, `013`; рішення й тести окремі для кожного напряму.
- Зв'язки/звітні контракти: `007–009`, `017`; рішення про Air Defence, авторство та історію блокують відповідні схему, backfill і звіт.
- Приховані I/O/lifetime/performance: `012–013`, `021`; вимірювання перед оптимізацією, витік між запитами не вважати доведеним.
- Ізоляція/операційна безпека: `015–017`, `022`; `TASK-001` — статична специфікація, не дозвіл на запуск.
- Незалежно після локальних перевірок можливі whitelist (`004–005`), route inventory (`021`), typed collection (`023`) та runbook (`033`). `ARCH-014/019` — необов'язкові.
- До реалізації додатково перевірити повний call chain і пізніші міграції; route clients; СУБД/SQL dialect; storage/runtime deployment; backup; відновлюваність міграцій; конкурентність, query count, `EXPLAIN` і навантаження — лише у дозволеному ізольованому середовищі.

## Картки робіт

Порядок фаз — пріоритет, не глобальний waterfall; локальні залежності нижче є обов'язковими. Для кожної перевірки вказано майбутню вимогу, не виконаний зараз тест. Статуси: `READY` — лише статична незалежна підготовка; решта на старті `BLOCKED` до відповідних рішень/дозволів.

### Phase 0 — Test Environment and Regression Protection

#### TASK-001 — Специфікація ізоляції тестового середовища
- **ARCH/P/status:** `016,015` / `P0` / `READY` (не дозвіл запускати). **Мета/межі/файли:** статично описати кожне default/named connection, синтетичні fixtures, fail-closed правила, заборонені середовища й дозволи; `phpunit.xml`, `config/database.php`, `tests/TestCase.php`, `.junie/docs/ai/TESTING.md`; підготувати `tests/TEST_ENVIRONMENT.md`, не виконувати команди.
- **Залежності:** немає. **Приймання/перевірки:** connection matrix, відповідальний і перевірка адреси/схеми до першого write, synthetic data та явний окремий дозвіл; лише static review.
- **Регресія/складність:** низька/низька. **Відкат:** повернути лише документ; дані не зачіпаються.

#### TASK-002 — Захищений runtime і з’єднання SQLite/MySQL
- **ARCH/P/status:** `015,016` / `P0` / `BLOCKED` до `TASK-001`, `Q-011/Q-012`, ізоляції всіх з’єднань і окремого дозволу. **Мета/межі/файли:** fail-closed test config та встановлення SQLite/реального ізольованого MySQL; `phpunit.xml`, `config/database.php`, `tests/TestCase.php`, `.env.testing` як контракт без читання секретів.
- **Залежності:** `TASK-001`, рішення `Q-011/Q-012`. **Приймання/перевірки:** небезпечна схема/host припиняє запуск до запису; MySQL-поведінка перевірена тільки у дозволеному середовищі.
- **Регресія/складність:** висока/середня. **Відкат:** повернути конфіг; тестові ресурси прибирати лише затвердженою процедурою.

#### TASK-003 — Characterization-тести критичних сценаріїв
- **ARCH/P/status:** `001,004–008,016` / `P0` / `BLOCKED` до `TASK-002`. **Мета/межі/файли:** малі позитивні/негативні тести доступу, обліку, переходів і звітів; `tests/Feature/*`, `tests/Unit/*`, наявні dashboard/report tests; тести не узаконюють дефект як норму.
- **Залежності:** `TASK-002`, ізольовані fixtures. **Приймання/перевірки:** кожен тест позначає characterization поточної поведінки, а не затверджує бізнес-правило; target assertions — лише після відповідного рішення власника; rollback/відмова покриті у дозволеному середовищі.
- **Регресія/складність:** середня/висока. **Відкат:** прибрати тільки додані tests/fixtures.

### Phase 1 — Security and Authorization

#### TASK-004 — Whitelist полів Vampire
- **ARCH/P/status:** `003` / `P1` / `BLOCKED` до `TASK-002`. **Мета/файли:** записувати лише validated поля й задавати `combat_shift_id`/`video_path` сервером; `app/Http/Controllers/Vampire/VampireFlightController.php`, відповідні Requests, `app/Models/VampireFlight.php`.
- **Залежності:** без рішення ролей. **Приймання/перевірки:** службові payload fields не змінюються; feature tests create/update та allow/deny field.
- **Регресія/складність:** середня/низька. **Відкат:** revert коду; без data migration.

#### TASK-005 — Whitelist полів UGV
- **ARCH/P/status:** `003` / `P1` / `BLOCKED` до `TASK-002`. **Мета/файли:** validated whitelist, без зміни ролей; `app/Http/Controllers/Ugv/UgvRaceController.php`, відповідні Requests, `app/Models/UgvRace.php`.
- **Залежності:** `TASK-002`, не матриця доступу. **Приймання/перевірки:** неперевірені ID/path не зберігаються; feature tests create/update та forged fields.
- **Регресія/складність:** середня/низька. **Відкат:** revert коду.

#### TASK-006 — Record-level доступ FPV
- **ARCH/P/status:** `001` / `P0` / `BLOCKED` до `TASK-003`, `Q-001`, дозволеного test runtime. **Мета/файли:** кожна CRUD дія перевіряє зміну/політ, не тільки role/exists; `CombatShiftFlightStoreRequest`, `FpvFlightOperationsController`, `FpvFlightsController`, Policy/Gates.
- **Залежності:** погоджена ролі×дія×тип×членство×status matrix. **Приймання/перевірки:** позитивні та чужі/закриті ID cases для всіх endpoints.
- **Регресія/складність:** висока/середня. **Відкат:** revert тільки після перевірки допустимих workflow.

#### TASK-007 — Record-level доступ Recon
- **ARCH/P/status:** `001` / `P0` / `BLOCKED` до `TASK-003`, `Q-001`. **Мета/файли:** перевіряти flight/drone/`combat_shift_id` при edit/finish/delete/stock actions; `app/Http/Controllers/Recon/ReconFlightController.php`, `ReconCombatShiftsController.php`, requests/policies.
- **Залежності:** `Q-001`; координувати `TASK-012`. **Приймання/перевірки:** інший тип/чужий ID/роль відхиляється за матрицею; feature matrix для дозволених і заборонених дій.
- **Регресія/складність:** висока/середня. **Відкат:** revert access checks після review workflow.

#### TASK-008 — Record-level доступ Vampire
- **ARCH/P/status:** `001` / `P0` / `BLOCKED` до `TASK-003`, `Q-001`. **Мета/файли:** вирівняти plan/flight authorization для всіх actions; `app/Http/Controllers/Vampire/VampireFlightController.php`, requests/policy/routes за потреби.
- **Залежності:** matrix; UGV винесено в `042`. **Приймання/перевірки:** ownership відповідає узгодженим правилам; Vampire feature matrix CRUD/foreign IDs.
- **Регресія/складність:** висока/середня. **Відкат:** revert після перевірки законних workflow.

#### TASK-009 — Download authorization/storage delivery
- **ARCH/P/status:** `002` / `P1` / `BLOCKED` до `Q-001/Q-002`, deployment inspection і `TASK-002`. **Мета/файли:** контролювати кожен download, не мігрувати storage без плану; `routes/web.php`, `AppServiceProvider`, `FpvFlightOperationsController`, storage config.
- **Залежності:** access/privacy policy. **Приймання/перевірки:** download відповідає матриці, direct URL не обходить погоджену політику; authorized/denied tests та static storage review.
- **Регресія/складність:** висока/середня. **Відкат:** відновлювати лише погоджений handler; file migration має окремий restore plan.

#### TASK-010 — Безпечні помилки й мінімальні чутливі логи
- **ARCH/P/status:** `002` / `P1` / `BLOCKED` до `Q-002`, `TASK-002`. **Мета/файли:** не повертати exception detail/зайвий payload; `ReconFlightController`, exception/logging points.
- **Залежності:** вимоги до діагностики. **Приймання/перевірки:** безпечна відповідь і корисний non-sensitive context; feature response/log-context tests на synthetic payload.
- **Регресія/складність:** середня/низька. **Відкат:** revert response/logging code.

#### TASK-042 — Record-level доступ UGV
- **ARCH/P/status:** `001` / `P0` / `BLOCKED` до `TASK-003`, `Q-001`. **Мета/файли:** окремо від Vampire авторизувати UGV plans/races; `UgvRaceController`, `UgvCombatShiftController`, requests/policy.
- **Залежності:** `TASK-005` — whitelist окремо. **Приймання/перевірки:** кожна дія відповідає матриці; UGV feature matrix positive/foreign/wrong-type IDs.
- **Регресія/складність:** висока/середня. **Відкат:** revert access changes після оцінки workflow.

### Phase 2 — Application Stabilization

#### TASK-011 — Явна транзакційна FPV-операція
- **ARCH/P/status:** `004,005,013` / `P0` / `BLOCKED` до `TASK-003`, `Q-004`, FPV частин `Q-005/Q-010`. **Мета/файли:** реалізувати локальну транзакційну операцію й перевести на неї `FpvFlightOperationsController` як перший write path; `CombatShiftFlight`, `FpvFlightOperationsController`, FPV operation/service.
- **Залежності:** погоджені missing-list/stock/delete/restore правила. **Подальші кроки:** `TASK-049` переведе bulk sync, `TASK-050` прибере дубльовані events після переходу callers. **Приймання/перевірки:** перший path має один транзакційний side effect, omitted≠empty за рішенням, rollback зберігає інваріант; create/update/shortage tests, concurrent MySQL тільки після дозволу.
- **Регресія/складність:** висока/висока. **Відкат:** code revert не виправляє баланс; потрібен окремий погоджений reconcile/forward fix.

#### TASK-049 — Перевести bulk sync FPV на явну операцію
- **ARCH/P/status:** `004,005,013` / `P0` / `BLOCKED` до `TASK-011`, `TASK-003`, `Q-004`, `Q-005`. **Мета/файли:** перевести `EloquentCombatShiftRepository::syncFlights` та його callers на погоджену локальну операцію; `EloquentCombatShiftRepository`, `CombatShiftsAdminService`, FPV DTO/request callers.
- **Залежності:** `TASK-011`, повний call-chain inventory. **Приймання/перевірки:** bulk update/delete не обходить inventory invariant; omitted/empty/rollback scenarios покриті tests.
- **Регресія/складність:** висока/висока. **Відкат:** повернення bulk path вимагає відновити узгоджений side effect та окремого balance reconcile.

#### TASK-050 — Усунути дубльоване FPV списання через events
- **ARCH/P/status:** `004,005,013` / `P0` / `BLOCKED` до `TASK-011`, `TASK-049`, усіх write-path tests і `Q-004/Q-005`. **Мета/файли:** після міграції callers прибрати/звузити `CombatShiftFlight` events, що повторюють явну операцію; `app/Models/CombatShiftFlight.php` і підтверджені callers.
- **Залежності:** всі FPV write paths інвентаризовані та переведені. **Приймання/перевірки:** один і лише один stock effect при create/update/delete/restore; regression matrix та fail/rollback tests.
- **Регресія/складність:** висока/середня. **Відкат:** revert events тільки разом із відповідними callers; balance repair — окреме погоджене завдання.

#### TASK-012 — Атомарна достатність Recon
- **ARCH/P/status:** `005` / `P0` / `BLOCKED` до `TASK-003`, `Q-005`. **Мета/файли:** атомарно перевірити залишок і запис; `ReconFlightController`, resource persistence.
- **Залежності:** нестача/return policy. **Приймання/перевірки:** shortage та concurrent update не лишають часткового запису; synthetic sufficient/insufficient/rollback tests.
- **Регресія/складність:** висока/висока. **Відкат:** revert code; дані лише погодженим reconcile.

#### TASK-013 — Атомарна достатність Vampire
- **ARCH/P/status:** `005` / `P0` / `BLOCKED` до `TASK-003`, `Q-005`, доступу Vampire. **Мета/файли:** атомарне обмеження ammunition; `VampireFlightController`, resource persistence.
- **Залежності:** правила нестачі, `TASK-004`, `TASK-008`, `TASK-002`. **Приймання/перевірки:** немає часткового польоту при помилці; synthetic достатньо/нестача/retry/rollback tests.
- **Регресія/складність:** висока/середня. **Відкат:** revert коду та окремий data reconcile за потреби.

#### TASK-014 — Атомарна достатність UGV
- **ARCH/P/status:** `005` / `P0` / `BLOCKED` до `TASK-003`, `Q-005`, `TASK-005/TASK-042`. **Мета/файли:** атомарна витрата для race; `UgvRaceController` і ресурсне persistence.
- **Залежності:** нестача policy, isolated MySQL. **Приймання/перевірки:** достатність і rollback в одній транзакції; synthetic concurrent/shortage tests після дозволу.
- **Регресія/складність:** висока/середня. **Відкат:** revert code; data reconcile окремо.

#### TASK-015 — Переходи результатів Recon
- **ARCH/P/status:** `006` / `P1` / `BLOCKED` до `Q-006`, `Q-005`, `TASK-007/TASK-012`. **Мета/файли:** нормалізувати enum/value та обробити old/new result і ресурси в транзакції; `ReconFlight`, update request/controller.
- **Залежності:** погоджена таблиця переходів. **Приймання/перевірки:** кожен old→new, дрон/БК change і rollback має явний результат; матричні feature tests.
- **Регресія/складність:** висока/середня. **Відкат:** code revert лише після перевірки вже змінених ресурсів.

#### TASK-016 — Переходи результатів/ресурсів Air Defence
- **ARCH/P/status:** `006,007` / `P1` / `BLOCKED` до `Q-006/Q-007`, `TASK-003`. **Мета/файли:** зберегти old result і транзакційно узгодити наслідки; `AirDefenceFlightsController`, requests/models.
- **Залежності:** transition table; `TASK-025` лише якщо потрібен новий FK. **Приймання/перевірки:** всі дозволені переходи одноразові; feature matrix і rollback tests.
- **Регресія/складність:** висока/середня. **Відкат:** revert із перевіркою історичних resource effects.

#### TASK-017 — Nullable БК і DTO у FPV-звіті
- **ARCH/P/status:** `008` / `P1` / `BLOCKED` до `Q-008`, `TASK-003`. **Мета/файли:** узгодити nullable join і DTO, `FPVShiftDataRepository`, `FPVFlightDTO`.
- **Залежності:** nullable report semantics; `TASK-024` для DB integration. **Приймання/перевірки:** nullable row не губиться й не дає TypeError; synthetic nullable/non-null report totals.
- **Регресія/складність:** середня/середня. **Відкат:** revert query/DTO без data changes.

#### TASK-018 — Soft-deleted польоти у витратах FPV
- **ARCH/P/status:** `008` / `P1` / `BLOCKED` до `Q-008`, `Q-004`, `TASK-003`. **Мета/файли:** явна soft-delete семантика; `CombatShiftFlightsRepository`, `SpendingFPVReportService`.
- **Залежності:** report/restore policy. **Приймання/перевірки:** active/deleted/restored синтетичні записи дають погоджені totals.
- **Регресія/складність:** середня/низька. **Відкат:** revert query.

#### TASK-019 — Агрегування БК UGV
- **ARCH/P/status:** `008` / `P1` / `BLOCKED` до `Q-008`, `TASK-003`. **Мета/файли:** узгодити ammunition field і кількості; `UgvCombatShiftController`, `CombatShiftDTO`, UGV views.
- **Залежності:** одиниці/grouping/null policy. **Приймання/перевірки:** назви й суми коректні; synthetic multi-ammunition report.
- **Регресія/складність:** середня/низька. **Відкат:** revert mapper/view.

#### TASK-020 — Air Defence loss report value
- **ARCH/P/status:** `008` / `P1` / `BLOCKED` до `Q-006/Q-008`, `TASK-003`. **Мета/файли:** canonical result value у `AirDefenceCombatShiftController`, `AirDefenceFlightStoreRequest`, DTO/view.
- **Залежності:** допустимі result values. **Приймання/перевірки:** validation/storage/report однакові; feature tests для всіх allowed values.
- **Регресія/складність:** середня/низька. **Відкат:** revert code; history не переписувати.

#### TASK-021 — Недосяжні маршрути та клієнтська сумісність
- **ARCH/P/status:** `018` / `P2` / `BLOCKED` до `Q-014` і route client inventory. **Мета/файли:** перевірити `routes/web.php`, `AirDefenceCombatShiftController`, User controller, Blade links; вирішити implement/remove.
- **Залежності:** `reopen` policy та access matrix. **Приймання/перевірки:** кожен endpoint має реалізований контракт або видалений після caller review; route/HTTP tests.
- **Регресія/складність:** середня/низька. **Відкат:** відновити потрібний захищений route/action.

#### TASK-022 — Валідація дат звітів
- **ARCH/P/status:** `018` / `P2` / `BLOCKED` до `Q-014`. **Мета/файли:** перевіряти date format/range/timezone до `Carbon::parse`; `DutyReportController`, `FpvCombatShiftController`, requests.
- **Залежності:** межі періодів/timezone. **Приймання/перевірки:** invalid/reversed dates дають validation response; boundary/timezone feature tests.
- **Регресія/складність:** низька/низька. **Відкат:** revert validation.

#### TASK-023 — Контракт `BaseTypedCollection`
- **ARCH/P/status:** `020` / `P2` / `BLOCKED` до `Q-015`, `002`. **Мета/файли:** type/object/null/subclass та виняток; `app/Collections/BaseTypedCollection.php`, subclasses, `tests/Unit`.
- **Залежності:** погоджений тип/exception contract. **Приймання/перевірки:** правильне очікуване повідомлення та дозволені/відмовлені типи; unit matrix.
- **Регресія/складність:** низька/низька. **Відкат:** revert після перевірки callers.

### Phase 3 — Infrastructure and Data Integrity

#### TASK-024 — Стратегія DB connections звітів
- **ARCH/P/status:** `015` / `P1` / `BLOCKED` до `Q-011`, `TASK-001/TASK-002`. **Мета/файли:** узгодити models/report connection й dialect; `config/database.php`, `CombatShiftsRepository`, `ADShiftDataRepository`, `DutyReportShiftFlightsTest`.
- **Залежності:** engine/named connection decision. **Приймання/перевірки:** connection contract явний, тест не маскує MySQL як SQLite; integration test на узгодженій ізольованій СУБД після дозволу.
- **Регресія/складність:** висока/середня. **Відкат:** revert config/code.

#### TASK-025 — Air Defence link schema та backfill
- **ARCH/P/status:** `007,017` / `P1` / `BLOCKED` до `Q-007/Q-013`, `002`, backup та дозволу. **Мета/файли:** forward link для Air Defence; стару migration `2026_03_23_171200_create_air_defence_flights_table.php` не редагувати, якщо застосована; нова migration/model/repository.
- **Залежності:** зв’язок, історичне джерело, `TASK-024`. **Приймання/перевірки:** matched/unmatched/ambiguous rows звітні; жоден неоднозначний backfill не вигадується; synthetic rehearsal/counts/restore.
- **Регресія/складність:** висока/висока. **Відкат:** forward fix або перевірений restore; code revert не відновлює зв’язки.

#### TASK-026 — Air Defence link у звітах і show page
- **ARCH/P/status:** `007,008` / `P1` / `BLOCKED` до `025`, `Q-008`. **Мета/файли:** `ADShiftDataRepository`, `AirDefenceReportStrategy`, `CombatShiftDTO`, `admin/air_defence/combat_shifts/show.blade.php` використовують погоджену зміну.
- **Залежності:** `025`, report semantics. **Приймання/перевірки:** політ показаний лише у своєму погодженому контексті; tests overlapping periods/positions/orphans.
- **Регресія/складність:** висока/середня. **Відкат:** revert readers; schema/data окремо.

#### TASK-027 — Автор зміни й учасники
- **ARCH/P/status:** `009` / `P1` / `BLOCKED` до `Q-009`, `TASK-002`. **Мета/файли:** узгодити author vs pivot participants і report reader; `CombatShift`, `CombatShiftsAdminService`, `CombatShiftsRepository`, нова migration лише за потреби.
- **Залежності:** source of truth і історичний reconcile. **Приймання/перевірки:** авторство/членство не змішуються; reader читає canonical source; synthetic legacy tests.
- **Регресія/складність:** висока/висока. **Відкат:** data change — тільки forward fix/backup restore.

#### TASK-028 — Lifecycle зміни типу позиції
- **ARCH/P/status:** `009` / `P1` / `BLOCKED` до `Q-009/Q-001`, `TASK-003`. **Мета/файли:** реалізувати погоджену заборону або окремий перехід; `CombatShiftsAdminService`, `CombatShift`, update DTO/requests.
- **Залежності:** тип/ресурс/авторизація. **Приймання/перевірки:** stale type не вибирає старий pivot; tests зміни/відмови й зв’язків.
- **Регресія/складність:** висока/середня. **Відкат:** data reconcile окремо від code revert.

#### TASK-029 — Pivot uniqueness та duplicates
- **ARCH/P/status:** `010` / `P1` / `BLOCKED` до `Q-010/Q-013`, `TASK-002`. **Мета/файли:** перевірити пізніші migrations, визначити unique key/reconcile; pivot migrations, models/services.
- **Залежності:** duplicate policy/history/backup. **Приймання/перевірки:** duplicate inventory і рішення; database invariant відповідає правилу; synthetic + concurrent MySQL rehearsal.
- **Регресія/складність:** висока/висока. **Відкат:** backup restore або forward fix; не зливати зв’язки навмання.

#### TASK-030 — Кілька активних змін учасника
- **ARCH/P/status:** `010` / `P1` / `BLOCKED` до `Q-010/Q-001`, `TASK-002`. **Мета/файли:** застосувати active membership rule; `CombatShiftsAdminService`, UGV/Air Defence join controllers, repositories.
- **Залежності:** правила active shift та actor/member semantics. **Приймання/перевірки:** concurrent join не порушує погоджене правило; tests open/closed/concurrency на дозволеній MySQL.
- **Регресія/складність:** висока/висока. **Відкат:** constraint/logic rollback лише з duplicate reconcile.

#### TASK-031 — Recon file upload/replace compensation
- **ARCH/P/status:** `011` / `P1` / `BLOCKED` до `Q-002/Q-003`, `TASK-002`. **Мета/файли:** staging/compensation для Recon DB+file lifecycle, не retention; `ReconFlightController`, storage service.
- **Залежності:** storage/privacy policy. **Приймання/перевірки:** DB failure не губить old file, orphan new file виявляється; fake storage/DB failure tests.
- **Регресія/складність:** висока/середня. **Відкат:** code revert плюс затверджена orphan/restore процедура.

#### TASK-032 — Vampire pivot migration history/forward path
- **ARCH/P/status:** `017` / `P1` / `BLOCKED` до `Q-013`, `TASK-002`, backup та дозволу. **Мета/файли:** перевірити застосованість і джерело ammunition IDs; стару migration `2026_03_19_151500_create_vampire_flight_ammunition_table.php` аналізувати, не переписувати; нова forward migration за потреби.
- **Залежності:** owner history/reconcile decision. **Приймання/перевірки:** old/new/missing/ambiguous relationships класифіковані; synthetic rehearsal, counts і restore.
- **Регресія/складність:** висока/висока. **Відкат:** forward fix/verified restore; `down()` не обіцяє повернення втраченої історії.

#### TASK-033 — Операційний runbook
- **ARCH/P/status:** `022` / `P2` / `BLOCKED` до `Q-018`. **Мета/файли:** project-specific local/test/deployment instructions; `README.md`, майбутній `docs/operations/DEPLOYMENT_RUNBOOK.md`.
- **Залежності:** seeder/deployment/backup policy. **Приймання/перевірки:** середовища й небезпечні команди розмежовані, є prerequisites/stop conditions; документаційний review, без запуску команд.
- **Регресія/складність:** низька/низька. **Відкат:** revert docs.

#### TASK-043 — FPV file soft-delete/recovery
- **ARCH/P/status:** `011` / `P1` / `BLOCKED` до `Q-002/Q-003`, `TASK-011`, `TASK-002`. **Мета/файли:** погоджена FPV file delete/restore policy; `FpvFlightOperationsController`, FPV storage/model.
- **Залежності:** retention/access policy. **Приймання/перевірки:** soft delete не робить непогоджений purge, file/record узгоджені; fake storage, DB rollback, restore tests.
- **Регресія/складність:** висока/середня. **Відкат:** code revert і окрема file inventory/restore процедура.

#### TASK-044 — Vampire file save compensation
- **ARCH/P/status:** `011` / `P1` / `BLOCKED` до `Q-002/Q-003`, `TASK-002`. **Мета/файли:** окремо узгодити Vampire file write і DB commit; `VampireFlightController`, storage service.
- **Залежності:** retention/storage policy. **Приймання/перевірки:** DB failure не залишає непов'язаний файл і не знищує old file до commit; synthetic storage/DB failure tests.
- **Регресія/складність:** середня/середня. **Відкат:** revert plus облік orphan files; не видаляти невідомі файли.

#### TASK-045 — Rollback контракт index migration
- **ARCH/P/status:** `017` / `P1` / `BLOCKED` до `Q-013`, `TASK-002`, migration history review. **Мета/файли:** оцінити `2026_03_22_210000_add_performance_indexes.php`; не змінювати застосовану історію, натомість нова forward strategy за потреби.
- **Залежності:** engine/backup/permission. **Приймання/перевірки:** downgrade або forward-only обмеження явно визначені; synthetic up/down rehearsal тільки після дозволу.
- **Регресія/складність:** висока/середня. **Відкат:** new forward migration чи verified restore, не покладатися на неправильний `down()`.

#### TASK-046 — Nullable-column rollback policy
- **ARCH/P/status:** `017` / `P1` / `BLOCKED` до `Q-013`, `TASK-002`, null data/history review. **Мета/файли:** безпечне rollback/forward рішення для `2026_03_24_145543_make_ammunition_id_and_detonation_nullable_in_combat_shift_flights_table.php`; застосовану migration не переписувати.
- **Залежності:** nullable semantics/backup. **Приймання/перевірки:** не робити поля `NOT NULL` за наявності null без погодженої data conversion; synthetic null/non-null migration test.
- **Регресія/складність:** висока/середня. **Відкат:** forward fix/verified restore; не вигадувати значення для NULL.

#### TASK-047 — Guard test/demo seeders
- **ARCH/P/status:** `022` / `P2` / `BLOCKED` до `Q-018`, `TASK-002`. **Мета/файли:** fail-closed environment guard; `DatabaseSeeder.php`, `AirDefenceStatisticsSeeder.php`, factory/tests; окремо від runbook.
- **Залежності:** дозволені середовища. **Приймання/перевірки:** невідоме/non-test env не запускає fixtures; synthetic guard tests без реальних connections.
- **Регресія/складність:** висока/низька. **Відкат:** revert guard тільки якщо є інший перевірений fail-closed контроль.

### Phase 4 — Architecture Refactoring

#### TASK-034 — Прибрати I/O з DTO mapping
- **ARCH/P/status:** `013` / `P2` / `BLOCKED` до `003` і стабілізації reports. **Мета/файли:** `CombatShiftDTO`, `CombatShiftsAdminService`, конкретні query repositories; перенести I/O з mapping без зміни output contract.
- **Залежності:** characterization output. **Приймання/перевірки:** mapping не робить прихованих запитів і поля сумісні; output/query-count tests на synthetic dataset.
- **Регресія/складність:** середня/середня. **Відкат:** revert read/mapping code.

#### TASK-035 — Локальне виділення одного lifecycle use case
- **ARCH/P/status:** `013` / `P2` / `BLOCKED` до `TASK-003`, `TASK-011`, доказу користі й `Q-019`. **Мета/файли:** виділити лише один конкретний use case з `CombatShiftsAdminService`; новий local service лише за потреби.
- **Залежності:** стабільні межі та відсутність подвійного FPV side effect. **Приймання/перевірки:** напрям залежностей локальний, межі транзакції незмінні; unit/feature/container tests.
- **Регресія/складність:** середня/середня. **Відкат:** revert extraction і bindings разом.

#### TASK-036 — Оцінка одного CRUD intermediary
- **ARCH/P/status:** `014` / `P2` / `BLOCKED` до `Q-019` і caller inventory. **Мета/файли:** лише drone path: `DronesAdminService`, `EloquentDroneRepository`, interfaces/bindings/callers.
- **Залежності:** рішення за доказами, не масове видалення. **Приймання/перевірки:** documented keep/remove; якщо змінено, caller/container/validation тести й static call-site search.
- **Регресія/складність:** низька/низька. **Відкат:** повернути class/bindings/adapters.

#### TASK-037 — Один стабільний Blade/clipboard fragment
- **ARCH/P/status:** `019` / `P2` / `BLOCKED` до `Q-019` і стабілізації reports. **Мета/файли:** тільки спільна частина `admin/combat_shifts/report.blade.php` та `recon/combat_shifts/report.blade.php`.
- **Залежності:** підтверджена однаковість. **Приймання/перевірки:** різні правила залишаються локальними; rendering/clipboard check.
- **Регресія/складність:** низька/низька. **Відкат:** повернути локальні fragments.

#### TASK-048 — Dashboard projection за виміряною потребою
- **ARCH/P/status:** `013` / `P2` / `BLOCKED` до `038`, `Q-019`. **Мета/файли:** окремо виділити лише доведений dashboard query; `CombatShiftsAdminService`, `CombatShiftDTO`, `DashboardFilterTest`.
- **Залежності:** baseline та стабільні filter semantics. **Приймання/перевірки:** query/collection обмежені потрібними даними, результати не змінені непогоджено; tests і synthetic baseline.
- **Регресія/складність:** середня/середня. **Відкат:** revert projection/service extraction.

### Phase 5 — Performance Optimization

#### TASK-038 — Синтетичний baseline запитів/пам’яті
- **ARCH/P/status:** `012` / `P2` / `BLOCKED` до `TASK-002`, `Q-017`, окремого дозволу. **Мета/файли:** reproducible measurements тільки на synthetic data; `tests/Performance` або локальний harness, report/dashboard query paths.
- **Залежності:** ізоляція, target SLO, permission. **Приймання/перевірки:** query count/latency/memory й dataset описані; запуск тільки в ізольованому дозволеному середовищі.
- **Регресія/складність:** середня/середня. **Відкат:** прибрати локальний harness/synthetic data за затвердженою процедурою.

#### TASK-039 — Пакетування доведеного N+1
- **ARCH/P/status:** `012` / `P2` / `BLOCKED` до `TASK-038`, `TASK-034`, semantic tests. **Мета/файли:** лише baseline-proven query path у `CombatShiftDTO`/`FPVReportStrategy`/repository.
- **Залежності:** виміряний hot path. **Приймання/перевірки:** query growth обмежений, output/period/nullable/sort незмінні; query-count і report comparison tests.
- **Регресія/складність:** середня/середня. **Відкат:** revert адресної оптимізації.

#### TASK-040 — `EXPLAIN` та індекси за доказами
- **ARCH/P/status:** `012,015` / `P2` / `BLOCKED` до `TASK-038`, `TASK-024`, `Q-011`, MySQL isolation і дозволу. **Мета/файли:** оцінити конкретні report queries; нова forward migration лише за виміряною користю.
- **Залежності:** engine, benchmark, write cost/FK review. **Приймання/перевірки:** `EXPLAIN` та benchmark зафіксовані, recovery plan є; synthetic MySQL/rehearsal після дозволу.
- **Регресія/складність:** висока/середня. **Відкат:** forward migration чи verified restore; не довіряти неперевіреному `down()`.

#### TASK-041 — View composer lifetime
- **ARCH/P/status:** `021` / `P2` / `BLOCKED` до підтвердження runtime та `Q-016`. **Мета/файли:** `AppServiceProvider.php` і relevant views; виправляти лише відтворене повторне використання/обчислення.
- **Залежності:** не стверджувати витік без відтворення. **Приймання/перевірки:** user state не перетікає в підтвердженому runtime; два synthetic послідовні запити/query-count test.
- **Регресія/складність:** середня/низька. **Відкат:** revert cache scope change після runtime recheck.

## Виконання

- Відкриті питання й точні блокери — в `OPEN_QUESTIONS.md`; відповідь власника оновлює лише відповідні картки, не є дозволом на запуск.
- Незалежні задачі можуть виконуватись паралельно лише після локальних передумов; глобального phase waterfall немає.
- Backup/restore, synthetic rehearsal і forward-fix — окремі вимоги для schema/data/file змін; code rollback не відновлює дані.
- Починати майбутню реалізацію з `TASK-001`; до завершення ізоляції й окремого дозволу не запускати тести, міграції, seeders чи застосунок.