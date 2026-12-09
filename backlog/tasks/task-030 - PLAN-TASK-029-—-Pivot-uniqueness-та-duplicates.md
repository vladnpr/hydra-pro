---
id: TASK-030
title: PLAN TASK-029 — Pivot uniqueness та duplicates
status: To Do
assignee: []
created_date: '2026-12-08T15:11:11Z'
updated_date: '2026-12-09T07:50:06Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-003
  - TASK-061
  - TASK-064
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 30000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-029`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `010` / `P1` / `BLOCKED` до `Q-010/Q-013`, `TASK-002`. **Мета/файли:** перевірити пізніші migrations, визначити unique key/reconcile; pivot migrations, models/services.
- **Залежності:** duplicate policy/history/backup. **Приймання/перевірки:** duplicate inventory і рішення; database invariant відповідає правилу; synthetic + concurrent MySQL rehearsal.
- **Регресія/складність:** висока/висока. **Відкат:** backup restore або forward fix; не зливати зв’язки навмання.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-004` → `TASK-055`
- `Q-010` → `TASK-061`
- `Q-013` → `TASK-064`
- `TASK-002` → `TASK-003`
- `TASK-029` → `TASK-030`

### Пов’язані ARCH-ID

`ARCH-010`.

### Уточнення власника щодо меж залежностей

Власник уточнив: Q-004 (Backlog TASK-055) блокує лише зміни унікальності, що залежать від семантики FPV; до таких змін потрібне рішення Q-004.

Це уточнення меж блокування, а не відповідь на бізнес-питання чи дозвіл на реалізацію; інші передумови та окремі дозволи зберігаються. Історична цитата вище не є актуальним графом.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 duplicate inventory і рішення; database invariant відповідає правилу; synthetic + concurrent MySQL rehearsal.
<!-- AC:END -->
