---
id: TASK-010
title: PLAN TASK-009 — Download authorization/storage delivery
status: To Do
assignee: []
created_date: '2026-12-08T15:11:09Z'
updated_date: '2026-12-08T16:16:35Z'
labels:
  - refactoring-roadmap
  - phase-1
  - source-blocked
  - approval-required
  - p1-high
milestone: m-1
dependencies:
  - TASK-052
  - TASK-053
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 10000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-009`; фаза: `Phase 1`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `002` / `P1` / `BLOCKED` до `Q-001/Q-002`, deployment inspection і `TASK-002`. **Мета/файли:** контролювати кожен download, не мігрувати storage без плану; `routes/web.php`, `AppServiceProvider`, `FpvFlightOperationsController`, storage config.
- **Залежності:** access/privacy policy. **Приймання/перевірки:** download відповідає матриці, direct URL не обходить погоджену політику; authorized/denied tests та static storage review.
- **Регресія/складність:** висока/середня. **Відкат:** відновлювати лише погоджений handler; file migration має окремий restore plan.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-001` → `TASK-052`
- `Q-002` → `TASK-053`
- `TASK-002` → `TASK-003`
- `TASK-009` → `TASK-010`

### Пов’язані ARCH-ID

`ARCH-002`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 download відповідає матриці, direct URL не обходить погоджену політику; authorized/denied tests та static storage review.
<!-- AC:END -->
