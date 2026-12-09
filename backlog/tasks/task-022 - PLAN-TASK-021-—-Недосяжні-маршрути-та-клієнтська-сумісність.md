---
id: TASK-022
title: PLAN TASK-021 — Недосяжні маршрути та клієнтська сумісність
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
  - TASK-052
  - TASK-065
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 22000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-021`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `018` / `P2` / `BLOCKED` до `Q-014` і route client inventory. **Мета/файли:** перевірити `routes/web.php`, `AirDefenceCombatShiftController`, User controller, Blade links; вирішити implement/remove.
- **Залежності:** `reopen` policy та access matrix. **Приймання/перевірки:** кожен endpoint має реалізований контракт або видалений після caller review; route/HTTP tests.
- **Регресія/складність:** середня/низька. **Відкат:** відновити потрібний захищений route/action.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-001` → `TASK-052`
- `Q-014` → `TASK-065`
- `TASK-021` → `TASK-022`

### Пов’язані ARCH-ID

`ARCH-018`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 кожен endpoint має реалізований контракт або видалений після caller review; route/HTTP tests.
<!-- AC:END -->
