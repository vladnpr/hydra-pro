---
id: TASK-008
title: PLAN TASK-007 — Record-level доступ Recon
status: To Do
assignee: []
created_date: '2026-12-08T15:11:09Z'
updated_date: '2026-12-08T16:16:35Z'
labels:
  - refactoring-roadmap
  - phase-1
  - source-blocked
  - approval-required
  - p0-critical
milestone: m-1
dependencies:
  - TASK-052
  - TASK-004
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 8000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-007`; фаза: `Phase 1`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `001` / `P0` / `BLOCKED` до `TASK-003`, `Q-001`. **Мета/файли:** перевіряти flight/drone/`combat_shift_id` при edit/finish/delete/stock actions; `app/Http/Controllers/Recon/ReconFlightController.php`, `ReconCombatShiftsController.php`, requests/policies.
- **Залежності:** `Q-001`; координувати `TASK-012`. **Приймання/перевірки:** інший тип/чужий ID/роль відхиляється за матрицею; feature matrix для дозволених і заборонених дій.
- **Регресія/складність:** висока/середня. **Відкат:** revert access checks після review workflow.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-001` → `TASK-052`
- `TASK-003` → `TASK-004`
- `TASK-007` → `TASK-008`
- `TASK-012` → `TASK-013`

### Пов’язані ARCH-ID

`ARCH-001`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 інший тип/чужий ID/роль відхиляється за матрицею; feature matrix для дозволених і заборонених дій.
<!-- AC:END -->
