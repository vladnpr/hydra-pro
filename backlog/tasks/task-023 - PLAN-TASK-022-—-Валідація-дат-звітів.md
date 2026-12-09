---
id: TASK-023
title: PLAN TASK-022 — Валідація дат звітів
status: To Do
assignee: []
created_date: '2026-12-08T15:11:10Z'
updated_date: '2026-12-08T16:16:37Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p2-medium
milestone: m-2
dependencies:
  - TASK-065
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 23000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-022`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `018` / `P2` / `BLOCKED` до `Q-014`. **Мета/файли:** перевіряти date format/range/timezone до `Carbon::parse`; `DutyReportController`, `FpvCombatShiftController`, requests.
- **Залежності:** межі періодів/timezone. **Приймання/перевірки:** invalid/reversed dates дають validation response; boundary/timezone feature tests.
- **Регресія/складність:** низька/низька. **Відкат:** revert validation.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-014` → `TASK-065`
- `TASK-022` → `TASK-023`

### Пов’язані ARCH-ID

`ARCH-018`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 invalid/reversed dates дають validation response; boundary/timezone feature tests.
<!-- AC:END -->
