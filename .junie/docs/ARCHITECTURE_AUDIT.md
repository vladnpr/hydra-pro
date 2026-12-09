# Архітектурний аудит

> Історичний результат аудиту: актуальні завдання, питання, статуси та залежності ведуться в Backlog Tasks; погоджені суттєві архітектурні рішення — у Backlog Decisions.

Стан: статичний аналіз репозиторію, 8 грудня 2026 року. Шляхи та номери рядків наведено від кореня репозиторію. Жодних висновків про фактичні бойові дані, налаштування production або результати експлуатації не зроблено.

## 1. Executive Summary

Проєкт — Laravel-моноліт із Blade/AdminLTE та п'ятьма функціональними напрямами. Окремі межі існують у маршрутах, моделях і звітах, однак загальний `CombatShiftsAdminService`, універсальний `CombatShiftDTO` і таблиця змін сильно зв'язують напрями. Для частини потоків використовуються FormRequest, DTO, service та repository, для інших — прямий Eloquent у контролерах. Це не є проблемою саме по собі, але однакові інваріанти доступу, обліку та звітності реалізовані по-різному.

Найважливіші підтверджені кодом дефекти: відсутність перевірки належності окремих записів, неатомарне або неповне оновлення залишків, змішування польотів ППО у звіті, пропуски у звітах FPV та UGV. Статичні докази не підтверджують ні факт інциденту, ні наявність неправильних записів. До рефакторингу потрібні узгоджені правила доступу, обліку й регресійні тести; особливо обережно слід змінювати історичні зв'язки та soft deletes.

Рекомендація — не переписувати застосунок і не вводити нову архітектурну парадигму. Спочатку захистити межі записів та достовірність обліку, далі — звітність і міграції, і лише потім поступово спростити найбільш зв'язані компоненти.

## 2. Фактична архітектура

### Контекст і межі

`composer.json:8–22` визначає PHP `^8.2`, Laravel `^12`, Laravel UI, AdminLTE і PHPUnit. Vite збирає `resources/sass/app.scss` та `resources/js/app.js` (`vite.config.js:4–12`); більшість інтерфейсу — серверні Blade-шаблони, частина JS/CSS розміщена безпосередньо в них. Перелік напрямів — FPV, Recon, Vampire, UGV та Air Defence. Вони не є незалежними пакетами: спільні сервіс, DTO, модель зміни, права й структура БД створюють міжмодульну зв'язаність.

Типовий, але не універсальний шлях: `routes/web.php` → `auth`/`verified`/Gate → controller → FormRequest або `Request::validate()` → service/repository або безпосередньо Eloquent → Blade/redirect/download. Звіти використовують окремі Query Builder repositories, DTO, collections і strategy за типом підрозділу. `AppServiceProvider` реєструє bindings та Gates (`app/Providers/AppServiceProvider.php:34–42,79–160`).

### Компоненти і межі відповідальності

| Компонент | Фактична роль і оцінка |
| --- | --- |
| Controllers | HTTP та відповіді, але також облік, транзакції, робота з файлами і звітні розрахунки; зокрема `ReconFlightController::update` і `AirDefenceFlightsController::update` поєднують ці обов'язки. Контролери інших напрямів мають інші правила. |
| Services | Оркестрація та обчислення; `CombatShiftsAdminService` поєднує lifecycle змін, усі напрями, залишки і dashboard (`app/Services/CombatShiftsAdminService.php:16–24,32–83,155–220,637–705`). Це концентратор змін, а не ізольована бізнес-модель. |
| Repositories | Є Eloquent-реалізації контрактів і конкретні SQL read repositories. Складні звітні запити виправдовують окреме місце; простий CRUD на кшталт `EloquentDroneRepository::create/find` додає делегування без приховування Eloquent (`app/Repositories/Eloquent/EloquentDroneRepository.php:21–37`). |
| Models | Eloquent relations, casts, soft deletes і частина інваріантів. `CombatShiftFlight` у model events змінює залишки через service locator (`app/Models/CombatShiftFlight.php:48–105`); ефект залежить від способу запису. |
| DTO | Є `readonly` дані та mapping із запиту/моделі. `UpdateCombatShiftDTO::fromRequest` залежить від HTTP (`app/DTOs/UpdateCombatShiftDTO.php:26–43`); `CombatShiftDTO::fromModel` додатково робить запити, будує всі напрямки й форматування (`app/DTOs/CombatShiftDTO.php:38–111,144–199,225–288`). Це вже не простий переносник даних. |
| Presenters | `DutyReportsListPresenter` передає межі періоду і колекцію у Blade (`app/Presenters/Reports/DutyReportsListPresenter.php:8–30`); це тонкий view wrapper. Окремої складної логіки, яка вимагала б масового введення presenters, у цьому прикладі немає. |
| Collections | `BaseTypedCollection` перевіряє типи під час вставки, численні підкласи обмежують елементи звітів (`app/Collections/BaseTypedCollection.php:7–69`). Є практична runtime-перевірка, але див. ARCH-020. |
| Interfaces | Контракти repository зв'язані в container; також є `DutyReportStrategy`, реалізована для різних типів. Остання має реальну поліморфну роль; корисність окремих CRUD-інтерфейсів слід оцінювати за сценаріями, а не кількістю реалізацій. |
| Enums | Типізують низку станів і типів; поряд існують рядкові значення й порівняння різних типів, що спричиняють дефект переходу Recon (ARCH-006). |
| Form Requests | Валідують форму, але `authorize(): true` у `CombatShiftFlightStoreRequest.php:9–11` означає, що авторизацію треба довести у зовнішньому call chain; `exists` не доводить належність. |
| Resources | Власного обов'язкового API Resource-шару в досліджених потоках не встановлено; Blade і DTO виконують представлення. Вводити Resources лише для симетрії не потрібно. |
| Providers / Middleware | Provider поєднує bindings, Gates, AdminLTE listeners і глобальний view composer. Основні middleware — framework `auth`, `verified`, `can` та controller middleware; їхня наявність не замінює перевірку конкретної сутності. |
| Events / Listeners | Прикладні side effects є в Eloquent model events та анонімних AdminLTE listeners (`app/Providers/AppServiceProvider.php:48–77`); окремого application event-driven шару не встановлено. |
| Jobs / cache | Власних application Jobs або явного прикладного dispatch/cache facade у перевіреному `app` не встановлено; dev запускає worker (`composer.json:45–47`), а статичний кеш view composer має окремий ризик (ARCH-021). Це не означає, що framework queue/cache не налаштовані. |
| Helpers / Traits / Exceptions | Окремих `app/Helpers`, `app/Traits`, `app/Exceptions` не виявлено; framework traits `SoftDeletes`, `HasFactory` та стандартні винятки використовуються моделями. Існують локальні helper-функції у Blade (`resources/views/recon/combat_shifts/report.blade.php:55–68`); custom exception callbacks не налаштовані (`bootstrap/app.php:13–18`). |

### Напрямки залежностей та цикли

Виявлено конкретний зворотний зв'язок: `EloquentCombatShiftRepository::syncFlights` створює `CombatShiftFlight` (`app/Repositories/Eloquent/EloquentCombatShiftRepository.php:113–130`); model event через `app()` отримує `CombatShiftsAdminService` (`app/Models/CombatShiftFlight.php:48–57`); сервіс знову викликає repository (`app/Services/CombatShiftsAdminService.php:676–705`). Це цикл залежностей шарів і прихований runtime side effect, **не доказ нескінченної рекурсії чи неможливості створення container**. Повний автоматизований граф класів та всі можливі цикли не будувалися. Зв'язність між напрямами також посилена загальним DTO, який безумовно запитує дані інших типів.

### Звірка документації

`.junie/AGENTS.md` і всі сім документів `.junie/docs/ai/` прочитано. `.junie/docs/ai/ARCHITECTURE.md:5–23` правильно описує моноліт, змішані шари, bindings і model events; `.junie/docs/ai/DATABASE.md:7–9` коректно застерігає про масові операції. Ризики з `.junie/docs/ai/KNOWN_ISSUES.md:7–15` підтверджуються наведеними нижче місцями коду, але список не повний: зокрема, не описує помилку переходу ППО/Recon чи відсутність фільтра позиції у черговому звіті ППО. `TESTING.md:5–15` правильно застерігає, що SQLite не є MySQL. Кореневий `README.md:10–55` — загальний Laravel README, не інструкція саме цього застосунку. У `.junie/docs/ai/PROJECT_STRUCTURE.md:21` та `DEVELOPMENT.md:16` частина відносних посилань на `public`, `lang` і `vite.config.js` піднімається лише на два рівні замість трьох. Жодні існуючі правила чи документи в рамках аудиту не змінено.

## 3. Схема взаємодії

```mermaid
flowchart TD
    User[Користувач] --> Routes[Routes + auth / verified / Gate]
    Routes --> Controller[Controller]
    Controller --> Request[FormRequest / validation]
    Controller --> Service[Services / report strategies]
    Controller --> Model[Eloquent Models]
    Controller --> Files[Storage / files]
    Service --> DTO[DTO / typed collections]
    Service --> Contract[Repository contract]
    Contract --> Repo[Eloquent repository]
    Service --> Reports[Query Builder report repositories]
    Repo --> Model
    Reports --> DB[(Database)]
    Model --> DB
    DTO -. запити і mapping .-> Model
    Model -. model events / app service locator .-> Service
    Controller --> View[Blade / redirect / download]
    Service --> View
```

Пунктир показує наявні неочевидні залежності, а не бажаний напрямок. Транзакція БД не охоплює файлову систему.

## 4. Сильні сторони, які варто зберегти

- Laravel-моноліт і Blade відповідають поточній структурі; немає доказів, що розділення на сервіси або складна архітектурна рамка зараз окупляться.
- Валідація через FormRequest, рольові Gates і `auth`/`verified` створюють основу для захисту; їх потрібно доповнити record-level авторизацією, а не замінювати.
- Транзакції створення/оновлення змін (`app/Services/CombatShiftsAdminService.php:86–88,155–157`) і окремих операцій польотів корисні; потрібні коректні повні межі та узгодження із файлами.
- Стратегії звітів розділяють варіанти за типом (`app/Services/DutyReports/DutyReportsStrategy/DutyReportStrategyResolver.php:9–20`); це обґрунтована поліморфна точка, якщо виправити джерела даних.
- Relations, FK, частина індексів і `withTrashed()` для історичних FPV-ресурсів (`app/Models/CombatShiftFlight.php:32–45`) є корисною основою цілісності та історичності. Наявний eager loading у repository (`app/Repositories/Eloquent/EloquentCombatShiftRepository.php:11–19`) — також правильний напрям.
- Тести dashboard і FPV-стратегії існують, перевіряють частину реальних розрахунків; їх можна розширювати, а не замінювати.

## 5. Загальна оцінка

Експертна оцінка 0–10, не вимір покриття чи production SLO. Впевненість обмежена статичним вибірковим аналізом.

| Критерій | Оцінка | Підстава |
| --- | ---: | --- |
| Загальна якість архітектури | 4/10 | Laravel-основа є, але межі доступу й обліку непослідовні (ARCH-001–006). |
| Організація кодової бази | 6/10 | Каталоги за типами та назви напрямів полегшують пошук; спільний сервіс/DTO змішують модулі (ARCH-013). |
| Розподіл відповідальності | 3/10 | Облік розподілено між controllers, events і service, DTO виконує запити (ARCH-004, ARCH-013). |
| Підтримуваність | 4/10 | Суміжні зміни зачіпають багато гілок і шаблонів; існують конкретні дублювання та розбіжності (ARCH-006, ARCH-019). |
| Розширюваність | 4/10 | Report strategy допомагає, але новий тип зачіпає центральні DTO і service. |
| Масштабованість | Недостатньо даних | Є N+1 та завантаження колекцій у пам'ять (ARCH-012), але навантаження, плани запитів і цільові SLO не виміряні. |
| Тестованість | 3/10 | Стратегія mockable, але облік прив'язаний до Laravel і БД; критичні сценарії не покриті (ARCH-016). |
| Читабельність | 5/10 | Імена напрямів зрозумілі; довгі controller/service і багатофункціональний DTO ускладнюють локальне розуміння (ARCH-013). |
| Узгодженість рішень | 3/10 | Різні перевірки членства, типи результатів, Eloquent і raw SQL поводяться по-різному (ARCH-001, ARCH-008). |
| Використання Laravel | 5/10 | Є Gates, validation, relations, events та container; події обходяться bulk-операціями, а вибір DB connection неоднорідний (ARCH-004, ARCH-015). |
| Простота реалізації | 4/10 | Моноліт простий в розгортанні як концепція, але ланцюги CRUD і універсальний DTO додають переходи без гарантованої користі (ARCH-013–014). |
| Технічний борг | 3/10 | 10 означає мінімальний борг; існують непокриті ризикові інваріанти, міграційні проблеми і розбіжності звітів (ARCH-004–011, ARCH-016). |

## 6. Реєстр проблем

Позначення: **П** — дефект/невідповідність підтверджена кодом; наслідок описаний за вказаних умов. **Р** — потенційний ризик, наявність умов не встановлена. **С** — суб'єктивна рекомендація, не доказ дефекту. Пріоритет оцінює потенційний вплив за наявних умов, а не факт інциденту; складність і ризик — орієнтовні для майбутньої зміни. Впевненість стосується саме сформульованого статичного висновку. Залежності вказують на пов'язані питання, які потрібно координувати, а не обов'язковий порядок їх вирішення; «—» означає відсутність конкретного попередника. Узгодження правил і тестування є наскрізними.

| ID | Назва / категорія | Статус | Пріоритет | Складність | Регресія | Впевненість | Залежності |
| --- | --- | --- | --- | --- | --- | --- | --- |
| ARCH-001 | Авторизація конкретної зміни й операції | П | Critical | High | High | High | ARCH-003, ARCH-016 |
| ARCH-002 | Доступ до відео та журналювання | П | High | Medium | Medium | High | ARCH-001, ARCH-011 |
| ARCH-003 | Mass assignment неперевірених полів | П | High | Low | Medium | High | ARCH-001 |
| ARCH-004 | Побічні ефекти FPV model events та bulk-записи | П | Critical | High | High | High | ARCH-005, ARCH-016 |
| ARCH-005 | Недостатній, відсутній або конкурентний залишок | П/Р | Critical | High | High | High / Medium для гонки | ARCH-004, ARCH-010 |
| ARCH-006 | Помилкові переходи результатів ППО та Recon | П | High | Medium | High | High | ARCH-005, ARCH-016 |
| ARCH-007 | Прив'язка польотів ППО та сторінка зміни | П | High | High | High | High | ARCH-009, ARCH-016 |
| ARCH-008 | Неповні та різні правила звітів FPV/UGV | П | High | Medium | High | High | ARCH-016 |
| ARCH-009 | Кілька джерел істини та старий тип позиції | П | High | High | High | High | ARCH-001, ARCH-007, ARCH-016 |
| ARCH-010 | Інваріанти pivot і активних змін | П/Р | High | High | High | High / Medium для гонки | ARCH-005, ARCH-009 |
| ARCH-011 | Неатомарні файли та політика зберігання | П/Р | High | Medium | High | High / Medium для наслідку | ARCH-002, ARCH-016 |
| ARCH-012 | N+1, надмірне завантаження, індекси | П/Р | Medium | Medium | Medium | High / Low для впливу | ARCH-013 |
| ARCH-013 | God service, активний DTO і цикл шарів | П | Medium | High | High | High | ARCH-004–009, ARCH-016 |
| ARCH-014 | Формальне CRUD-делегування | С | Low | Medium | Medium | Medium | ARCH-016 |
| ARCH-015 | Жорстко задане `mysql`-з'єднання звітів | П/Р | High | Medium | High | High / Medium для впливу | ARCH-016 |
| ARCH-016 | Прогалини регресійного захисту та ізоляції тестів | П/Р | High | Medium | Low | High | — |
| ARCH-017 | Втрата зв'язків у міграції та ненадійний rollback | П/Р | High | High | High | High / Medium для історичних даних | ARCH-016 |
| ARCH-018 | Недосяжні дії та несистемний fail-fast | П | Medium | Low | Medium | High | ARCH-001 |
| ARCH-019 | Дублювання Blade та локальна звітна логіка | П/С | Low | Medium | Medium | High | ARCH-008 |
| ARCH-020 | Помилкові діагностика і контракт typed collection | П | Low | Low | Low | High | ARCH-016 |
| ARCH-021 | Static cache між запитами та повторні запити | Р | Medium | Low | Medium | Medium | ARCH-012 |
| ARCH-022 | Документація і небезпечні команди початкового наповнення | П/Р | Medium | Low | Low | High / Medium для умов | ARCH-016 |

## 7. Детальний аналіз проблем

### ARCH-001 — Перевірка ролі не встановлює право на конкретну зміну

- **Доказ:** FPV `CombatShiftFlightStoreRequest` перевіряє лише `exists:combat_shifts,id` (`app/Http/Requests/CombatShiftFlightStoreRequest.php:14–20`), а `FpvFlightOperationsController::store` зберігає ID із запиту (`app/Http/Controllers/FPV/FpvFlightOperationsController.php:51–60`). `FpvFlightsController` працює за ID (`app/Http/Controllers/FPV/FpvFlightsController.php:30–43`). Vampire `editPlan` перевіряє активну зміну, а `updatePlan` і `deletePlan` — ні (`app/Http/Controllers/Vampire/VampireFlightController.php:86–115`); аналогічні розбіжності є в `UgvRaceController.php:104–149,262–313,346–367`. Recon update/finish зміни не звіряють її тип (`app/Http/Controllers/Recon/ReconCombatShiftsController.php:118–122,169–174`). Recon польоти перевіряються за дроном поточної позиції, а не за `combat_shift_id` (`app/Http/Controllers/Recon/ReconFlightController.php:155–163,175–183,248–270`).
- **Причина/наслідок:** рольовий Gate, валідація існування та перевірка лише в `edit` не визначають політику кожної зміни. За можливості адресувати ID користувач із відповідною роллю може змінити іншу або закриту зміну/політ; Recon може повернути БК у поточну, а не початкову зміну. Чи дозволені міжзмінні дії адміністратору — продуктове питання.
- **Рішення:** узгодити матрицю роль × дія × тип × членство × статус; застосувати Policy/Gate до кожного read/write/download і server-side перевірку належності ресурсу, плану та зміни. **Плюс:** єдині правила і тестовані відмови; **мінус:** можлива зміна дозволених workflow. **Альтернатива:** централізований scoped lookup у кожному use case; простіше локально, але легше пропустити новий endpoint.

### ARCH-002 — Відео й чутливі поля мають неповні межі доступу

- **Доказ:** зовнішній `access-combat` завжди повертає `true` (`app/Providers/AppServiceProvider.php:155–157`); FPV download поза `manage-combat` (`routes/web.php:15,172–175`) знаходить запис за ID (`app/Http/Controllers/FPV/FpvFlightOperationsController.php:26–34`). Реєстрація призначає `guest` (`app/Http/Controllers/Auth/RegisterController.php:64–71`); діють `auth` і `verified`. Recon логує дані запиту та повертає повідомлення винятку користувачу (`app/Http/Controllers/Recon/ReconFlightController.php:103–108,142–148`).
- **Причина/наслідок:** endpoint не перевіряє право на конкретне відео; verified guest може отримати файл за відомим ID, якщо файл існує. Повні дані/деталі винятку можуть потрапити до журналу або відповіді. Пряме оприлюднення `public` storage залежить від deployment і в аудиті не встановлено.
- **Рішення:** визначити чутливість, доступ і retention, авторизувати кожне завантаження, мінімізувати журнали й показувати безпечні помилки; за потреби зберігати файли на приватному диску. **Плюс:** менша поверхня розкриття; **мінус:** зміна UX, міграція збережених файлів. **Альтернатива:** захищена роздача вебсервером або signed URLs із коротким строком; потребує перевірки інфраструктури.

### ARCH-003 — Невалідовані поля входять у mass assignment

- **Доказ:** Vampire після validation використовує `$request->all()` для створення/оновлення (`app/Http/Controllers/Vampire/VampireFlightController.php:118–154,285–304`), UGV — аналогічно (`app/Http/Controllers/Ugv/UgvRaceController.php:154–179,346–367`). `combat_shift_id` та `video_path` входять до `fillable` (`app/Models/VampireFlight.php:13–26`, `app/Models/UgvRace.php:13–27`).
- **Причина/наслідок:** validation та набір полів запису не збігаються; поля, які не входять у правила конкретної дії, можуть змінювати зв'язок або шлях до файла. Практичний вплив залежить від прав та вмісту storage.
- **Рішення:** передавати лише повернуті validated-поля; ID зміни та `video_path` задавати на сервері після перевірок. **Плюс:** явна межа вводу; **мінус:** потрібно окремо зберегти підтримувані службові поля. **Альтернатива:** явний whitelist через `only`, але його легше розсинхронізувати з правилами validation.

### ARCH-004 — Облік FPV залежить від способу запису

- **Доказ:** `CombatShiftFlight` змінює залишки у `created`, `updating`, `deleted` (`app/Models/CombatShiftFlight.php:48–105`), але `syncFlights` застосовує relation bulk `update/delete` (`app/Repositories/Eloquent/EloquentCombatShiftRepository.php:113–130`), які не викликають індивідуальні model events. `UpdateCombatShiftDTO` перетворює відсутній список на `[]` (`app/DTOs/UpdateCombatShiftDTO.php:26–40`); сервіс за певного `request_source` синхронізує цей список (`app/Services/CombatShiftsAdminService.php:178–182`). `restored`-обробника немає.
- **Причина/наслідок:** прихований side effect не є спільною межею всіх write paths; масові зміни можуть залишити баланс старим, а відсутній список за зазначеної умови — видалити наявні польоти. Подальший `sync` ресурсів може частково компенсувати стан, але лише за правильних вхідних значень; симетрії відновлення немає.
- **Рішення:** один транзакційний сценарій запису/видалення/відновлення польоту і ресурсів; явно розрізняти «не передано» та «очистити». **Плюс:** інваріант видимий і перевірний; **мінус:** всі write paths та історичні розбіжності потребують перевірки. **Альтернатива:** заборонити bulk і змінювати окремі моделі з events; менший крок, але зберігає приховану залежність та потребує атомарної транзакції.

### ARCH-005 — Залишок не захищено від нестачі й конкурентних записів

- **Доказ:** `updateAmmunitionQuantity`/`updateDroneQuantity` читають поточний pivot, застосовують `max(0, ...)` і записують значення (`app/Services/CombatShiftsAdminService.php:676–705`). Recon та Vampire додають БК до польоту і списують за умовою лише `quantity > 0`, не перевіряючи достатність (`app/Http/Controllers/Recon/ReconFlightController.php:119–139`, `app/Http/Controllers/Vampire/VampireFlightController.php:173–193`); аналогічно UGV (`app/Http/Controllers/Ugv/UgvRaceController.php:230–250`).
- **Причина/наслідок:** відсутній єдиний інваріант достатнього залишку. Запис може існувати без списання, від'ємна кількість можлива або операція завершиться помилкою залежно від схеми; FPV списання з нуля маскується, а наступне видалення може додати одиницю. Без блокування одночасні read-modify-write можуть втратити оновлення — конкуренцію не відтворювали.
- **Рішення:** в одній DB transaction блокувати рядок або виконати умовний атомарний decrement `quantity >= requested`, перевіряти кількість змінених рядків і відхиляти всю операцію. **Плюс:** явний fail-fast та захист від гонки; **мінус:** складніше обробляти конфлікти і legacy-дані. **Альтернатива:** журнал рухів із розрахунком залишку; прозорий аудит, але значно більша міграція, не першочергова без вимоги історії рухів.

### ARCH-006 — Помилкові переходи статусів ресурсів

- **Доказ:** ППО запам'ятовує старий результат, але після `$flight->update()` знову читає вже новий у `$oldResult` (`app/Http/Controllers/AirDefence/AirDefenceFlightsController.php:119–148`), тому гілки переходів витрата ↔ не витрата `:150–159` недосяжні. Recon порівнює cast enum із валідованим рядком і окремо рядок із enum (`app/Models/ReconFlight.php:33–38`, `app/Http/Requests/ReconFlightUpdateRequest.php:69–72`, `app/Http/Controllers/Recon/ReconFlightController.php:195–205`).
- **Причина/наслідок:** стан до і після оновлення порівнюється некоректно; ППО не перерахує перехід, Recon може не позначити нову втрату або активувати раніше втрачений дрон. Фактичну кількість неправильних записів не встановлено.
- **Рішення:** нормалізувати типи, зберегти old/new стан і протестувати всі переходи, включно зі зміною дрона/БК, всередині транзакції. **Плюс:** симетричні правила; **мінус:** необхідність погодити семантику кожного результату. **Альтернатива:** таблиця переходів або match за типом; простий явний код переважний, поки станів небагато.

### ARCH-007 — Польоти ППО не мають однозначної зміни

- **Доказ:** схема має `position_id`, але не `combat_shift_id` (`database/migrations/2026_03_23_171200_create_air_defence_flights_table.php:11–25`). `ADShiftDataRepository::getFlights` фільтрує лише час (`app/Repositories/ADShiftDataRepository.php:47–72`), а strategy використовує результат для кожної зміни (`app/Services/DutyReports/DutyReportsStrategy/AirDefenceReportStrategy.php:21–27`). Сторінка ППО бере `$shift->flights` (`resources/views/admin/air_defence/combat_shifts/show.blade.php:153–156`), який DTO формує з FPV relation `CombatShiftFlight` (`app/DTOs/CombatShiftDTO.php:273–288`, `app/Models/CombatShift.php:87–90`), а не з `AirDefenceFlight`.
- **Причина/наслідок:** у черговому звіті польоти різних позицій за однаковий період змішуються; сторінка зміни не показує фактичні польоти ППО через цей зв'язок. Окремі звіти фільтрують позицію, але не конкретну зміну (`app/Http/Controllers/AirDefence/AirDefenceCombatShiftController.php:181–185,232–238`), отже перетини лишаються неоднозначними.
- **Рішення:** погодити модель прив'язки, додати FK зміни для нових записів і обережний backfill із реєстром неоднозначних випадків; використовувати її і в усіх звітах, і на сторінці. **Плюс:** однозначний контекст; **мінус:** складна міграція історії. **Альтернатива:** позиція + часовий інтервал як проміжний фільтр; дешевше, але не розв'язує перекриття змін.

### ARCH-008 — Розбіжності агрегування та soft deletes у звітах

- **Доказ:** FPV `inner join` на БК (`app/Repositories/FPVShiftDataRepository.php:51–56`) виключає польоти з допустимим `NULL` (`app/Http/Requests/CombatShiftFlightStoreRequest.php:17–20`). Той самий query передає `detonation` у `FPVFlightDTO`, де воно оголошено як `string` (`app/Repositories/FPVShiftDataRepository.php:63–86`, `app/DTOs/FPVFlightDTO.php:9–18`), хоча validation дозволяє `NULL` для логістики (`app/Http/Requests/CombatShiftFlightStoreRequest.php:43–45`). `app/Repositories/CombatShiftFlightsRepository.php:28–37` читає таблицю без `deleted_at`, а `app/Services/SpendingFPVReportService.php:43–64` використовує результат для витрат. UGV перевіряє `ammunition_name` (`app/Http/Controllers/Ugv/UgvCombatShiftController.php:174–182`), але DTO формує `ammunition` (`app/DTOs/CombatShiftDTO.php:144–172`). ППО звіт порівнює `loss` (`app/Http/Controllers/AirDefence/AirDefenceCombatShiftController.php:195–203`), тоді як validation допускає `втрата борта` (`app/Http/Requests/AirDefenceFlightStoreRequest.php:25`).
- **Причина/наслідок:** різні джерела й представлення даних дають пропущені польоти/витрати або включають soft-deleted польоти; якщо запит поверне політ із `NULL` у `detonation`, конструювання DTO спричинить `TypeError`. Фактичне значення залежить від даних і домовленості про історичні записи.
- **Рішення:** погодити єдину семантику, застосувати `leftJoin` для необов'язкових зв'язків разом із відповідними nullable-типами або явним представленням відсутніх значень у DTO, додати soft-delete правила, typed result та правильне агрегування кількостей БК. **Плюс:** узгоджені звіти; **мінус:** показники можуть відрізнятися від попередніх. **Альтернатива:** Eloquent scopes замість ручних фільтрів; зменшує пропуски, але не усуває необхідність окремої історичної політики.

### ARCH-009 — Джерела істини для користувачів і типу зміни

- **Доказ:** початкова схема має `combat_shifts.user_id`, пізніше додано `combat_shift_user` (`database/migrations/2026_01_20_191000_create_combat_shifts_table.php:14–17`, `database/migrations/2026_01_20_211000_create_combat_shift_user_table.php:14–23`); create заповнює pivot (`app/Services/CombatShiftsAdminService.php:88–102`), а звіт читає `cs.user_id` (`app/Repositories/CombatShiftsRepository.php:25–40`). При update repository завантажує інший екземпляр моделі (`app/Repositories/Eloquent/EloquentCombatShiftRepository.php:27–29,54–59`), а сервіс обирає pivot за типом старого екземпляра (`app/Services/CombatShiftsAdminService.php:155–172,184–190`; `app/Models/CombatShift.php:35–37`).
- **Причина/наслідок:** автор і учасники семантично не розділені, звітний user ID може бути `NULL`; при зміні типу позиції можливий вибір старого набору pivot. Дані та частоту таких змін не досліджували.
- **Рішення:** окремо визначити автора й учасників, узгодити читачів; заборонити зміну типу позиції після створення або коректно обробити її як спеціальну операцію. **Плюс:** однозначні інваріанти; **мінус:** backfill та сумісність історії. **Альтернатива:** оновити той самий model instance і reload relation; дешевше для stale state, але не вирішує семантику перенесення ресурсів між типами.

### ARCH-010 — Схема і lifecycle не гарантують унікальності

- **Доказ:** `combat_shift_drone` та `combat_shift_ammunition` мають окремий ID, але в наведених міграціях немає складеного `UNIQUE` пари FK; кількість — integer (`database/migrations/2026_01_20_191001_create_combat_shift_drone_table.php:14–19`, `database/migrations/2026_01_20_191002_create_combat_shift_ammunition_table.php:14–19`). `join` UGV і ППО не перевіряють іншу активну зміну (`app/Http/Controllers/Ugv/UgvCombatShiftController.php:139–142`, `app/Http/Controllers/AirDefence/AirDefenceCombatShiftController.php:134–137`); перевірка create стосується поточного користувача, хоча прив'язується список учасників (`app/Services/CombatShiftsAdminService.php:98–102`).
- **Причина/наслідок:** за відсутності пізнішого обмеження відповідної пари або за конкурентного запису можливі дублікати; одна людина потенційно може бути в кількох відкритих змінах. Реальний стан БД і бізнес-правило однієї зміни не встановлено.
- **Рішення:** після перевірки всіх наступних міграцій і узгодження правил додати composite unique/check та серіалізувати створення/приєднання всіх учасників. **Плюс:** захист на межі даних; **мінус:** треба вирішити наявні дублікати, блокування має вартість. **Альтернатива:** лише application validation; простіше, але не захищає від гонки.

### ARCH-011 — DB transaction не відкочує файлові операції

- **Доказ:** Recon видаляє старий файл до транзакції (`app/Http/Controllers/Recon/ReconFlightController.php:185–195`), Vampire зберігає новий до транзакції (`app/Http/Controllers/Vampire/VampireFlightController.php:137–153`). FPV при soft delete видаляє файл тільки за `isForceDeleting()`, але викликає звичайний `delete()` (`app/Http/Controllers/FPV/FpvFlightOperationsController.php:106–120`).
- **Причина/наслідок:** при помилці БД старий файл може зникнути або новий залишитися без запису. Збереження відео після soft delete — не автоматично дефект, якщо це навмисна політика відновлення; retention не визначено.
- **Рішення:** staging/компенсація, видалення старого після успішного commit та контроль покинутих файлів; окремо погодити retention/restore. **Плюс:** менше розсинхронізацій; **мінус:** додаткові стани та відновлення після збою. **Альтернатива:** after-commit job; надійніша повторна обробка, але потребує перевіреного worker та ідемпотентності.

### ARCH-012 — Кількість запитів зростає разом із кількістю змін

- **Доказ:** `getAllShifts` перетворює кожен запис у DTO (`app/Services/CombatShiftsAdminService.php:32–39`), а `fromModel` робить окремі запити й lazy relation доступ (`app/DTOs/CombatShiftDTO.php:38–43,82–93,108–111,144–155,197–199`). FPV strategy окремо запитує польоти кожної закритої зміни (`app/Services/DutyReports/DutyReportsStrategy/FPVReportStrategy.php:24–30`). Для ППО сервіс повторно `load`-ить вже eager-loaded relations (`app/Repositories/Eloquent/EloquentCombatShiftRepository.php:11–19`, `app/Services/CombatShiftsAdminService.php:32–39`). Статистика збирає набори в пам'ять (`app/Services/CombatShiftsAdminService.php:637–660`).
- **Причина/наслідок:** query count та пам'ять ростуть з обсягом даних; фактичну latency, навантаження й кардинальність не виміряно. Індекси на status/result уже є (`database/migrations/2026_03_22_210000_add_performance_indexes.php:14–38`), але ефективність для фільтрів часу не доведена.
- **Рішення:** окремі легкі list/detail projections, eager loading потрібних relations, пакетний `whereIn`, пагінація та за потреби SQL aggregation. **Плюс:** прогнозовані ресурси; **мінус:** ризик зміни семантики звітів. **Альтернатива:** кешування; може допомогти виміряному hot path, але додає інвалідацію. Кандидати індексів `(position_id,status,ended_at)` і `(combat_shift_id,flight_time)` перевіряти `EXPLAIN` на дозволеному ізольованому середовищі, враховуючи наявні FK-індекси та ціну запису.

### ARCH-013 — Центральний service і DTO порушують локальність модулів

- **Доказ:** `CombatShiftsAdminService` ін'єктує спільний repository та сервіси трьох типів і займається lifecycle, статистикою та залишками (`app/Services/CombatShiftsAdminService.php:16–24,155–220,637–705`). `CombatShiftDTO` має численні поля всіх підрозділів і робить запити (`app/DTOs/CombatShiftDTO.php:9–36,38–111,144–199`). Модель викликає цей сервіс із events (ARCH-004), утворюючи цикл шарів. `CombatShiftFlightsRepository` ін'єктовано в сервіс (`:18–20`), але у перевіреному файлі не використовується.
- **Причина/наслідок:** додавання напряму змінює загальні компоненти, side effects важко простежити, ізольовані тести потребують Laravel/DB. Це практичне порушення SoC, SRP і DIP, а не проблема через сам розмір файла.
- **Рішення:** після тестового захисту відокремити облік ресурсів, lifecycle і dashboard; перенести запити з DTO у read/query services та зробити mapping без I/O. **Плюс:** локальніші зміни й контроль залежностей; **мінус:** перехідна адаптація викликів і ризик зміни порядку side effects. **Альтернатива:** спершу виділити лише найризиковішу операцію польоту; дешевше і без великого переписування.

### ARCH-014 — Частина шарів CRUD може бути зайвою

- **Доказ:** `DronesAdminService::createDrone` перетворює DTO на масив і делегує (`app/Services/DronesAdminService.php:37–45`); `EloquentDroneRepository::create` лише викликає `Drone::create` (`app/Repositories/Eloquent/EloquentDroneRepository.php:21–24`). Інтерфейси повертають Eloquent-моделі, тому не ізолюють споживачів від ORM повністю.
- **Причина/наслідок:** однакова форма шарів для простих і складних операцій додає файли та навігацію без доведеної окремої бізнес-відповідальності. Це не робить всі repositories або interfaces помилковими; звітні запити та strategy мають самостійну роль.
- **Рішення:** для нових/змінюваних простих CRUD розглянути прямий Eloquent і FormRequest, видаляти посередник лише після перевірки всіх споживачів. **Плюс:** менше коду; **мінус:** змінюються точки mocking/контракти. **Альтернатива:** залишити поточні класи до природної зміни функції; мінімальний ризик, але навігаційна вартість зберігається. Масове видалення інтерфейсів не виправдане.

### ARCH-015 — Звіти можуть працювати з іншим з'єднанням

- **Доказ:** звітні репозиторії явно використовують `DB::connection('mysql')` (`app/Repositories/CombatShiftsRepository.php:13–16`, `app/Repositories/ADShiftDataRepository.php:47–51`), тоді як default у `config/database.php:19` — SQLite. Тест підміняє назву `mysql` SQLite-з'єднанням (`tests/Feature/DutyReportShiftFlightsTest.php:49–59`).
- **Причина/наслідок:** якщо default не вказує на ту саму БД, моделі та звіти можуть читати різні сховища або з'єднання звіту не працюватиме. Поточна deployment-конфігурація та фактична БД не перевірялися; MySQL-specific SQL може бути навмисним.
- **Рішення:** явно визначити підтримуваний engine і єдину connection-стратегію, додати інтеграційний тест справжнього MySQL у ізольованому середовищі. **Плюс:** передбачуваність; **мінус:** потреба тестової інфраструктури. **Альтернатива:** явно конфігурувати окреме read connection як свідомий контракт; вимагає контролю консистентності й розгортання.

### ARCH-016 — Немає достатньої регресійної сітки

- **Доказ:** знайдено 9 тестових методів: dashboard (`tests/Feature/DashboardFilterTest.php:30–234`), два сценарії звіту (`tests/Feature/DutyReportShiftFlightsTest.php:24–72`), два приклади (`tests/Feature/ExampleTest.php:13–17`, `tests/Unit/ExampleTest.php:12–14`). Тест звіту підміняє `mysql` SQLite зі спрощеною схемою, не перевіряючи MySQL і повний ланцюг міграцій. `phpunit.xml:21–30` задає in-memory SQLite, але без `force`; конфігурація та іменовані connections можуть впливати на ціль БД.
- **Причина/наслідок:** немає видимого захисту ключових рольових меж, залишків, rollback, файлів та переходів результатів; без ізольованого runtime запуск тестів не гарантовано безпечний. Відсоток покриття та успішність тестів невідомі: тести не запускалися.
- **Рішення:** до змін створити ізольоване тестове середовище й перевірити всі connections до будь-яких міграцій; додати feature-тести ролей/чужих ID, CRUD і rollback ресурсів, результатів, звітів, файлів та конкурентності; окремо інтеграція MySQL. **Плюс:** безпечніші зміни; **мінус:** час на fixtures і тестову БД. **Альтернатива:** лише unit mocks; швидші, але не перевіряють SQL, events, транзакції та маршрути.

### ARCH-017 — Ризик втрати даних міграції і некоректний rollback

- **Доказ:** міграція Vampire створює pivot і видаляє попередній `ammunition_id` без backfill (`database/migrations/2026_03_19_151500_create_vampire_flight_ammunition_table.php:11–24`), `down()` також не переносить зв'язки назад (`:27–35`). `dropIndex` отримує сформовані імена як масиви (`database/migrations/2026_03_22_210000_add_performance_indexes.php:44–70`), які Laravel трактує як колонки. Nullable rollback робить поля `NOT NULL` (`database/migrations/2026_03_24_145543_make_ammunition_id_and_detonation_nullable_in_combat_shift_flights_table.php:23–28`).
- **Причина/наслідок:** якщо у старому стовпці були значення, перехід їх не копіює; rollback індексів шукатиме інші імена, а `NOT NULL` може не пройти за наявності NULL. Чи виконувалися міграції і чи були дані — невідомо.
- **Рішення:** не переписувати застосовану історію; підготувати окрему стратегію міграції/відновлення з backup, перевірками кількості та документованим обмеженням rollback. **Плюс:** контрольоване відновлення; **мінус:** історичні значення можуть бути вже недоступні. **Альтернатива:** forward-only виправлення схеми й заборона rollback у deployment; простіше, але потрібен перевірений план відновлення.

### ARCH-018 — Зайві маршрути та несистемний fail-fast

- **Доказ:** `routes/web.php:130` посилається на `AirDefenceCombatShiftController::reopen`, методу в контролері немає; resource routes ППО і users генерують `show`, хоча відповідні контролери його не реалізують (`routes/web.php:120–124,133–134,177–178`). Дати напряму передаються в `Carbon::parse` без правил валідації (`app/Http/Controllers/Reports/DutyReportController.php:30–33`, `app/Http/Controllers/FPV/FpvCombatShiftController.php:113–121`).
- **Причина/наслідок:** зареєстрований маршрут до відсутньої дії за виклику не може виконати цю дію; некоректна дата може стати exception замість помилки validation. Доступність конкретних кнопок і фактичні запити не перевірялися.
- **Рішення:** явно обмежити `Route::resource` до реалізованих дій, реалізувати або прибрати `reopen`, валідувати діапазони до parsing. **Плюс:** ясний HTTP-контракт; **мінус:** треба перевірити клієнтів і UI. **Альтернатива:** реалізувати всі згенеровані дії; не виправдано без потреби.

### ARCH-019 — Дубльована логіка представлення

- **Доказ:** копіювання звіту реалізовано окремо у `resources/views/admin/combat_shifts/report.blade.php:95–131` та `resources/views/recon/combat_shifts/report.blade.php:133–175`, з багатьма аналогами. Recon template також фільтрує стан і визначає глобальну функцію (`resources/views/recon/combat_shifts/report.blade.php:30–68`); dashboard містить велику кількість повторюваних блоків (`resources/views/admin/dashboard.blade.php:122–160`).
- **Причина/наслідок:** виправлення clipboard або форматування треба переносити в кілька місць; бізнесоподібна класифікація у view ускладнює повторне використання. Це підтримуваність, а не доведена runtime-помилка.
- **Рішення:** поступово винести реально однакові JS/Blade fragments і готувати семантичні дані до view. **Плюс:** менше розходжень; **мінус:** надмірно універсальний компонент ускладнить локальні відмінності. **Альтернатива:** залишити дублювання до наступної функціональної зміни; виправдано для малостабільних фрагментів.

### ARCH-020 — Типізована колекція неправильно повідомляє про помилку

- **Доказ:** `BaseTypedCollection::assertItem` викликає `get_class($item)` для `mixed` і виводить фактичний клас як очікуваний (`app/Collections/BaseTypedCollection.php:48–65`); перевірка — точне порівняння імен класів.
- **Причина/наслідок:** скаляр дасть `TypeError` раніше за запланований `InvalidArgumentException`, а повідомлення для неправильного об'єкта вводить в оману; чи дозволені підкласи — не визначено.
- **Рішення:** явно перевіряти object/type, формувати правильне повідомлення і тестувати дозволені типи та підкласи. **Плюс:** коректний fail-fast; **мінус:** можливі зміни очікуваного exception type. **Альтернатива:** звичайна Laravel Collection з PHPDoc/static analysis; менше runtime-коду, але втрата runtime-гарантії.

### ARCH-021 — Життєвий цикл static кешу view composer

- **Доказ:** глобальний composer зберігає `$activeShift` у `static` без ключа користувача (`app/Providers/AppServiceProvider.php:163–171`); `null` не відрізняється від відсутності кешу.
- **Причина/наслідок:** якщо те саме замикання переживає кілька запитів у довгоживучому процесі, можливі застаріле або чуже значення; якщо зміни немає, пошук повторюється при наступних render. Використання Octane/іншого довгоживучого runtime не встановлено, отже витік не підтверджено.
- **Рішення:** request-scoped memoization із ключем користувача та явним станом «обчислено», або передавати дані тільки потрібним views. **Плюс:** коректна область життя; **мінус:** перевірити вкладені view й invalidation після зміни. **Альтернатива:** прибрати кеш; простіше, але можливі додаткові запити.

### ARCH-022 — Операційна документація і seeders

- **Доказ:** `README.md:10–55` описує Laravel, а не цей deployment; помилки відносних посилань документів зазначені у розділі 2. `composer.json:37–43` у `setup` запускає install, `key:generate`, `migrate --force`, npm install/build. `DatabaseSeeder.php:20–23` створює тестового користувача, а `database/factories/UserFactory.php:26–31` використовує фіксований тестовий пароль; статистичний seeder генерує синтетичні польоти (`database/seeders/AirDefenceStatisticsSeeder.php:44–50,64–110`).
- **Причина/наслідок:** оператор може не знайти проєктних інструкцій, а запуск setup/seeder у непогодженому середовищі змінить дані; існування таких запусків не встановлено. Документи `.junie/docs/ai/DEVELOPMENT.md:7–16` і `TESTING.md:15` уже правильно попереджають про ризики.
- **Рішення:** окремо підготувати перевірений runbook, виправити посилання, обмежити demo/test seeders відповідним середовищем. **Плюс:** менше операційних помилок; **мінус:** підтримка документації та environment guards. **Альтернатива:** ручний checklist і явний дозвіл на кожну команду; дешевше, але залежить від дисципліни.

## 8. Архітектурні рекомендації

1. **Зберегти:** Laravel-моноліт, Blade, FormRequest, framework Gates, транзакції, Eloquent relations/soft deletes, вузькі report strategies та спеціалізовані запити там, де вони справді мають складність.
2. **Спростити:** поступово зменшити універсальний `CombatShiftDTO`, перенести I/O з mapping у query-компоненти; не примушувати всі CRUD проходити через п'ять шарів. Прибирати невикористану ін'єкцію лише після перевірки всіх посилань і тестів.
3. **Замінити:** розрізнені інваріанти запису польоту/залишків — одним явним транзакційним сценарієм на відповідний тип; рольові перевірки без контексту — доповнити Policy/scoped lookup. Не вважати model events самостійною гарантією інваріантів.
4. **Розділити:** lifecycle змін, облік ресурсів і dashboard у `CombatShiftsAdminService`; окремо розділити list projection і detail/report projection. Спочатку виділити конкретні ризикові операції, а не створювати абстрактні framework-шари.
5. **Об'єднати/видалити адресно:** дублікати clipboard та спільні стабільні view fragments; перевірити доцільність простих CRUD-proxies на прикладі `DronesAdminService` та `EloquentDroneRepository`, не видаляючи контракт автоматично. Мертвий код доведено лише для конкретної невикористаної ін'єкції в ARCH-013; повний dead-code analysis не проводився.
6. **Правила:** кожна дія авторизує конкретну сутність; validation не замінює authorization; баланс і запис змінюються атомарно з fail-fast; bulk-операції не покладаються на model events; кожен raw query явно визначає soft-delete/nullable policy і connection; DTO mapping не виконує прихованих запитів; усі нові міграції перевіряють перенесення й rollback на підтримуваній СУБД.
7. **Не рекомендується зараз:** масовий перехід на DDD, Clean/Hexagonal Architecture, CQRS, Event Sourcing або microservices. Для них немає виміряної потреби; журнал рухів можливий лише за окремої потреби в аудиті. Механічне видалення всіх repositories, переписування UI чи заміна Laravel також не виправдовують регресійні витрати.

## 9. Пріоритетний список змін

1. Узгодити матрицю доступу, політику відео, достатність ресурсів, semantics soft delete та межі зміни ППО. Підготувати безпечне ізольоване середовище і мінімальні регресійні тести (ARCH-016).
2. Закрити record-level доступ і mass assignment, мінімізувати чутливі журнали (ARCH-001–003). **Найкращий ефект за відносно малих витрат:** validated whitelist і перевірки належності за всіма діями після узгодження ролей.
3. Виправити облік FPV, умовні списання, помилкові переходи та транзакційні межі (ARCH-004–006), включно з перевіркою конкурентних сценаріїв і відновлення.
4. Виправити фільтри й агрегування звітів, прив'язку ППО, джерела користувачів і типів (ARCH-007–009); порівняти результати на синтетичних наборах з відомими очікуваннями.
5. Спланувати окремі безпечні міграції, унікальність pivot і reconcile історичних розбіжностей із backup/rollback strategy (ARCH-010, ARCH-017); не запускати на реальних даних без погодження.
6. Узгодити DB connection і перевірити MySQL, lifecycle файлів, маршрути та документацію (ARCH-011, ARCH-015, ARCH-018, ARCH-022).
7. Після вимірювань оптимізувати N+1 та запити, інкрементально розділити service/DTO, винести дублювання й виправити collection (ARCH-012–014, ARCH-019–021).

## 10. Ризики рефакторингу

- **High:** перенесення model events, перерахунок залишків і запровадження блокувань можуть двічі списати/повернути ресурси. До змін — таблиця переходів і регресійні тести create/update/delete/restore, нестачі та паралельних запитів.
- **High:** зміна джерела істини, FK, pivot uniqueness і історичних звітів може змінити або втратити зв'язки. Потрібні backup, синтетична репетиція, перевірка неоднозначностей і план forward fix; не припускати оборотність старих міграцій.
- **High:** звуження прав може блокувати легітимні оперативні дії; узгодити окремі привілеї адміністраторів і перевірити позитивні та негативні сценарії.
- **Medium/High:** перенесення файлів і приватизація storage вплинуть на наявні URL, restore та збої між storage і DB; потрібні компенсація й перевірка deployment.
- **Medium:** оптимізація, SQL aggregation і типізовані DTO можуть змінити часові межі, nullable і відображення; порівнювати повні результати, а не лише кількість запитів.
- **Low/Medium:** видалення формальних шарів і дублювання без перевірки callers може порушити container bindings, тести чи шаблони; робити малими змінами.

## 11. Обмеження аудиту

- Статичний вибірковий огляд вихідного коду, документації, міграцій та тестів; не формальна повна верифікація всіх маршрутів, класів або залежностей. Висновки про відсутність компонентів стосуються перевіреного `app`, а не всього runtime.
- Не читалися секрети, production-дані або логи; до БД не підключалися, міграції, seeders, додаток і тести не запускалися. Наявність експлуатації, витоку, фактичного пошкодження даних, latency і числового test coverage не підтверджена.
- Точний стан застосованих міграцій, deployment storage, процесів, черг, конфігурації, багатокористувацьких гонок та індексних планів невідомий. Можливі ризики позначено умовно; індекси й продуктивність потребують `EXPLAIN`/метрик на дозволеному ізольованому середовищі.
- Політики міжзмінного доступу, відновлення, корекції залишків і прив'язки ППО мають бути підтверджені власником продукту. Рекомендації не є дозволом змінювати правила, дані або production.

## 12. Підсумковий висновок

Існуюча Laravel-основа придатна для поступового розвитку, але достовірність обліку та межі доступу зараз недостатньо захищені на рівні повних сценаріїв. Найбільшу цінність дадуть адресні виправлення з тестами та узгодженими інваріантами, а не масштабна перебудова. Архітектурні спрощення слід виконувати після захисту даних і звітності, малими перевірюваними кроками.