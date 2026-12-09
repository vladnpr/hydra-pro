---
id: TASK-044
title: PLAN TASK-043 — FPV file soft-delete/recovery
status: To Do
assignee: []
created_date: '2026-12-08T15:11:12Z'
updated_date: '2026-12-08T16:16:40Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-053
  - TASK-054
  - TASK-003
  - TASK-012
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 44000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-043`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `011` / `P1` / `BLOCKED` до `Q-002/Q-003`, `TASK-011`, `TASK-002`. **Мета/файли:** погоджена FPV file delete/restore policy; `FpvFlightOperationsController`, FPV storage/model.
- **Залежності:** retention/access policy. **Приймання/перевірки:** soft delete не робить непогоджений purge, file/record узгоджені; fake storage, DB rollback, restore tests.
- **Регресія/складність:** висока/середня. **Відкат:** code revert і окрема file inventory/restore процедура.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-002` → `TASK-053`
- `Q-003` → `TASK-054`
- `TASK-002` → `TASK-003`
- `TASK-011` → `TASK-012`
- `TASK-043` → `TASK-044`

### Пов’язані ARCH-ID

`ARCH-011`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 soft delete не робить непогоджений purge, file/record узгоджені; fake storage, DB rollback, restore tests.
<!-- AC:END -->
