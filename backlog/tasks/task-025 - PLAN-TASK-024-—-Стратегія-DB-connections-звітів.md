---
id: TASK-025
title: PLAN TASK-024 — Стратегія DB connections звітів
status: To Do
assignee: []
created_date: '2026-12-08T15:11:10Z'
updated_date: '2026-12-08T16:16:38Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-062
  - TASK-002
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 25000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-024`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `015` / `P1` / `BLOCKED` до `Q-011`, `TASK-001/TASK-002`. **Мета/файли:** узгодити models/report connection й dialect; `config/database.php`, `CombatShiftsRepository`, `ADShiftDataRepository`, `DutyReportShiftFlightsTest`.
- **Залежності:** engine/named connection decision. **Приймання/перевірки:** connection contract явний, тест не маскує MySQL як SQLite; integration test на узгодженій ізольованій СУБД після дозволу.
- **Регресія/складність:** висока/середня. **Відкат:** revert config/code.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-011` → `TASK-062`
- `TASK-001` → `TASK-002`
- `TASK-002` → `TASK-003`
- `TASK-024` → `TASK-025`

### Пов’язані ARCH-ID

`ARCH-015`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 connection contract явний, тест не маскує MySQL як SQLite; integration test на узгодженій ізольованій СУБД після дозволу.
<!-- AC:END -->
