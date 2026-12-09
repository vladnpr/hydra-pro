---
id: TASK-024
title: PLAN TASK-023 — Контракт `BaseTypedCollection`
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
  - TASK-066
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 24000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-023`; фаза: `Phase 2`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `020` / `P2` / `BLOCKED` до `Q-015`, `002`. **Мета/файли:** type/object/null/subclass та виняток; `app/Collections/BaseTypedCollection.php`, subclasses, `tests/Unit`.
- **Залежності:** погоджений тип/exception contract. **Приймання/перевірки:** правильне очікуване повідомлення та дозволені/відмовлені типи; unit matrix.
- **Регресія/складність:** низька/низька. **Відкат:** revert після перевірки callers.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-015` → `TASK-066`
- `TASK-002` → `TASK-003`
- `TASK-023` → `TASK-024`

### Пов’язані ARCH-ID

`ARCH-020`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 правильне очікуване повідомлення та дозволені/відмовлені типи; unit matrix.
<!-- AC:END -->
