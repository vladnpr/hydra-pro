---
id: TASK-002
title: PLAN TASK-001 — Специфікація ізоляції тестового середовища
status: To Do
assignee: []
created_date: '2026-12-08T15:11:08Z'
updated_date: '2026-12-08T16:16:34Z'
labels:
  - refactoring-roadmap
  - phase-0
  - source-ready
  - approval-required
  - p0-critical
milestone: m-0
dependencies: []
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 2000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-001`; фаза: `Phase 0`; початковий статус: `READY`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `016,015` / `P0` / `READY` (не дозвіл запускати). **Мета/межі/файли:** статично описати кожне default/named connection, синтетичні fixtures, fail-closed правила, заборонені середовища й дозволи; `phpunit.xml`, `config/database.php`, `tests/TestCase.php`, `.junie/docs/ai/TESTING.md`; підготувати `tests/TEST_ENVIRONMENT.md`, не виконувати команди.
- **Залежності:** немає. **Приймання/перевірки:** connection matrix, відповідальний і перевірка адреси/схеми до першого write, synthetic data та явний окремий дозвіл; лише static review.
- **Регресія/складність:** низька/низька. **Відкат:** повернути лише документ; дані не зачіпаються.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `TASK-001` → `TASK-002`

### Пов’язані ARCH-ID

`ARCH-016`, `ARCH-015`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 connection matrix, відповідальний і перевірка адреси/схеми до першого write, synthetic data та явний окремий дозвіл; лише static review.
<!-- AC:END -->
