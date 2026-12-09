---
id: TASK-042
title: PLAN TASK-041 — View composer lifetime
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
  - TASK-067
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 42000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-041`; фаза: `Phase 5`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `021` / `P2` / `BLOCKED` до підтвердження runtime та `Q-016`. **Мета/файли:** `AppServiceProvider.php` і relevant views; виправляти лише відтворене повторне використання/обчислення.
- **Залежності:** не стверджувати витік без відтворення. **Приймання/перевірки:** user state не перетікає в підтвердженому runtime; два synthetic послідовні запити/query-count test.
- **Регресія/складність:** середня/низька. **Відкат:** revert cache scope change після runtime recheck.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-016` → `TASK-067`
- `TASK-041` → `TASK-042`

### Пов’язані ARCH-ID

`ARCH-021`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 user state не перетікає в підтвердженому runtime; два synthetic послідовні запити/query-count test.
<!-- AC:END -->
