---
id: TASK-009
title: PLAN TASK-008 — Record-level доступ Vampire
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
ordinal: 9000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-008`; фаза: `Phase 1`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `001` / `P0` / `BLOCKED` до `TASK-003`, `Q-001`. **Мета/файли:** вирівняти plan/flight authorization для всіх actions; `app/Http/Controllers/Vampire/VampireFlightController.php`, requests/policy/routes за потреби.
- **Залежності:** matrix; UGV винесено в `042`. **Приймання/перевірки:** ownership відповідає узгодженим правилам; Vampire feature matrix CRUD/foreign IDs.
- **Регресія/складність:** висока/середня. **Відкат:** revert після перевірки законних workflow.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-001` → `TASK-052`
- `TASK-003` → `TASK-004`
- `TASK-008` → `TASK-009`

### Пов’язані ARCH-ID

`ARCH-001`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 ownership відповідає узгодженим правилам; Vampire feature matrix CRUD/foreign IDs.
<!-- AC:END -->
