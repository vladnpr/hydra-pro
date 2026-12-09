---
id: TASK-029
title: PLAN TASK-028 — Lifecycle зміни типу позиції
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
  - TASK-052
  - TASK-060
  - TASK-004
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 29000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-028`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `009` / `P1` / `BLOCKED` до `Q-009/Q-001`, `TASK-003`. **Мета/файли:** реалізувати погоджену заборону або окремий перехід; `CombatShiftsAdminService`, `CombatShift`, update DTO/requests.
- **Залежності:** тип/ресурс/авторизація. **Приймання/перевірки:** stale type не вибирає старий pivot; tests зміни/відмови й зв’язків.
- **Регресія/складність:** висока/середня. **Відкат:** data reconcile окремо від code revert.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-001` → `TASK-052`
- `Q-009` → `TASK-060`
- `TASK-003` → `TASK-004`
- `TASK-028` → `TASK-029`

### Пов’язані ARCH-ID

`ARCH-009`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 stale type не вибирає старий pivot; tests зміни/відмови й зв’язків.
<!-- AC:END -->
