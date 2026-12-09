---
updated_date: '2026-12-08T16:20:22Z'
id: decision-001
title: Локальна транзакційна операція для обліку FPV
date: '2026-12-08T16:09:32Z'
status: accepted
---
## Context

<!-- SECTION:CONTEXT:BEGIN -->
Масові оновлення польотів FPV обходять модельні події, від яких залежить облік залишків (ARCH-004, ARCH-005, ARCH-013). Власник обрав локальний сервіс як архітектурний напрям для майбутнього планування; окреме обґрунтування вибору власником не зафіксовано. Пов’язане питання: [Q-004 / TASK-055](../tasks/task-055%20-%20OWNER-Q-004-%E2%80%94-%D0%A1%D0%B5%D0%BC%D0%B0%D0%BD%D1%82%D0%B8%D0%BA%D0%B0-%D0%B7%D0%BC%D1%96%D0%BD-FPV-%D1%82%D0%B0-%D0%B2%D1%96%D0%B4%D1%81%D1%83%D1%82%D0%BD%D1%8C%D0%BE%D0%B3%D0%BE-%D1%81%D0%BF%D0%B8%D1%81%D0%BA%D1%83-%D0%BF%D0%BE%D0%BB%D1%8C%D0%BE%D1%82%D1%96%D0%B2.md); історичне джерело: [OPEN_QUESTIONS.md](../../.junie/docs/ai/OPEN_QUESTIONS.md).
<!-- SECTION:CONTEXT:END -->

## Decision

<!-- SECTION:DECISION:BEGIN -->
Передбачити локальну явну транзакційну операцію, яка узгоджує запис польоту FPV та залишки. Поетапно перевести всі write paths та усунути подвійне списання модельними подіями.
<!-- SECTION:DECISION:END -->

## Consequences

<!-- SECTION:CONSEQUENCES:BEGIN -->
Рішення не визначає правила списання, нестачі, видалення, відсутнього списку, повернення чи restore. [Q-004 / TASK-055](../tasks/task-055%20-%20OWNER-Q-004-%E2%80%94-%D0%A1%D0%B5%D0%BC%D0%B0%D0%BD%D1%82%D0%B8%D0%BA%D0%B0-%D0%B7%D0%BC%D1%96%D0%BD-FPV-%D1%82%D0%B0-%D0%B2%D1%96%D0%B4%D1%81%D1%83%D1%82%D0%BD%D1%8C%D0%BE%D0%B3%D0%BE-%D1%81%D0%BF%D0%B8%D1%81%D0%BA%D1%83-%D0%BF%D0%BE%D0%BB%D1%8C%D0%BE%D1%82%D1%96%D0%B2.md) залишається відкритим щодо бізнес-семантики; відповідні задачі: [TASK-011 / TASK-012](../tasks/task-012%20-%20PLAN-TASK-011-%E2%80%94-%D0%AF%D0%B2%D0%BD%D0%B0-%D1%82%D1%80%D0%B0%D0%BD%D0%B7%D0%B0%D0%BA%D1%86%D1%96%D0%B9%D0%BD%D0%B0-FPV-%D0%BE%D0%BF%D0%B5%D1%80%D0%B0%D1%86%D1%96%D1%8F.md), [TASK-049 / TASK-050](../tasks/task-050%20-%20PLAN-TASK-049-%E2%80%94-%D0%9F%D0%B5%D1%80%D0%B5%D0%B2%D0%B5%D1%81%D1%82%D0%B8-bulk-sync-FPV-%D0%BD%D0%B0-%D1%8F%D0%B2%D0%BD%D1%83-%D0%BE%D0%BF%D0%B5%D1%80%D0%B0%D1%86%D1%96%D1%8E.md), [TASK-050 / TASK-051](../tasks/task-051%20-%20PLAN-TASK-050-%E2%80%94-%D0%A3%D1%81%D1%83%D0%BD%D1%83%D1%82%D0%B8-%D0%B4%D1%83%D0%B1%D0%BB%D1%8C%D0%BE%D0%B2%D0%B0%D0%BD%D0%B5-FPV-%D1%81%D0%BF%D0%B8%D1%81%D0%B0%D0%BD%D0%BD%D1%8F-%D1%87%D0%B5%D1%80%D0%B5%D0%B7-events.md). Вони залишаються заблокованими іншими передумовами. Вибір напряму не є дозволом на реалізацію, запуск застосунку чи тестів.
<!-- SECTION:CONSEQUENCES:END -->

## Alternatives

<!-- SECTION:ALTERNATIVES:BEGIN -->
Розглянуті під час вибору: відкласти вибір до регресійного захисту; або зберегти модельні події та відмовитися від масових операцій у транзакції.
<!-- SECTION:ALTERNATIVES:END -->

