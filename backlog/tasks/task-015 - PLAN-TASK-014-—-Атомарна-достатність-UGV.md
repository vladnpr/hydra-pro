---
id: TASK-015
title: PLAN TASK-014 — Атомарна достатність UGV
status: To Do
assignee: []
created_date: '2026-12-08T15:11:09Z'
updated_date: '2026-12-08T16:16:36Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p0-critical
milestone: m-2
dependencies:
  - TASK-056
  - TASK-004
  - TASK-006
  - TASK-043
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 15000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-014`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `005` / `P0` / `BLOCKED` до `TASK-003`, `Q-005`, `TASK-005/TASK-042`. **Мета/файли:** атомарна витрата для race; `UgvRaceController` і ресурсне persistence.
- **Залежності:** нестача policy, isolated MySQL. **Приймання/перевірки:** достатність і rollback в одній транзакції; synthetic concurrent/shortage tests після дозволу.
- **Регресія/складність:** висока/середня. **Відкат:** revert code; data reconcile окремо.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-005` → `TASK-056`
- `TASK-003` → `TASK-004`
- `TASK-005` → `TASK-006`
- `TASK-014` → `TASK-015`
- `TASK-042` → `TASK-043`

### Пов’язані ARCH-ID

`ARCH-005`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 достатність і rollback в одній транзакції; synthetic concurrent/shortage tests після дозволу.
<!-- AC:END -->
