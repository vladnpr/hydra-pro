---
id: TASK-013
title: PLAN TASK-012 — Атомарна достатність Recon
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
  - TASK-004
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 13000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-012`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `005` / `P0` / `BLOCKED` до `TASK-003`, `Q-005`. **Мета/файли:** атомарно перевірити залишок і запис; `ReconFlightController`, resource persistence.
- **Залежності:** нестача/return policy. **Приймання/перевірки:** shortage та concurrent update не лишають часткового запису; synthetic sufficient/insufficient/rollback tests.
- **Регресія/складність:** висока/висока. **Відкат:** revert code; дані лише погодженим reconcile.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-005` → `TASK-056`
- `TASK-003` → `TASK-004`
- `TASK-012` → `TASK-013`

### Пов’язані ARCH-ID

`ARCH-005`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 shortage та concurrent update не лишають часткового запису; synthetic sufficient/insufficient/rollback tests.
<!-- AC:END -->
