---
id: TASK-040
title: PLAN TASK-039 — Пакетування доведеного N+1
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
  - TASK-068
  - TASK-035
  - TASK-039
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 40000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-039`; фаза: `Phase 5`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `012` / `P2` / `BLOCKED` до `TASK-038`, `TASK-034`, semantic tests. **Мета/файли:** лише baseline-proven query path у `CombatShiftDTO`/`FPVReportStrategy`/repository.
- **Залежності:** виміряний hot path. **Приймання/перевірки:** query growth обмежений, output/period/nullable/sort незмінні; query-count і report comparison tests.
- **Регресія/складність:** середня/середня. **Відкат:** revert адресної оптимізації.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-017` → `TASK-068`
- `TASK-034` → `TASK-035`
- `TASK-038` → `TASK-039`
- `TASK-039` → `TASK-040`

### Пов’язані ARCH-ID

`ARCH-012`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 query growth обмежений, output/period/nullable/sort незмінні; query-count і report comparison tests.
<!-- AC:END -->
