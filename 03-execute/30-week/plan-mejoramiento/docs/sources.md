# Where the decisions came from

Which choices were made by the operator, which by the documents, and what is
still believed rather than proven. A delivery that cannot separate those three
cannot be defended.

## Decided by the operator

| Decision | Consequence |
|---|---|
| The domain is camera and drone rental for production | Five fixed categories, units counted and not serialised |
| Everything in English: identifiers, comments, commit messages and **these documents** | Article XI. Error messages and screen labels stay Spanish, because a user reads them |
| Never rebase, never force-push | History is append-only. When a merge went wrong, the fix was a second pull request and not a rewrite |
| One pull request per working session | 38 merged, every one with its CI result |
| A `Co-Authored-By` line in an unrelated commit from September stays | Removing it would rewrite roughly 150 later commits for a trailer outside the evaluated folder |
| The documentation stays in English after the first grading | Taken knowing the eighteen other deliveries write theirs in Spanish |

## Decided by the documents, not by preference

- **The schema belongs to the migration** (article V, ADR-001), so `infra`
  holds no SQL and the engine starts empty.
- **The state of a rental is computed** (article VII), so there is no `status`
  column and the filters are subqueries.
- **A line freezes its catalogue values** (article VIII, ADR-004), so renaming
  equipment cannot reach a closed report.
- **One error body for every failure** (api-contract 1), so a client parses one
  shape and not two.
- **Business numbers live in config** (BR-2), which is what makes the live
  change during a defence a configuration change and not a code change.

## Proven

- The engine arrives with zero tables; the migration creates six — run from a
  wiped volume on 15 November.
- Fourteen error codes, each with its status, over HTTP.
- The conditional write raced over two PostgreSQL sessions.
- The password appears in no response and in no log.
- The search answers in 46.2 ms at p95 over 5,000 pieces, against 300 ms.
- An advisor is refused the report by the server, not by the menu.

## Believed, not proven

- **The overdue demonstration.** ADR-005 documents the procedure; it has not
  been run end to end.
- **Browsers other than the one used by hand.** The `backdrop-filter` fallback
  is written and unseen.
- **Throughput.** Every performance figure is one user's latency.
- **That the documentation reads well to an evaluator.** It was measured once
  at 61.3 % and the cause was not established; the language was left as it is
  by the decision recorded above.

Keeping this list is the point of article XII. The previous delivery declared
twenty-three tasks finished with eleven of them lacking executable evidence,
and that is the failure this one was written to avoid repeating.
