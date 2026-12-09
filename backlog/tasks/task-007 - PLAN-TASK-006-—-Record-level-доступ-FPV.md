---
id: TASK-007
title: PLAN TASK-006 — Record-level доступ FPV
status: To Do
assignee: []
created_date: '2026-12-08T15:11:08Z'
updated_date: '2026-12-08T16:16:35Z'
labels:
  - refactoring-roadmap
  - phase-1
  - source-blocked
  - approval-required
  - p0-critical
milestone: m-1
dependencies:
  - TASK-052
  - TASK-004
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 7000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-006`; фаза: `Phase 1`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `001` / `P0` / `BLOCKED` до `TASK-003`, `Q-001`, дозволеного test runtime. **Мета/файли:** кожна CRUD дія перевіряє зміну/політ, не тільки role/exists; `CombatShiftFlightStoreRequest`, `FpvFlightOperationsController`, `FpvFlightsController`, Policy/Gates.
- **Залежності:** погоджена ролі×дія×тип×членство×status matrix. **Приймання/перевірки:** позитивні та чужі/закриті ID cases для всіх endpoints.
- **Регресія/складність:** висока/середня. **Відкат:** revert тільки після перевірки допустимих workflow.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-001` → `TASK-052`
- `TASK-003` → `TASK-004`
- `TASK-006` → `TASK-007`

### Пов’язані ARCH-ID

`ARCH-001`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 позитивні та чужі/закриті ID cases для всіх endpoints.
<!-- AC:END -->
