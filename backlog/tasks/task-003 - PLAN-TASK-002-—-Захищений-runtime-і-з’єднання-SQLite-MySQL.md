---
id: TASK-003
title: PLAN TASK-002 — Захищений runtime і з’єднання SQLite/MySQL
status: To Do
assignee: []
created_date: '2026-12-08T15:11:08Z'
updated_date: '2026-12-19T14:03:04Z'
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
  - TASK-002
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
documentation:
  - tests/TEST_ENVIRONMENT.md
priority: high
ordinal: 3000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-002`; фаза: `Phase 0`; початковий статус: `BLOCKED`; початковий пріоритет: `P0` (Critical).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `015,016` / `P0` / `BLOCKED` до `TASK-001`, `Q-011/Q-012`, ізоляції всіх з’єднань і окремого дозволу. **Мета/межі/файли:** fail-closed test config та встановлення SQLite/реального ізольованого MySQL; `phpunit.xml`, `config/database.php`, `tests/TestCase.php`, `.env.testing` як контракт без читання секретів.
- **Залежності:** `TASK-001`, рішення `Q-011/Q-012`. **Приймання/перевірки:** небезпечна схема/host припиняє запуск до запису; MySQL-поведінка перевірена тільки у дозволеному середовищі.
- **Регресія/складність:** висока/середня. **Відкат:** повернути конфіг; тестові ресурси прибирати лише затвердженою процедурою.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-011` → `TASK-062`
- `Q-012` → `TASK-063`
- `TASK-001` → `TASK-002`
- `TASK-002` → `TASK-003`

### Пов’язані ARCH-ID

`ARCH-015`, `ARCH-016`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 небезпечна схема/host припиняє запуск до запису; MySQL-поведінка перевірена тільки у дозволеному середовищі.
<!-- AC:END -->

## Comments

<!-- COMMENTS:BEGIN -->
author: Junie
created: 2026-12-19T13:51:06Z

---

Q-012 / TASK-063: власник обрав варіант окремої одноразової СУБД або схеми для кожного запуску; остаточне погодження і технічні деталі ще потребують уточнення. Залежність від TASK-063 збережено. Це не підтвердження ізоляції та не дозвіл на запуск; залишаються інші залежності, зокрема Q-011 / TASK-062 і TASK-002 (вихідний TASK-001).

---

author: Junie
created: 2026-12-19T14:03:04Z

---

Статичну специфікацію TASK-002 (вихідний TASK-001) підготовлено; посилання додано до документації цієї картки. Документ не доводить фактичної ізоляції. Q-011 і незавершені деталі Q-012 залишаються блокерами; реалізація та кожен запуск потребують окремих дозволів.

---
<!-- COMMENTS:END -->
