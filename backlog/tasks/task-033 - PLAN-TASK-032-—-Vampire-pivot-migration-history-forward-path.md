---
id: TASK-033
title: PLAN TASK-032 — Vampire pivot migration history/forward path
status: To Do
assignee: []
created_date: '2026-12-08T15:11:11Z'
updated_date: '2026-12-08T16:16:39Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-064
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 33000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-032`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `017` / `P1` / `BLOCKED` до `Q-013`, `TASK-002`, backup та дозволу. **Мета/файли:** перевірити застосованість і джерело ammunition IDs; стару migration `2026_03_19_151500_create_vampire_flight_ammunition_table.php` аналізувати, не переписувати; нова forward migration за потреби.
- **Залежності:** owner history/reconcile decision. **Приймання/перевірки:** old/new/missing/ambiguous relationships класифіковані; synthetic rehearsal, counts і restore.
- **Регресія/складність:** висока/висока. **Відкат:** forward fix/verified restore; `down()` не обіцяє повернення втраченої історії.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-013` → `TASK-064`
- `TASK-002` → `TASK-003`
- `TASK-032` → `TASK-033`

### Пов’язані ARCH-ID

`ARCH-017`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 old/new/missing/ambiguous relationships класифіковані; synthetic rehearsal, counts і restore.
<!-- AC:END -->
