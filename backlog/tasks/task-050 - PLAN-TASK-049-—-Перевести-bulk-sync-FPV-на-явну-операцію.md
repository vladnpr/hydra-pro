---
id: TASK-050
title: PLAN TASK-049 — Перевести bulk sync FPV на явну операцію
status: To Do
assignee: []
created_date: '2026-12-08T15:11:13Z'
updated_date: '2026-12-09T07:50:04Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p0-critical
milestone: m-2
dependencies:
  - TASK-004
  - TASK-012
  - TASK-055
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 50000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-049`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `004,005,013` / `P0` / `BLOCKED` до `TASK-011`, `TASK-003`, `Q-004`, `Q-005`. **Мета/файли:** перевести `EloquentCombatShiftRepository::syncFlights` та його callers на погоджену локальну операцію; `EloquentCombatShiftRepository`, `CombatShiftsAdminService`, FPV DTO/request callers.
- **Залежності:** `TASK-011`, повний call-chain inventory. **Приймання/перевірки:** bulk update/delete не обходить inventory invariant; omitted/empty/rollback scenarios покриті tests.
- **Регресія/складність:** висока/висока. **Відкат:** повернення bulk path вимагає відновити узгоджений side effect та окремого balance reconcile.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-004` → `TASK-055`
- `Q-005` → `TASK-056`
- `Q-010` → `TASK-061`
- `TASK-003` → `TASK-004`
- `TASK-011` → `TASK-012`
- `TASK-049` → `TASK-050`

### Пов’язані ARCH-ID

`ARCH-004`, `ARCH-005`, `ARCH-013`.

### Уточнення власника щодо меж залежностей

Власник уточнив: правила FPV погоджуються окремо від Q-005 (Backlog TASK-056); питання FPV-обліку залишаються відкритими в Q-004 (TASK-055). Q-010 (TASK-061) блокує лише FPV-зміни зв’язків, а не всю картку. Перш ніж торкатися цих змін, потрібне рішення Q-010.

Це уточнення меж блокування, а не відповідь на бізнес-питання чи дозвіл на реалізацію; інші передумови та окремі дозволи зберігаються. Історична цитата вище не є актуальним графом.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 bulk update/delete не обходить inventory invariant; omitted/empty/rollback scenarios покриті tests.
<!-- AC:END -->
