---
id: TASK-016
title: PLAN TASK-015 — Переходи результатів Recon
status: To Do
assignee: []
created_date: '2026-12-08T15:11:09Z'
updated_date: '2026-12-08T16:16:36Z'
labels:
  - refactoring-roadmap
  - phase-2
  - source-blocked
  - approval-required
  - p1-high
milestone: m-2
dependencies:
  - TASK-056
  - TASK-057
  - TASK-008
  - TASK-013
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 16000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-015`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `006` / `P1` / `BLOCKED` до `Q-006`, `Q-005`, `TASK-007/TASK-012`. **Мета/файли:** нормалізувати enum/value та обробити old/new result і ресурси в транзакції; `ReconFlight`, update request/controller.
- **Залежності:** погоджена таблиця переходів. **Приймання/перевірки:** кожен old→new, дрон/БК change і rollback має явний результат; матричні feature tests.
- **Регресія/складність:** висока/середня. **Відкат:** code revert лише після перевірки вже змінених ресурсів.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-005` → `TASK-056`
- `Q-006` → `TASK-057`
- `TASK-007` → `TASK-008`
- `TASK-012` → `TASK-013`
- `TASK-015` → `TASK-016`

### Пов’язані ARCH-ID

`ARCH-006`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 кожен old→new, дрон/БК change і rollback має явний результат; матричні feature tests.
<!-- AC:END -->
