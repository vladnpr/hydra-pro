---
id: TASK-004
title: PLAN TASK-003 — Characterization-тести критичних сценаріїв
status: To Do
assignee: []
created_date: '2026-12-08T15:11:08Z'
updated_date: '2026-12-19T13:51:15Z'
labels:
  - refactoring-roadmap
  - phase-0
  - source-blocked
  - approval-required
  - p0-critical
milestone: m-0
dependencies:
  - TASK-062
  - TASK-063
  - TASK-003
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 4000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-003`; фаза: `Phase 0`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `001,004–008,016` / `P0` / `BLOCKED` до `TASK-002`. **Мета/межі/файли:** малі позитивні/негативні тести доступу, обліку, переходів і звітів; `tests/Feature/*`, `tests/Unit/*`, наявні dashboard/report tests; тести не узаконюють дефект як норму.
- **Залежності:** `TASK-002`, ізольовані fixtures. **Приймання/перевірки:** кожен тест позначає characterization поточної поведінки, а не затверджує бізнес-правило; target assertions — лише після відповідного рішення власника; rollback/відмова покриті у дозволеному середовищі.
- **Регресія/складність:** середня/висока. **Відкат:** прибрати тільки додані tests/fixtures.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-011` → `TASK-062`
- `Q-012` → `TASK-063`
- `TASK-002` → `TASK-003`
- `TASK-003` → `TASK-004`

### Пов’язані ARCH-ID

`ARCH-001`, `ARCH-004`, `ARCH-005`, `ARCH-006`, `ARCH-007`, `ARCH-008`, `ARCH-016`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 кожен тест позначає characterization поточної поведінки, а не затверджує бізнес-правило; target assertions — лише після відповідного рішення власника; rollback/відмова покриті у дозволеному середовищі.
<!-- AC:END -->

## Comments

<!-- COMMENTS:BEGIN -->
author: Junie
created: 2026-12-19T13:51:15Z

---

Q-012 / TASK-063: власник обрав варіант окремої одноразової СУБД або схеми для кожного запуску; остаточне погодження і технічні деталі ще потребують уточнення. Залежність від TASK-063 збережено. Це не підтвердження ізоляції та не дозвіл на запуск; залишаються інші залежності, зокрема Q-011 / TASK-062 і TASK-003 (вихідний TASK-002).

---
<!-- COMMENTS:END -->
