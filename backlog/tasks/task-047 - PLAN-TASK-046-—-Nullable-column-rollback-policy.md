---
id: TASK-047
title: PLAN TASK-046 — Nullable-column rollback policy
status: To Do
assignee: []
created_date: '2026-12-08T15:11:13Z'
updated_date: '2026-12-08T16:16:41Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-064
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 47000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-046`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `017` / `P1` / `BLOCKED` до `Q-013`, `TASK-002`, null data/history review. **Мета/файли:** безпечне rollback/forward рішення для `2026_03_24_145543_make_ammunition_id_and_detonation_nullable_in_combat_shift_flights_table.php`; застосовану migration не переписувати.
- **Залежності:** nullable semantics/backup. **Приймання/перевірки:** не робити поля `NOT NULL` за наявності null без погодженої data conversion; synthetic null/non-null migration test.
- **Регресія/складність:** висока/середня. **Відкат:** forward fix/verified restore; не вигадувати значення для NULL.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-013` → `TASK-064`
- `TASK-002` → `TASK-003`
- `TASK-046` → `TASK-047`

### Пов’язані ARCH-ID

`ARCH-017`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 не робити поля `NOT NULL` за наявності null без погодженої data conversion; synthetic null/non-null migration test.
<!-- AC:END -->
