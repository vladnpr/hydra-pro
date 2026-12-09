---
id: TASK-031
title: PLAN TASK-030 — Кілька активних змін учасника
status: To Do
assignee: []
created_date: '2026-12-08T15:11:11Z'
updated_date: '2026-12-09T07:50:07Z'
labels:
  - refactoring-roadmap
  - phase-3
  - source-blocked
  - approval-required
  - p1-high
milestone: m-3
dependencies:
  - TASK-003
  - TASK-052
  - TASK-061
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: high
ordinal: 31000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-030`; фаза: `Phase 3`; початковий статус: `BLOCKED`; початковий пріоритет: `P1` (High).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `010` / `P1` / `BLOCKED` до `Q-010/Q-001`, `TASK-002`. **Мета/файли:** застосувати active membership rule; `CombatShiftsAdminService`, UGV/Air Defence join controllers, repositories.
- **Залежності:** правила active shift та actor/member semantics. **Приймання/перевірки:** concurrent join не порушує погоджене правило; tests open/closed/concurrency на дозволеній MySQL.
- **Регресія/складність:** висока/висока. **Відкат:** constraint/logic rollback лише з duplicate reconcile.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-001` → `TASK-052`
- `Q-004` → `TASK-055`
- `Q-010` → `TASK-061`
- `TASK-002` → `TASK-003`
- `TASK-030` → `TASK-031`

### Пов’язані ARCH-ID

`ARCH-010`.

### Уточнення власника щодо меж залежностей

Власник уточнив: Q-004 (Backlog TASK-055) блокує лише зміни унікальності, що залежать від семантики FPV; до таких змін потрібне рішення Q-004.

Це уточнення меж блокування, а не відповідь на бізнес-питання чи дозвіл на реалізацію; інші передумови та окремі дозволи зберігаються. Історична цитата вище не є актуальним графом.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 concurrent join не порушує погоджене правило; tests open/closed/concurrency на дозволеній MySQL.
<!-- AC:END -->
