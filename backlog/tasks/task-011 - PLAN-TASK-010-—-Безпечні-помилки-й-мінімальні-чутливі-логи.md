---
id: TASK-011
title: PLAN TASK-010 — Безпечні помилки й мінімальні чутливі логи
status: To Do
assignee: []
created_date: '2026-12-08T15:11:09Z'
updated_date: '2026-12-08T16:16:36Z'
labels:
  - refactoring-roadmap
  - phase-1
  - source-blocked
  - approval-required
  - p1-high
milestone: m-1
dependencies:
  - TASK-053
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 11000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-010`; фаза: `Phase 1`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `002` / `P1` / `BLOCKED` до `Q-002`, `TASK-002`. **Мета/файли:** не повертати exception detail/зайвий payload; `ReconFlightController`, exception/logging points.
- **Залежності:** вимоги до діагностики. **Приймання/перевірки:** безпечна відповідь і корисний non-sensitive context; feature response/log-context tests на synthetic payload.
- **Регресія/складність:** середня/низька. **Відкат:** revert response/logging code.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-002` → `TASK-053`
- `TASK-002` → `TASK-003`
- `TASK-010` → `TASK-011`

### Пов’язані ARCH-ID

`ARCH-002`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 безпечна відповідь і корисний non-sensitive context; feature response/log-context tests на synthetic payload.
<!-- AC:END -->
