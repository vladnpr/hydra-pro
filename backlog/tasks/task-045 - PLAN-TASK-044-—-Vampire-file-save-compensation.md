---
id: TASK-045
title: PLAN TASK-044 — Vampire file save compensation
status: To Do
assignee: []
created_date: '2026-12-08T15:11:12Z'
updated_date: '2026-12-08T16:16:40Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-053
  - TASK-054
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 45000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-044`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `011` / `P1` / `BLOCKED` до `Q-002/Q-003`, `TASK-002`. **Мета/файли:** окремо узгодити Vampire file write і DB commit; `VampireFlightController`, storage service.
- **Залежності:** retention/storage policy. **Приймання/перевірки:** DB failure не залишає непов'язаний файл і не знищує old file до commit; synthetic storage/DB failure tests.
- **Регресія/складність:** середня/середня. **Відкат:** revert plus облік orphan files; не видаляти невідомі файли.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-002` → `TASK-053`
- `Q-003` → `TASK-054`
- `TASK-002` → `TASK-003`
- `TASK-044` → `TASK-045`

### Пов’язані ARCH-ID

`ARCH-011`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 DB failure не залишає непов'язаний файл і не знищує old file до commit; synthetic storage/DB failure tests.
<!-- AC:END -->
