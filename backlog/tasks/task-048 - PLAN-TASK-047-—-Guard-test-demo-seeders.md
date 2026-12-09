---
id: TASK-048
title: PLAN TASK-047 — Guard test/demo seeders
status: To Do
assignee: []
created_date: '2026-12-08T15:11:13Z'
updated_date: '2026-12-08T16:16:41Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p2-medium
milestone: m-3
dependencies:
  - TASK-069
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 48000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-047`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `022` / `P2` / `BLOCKED` до `Q-018`, `TASK-002`. **Мета/файли:** fail-closed environment guard; `DatabaseSeeder.php`, `AirDefenceStatisticsSeeder.php`, factory/tests; окремо від runbook.
- **Залежності:** дозволені середовища. **Приймання/перевірки:** невідоме/non-test env не запускає fixtures; synthetic guard tests без реальних connections.
- **Регресія/складність:** висока/низька. **Відкат:** revert guard тільки якщо є інший перевірений fail-closed контроль.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-018` → `TASK-069`
- `TASK-002` → `TASK-003`
- `TASK-047` → `TASK-048`

### Пов’язані ARCH-ID

`ARCH-022`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 невідоме/non-test env не запускає fixtures; synthetic guard tests без реальних connections.
<!-- AC:END -->
