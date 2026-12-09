---
id: TASK-028
title: PLAN TASK-027 — Автор зміни й учасники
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
  - TASK-060
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 28000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-027`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `009` / `P1` / `BLOCKED` до `Q-009`, `TASK-002`. **Мета/файли:** узгодити author vs pivot participants і report reader; `CombatShift`, `CombatShiftsAdminService`, `CombatShiftsRepository`, нова migration лише за потреби.
- **Залежності:** source of truth і історичний reconcile. **Приймання/перевірки:** авторство/членство не змішуються; reader читає canonical source; synthetic legacy tests.
- **Регресія/складність:** висока/висока. **Відкат:** data change — тільки forward fix/backup restore.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-009` → `TASK-060`
- `TASK-002` → `TASK-003`
- `TASK-027` → `TASK-028`

### Пов’язані ARCH-ID

`ARCH-009`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 авторство/членство не змішуються; reader читає canonical source; synthetic legacy tests.
<!-- AC:END -->
