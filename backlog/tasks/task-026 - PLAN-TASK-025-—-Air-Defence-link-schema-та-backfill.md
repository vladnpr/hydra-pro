---
id: TASK-026
title: PLAN TASK-025 — Air Defence link schema та backfill
status: To Do
assignee: []
created_date: '2026-12-08T15:11:10Z'
updated_date: '2026-12-08T16:16:38Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-058
  - TASK-064
  - TASK-003
  - TASK-025
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 26000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-025`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `007,017` / `P1` / `BLOCKED` до `Q-007/Q-013`, `002`, backup та дозволу. **Мета/файли:** forward link для Air Defence; стару migration `2026_03_23_171200_create_air_defence_flights_table.php` не редагувати, якщо застосована; нова migration/model/repository.
- **Залежності:** зв’язок, історичне джерело, `TASK-024`. **Приймання/перевірки:** matched/unmatched/ambiguous rows звітні; жоден неоднозначний backfill не вигадується; synthetic rehearsal/counts/restore.
- **Регресія/складність:** висока/висока. **Відкат:** forward fix або перевірений restore; code revert не відновлює зв’язки.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-007` → `TASK-058`
- `Q-013` → `TASK-064`
- `TASK-002` → `TASK-003`
- `TASK-024` → `TASK-025`
- `TASK-025` → `TASK-026`

### Умовний зв’язок із питанням власника

За `OPEN_QUESTIONS.md` Q-009 може впливати на вихідний TASK-025; це можливий вплив, а не безумовний блокер. `Q-009` → `TASK-060`.

### Пов’язані ARCH-ID

`ARCH-007`, `ARCH-017`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 matched/unmatched/ambiguous rows звітні; жоден неоднозначний backfill не вигадується; synthetic rehearsal/counts/restore.
<!-- AC:END -->
