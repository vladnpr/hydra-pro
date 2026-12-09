---
id: TASK-017
title: PLAN TASK-016 — Переходи результатів/ресурсів Air Defence
status: To Do
assignee: []
created_date: '2026-12-08T15:11:09Z'
updated_date: '2026-12-09T07:50:05Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p1-high
milestone: m-2
dependencies:
  - TASK-004
  - TASK-057
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 17000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-016`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `006,007` / `P1` / `BLOCKED` до `Q-006/Q-007`, `TASK-003`. **Мета/файли:** зберегти old result і транзакційно узгодити наслідки; `AirDefenceFlightsController`, requests/models.
- **Залежності:** transition table; `TASK-025` лише якщо потрібен новий FK. **Приймання/перевірки:** всі дозволені переходи одноразові; feature matrix і rollback tests.
- **Регресія/складність:** висока/середня. **Відкат:** revert із перевіркою історичних resource effects.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-006` → `TASK-057`
- `Q-007` → `TASK-058`
- `TASK-003` → `TASK-004`
- `TASK-016` → `TASK-017`
- `TASK-025` → `TASK-026`

### Умовний зв’язок із питанням власника

У `OPEN_QUESTIONS.md` Q-005 додатково блокує лише відповідні зміни ресурсів у вихідному TASK-016; це умовна залежність, а не дозвіл змінювати решту без інших передумов. `Q-005` → `TASK-056`.

### Пов’язані ARCH-ID

`ARCH-006`, `ARCH-007`.

### Уточнення власника щодо меж залежностей

Власник уточнив: Q-007 (Backlog TASK-058) блокує тільки частини, які залежать від схеми або історії ППО; до такої роботи потрібне рішення Q-007. Умови Q-005 для відповідних ресурсних змін та TASK-025 для можливого нового FK залишаються окремо зазначеними.

Це уточнення меж блокування, а не відповідь на бізнес-питання чи дозвіл на реалізацію; інші передумови та окремі дозволи зберігаються. Історична цитата вище не є актуальним графом.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 всі дозволені переходи одноразові; feature matrix і rollback tests.
<!-- AC:END -->
