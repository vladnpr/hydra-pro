---
id: TASK-039
title: PLAN TASK-038 — Синтетичний baseline запитів/пам’яті
status: To Do
assignee: []
created_date: '2026-12-08T15:11:12Z'
updated_date: '2026-12-08T16:16:39Z'
labels:
  - refactoring-roadmap
  - phase-5
  - source-blocked
  - approval-required
  - p2-medium
milestone: m-5
dependencies:
  - TASK-068
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 39000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-038`; фаза: `Phase 5`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `012` / `P2` / `BLOCKED` до `TASK-002`, `Q-017`, окремого дозволу. **Мета/файли:** reproducible measurements тільки на synthetic data; `tests/Performance` або локальний harness, report/dashboard query paths.
- **Залежності:** ізоляція, target SLO, permission. **Приймання/перевірки:** query count/latency/memory й dataset описані; запуск тільки в ізольованому дозволеному середовищі.
- **Регресія/складність:** середня/середня. **Відкат:** прибрати локальний harness/synthetic data за затвердженою процедурою.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-017` → `TASK-068`
- `TASK-002` → `TASK-003`
- `TASK-038` → `TASK-039`

### Пов’язані ARCH-ID

`ARCH-012`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 query count/latency/memory й dataset описані; запуск тільки в ізольованому дозволеному середовищі.
<!-- AC:END -->
