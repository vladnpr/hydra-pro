---
id: TASK-012
title: PLAN TASK-011 — Явна транзакційна FPV-операція
status: To Do
assignee: []
created_date: '2026-12-08T15:11:09Z'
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
  - TASK-055
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 12000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-011`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `004,005,013` / `P0` / `BLOCKED` до `TASK-003`, `Q-004`, FPV частин `Q-005/Q-010`. **Мета/файли:** реалізувати локальну транзакційну операцію й перевести на неї `FpvFlightOperationsController` як перший write path; `CombatShiftFlight`, `FpvFlightOperationsController`, FPV operation/service.
- **Залежності:** погоджені missing-list/stock/delete/restore правила. **Подальші кроки:** `TASK-049` переведе bulk sync, `TASK-050` прибере дубльовані events після переходу callers. **Приймання/перевірки:** перший path має один транзакційний side effect, omitted≠empty за рішенням, rollback зберігає інваріант; create/update/shortage tests, concurrent MySQL тільки після дозволу.
- **Регресія/складність:** висока/висока. **Відкат:** code revert не виправляє баланс; потрібен окремий погоджений reconcile/forward fix.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-004` → `TASK-055`
- `Q-005` → `TASK-056`
- `Q-010` → `TASK-061`
- `TASK-003` → `TASK-004`
- `TASK-011` → `TASK-012`
- `TASK-049` → `TASK-050`
- `TASK-050` → `TASK-051`

### Пов’язані ARCH-ID

`ARCH-004`, `ARCH-005`, `ARCH-013`.

### Уточнення власника щодо меж залежностей

Власник уточнив: нестача FPV погоджується окремо від Q-005 (Backlog TASK-056); Q-004 (TASK-055) містить відкриті питання FPV-обліку. Q-010 (TASK-061) блокує лише FPV-зміни зв’язків, а не всю картку. Перш ніж торкатися цих змін, потрібне рішення Q-010.

Це уточнення меж блокування, а не відповідь на бізнес-питання чи дозвіл на реалізацію; інші передумови та окремі дозволи зберігаються. Історична цитата вище не є актуальним графом.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 перший path має один транзакційний side effect, omitted≠empty за рішенням, rollback зберігає інваріант; create/update/shortage tests, concurrent MySQL тільки після дозволу.
<!-- AC:END -->
