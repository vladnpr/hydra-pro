---
id: TASK-006
title: PLAN TASK-005 — Whitelist полів UGV
status: To Do
assignee: []
created_date: '2026-12-08T15:11:08Z'
updated_date: '2026-12-08T16:16:35Z'
labels:
  - refactoring-roadmap
  - phase-1
  - source-blocked
  - approval-required
  - p1-high
milestone: m-1
dependencies:
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 6000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-005`; фаза: `Phase 1`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `003` / `P1` / `BLOCKED` до `TASK-002`. **Мета/файли:** validated whitelist, без зміни ролей; `app/Http/Controllers/Ugv/UgvRaceController.php`, відповідні Requests, `app/Models/UgvRace.php`.
- **Залежності:** `TASK-002`, не матриця доступу. **Приймання/перевірки:** неперевірені ID/path не зберігаються; feature tests create/update та forged fields.
- **Регресія/складність:** середня/низька. **Відкат:** revert коду.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `TASK-002` → `TASK-003`
- `TASK-005` → `TASK-006`

### Пов’язані ARCH-ID

`ARCH-003`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 неперевірені ID/path не зберігаються; feature tests create/update та forged fields.
<!-- AC:END -->
