---
id: TASK-032
title: PLAN TASK-031 — Recon file upload/replace compensation
status: To Do
assignee: []
created_date: '2026-12-08T15:11:11Z'
updated_date: '2026-12-08T16:16:38Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-053
  - TASK-054
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 32000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-031`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `011` / `P1` / `BLOCKED` до `Q-002/Q-003`, `TASK-002`. **Мета/файли:** staging/compensation для Recon DB+file lifecycle, не retention; `ReconFlightController`, storage service.
- **Залежності:** storage/privacy policy. **Приймання/перевірки:** DB failure не губить old file, orphan new file виявляється; fake storage/DB failure tests.
- **Регресія/складність:** висока/середня. **Відкат:** code revert плюс затверджена orphan/restore процедура.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-002` → `TASK-053`
- `Q-003` → `TASK-054`
- `TASK-002` → `TASK-003`
- `TASK-031` → `TASK-032`

### Пов’язані ARCH-ID

`ARCH-011`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 DB failure не губить old file, orphan new file виявляється; fake storage/DB failure tests.
<!-- AC:END -->
