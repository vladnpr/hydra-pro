---
id: TASK-035
title: PLAN TASK-034 — Прибрати I/O з DTO mapping
status: To Do
assignee: []
created_date: '2026-12-08T15:11:11Z'
updated_date: '2026-12-08T16:16:39Z'
labels:
  - refactoring-roadmap
  - phase-4
  - source-blocked
  - approval-required
  - p2-medium
milestone: m-4
dependencies:
  - TASK-070
  - TASK-004
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 35000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-034`; фаза: `Phase 4`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `013` / `P2` / `BLOCKED` до `003` і стабілізації reports. **Мета/файли:** `CombatShiftDTO`, `CombatShiftsAdminService`, конкретні query repositories; перенести I/O з mapping без зміни output contract.
- **Залежності:** characterization output. **Приймання/перевірки:** mapping не робить прихованих запитів і поля сумісні; output/query-count tests на synthetic dataset.
- **Регресія/складність:** середня/середня. **Відкат:** revert read/mapping code.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-019` → `TASK-070`
- `TASK-003` → `TASK-004`
- `TASK-034` → `TASK-035`

### Пов’язані ARCH-ID

`ARCH-013`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 mapping не робить прихованих запитів і поля сумісні; output/query-count tests на synthetic dataset.
<!-- AC:END -->
