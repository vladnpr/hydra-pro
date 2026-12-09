---
id: TASK-041
title: PLAN TASK-040 — `EXPLAIN` та індекси за доказами
status: To Do
assignee: []
created_date: '2026-12-08T15:11:12Z'
updated_date: '2026-12-08T16:16:40Z'
labels:
  - refactoring-roadmap
  - phase-5
  - source-blocked
  - approval-required
  - p2-medium
milestone: m-5
dependencies:
  - TASK-062
  - TASK-068
  - TASK-025
  - TASK-039
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 41000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-040`; фаза: `Phase 5`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `012,015` / `P2` / `BLOCKED` до `TASK-038`, `TASK-024`, `Q-011`, MySQL isolation і дозволу. **Мета/файли:** оцінити конкретні report queries; нова forward migration лише за виміряною користю.
- **Залежності:** engine, benchmark, write cost/FK review. **Приймання/перевірки:** `EXPLAIN` та benchmark зафіксовані, recovery plan є; synthetic MySQL/rehearsal після дозволу.
- **Регресія/складність:** висока/середня. **Відкат:** forward migration чи verified restore; не довіряти неперевіреному `down()`.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-011` → `TASK-062`
- `Q-017` → `TASK-068`
- `TASK-024` → `TASK-025`
- `TASK-038` → `TASK-039`
- `TASK-040` → `TASK-041`

### Пов’язані ARCH-ID

`ARCH-012`, `ARCH-015`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 `EXPLAIN` та benchmark зафіксовані, recovery plan є; synthetic MySQL/rehearsal після дозволу.
<!-- AC:END -->
