---
id: TASK-005
title: PLAN TASK-004 — Whitelist полів Vampire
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
ordinal: 5000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-004`; фаза: `Phase 1`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `003` / `P1` / `BLOCKED` до `TASK-002`. **Мета/файли:** записувати лише validated поля й задавати `combat_shift_id`/`video_path` сервером; `app/Http/Controllers/Vampire/VampireFlightController.php`, відповідні Requests, `app/Models/VampireFlight.php`.
- **Залежності:** без рішення ролей. **Приймання/перевірки:** службові payload fields не змінюються; feature tests create/update та allow/deny field.
- **Регресія/складність:** середня/низька. **Відкат:** revert коду; без data migration.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `TASK-002` → `TASK-003`
- `TASK-004` → `TASK-005`

### Пов’язані ARCH-ID

`ARCH-003`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 службові payload fields не змінюються; feature tests create/update та allow/deny field.
<!-- AC:END -->
