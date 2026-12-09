---
id: TASK-037
title: PLAN TASK-036 — Оцінка одного CRUD intermediary
status: To Do
assignee: []
created_date: '2026-12-08T15:11:12Z'
updated_date: '2026-12-08T16:16:39Z'
labels:
  - refactoring-roadmap
  - phase-4
  - source-blocked
  - approval-required
  - p2-medium
milestone: m-4
dependencies:
  - TASK-070
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 37000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-036`; фаза: `Phase 4`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `014` / `P2` / `BLOCKED` до `Q-019` і caller inventory. **Мета/файли:** лише drone path: `DronesAdminService`, `EloquentDroneRepository`, interfaces/bindings/callers.
- **Залежності:** рішення за доказами, не масове видалення. **Приймання/перевірки:** documented keep/remove; якщо змінено, caller/container/validation тести й static call-site search.
- **Регресія/складність:** низька/низька. **Відкат:** повернути class/bindings/adapters.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-019` → `TASK-070`
- `TASK-036` → `TASK-037`

### Пов’язані ARCH-ID

`ARCH-014`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 documented keep/remove; якщо змінено, caller/container/validation тести й static call-site search.
<!-- AC:END -->
