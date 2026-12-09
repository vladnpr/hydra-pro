---
id: TASK-036
title: PLAN TASK-035 — Локальне виділення одного lifecycle use case
status: To Do
assignee: []
created_date: '2026-12-08T15:11:11Z'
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
  - TASK-004
  - TASK-012
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 36000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-035`; фаза: `Phase 4`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `013` / `P2` / `BLOCKED` до `TASK-003`, `TASK-011`, доказу користі й `Q-019`. **Мета/файли:** виділити лише один конкретний use case з `CombatShiftsAdminService`; новий local service лише за потреби.
- **Залежності:** стабільні межі та відсутність подвійного FPV side effect. **Приймання/перевірки:** напрям залежностей локальний, межі транзакції незмінні; unit/feature/container tests.
- **Регресія/складність:** середня/середня. **Відкат:** revert extraction і bindings разом.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-019` → `TASK-070`
- `TASK-003` → `TASK-004`
- `TASK-011` → `TASK-012`
- `TASK-035` → `TASK-036`

### Пов’язані ARCH-ID

`ARCH-013`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 напрям залежностей локальний, межі транзакції незмінні; unit/feature/container tests.
<!-- AC:END -->
