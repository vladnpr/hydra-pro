---
id: TASK-021
title: PLAN TASK-020 — Air Defence loss report value
status: To Do
assignee: []
created_date: '2026-12-08T15:11:10Z'
updated_date: '2026-12-08T16:16:37Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p1-high
milestone: m-2
dependencies:
  - TASK-057
  - TASK-059
  - TASK-004
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 21000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-020`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `008` / `P1` / `BLOCKED` до `Q-006/Q-008`, `TASK-003`. **Мета/файли:** canonical result value у `AirDefenceCombatShiftController`, `AirDefenceFlightStoreRequest`, DTO/view.
- **Залежності:** допустимі result values. **Приймання/перевірки:** validation/storage/report однакові; feature tests для всіх allowed values.
- **Регресія/складність:** середня/низька. **Відкат:** revert code; history не переписувати.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-006` → `TASK-057`
- `Q-008` → `TASK-059`
- `TASK-003` → `TASK-004`
- `TASK-020` → `TASK-021`

### Пов’язані ARCH-ID

`ARCH-008`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 validation/storage/report однакові; feature tests для всіх allowed values.
<!-- AC:END -->
