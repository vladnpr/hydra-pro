---
id: TASK-018
title: PLAN TASK-017 — Nullable БК і DTO у FPV-звіті
status: To Do
assignee: []
created_date: '2026-12-08T15:11:10Z'
updated_date: '2026-12-09T07:50:05Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p1-high
milestone: m-2
dependencies:
  - TASK-004
  - TASK-059
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 18000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-017`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `008` / `P1` / `BLOCKED` до `Q-008`, `TASK-003`. **Мета/файли:** узгодити nullable join і DTO, `FPVShiftDataRepository`, `FPVFlightDTO`.
- **Залежності:** nullable report semantics; `TASK-024` для DB integration. **Приймання/перевірки:** nullable row не губиться й не дає TypeError; synthetic nullable/non-null report totals.
- **Регресія/складність:** середня/середня. **Відкат:** revert query/DTO без data changes.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-008` → `TASK-059`
- `TASK-003` → `TASK-004`
- `TASK-017` → `TASK-018`
- `TASK-024` → `TASK-025`

### Пов’язані ARCH-ID

`ARCH-008`.

### Уточнення власника щодо меж залежностей

Власник уточнив: вихідний TASK-024 (Backlog TASK-025) потрібний лише для DB-інтеграції, а не є блокером усієї картки. Інтеграцію не виконувати до виконання цієї передумови та отримання необхідних дозволів.

Це уточнення меж блокування, а не відповідь на бізнес-питання чи дозвіл на реалізацію; інші передумови та окремі дозволи зберігаються. Історична цитата вище не є актуальним графом.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 nullable row не губиться й не дає TypeError; synthetic nullable/non-null report totals.
<!-- AC:END -->
