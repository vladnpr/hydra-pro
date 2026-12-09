---
id: TASK-049
title: PLAN TASK-048 — Dashboard projection за виміряною потребою
status: To Do
assignee: []
created_date: '2026-12-08T15:11:13Z'
updated_date: '2026-12-08T16:16:41Z'
labels:
  - refactoring-roadmap
  - phase-4
  - source-blocked
  - approval-required
  - p2-medium
milestone: m-4
dependencies:
  - TASK-070
  - TASK-039
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 49000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-048`; фаза: `Phase 4`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `013` / `P2` / `BLOCKED` до `038`, `Q-019`. **Мета/файли:** окремо виділити лише доведений dashboard query; `CombatShiftsAdminService`, `CombatShiftDTO`, `DashboardFilterTest`.
- **Залежності:** baseline та стабільні filter semantics. **Приймання/перевірки:** query/collection обмежені потрібними даними, результати не змінені непогоджено; tests і synthetic baseline.
- **Регресія/складність:** середня/середня. **Відкат:** revert projection/service extraction.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-019` → `TASK-070`
- `TASK-038` → `TASK-039`
- `TASK-048` → `TASK-049`

### Пов’язані ARCH-ID

`ARCH-013`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 query/collection обмежені потрібними даними, результати не змінені непогоджено; tests і synthetic baseline.
<!-- AC:END -->
