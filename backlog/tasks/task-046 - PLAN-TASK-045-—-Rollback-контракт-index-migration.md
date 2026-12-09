---
id: TASK-046
title: PLAN TASK-045 — Rollback контракт index migration
status: To Do
assignee: []
created_date: '2026-12-08T15:11:13Z'
updated_date: '2026-12-08T16:16:40Z'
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
ordinal: 46000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-045`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `017` / `P1` / `BLOCKED` до `Q-013`, `TASK-002`, migration history review. **Мета/файли:** оцінити `2026_03_22_210000_add_performance_indexes.php`; не змінювати застосовану історію, натомість нова forward strategy за потреби.
- **Залежності:** engine/backup/permission. **Приймання/перевірки:** downgrade або forward-only обмеження явно визначені; synthetic up/down rehearsal тільки після дозволу.
- **Регресія/складність:** висока/середня. **Відкат:** new forward migration чи verified restore, не покладатися на неправильний `down()`.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-013` → `TASK-064`
- `TASK-002` → `TASK-003`
- `TASK-045` → `TASK-046`

### Пов’язані ARCH-ID

`ARCH-017`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 downgrade або forward-only обмеження явно визначені; synthetic up/down rehearsal тільки після дозволу.
<!-- AC:END -->
