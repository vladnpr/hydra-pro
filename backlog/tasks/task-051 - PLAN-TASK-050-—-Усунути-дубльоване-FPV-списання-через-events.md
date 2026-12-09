---
id: TASK-051
title: PLAN TASK-050 — Усунути дубльоване FPV списання через events
status: To Do
assignee: []
created_date: '2026-12-08T15:11:13Z'
updated_date: '2026-12-09T07:50:05Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p0-critical
milestone: m-2
dependencies:
  - TASK-012
  - TASK-050
  - TASK-055
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 51000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-050`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `004,005,013` / `P0` / `BLOCKED` до `TASK-011`, `TASK-049`, усіх write-path tests і `Q-004/Q-005`. **Мета/файли:** після міграції callers прибрати/звузити `CombatShiftFlight` events, що повторюють явну операцію; `app/Models/CombatShiftFlight.php` і підтверджені callers.
- **Залежності:** всі FPV write paths інвентаризовані та переведені. **Приймання/перевірки:** один і лише один stock effect при create/update/delete/restore; regression matrix та fail/rollback tests.
- **Регресія/складність:** висока/середня. **Відкат:** revert events тільки разом із відповідними callers; balance repair — окреме погоджене завдання.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-004` → `TASK-055`
- `Q-005` → `TASK-056`
- `TASK-011` → `TASK-012`
- `TASK-049` → `TASK-050`
- `TASK-050` → `TASK-051`

### Пов’язані ARCH-ID

`ARCH-004`, `ARCH-005`, `ARCH-013`.

### Уточнення власника щодо меж залежностей

Власник уточнив: правила FPV погоджуються окремо від Q-005 (Backlog TASK-056); питання FPV-обліку залишаються відкритими в Q-004 (TASK-055).

Це уточнення меж блокування, а не відповідь на бізнес-питання чи дозвіл на реалізацію; інші передумови та окремі дозволи зберігаються. Історична цитата вище не є актуальним графом.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 один і лише один stock effect при create/update/delete/restore; regression matrix та fail/rollback tests.
<!-- AC:END -->
