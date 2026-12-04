# Testing

What each suite proves, why it is that kind of test, and what none of them
cover. The results of running them are in
[`verification.md`](verification.md); this is the strategy they follow.

## The shape

| Suite | Files | Runs against | What it proves |
|---|---|---|---|
| `domain` | 10 | Nothing. Plain objects | The invariants: a model code is 4 to 20 characters, units never leave their range, a line freezes its three values and is returned once |
| `application` | 7 | Test doubles | The use cases: renting, returning, the two-item limit, the report over frozen values |
| `adapters` | 7 | Plain objects | Token issuing, password hashing, multipart parsing, the status map, the role gate |
| `architecture` | 1 | The source files | Articles I, II and III: what each layer may import, and that only the composition root builds an adapter |
| `integration` | 6 | A real PostgreSQL | The HTTP contract end to end, the fourteen error codes, the conditional write raced over two connections |

Plus 26 frontend tests under `app/` and 38 under `tool/`, which include the
two guards.

## Why the split is where it is

**The domain is tested against nothing.** No database, no framework, no
doubles. If a rule needs a mock to be stated, it is not a rule of the domain —
it is a rule of whatever had to be mocked.

**The application is tested against doubles, not a database.** A test that
needs PostgreSQL to prove that a producer may hold two pieces of equipment is
testing PostgreSQL.

**The integration suite is where the database is the subject.** The partial
unique index, the soft delete, `ILIKE`, the conditional write, the derived
state computed in SQL. None of those can be shown with a fake, and all of them
are decisions the delivery rests on.

## The two races

`ConcurrentWithdrawalTest` opens **two PostgreSQL sessions** through
`connectUsing`, so the engine evaluates `where available_units = ?` twice over
genuinely separate state. An in-memory fake can stage a stale read; it cannot
show two sessions agreeing on a winner.

Overdue lines are reached by **ageing a line through the database**. That is
not a state the API cannot produce: it is the row the API would have written
days ago. The alternative was waiting four days.

## The guards

Two checks run on every push and both carry their own tests, because a guard
that has only ever passed proves that it runs, not that it looks at anything.

- `check-language.mjs` reads identifiers and comments, with fixtures in both
  directions. It once passed everything for an afternoon because a backspace
  had replaced a word boundary; the fixture is what caught it.
- `check-contrast.mjs` reads the colour tokens out of both stylesheets and
  measures what they render, glass flattened over what is behind it. Its maths
  is checked against the ratios WCAG publishes, including the two borderline
  greys.

`LayerDependenciesTest` carries two fixtures for the same reason: a domain
class importing the framework, and a use case building its own adapter.

## What the tests do not cover

- **Component rendering.** The frontend is tested where a mistake is silent —
  the client, the routing, the formatters — and the build runs in CI because a
  bad import only shows there. Seven screens do not justify a DOM testing
  library larger than the application.
- **Throughput.** `tool/load-search.mjs` measures what one user waits for over
  5,000 pieces of equipment. `php artisan serve` handles one request at a
  time, so these are latency figures and not a concurrency benchmark.
- **Browsers other than the one used by hand.** The stylesheets fall back to a
  solid tint where `backdrop-filter` is missing. That fallback is written, not
  seen.
- **`INTERNAL_ERROR`.** It answers a defect, and a test that could trigger it
  would be a test of a bug.

## Running them

```bash
composer test                              # domain, application, adapters, architecture
vendor/bin/phpunit --testsuite=integration # needs a throwaway PostgreSQL
```

The integration suite rebuilds the schema before every test, so it is pointed
at a disposable database and never at one serving data.
