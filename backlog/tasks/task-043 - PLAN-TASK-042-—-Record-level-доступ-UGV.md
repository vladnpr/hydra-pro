---
id: TASK-043
title: PLAN TASK-042 — Record-level доступ UGV
status: To Do
assignee: []
created_date: '2026-12-08T15:11:12Z'
updated_date: '2026-12-09T07:50:06Z'
labels:
  - refactoring-roadmap
  - phase-1
  - source-blocked
  - approval-required
  - p0-critical
milestone: m-1
dependencies:
  - TASK-004
  - TASK-006
  - TASK-052
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 43000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-042`; фаза: `Phase 1`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `001` / `P0` / `BLOCKED` до `TASK-003`, `Q-001`. **Мета/файли:** окремо від Vampire авторизувати UGV plans/races; `UgvRaceController`, `UgvCombatShiftController`, requests/policy.
- **Залежності:** `TASK-005` — whitelist окремо. **Приймання/перевірки:** кожна дія відповідає матриці; UGV feature matrix positive/foreign/wrong-type IDs.
- **Регресія/складність:** висока/середня. **Відкат:** revert access changes після оцінки workflow.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-001` → `TASK-052`
- `TASK-003` → `TASK-004`
- `TASK-005` → `TASK-006`
- `TASK-042` → `TASK-043`

### Пов’язані ARCH-ID

`ARCH-001`.

### Уточнення власника щодо меж залежностей

Власник уточнив: вихідний TASK-005 (Backlog TASK-006, whitelist UGV) є обов’язковою передумовою всього вихідного TASK-042; відповідне формальне ребро додано.

Це уточнення меж блокування, а не відповідь на бізнес-питання чи дозвіл на реалізацію; інші передумови та окремі дозволи зберігаються. Історична цитата вище не є актуальним графом.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 кожна дія відповідає матриці; UGV feature matrix positive/foreign/wrong-type IDs.
<!-- AC:END -->
