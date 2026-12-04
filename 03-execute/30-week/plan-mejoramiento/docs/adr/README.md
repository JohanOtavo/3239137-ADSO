# Decision records

Five decisions that were expensive to make and would be expensive to revisit.
Everything else was a judgement call that the code already shows.

| # | Decision | The question it answers |
|---|---|---|
| [001](adr-001-schema-ownership.md) | Migrations own the schema | Who creates the tables: the engine's image, or the application at boot? |
| [002](adr-002-optimistic-concurrency.md) | Optimistic concurrency over the units | Two advisors hand out the last unit at the same second. Who wins, and how does the other find out? |
| [003](adr-003-soft-delete.md) | Soft delete for the catalogue | Equipment is retired. What happens to the rentals that already name it? |
| [004](adr-004-aggregated-frozen-report.md) | Aggregated report over frozen values | Equipment is renamed. Does last month's report change? |
| [005](adr-005-local-demo-clock.md) | A fixed clock for local demonstrations | The overdue screen needs time to pass. Wait four days, or move the clock? |

## What belongs here

A decision earns a record when **reversing it later would cost more than
making it now**: it touches the schema, the contract, or a rule the whole
system leans on, and there was a real alternative that a reader would
otherwise ask about.

Each one names what was rejected and why. A record that lists only the choice
made reads like a defence; the value is in the road not taken, because that is
what the next person is about to propose.

## What does not

Naming, folder layout, which assertion to use, how a loop is written. Those
are in the code and its comments, where they are read beside what they affect.
