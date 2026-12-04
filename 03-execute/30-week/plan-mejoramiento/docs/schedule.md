# Sessions

What was built when, and what landed in each subfolder. Taken from the commit
history, not from a plan written in advance: the plan is in
[`plan.md`](plan.md), and this is what actually happened.

## Days

| Day | Commits | What landed |
|---|---|---|
| 9 Nov | 15 | The six specification documents, the constitution, the first ADRs |
| 10 Nov | 15 | Domain: model code, quantity, document number, date range, equipment, rental |
| 11 Nov | 5 | Producer and user, the borrowing limit |
| 12 Nov | 47 | Ports and use cases; the persistence adapters; the HTTP layer |
| 13 Nov | 59 | The twenty routes, the single error body, the frontend's seven screens, the language guard |
| 14 Nov | 27 | Integration and concurrency suites, the load test, the four defects the first real run uncovered |
| 15 Nov | 9 | The run from an empty machine, the contrast guard, the walk |
| 17 Nov | 1 | The local demo clock |
| 3 Dec | 2 | The two defects in it, and this round of documents |

Nine days with commits, against the eight the first report asks for.

## By subfolder

| Folder | Commits |
|---|---|
| `api` | 84 |
| `docs` | 53 |
| `tool` | 20 |
| `app` | 11 |
| `page` | 11 |
| `infra` | 8 |

Every subfolder is above the four-commit minimum; `api` carries the weight
because the rules live there.

## How a session ended

The same four steps, every time:

1. Run the suites that run without Docker, and both guards.
2. Open a pull request that says what changed **and what it does not cover**.
3. Wait for CI. Merge only on green, with `--merge` and never a squash, so the
   per-subfolder commit counts survive.
4. Verify the merge landed: `git merge-base --is-ancestor` on each commit.

Step 4 was added on 14 November after a merge took an older head and left
eight commits out of `main` — including the fix that closed the report to the
advisor. The pull request said it was fixed; `main` did not have it. Counting
commits is what caught it.

## What was never done this way

The commit of 17 November went straight to `main`, unpushed, with no branch
and no CI. It carried two defects: a seeder that died on its eleventh call and
a test that could not pass. Both are the kind CI catches in seconds. It is the
only commit in the delivery that skipped the process, and it is the only one
that arrived broken.
