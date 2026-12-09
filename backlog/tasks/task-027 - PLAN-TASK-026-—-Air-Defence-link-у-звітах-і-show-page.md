---
id: TASK-027
title: PLAN TASK-026 — Air Defence link у звітах і show page
status: To Do
assignee: []
created_date: '2026-12-08T15:11:11Z'
updated_date: '2026-12-08T16:16:38Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-058
  - TASK-059
  - TASK-026
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 27000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-026`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `007,008` / `P1` / `BLOCKED` до `025`, `Q-008`. **Мета/файли:** `ADShiftDataRepository`, `AirDefenceReportStrategy`, `CombatShiftDTO`, `admin/air_defence/combat_shifts/show.blade.php` використовують погоджену зміну.
- **Залежності:** `025`, report semantics. **Приймання/перевірки:** політ показаний лише у своєму погодженому контексті; tests overlapping periods/positions/orphans.
- **Регресія/складність:** висока/середня. **Відкат:** revert readers; schema/data окремо.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-007` → `TASK-058`
- `Q-008` → `TASK-059`
- `TASK-025` → `TASK-026`
- `TASK-026` → `TASK-027`

### Пов’язані ARCH-ID

`ARCH-007`, `ARCH-008`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 політ показаний лише у своєму погодженому контексті; tests overlapping periods/positions/orphans.
<!-- AC:END -->
