---
id: TASK-014
title: PLAN TASK-013 — Атомарна достатність Vampire
status: To Do
assignee: []
created_date: '2026-12-08T15:11:09Z'
updated_date: '2026-12-08T16:16:36Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p0-critical
milestone: m-2
dependencies:
  - TASK-056
  - TASK-003
  - TASK-004
  - TASK-005
  - TASK-009
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 14000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-013`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `005` / `P0` / `BLOCKED` до `TASK-003`, `Q-005`, доступу Vampire. **Мета/файли:** атомарне обмеження ammunition; `VampireFlightController`, resource persistence.
- **Залежності:** правила нестачі, `TASK-004`, `TASK-008`, `TASK-002`. **Приймання/перевірки:** немає часткового польоту при помилці; synthetic достатньо/нестача/retry/rollback tests.
- **Регресія/складність:** висока/середня. **Відкат:** revert коду та окремий data reconcile за потреби.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-005` → `TASK-056`
- `TASK-002` → `TASK-003`
- `TASK-003` → `TASK-004`
- `TASK-004` → `TASK-005`
- `TASK-008` → `TASK-009`
- `TASK-013` → `TASK-014`

### Пов’язані ARCH-ID

`ARCH-005`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 немає часткового польоту при помилці; synthetic достатньо/нестача/retry/rollback tests.
<!-- AC:END -->
