---
id: TASK-038
title: PLAN TASK-037 — Один стабільний Blade/clipboard fragment
status: To Do
assignee: []
created_date: '2026-12-08T15:11:12Z'
updated_date: '2026-12-08T16:16:39Z'
labels:
  - refactoring-roadmap
  - phase-4
  - source-blocked
  - approval-required
  - p2-medium
milestone: m-4
dependencies:
  - TASK-070
references:
  - .junie/docs/ai/REFACTORING_PLAN.md
  - .junie/docs/ai/OPEN_QUESTIONS.md
priority: medium
ordinal: 38000
---

## Description

<!-- SECTION:DESCRIPTION:BEGIN -->
Оригінальний ID: `TASK-037`; фаза: `Phase 4`; початковий статус: `BLOCKED`; початковий пріоритет: `P2` (Medium).

`READY` не є дозволом на реалізацію. Тести, міграції, seeders і застосунок — лише після підтвердження ізоляції всіх з’єднань та окремого дозволу.

### Оригінальна картка

- **ARCH/P/status:** `019` / `P2` / `BLOCKED` до `Q-019` і стабілізації reports. **Мета/файли:** тільки спільна частина `admin/combat_shifts/report.blade.php` та `recon/combat_shifts/report.blade.php`.
- **Залежності:** підтверджена однаковість. **Приймання/перевірки:** різні правила залишаються локальними; rendering/clipboard check.
- **Регресія/складність:** низька/низька. **Відкат:** повернути локальні fragments.

### Відповідність ідентифікаторів

Оригінальний ID → ID Backlog.md (оригінальні посилання у цитаті вище не є Backlog ID):
- `Q-019` → `TASK-070`
- `TASK-037` → `TASK-038`

### Пов’язані ARCH-ID

`ARCH-019`.
<!-- SECTION:DESCRIPTION:END -->

## Acceptance Criteria
<!-- AC:BEGIN -->
- [ ] #1 різні правила залишаються локальними; rendering/clipboard check.
<!-- AC:END -->
